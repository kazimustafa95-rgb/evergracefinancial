<?php
session_start(); // Start the session to track the last saved image

// Folder where images are stored
$directory = 'drawings/';

// Get the raw POST data
$data = json_decode(file_get_contents("php://input"), true);

// Check if image data is sent
if (isset($data['image'])) {
    // The base64 image data
    $imageData = $data['image'];

    // Remove the "data:image/png;base64," prefix from the base64 string
    $imageData = str_replace('data:image/png;base64,', '', $imageData);
    $imageData = base64_decode($imageData); // Decode the base64 string

    // Generate a unique filename for the image
    $fileName = 'drawing-' . time() . '.png';
    $filePath = __DIR__ . '/drawings/' . $fileName;

    // Ensure the drawings directory exists
    if (!file_exists('drawings')) {
        mkdir('drawings', 0777, true);
    }

    // Save the image to the server
    if (file_put_contents($filePath, $imageData)) {
        // Store the last saved image path in session
        $_SESSION['last_saved_image'] = $fileName;

        // Return the image path as the response
        $imageUrl = 'plugins/drawing/drawings/' . $fileName; // Assuming you're accessing the image via this URL
        echo json_encode(['message' => 'Drawing saved successfully!', 'imagePath' => $imageUrl, 'imageName'=>$fileName]);
    } else {
        // Return an error response
        echo json_encode(['error' => 'Failed to save drawing.']);
    }
} else {
    // Return an error response if no image data is provided
    echo json_encode(['error' => 'No image data received.']);
}
?>
