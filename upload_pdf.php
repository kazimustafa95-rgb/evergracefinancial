<?php

include('db/config.php');
$targetDir = "assets/docs/";
$record_id = $_POST['record_id'];

// Get original file extension
$extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);

// Generate unique filename
$fileName = 'review_' . $record_id . '_' . time() . '.' . $extension;

$targetFile = $targetDir . $fileName;

if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
    $SQL = "UPDATE `fund_raise_applications` SET `docsign` = '$targetFile' WHERE `id` = '$record_id'";
    mysqli_query($conn, $SQL);
    echo "File uploaded successfully: $fileName";
} else {
    http_response_code(500);
    echo "Failed to upload file.";
}

?>
