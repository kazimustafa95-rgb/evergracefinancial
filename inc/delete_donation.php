<?php

    header('Content-Type: application/json');
    include("../db/config.php");
    
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    
    $query = "DELETE FROM donations WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error"]);
    }

?>
