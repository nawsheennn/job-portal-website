<?php 
// session_start();
include 'connect.php';

// Enable error reporting for debugging (remove in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Redirect if admin not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-login.php");
    exit();
}

// Approve job
if (isset($_GET['approve_job'])) {
    $job_id = (int)$_GET['approve_job'];
    $conn->query("UPDATE Jobs SET is_approved = 1 WHERE job_id = $job_id");
}

// Approve seeker
if (isset($_GET['approve_seeker'])) {
    $seeker_id = (int)$_GET['approve_seeker'];
    $conn->query("UPDATE JobSeekers SET is_approved = 1 WHERE seeker_id = $seeker_id");
}

// Approve employer
if (isset($_GET['approve_employer'])) {
    $employer_id = (int)$_GET['approve_employer'];
    $conn->query("UPDATE Employers SET is_approved = 1 WHERE employer_id = $employer_id");
}

// Delete (terminate) account
if (isset($_GET['delete_seeker'])) {
    $seeker_id = (int)$_GET['delete_seeker'];
    $conn->query("DELETE FROM JobSeekers WHERE seeker_id = $seeker_id");
    // The ON DELETE CASCADE in other tables will handle related records
}

if (isset($_GET['delete_employer'])) {
    $employer_id = (int)$_GET['delete_employer'];
    $conn->query("DELETE FROM Employers WHERE employer_id = $employer_id");
    // The ON DELETE CASCADE in Jobs table will handle related records
}

// Search functionality
$search_results = [];
if (isset($_GET['search']) && !empty($_GET['search_term'])) {
    $search_term = $conn->real_escape_string($_GET['search_term']);
    
    // Search in JobSeekers
    $seekers_results = $conn->query("
        SELECT 'seeker' AS type, seeker_id AS id, 
               CONCAT(first_name, ' ', last_name) AS name, 
               email, is_approved 
        FROM JobSeekers 
        WHERE first_name LIKE '%$search_term%' 
           OR last_name LIKE '%$search_term%' 
           OR email LIKE '%$search_term%'
    ");
    
    // Search in Employers
    $employers_results = $conn->query("
        SELECT 'employer' AS type, employer_id AS id, 
               name, email, is_approved, company_name 
        FROM Employers 
        WHERE name LIKE '%$search_term%' 
           OR company_name LIKE '%$search_term%' 
           OR email LIKE '%$search_term%'
    ");
    
    // Combine results
    while ($row = $seekers_results->fetch_assoc()) {
        $search_results[] = $row;
    }
    while ($row = $employers_results->fetch_assoc()) {
        $search_results[] = $row;
    }
}

// Fetch unapproved jobs and seekers
$jobs = $conn->query("SELECT * FROM Jobs WHERE is_approved = 0");
$seekers = $conn->query("SELECT * FROM JobSeekers WHERE is_approved = 0");
$employers = $conn->query("SELECT * FROM Employers WHERE is_approved = 0");

// Mark message as read
if (isset($_GET['mark_read'])) {
    $message_id = (int)$_GET['mark_read'];
    $conn->query("UPDATE Messages SET is_read = 1 WHERE message_id = $message_id");
}

// Delete message
if (isset($_GET['delete_message'])) {
    $message_id = (int)$_GET['delete_message'];
    $conn->query("DELETE FROM Messages WHERE message_id = $message_id");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .search-container {
            margin: 20px 0;
            padding: 20px;
            background: #f5f5f5;
            border-radius: 5px;
        }
        .search-form {
            display: flex;
            gap: 10px;
        }
        .search-form input {
            flex: 1;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .search-form button {
            padding: 8px 15px;
            background:rgb(73, 110, 74);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .search-results {
            margin-top: 20px;
        }
        .result-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .result-info {
            flex: 1;
        }
        .result-actions {
            display: flex;
            gap: 10px;
        }
        .delete-btn {
            background: #f44336;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="header">
    <div class="flex">
        <a href="#" class="logo">Job Portal Admin</a>
        <div class="navbar">
            <a href="logout.php" class="btn">Logout</a>
        </div>
    </div>
</div>

<section class="profile-container">
    <h2 class="profile-title">Admin Dashboard</h2>

    <!-- Search Section -->
    <div class="search-container">
        <h3>Search Users</h3>
        <form class="search-form" method="GET">
            <input type="text" name="search_term" placeholder="Search employers or job seekers..." required>
            <button type="submit" name="search">Search</button>
        </form>
        
        <?php if (!empty($search_results)): ?>
            <div class="search-results">
                <h4>Search Results:</h4>
                <?php foreach ($search_results as $result): ?>
                    <div class="result-item">
                        <div class="result-info">
                            <?php if ($result['type'] == 'seeker'): ?>
                                <strong><?= htmlspecialchars($result['name']) ?></strong> (Job Seeker)
                            <?php else: ?>
                                <strong><?= htmlspecialchars($result['name']) ?></strong> (Employer - <?= htmlspecialchars($result['company_name']) ?>)
                            <?php endif; ?>
                            <br>
                            <?= htmlspecialchars($result['email']) ?>
                            <br>
                            Status: <?= $result['is_approved'] ? 'Approved' : 'Pending Approval' ?>
                        </div>
                        <div class="result-actions">
                            <?php if ($result['type'] == 'seeker'): ?>
                                <a href="?delete_seeker=<?= $result['id'] ?>" class="delete-btn" 
                                   onclick="return confirm('Are you sure you want to delete this job seeker?')">
                                    Delete
                                </a>
                            <?php else: ?>
                                <a href="?delete_employer=<?= $result['id'] ?>" class="delete-btn" 
                                   onclick="return confirm('Are you sure you want to delete this employer?')">
                                    Delete
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php elseif (isset($_GET['search'])): ?>
            <p>No results found for your search.</p>
        <?php endif; ?>
    </div>

    <div class="profile-section">
        <h3>Pending Job Approvals</h3>
        <?php if ($jobs->num_rows > 0): ?>
            <?php while ($job = $jobs->fetch_assoc()): ?>
                <p>
                    <strong><?= htmlspecialchars($job['title']) ?></strong> – <?= htmlspecialchars($job['location']) ?>
                    <a class="btn" href="?approve_job=<?= (int)$job['job_id'] ?>">Approve</a>
                </p>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No pending job approvals.</p>
        <?php endif; ?>
    </div>

    <div class="profile-section">
        <h3>Pending Job Seeker Approvals</h3>
        <?php if ($seekers->num_rows > 0): ?>
            <?php while ($seeker = $seekers->fetch_assoc()): ?>
                <p>
                    <?= htmlspecialchars($seeker['first_name'] . ' ' . $seeker['last_name']) ?> – <?= htmlspecialchars($seeker['email']) ?>
                    <a class="btn" href="?approve_seeker=<?= (int)$seeker['seeker_id'] ?>">Approve</a>
                </p>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No pending seeker approvals.</p>
        <?php endif; ?>
    </div>

    <div class="profile-section">
        <h3>Pending Employer Approvals</h3>
        <?php if ($employers->num_rows > 0): ?>
            <?php while ($emp = $employers->fetch_assoc()): ?>
                <p>
                    <?= htmlspecialchars($emp['company_name']) ?> – <?= htmlspecialchars($emp['email']) ?>
                    <a class="btn" href="?approve_employer=<?= (int)$emp['employer_id'] ?>">Approve</a>
                </p>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No pending employer approvals.</p>
        <?php endif; ?>
    </div>

    <div class="profile-section">
    <h3>Recent Messages from Users</h3>
    <?php
    $messages = $conn->query("SELECT * FROM Messages ORDER BY created_at DESC LIMIT 5");
    if ($messages->num_rows > 0): ?>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #f5f5f5;">
                    <th style="padding: 10px; text-align: left;">Name</th>
                    <th style="padding: 10px; text-align: left;">Subject</th>
                    <th style="padding: 10px; text-align: left;">Date</th>
                    <th style="padding: 10px; text-align: left;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($message = $messages->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 10px;"><?= htmlspecialchars($message['name']) ?></td>
                        <td style="padding: 10px;"><?= htmlspecialchars($message['subject']) ?></td>
                        <td style="padding: 10px;"><?= date('M j, Y', strtotime($message['created_at'])) ?></td>
                        <td style="padding: 10px;">
                            <a href="#" onclick="viewMessage(<?= $message['message_id'] ?>)">View</a> | 
                            <a href="?mark_read=<?= $message['message_id'] ?>">Mark Read</a> | 
                            <a href="?delete_message=<?= $message['message_id'] ?>" onclick="return confirm('Delete this message?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <p style="text-align: right; margin-top: 10px;">
            <a href="messages.php">View All Messages</a>
        </p>
    <?php else: ?>
        <p>No recent messages.</p>
    <?php endif; ?>
</div>
</section>

<div id="messageModal" class="modal">
    <div class="modal-content larger-modal">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3 id="messageSubject"></h3>
        <p><strong>From:</strong> <span id="messageSender"></span></p>
        <p><strong>Email:</strong> <span id="messageEmail"></span></p>
        <p><strong>Date:</strong> <span id="messageDate"></span></p>
        <hr>
        <div id="messageContent" style="margin-top: 20px;"></div>
    </div>
</div>

<script>
function viewMessage(id) {
    fetch(`get_message.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('messageSubject').textContent = data.subject;
            document.getElementById('messageSender').textContent = data.name;
            document.getElementById('messageEmail').textContent = data.email;
            document.getElementById('messageDate').textContent = new Date(data.created_at).toLocaleString();
            document.getElementById('messageContent').textContent = data.message;
            
            // Show modal
            document.getElementById('messageModal').style.display = 'block';
            
            // Mark as read
            fetch(`mark_read.php?id=${id}`);
        });
}

function closeModal() {
    document.getElementById('messageModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('messageModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
</script>
</body>
</html>