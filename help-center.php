<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help Center - Earnbread</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .help-container {
            max-width: 1000px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .help-title {
            font-size: 28px;
            font-weight: bold;
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .search-help {
            margin-bottom: 30px;
        }
        
        .search-help input {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        
        .faq-section {
            margin-bottom: 30px;
        }
        
        .faq-section h2 {
            font-size: 22px;
            color: #3a5a40;
            margin-bottom: 15px;
            padding-bottom: 5px;
            border-bottom: 1px solid #eee;
        }
        
        .faq-item {
            margin-bottom: 15px;
            border: 1px solid #eee;
            border-radius: 5px;
            overflow: hidden;
        }
        
        .faq-question {
            padding: 15px;
            background-color: #f9f9f9;
            cursor: pointer;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .faq-question:hover {
            background-color: #f0f0f0;
        }
        
        .faq-answer {
            padding: 15px;
            display: none;
            background-color: #fff;
        }
        
        .faq-answer p {
            margin-bottom: 10px;
        }
        
        .contact-prompt {
            background-color: #f5f5f5;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            margin-top: 30px;
        }
        
        .contact-prompt a {
            color: #3a5a40;
            font-weight: bold;
        }
        
        .categories {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .category-card {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .category-card h3 {
            color: #3a5a40;
            margin-bottom: 10px;
        }
    </style>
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

    <div class="help-container">
        <h1 class="help-title">Help Center</h1>
        
        <div class="search-help">
            <input type="text" placeholder="Search our help articles..." id="help-search">
        </div>
        
        <div class="categories">
            <div class="category-card">
                <h3>Getting Started</h3>
                <p>Learn how to create an account and get started</p>
            </div>
            <div class="category-card">
                <h3>Job Search</h3>
                <p>Find and apply for jobs</p>
            </div>
            <div class="category-card">
                <h3>Employer Tools</h3>
                <p>Post jobs and manage applicants</p>
            </div>
            <div class="category-card">
                <h3>Account Settings</h3>
                <p>Manage your profile and preferences</p>
            </div>
        </div>
        
        <div class="faq-section">
            <h2>Frequently Asked Questions</h2>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>How do I create an account?</span>
                    <span>+</span>
                </div>
                <div class="faq-answer">
                    <p>To create an account, click on the "Signup" button in the top navigation. You'll need to provide some basic information like your name, email address, and create a password.</p>
                    <p>After submitting the form, you'll receive a confirmation email to verify your account.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>How do I apply for a job?</span>
                    <span>+</span>
                </div>
                <div class="faq-answer">
                    <p>To apply for a job:</p>
                    <ol>
                        <li>Find a job you're interested in on our Jobs page</li>
                        <li>Click on the job title to view details</li>
                        <li>Click the "Apply Now" button</li>
                        <li>Follow the instructions to submit your application</li>
                    </ol>
                    <p>Make sure your profile is complete before applying!</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>How do I post a job as an employer?</span>
                    <span>+</span>
                </div>
                <div class="faq-answer">
                    <p>Employers need to register for an account first. After logging in:</p>
                    <ol>
                        <li>Go to your employer dashboard</li>
                        <li>Click "Post a New Job"</li>
                        <li>Fill out all required job details</li>
                        <li>Submit the job for approval</li>
                    </ol>
                    <p>Our team will review your job posting before it goes live.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>Why is my account not approved yet?</span>
                    <span>+</span>
                </div>
                <div class="faq-answer">
                    <p>All new accounts go through a verification process to ensure the quality and security of our platform.</p>
                    <p>This typically takes 1-2 business days. You'll receive an email notification once your account is approved.</p>
                    <p>If it's been longer than 2 days, please contact our support team.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>How can I update my profile information?</span>
                    <span>+</span>
                </div>
                <div class="faq-answer">
                    <p>To update your profile:</p>
                    <ol>
                        <li>Log in to your account</li>
                        <li>Go to your profile page</li>
                        <li>Click "Edit Profile"</li>
                        <li>Make your changes and save</li>
                    </ol>
                    <p>Keeping your profile updated increases your chances with employers!</p>
                </div>
            </div>
        </div>
        
        <div class="contact-prompt">
            <p>Didn't find what you're looking for? <a href="contact-us.php">Contact our support team</a> for personalized assistance.</p>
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

    <script>
        // FAQ toggle functionality
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const answer = question.nextElementSibling;
                const isOpen = answer.style.display === 'block';
                
                // Close all answers first
                document.querySelectorAll('.faq-answer').forEach(ans => {
                    ans.style.display = 'none';
                    ans.previousElementSibling.querySelector('span:last-child').textContent = '+';
                });
                
                // Open clicked one if it wasn't open
                if (!isOpen) {
                    answer.style.display = 'block';
                    question.querySelector('span:last-child').textContent = '-';
                }
            });
        });
        
        // Simple search functionality
        document.getElementById('help-search').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const faqItems = document.querySelectorAll('.faq-item');
            
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question').textContent.toLowerCase();
                const answer = item.querySelector('.faq-answer').textContent.toLowerCase();
                
                if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    </script>
    <script src="script.js">
 </script> 
</body>
</html>