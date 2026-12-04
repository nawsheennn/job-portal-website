<?php
include 'connect.php';

// Admin Table
$conn->query("CREATE TABLE IF NOT EXISTS Admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
)");

// Employers Table
$conn->query("CREATE TABLE IF NOT EXISTS Employers (
    employer_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    company_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    is_approved BOOLEAN DEFAULT FALSE
)");

// Job Seekers Table
$conn->query("CREATE TABLE IF NOT EXISTS JobSeekers (
    seeker_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15),
    password VARCHAR(255) NOT NULL,
    is_approved BOOLEAN DEFAULT FALSE
)");

$conn->query("CREATE TABLE IF NOT EXISTS Education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seeker_id INT NOT NULL,
    degree VARCHAR(100),
    institution VARCHAR(100),
    year_from YEAR,
    year_to YEAR,
    grade VARCHAR(20),
    FOREIGN KEY (seeker_id) REFERENCES JobSeekers(seeker_id) ON DELETE CASCADE
)");

$conn->query("CREATE TABLE IF NOT EXISTS SavedJobs(
    id INT AUTO_INCREMENT PRIMARY KEY,
    seeker_id INT NOT NULL,
    job_id INT NOT NULL,
    saved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (seeker_id) REFERENCES JobSeekers(seeker_id) ON DELETE CASCADE,
    FOREIGN KEY (job_id) REFERENCES Jobs(job_id) ON DELETE CASCADE,
    UNIQUE KEY unique_save (seeker_id, job_id) 
)");

$conn->query("CREATE TABLE IF NOT EXISTS Experience (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seeker_id INT NOT NULL,
    company_name VARCHAR(100),
    role VARCHAR(100),
    start_date DATE,
    end_date DATE,
    FOREIGN KEY (seeker_id) REFERENCES JobSeekers(seeker_id) ON DELETE CASCADE
)");

$conn->query("CREATE TABLE IF NOT EXISTS Skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seeker_id INT NOT NULL,
    skill_name VARCHAR(100),
    proficiency VARCHAR(50),
    FOREIGN KEY (seeker_id) REFERENCES JobSeekers(seeker_id) ON DELETE CASCADE
)");

$conn->query("CREATE TABLE IF NOT EXISTS Preferences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seeker_id INT NOT NULL,
    preference TEXT NOT NULL,
    FOREIGN KEY (seeker_id) REFERENCES JobSeekers(seeker_id) ON DELETE CASCADE
)");

// Jobs Table
$conn->query("CREATE TABLE IF NOT EXISTS Jobs (
    job_id INT AUTO_INCREMENT PRIMARY KEY,
    employer_id INT,
    title VARCHAR(255) NOT NULL,
    company VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    salary VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    job_type VARCHAR(100) NOT NULL,
    job_responsibilities TEXT NOT NULL,
    required_qualifications TEXT NOT NULL,
    skills TEXT NOT NULL,
    is_approved TINYINT(1) DEFAULT 0,
    archived TINYINT(1) DEFAULT 0,
    date_posted DATE DEFAULT CURRENT_DATE,
    industry VARCHAR(100),
    seniority_level VARCHAR(50),
    FOREIGN KEY (employer_id) REFERENCES Employers(employer_id)
)");

// Add missing columns to Jobs table if they don't exist
try {
    $conn->query("SELECT date_posted FROM Jobs LIMIT 1");
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Unknown column') !== false) {
        $conn->query("ALTER TABLE Jobs ADD date_posted DATE DEFAULT CURRENT_DATE");
    }
}
try {
    $conn->query("SELECT industry FROM Jobs LIMIT 1");
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Unknown column') !== false) {
        $conn->query("ALTER TABLE Jobs ADD industry VARCHAR(100)");
    }
}
try {
    $conn->query("SELECT seniority_level FROM Jobs LIMIT 1");
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Unknown column') !== false) {
        $conn->query("ALTER TABLE Jobs ADD seniority_level VARCHAR(50)");
    }
}

$conn->query("CREATE TABLE Applications (


application_id INT AUTO_INCREMENT PRIMARY KEY,
job_id INT NOT NULL,
seeker_id INT NOT NULL,
full_name VARCHAR(100) NOT NULL,
email VARCHAR(100) NOT NULL,
phone VARCHAR(20) NOT NULL,
resume LONGBLOB NOT NULL,
cover_letter LONGBLOB NOT NULL,
linkedin VARCHAR(255),
portfolio VARCHAR(255),
salary_expectation VARCHAR(50),

date_applied DATE DEFAULT CURRENT_DATE,
status VARCHAR(50) DEFAULT 'Pending',

FOREIGN KEY (job_id) REFERENCES Jobs(job_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
FOREIGN KEY (seeker_id) REFERENCES JobSeekers(seeker_id) ON DELETE CASCADE
);");



$conn->query("CREATE TABLE IF NOT EXISTS Messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_read BOOLEAN DEFAULT FALSE
)");

echo "Tables created successfully!";
?>
