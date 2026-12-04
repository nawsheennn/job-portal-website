
<?php
session_start();


$host = "localhost";
$username = "root";
$password = ""; 
$dbname = "job_portal";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
function getJobs($conn) {
    $employer_id = $_SESSION['employer_id'];
    $sql = "SELECT * FROM jobs WHERE employer_id = $employer_id AND archived = 0 AND is_approved = 1" ;
    return mysqli_query($conn, $sql);
}
function getArchivedJobs($conn) {
    $employer_id = $_SESSION['employer_id'];
    $sql = "SELECT * FROM jobs WHERE employer_id = $employer_id AND archived = 1";
    return mysqli_query($conn, $sql);
}




?>