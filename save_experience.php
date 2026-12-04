<?php

include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seeker_id = $_POST['seeker_id'];
    $experiences = json_decode($_POST['experience'], true);

    $stmt = $conn->prepare("INSERT INTO Experience(seeker_id, company_name, role, start_date, end_date) VALUES (?,?,?,?,?)");

    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
        exit;
    }

    foreach ($experiences as $exp) {
        $stmt->bind_param(
            "issss",
            $seeker_id,
            $exp['companyName'],
            $exp['position'],
            $exp['startDate'],
            $exp['endDate']
        );

        if (!$stmt->execute()) {
            echo json_encode(['success' => false, 'message' => 'Execute failed: ' . $stmt->error]);
            exit;
        }
    }

    $stmt->close();
    $conn->close();

    echo json_encode(['success' => true, 'message' => 'Experience saved successfully']);
}

?>


