<?php
// session_start();
include 'connect.php';

if (isset($_SESSION['seeker_id']) && isset($_POST['field']) && isset($_POST['value'])) {
    $seeker_id = $_SESSION['seeker_id'];
    $field = $_POST['field'];
    $value = trim($_POST['value']);

    // Sanitize and validate
    $allowed_fields = ['first_name', 'last_name', 'phone'];
    if (!in_array($field, $allowed_fields)) {
        echo "Invalid field";
        exit;
    }

    if ($field === 'phone' && !preg_match('/^\+?\d{10,15}$/', $value)) {
        echo "Invalid phone number format.";
        exit;
    }

if ($field === 'first_name') {
    $stmt = $conn->prepare("UPDATE JobSeekers SET first_name = ? WHERE seeker_id = ?");
} elseif ($field === 'last_name') {
    $stmt = $conn->prepare("UPDATE JobSeekers SET last_name = ? WHERE seeker_id = ?");
} elseif ($field === 'phone') {
    $stmt = $conn->prepare("UPDATE JobSeekers SET phone = ? WHERE seeker_id = ?");
} else {
    echo "Invalid field";
    exit;
}

$stmt->bind_param("si", $value, $seeker_id);


    if ($stmt->execute()) {
        echo "Success";
    } else {
        echo "Error updating field";
    }

    $stmt->close();
}
?>
