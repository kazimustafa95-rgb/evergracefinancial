<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Dashboard | Evergrace</title>
        <?php include('inc/links.php'); ?>
        
                       <?php
             
                if (userHasPermission($userId, 'Manage CMS', $conn)){
                  
                }else{
                    echo "<script> window.location='index.php'; </script>";
                }
                ?>
<style>
    .page_content_wrapper img{
        width:600px;
        height: 400px;
        object-fit: contain;
        object-position:  center center;
    }
</style>
    </head>

    <body>

        <!-- Top Bar Start -->
        <?php include('inc/topbar.php'); ?>
        <!-- Top Bar End -->
        <div class="page-wrapper-img">
            <div class="page-wrapper-img-inner">
                <div class="sidebar-user media">                    
                                    <?php 
                        if($_SESSION['user']['image']){
                            ?>
                                <img src="assets/images/users/<?php echo $_SESSION['user']['image'] ?>" alt="user" class="rounded-circle img-thumbnail mb-1">
                            <?php
                        }else{
                            ?>
                                <img src="assets/images/users/user-4.jpg" alt="user" class="rounded-circle img-thumbnail mb-1">
                            <?php
                        }
                    ?>    
                    <span class="online-icon"><i class="mdi mdi-record text-success"></i></span>
                    <div class="media-body">
                        <h5 class="text-light"><?php echo $_SESSION['user']['fname']." ".$_SESSION['user']['lname']; ?> </h5>
                        <ul class="list-unstyled list-inline mb-0 mt-2">
                            <li class="list-inline-item">
                                <a  data-toggle="tooltip" title="Profile" href="edit-user.php?id=<?php echo $_SESSION['user']['id'] ?>" class=""><i class="mdi mdi-account text-light"></i></a>
                            </li>

                            <li class="list-inline-item">
                                <a data-toggle="tooltip" title="Logout" href="logout.php" class=""><i class="mdi mdi-power text-danger"></i></a>
                            </li>
                        </ul>
                    </div>                    
                </div>
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            
                            <h4 class="page-title mb-2"><i class="mdi mdi-monitor mr-2"></i>Dashboard</h4>  
                            <div class="">
                                <ol class="breadcrumb">
   
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>

                                </ol>
                            </div>                                      
                        </div>
                    </div>
                </div>
                <!-- end page title end breadcrumb -->
            </div>
        </div>
        
        <div class="page-wrapper page_content_wrapper">
            <div class="page-wrapper-inner">

                <!-- Left Sidenav -->
                <?php include('inc/left_sidebar.php'); ?>
                <!-- end left-sidenav-->
          <?php
if (isset($_POST['submit'])) {

    // Secure input
    function esc($conn, $val) {
        return mysqli_real_escape_string($conn, $val);
    }

    $main_heading = esc($conn, $_POST['heading']);
    $main_content = esc($conn, $_POST['content']);

    // Box One
    $heading_one = esc($conn, $_POST['heading_one'] ?? '');
    $content_one = esc($conn, $_POST['content_one'] ?? '');
    $image_one = null;
    if (!empty($_FILES['image_one']['name'])) {
        $image_one = 'assets/images/' . time() . '_' . basename($_FILES['image_one']['name']);
        move_uploaded_file($_FILES['image_one']['tmp_name'], $image_one);
    }

    // Box Two
    $heading_two = esc($conn, $_POST['heading_two'] ?? '');
    $content_two = esc($conn, $_POST['content_two'] ?? '');
    $image_two = null;
    if (!empty($_FILES['image_two']['name'])) {
        $image_two = 'assets/images/' . time() . '_' . basename($_FILES['image_two']['name']);
        move_uploaded_file($_FILES['image_two']['tmp_name'], $image_two);
    }

    // Box Three
    $heading_three = esc($conn, $_POST['heading_three'] ?? '');
    $content_three = esc($conn, $_POST['content_three'] ?? '');
    $image_three = null;
    if (!empty($_FILES['image_three']['name'])) {
        $image_three = 'assets/images/' . time() . '_' . basename($_FILES['image_three']['name']);
        move_uploaded_file($_FILES['image_three']['tmp_name'], $image_three);
    }

    // Box Four
    $heading_four = esc($conn, $_POST['heading_four'] ?? '');
    $content_four = esc($conn, $_POST['content_four'] ?? '');
    $image_four = null;
    if (!empty($_FILES['image_four']['name'])) {
        $image_four = 'assets/images/' . time() . '_' . basename($_FILES['image_four']['name']);
        move_uploaded_file($_FILES['image_four']['tmp_name'], $image_four);
    }

    // Box Five
    $heading_five = esc($conn, $_POST['heading_five'] ?? '');
    $content_five = esc($conn, $_POST['content_five'] ?? '');
    $image_five = null;
    if (!empty($_FILES['image_five']['name'])) {
        $image_five = 'assets/images/' . time() . '_' . basename($_FILES['image_five']['name']);
        move_uploaded_file($_FILES['image_five']['tmp_name'], $image_five);
    }

    // Check if data exists
    $Q = "SELECT * FROM how_it_works LIMIT 1";
    $check = mysqli_query($conn, $Q);

    if (mysqli_num_rows($check) > 0) {
        $row = mysqli_fetch_assoc($check);
        $id = $row['id'];

        $sql = "UPDATE how_it_works SET 
            main_heading = '$main_heading',
            main_content = '$main_content',
            heading_one = '$heading_one', content_one = '$content_one',
            heading_two = '$heading_two', content_two = '$content_two',
            heading_three = '$heading_three', content_three = '$content_three',
            heading_four = '$heading_four', content_four = '$content_four',
            heading_five = '$heading_five', content_five = '$content_five'";

        if ($image_one) $sql .= ", image_one = '$image_one'";
        if ($image_two) $sql .= ", image_two = '$image_two'";
        if ($image_three) $sql .= ", image_three = '$image_three'";
        if ($image_four) $sql .= ", image_four = '$image_four'";
        if ($image_five) $sql .= ", image_five = '$image_five'";

        $sql .= " WHERE id = $id";

        if (mysqli_query($conn, $sql)) {
                  echo "<script> window.location='' </script>";
        } else {
            echo "<script> window.location='' </script>";
        }

    } else {
        // Insert New Record
        $sql = "INSERT INTO how_it_works (
            main_heading, main_content,
            image_one, heading_one, content_one,
            image_two, heading_two, content_two,
            image_three, heading_three, content_three,
            image_four, heading_four, content_four,
            image_five, heading_five, content_five
        ) VALUES (
            '$main_heading', '$main_content',
            '$image_one', '$heading_one', '$content_one',
            '$image_two', '$heading_two', '$content_two',
            '$image_three', '$heading_three', '$content_three',
            '$image_four', '$heading_four', '$content_four',
            '$image_five', '$heading_five', '$content_five'
        )";

        if (mysqli_query($conn, $sql)) {
            echo "<script> window.location='' </script>";
        } else {
                   echo "<script> window.location='' </script>";
        }
    }
}
?>


                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                         <div class="row justify-content-center align-items-center">
                            <!-- FAQ List Table -->
                      <div class="col-12 mt-4">
                     <?php 
                     // Check if data exists
                    $Q = "SELECT * FROM how_it_works LIMIT 1";
                    $check = mysqli_query($conn, $Q);
                     $row=mysqli_fetch_assoc($check);
                     ?>     
    <div class="card">
        <div class="card-body">
            <h4 class="header-title">How It Works Content</h4>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-12">
                       <!-- Heading and Content -->
                        <div class="form-group">
                            <label for="heading">Heading:</label>
                            <input type="text" name="heading" value="<?php echo $row['main_heading']; ?>" id="heading" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="content">Content:</label>
                            <textarea name="content" id="content" value="" class="form-control" required><?php echo $row['main_content']; ?></textarea>
                        </div>
                     </div>
                     <div class="card w-100 mt-3">
                         <div class="card-header">
                             <h3>Step One</h3>
                         </div>
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <?php
                                         if($row['image_one']){
                                             ?>
                                             <img src="<?php echo $row['image_one']; ?>" style="width:100%;">
                                             <?php
                                         }else{
                                             ?>
                                             <img src="https://placehold.co/600x400">
                                             <?php
                                         }
                                    ?>
                                </div>
                                <div class="col-md-4">
                                   <div class="form-group">
                                        <label for="image_one">Image:</label>
                                        <input type="file" name="image_one" id="image_one"  value="<?php echo $row['heading_one']; ?>" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="heading_one">Heading:</label>
                                        <input type="text" name="heading_one" id="heading_one"   value="<?php echo $row['heading_one']; ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="content_one">Content:</label>
                                        <textarea name="content_one" id="content_one" class="form-control"><?php echo $row['content_one']; ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>                         
                     </div>
                     
                     
                    <div class="card w-100 mt-3">
                         <div class="card-header">
                             <h3>Step Two</h3>
                         </div>
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <?php
                                         if($row['image_two']){
                                             ?>
                                             <img src="<?php echo $row['image_two']; ?>" style="width:100%;">
                                             <?php
                                         }else{
                                             ?>
                                             <img src="https://placehold.co/600x400">
                                             <?php
                                         }
                                    ?>
                                </div>
                                <div class="col-md-4">
                                   <div class="form-group">
                                        <label for="image_one">Image:</label>
                                        <input type="file" name="image_two" id="image_two"  class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="heading_one">Heading:</label>
                                        <input type="text" name="heading_two" id="heading_two"   value="<?php echo $row['heading_two']; ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="content_one">Content:</label>
                                        <textarea name="content_two" id="content_two" class="form-control"><?php echo $row['content_two']; ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>                         
                     </div>
                     
                     
                     
                    <div class="card w-100 mt-3">
                         <div class="card-header">
                             <h3>Step Three</h3>
                         </div>
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <?php
                                         if($row['image_three']){
                                             ?>
                                             <img src="<?php echo $row['image_three']; ?>" style="width:100%;">
                                             <?php
                                         }else{
                                             ?>
                                             <img src="https://placehold.co/600x400">
                                             <?php
                                         }
                                    ?>
                                </div>
                                <div class="col-md-4">
                                   <div class="form-group">
                                        <label for="image_one">Image:</label>
                                        <input type="file" name="image_three" id="image_three"  class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="heading_one">Heading:</label>
                                        <input type="text" name="heading_three" id="heading_three"   value="<?php echo $row['heading_three']; ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="content_one">Content:</label>
                                        <textarea name="content_three" id="content_three" class="form-control"><?php echo $row['content_three']; ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>                         
                     </div>
                  
                  
                  
                    <div class="card w-100 mt-3">
                         <div class="card-header">
                             <h3>Step Four</h3>
                         </div>
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <?php
                                         if($row['image_four']){
                                             ?>
                                             <img src="<?php echo $row['image_four']; ?>" style="width:100%;">
                                             <?php
                                         }else{
                                             ?>
                                             <img src="https://placehold.co/600x400">
                                             <?php
                                         }
                                    ?>
                                </div>
                                <div class="col-md-4">
                                   <div class="form-group">
                                        <label for="image_one">Image:</label>
                                        <input type="file" name="image_three" id="image_three"  class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="heading_one">Heading:</label>
                                        <input type="text" name="heading_four" id="heading_four"   value="<?php echo $row['heading_four']; ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="content_one">Content:</label>
                                        <textarea name="content_four" id="content_four" class="form-control"><?php echo $row['content_four']; ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>                         
                     </div>
                     
                     
                     
                    <div class="card w-100 mt-3">
                         <div class="card-header">
                             <h3>Step Five</h3>
                         </div>
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <?php
                                         if($row['image_five']){
                                             ?>
                                             <img src="<?php echo $row['image_five']; ?>" style="width:100%;">
                                             <?php
                                         }else{
                                             ?>
                                             <img src="https://placehold.co/600x400">
                                             <?php
                                         }
                                    ?>
                                </div>
                                <div class="col-md-4">
                                   <div class="form-group">
                                        <label for="image_one">Image:</label>
                                        <input type="file" name="image_five" id="image_five"  class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="heading_one">Heading:</label>
                                        <input type="text" name="heading_five" id="heading_five"   value="<?php echo $row['heading_five']; ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="content_one">Content:</label>
                                        <textarea name="content_five" id="content_five" class="form-control"><?php echo $row['content_five']; ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>                         
                     </div>
                  
                </div>
                
             

  
              
            


     


                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
</div>

                        </div><!-- end row -->
                    </div><!-- container -->
                    <?php include('inc/footer.php') ?>
                </div>
                <!-- end page content -->
            </div>
        </div>
        <!-- end page-wrapper -->

      <?php include('inc/footer_links.php'); ?>
     
    </body>
</html>