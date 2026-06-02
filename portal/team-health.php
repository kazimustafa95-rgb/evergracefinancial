<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Frogetor - Responsive Bootstrap 4 Admin Dashboard</title>
        <?php include('inc/links.php'); ?>
                         <?php
             
                if (userHasPermission($userId, 'View Team', $conn)){
                  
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Team Health</a></li>
                        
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
        
                                        <h1 class="mt-0 header-title bold">Users</h1>
                                     
                                        
                                        <table id="datatable-buttons" class="table table-striped table-bordered " style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                            <tr>
                                                 <th>Image</th>
                                                <th>First Name</th>
                                                <th>Last Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Role</th>
                                                <?php 
                                                    if(userHasRole($_SESSION['user']['id'],'Manager',$conn)){
                                                        ?>
                                                        <th>Assigned Fundraisers</th>
                                                        <?php 
                                                    }
                                                ?>
                                                <!--<th>status</th>-->
                                                 <th>Health</th> <!-- New Health Column -->
                                                 <?php 
                                                       if(userHasRole($userId,'Specialist',$conn)){
                                                 
                                                    
                                                     ?>
                                                    
                                                          <th>Action</th>
                                                    <?php
                                                }else{
                                                    ?>
                                                    
                                                          <th>Action</th>
                                                    <?php
                                                }
                                                 ?>
                                          
                                            </tr>
                                            </thead>
        
        
                                            <tbody>
                                                <?php
                                                if(userHasRole($_SESSION['user']['id'],'admin',$conn) || userHasRole($_SESSION['user']['id'],'Executive',$conn)){
                                                    $Q="SELECT * FROM `Users` where status !=2 and role_id!='10'";
                                                }
                                                if(userHasRole($_SESSION['user']['id'],'Manager',$conn)){
                                                    $Q="SELECT * FROM `Users` where status !=2 and role_id='8'";
                                                }
                                                 if(userHasRole($_SESSION['user']['id'],'Specialist',$conn)){
                                                    $Q="SELECT * FROM `Users` where status !=2 and role_id='8'";
                                                }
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
                                                <td>
                                                <?php 
                                                    $SQll = $conn->prepare("SELECT * FROM roles WHERE id = ?");
                                                    $SQll->bind_param('i', $row['role_id']);
                                                    $SQll->execute();
                                                    $result = $SQll->get_result();
                                                    $role = $result->fetch_assoc();
                                                    
                                                    echo htmlspecialchars($role['role_name']); 
                                                ?>

                                                    </td>
                                                     <?php 
                                                    if(userHasRole($_SESSION['user']['id'],'Manager',$conn)){
                                                        ?>
                                                        <td>
                                                            <?php 
                                                                $Qteam=$conn->prepare("SELECT count(*) as total_assigned_fundraisers FROM fund_raise_applications WHERE specialist = ?");
                                                                $Qteam->bind_param('i',$row['id']);
                                                                $Qteam->execute();
                                                                $get_res=$Qteam->get_result();
                                                                $assigned_fund=$get_res->fetch_assoc();
                                                             
                                                                
                                                                
                                                                
                                                            ?>
                                                            <a href="overall_assigned_fundraisers.php?id=<?php echo $row['id']; ?>"><?php echo $assigned_fund['total_assigned_fundraisers'] ?></a>
                                                        </td>
                                                        <?php 
                                                    }
                                                ?>
                                             
                                                    <td>
                                                        <?php
                                                        $health = strtolower($row['health']); 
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


                                                <?php 
                                                if(userHasRole($userId,'Specialist',$conn)){
                                                 ?>
                                                                                                        <td>
                                                           <?php 
                                                                if (userHasPermission($userId, 'Team Health', $conn)){
                                                                   ?>
                                                                   
                                                                        <!-- Trigger the modal for updating health -->
                                                                        <button class="btn btn-primary" data-toggle="modal" data-target="#updateHealthModal<?php echo $row['id']; ?>"  data-toggle="tooltip" data-placement="top" title="Update Team Health">
                                                                            <i class="mdi mdi-account-heart-outline"></i>
                                                                        </button>
                                                                        <!-- Modal for updating health -->
                                                                        <div class="modal fade" id="updateHealthModal<?php echo $row['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="updateHealthModalLabel" aria-hidden="true">
                                                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                <div class="modal-content">
                                                                                    <div class="modal-header">
                                                                                        <h5 class="modal-title" id="updateHealthModalLabel">Update Health Status</h5>
                                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                            <span aria-hidden="true">&times;</span>
                                                                                        </button>
                                                                                    </div>
                                                                                    <form action="update_health.php?page=team-health" method="POST">
                                                                                        <div class="modal-body">
                                                                                            <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                                                                    
                                                                                            <div class="form-group">
                                                                                                <label>Select Health Status</label><br>
                                                                                                <div class="health_status_JMM">
                                                                                                    <label class="form-check health_status_box bg-success"  for="safe<?php echo $row['id']; ?>">
                                                                                                        <input class="form-check-input" type="radio" name="health_status" id="safe<?php echo $row['id']; ?>" value="safe" <?php echo $health == 'safe' ? 'checked' : ''; ?>>
                                                                                                        <span class="form-check-label">Safe</span>
                                                                                                    </label>
                                                                                                    <label class="form-check health_status_box bg-warning" for="monitor<?php echo $row['id']; ?>">
                                                                                                        <input class="form-check-input" type="radio" name="health_status" id="monitor<?php echo $row['id']; ?>" value="monitor" <?php echo $health == 'monitor' ? 'checked' : ''; ?>>
                                                                                                        <span class="form-check-label" >Monitor</span>
                                                                                                    </label>
                                                                                                    <label class="form-check health_status_box bg-danger" for="flagged<?php echo $row['id']; ?>">
                                                                                                        <input class="form-check-input" type="radio" name="health_status" id="flagged<?php echo $row['id']; ?>" value="flagged" <?php echo $health == 'flagged' ? 'checked' : ''; ?>>
                                                                                                        <span class="form-check-label">Flagged</span>
                                                                                                    </label>
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="modal-footer">
                                                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                                            <button type="submit" class="btn btn-primary">Submit</button>
                                                                                        </div>
                                                                                    </form>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                   <?php
                                                               }else{
                                                                    ?>
                                                                <a href="#" class="btn btn-success waves-effect waves-light" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop">
                                                                    <i class="mdi mdi-eye-circle text-white"></i>
                                                                </a>
                                                              <?php
                                                               }
                                                           ?>
                                                           
                                                           </td>
                                                           
                                                           <?php
                                                           
                                                           
                                                    
                                                    
                                                }else{
                                                      
                                                    ?>
                                                    
                                                       <td>
                                                           <?php 
                                                                if (userHasPermission($userId, 'Team Health', $conn)){
                                                                   ?>
                                                                   
                                                                        <!-- Trigger the modal for updating health -->
                                                                        <button class="btn btn-primary" data-toggle="modal" data-target="#updateHealthModal<?php echo $row['id']; ?>"  data-toggle="tooltip" data-placement="top" title="Update Team Health">
                                                                            <i class="mdi mdi-account-heart-outline"></i>
                                                                        </button>
                                                                        <!-- Modal for updating health -->
                                                                        <div class="modal fade" id="updateHealthModal<?php echo $row['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="updateHealthModalLabel" aria-hidden="true">
                                                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                <div class="modal-content">
                                                                                    <div class="modal-header">
                                                                                        <h5 class="modal-title" id="updateHealthModalLabel">Update Health Status</h5>
                                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                            <span aria-hidden="true">&times;</span>
                                                                                        </button>
                                                                                    </div>
                                                                                    <form action="update_health.php?page=team-health" method="POST">
                                                                                        <div class="modal-body">
                                                                                            <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                                                                    
                                                                                            <div class="form-group">
                                                                                                <label>Select Health Status</label><br>
                                                                                                <div class="health_status_JMM">
                                                                                                    <label class="form-check health_status_box bg-success"  for="safe<?php echo $row['id']; ?>">
                                                                                                        <input class="form-check-input" type="radio" name="health_status" id="safe<?php echo $row['id']; ?>" value="safe" <?php echo $health == 'safe' ? 'checked' : ''; ?>>
                                                                                                        <span class="form-check-label">Safe</span>
                                                                                                    </label>
                                                                                                    <label class="form-check health_status_box bg-warning" for="monitor<?php echo $row['id']; ?>">
                                                                                                        <input class="form-check-input" type="radio" name="health_status" id="monitor<?php echo $row['id']; ?>" value="monitor" <?php echo $health == 'monitor' ? 'checked' : ''; ?>>
                                                                                                        <span class="form-check-label" >Monitor</span>
                                                                                                    </label>
                                                                                                    <label class="form-check health_status_box bg-danger" for="flagged<?php echo $row['id']; ?>">
                                                                                                        <input class="form-check-input" type="radio" name="health_status" id="flagged<?php echo $row['id']; ?>" value="flagged" <?php echo $health == 'flagged' ? 'checked' : ''; ?>>
                                                                                                        <span class="form-check-label">Flagged</span>
                                                                                                    </label>
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="modal-footer">
                                                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                                            <button type="submit" class="btn btn-primary">Submit</button>
                                                                                        </div>
                                                                                    </form>
                                                                                </div>
                                                                            </div>
                                                                        </div>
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
                                                           <a  
                                                      data-toggle="modal" data-animation="bounce" data-target=".bs-example-modal-center<?php echo $row['id']; ?>"
                                                       class="btn btn-danger waves-effect waves-light delete_user"  data-toggle="tooltip" data-placement="top" title="Delete User">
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
                                                
                                                   <div class="modal fade bs-example-modal-center<?php echo $row['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title mt-0" id="exampleModalLabel">Are You Sure?</h5>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <label>Please specify the reason that you are removing this user:</label>
                                                                    <textarea placeholder="write details here...." class="form-control w-100" row="3" id="Reason_<?php echo $row['id']; ?>"></textarea>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <a  data-dismiss="modal" aria-label="Close" class="btn btn-primary waves-effect waves-light reject_btn close text-white" >Cancel</a>
                                                                    <a href="delete.php?table=Users&page=view-team&id=<?php echo $row['id']; ?>" data-user_id='<?php echo $row['id']; ?>'; class="btn btn-danger waves-effect waves-light remove_user" >Remove</a>
                                                                </div>
                                                            </div><!-- /.modal-content -->
                                                        </div><!-- /.modal-dialog -->
                                                    </div><!-- /.modal -->
                                                </td>
                                                    <?php
                                                }
                                                
                                                ?>
                                             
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