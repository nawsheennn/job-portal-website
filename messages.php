<?php
include 'connect.php';
// session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-login.php");
    exit();
}

// Handle actions
if (isset($_GET['mark_read'])) {
    $id = (int)$_GET['mark_read'];
    $conn->query("UPDATE Messages SET is_read = 1 WHERE message_id = $id");
}

if (isset($_GET['delete_message'])) {
    $id = (int)$_GET['delete_message'];
    $conn->query("DELETE FROM Messages WHERE message_id = $id");
}

// Get all messages
$messages = $conn->query("SELECT * FROM Messages ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Messages - Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .messages-container {
            max-width: 1200px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .messages-title {
            font-size: 28px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        
        tr:hover {
            background-color: #f9f9f9;
        }
        
        .unread {
            font-weight: bold;
            background-color: #f0f8ff;
        }
        
        .actions a {
            margin-right: 10px;
            color: #3a5a40;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        
        .pagination a {
            padding: 8px 16px;
            margin: 0 4px;
            border: 1px solid #ddd;
            text-decoration: none;
            color: #3a5a40;
        }
        
        .pagination a.active {
            background-color: #3a5a40;
            color: white;
            border: 1px solid #3a5a40;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="flex">
            <a href="admin-dashboard.php" class="logo">Job Portal Admin</a>
            <div class="navbar">
                <a href="logout.php" class="btn">Logout</a>
            </div>
        </div>
    </div>

    <div class="messages-container">
        <h1 class="messages-title">All Messages</h1>
        
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($message = $messages->fetch_assoc()): ?>
                    <tr class="<?= $message['is_read'] ? '' : 'unread' ?>">
                        <td><?= htmlspecialchars($message['name']) ?></td>
                        <td><?= htmlspecialchars($message['email']) ?></td>
                        <td><?= htmlspecialchars($message['subject']) ?></td>
                        <td><?= date('M j, Y g:i a', strtotime($message['created_at'])) ?></td>
                        <td><?= $message['is_read'] ? 'Read' : 'Unread' ?></td>
                        <td class="actions">
                            <a href="#" onclick="viewMessage(<?= $message['message_id'] ?>)">View</a>
                            <a href="?mark_read=<?= $message['message_id'] ?>">Mark Read</a>
                            <a href="?delete_message=<?= $message['message_id'] ?>" onclick="return confirm('Delete this message?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="admin-dashboard.php" class="btn">Back to Dashboard</a>
        </div>
    </div>

    <!-- Reuse the same modal from admin-dashboard.php -->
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