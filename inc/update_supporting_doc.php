<?php
include("../db/config.php");
$response = ['status' => 'error', 'message' => 'Something went wrong'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['application_id']);
    $bill_no = $_POST['Bill_no'];
    $holder_name = $_POST['bill_holder_name'];
    $address = $_POST['Bill_address'];
    $amount = $_POST['Amount_due'];
    $due = $_POST['due_date'];
    $past_due = $_POST['post_due_date'];
    $account_info = $_POST['Account_info'];
    $existing_file = $_POST['existing_file'];

    $upload_path = $existing_file;

    if (isset($_FILES['uploaded_file_url']) && $_FILES['uploaded_file_url']['error'] === 0) {
        $ext = pathinfo($_FILES['uploaded_file_url']['name'], PATHINFO_EXTENSION);
        $filename = uniqid('bill_', true) . '.' . $ext;
        $upload_dir = 'assets/images/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        $upload_path = $upload_dir . $filename;

        if (!move_uploaded_file($_FILES['uploaded_file_url']['tmp_name'], "../" . $upload_path)) {
            $response['message'] = 'Image upload failed';
            echo json_encode($response);
            exit;
        }
    }

    $stmt = $conn->prepare("UPDATE Supporting_Documentation SET 
        Bill_no=?, bill_holder_name=?, Bill_address=?, Amount_due=?, 
        due_date=?, post_due_date=?, Account_info=?, uploaded_file_url=?
        WHERE application_id=? AND id=?");

    $stmt->bind_param("ssssssssii", $bill_no, $holder_name, $address, $amount, $due, $past_due, $account_info, $upload_path, $id, $_POST['id']);

    if ($stmt->execute()) {
        $response['status'] = 'success';
    } else {
        $response['message'] = 'Database update failed';
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>
