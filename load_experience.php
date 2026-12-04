<?php
include 'connect.php';

$seeker_id = $_GET['seeker_id'];

$stmt = $conn->prepare("SELECT * FROM Experience WHERE seeker_id = ?");
$stmt->bind_param("i", $seeker_id);
$stmt->execute();
$result = $stmt->get_result();

$experience = [];
while ($row = $result->fetch_assoc()) {
    $experience[] = $row;
}

echo json_encode($experience);

$stmt->close();
$conn->close();
?>
