<?php
include 'connect.php';

$seeker_id = $_GET['seeker_id'];

$stmt = $conn->prepare("SELECT * FROM Education WHERE seeker_id = ?");
$stmt->bind_param("i", $seeker_id);
$stmt->execute();
$result = $stmt->get_result();

$education = [];
while ($row = $result->fetch_assoc()) {
    $education[] = $row;
}

echo json_encode($education);

$stmt->close();
$conn->close();
?>
