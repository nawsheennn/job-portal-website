<?php
include 'connect.php';

if (!isset($_GET['id'])) {
    die('No message ID provided');
}

$id = (int)$_GET['id'];
$conn->query("UPDATE Messages SET is_read = 1 WHERE message_id = $id");
echo 'Message marked as read';
?>