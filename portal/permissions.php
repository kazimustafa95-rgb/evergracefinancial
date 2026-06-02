<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Dashboard | Evergrace</title>
        <?php include('inc/links.php'); ?>
                           <?php
             
                if (userHasPermission($userId, 'Manage Permissions', $conn)){
                  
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

                        
                        // Add Permission Logic
                        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['permission_name'])) {
                            $permissionName = trim($_POST['permission_name']);
                        
                            if (!empty($permissionName)) {
                                $stmt = $conn->prepare("INSERT INTO permissions (permission_name) VALUES (?)");
                                $stmt->bind_param("s", $permissionName);
                                $stmt->execute();
                            }
                               echo "<script> window.location=''; </script>";
                        }
                        
                        // Fetch permissions
                        $permissions = [];
                        $result = $conn->query("SELECT * FROM permissions ORDER BY id DESC");
                        while ($row = $result->fetch_assoc()) {
                     
                            $permissions[] = $row;
                        }
                 
                        ?>
                                        <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                         <div class="row justify-content-center align-items-center">
                        <!-- Add Permission Form -->
                        <div class="col-12 mt-4">
                            <div class="card">
                                <div class="card-header">
                                     <h4 class="header-title">Add New Permission</h4>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <input type="text" name="permission_name" class="form-control" placeholder="Enter permission name" required>
                                            </div>
                                            <div class="col-md-2">
                                                <button type="submit" class="btn btn-primary w-100">Add Permission</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title">Permissions</h4>
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Permission Name</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($permissions)) : ?>
                                                <?php foreach ($permissions as $index => $permission) : ?>
                                                    <tr>
                                                        <td><?= $index + 1 ?></td>
                                                        <td><?= htmlspecialchars($permission['permission_name']) ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else : ?>
                                                <tr>
                                                    <td colspan="2">No permissions found.</td>
                                                </tr>
                                            <?php endif; ?>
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