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
        width:100%;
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



                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                         <div class="row justify-content-center align-items-center">
                            <!-- FAQ List Table -->
                      <div class="col-12 mt-4">
                                    <?php
                // Handle form submit
                if (isset($_POST['submit'])) {
                    $heading = $_POST['heading'];
                    $content = $_POST['content'];
                
                    // Check if record with ID = 1 exists
                    $sql_check = "SELECT id FROM cta_sections WHERE id = 1";
                    $stmt = $conn->prepare($sql_check);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result && $result->num_rows > 0) {
        
                        // Update record
                        $sql_update = "UPDATE cta_sections SET heading = ?, content = ? WHERE id = 1";
                        $stmt_update = $conn->prepare($sql_update);
                        $stmt_update->bind_param("ss", $heading, $content);
                        $stmt_update->execute();
                
                        echo "<script> window.location=''; </script>";
                    } else {
         
                        // Insert new record with ID = 1
                        $sql_insert = "INSERT INTO cta_sections (id, heading, content) VALUES (1, ?, ?)";
                        $stmt_insert = $conn->prepare($sql_insert);
                        $stmt_insert->bind_param("ss", $heading, $content);
                        $stmt_insert->execute();
                
                        echo "<script> window.location=''; </script>";
                    }
                }
                
            ?>
                     <?php 
                     // Check if data exists
                    $Q = "SELECT * FROM cta_sections LIMIT 1";
                    $check = mysqli_query($conn, $Q);
                     $row=mysqli_fetch_assoc($check);
                     ?>     
                        <div class="card">
                            <div class="card-body">
                   
                               <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">CTA Section Content</h4>
                                        
                                        <form action="" method="post">
                                            <div class="mb-3">
                                                <label for="heading" class="form-label">Heading</label>
                                                <input type="text" class="form-control" id="heading" name="heading" value="<?php echo $row['heading']; ?>" placeholder="Enter heading">
                                            </div>
                                
                                            <div class="mb-3">
                                                <label for="content" class="form-label">Content</label>
                                                <textarea class="form-control" id="content" name="content" rows="4" placeholder="Enter content"><?php echo html_entity_decode($row['content']); ?></textarea>
                                            </div>
                                
                                            <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                                        </form>
                                    </div>
                                </div>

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