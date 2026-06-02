
<?php
include('../db/config.php');
// print_r($_GET);
$id=$_GET['id'];
$table=$_GET['table'];
$column=$_GET['column'];
$status=$_GET['status'];
$page=$_GET['page'];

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