<?php
include 'connect.php';
// session_start();

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM Admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if (password_verify($pass, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['admin_id'];
            header("Location: admin-dashboard.php");
            exit();
        } else {
            echo "<script>alert('Invalid password');</script>";
        }
    } else {
        echo "<script>alert('Admin not found');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <section class="flex">
            <a href="home.html" class="logo" style="font-size: 3.5rem;">
                Earnbread
            </a>
            <nav class="navbar">
                <a href="index.html">Home</a>
                <a href="about.html">About Us</a>
                <a href="jobs.html">Jobs</a>
                <a href="employers-login.php">Employers</a>
                <a href="jobers-login.php">Login</a>
                <a href="jobers-signup.php">Signup</a>
            </nav>
        </section>
    </header>

    <div class="account-form-container">
        <section class="account-form">
            <form action="" method="post">
                <h3>Welcome Admin, Please Login</h3>
                <input type="text" name="username" required placeholder="Enter admin username" class="input">
                <input type="password" name="password" required placeholder="Enter password" class="input">
                <input type="submit" name="submit" value="Login" class="btn">
            </form>
        </section>
    </div>

    <footer class="footer">
        <section class="grid">
            <div class="box">
                <h3>Quick links</h3>
                <a href="home.html">Home</a>
                <a href="about.html">About Us</a>
                <a href="jobs.html">Jobs</a>
            </div>
            <div class="box">
                <h3>Extra links</h3>
                <a href="employers-login.php">Employers</a>
                <a href="jobers-login.php">Login</a>
                <a href="jobers-signup.php">Signup</a>
            </div>
        </section>
        <div class="credit">
            &copy; 2025 <span>Pookie</span> | All rights reserved!
        </div>
    </footer>

    <script src="script.js"></script>
</body>

