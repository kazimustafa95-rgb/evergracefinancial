
<?php
session_start();
include('../db/config.php');

$id=$_GET['id'];
$table=$_GET['table'];
$column=$_GET['column'];
$status=$_GET['status'];
$page=$_GET['page'];

if($column == 'Is_Accept'){

    $fundraiser_id=$id;
    $Qr="SELECT * FROM Users where id='".$_SESSION['user']['id']."'";
    $rer=mysqli_query($conn,$Qr);
    $rowsr=mysqli_fetch_assoc($rer);
    $user_id=$_SESSION['user']['id'];
    $s_specialist = $rowsr['fname']." ".$rowsr['lname']." (ID: ".$rowsr['id'].")";
    $message=" Accepted the Fundraiser.";
    $statuss=1;
    $sql = "INSERT INTO `f_timeline` (`fundraiser_id`, `message`, `status` , `user_id`) 
            VALUES ($fundraiser_id, '$message', $statuss,$user_id)";
    mysqli_query($conn, $sql);  
}
if($status == '6'){

    $fundraiser_id=$id;
    $Qr="SELECT * FROM Users where id='".$_SESSION['user']['id']."'";
    $rer=mysqli_query($conn,$Qr);
    $rowsr=mysqli_fetch_assoc($rer);
    $user_id=$_SESSION['user']['id'];
    $s_specialist = $rowsr['fname']." ".$rowsr['lname']." (ID: ".$rowsr['id'].")";
    $message=" Moved to Completed Fundraisers.";
    $statuss=1;
    $sql = "INSERT INTO `f_timeline` (`fundraiser_id`, `message`, `status` , `user_id`) 
            VALUES ($fundraiser_id, '$message', $statuss, $user_id)";
    mysqli_query($conn, $sql);  
}
if($status == '4'){

    $fundraiser_id=$id;
    $Qr="SELECT * FROM Users where id='".$_SESSION['user']['id']."'";
    $rer=mysqli_query($conn,$Qr);
    $rowsr=mysqli_fetch_assoc($rer);
    $user_id=$_SESSION['user']['id'];
    $s_specialist = $rowsr['fname']." ".$rowsr['lname']." (ID: ".$rowsr['id'].")";
    $message=" Canceled the Fundraiser.";
    $statuss=1;
    $sql = "INSERT INTO `f_timeline` (`fundraiser_id`, `message`, `status` , `user_id`) 
            VALUES ($fundraiser_id, '$message', $statuss, $user_id)";
    mysqli_query($conn, $sql);  
}
$SQL="UPDATE $table SET $column=$status where id=$id";
if(mysqli_query($conn,$SQL)){
    if($page=='view_fund_raiser'){
          echo "<script> window.location='$page.php?id=$id'; </script>";
    }else{
          echo "<script> window.location='$page.php?status=true'; </script>";
    }
  
}else{ 
     if($page=='view_fund_raiser'){
          echo "<script> window.location='$page.php?id=$id'; </script>";
    }else{
          echo "<script> window.location='$page.php?status=false'; </script>";
    }
      
}

?>