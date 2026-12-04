<?php
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seeker_id = $_POST['seeker_id'];
    $educations = json_decode($_POST['education'], true);

    $stmt = $conn->prepare("INSERT INTO Education (seeker_id, degree, institution, year_from, year_to, grade) VALUES (?, ?, ?, ?, ?, ?)");

    foreach ($educations as $edu) {
        $stmt->bind_param(
            "isssis",
            $seeker_id,
            $edu['degree'],
            $edu['institution'],
            $edu['startYear'],
            $edu['endYear'],
            $edu['grade']
        );
        $stmt->execute();
    }
    
    $stmt->close();
    $conn->close();

    echo json_encode(['success' => true, 'message' => 'Education saved successfully']);
}
?>
