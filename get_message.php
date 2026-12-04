<?php
include 'connect.php';
header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    die(json_encode(['error' => 'No message ID provided']));
}

$id = (int)$_GET['id'];
$result = $conn->query("SELECT * FROM Messages WHERE message_id = $id");

if ($result->num_rows > 0) {
    echo json_encode($result->fetch_assoc());
} else {
    echo json_encode(['error' => 'Message not found']);
}
?>