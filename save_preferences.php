<?php

include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seeker_id = $_POST['seeker_id'];
    $preferences = json_decode($_POST['preferences'], true); // expects an array

    // First check which preferences don't already exist
    $stmtCheck = $conn->prepare("SELECT preference FROM Preferences 
                                WHERE seeker_id = ? AND LOWER(preference) = LOWER(?)");
    $stmtInsert = $conn->prepare("INSERT INTO Preferences (seeker_id, preference) VALUES (?, ?)");
    
    $savedCount = 0;
    $duplicateCount = 0;

    foreach ($preferences as $pref) {
        // Check if preference already exists (case-insensitive)
        $stmtCheck->bind_param("is", $seeker_id, $pref);
        $stmtCheck->execute();
        $stmtCheck->store_result();
        
        if ($stmtCheck->num_rows === 0) {
            // Only insert if it doesn't exist
            $stmtInsert->bind_param("is", $seeker_id, $pref);
            $stmtInsert->execute();
            $savedCount++;
        } else {
            $duplicateCount++;
        }
    }

    $stmtCheck->close();
    $stmtInsert->close();
    $conn->close();

    $message = "Saved $savedCount new preferences.";
    if ($duplicateCount > 0) {
        $message .= " Skipped $duplicateCount duplicates.";
    }

    echo json_encode([
        'success' => true,
        'message' => $message,
        'saved' => $savedCount,
        'duplicates' => $duplicateCount
    ]);
}
?>

