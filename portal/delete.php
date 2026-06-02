<?php
include('../db/config.php');

$page = $_GET['page'];
$id = $_GET['id'];
$table = $_GET['table'];
if(!isset($_GET['type'])){
    if ($table == 'Users') {
    
    $deleteQuery="UPDATE `Users` SET `reason`='".$_GET['reason']."', status='2' WHERE `id`='$id'";
    
    }else{
       $deleteQuery = "DELETE FROM $table WHERE id='$id'";
    }
}else{
      $deleteQuery = "DELETE FROM $table WHERE id='$id'";
}


// Step 3: Now delete the record

if (mysqli_query($conn, $deleteQuery)) {
    echo "<script>window.location='$page.php?status=true';</script>";
} else {
    echo "<script>window.location='$page.php?status=false';</script>";
}
?>
