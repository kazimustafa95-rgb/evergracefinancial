<?php
include("../db/config.php");


$response = ['status' => 'error', 'message' => 'Something went wrong'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['application_id']);
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $Account_No = $_POST['Account_No'];
    $DOB = $_POST['DOB'];
    $Email = $_POST['Email'];
    $Phonee = $_POST['Phonee'];
    $donee_id = $_POST['donee_id'];

    $stmt = $conn->prepare("UPDATE donee_information SET fname=?, lname=?, Account_No=?, DOB=?, Email=?, Phonee=? WHERE application_id=? AND id=?");
    $stmt->bind_param("ssssssii", $fname, $lname, $Account_No, $DOB, $Email, $Phonee, $id, $donee_id);

    if ($stmt->execute()) {
        $response['status'] = 'success';
    } else {
        $response['message'] = 'Database update failed';
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>
