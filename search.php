<?php
include 'connect.php'; // Include database connection

// Get the search query from the GET request
$query = isset($_GET['query']) ? trim($_GET['query']) : '';

$jobs = [];
if (!empty($query)) {
    // Sanitize the query to prevent SQL injection
    $query = $conn->real_escape_string($query);
    
    // Search for jobs where title, company, or location matches the query
    // Only show approved and non-archived jobs
    $sql = "SELECT job_id, title, company, location, salary, job_type, date_posted 
            FROM Jobs 
            WHERE (title LIKE '%$query%' 
                OR company LIKE '%$query%' 
                OR location LIKE '%$query%')
                AND is_approved = 1 
                AND archived = 0";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $jobs[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <section class="flex">
            <a href="index.html" class="logo" style="font-size: 3.5rem;">Earnbread</a>
            <nav class="navbar">
                <a href="index.html">Home</a>
                <a href="about.html" target="_blank">About Us</a>
                <a href="jobs.html" target="_blank">Jobs</a>
                <a href="employers-login.php" target="_blank">Employers</a>
                <a href="jobers-login.php" target="_blank">Login</a>
                <a href="jobers-signup.php" target="_blank">Signup</a>
            </nav>
            <div class="menu-container">
                <div class="hamburger-menu" onclick="toggleMenu()">☰</div>
                <ul class="menu-list" id="menuList">
                    <li><a href="contact-us.php">Contact Us</a></li>
                    <li><a href="help_center.php">Help Center</a></li>
                    <li><a href="admin-login.php">Admin</a></li>
                </ul>
            </div>
        </section>
    </header>

    <section class="search-results">
        <h2>Search Results for "<?php echo htmlspecialchars($query); ?>"</h2>
        <?php if (empty($jobs)): ?>
            <p>No jobs found matching your search.</p>
            <p><a href="index.html" class="btn">Back to Home</a></p>
        <?php else: ?>
            <div class="job-listings">
                <?php foreach ($jobs as $job): ?>
                    <div class="job-card">
                        <h3><?php echo htmlspecialchars($job['title']); ?></h3>
                        <p><strong>Company:</strong> <?php echo htmlspecialchars($job['company']); ?></p>
                        <p><strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p>
                        <p><strong>Salary:</strong> <?php echo htmlspecialchars($job['salary']); ?></p>
                        <p><strong>Job Type:</strong> <?php echo htmlspecialchars($job['job_type']); ?></p>
                        <p><strong>Posted:</strong> <?php echo htmlspecialchars($job['date_posted']); ?></p>
                        <p class="login-notice">
                            To apply for this job, please <a href="jobers-login.php">log in</a> or <a href="jobers-signup.php">sign up</a>.
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
            <p><a href="index.html" class="btn">Back to Home</a></p>
        <?php endif; ?>
    </section>

    <footer class="footer">
        <section class="grid">
            <div class="box">
                <h3>Quick links</h3>
                <a href="index.html">Home</a>
                <a href="about.html">About Us</a>
                <a href="jobs.html">Jobs</a>
            </div>
            <div class="box">
                <h3>Extra links</h3>
                <a href="employers-login.php">Employers</a>
                <a href="jobers-login.php">Login</a>
                <a href="jobers-signup.php">Signup</a>
                <a href="post_a_job.php">Post Job</a>
            </div>
        </section>
        <div class="credit">
            © copyright @2025 by <span>Pookie</span> | all rights reserved!
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>