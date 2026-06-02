<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Frogetor - Responsive Bootstrap 4 Admin Dashboard</title>
        <?php include('inc/links.php'); ?>
                         <?php
             
                if (userHasPermission($userId, 'View Deleted Users', $conn)){
                  
                }else{
                    echo "<script> window.location='index.php'; </script>";
                }
                ?>
                <style>
                    .health_status_JMM{
                        display: flex;
                        align-items: center;
                           justify-content: space-around;
                    }
                    .health_status_box{
                        padding: 20px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    }
                    .health_status_box input{
                        display: none;
                        
                    }
                      
                     input[type="radio"]:checked  .health_status_box {
                      border: 2px solid black;
                    }
                     .health_status_box span{
                         color:#fff;
                     }
                     
                     
                     .health_status_JMM {
                        display: flex;
                        gap: 10px;
                    }
                    
                    .health_status_box {
                        padding: 8px 12px;
                        border-radius: 5px;
                        cursor: pointer;
                        transition: all 0.3s ease;
                        border: 1px solid transparent;
                        width:100%;
                    }
                    
                    /* Hover effect */
                    .health_status_box:hover {
                        filter: brightness(1.1);
                        border-color: #ffffff80;
                        box-shadow: 0 0 8px rgba(0, 0, 0, 0.2);
                    }
                    
                    /* Active/Checked state */
                    .health_status_box input:checked + .form-check-label {
                        font-weight: bold;
                    }
                    
                    .health_status_box input:checked + .form-check-label::after {
                        content: '';
                        display: block;
                        width: 100%;
                        height: 2px;
                        background: #ffffff;
                        margin-top: 2px;
                    }
                    
                    /* Specific background adjustments for checked states */
                    .health_status_box.bg-success input:checked {
                        background-color: #28a745;
                    }
                    
                    .health_status_box.bg-warning input:checked {
                        background-color: #ffc107;
                    }
                    
                    .health_status_box.bg-danger input:checked {
                        background-color: #dc3545;
                    }
                    
                    /* Ensure label click triggers radio */
                    .health_status_box input {
                        margin-right: 5px;
                    }
                </style>
    </head>

    <body>

        <!-- Top Bar Start -->
        <?php include('inc/topbar.php') ?>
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
                        <h5 class="text-light"><?php echo $_SESSION['user']['fname']; ?></h5>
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
                         
                            <h4 class="page-title mb-2"><i class="mdi mdi-table-large mr-2"></i>Dashboard</h4>  
                            <div class="">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Deleted Users / Teammate</a></li>
                        
                                </ol>
                            </div>                                      
                        </div><!--end page title box-->
                    </div><!--end col-->
                </div><!--end row-->
                <!-- end page title end breadcrumb -->
            </div><!--end page-wrapper-img-inner-->
        </div><!--end page-wrapper-img-->
        
        <div class="page-wrapper">
            <div class="page-wrapper-inner">

                <!-- Left Sidenav -->
            <?php include('inc/left_sidebar.php') ?>
                <!-- end left-sidenav-->

                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                      
        
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
        
                                        <h1 class="mt-0 header-title bold">Deleted Users</h1>
                                     
                                        
                                        <table id="datatable-buttons" class="table table-striped table-bordered " style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                            <tr>
                                                 <th>Image</th>
                                                <th>First Name</th>
                                                <th>Last Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Role</th>
                                                <th>Reason</th>
                                                 <th>Health</th> <!-- New Health Column -->
                                                <th>Action</th>
                                            </tr>
                                            </thead>
        
        
                                            <tbody>
                                                <?php
                                                $Q="SELECT * FROM `Users` where status =2";
                                                $re=mysqli_query($conn,$Q);
                                                while($row=mysqli_fetch_assoc($re)){
                                                    ?>
                                                    <tr>
                                                <td>
                                               <?php 
                                                    if($row['image']){
                                                        ?>
                                                          <img src="assets/images/users/<?php echo $row['image']; ?>" alt="user" class="rounded-circle img-thumbnail mb-1" width="100px" height="100px">
                                                       
                                                        <?php
                                                    }else{
                                                        ?>
                                                          <img src="assets/images/users/user-4.jpg" alt="user" class="rounded-circle img-thumbnail mb-1" width="100px" height="100px">
                                                        <?php
                                                    }
                                                ?>
                                                    
                                             
                                                    </td>
                                                <td><?php echo $row['fname'] ?></td>
                                                <td><?php echo $row['lname'] ?></td>
                                                <td><?php echo $row['email'] ?></td>
                                                <td>
                                                    <?php 
                                                    if($row['phone']=="+"){
                                                        
                                                    }else{
                                                        echo $row['phone']; 
                                                    }
                                                   
                                                    ?>
                                                    </td>
                                                <td><?php echo $row['role'] ?></td>
                                                <td>
                                                    <textarea rows='1' col='2' readonly style="resize:none;border:none"><?php echo $row['reason'] ?></textarea>
                                                   
                                                </td>
                                             
                                                    <td>
                                                        <?php
                                                        $health = strtolower($row['health']); // Normalize case to avoid mismatches
                                                        if ($health == 'safe') {
                                                            echo '<span class="badge badge-success">Safe</span>';
                                                        } elseif ($health == 'monitor') {
                                                            echo '<span class="badge badge-warning">Monitor</span>';
                                                        } elseif ($health == 'flagged') {
                                                            echo '<span class="badge badge-danger">Flagged</span>';
                                                        } else {
                                                           
                                                        }
                                                        ?>
                                                    </td>


    
                                                <td>
                                                    <!-- Trigger the modal for updating health -->
                                                    <a href="update_status.php?id=<?php echo $row['id']; ?>&table=Users&column=status&status=1&page=deleted_users" class="btn btn-primary"  data-toggle="tooltip" data-placement="top" title="Restore User"><i class="mdi mdi-backup-restore"></i></a>
                  
                                                    <?php
                                                        if (userHasPermission($userId, 'View User Details', $conn)){
                                                          ?>
                                                            <a href="edit-user.php?id=<?php echo $row['id']; ?>" class="btn btn-success waves-effect waves-light"  data-toggle="tooltip" data-placement="top" title="View User Details">
                                                                <i class="mdi mdi-eye-circle text-white"></i>
                                                            </a>
                                                          <?php
                                                        }else{
                                                              ?>
                                                            <a href="#" class="btn btn-success waves-effect waves-light" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop">
                                                                <i class="mdi mdi-eye-circle text-white"></i>
                                                            </a>
                                                          <?php
                                                        }
                                                    ?>
                                                       <?php
                                                        if (userHasPermission($userId, 'Delete User', $conn)){
                                                          ?>
                                                           <a href="delete.php?table=Users&type=permanaent_delete&page=users&id=<?php echo $row['id']; ?>" data-toggle="tooltip" data-placement="top" title="Delete User Permanently" class="btn btn-danger waves-effect waves-light delete_user">
                                                                <i class="mdi mdi-trash-can-outline text-white"></i>
                                                            </a>
                                                          <?php
                                                        }else{
                                                              ?>
                                                                <a class="btn btn-danger waves-effect waves-light" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop">
                                                                    <i class="mdi mdi-trash-can-outline text-white"></i>
                                                                </a>
                                                          <?php
                                                        }
                                                    ?>
                                                
                                               
                                                </td>
                                            </tr>
                                                    <?php
                                                    
                                                }
                                                
                                                ?>
                                            
                                           
                                            </tbody>
                                        </table>        
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
                    <style>
                       .dropdown-menu .active:before{
                            content: "\2713" !important;
                            display:block;
                            color:#1ECAB8;
                            
                        }
                        .dropdown-menu .active{
                            display: flex!important;
                            align-items: center;
                           gap:10px;
                        }
                    </style>
                    </div><!-- container -->

                   <?php include('inc/footer.php') ?>
                </div>
                <!-- end page content -->
            </div>
            <!--end page-wrapper-inner -->
        </div>
        <!-- end page-wrapper -->



      
   

    <?php include('inc/footer_links.php') ?>
<script>
    $(document).on('click','.remove_user',function(e){
        e.preventDefault();
        var user_id=$(this).data('user_id');
        var reason = $('#Reason_'+user_id).val();
        var href=$(this).attr('href');
        window.location=href+'&reason='+reason;
    })
</script>
    </body>
</html>