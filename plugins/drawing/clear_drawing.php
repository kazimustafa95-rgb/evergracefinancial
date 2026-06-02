<?php
session_start(); // Start the session to track the last saved image

// Get the raw POST data
$data = json_decode(file_get_contents("php://input"), true);

// Check if image path is provided
if (isset($data['imagePath'])) {
    $imagePath = 'drawings/'. $data['imagePath'];

    // Delete the file if it exists
    if (file_exists($imagePath)) {
        unlink($imagePath); // Delete the file
        $_SESSION['last_saved_image'] = null;  // Reset the session after deletion
        echo json_encode(['message' => 'Image deleted successfully!']);
    } else {
        echo json_encode(['error' => $imagePath]);
    }
} else {
    echo json_encode(['error' => 'No image path received.']);
}
?>
