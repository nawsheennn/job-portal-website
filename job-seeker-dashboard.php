<?php
include 'connect.php';
if (!isset($_SESSION['seeker_id'])) {
    header("Location: jobers-login.php");
    exit();
}

$seeker_id = $_SESSION['seeker_id'];

// Fetch user info
$sql = "SELECT first_name, last_name, email FROM JobSeekers WHERE seeker_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $seeker_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$full_name = $user['first_name'] . ' ' . $user['last_name'];
$email = $user['email'];
$stmt->close();

// Fetch top 4 applied jobs
$appliedSql = "SELECT a.application_id, a.job_id, a.date_applied, a.status, j.title, j.company 
               FROM Applications a
               JOIN Jobs j ON a.job_id = j.job_id
               WHERE a.seeker_id = ?
               ORDER BY a.date_applied DESC
               LIMIT 4";
$appliedStmt = $conn->prepare($appliedSql);
$appliedStmt->bind_param("i", $seeker_id);
$appliedStmt->execute();
$appliedResult = $appliedStmt->get_result();

// Fetch top 4 saved jobs
$savedSql = "SELECT j.job_id, j.title, j.company, j.job_type, j.location, j.salary 
             FROM SavedJobs sj
             JOIN Jobs j ON sj.job_id = j.job_id
             WHERE sj.seeker_id = ?
             ORDER BY sj.saved_at DESC
             LIMIT 4";
$savedStmt = $conn->prepare($savedSql);
$savedStmt->bind_param("i", $seeker_id);
$savedStmt->execute();
$savedResult = $savedStmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Seeker Dashboard</title>
    <style>
        .job-listings-button {
            padding: 12px 24px;
            font-size: 18px;
            background-color: #2980b9;
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .job-listings-button:hover {
            background-color: #3498db;
        }
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            background-color: #f0f0f0;
            border-bottom: 2px solid #ccc;
            font-size: 24px;
            font-weight: bold;
        }
        .logout-button-container form {
            margin: 0;
        }
        .logout-button {
            padding: 10px 20px;
            background-color: #c0392b;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }
        .logout-button:hover {
            background-color: #e74c3c;
        }
        .edit-profile {
            margin: 50px 100px;
            padding: 20px 40px;
            border-style: none;
            box-shadow: 0px 0px 15px 3px rgba(0, 0, 0, 0.2);
            border-radius: 20px;
        }
        .info-container {
            margin: 40px 0px;
        }
        .info-name, .info-email, .info-edu, .info-work, .info-skill {
            flex: 1;
            font-size: large;
            font-weight: bold;
        }
        .name, .email, .edu, .work, .skill {
            flex: 5;
        }
        .edu, .work {
            row-gap: 15px;
        }
        .edu-degree {flex: 3; background-color: hsl(120, 27%, 79%); margin-right: 5px;}
        .edu-institute {flex: 3; background-color: hsl(120, 27%, 79%); margin-right: 5px;}
        .edu-completion {flex: 1; background-color: hsl(120, 27%, 79%);}
        .work-title {flex: 3; background-color: hsl(58, 63%, 83%); margin-right: 5px;}
        .work-company {flex: 3; background-color: hsl(58, 63%, 83%); margin-right: 5px;}
        .work-years {flex: 1; background-color: hsl(58, 63%, 83%);}
        .skill-item {
            background-color: rgba(0, 0, 0, 0.05);
            border-radius: 20px;
            margin: 5px 5px;
            padding: 8px 20px 8px 20px;
            text-align: center;
        }
        .edu-item div, .work-item div, .skill-item div {
            padding: 8px 20px 8px 20px;
        }
        .edu-degree, .work-title {
            border-top-left-radius: 20px;
            border-bottom-left-radius: 20px;
        }
        .edu-completion, .work-years {
            border-top-right-radius: 20px;
            border-bottom-right-radius: 20px;
        }
        div {
            align-items: center;
        }
        .edit-page-option {
            font-size: 30px;
            word-spacing: 6px;
            letter-spacing: 1px;
            font-weight: 1000;
            margin: 40px 0px;
        }
        .edit-hyperlink {
            text-decoration: none;
        }
        .edit-hyperlink:hover, .edit-hyperlink:active {
            text-decoration: underline;
        }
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
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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
        .applied-jobs-option {
            font-size: 30px;
            word-spacing: 6px;
            letter-spacing: 1px;
            font-weight: 1000;
            margin: 30px 0px;
        }
        .applied-jobs-hyperlink {
            text-decoration: none;
        }
        .applied-jobs-hyperlink:hover, .applied-jobs-hyperlink:active {
            text-decoration: underline;
        }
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
        .saved-jobs-option {
            font-size: 30px;
            word-spacing: 6px;
            letter-spacing: 1px;
            font-weight: 1000;
            margin: 30px 0px;
        }
        .saved-jobs-hyperlink {
            text-decoration: none;
        }
        .saved-jobs-hyperlink:hover, .saved-jobs-hyperlink:active {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="dashboard-header">
        <div class="dashboard-title">Job Seeker Dashboard</div>
        <div class="logout-button-container">
            <form action="logout.php" method="post">
                <button class="logout-button" type="submit">Logout</button>
            </form>
        </div>
    </div>
    <div style="display: flex; justify-content: center; margin: 30px 0;">
        <a href="job-listings.php">
            <button class="job-listings-button">View All Job Listings</button>
        </a>
    </div>

    <!-- Profile Section -->
    <div class="edit-profile">
        <div class="edit-page-option">
            <a class="edit-hyperlink" href="jobers-account.php">Edit Profile ⇨</a>
        </div>
        <div class="info-container" style="display: flex;">
            <div class="info-name">Name:</div>
            <div class="name"><?php echo htmlspecialchars($full_name); ?></div>
        </div>
        <div class="info-container" style="display: flex;">
            <div class="info-email">Email:</div>
            <div class="email"><?php echo htmlspecialchars($email); ?></div>
        </div>
        <div class="info-container" style="display: flex;">
            <div class="info-edu">Education:</div>
            <div class="edu" style="display: grid; grid-template-columns: 1fr; row-gap: 15px;">
                <?php
                $edu_stmt = $conn->prepare("SELECT degree, institution, year_to, grade FROM Education WHERE seeker_id = ?");
                $edu_stmt->bind_param("i", $seeker_id);
                $edu_stmt->execute();
                $edu_result = $edu_stmt->get_result();
                if ($edu_result->num_rows > 0) {
                    while ($edu = $edu_result->fetch_assoc()) {
                        echo "<div class='edu-item' style='display: flex;'>
                                <div class='edu-degree'>" . htmlspecialchars($edu['degree']) . "</div>
                                <div class='edu-institute'>" . htmlspecialchars($edu['institution']) . "</div>
                                <div class='edu-completion'>" . htmlspecialchars($edu['year_to']) . " (CGPA: " . htmlspecialchars($edu['grade']) . ")</div>
                              </div>";
                    }
                } else {
                    echo "<div>No education records found.</div>";
                }
                $edu_stmt->close();
                ?>
            </div>
        </div>
        <div class="info-container" style="display: flex;">
            <div class="info-work">Work Experience:</div>
            <div class="work" style="display: grid; grid-template-columns: 1fr;">
                <?php
                $exp_stmt = $conn->prepare("SELECT company_name, role, start_date, end_date FROM Experience WHERE seeker_id = ?");
                $exp_stmt->bind_param("i", $seeker_id);
                $exp_stmt->execute();
                $exp_result = $exp_stmt->get_result();
                if ($exp_result->num_rows > 0) {
                    while ($exp = $exp_result->fetch_assoc()) {
                        $start = date("M Y", strtotime($exp['start_date']));
                        $end = $exp['end_date'] ? date("M Y", strtotime($exp['end_date'])) : "Present";
                        $duration = $start . " - " . $end;
                        echo "<div class='work-item' style='display: flex;'>
                                <div class='work-title'>" . htmlspecialchars($exp['role']) . "</div>
                                <div class='work-company'>" . htmlspecialchars($exp['company_name']) . "</div>
                                <div class='work-years'>" . $duration . "</div>
                              </div>";
                    }
                } else {
                    echo "<div>No work experience found.</div>";
                }
                $exp_stmt->close();
                ?>
            </div>
        </div>
        <div class="info-container" style="display: flex;">
            <div class="info-skill">Skill:</div>
            <div class="skill" style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr;">
                <?php
                $skill_stmt = $conn->prepare("SELECT skill_name, proficiency FROM Skills WHERE seeker_id = ?");
                $skill_stmt->bind_param("i", $seeker_id);
                $skill_stmt->execute();
                $skill_result = $skill_stmt->get_result();
                if ($skill_result->num_rows > 0) {
                    while ($skill = $skill_result->fetch_assoc()) {
                        echo "<div class='skill-item'>" . htmlspecialchars($skill['skill_name']) . " - " . htmlspecialchars($skill['proficiency']) . "</div>";
                    }
                } else {
                    echo "<div>No skills added yet.</div>";
                }
                $skill_stmt->close();
                ?>
            </div>
        </div>
    </div>

    <!-- Applied Jobs Section -->
    <div class="applied-jobs-section">
        <div class="applied-jobs-option">
            <a class="applied-jobs-hyperlink" href="applied-jobs.php">Applied Jobs List ⇨</a>
        </div>
        <div class="applied-job-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
            <?php if ($appliedResult->num_rows > 0): ?>
                <?php while ($row = $appliedResult->fetch_assoc()): ?>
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

    <!-- Saved Jobs Section -->
    <div class="saved-jobs-section">
        <div class="saved-jobs-option">
            <a class="saved-jobs-hyperlink" href="saved-jobs.php">Saved Jobs List ⇨</a>
        </div>
        <div class="saved-jobs-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
            <?php if ($savedResult->num_rows > 0): ?>
                <?php while ($row = $savedResult->fetch_assoc()): ?>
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

</body>
</html>
<?php
$appliedStmt->close();
$savedStmt->close();
$conn->close();
?>