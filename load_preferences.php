<?php
include 'connect.php';

$seeker_id = $_GET['seeker_id'];

$stmt = $conn->prepare("SELECT preference FROM Preferences WHERE seeker_id = ?");
$stmt->bind_param("i", $seeker_id);
$stmt->execute();
$result = $stmt->get_result();

$preferences = [];
while ($row = $result->fetch_assoc()) {
    $preferences[] = $row['preference'];
}

echo json_encode($preferences);

$stmt->close();
$conn->close();
?>
