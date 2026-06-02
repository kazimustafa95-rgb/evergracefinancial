<?php
session_start();
include("../db/config.php");
if (isset($_POST['id'], $_POST['user_id']) && is_numeric($_POST['id']) && is_numeric($_POST['user_id'])) {
    $noteId = (int) $_POST['id'];
    $userId = (int) $_POST['user_id'];

    // Secure delete: ensure the note belongs to the user
    $stmt = $conn->prepare("DELETE FROM notes WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $noteId, $userId);
    $stmt->execute();
}
?>