<?php
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);
    
    $sql = "INSERT INTO Messages (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
    
    if ($conn->query($sql)) {
        $success = "Thank you for your message! We'll get back to you soon.";
    } else {
        $error = "There was an error sending your message. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Earnbread</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .contact-container {
            max-width: 1200px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .contact-title {
            font-size: 28px;
            font-weight: bold;
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .contact-content {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .contact-info {
            flex: 1;
            min-width: 300px;
            background: #f9f9f9;
            padding: 30px;
            border-radius: 8px;
        }
        
        .contact-form-container {
            flex: 1;
            min-width: 300px;
        }
        
        .contact-form {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-group label {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }
        
        .form-group input,
        .form-group textarea {
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 5px;
            transition: border 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #3a5a40;
            outline: none;
        }
        
        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        .contact-info h3 {
            font-size: 22px;
            color: #3a5a40;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #3a5a40;
        }
        
        .info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        
        .info-icon {
            font-size: 20px;
            color: #3a5a40;
            margin-right: 15px;
            margin-top: 3px;
        }
        
        .info-text h4 {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .info-text p {
            font-size: 16px;
            color: #555;
            line-height: 1.5;
        }
        
        .map-container {
            margin-top: 40px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        
        .map-container h3 {
            font-size: 22px;
            color: #3a5a40;
            margin-bottom: 15px;
            text-align: center;
        }
        
        .map-iframe {
            width: 100%;
            height: 400px;
            border: none;
        }
        
        .success-message {
            color: #3a5a40;
            background-color: #d4edda;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 16px;
        }
        
        .error-message {
            color: #721c24;
            background-color: #f8d7da;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 16px;
        }
        
        @media (max-width: 768px) {
            .contact-content {
                flex-direction: column;
            }
        }
    </style>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <section class="flex">
            <a href="index.html" class="logo" style="font-size: 3.5rem;">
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

    <div class="contact-container">
        <h1 class="contact-title">Contact Us</h1>
        
        <?php if (isset($success)): ?>
            <div class="success-message"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="contact-content">
            <div class="contact-info">
                <h3>Our Contact Information</h3>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="info-text">
                        <h4>Address</h4>
                        <p>Plot 15, Block B, Bashundhara<br>North South University<br>Dhaka 1229, Bangladesh</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="info-text">
                        <h4>Phone</h4>
                        <p>+880 12345556<br>+880 198264840 (Hotline)</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-text">
                        <h4>Email</h4>
                        <p>support@earnbread.com<br>info@earnbread.com</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="info-text">
                        <h4>Working Hours</h4>
                        <p>Sunday-Thursday: 9:00 AM - 5:00 PM<br>Friday-Saturday: Closed</p>
                    </div>
                </div>
            </div>
            
            <div class="contact-form-container">
                <form class="contact-form" method="POST" action="contact-us.php">
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <textarea id="message" name="message" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn">Send Message</button>
                </form>
            </div>
        </div>
        
        <div class="map-container">
            <h3>Our Location</h3>
            <iframe class="map-iframe" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3650.793849728712!2d90.4252143153865!3d23.81539239290033!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c7d9a0e5a6a9%3A0x1a3b1a3b1a3b1a3b!2sNorth%20South%20University!5e0!3m2!1sen!2sbd!4v1620000000000!5m2!1sen!2sbd" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>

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
                <a href="contact-us.php">Contact Us</a>
                <a href="help-center.php">Help Center</a>
            </div>
        </section>
        <div class="credit">
            &copy; copyright @2025 by <span>Pookie</span> | all rights reserved!
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>