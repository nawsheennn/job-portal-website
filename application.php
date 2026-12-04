<?php

include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['job_id']) && !empty($_POST['job_id'])) {
        $job_id = $_POST['job_id'];
    } else {
        die("Error: Job ID is required.");
    }

    if (!isset($_SESSION['seeker_id'])) {
        die("Error: User not logged in.");
    }

    $job_seeker_id = $_SESSION['seeker_id'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $linkedin = $_POST['linkedin'] ?? null;
    $portfolio = $_POST['portfolio'] ?? null;
    $salary_expectation = $_POST['salary_expectation'] ?? null;
    $resume = file_get_contents($_FILES['resume']['tmp_name']);
    $cover_letter = file_get_contents($_FILES['cover']['tmp_name']);
    $date_applied = date('Y-m-d');
    $status = 'Pending';

    $stmt = $conn->prepare("INSERT INTO Applications (
        job_id, seeker_id, full_name, email, phone,
        resume, cover_letter, linkedin, portfolio,
        salary_expectation, date_applied, status
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("iissssssssss",
        $job_id, $job_seeker_id, $full_name, $email, $phone,
        $resume, $cover_letter, $linkedin, $portfolio,
        $salary_expectation, $date_applied, $status
    );

    if ($stmt->execute()) {
        echo "Application submitted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Application</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="account-form-container">
        <section class="account-form">
            <form action="application.php" method="POST" enctype="multipart/form-data">
                <h3>Job Application Form</h3>

                <input type="hidden" name="job_id" id="job_id"
                    value="<?php echo isset($_GET['job_id']) ? htmlspecialchars($_GET['job_id']) : ''; ?>">

                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" name="full_name" id="full_name" class="input" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" class="input" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" name="phone" id="phone" class="input" required>
                </div>

                <div class="form-group">
                    <label for="resume">Upload Resume (PDF, DOC, DOCX)</label>
                    <input type="file" name="resume" id="resume" class="input" accept=".pdf,.doc,.docx" required>
                </div>

                <div class="form-group">
                    <label for="cover_letter">Cover Letter</label>
                    <input type="file" name="cover" id="cover" class="input" accept=".pdf,.doc,.docx" required>
                </div>

                <div class="form-group">
                    <label for="linkedin">LinkedIn Profile (optional)</label>
                    <input type="url" name="linkedin" id="linkedin" class="input"
                        placeholder="https://linkedin.com/in/yourprofile">
                </div>

                <div class="form-group">
                    <label for="portfolio">Portfolio Website (optional)</label>
                    <input type="url" name="portfolio" id="portfolio" class="input"
                        placeholder="https://yourportfolio.com">
                </div>

                <div class="form-group">
                    <label for="salary_expectation">Salary Expectation (optional)</label>
                    <input type="text" name="salary_expectation" id="salary_expectation" class="input"
                        placeholder="e.g. $50,000 - $60,000">
                </div>

                

                <input type="submit" value="Submit Application" class="btn">
            </form>
        </section>
    </div>
</body>

</html>