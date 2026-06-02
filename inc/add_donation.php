<?php

    include("../db/config.php");
    
    
    $fundraiser_id = $_POST['fundraiser_id'];
    $donor_name = $_POST['donor_name'];
    $donated_amount = $_POST['donated_amount'];
    
     $query = "INSERT INTO donations (fundraiser_id,donated_amount, tip) 
              VALUES ('$fundraiser_id','$donated_amount', '0')";

    if (mysqli_query($conn, $query)) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
?>
