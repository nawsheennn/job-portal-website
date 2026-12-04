<?php
include 'connect.php';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $company = $_POST['company'];
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    $c_pass = $_POST['c_pass'];

    if ($pass !== $c_pass) {
        echo "<script>alert('Passwords do not match');</script>";
    } else {
        // Encrypt password
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

        // Insert into Employers table with is_approved = 0
        $stmt = $conn->prepare("INSERT INTO Employers (name, company_name, email, password, is_approved) VALUES (?, ?, ?, ?, 0)");
        $stmt->bind_param("ssss", $name, $company, $email, $hashed_pass);

        if ($stmt->execute()) {
            echo "<script>alert('Registration successful. Wait for admin approval.'); window.location.href='employers-login.php';</script>";
        } else {
            echo "<script>alert('Email already exists or registration failed.');</script>";
        }

        $stmt->close();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>

    <link rel="stylesheet" href="style.css">
    

</head>
<body>
    <header class="header">
        <section class="flex">
            <a href="home.html" class="logo" style="font-size: 3.5rem;">
                Earnbread
            </a>
            <nav class="navbar">
                <a href="index.html" target="_blank">Home</a>
                <a href="about.html">About Us</a>
                <a href="jobs.html">Jobs</a>
                <a href="employers-login.php" >Employers</a>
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
            <!-- <a href="#" class="btn" style="margin-top: 0;">Post Job</a> -->
        </section>
    </header>
    
   <div class="account-form-container">
    <section class="account-form">
        <form action="" method="post">
        <h3>Find the best candidates for your company with us</h3>
        <input type="text" required name="name" maxlength="20" placeholder="enter your name"
        class="input">
        <input type="text" required name="company" maxlength="20" placeholder="enter your company"
        class="input">
        <input type="email" required name="email" maxlength="50" placeholder="enter your email"
        class="input">
        <input type="password" required name="pass" maxlength="20" placeholder="enter your password"
        class="input">
        <input type="password" required name="c_pass" maxlength="20" placeholder="confirm your password"
        class="input">
        <p>Already have an account?
            <a href="employers-login.php">Login NOW</a>
        </p>
        <input type="submit" value="Register now" name="submit" class="btn">
    </form>
    </section>
   </div>

    <footer class="footer">
        <section class="grid">
            <div class="box">
                <h3>
                    Quick links
                </h3>
                <a href="home.html">Home</a>
                <a href="about.html">About Us</a>
                <a href="jobs.html">Jobs</a>
               
            </div>
            <div class="box">
                <h3>Extra links</h3>
            <a href="employers-login.php">Employers</a>
            <a href="jobers-login.php">Login</a>
            <a href="jobers-signup.php">Signup</a>
            <a href="post-a_job.php">Post Job</a>
        </div>
        </section>
        <div class="credit">
            &copy; copyright @2025 by <span>Pookie</span> | all rights reserved!
        </div>
    </footer>

<script src="script.js"></script>

</body>
</html>