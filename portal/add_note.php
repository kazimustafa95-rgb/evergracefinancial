<?php
session_start();
include '../db/config.php';

if (isset($_POST['lender_id'], $_POST['note'])) {
    $lender_id = (int) $_POST['lender_id'];
    $note = $conn->real_escape_string($_POST['note']);
    $user_id = $_SESSION['user']['id'];
    $sql = "INSERT INTO lender_notes (lender_id, note, user_id) VALUES ($lender_id, '$note', '$user_id')";

    if (mysqli_query($conn, $sql)) {
        echo 1;
    } else {
        http_response_code(500);
        echo "Error: " . mysqli_error($conn);
    }
} else {
    http_response_code(400);
    echo "Missing lender_id or note.";
}


?>