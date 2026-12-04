<?php
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seeker_id = $_POST['seeker_id'];
    $skill = $_POST['skill'];
    $proficiency = $_POST['proficiency'];

    $stmt = $conn->prepare("INSERT INTO Skills (seeker_id, skill_name, proficiency) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $seeker_id, $skill, $proficiency);
    $stmt->execute();

    $stmt->close();
    $conn->close();

    echo json_encode(['success' => true, 'message' => 'Skill saved successfully']);
}
?>

