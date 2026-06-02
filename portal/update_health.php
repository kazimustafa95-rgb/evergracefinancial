<?php
include('../db/config.php'); // Include the database connection

// Check if the form is submitted
if (isset($_POST['user_id']) && isset($_POST['health_status'])) {
    $userId = $_POST['user_id'];
    $healthStatus = $_POST['health_status'];

    // Update the health column in the Users table
    $updateQuery = "UPDATE Users SET health = ? WHERE id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param('si', $healthStatus, $userId);
    $page=$_GET['page'];

    if ($stmt->execute()) {
        // Redirect back to the users page or show a success message
        header('Location: '.$page.'.php'); // Or use JavaScript to reload the page
        exit;
    } else {
        echo "Error updating health status.";
    }

    $stmt->close();
}
?>
