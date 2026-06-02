<?php
include '../db/config.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status = intval($_GET['status']);
    $page = $_GET['page']; // sanitize to avoid XSS

     $sql = "UPDATE company_verifications SET status = $status WHERE id = $id";
// die();
    if (mysqli_query($conn, $sql)) {
        echo "<script>window.location.href = '$page.php?msg=Status updated';</script>";
    } else {
        echo "Error updating status: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request";
}
