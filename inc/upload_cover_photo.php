<?php
include("../db/config.php");


$response = ['status' => 'error', 'message' => 'Unknown error'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['cover_photo'])) {
    $app_id = intval($_POST['application_id']);
    $upload_dir = 'assets/images/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

    $ext = pathinfo($_FILES['cover_photo']['name'], PATHINFO_EXTENSION);
    $filename = uniqid('cover_', true) . '.' . $ext;
    $target_file = $upload_dir . $filename;

    if (move_uploaded_file($_FILES['cover_photo']['tmp_name'], '../'.$target_file)) {
        $stmt = $conn->prepare("UPDATE fund_raise_applications SET cover_photo=? WHERE id=?");
        $stmt->bind_param("si", $target_file, $app_id);
        if ($stmt->execute()) {
            $response['status'] = 'success';
        } else {
            $response['message'] = 'Database update failed';
        }
    } else {
        $response['message'] = 'File move failed';
    }
} else {
    $response['message'] = 'Invalid request';
}

header('Content-Type: application/json');
echo json_encode($response);
?>
