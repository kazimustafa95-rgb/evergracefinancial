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
                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                         <div class="row justify-content-center align-items-center">
                            <!-- FAQ List Table -->
                            <div class="col-12 mt-4">
                              <?php
                                // Insert or Update logic
                                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                                    $state = $_POST['state'];
                                    if (isset($_POST['edit_id'])) {
                                        // Update
                                        $id = $_POST['edit_id'];
                                        $query = "UPDATE states SET state='$state' WHERE id=$id";
                                    } else {
                                        // Insert
                                        $query = "INSERT INTO states (state) VALUES ('$state')";
                                    }
                                    mysqli_query($conn, $query);
                                    echo "<script> window.location='' </script>";
                                    exit;
                                }
                                
                                // Delete logic
                                if (isset($_GET['delete'])) {
                                    $id = $_GET['delete'];
                                    mysqli_query($conn, "DELETE FROM states WHERE id=$id");
                                 echo "<script> window.location='' </script>";
                                    exit;
                                }
                                
                                // Fetch all states
                                $result = mysqli_query($conn, "SELECT * FROM states");
                                
                                // Edit logic
                                $edit_state = "";
                                $edit_id = "";
                                if (isset($_GET['edit'])) {
                                    $edit_id = $_GET['edit'];
                                    $res = mysqli_query($conn, "SELECT * FROM states WHERE id=$edit_id");
                                    $row = mysqli_fetch_assoc($res);
                                    $edit_state = $row['state'];
                                }
                                ?>
                                
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">States</h4>
                                
                                        <!-- Form -->
                                        <form method="POST">
                                            <input type="hidden" name="edit_id" value="<?= $edit_id ?>">
                                            <div class="form-group">
                                                <label for="state">State Name</label>
                                                <input type="text" name="state" class="form-control" value="<?= $edit_state ?>" required>
                                            </div>
                                            
                                            <button type="submit" class="btn btn-primary"><?= $edit_id ? 'Update' : 'Add' ?> State</button>
                                            <?php 
                                            if($edit_state){
                                                ?>
                                                <a href="states.php" class="btn btn-secondary">Back To Add State</a>
                                                <?php
                                            }
                                            ?>
                                            
                                        </form>
                                
                                        <hr>
                                
                                        <!-- Table -->
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>State</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                                                    <tr>
                                                        <td><?= $row['id'] ?></td>
                                                        <td><?= htmlspecialchars($row['state']) ?></td>
                                                        <td>
                                                            <a href="?edit=<?= $row['id'] ?>" class="btn btn-sm btn-info">Edit</a>
                                                            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
                                                        </td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                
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