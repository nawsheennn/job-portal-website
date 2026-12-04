<?php
include 'connect.php';

if (isset($_POST['submit'])) {
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $pass = $_POST['pass'];
    $c_pass = $_POST['c_pass'];

    if ($pass !== $c_pass) {
        echo "<script>alert('Passwords do not match');</script>";
    } else {
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO JobSeekers (first_name, last_name, email, phone, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $first, $last, $email, $phone, $hashed_pass);

        if ($stmt->execute()) {
            echo "<script>alert('Registration successful. Wait for admin approval.'); window.location.href='jobers-login.php';</script>";
        } else {
            echo "<script>alert('Email already exists or registration failed.');</script>";
        }

        $stmt->close();
    }
}
?>

<!--  HTML form-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Seeker Signup</title>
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
                <h3>Create a Job Seeker Account</h3>
                <input type="text" required name="first_name" maxlength="20" placeholder="First Name" class="input">
                <input type="text" required name="last_name" maxlength="20" placeholder="Last Name" class="input">
                <input type="email" required name="email" maxlength="50" placeholder="Email" class="input">
                <input type="text" required name="phone" maxlength="15" placeholder="Phone Number" class="input">
                <input type="password" required name="pass" maxlength="20" placeholder="Password" class="input">
                <input type="password" required name="c_pass" maxlength="20" placeholder="Confirm Password" class="input">
                <p>Already have an account? <a href="jobers-login.php">Login NOW</a></p>
                <input type="submit" value="Register Now" name="submit" class="btn">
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
                <a href="employers-login.php">Employers</a>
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