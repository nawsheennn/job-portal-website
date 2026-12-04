<?php
include 'connect.php';

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $pass = $_POST['pass'];

    $stmt = $conn->prepare("SELECT * FROM JobSeekers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($pass, $user['password'])) {
            if ($user['is_approved']) {
                session_start();
                $_SESSION['seeker_id'] = $user['seeker_id'];
                // Redirect to the job seeker dashboard
                header("Location: job-seeker-dashboard.php"); // Make sure this page exists
                exit();
            } else {
                echo "<script>alert('Account pending approval by admin.');</script>";
            }
        } else {
            echo "<script>alert('Invalid password');</script>";
        }
    } else {
        echo "<script>alert('Email not registered');</script>";
    }
}
?>

<!-- HTML form remains the same -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Seeker Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <section class="flex">
            <a href="home.html" class="logo" style="font-size: 3.5rem;">Earnbread</a>
            <nav class="navbar">
                <a href="index.html">Home</a>
                <a href="about.html">About Us</a>
                <a href="jobs.html">Jobs</a>
                <a href="employers-login.php">Employers</a>
                <a href="jobers-login.php">Login</a>
                <a href="jobers-signup.php">Signup</a>
            </nav>
            <div class="menu-container">
                <div class="hamburger-menu" onclick="toggleMenu()">
                    ☰
                </div>
                <ul class="menu-list" id="menuList">
                    <li><a href="contact-us.php">Contact Us</a></li>
                    <li><a href="help-center.php">Help Center</a></li>
                    <li><a href="admin-login.php">Admin</a></li>

                </ul>
            </div>
        </section>
    </header>
    
    <div class="account-form-container">
        <section class="account-form">
            <form action="" method="post">
                <h3>Welcome Back, Job Seeker!</h3>
                <input type="email" required name="email" maxlength="50" placeholder="Enter your email" class="input">
                <input type="password" required name="pass" maxlength="20" placeholder="Enter your password" class="input">
                <p>Don't have an account? <a href="jobers-signup.php">Register NOW</a></p>
                <input type="submit" value="Login Now" name="submit" class="btn">
            </form>
        </section>
    </div>
    
    <footer class="footer">
        <section class="grid">
            <div class="box">
                <h3>Quick Links</h3>
                <a href="home.html">Home</a>
                <a href="about.html">About Us</a>
                <a href="jobs.html">Jobs</a>
            </div>
            <div class="box">
                <h3>Extra Links</h3>
                <a href="employers-login.html">Employers</a>
                <a href="jobers-login.php">Login</a>
                <a href="jobers-signup.php">Signup</a>
                <a href="post_a_job.php">Post Job</a>
            </div>
        </section>
        <div class="credit">&copy; 2025 by <span>Pookie</span> | All rights reserved!</div>
    </footer>
    <script src="script.js"></script>
</body>
</html>
