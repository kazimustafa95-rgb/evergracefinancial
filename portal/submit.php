<?php
session_start();
require 'inc/db.php'; // your DB connection

$first = $_POST['first_name'] ?? ($_SESSION['user']['fname'] ?? '');
$last  = $_POST['last_name']  ?? ($_SESSION['user']['lname'] ?? '');
$email = $_POST['email']      ?? ($_SESSION['user']['email'] ?? '');
$phone = $_POST['phone']      ?? null;
$reason= $_POST['reason']     ?? '';

if(trim($first)==='' || trim($email)==='' || trim($reason)===''){
    http_response_code(400);
    echo 'Missing required fields.';
    exit;
}

$stmt = $conn->prepare("INSERT INTO contact_form (first_name,last_name,email,phone,reason,submitted_at) VALUES (?,?,?,?,?,NOW())");
$stmt->bind_param("sssss", $first, $last, $email, $phone, $reason);

if($stmt->execute()){
    echo "Thanks! Your message has been received.";
} else {
    http_response_code(500);
    echo "Failed to submit. Please try again.";
}