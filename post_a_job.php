<?php

include 'connect.php';

// Redirect if employer not logged in
if (!isset($_SESSION['employer_id'])) {
    header("Location: employers-login.php");
    exit();
}

$employer_id = $_SESSION['employer_id'];
$message = '';

try {
    $conn = new PDO("mysql:host=localhost;dbname=job_portal", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch company name
    $stmt = $conn->prepare("SELECT company_name FROM Employers WHERE employer_id = ?");
    $stmt->execute([$employer_id]);
    $company = $stmt->fetch(PDO::FETCH_ASSOC)['company_name'] ?? 'Unknown Company';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Collect and validate form inputs
        $title = trim($_POST['title'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $salary = trim($_POST['salary'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $job_type = trim($_POST['job_type'] ?? '');
        $job_responsibilities = trim($_POST['job_responsibilities'] ?? '');
        $required_qualifications = trim($_POST['required_qualifications'] ?? '');
        $skills = trim($_POST['skills'] ?? '');
        $industry = trim($_POST['industry'] ?? '');
        $seniority_level = trim($_POST['seniority_level'] ?? '');

        // Basic validation
        if (empty($title) || empty($location) || empty($salary) || empty($description) ||
            empty($job_type) || empty($job_responsibilities) || empty($required_qualifications) || empty($skills)) {
            $message = "❌ All required fields must be filled.";
        } elseif (strlen($title) > 255 || strlen($location) > 255 || strlen($salary) > 100 ||
                  strlen($job_type) > 100 || strlen($industry) > 100 || strlen($seniority_level) > 50) {
            $message = "❌ Input exceeds maximum length.";
        } else {
            // Insert job
            $stmt = $conn->prepare("INSERT INTO Jobs (
                employer_id, title, company, location, salary, description,
                job_type, job_responsibilities, required_qualifications, skills,
                industry, seniority_level
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $employer_id, $title, $company, $location, $salary, $description,
                $job_type, $job_responsibilities, $required_qualifications, $skills,
                $industry, $seniority_level
            ]);

            $message = "✅ Job posted successfully!";
        }
    }
} catch (PDOException $e) {
    $message = "❌ Failed to post job: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post a Job - Earnbread</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="style1.css"> <!-- Assuming style1.css for consistency -->
    <style>
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background-color: #f8f8f8;
            border-bottom: 1px solid #e0e0e0;
        }
        .dashboard-actions {
            display: flex;
            gap: 15px;
        }
        .dashboard-btn, .logout-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            font-size: 16px;
        }
        .dashboard-btn {
            background-color: #2980b9;
            color: white;
        }
        .dashboard-btn:hover {
            background-color: #3498db;
        }
        .logout-btn {
            background-color: #e74c3c;
            color: white;
        }
        .logout-btn:hover {
            background-color: #c0392b;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: beige;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #0e5623;
            font-size: 36px;
        }
        h2 {
            text-align: center;
            font-size: 18px;
            color: #555;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-top: 15px;
            font-weight: bold;
            color: #333;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        button {
            margin-top: 20px;
            background: #0e5623;
            color: white;
            border: none;
            padding: 12px;
            font-size: 18px;
            cursor: pointer;
            border-radius: 4px;
        }
        button:hover {
            background: #1a7d36;
        }
        .message {
            text-align: center;
            padding: 10px;
            margin: 20px 0;
            border-radius: 4px;
            font-size: 18px;
        }
        .success {
            background-color: #dff0d8;
            color: #3c763d;
        }
        .error {
            background-color: #f2dede;
            color: #a94442;
        }
    </style>
</head>
<body>
    <div class="dashboard-header">
        <h1>Post a Job</h1>
        <div class="dashboard-actions">
            <a href="employer-dashboard.php" class="dashboard-btn">
                <span class="material-symbols-outlined">dashboard</span>
                Return to Dashboard
            </a>
            <a href="logout.php" class="logout-btn">
                <span class="material-symbols-outlined">logout</span>
                Log Out
            </a>
        </div>
    </div>

    <section class="container">
        <h1>Post a Job</h1>
        <h2>Fill in the details below to post a job listing</h2>

        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, '✅') !== false ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="title">Job Title <span style="color: red;">*</span></label>
            <input type="text" id="title" name="title" value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>" required>

            <label for="location">Location <span style="color: red;">*</span></label>
            <input type="text" id="location" name="location" value="<?php echo isset($_POST['location']) ? htmlspecialchars($_POST['location']) : ''; ?>" required>

            <label for="salary">Salary Range (e.g., $50,000 - $60,000) <span style="color: red;">*</span></label>
            <input type="text" id="salary" name="salary" value="<?php echo isset($_POST['salary']) ? htmlspecialchars($_POST['salary']) : ''; ?>" required>

            <label for="description">Job Description <span style="color: red;">*</span></label>
            <textarea id="description" name="description" required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>

            <label for="job_type">Job Type <span style="color: red;">*</span></label>
            <select id="job_type" name="job_type" required>
                <option value="">Select Job Type</option>
                <option value="full time" <?php echo isset($_POST['job_type']) && $_POST['job_type'] === 'full time' ? 'selected' : ''; ?>>Full Time</option>
                <option value="part time" <?php echo isset($_POST['job_type']) && $_POST['job_type'] === 'part time' ? 'selected' : ''; ?>>Part Time</option>
                <option value="freelancer" <?php echo isset($_POST['job_type']) && $_POST['job_type'] === 'freelancer' ? 'selected' : ''; ?>>Contract/Freelancer</option>
            </select>

            <label for="job_responsibilities">Job Responsibilities <span style="color: red;">*</span></label>
            <textarea id="job_responsibilities" name="job_responsibilities" required><?php echo isset($_POST['job_responsibilities']) ? htmlspecialchars($_POST['job_responsibilities']) : ''; ?></textarea>

            <label for="required_qualifications">Required Qualifications <span style="color: red;">*</span></label>
            <textarea id="required_qualifications" name="required_qualifications" required><?php echo isset($_POST['required_qualifications']) ? htmlspecialchars($_POST['required_qualifications']) : ''; ?></textarea>

            <label for="skills">Preferred Skills <span style="color: red;">*</span></label>
            <textarea id="skills" name="skills" required><?php echo isset($_POST['skills']) ? htmlspecialchars($_POST['skills']) : ''; ?></textarea>

            <label for="industry">Industry <span style="color: red;">*</span></label>
            <select id="industry" name="industry" required>
                <option value="">Select Industry</option>
                <option value="Education" <?php echo isset($_POST['industry']) && $_POST['industry'] === 'Education' ? 'selected' : ''; ?>>Education</option>
                <option value="Healthcare" <?php echo isset($_POST['industry']) && $_POST['industry'] === 'Healthcare' ? 'selected' : ''; ?>>Healthcare</option>
                <option value="Information Technology" <?php echo isset($_POST['industry']) && $_POST['industry'] === 'Information Technology' ? 'selected' : ''; ?>>Information Technology</option>
                <option value="Pharmacy" <?php echo isset($_POST['industry']) && $_POST['industry'] === 'Pharmacy' ? 'selected' : ''; ?>>Pharmacy</option>
                <option value="Engineering" <?php echo isset($_POST['industry']) && $_POST['industry'] === 'Engineering' ? 'selected' : ''; ?>>Engineering</option>
            </select>

            <label for="seniority_level">Seniority Level <span style="color: red;">*</span></label>
            <select id="seniority_level" name="seniority_level" required>
                <option value="">Select Seniority Level</option>
                <option value="internship" <?php echo isset($_POST['seniority_level']) && $_POST['seniority_level'] === 'internship' ? 'selected' : ''; ?>>Internship</option>
                <option value="entry level" <?php echo isset($_POST['seniority_level']) && $_POST['seniority_level'] === 'entry level' ? 'selected' : ''; ?>>Entry Level</option>
                <option value="junior" <?php echo isset($_POST['seniority_level']) && $_POST['seniority_level'] === 'junior' ? 'selected' : ''; ?>>Junior</option>
                <option value="senior" <?php echo isset($_POST['seniority_level']) && $_POST['seniority_level'] === 'senior' ? 'selected' : ''; ?>>Senior</option>
                <option value="executive" <?php echo isset($_POST['seniority_level']) && $_POST['seniority_level'] === 'executive' ? 'selected' : ''; ?>>Executive</option>
            </select>

            <button type="submit">Submit</button>
        </form>
    </section>
</body>
</html>