<?php
session_start();
include("../db/config.php");

$userId = (int) $_GET['user_id'];
$stmt = $conn->prepare("SELECT id,note, created_at FROM notes WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$html = '';

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $html .= '<div class="card shadow-sm mb-3">';
        $html .= '<div class="card-body">';
        $html .= '<p class="card-text mb-2">' . nl2br(htmlspecialchars($row['note'])) . '</p>';
        $html .= '<div class="d-flex justify-content-between align-items-center">';
        $html .= '<small class="text-muted">Added on ' . date('M d, Y h:i A', strtotime($row['created_at'])) . '</small>';
        $html .= '<button class="btn btn-sm btn-outline-danger delete-note"  data-toggle="tooltip" data-placement="top" title="Delete Note"  data-id="' . $row['id'] . '"><i class="fas fa-trash"></i></button>';
        $html .= '</div>';
        $html .= '</div></div>';
    }
} else {
    $html = '<div class="alert alert-info">No notes found.</div>';
}

echo $html;
?>
