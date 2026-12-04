<?php
// session_start();
include 'connect.php';

// Redirect if job seeker not logged in
if (!isset($_SESSION['seeker_id'])) {
    header("Location: jobers-login.php");
    exit();
}

try {
    $conn = new PDO("mysql:host=localhost;dbname=job_portal", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Base query to get approved jobs that aren't archived
$sql = "SELECT j.*, e.company_name FROM Jobs j 
        JOIN Employers e ON j.employer_id = e.employer_id
        WHERE j.is_approved = 1 AND j.archived = 0";
$params = [];

// Search functionality
if (!empty($_GET['search'])) {
    $search = '%' . $_GET['search'] . '%';
    $sql .= " AND (j.title LIKE :search OR j.description LIKE :search OR j.skills LIKE :search)";
    $params[':search'] = $search;
}

// Minimum salary filter
if (!empty($_POST["min_salary"])) {
    $min_salary = $_POST["min_salary"];
    $sql .= " AND j.salary >= :min_salary";
    $params[':min_salary'] = $min_salary;
}

// Maximum salary filter
if (!empty($_POST["max_salary"])) {
    $max_salary = $_POST["max_salary"];
    $sql .= " AND j.salary <= :max_salary";
    $params[':max_salary'] = $max_salary;
}

// Industry filter
if (!empty($_POST['industry'])) {
    $industry = $_POST['industry'];
    $sql .= " AND j.industry = :industry";
    $params[':industry'] = $industry;
}

// Job type filters (employment mode)
$employment_modes = [];
if (isset($_POST['mode_of_emp_1'])) $employment_modes[] = "full time";
if (isset($_POST['mode_of_emp_2'])) $employment_modes[] = "part time";
if (isset($_POST['mode_of_emp_3'])) $employment_modes[] = "freelancer";

if (!empty($employment_modes)) {
    $placeholders = implode(',', array_fill(0, count($employment_modes), '?'));
    $sql .= " AND j.job_type IN ($placeholders)";
    $params = array_merge($params, $employment_modes);
}

// Location filter
if (!empty($_POST['district'])) {
    $district = $_POST['district'];
    $sql .= " AND j.location = :district";
    $params[':district'] = $district;
}

// Date posted filters
if (!empty($_POST["min_date_posted"])) {
    $min_date_posted = $_POST["min_date_posted"];
    $sql .= " AND j.date_posted >= :min_date_posted";
    $params[':min_date_posted'] = $min_date_posted;
}

if (!empty($_POST["max_date_posted"])) {
    $max_date_posted = $_POST["max_date_posted"];
    $sql .= " AND j.date_posted <= :max_date_posted";
    $params[':max_date_posted'] = $max_date_posted;
}

// Seniority level filter
if (!empty($_POST["seniority_level"]) && $_POST["seniority_level"] != "any") {
    $seniority_level = $_POST["seniority_level"];
    $sql .= " AND j.seniority_level = :seniority_level";
    $params[':seniority_level'] = $seniority_level;
}

// Sorting
$sort_by = "j.date_posted DESC"; // default sorting
if (!empty($_POST['sort_by'])) {
    switch ($_POST['sort_by']) {
        case 'salary':
            $sort_by = "CAST(j.salary AS DECIMAL(10,2)) DESC";
            break;
        case 'date_posted':
        default:
            $sort_by = "j.date_posted DESC";
            break;
    }
}
$sql .= " ORDER BY $sort_by";

try {
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Query failed: " . $e->getMessage());
}

// Handle saving jobs
// $save_message = '';
// if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_job'])) {
//     $job_id = $_POST['job_id'];
//     $seeker_id = $_SESSION['seeker_id'];
    
//     // Check if job is already saved
//     $check_stmt = $conn->prepare("SELECT * FROM SavedJobs WHERE seeker_id = ? AND job_id = ?");
//     $check_stmt->execute([$seeker_id, $job_id]);
    
//     if ($check_stmt->rowCount() == 0) {
//         // Save the job
//         $insert_stmt = $conn->prepare("INSERT INTO SavedJobs (seeker_id, job_id) VALUES (?, ?)");
//         $insert_stmt->execute([$seeker_id, $job_id]);
        
//         $save_message = "Job saved successfully!";
//     } else {
//         $save_message = "This job is already in your saved list.";
//     }
// }
// Handle saving jobs
$save_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_job'])) {
    $job_id = $_POST['job_id'];
    $seeker_id = $_SESSION['seeker_id'];
    
    // Check if job is already saved
    $check_stmt = $conn->prepare("SELECT * FROM SavedJobs WHERE seeker_id = ? AND job_id = ?");
    $check_stmt->execute([$seeker_id, $job_id]);
    
    if ($check_stmt->rowCount() == 0) {
        // Save the job
        $insert_stmt = $conn->prepare("INSERT INTO SavedJobs (seeker_id, job_id, saved_at) VALUES (?, ?, NOW())");
        $insert_stmt->execute([$seeker_id, $job_id]);
        
        $save_message = "Job saved successfully!";
    } else {
        $save_message = "This job is already in your saved list.";
    }
    
    // Redirect to avoid form resubmission
    header("Location: job-listings.php?save_message=" . urlencode($save_message));
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Listings</title>
    <style>
        body {
            margin: 0px;
            background-color: beige;
            font-family: Arial, sans-serif;
        }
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
        .dashboard-btn {
            padding: 10px 20px;
            background-color: #2980b9;
            color: white;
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
        .dashboard-btn:hover {
            background-color: #3498db;
        }
        .filter-and-listing-container {
            display: grid; 
            grid-template-columns: 3fr 7fr; 
            min-height: 100vh;
        }
        .filter-section {
            background-color: rgb(206, 229, 206);
            padding: 20px;
            overflow-y: auto;
        }
        .filter-container {
            padding: 15px;
        }
        .filter-by {
            padding: 12px 0px;
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 2px;
            word-spacing: 4px;
        }
        .filter-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .filter-input {
            margin-bottom: 15px;
        }
        .filter-input input, 
        .filter-input select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .submit-button {
            padding: 12px 15px;
            font-size: 18px;
            background-color: #0e5623;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        .submit-button:hover {
            background-color: #1a7d36;
        }
        .jobs-section {
            padding: 20px;
            overflow-y: auto;
        }
        .jobs-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }
        .job-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 20px;
        }
        .job-title {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #0e5623;
        }
        .job-company {
            font-size: 18px;
            color: #555;
            margin-bottom: 10px;
        }
        .job-meta {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
            font-size: 16px;
            color: #666;
        }
        .job-meta div {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .job-description {
            margin-top: 15px;
            line-height: 1.6;
        }
        .job-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .apply-btn, .save-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        .apply-btn {
            background-color: #0e5623;
            color: white;
        }
        .apply-btn:hover {
            background-color: #1a7d36;
        }
        .save-btn {
            background-color: #2980b9;
            color: white;
        }
        .save-btn:hover {
            background-color: #3498db;
        }
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
            text-align: center;
        }
        .success {
            background-color: #dff0d8;
            color: #3c763d;
        }
        .error {
            background-color: #f2dede;
            color: #a94442;
        }
        .search-container {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }
        .search-input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .search-btn {
            padding: 10px 20px;
            background-color: #0e5623;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="dashboard-header">
        <h1>Job Listings</h1>
        <div class="dashboard-actions">
            <a href="job-seeker-dashboard.php" class="dashboard-btn">
                Return to Dashboard
            </a>
        </div>
    </div>

    <div class="filter-and-listing-container">
        <div class="filter-section">
            <form action="job-listings.php" method="POST">
                <div class="filter-container">
                    <input type="submit" name="filter_sort" value="Apply Filters" class="submit-button">
                </div>

                <div class="filter-by">Sort By:</div>
                <div class="filter-container">
                    <div class="filter-input" style="display: grid; grid-template-columns: 1fr 19fr;">
                        <input type="radio" name="sort_by" value="date_posted" checked>
                        <div>Date Posted</div>
                        <input type="radio" name="sort_by" value="salary">
                        <div>Salary</div>
                    </div>     
                </div>

                <div class="filter-by">Filter By:</div>
                <div class="filter-container">
                    <div class="filter-title">Salary Range</div>
                    <div class="filter-input">
                        <input type="number" name="min_salary" placeholder="Minimum" min="0" max="500000">
                        –
                        <input type="number" name="max_salary" placeholder="Maximum" min="0" max="500000">
                    </div>
                </div>
            
                <div class="filter-container">
                    <div class="filter-title">Industry</div>
                    <div class="filter-input">
                        <select name="industry" id="industry">
                            <option value="">Any Industry</option>
                            <option value="Education">Education</option>
                            <option value="Healthcare">Healthcare</option>
                            <option value="Information Technology">Information Technology</option>
                            <option value="Pharmacy">Pharmacy</option>
                            <option value="Engineering">Engineering</option>
                        </select>
                    </div>        
                </div>
            
                <div class="filter-container">
                    <div class="filter-title">Employment Type</div>
                    <div class="filter-input" style="display: grid; grid-template-columns: 1fr 19fr;">
                        <input type="checkbox" name="mode_of_emp_1" value="full time">
                        <div>Full Time</div>
                        <input type="checkbox" name="mode_of_emp_2" value="part time">
                        <div>Part Time</div>
                        <input type="checkbox" name="mode_of_emp_3" value="freelancer">
                        <div>Contract/Freelancer</div>
                    </div>        
                </div>
            
                <div class="filter-container">
                    <div class="filter-title">Location</div>
                    <div class="filter-input">
                        <select name="district" id="districts">
                            <option value="">Any Location</option>
                            <option value="Barishal">Barishal</option>
                            <option value="Chittagong">Chattogram/Chittagong</option>
                            <option value="Dhaka">Dhaka</option>
                            <option value="Khulna">Khulna</option>
                            <option value="Mymensingh">Mymensingh</option>
                            <option value="Rajshahi">Rajshahi</option>
                            <option value="Rangpur">Rangpur</option>
                            <option value="Sylhet">Sylhet</option>
                        </select>
                    </div>        
                </div>
            
                <div class="filter-container">
                    <div class="filter-title">Date Posted</div>
                    <div class="filter-input">
                        <input type="date" name="min_date_posted" min="2023-01-01" max="<?php echo date('Y-m-d'); ?>">
                        –
                        <input type="date" name="max_date_posted" min="2023-01-01" max="<?php echo date('Y-m-d'); ?>">
                    </div>        
                </div>
            
                <div class="filter-container">
                    <div class="filter-title">Seniority Level</div>
                    <div class="filter-input" style="display: grid; grid-template-columns: 1fr 19fr;">
                        <input type="radio" name="seniority_level" value="any" checked>
                        <div>Any</div>
                        <input type="radio" name="seniority_level" value="internship">
                        <div>Internship</div>
                        <input type="radio" name="seniority_level" value="entry level">
                        <div>Entry Level</div>
                        <input type="radio" name="seniority_level" value="junior">
                        <div>Junior</div>
                        <input type="radio" name="seniority_level" value="senior">
                        <div>Senior</div>
                        <input type="radio" name="seniority_level" value="executive">
                        <div>Executive</div>
                    </div>        
                </div>
            </form>
        </div>

        <div class="jobs-section">
            <div class="search-container">
                <form method="GET" action="job-listings.php" style="display: flex; width: 100%;">
                    <input type="text" name="search" placeholder="Search jobs..." class="search-input" 
                           value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                    <button type="submit" class="search-btn">Search</button>
                </form>
            </div>

            <?php if ($save_message): ?>
                <div class="message <?php echo strpos($save_message, 'successfully') !== false ? 'success' : 'error'; ?>">
                    <?php echo $save_message; ?>
                </div>
            <?php endif; ?>

            <div class="jobs-grid">
                <?php if (!empty($results)): ?>
                    <?php foreach ($results as $job): ?>
                        <div class="job-card">
                            <div class="job-title"><?php echo htmlspecialchars($job['title']); ?></div>
                            <div class="job-company"><?php echo htmlspecialchars($job['company_name']); ?></div>
                            
                            <div class="job-meta">
                                <div>
                                    <span class="material-symbols-outlined">work</span>
                                    <?php echo htmlspecialchars($job['job_type']); ?>
                                </div>
                                <div>
                                    <span class="material-symbols-outlined">location_on</span>
                                    <?php echo htmlspecialchars($job['location']); ?>
                                </div>
                                <div>
                                    <span class="material-symbols-outlined">payments</span>
                                    <?php echo htmlspecialchars($job['salary']); ?>
                                </div>
                            </div>
                            
                            <details>
                                <summary>Job Description</summary>
                                <div class="job-description">
                                    <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($job['description'])); ?></p>
                                    <p><strong>Responsibilities:</strong> <?php echo nl2br(htmlspecialchars($job['job_responsibilities'])); ?></p>
                                    <p><strong>Requirements:</strong> <?php echo nl2br(htmlspecialchars($job['required_qualifications'])); ?></p>
                                    <p><strong>Skills:</strong> <?php echo nl2br(htmlspecialchars($job['skills'])); ?></p>
                                </div>
                            </details>
                            
                            <div class="job-actions">
                                <form method="GET" action="application.php" style="display: inline;">
                                    <input type="hidden" name="job_id" value="<?php echo $job['job_id']; ?>">
                                    <button type="submit" class="apply-btn">Apply Now</button>
                                </form>
                                
                                <form method="POST" action="job-listings.php" style="display: inline;">
                                    <input type="hidden" name="job_id" value="<?php echo $job['job_id']; ?>">
                                    <button type="submit" name="save_job" class="save-btn">Save Job</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="job-card">
                        <div class="job-title">No jobs found matching your criteria</div>
                        <div class="job-description">Try adjusting your filters or search terms.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>