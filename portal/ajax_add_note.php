<?php
session_start();
include("..//db/config.php");

if (isset($_POST['note']) && !empty(trim($_POST['note']))) {
    $note = trim($_POST['note']);
    $userId = (int) $_POST['user_id']; // 👈 from AJAXd

    $stmt = $conn->prepare("INSERT INTO notes (user_id, note) VALUES (?, ?)");
    $stmt->bind_param("is", $userId, $note);
    $stmt->execute();
}
?>
