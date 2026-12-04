<?php

include 'connect.php';

if (isset($_GET['seeker_id'])) {
    $seeker_id = $_GET['seeker_id'];

    $stmt = $conn->prepare("SELECT skill_name, proficiency FROM Skills WHERE seeker_id = ?");
    $stmt->bind_param("i", $seeker_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $skills = [];
    while ($row = $result->fetch_assoc()) {
        $skills[] = $row;
    }

    $stmt->close();
    $conn->close();

    echo json_encode($skills);

}

?>
