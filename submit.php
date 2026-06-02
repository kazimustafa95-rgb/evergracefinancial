<?php
session_start();
include 'db/config.php'; // aapka config path

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit('Method not allowed');
}

// Sanitize inputs (basic)
$message = isset($_POST['reason']) ? trim($_POST['reason']) : '';

// If logged in, prefer session user info
if (isset($_SESSION['user'])) {
    $first_name = $_SESSION['user']['fname'] ?? null;
    $last_name  = $_SESSION['user']['lname'] ?? null;
    $phone  = $_SESSION['user']['phone'] ?? null;
    $email      = $_SESSION['user']['email'] ?? null;
    $user_id    = (int)($_SESSION['user']['id'] ?? 0);
} else {
    // Not logged in: take from POST
    $first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : null;
    $last_name  = isset($_POST['last_name']) ? trim($_POST['last_name']) : null;
    $email      = isset($_POST['email']) ? trim($_POST['email']) : null;
    $phone      = isset($_POST['phone']) ? trim($_POST['phone']) : null;
    $user_id    = null;
}

// Basic validation
if (empty($message) || empty($email) && !$user_id) {
    echo "Please provide required fields.";
    exit;
}

/* Recommended: use prepared statements. I assume $conn is mysqli from your config.php */

// Option A: If your DB table has user_id column, insert it; otherwise insert names & email.
$stmt = $conn->prepare("INSERT INTO contact_form (first_name, last_name, email, phone, reason) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    echo "Prepare failed: " . $conn->error;
    exit;
}
$stmt->bind_param("sssss", $first_name, $last_name, $email, $phone, $message);

if ($stmt->execute()) {
    echo "Your message has been submitted successfully!";
} else {
    echo "Something went wrong. Please try again.";
}

$stmt->close();
$conn->close();
?>
