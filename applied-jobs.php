<?php
// session_start();
include 'connect.php';
if (!isset($_SESSION['seeker_id'])) {
    header("Location: jobers-login.php");
    exit();
}

// include 'connect.php'; // Removed duplicate include
$seeker_id = $_SESSION['seeker_id'];

$limit = 10; // Results per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}
$offset = ($page - 1) * $limit;

// Count total applications
$countSql = "SELECT COUNT(*) as total FROM Applications WHERE seeker_id = ?";
$countStmt = $conn->prepare($countSql);
if (!$countStmt) {
    die("Error preparing count query: " . $conn->error);
}
$countStmt->bind_param("i", $seeker_id);
$countStmt->execute();
$countResult = $countStmt->get_result();
$totalRows = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

// Fetch applied jobs
$sql = "SELECT a.application_id, a.job_id, a.date_applied, a.status, j.title, j.company 
        FROM Applications a
        JOIN Jobs j ON a.job_id = j.job_id
        WHERE a.seeker_id = ?
        ORDER BY a.date_applied DESC
        LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error preparing query: " . $conn->error);
}
$stmt->bind_param("iii", $seeker_id, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applied Jobs</title>
    <style>
        .applied-jobs-section {
            margin: 50px 100px;
            padding: 20px 40px;
            border-style: none;
            box-shadow: 0px 0px 15px 3px rgba(0, 0, 0, 0.2);
            border-radius: 20px;
        }
        .applied-job-grid {
            column-gap: 20px;
            row-gap: 20px;
        }
        .applied-job {
            height: 150px;
            border-style: double;
            border-width: 3px;
            border-radius: 30px;
            border-color: rgba(0, 0, 0, 0.4);
            padding: 15px;
        }
        .applied-job-title, .applied-job-company, .applied-job-status {
            flex: 1;
            align-items: center;
        }
        .applied-job-title {
            font-size: x-large;
            font-weight: bold;
        }
        .applied-job-company {
            color: rgba(0, 0, 0, 0.6);
        }
        .status {
            flex: 1;
            text-align: center;
            padding: 10px;
            margin: 5px 3px;
            border-radius: 10px;
            font-size: large;
        }
        .accepted {
            background-color: rgb(0, 102, 0);
            color: white;
        }
        .pending {
            background-color: rgb(255, 228, 50);
            color: rgba(0, 0, 0, 0.7);
        }
        .rejected {
            background-color: rgb(111, 110, 110);
            color: white;
        }
        .page-number {
            display: inline-block;
            padding: 8px 12px;
            margin: 0 5px;
            text-decoration: none;
            color: #333;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .page-number:hover {
            background-color: #f0f0f0;
        }
        .page-number[style*="font-weight: bold"] {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }
        .pagination {
            text-align: center;
            margin: 20px 0;
        }
        .dashboard-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: rgb(89, 109, 95);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 20px;
            transition: background-color 0.3s;
        }
        .dashboard-btn:hover {
            background-color: rgb(26, 32, 28);
        }
    </style>
</head>
<body>
    <div class="applied-jobs-section">
        <h2>Applied Jobs</h2>
        <a href="job-seeker-dashboard.php" class="dashboard-btn">Back to Dashboard</a>
        <div class="applied-job-grid" style="display: grid; grid-template-columns: 1fr 1fr 1fr;">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="applied-job" style="display: flex; flex-direction: column;">
                        <div class="applied-job-title" style="display: flex;">
                            <?= htmlspecialchars($row['title']) ?>
                        </div>
                        <div class="applied-job-company" style="display: flex;">
                            <?= htmlspecialchars($row['company']) ?>
                        </div>
                        <div class="applied-job-status" style="display: flex; flex-direction: row;">
                            <div class="status <?= strtolower($row['status']) ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No jobs applied yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href='applied-jobs.php?page=<?= $page - 1 ?>' class='page-number'>Previous</a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php if ($i == $page): ?>
                <div class='page-number' style='font-weight: bold;'><?= $i ?></div>
            <?php else: ?>
                <a href='applied-jobs.php?page=<?= $i ?>' class='page-number'><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        <?php if ($page < $totalPages): ?>
            <a href='applied-jobs.php?page=<?= $page + 1 ?>' class='page-number'>Next</a>
        <?php endif; ?>
    </div>

    <?php
    $stmt->close();
    $countStmt->close();
    $conn->close();
    ?>
</body>
</html>