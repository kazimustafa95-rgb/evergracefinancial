<?php
    header('Content-Type: application/json');
    include("../db/config.php");

$id = mysqli_real_escape_string($conn, $_POST['id']);
$amount = floatval($_POST['amount']);

$query = "UPDATE donations SET donated_amount = '$amount' WHERE id = '$id'";
if (mysqli_query($conn, $query)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}
?>
