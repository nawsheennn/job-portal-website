<?php
session_start();
if (!isset($_SESSION['seeker_id'])) {
    header("Location: jobers-login.php");
    exit();
}

include 'connect.php';
$seeker_id = $_SESSION['seeker_id'];

$limit = 10; // Results per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}
$offset = ($page - 1) * $limit;

// Count total saved jobs
$countSql = "SELECT COUNT(*) as total FROM SavedJobs WHERE seeker_id = ?";
$countStmt = $conn->prepare($countSql);
if (!$countStmt) {
    die("Error preparing count query: " . $conn->error);
}
$countStmt->bind_param("i", $seeker_id);
$countStmt->execute();
$countResult = $countStmt->get_result();
$totalRows = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

// Fetch saved jobs
$sql = "SELECT j.job_id, j.title, j.company, j.job_type, j.location, j.salary 
        FROM SavedJobs sj
        JOIN Jobs j ON sj.job_id = j.job_id
        WHERE sj.seeker_id = ?
        ORDER BY sj.saved_at DESC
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
    <title>Saved Jobs</title>
    <style>
        .saved-jobs-section {
            margin: 50px 100px;
            padding: 20px 40px;
            border-style: none;
            box-shadow: 0px 0px 15px 3px rgba(0, 0, 0, 0.2);
            border-radius: 20px;
        }
        .saved-jobs-grid {
            row-gap: 20px;
            column-gap: 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        }
        .saved-job {
            border-width: 5px;
            border-style: none;
        }
        .saved-job > div {
            padding: 15px 15px;
        }
        .saved-job-title {
            font-size: 24px;
            font-weight: bold;
            background-color: hsl(120, 27%, 79%);
            border-top-left-radius: 30px;
            border-top-right-radius: 30px;
        }
        .saved-job-company {
            font-size: 20px;
            color: rgba(0, 0, 0, 0.75);
            background-color: hsl(58, 63%, 83%);
        }
        .saved-job-hours-and-location, .saved-job-pay {
            font-size: 18px;
            color: rgba(0, 0, 0, 0.65);
            background-color: hsl(58, 63%, 83%);
        }
        .saved-job-hours {
            padding-right: 15px;
        }
        .saved-job-location {
            padding-left: 15px;
        }
        .saved-job-pay {
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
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
        .page-number.active {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
            font-weight: bold;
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
    <div class="saved-jobs-section">
        <h2>Saved Jobs</h2>
        <a href="job-seeker-dashboard.php" class="dashboard-btn">Back to Dashboard</a>
        <div class="saved-jobs-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="saved-job">
                        <div class="saved-job-title">
                            <?= htmlspecialchars($row['title']) ?>
                        </div>
                        <div class="saved-job-company">
                            <?= htmlspecialchars($row['company']) ?>
                        </div>
                        <div class="saved-job-hours-and-location" style="display: flex;">
                            <div class="saved-job-hours" style="flex: 1;">
                                <?= htmlspecialchars($row['job_type']) ?>
                            </div>
                            <div class="saved-job-location" style="flex: 1;">
                                <?= htmlspecialchars($row['location']) ?>
                            </div>
                        </div>
                        <div class="saved-job-pay">
                            <?= htmlspecialchars($row['salary']) ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No saved jobs yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href='saved-jobs.php?page=<?= $page - 1 ?>' class='page-number'>Previous</a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href='saved-jobs.php?page=<?= $i ?>' class='page-number <?= $i == $page ? 'active' : '' ?>'><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($page < $totalPages): ?>
            <a href='saved-jobs.php?page=<?= $page + 1 ?>' class='page-number'>Next</a>
        <?php endif; ?>
    </div>

    <?php
    $stmt->close();
    $countStmt->close();
    $conn->close();
    ?>
</body>
</html>