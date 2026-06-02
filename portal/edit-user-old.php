<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Evergrace - Dashboard</title>
        <?php include('inc/links.php') ?>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.1/themes/base/jquery-ui.min.css" integrity="sha512-TFee0335YRJoyiqz8hA8KV3P0tXa5CpRBSoM0Wnkn7JoJx1kaq1yXL/rb8YFpWXkMOjRcv5txv+C6UluttluCQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <style>
            .activity .img-activity, .activity i {
            
                left:-10px;
            }
        </style>
             <style>
                    .toggle-password{
                        position: absolute !important;
                        bottom:0px !important;
                        right:20px !important;
                        left: auto !important;
                        cursor: pointer;
                    }
                </style>
    </head>

    <body>
        <?php
        $Q="SELECT * FROM Users where id='".$_GET['id']."'";
        $re=mysqli_query($conn,$Q);
        $user=mysqli_fetch_assoc($re);

        
        ?>
             <?php
                                        if(isset($_POST['submit_change_role'])){
                                      
                                         
                                             $Qmm="UPDATE `Users` SET `role_id`='".$_POST['select_user']."' WHERE `id`='".$_POST['user_id']."'";
                                            $res=mysqli_query($conn,$Qmm);
                                           
                                            echo "<script> window.location='' </script>";
                                            
                                        }
                                        
                                        
                                        ?>
        <script>
    var currentUserId = <?php echo (int) $user['id']; ?>;
</script>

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
                                <a  data-toggle="tooltip" title="Profile" href="profile.php" class=""><i class="mdi mdi-account text-light"></i></a>
                            </li>
                            <!-- <li class="list-inline-item">
                                <a href="#" class=""><i class="mdi mdi-settings text-light"></i></a>
                            </li> -->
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
                            
                            <h4 class="page-title mb-2"><i class="mdi mdi-account mr-2"></i>Profile</h4>  
                            <div class="">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
  
                                    <li class="breadcrumb-item active">Profile</li>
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
                                    <div class="card-body border-bottom">
                                        <div class="fro_profile">
                                            <div class="row">
                                                <div class="col-lg-4 mb-3 mb-lg-0">
                                                    <div class="fro_profile-main">
                                                        <div class="fro_profile-main-pic">
                                                                <?php 
                                                                    if($user['image']){
                                                                        ?>
                                                                            <img src="assets/images/users/<?php echo $user['image'] ?>" alt="user" class="rounded-circle img-thumbnail mb-1">
                                                                        <?php
                                                                    }else{
                                                                        ?>
                                                                            <img src="assets/images/users/user-4.jpg" alt="user" class="rounded-circle img-thumbnail mb-1">
                                                                        <?php
                                                                    }
                                                                ?>
                                                            <span class="fro-profile_main-pic-change">
                                                                <i class="fas fa-camera"></i>
                                                            </span>
                                                        </div>
                                                        <div class="fro_profile_user-detail">
                                                            <h5 class="fro_user-name"><?php echo $user['fname']." ".$user['lname']; ?></h5>
                                                            <p class="mb-0 fro_user-name-post">  <?php
                                                            
                                                            $SQL="SELECT * FROM roles where id='".$user['role_id']."'";
                                                            $resql=mysqli_query($conn,$SQL);
                                                            $role=mysqli_fetch_assoc($resql);
                                                    
                                                            
                                                            if(userHasRole($_GET['id'], 'admin', $conn)){
                                                                 echo $role['role_name']; 
                                                                    ?>
                                                                
                                                                <a target="_blank" class="text-danger" href="?edit-user.php?id=<?php echo $user['id']; ?>" data-toggle="modal" data-animation="bounce" data-target=".bs-example-modal-sm" id="edit_role_for_user">Edit</a>
                                                                <?php 
                                                            }else{
                                                                
                                                                
                                                                echo $role['role_name'];
                                                                if($_GET['id']!=$_SESSION['user']['id'] && $user['role_id']!='10'){
                                                                    ?>
                                                                
                                                                <a target="_blank" class="text-danger" href="?edit-user.php?id=<?php echo $user['id']; ?>" data-toggle="modal" data-animation="bounce" data-target=".bs-example-modal-sm" id="edit_role_for_user">Edit</a>
                                                                <?php 
                                                                }
                                                               
                                                            }
                                                                          
                                                                            ?></p>
                                                        </div>
                                                    </div>
                                                </div><!--end col-->
                                                <div class="col-lg-2">
                                                    <div class="card">
                                                        <div class="card-body mb-0 p-2">
                                                            <div class="">
                                                                <div class="row">                                            
                                                                    <div class="col-12 align-self-center">
                                                                        <div class="text-center">
                                                                    
                                                                                 
                                                                            <h4 class="mt-0 header-title text-center">   
                                                                              <?php
                                                                                      
                                                                                                echo 'Total Fundraisers';
                                                                                   
                                                                                            
                                                                                            ?>
                                                                                            
                                                                            <div class="icon-info my-3">
                                                                                                <i class="mdi mdi-sort-variant-lock  bg-soft-warning"></i>
                                                                            </div>
                                                                            <h2 class="mt-0 font-weight-bold text-dark"> 
                                                                              <?php 
                                                                                        
                                                                                                $Q="SELECT  count(*) as total_users  FROM `fund_raise_applications` WHERE user_id='".$user['id']."'";
                                                                                        
                                                                                           if($re=mysqli_query($conn,$Q)){
                                                                                               $row=mysqli_fetch_assoc($re);
                                                                                               echo $row['total_users'];
                                                                                           }
                                                                                           
                                                                                           ?></h2> 
                                                                        </div>
                                                                    </div><!--end col-->                                                        
                                                                </div><!--end row-->                                                    
                                                            </div><!--end carousel-item-->
                                                        </div><!--end card-body-->
                                                                                                                         
                                                    </div><!--end card-->
                                                </div><!--end col-->
                                                
                                                 <div class="col-lg-2">
                                                    <div class="card">
                                                        <div class="card-body mb-0 p-2">
                                                            <div class="">
                                                                <div class="row">                                            
                                                                    <div class="col-12 align-self-center">
                                                                        <div class="text-center">
                                                                    
                                                                                 
                                                                            <h4 class="mt-0 header-title text-center">   
                                                                             <?php
                                                                            
                                                                                echo 'Approved Fundraisers';
                                                                       
                                                                            
                                                                            ?>
                                                                                            
                                                                            <div class="icon-info my-3">
                                                                                                <i class="mdi mdi-sort-variant-lock-open  bg-soft-primary"></i>
                                                                            </div>
                                                                            <h2 class="mt-0 font-weight-bold text-dark"> 
                                                                            <?php 
                                                                                $Q="SELECT  count(*) as total_users  FROM `fund_raise_applications` WHERE user_id='".$user['id']."' and `status`='2'";
                                                                                if($re=mysqli_query($conn,$Q)){
                                                                                   $row=mysqli_fetch_assoc($re);
                                                                                   echo $row['total_users'];
                                                                                }
                                                                           ?>
                                                                           </h2> 
                                                                        </div>
                                                                    </div><!--end col-->                                                        
                                                                </div><!--end row-->                                                    
                                                            </div><!--end carousel-item-->
                                                        </div><!--end card-body-->
                                                                                                                         
                                                    </div><!--end card-->
                                                </div><!--end col-->
                                                <!--- For Donations -->
                                                <div class="col-lg-2">
                                                    <div class="card">
                                                        <div class="card-body mb-0 p-2">
                                                            <div class="">
                                                                <div class="row">                                            
                                                                    <div class="col-12 align-self-center">
                                                                        <div class="text-center">
                                                                    
                                                                                 
                                                                            <h4 class="mt-0 header-title text-center">   
                                                                             <?php
                                                                            
                                                                                echo 'Total Donations';
                                                                       
                                                                            
                                                                            ?>
                                                                                            
                                                                            <div class="icon-info my-3">
                                                                                                <i class="dripicons-wallet bg-soft-success"></i>
                                                                            </div>
                                                                            <h2 class="mt-0 font-weight-bold text-dark"> 
                                                                            <?php 
                                                                             
                                                                                 $Q="SELECT SUM(`donated_amount`) as total_donated_ammount  FROM donations d inner join fund_raise_applications f where d.fundraiser_id=f.id and f.user_id='".$user['id']."'";
                                                                                 if($re=mysqli_query($conn,$Q)){
                                                                                      $row=mysqli_fetch_assoc($re);
                                                                                      echo '$'.number_format($row['total_donated_ammount']);
                                                                                  }
                                                                           ?>
                                                                           </h2> 
                                                                        </div>
                                                                    </div><!--end col-->                                                        
                                                                </div><!--end row-->                                                    
                                                            </div><!--end carousel-item-->
                                                        </div><!--end card-body-->
                                                                                                                         
                                                    </div><!--end card-->
                                                </div><!--end col-->
                                               <!--- For Tips -->
                                                <div class="col-lg-2">
                                                    <div class="card">
                                                        <div class="card-body mb-0 p-2">
                                                            <div class="">
                                                                <div class="row">                                            
                                                                    <div class="col-12 align-self-center">
                                                                        <div class="text-center">
                                                                    
                                                                                 
                                                                            <h4 class="mt-0 header-title text-center">   
                                                                            <?php
                                                                            
                                                                                echo 'Total Tips';
                                                                            ?>
                                                                                            
                                                                            <div class="icon-info my-3">
                                                                                                <i class="fas fa-money-bill bg-soft-info"></i>
                                                                            </div>
                                                                            <h2 class="mt-0 font-weight-bold text-dark"> 
                                                                                <?php 
                                                                             
                                                                                 $Q="SELECT SUM(`tip`) as total_donated_ammount  FROM donations d inner join fund_raise_applications f where d.fundraiser_id=f.id and f.user_id='".$user['id']."'";
                                                                                 if($re=mysqli_query($conn,$Q)){
                                                                                      $row=mysqli_fetch_assoc($re);
                                                                                      echo '$'.number_format($row['total_donated_ammount']);
                                                                                  }
                                                                           ?>
                                                                           </h2> 
                                                                        </div>
                                                                    </div><!--end col-->                                                        
                                                                </div><!--end row-->                                                    
                                                            </div><!--end carousel-item-->
                                                        </div><!--end card-body-->
                                                                                                                         
                                                    </div><!--end card-->
                                                </div><!--end col-->
                                            </div><!--end row-->
                                        </div><!--end f_profile-->                                                                                
                                    </div><!--end card-body-->

                            
                                </div><!--end card-->
                            </div><!--end col-->
                        </div><!--end row-->

                        <div class="row">
                            <div class="col-lg-3">
                                <div class="card">
                                    <div class="card-body profile-nav"> 
                                        <div class="nav flex-column nav-pills" id="profile-tab" aria-orientation="vertical">
                                            <a class="nav-link <?php if(!isset($_GET['chart']) && !isset($_GET['update_pass'])){ echo 'active'; } ?>" id="profile-settings-tab" data-toggle="pill" href="#profile-settings" aria-selected="true">Profile Information</a>
                                            <a class="nav-link  <?php if(isset($_GET['chart'])){ echo 'active'; } ?>" id="profile-dash-tab" data-toggle="pill" href="#profile-dash" aria-selected="false">Fundraise Overview</a>
                                            <a class="nav-link " id="profile-activities-tab" data-toggle="pill" href="#profile-activities" aria-selected="false">Donations</a>
                                         
                                          
                                            <a class="nav-link  mb-0 d-flex justify-content-between align-items-center" id="profile-pro-stock-tab" data-toggle="pill" href="#profile-pro-stock" aria-selected="false">
                                                User Notes
                                            </a>
                                               <a class="nav-link  mb-0 d-flex justify-content-between align-items-center <?php if(isset($_GET['update_pass'])){ echo 'active'; } ?>"  id="reset-password-tab" data-toggle="pill" href="#reset-password" aria-selected="false">
                                                Reset Password
                                            </a>
                                        </div>
                                    </div><!--end card-body-->
                                </div><!--end card-->

                                <div class="card">
                                    <div class="card-body">
              
                                        <h6>About :</h6>
                                        <p class="text-muted font-13"><?php echo $user['Bio']; ?>
                                        </p>
                      
                                    </div><!--end card-body-->
                                </div><!--end card-->

                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="mt-0 header-title mb-3">Contact</h4>   
                                        <ul class="list-unstyled mb-0">
                                            <li class=""><i class="mdi mdi-phone mr-2 text-success font-18"></i> <b> phone </b> : <?php echo $user['phone']; ?></li>
                                            <li class="mt-2"><i class="mdi mdi-email-outline text-success font-18 mt-2 mr-2"></i> <b> Email </b> : <?php echo $user['email']; ?></li>
                                            <li class="mt-2"><i class="mdi mdi-map-marker text-success font-18 mt-2 mr-2"></i> <b>Location</b> : <?php echo $user['address']." ".$user['zip'].' '.$user['city'].' '.$row['country']; ?></li>
                                        </ul>
                                    </div><!--end card-body-->
                                </div><!--end card-->
                            </div><!--end col-->

                            <div class="col-lg-9">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="tab-content" id="profile-tabContent">
                                            <div class="tab-pane fade <?php if(isset($_GET['update_pass'])){ echo 'show active'; } ?>" id="reset-password">
                                                <div class="activity">
                                                    
                                                      <h1 class="mt-0 header-title bold">Reset Password</h1>
                                                            
                                                            <?php
                                                            if(isset($_GET['status']) && $_GET['status']=='false'){
                                                                ?>
                                                                <p class="text-danger"><?php echo $_GET['msg']; ?></p>
                                                                <?php
                                                            }
                                                               if(isset($_GET['status']) && $_GET['status']=='true'){
                                                                ?>
                                                                <p class="text-success"><?php echo $_GET['msg']; ?></p>
                                                                <?php
                                                            }
                                                            
                                                            ?>
                                                         <form action="" method="post">
                                                             
                                                             <div class="row">
                                                                 <div class="col-12 mb-4 d-none"  >
                                                                     <input type="password" name="current_pass" class="form-control" placeholder="Current Password" >
                                                                 </div>
                                                                 <div class="col-12 mb-4" style="position:relative">
                                                                     <input type="password" name="new_pass" class="form-control" id="new_pass" placeholder="New Password" required>
                                                                          <i class="fa fa-eye  toggle-password" toggle="#new_pass"></i>
                                                                 </div>
                                                                 <div class="col-12 mb-4" style="position:relative">
                                                                     <input type="password" name="new_confirm_pass" id="new_confirm_pass" class="form-control" placeholder="Confirm Password" required>
                                                                          <i class="fa fa-eye  toggle-password" toggle="#new_confirm_pass"></i>
                                                                 </div>
                                                                 <div class="col-12 mb-4">
                                                                     <input type="submit" class="btn btn-success waves-effect waves-light" name="submit">
                                                                 </div>
                                                             </div>
                                                         </form>
                                                        <?php
                                                        if(isset($_POST['submit'])){
                                                            $Q="SELECT * FROM Users where id='".$_SESSION['user']['id']."' and password='".$_POST['current_pass']."'";
                                                            $re=mysqli_query($conn,$Q);
                                                            if(mysqli_num_rows($re)>0){
                                                                if($_POST['new_pass']==$_POST['new_confirm_pass']){
                                                                    $SQL="UPDATE `Users` SET `password`='".$_POST['new_pass']."'  WHERE `id`='".$user['id']."'";
                                                                    mysqli_query($conn,$SQL);
                                                                    echo '<script> window.location="?id='.$user['id'].'&status=true&msg=Password has been successfully changed!&update_pass=true"; </script>';
                                                                }else{
                                                                     echo '<script> window.location="?id='.$user['id'].'&status=false&msg=new passwords did not matched!&update_pass=false&update_pass=true"; </script>';
                                                                }
                                                            }else{
                                                               if($_POST['new_pass']==$_POST['new_confirm_pass']){
                                                                    $SQL="UPDATE `Users` SET `password`='".$_POST['new_pass']."'  WHERE `id`='".$user['id']."'";
                                                                    mysqli_query($conn,$SQL);
                                                                    echo '<script> window.location="?id='.$user['id'].'&status=true&msg=Password has been successfully changed!&update_pass=true"; </script>';
                                                                }else{
                                                                     echo '<script> window.location="?id='.$user['id'].'&status=false&msg=new passwords did not matched!&update_pass=false"; </script>';
                                                                }
                                                            }
                                                        }
                                                        
                                                        ?>
                                                   
                                                 
                                                                                               
                                                </div> <!--end activity-->
                                            </div><!--end tab-pane-->
                    
                                            <div class="tab-pane fade <?php if(isset($_GET['chart'])){ echo 'show active'; } ?>" id="profile-dash">
                                                <div class="card-header">
                                                    <div class="row">
                                                        <div class="col-lg-9"><h4 class="header-title mt-0">Overview</h4></div>
                                                        <div class="col-lg-3">   <select class="form-control" id="data_type">
                                                            <option value="today" <?php if(isset($_GET['chart']) && $_GET['chart']=='today' ){ echo 'selected'; } ?>>Today</option>
                                                            <option value="last_week" <?php if(isset($_GET['chart']) && $_GET['chart']=='last_week' ){ echo 'selected'; } ?>>Last Week</option>
                                                            <option value="last_month" <?php if(isset($_GET['chart']) && $_GET['chart']=='last_month' ){ echo 'selected'; } ?>>Last Month</option>
                                                            <option value="last_year"<?php if((isset($_GET['chart']) && $_GET['chart']=='last_year') || !isset($_GET['chart']) ){ echo 'selected'; } ?>>Last Year</option>
                                                        </select></div>
                                                    </div>
                                                           
                                                    
                                                </div>
                                                                              
                                                <div class="chart-demo dash-apex-chart m-0">
                                                    <div id="d2_overview_user" class="apex-charts"></div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="card shadow-none  overflow-hidden">
                                                            <div class="card-body bg-gradient2">
                                                                <div class="">
                                                                    <div class="card-icon">
                                                                        <i class="fas fa-coins"></i>
                                                                    </div>
                                                                    <h2 class="font-weight-bold text-white">
                                                                        <?php 
                                                                           
                                                                             $QQ="SELECT SUM(target_amount) as target from fund_raise_applications where user_id='".$user['id']."' and Status='2'";
                                                                            $reQ=mysqli_query($conn,$QQ);
                                                                            $rowQ=mysqli_fetch_assoc($reQ);
                                                                            echo "$".number_format($rowQ['target'],2);
                                                                        
                                                                        ?>
                                                                   
                                                                        </h2>
                                                                    <p class="text-white mb-0 font-16">Overall Fundaraise Target</p>                                            
                                                                </div>
                                                            </div>
                                                          
                                                        </div>
                                                    </div><!--end col-->
                                                    <div class="col-lg-6">
                                                        <div class="card shadow-none overflow-hidden">
                                                            <div class="card-body bg-gradient1">
                                                                <div class="">
                                                                    <div class="card-icon">
                                                                        <i class="far fa-user"></i>
                                                                    </div>
                                                                    <h2 class="font-weight-bold text-white">
                                                                        <?php
                                                                          // Assuming your database connection is in $conn
                                                                            $user_id = $user['id'];// Get the user id dynamically
                                                                            
                                                                            // SQL query to sum all donations for the given user
                                                                              $query_donations = "
                                                                                SELECT 
                                                                                    SUM(d.ammount) AS total_donations
                                                                                FROM
                                                                                    donations d
                                                                                INNER JOIN
                                                                                    fund_raise_applications fa ON d.fundraiser_id = fa.id
                                                                                WHERE
                                                                                    fa.user_id = $user_id
                                                                            ";
                                                                            $re=mysqli_query($conn,$query_donations);
                                                                            $row=mysqli_fetch_assoc($re);
                                                                            echo "$".number_format($row['total_donations'],2);
                                                                            ?>
                                                                        </h2>
                                                                    <p class="text-white mb-0 font-16">Overall Donations</p>                                            
                                                                </div>
                                                            </div><!--end card-body-->
                                                        
                                                        </div><!--end card-->
                                                    </div><!--end col-->
                                                 
                                            <div class="col-md-6">
                                                  <h4 class="header-title mt-0 mb-3">Latest Fundraisers</h4>
                                            </div>
                                          
                                            <div class="col-md-6 text-right">
                                                <div class="d-flex" style="gap:10px;    justify-content: flex-end;">
                                                    <label style="display:flex;align-items-center:center;gap:10px;">From: <input type="date" id="minDate" placeholder="mm/dd/yyyy"></label>
                                                    <label style="display:flex;align-items-center:center;gap:10px;">To: <input type="date" id="maxDate" placeholder="mm/dd/yyyy"></label>
                                                </div>
                                            </div>
                                 
                                                    <div class="col-md-12 table-responsive">
                                                        
                                                            <table class="table table-hover mb-0 w-100" id="dashboard_table_latest_fundraisers">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th class="border-top-0">Application</th>
                                                        <th class="border-top-0">Fundraising For</th>
                                                       

                                                        <th class="border-top-0">Target</th>                                    
                                                        <th class="border-top-0">Location</th>
                                                        <th class="border-top-0">date</th>
                                                        <th class="border-top-0">Submitted By</th>
                                                        <th class="border-top-0">Reactions</th>
                                                        <th class="border-top-0">Status</th>
                                                        <th class="border-top-0">Action</th>
                                                    </tr><!--end tr-->
                                                </thead>
                                                <tbody>
                                                    <?php
                                           
                                                               $Q="SELECT * FROM `fund_raise_applications` where `user_id`='".$user['id']."'  order by `id` desc "; 
                                    
                                                  
                                                   
                                                    $re=mysqli_query($conn,$Q);
                                                    if(mysqli_num_rows($re)>0){
                                                        while($row=mysqli_fetch_assoc($re)){
                                                            ?>
                                                                 <tr>
                                                                    <td>
                                                                        <?php echo '#'.$row['id'] ?>
                                                                    </td>
                                                                    <td>
                                                                        <?php echo $row['fundraising_for']; ?>
                                                                    </td>
                                                                    <td>                                                                
                                                                        <?php echo "$".$row['target_amount']; ?>
                                                                    </td>
                                                                    <td><?php echo $row['zip'].' - '.$row['state']; ?></td>
                                                                    <td><?php
                                                                            $formattedDate = date('d/m/Y', strtotime($row['createDate']));
                                                                            echo $formattedDate;
                                                                        ?></td>  
                                                                    <td><?php
                                                                    $Qr="SELECT * FROM Users where id='".$row['user_id']."'";
                                                                    $rer=mysqli_query($conn,$Qr);
                                                                    $rowsr=mysqli_fetch_assoc($rer);
                                                                    echo $rowsr['fname']." ".$rowsr['lname'];
                                                                    
                                                                    ?></td>
                                                                    <td> <a href="view_reactions.php?fundraise_id=<?php echo $row['id']; ?>"><?php
                                                                        $SQL="SELECT * FROM `reactions` WHERE `fundraise_id` ='".$row['id']."' order by id desc limit 3";
                                                                        $res=mysqli_query($conn,$SQL);
                                                                        if(mysqli_num_rows($res)>0){
                                                                             while($emojies=mysqli_fetch_assoc($res)){
                                                                                ?>
                                                                                
                                                                                <img src="../<?php echo $emojies['emoji']; ?>" style="width:30px;height:30px;">
                                                                                <?php
                                                                            }
                                                                        }else{
                                                                            
                                                                        }
                                                                       
                                                                    
                                                                    ?>
                                                                           
                                                                        <?php
                                                                        $SQL="SELECT count(*) as total_reactions FROM `reactions` WHERE `fundraise_id` ='".$_GET['id']."'";
                                                                        $res=mysqli_query($conn,$SQL);
                                                                       $emojies=mysqli_fetch_assoc($res);
                                                                          if($emojies['total_reactions']>3){
                                                                              ?>
                                                                                   <span><?php echo $emojies['total_reactions']; ?>+</span>
                                                                              <?php
                                                                          }
                                                                     
                                                                    
                                                                    ?></a></td>
                                                                    <td><?php
                                                                        if($row['status']=='0'){
                                                                            ?>
                                                                             <span class="badge badge-boxed  badge-soft-warning">Incomplete</span>
                                                                             <?php
                                                                        }
                                                                          if($row['status']=='1'){
                                                                            ?>
                                                                             <span class="badge badge-boxed  badge-soft-primary">Complete</span>
                                                                             <?php
                                                                        }
                                                                            if($row['status']=='2'){
                                                                            ?>
                                                                             <span class="badge badge-boxed  badge-soft-success">Verified</span>
                                                                             <?php
                                                                        }
                                                                             if($row['status']=='3'){
                                                                            ?>
                                                                             <span class="badge badge-boxed  badge-soft-danger">Rejected</span>
                                                                             <?php
                                                                        }
                                                                            if($row['status']=='4'){
                                                                            ?>
                                                                             <span class="badge badge-boxed  badge-soft-info">Canceled</span>
                                                                             <?php
                                                                        }
                                                                    ?></td>
                                                                    <td>
                                                                        <div style="display:flex;gap:10px;">
                                                                                           <?php
                                                                        /*  href="update_status.php?id=<?php echo $row['id']; ?>&table=fund_raise_applications&column=status&status=3"*/
                                                                        if($_SESSION['user']['role']=='admin'){
                                                                            ?>
                                                                                <a href="view_fund_raiser.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="View Fundraisers Details">
                                                                                   <i class="fa fa-eye text-white"></i>
                                                                                </a>
                                                                                 <a href="update_status.php?id=<?php echo $row['id']; ?>&table=fund_raise_applications&column=status&status=2&page=fundraisers" class="btn btn-success"  data-toggle="tooltip" data-placement="top" title="Mark as Approved">
                                                                                   <i class="fa fa-check text-white"></i>
                                                                                </a>
                                                                                      <a  data-toggle="modal" data-animation="bounce" data-target=".bs-example-modal-center<?php echo $row['id']; ?>"  class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Mark as Rejected">
                                                                                   <i class="fa fa-ban text-white"></i>
                                                                                </a>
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
                                                                                                <h4>Please Specify Reason:</h4>
                                                                                                <textarea placeholder="write details here...." class="form-control w-100" row="3" id="Reason_<?php echo $row['id']; ?>"></textarea>
                                                                                            </div>
                                                                                            <div class="modal-footer">
                                                                                                <button type="button" class="btn btn-danger waves-effect waves-light reject_btn"  data-fundrais_id="<?php echo $row['id']; ?>">Reject</button>
                                                                                            </div>
                                                                                        </div><!-- /.modal-content -->
                                                                                    </div><!-- /.modal-dialog -->
                                                                                </div><!-- /.modal -->
                                                                            <?php 
                                                                        }
                                                                         if($_SESSION['user']['role']=='user'){
                                                                             ?>
                                                                              <a href="view_fund_raiser.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="View Fundraisers Details">
                                                                                   <i class="fa fa-eye text-white"></i>
                                                                                </a>
                                                                                 <a href="update_status.php?id=<?php echo $row['id']; ?>&table=fund_raise_applications&column=status&status=4&page=fundraisers" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Cancel">
                                                                                   <i class="fa fa-ban text-white"></i>
                                                                                </a>
                                                                             
                                                                             <?php
                                                                             
                                                                         }
                                                                        ?>   
                                                                        </div>
                                                                                                                         
                                                                      
                                                                    </td>
                                                                </tr>   <!--end tr-->
                                                            
                                                            <?php
                                                        }
                                                    }else{
                                                        ?>
                                                            
                                                        <?php
                                                    }
                                            
                                                    ?>
                                               
                                                 
                                                                                          
                                                </tbody>
                                            </table> <!--end table-->    
                                                    </div>
                                                </div><!--end row-->                                                
                                            </div><!--end tab-pane-->

                                            <div class="tab-pane fade" id="profile-activities">
                                              
                                                <div class="activity">
                                                    <table width="100%" class="table" id="datatable-buttons-one">
                                                    <thead>
                                                        <tr>
                                                            <td>
                                                              <h4 class="mt-0 header-title mb-3">Date</h4>
                                                        </td>
                                                        <td>
                                                              <h4 class="mt-0 header-title mb-3">Fundraiser</h4>
                                                        </td>
                                                        <td>
                                                              <h4 class="mt-0 header-title mb-3">Amount</h4>
                                                        </td>
                                                        <td>
                                                              <h4 class="mt-0 header-title mb-3">Comments</h4>
                                                        </td>
                                                        </tr>
                                                    </thead>
                                                          <?php 
                                                     $Q="SELECT * FROM donations d inner join fund_raise_applications f where d.fundraiser_id=f.id and f.user_id='".$user['id']."'";
                                                    $re=mysqli_query($conn,$Q);
                                                    while($row=mysqli_fetch_assoc($re)){
                                                        ?>
                                                         <tr>
                                                             <td>
                                                                 <?php
                                                                            $formattedDate = date('d/m/Y', strtotime($row['createDate']));
                                                                            echo $formattedDate;
                                                                        ?>
                                                             </td>
                                                              <td>
                                                                         <?php
                                                                    if($row['dont_display_name']=="No"){
                                                                        if($row['user_id']){
                                                                            ?>
                                                                                <h5 class="my-0"><?php echo $row['name'] ?></h5>
                                                                            <?php
                                                                        }else{
                                                                            ?>
                                                                                <h5 class="my-0">Guest</h5>
                                                                            <?php
                                                                        }
                                                                    }else{
                                                                        ?>
                                                                            <h5 class="my-0">Unknown</h5>
                                                                        <?php
                                                                    }
                                                                    
                                                                    ?>
                                                             </td>
                                                             <td>
                                                                 <?php echo number_format($row['donated_amount'],2); ?>
                                                             </td>
                                                              <td>
                                                                 <?php echo $row['remarks'] ?>
                                                             </td>
                                                
                                                        </tr>
                                                      
                                                        <?php
                                                    }
                                                    ?>
                                                       
                                                    </table>
                                                  
                                                   
                                                 
                                                                                               
                                                </div> <!--end activity-->

                                            </div><!--end tab-pane-->
                        
                                          <div class="tab-pane fade" id="profile-pro-stock">
                                            <h4 class="mt-0 header-title mb-4">📝 Notes</h4>
                                        
                                            <!-- Add Note Form -->
                                            <form id="noteForm" class="mb-4">
                                                <div class="form-group">
                                                    <label for="note">Add a new note:</label>
                                                    <textarea name="note" id="note" class="form-control shadow-sm" rows="3" placeholder="Write your note..." required></textarea>
                                                </div>
                                                <button type="submit" class="btn btn-primary mt-2">
                                                    <i class="fas fa-plus mr-1"></i> Add Note
                                                </button>
                                            </form>
                                        
                                            <!-- Notes List -->
                                            <div id="notesContainer">
                                                <div class="text-muted">Loading notes...</div>
                                            </div>
                                        </div>


                                            <div class="tab-pane fade  <?php if(!isset($_GET['chart']) && !isset($_GET['update_pass'])){ echo 'show active'; } ?> " id="profile-settings">
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <form method="post" action="" enctype="multipart/form-data">
                                                            <?php 
                                                            if($user['image']){
                                                              ?>
                                                                
                                                                   <input type="file" id="input-file-now-custom-1" name="image" class="dropify" data-default-file="assets/images/users/<?php echo $user['image'] ?>"/>
                                                                   
                                                                   <?php
                                                            }else{
                                                                ?>
                                                                
                                                                   <input type="file" id="input-file-now-custom-1" name="image" class="dropify" data-default-file="assets/images/users/user-4.jpg"/>
                                                                   
                                                                   <?php
                                                            }
                                                            
                                                            ?>
                                                         
                                                            <!-- <span class="input-icon icon-right">
                                                                <textarea rows="4" class="form-control" placeholder="Post a new message"></textarea>
                                                            </span>
                                                            <div class="float-right my-3">
                                                                <a class="btn btn-sm btn-primary text-light px-4 mb-0">Send</a>
                                                            </div> -->
                                                            <!-- <ul class="nav nav-pills profile-pills mt-1">                                                                
                                                                <li>
                                                                    <a href="#"><i class=" fas fa-video font-18 mr-2 mt-2 text-primary"></i></a>
                                                                </li>
                                                                <li>
                                                                    <a href="#"><i class="fas fa-camera  font-18 mx-2 mt-2 text-primary"></i></a>
                                                                </li>
                                                            </ul> -->
                                                    
    
                                                        <div class="form-horizontal form-material mb-0">
                                                           
                                                                <div class="form-group row">
                                                                    <div class="col-md-6">
                                                                        <input type="text" name="fname" placeholder="First Name" value="<?php echo $user['fname'] ?>" class="form-control">
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <input type="text" name="lname" placeholder="Last Name" value="<?php echo $user['lname'] ?>" class="form-control">
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="form-group row">
                                                                    <div class="col-md-4">
                                                                        <input type="email" name="email" placeholder="Email" value="<?php echo $user['email'] ?>" class="form-control">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <input type="tel" name="number" placeholder="phone" value="<?php echo $user['phone']; ?>" class="form-control">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <input type="address"  placeholder="address" name="address" value="<?php echo $user['address'] ?>" class="form-control">
                                                                    </div>
                                                                </div>
                                                                 <div class="form-group row">
                                                                    <div class="col-md-4">
                                                                        <input type="text" name="zip" placeholder="Zip" value="<?php echo $user['zip'] ?>" class="form-control" >
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <input type="text" name="city" placeholder="city" value="<?php echo $user['city'] ?>" class="form-control">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <input type="text" name="country" placeholder="country" value="<?php echo $user['country'] ?>" class="form-control">
                                                                    </div>
                                                                </div>
                                                          
                                                                <div class="form-group">
                                                                    <textarea rows="5" placeholder="About" name="about" class="form-control"><?php echo $user['Bio'] ?></textarea>
                                                                    <button class="btn btn-primary btn-sm text-light px-4 mt-3 float-right mb-0" type="submit" name="update_profile">Update Profile</button>
                                                                </div>
                                                            </form>
                                                           <?php

                                                            
                                                            if (isset($_POST['update_profile'])) {
                                                                // Assuming you have a valid $conn (MySQL connection)
                                                            
                                                                // Get the user ID from the session
                                                                $userId = $user['id'];
                                                            
                                                                // Sanitize form values
                                                                $fname = mysqli_real_escape_string($conn, $_POST['fname']);
                                                                $lname = mysqli_real_escape_string($conn, $_POST['lname']);
                                                                $email = mysqli_real_escape_string($conn, $_POST['email']);
                                                                $phone = mysqli_real_escape_string($conn, $_POST['phone']);
                                                                $address = mysqli_real_escape_string($conn, $_POST['address']);
                                                                $zip = mysqli_real_escape_string($conn, $_POST['zip']);
                                                                $city = mysqli_real_escape_string($conn, $_POST['city']);
                                                                $country = mysqli_real_escape_string($conn, $_POST['country']);
                                                                $about = mysqli_real_escape_string($conn, $_POST['about']);
                                                            
                                                                // Handle image upload
                                                                $image = $_FILES['image']['name'];
                                                                $imageTmpName = $_FILES['image']['tmp_name'];
                                                                $imageError = $_FILES['image']['error'];
                                                                $imageSize = $_FILES['image']['size'];
                                                            
                                                                if ($image && $imageError === 0) {
                                                                    $imageExt = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                                                                    $allowedExts = ['jpg', 'jpeg', 'png'];
                                                                    
                                                                    if (in_array($imageExt, $allowedExts)) {
                                                                        if ($imageSize > 5000000) { // 5MB limit
                                                                            echo "Image size exceeds the 5MB limit.";
                                                                            exit;
                                                                        }
                                                            
                                                                        $imageNewName = uniqid('', true) . '.' . $imageExt;
                                                                        $imageDestination = 'assets/images/users/' . $imageNewName;
                                                                        
                                                                        // Ensure the directory exists
                                                                        if (!is_dir('assets/images/users/')) {
                                                                            mkdir('assets/images/users/', 0777, true);
                                                                        }
                                                                        
                                                                        move_uploaded_file($imageTmpName, $imageDestination);
                                                                    } else {
                                                                        echo "Invalid image type. Only JPG, JPEG, and PNG are allowed.";
                                                                        exit;
                                                                    }
                                                                } else {
                                                                    // If no new image is uploaded, keep the existing one
                                                                    $imageNewName = $user['image']; // Assuming $user['image'] holds the existing image name
                                                                }
                                                            
                                                                // Create the UPDATE query with mysqli_query
                                                                 $updateQuery = "UPDATE Users SET 
                                                                                fname = '$fname', 
                                                                                lname = '$lname', 
                                                                                email = '$email', 
                                                                                phone = '$phone', 
                                                                                address = '$address', 
                                                                                zip = '$zip', 
                                                                                city = '$city', 
                                                                                country = '$country', 
                                                                                Bio = '$about', 
                                                                                image = '$imageNewName' 
                                                                                WHERE id = $userId";
                                                            
                                                                // Execute the query
                                                                if (mysqli_query($conn, $updateQuery)) {
                                                                    $_SESSION['user']['image']=$imageNewName;
                                                                    echo "<script> window.location=''; </script>";
                                                                } else {
                                                                     echo "<script> window.location=''; </script>";
                                                                }
                                                            }
                                                            
                                                            
                                                            ?>

                                                        </div>
                                                    </div> <!--end col-->                                          
                                                </div><!--end row-->
                                            </div><!--end tab-pane-->
                                        </div>  <!--end tab-content-->                                                                              
                                    </div><!--end card-body-->
                                </div><!--end card-->
                            </div><!--end col-->
                        </div><!--end row-->
                    </div><!-- container -->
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
                    <?php include('inc/footer.php') ?>
                </div>
                <!-- end page content -->
            </div>
            <!--end page-wrapper-inner -->
        </div>
        <!-- end page-wrapper -->


        <?php include('inc/footer_links.php'); 
          
?>





                                         <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-sm">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title mt-0" id="mySmallModalLabel">Select New Role</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form action="" method="post">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                                    <select class="form-control" name="select_user">
                                                                        <?php 
                                                                        $QQ=$conn->prepare("SELECT * FROM `roles` order by `role_name` asc");
                                                                        $QQ->execute();
                                                                        $resss=$QQ->get_result();
                                                                       
                                                                        while ( $roles = $resss->fetch_Assoc()){
                                                                            if(userHasRole($userId,'Manager',$conn)){
                                                                                if($roles['role_name'] == 'User' || $roles['role_name'] == 'admin' || $roles['role_name'] == 'Executive'  ){
                                                                                    
                                                                                }else{
                                                                                    if($roles['id']==$user['role_id']){
                                                                                        ?>
                                                                                    
                                                                                        <option value="<?php echo $roles['id']; ?>" selected><?php echo $roles['role_name']; ?></option>
                                                                                        <?php 
                                                                                    }else{
                                                                                        ?>
                                                                                    
                                                                                        <option value="<?php echo $roles['id']; ?>"><?php echo $roles['role_name']; ?></option>
                                                                                        <?php 
                                                                                  } 
                                                                                }
                                                                                    
                                                                            }else{
                                                                                  if($roles['id']==$user['role_id']){
                                                                                        ?>
                                                                                    
                                                                                        <option value="<?php echo $roles['id']; ?>" selected><?php echo $roles['role_name']; ?></option>
                                                                                        <?php 
                                                                                    }else{
                                                                                        ?>
                                                                                    
                                                                                        <option value="<?php echo $roles['id']; ?>"><?php echo $roles['role_name']; ?></option>
                                                                                        <?php 
                                                                                  } 
                                                                            }
                                                                         
                                                                            
                                                                        }
                                                                        
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                                <div class="col-12 text-end text-right">
                                                                    <input type="submit" name="submit_change_role" value="Update" class="form-control btn btn-primary mt-2">
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div><!-- /.modal-content -->
                                            </div><!-- /.modal-dialog -->
                                        </div><!-- /.modal -->  
                                   
<?php 
                $sql = "SELECT DATE(createDate) AS date, COUNT(*) AS user_count 
                        FROM fund_raise_applications 
                        WHERE createDate >= CURDATE() - INTERVAL 7 DAY
                         AND user_id = '".$user['id']."'
                        GROUP BY DATE(createDate)
                        ORDER BY DATE(createDate) ASC";


            
            $result = $conn->query($sql);
            
            // Create an array for the last 7 days
            $last_seven_days = [];
            for ($i = 6; $i >= 0; $i--) {
                $last_seven_days[] = date('Y-m-d', strtotime("-$i days"));
            }
            
            // Initialize the data array
            $data = [];
            while ($row = $result->fetch_assoc()) {
                $data[] = [
                    'x' => $row['date'],  // Date in 'Y-m-d' format
                    'y' => (int) $row['user_count']  // User count
                ];
            }
            
            // Create a new array that ensures all 7 days are included, even if the count is 0
            $final_data = [];
            foreach ($last_seven_days as $date) {
                $found = false;
                foreach ($data as $entry) {
                    if ($entry['x'] === $date) {
                        $final_data[] = $entry;
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    $final_data[] = ['x' => $date, 'y' => 0];  // Add 0 if no user data for this date
                }
            }
            
            ?>
                     
       <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.1/jquery-ui.min.js" integrity="sha512-MSOo1aY+3pXCOCdGAYoBZ6YGI0aragoQsg1mKKBHXCYPIWxamwOE7Drh+N5CPgGI5SA9IEKJiPjdfqWFWmZtRA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
                      <script>
      $(".toggle-password").click(function() {

  $(this).toggleClass("fa-eye fa-eye-slash");
  var input = $($(this).attr("toggle"));
  if (input.attr("type") == "password") {
    input.attr("type", "text");
  } else {
    input.attr("type", "password");
  }
});
  </script>
            <script>
            var count_users = {
                chart: {
                    type: 'area',
                    height: 80,
                    sparkline: {
                        enabled: true
                    },
                },
                stroke: {
                    curve: 'smooth',
                    width: 2
                },
                fill: {
                    opacity: 0.05,
                },
                series: [{
                    name: 'Users',  // Setting the name for the series
                    data: <?php echo json_encode($final_data); ?>  // PHP-generated JSON data
                }],
                yaxis: {
                    min: 0
                },
                colors: ['#fbb624'],
            }
            
            new ApexCharts(document.querySelector("#count_users"), count_users).render();
            </script>
              
        <?php
              
 
             


                $sql = "SELECT DATE(createDate) AS date, COUNT(*) AS user_count 
                        FROM fund_raise_applications 
                        WHERE createDate >= CURDATE() - INTERVAL 7 DAY
                         AND user_id = '".$user['id']."'
                         AND status='2'
                        GROUP BY DATE(createDate)
                        ORDER BY DATE(createDate) ASC";


            
            $result = $conn->query($sql);
            
            // Create an array for the last 7 days
            $last_seven_days = [];
            for ($i = 6; $i >= 0; $i--) {
                $last_seven_days[] = date('Y-m-d', strtotime("-$i days"));
            }
            
            // Initialize the data array
            $data = [];
            while ($row = $result->fetch_assoc()) {
                $data[] = [
                    'x' => $row['date'],  // Date in 'Y-m-d' format
                    'y' => (int) $row['user_count']  // User count
                ];
            }
            
            // Create a new array that ensures all 7 days are included, even if the count is 0
            $final_data = [];
            foreach ($last_seven_days as $date) {
                $found = false;
                foreach ($data as $entry) {
                    if ($entry['x'] === $date) {
                        $final_data[] = $entry;
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    $final_data[] = ['x' => $date, 'y' => 0];  // Add 0 if no user data for this date
                }
            }
            
            ?>
            <script>
            var apex_column123 = {
                chart: {
                    type: 'area',
                    height: 80,
                    sparkline: {
                        enabled: true
                    },
                },
                stroke: {
                    curve: 'smooth',
                    width: 2
                },
                fill: {
                    opacity: 0.05,
                },
                series: [{
                    name: 'Users',  // Setting the name for the series
                    data: <?php echo json_encode($final_data); ?>  // PHP-generated JSON data
                }],
                yaxis: {
                    min: 0
                },
                colors: ['#1ECDCD'],
            }
            
            new ApexCharts(document.querySelector("#apex_column123"), apex_column123).render();
            
            
            




            </script>
            <?php
if (isset($_GET['chart']) && $_GET['chart'] == 'last_month') {
    $user_id = $user['id'];

    // Generate last 30 days excluding today
    $dates = [];
    for ($i = 30; $i >= 1; $i--) {
        $dates[] = date('Y-m-d', strtotime("-$i days"));
    }

    $activeData = [];
    $canceledData = [];
    $incompleteData = [];

    foreach ($dates as $date) {
        $query_active = "SELECT COUNT(*) AS count FROM fund_raise_applications WHERE status = 2 AND user_id = $user_id AND DATE(createDate) = '$date'";
        $query_canceled = "SELECT COUNT(*) AS count FROM fund_raise_applications WHERE status = 4 AND user_id = $user_id AND DATE(createDate) = '$date'";
        $query_incomplete = "SELECT COUNT(*) AS count FROM fund_raise_applications WHERE status = 0 AND user_id = $user_id AND DATE(createDate) = '$date'";

        $res_active = mysqli_query($conn, $query_active);
        $res_canceled = mysqli_query($conn, $query_canceled);
        $res_incomplete = mysqli_query($conn, $query_incomplete);

        $activeData[] = mysqli_fetch_assoc($res_active)['count'];
        $canceledData[] = mysqli_fetch_assoc($res_canceled)['count'];
        $incompleteData[] = mysqli_fetch_assoc($res_incomplete)['count'];
    }

    // Convert dates to format like '02 May'
    $dateLabels = array_map(function($d) {
        return date('d M', strtotime($d));
    }, $dates);
?>
<script>
    var options = {
        chart: {
            height: 350,
            type: 'area'
        },
        dataLabels: {
            enabled: false
        },
        colors: ['#00bcd4', '#7043c1', '#ff9800'],
        stroke: {
            curve: 'smooth'
        },
        markers: {
            size: 3,
            opacity: 0.9,
            colors: ["#f93b7a"],
            strokeColor: "#fff",
            strokeWidth: 2,
            style: 'inverted',
            hover: {
                size: 5,
            }
        },
        series: [{
            name: 'Active Fundraiser Applications',
            data: <?php echo json_encode($activeData); ?>
        }, {
            name: 'Canceled Fundraiser Applications',
            data: <?php echo json_encode($canceledData); ?>
        }, {
            name: 'Incomplete Fundraiser Applications',
            data: <?php echo json_encode($incompleteData); ?>
        }],
        xaxis: {
            categories: <?php echo json_encode($dateLabels); ?>,
            labels: {
                rotate: -45,
                style: {
                    fontSize: '10px'
                }
            }
        },
        tooltip: {
            x: {
                format: 'dd MMM'
            },
        }
    };

    var chart = new ApexCharts(document.querySelector("#d2_overview_user"), options);
    chart.render();
</script>
<?php
}
?>

            <?php
if (isset($_GET['chart']) && $_GET['chart'] == 'last_week') {
    $user_id = $user['id'];

    // Generate last 7 dates excluding today
    $dates = [];
    for ($i = 7; $i >= 1; $i--) {
        $dates[] = date('Y-m-d', strtotime("-$i days"));
    }

    // Initialize arrays for each status
    $activeData = [];
    $canceledData = [];
    $incompleteData = [];

    // Fetch data for each date
    foreach ($dates as $date) {
        $query_active = "SELECT COUNT(*) AS count FROM fund_raise_applications WHERE status = 2 AND user_id = $user_id AND DATE(createDate) = '$date'";
        $query_canceled = "SELECT COUNT(*) AS count FROM fund_raise_applications WHERE status = 4 AND user_id = $user_id AND DATE(createDate) = '$date'";
        $query_incomplete = "SELECT COUNT(*) AS count FROM fund_raise_applications WHERE status = 0 AND user_id = $user_id AND DATE(createDate) = '$date'";

        $res_active = mysqli_query($conn, $query_active);
        $res_canceled = mysqli_query($conn, $query_canceled);
        $res_incomplete = mysqli_query($conn, $query_incomplete);

        $activeData[] = mysqli_fetch_assoc($res_active)['count'];
        $canceledData[] = mysqli_fetch_assoc($res_canceled)['count'];
        $incompleteData[] = mysqli_fetch_assoc($res_incomplete)['count'];
    }

    // Convert dates to readable format for labels (e.g., 25 Apr)
    $dateLabels = array_map(function($d) {
        return date('d M', strtotime($d));
    }, $dates);
?>
<script>
    var options = {
        chart: {
            height: 350,
            type: 'area', // ✅ Area chart with smooth lines
        },
        dataLabels: {
            enabled: false
        },
        colors: ['#00bcd4', '#7043c1', '#ff9800'], // Colors for each series
        stroke: {
            curve: 'smooth'
        },
        markers: {
            size: 3,
            opacity: 0.9,
            colors: ["#f93b7a"],
            strokeColor: "#fff",
            strokeWidth: 2,
            style: 'inverted',
            hover: {
                size: 5,
            }
        },
        series: [{
            name: 'Active Fundraiser Applications',
            data: <?php echo json_encode($activeData); ?>
        }, {
            name: 'Canceled Fundraiser Applications',
            data: <?php echo json_encode($canceledData); ?>
        }, {
            name: 'Incomplete Fundraiser Applications',
            data: <?php echo json_encode($incompleteData); ?>
        }],
        xaxis: {
            categories: <?php echo json_encode($dateLabels); ?>,
        },
        tooltip: {
            x: {
                format: 'dd MMM'
            },
        }
    };

    var chart = new ApexCharts(document.querySelector("#d2_overview_user"), options);
    chart.render();
</script>
<?php
}
?>

            <?php
            if(isset($_GET['chart']) && $_GET['chart']=='today'){
                // Get today's application counts (as explained earlier)
$user_id = $user['id'];

$query_active = "SELECT COUNT(*) AS count FROM fund_raise_applications WHERE status = 2 AND user_id = $user_id AND DATE(createDate) = CURDATE()";
$query_canceled = "SELECT COUNT(*) AS count FROM fund_raise_applications WHERE status = 4 AND user_id = $user_id AND DATE(createDate) = CURDATE()";
$query_incomplete = "SELECT COUNT(*) AS count FROM fund_raise_applications WHERE status = 0 AND user_id = $user_id AND DATE(createDate) = CURDATE()";

$result_active = mysqli_query($conn, $query_active);
$result_canceled = mysqli_query($conn, $query_canceled);
$result_incomplete = mysqli_query($conn, $query_incomplete);

$todayActive = mysqli_fetch_assoc($result_active)['count'];
$todayCanceled = mysqli_fetch_assoc($result_canceled)['count'];
$todayIncomplete = mysqli_fetch_assoc($result_incomplete)['count'];

$todayLabel = date('d M Y'); // e.g., "02 May 2025"
?>
<script>

    var options = {
        chart: {
            height: 350,
            type: 'bar' // Changed to bar chart
        },
        dataLabels: {
            enabled: true
        },
        colors: ['#00bcd4', '#7043c1', '#ff9800'],
        stroke: {
            width: 2
        },
        series: [{
            name: 'Active Fundraiser Applications',
            data: [<?php echo $todayActive; ?>]
        }, {
            name: 'Canceled Fundraiser Applications',
            data: [<?php echo $todayCanceled; ?>]
        }, {
            name: 'Incomplete Fundraiser Applications',
            data: [<?php echo $todayIncomplete; ?>]
        }],
        xaxis: {
            categories: ['<?php echo $todayLabel; ?>'] // Today's date on x-axis
        },
        tooltip: {
            x: {
                show: true
            }
        }
    };

    var chart = new ApexCharts(document.querySelector("#d2_overview_user"), options);
    chart.render();
</script>
<?php
            }

?>



    <?php
                if((isset($_GET['chart']) && $_GET['chart']=='last_year') || !isset($_GET['chart'])){
                    // Assuming your database connection is in $conn
$user_id = $user['id']; // Get the user id dynamically

// SQL query to fetch count of applications by month for the given user
$query = "SELECT MONTH(createDate) AS month, COUNT(*) AS count
          FROM fund_raise_applications
          WHERE status = 2 AND user_id = $user_id
          GROUP BY MONTH(createDate)
          ORDER BY MONTH(createDate)";

// Execute the query using mysqli_query
$result = mysqli_query($conn, $query);

// Initialize the monthly data array with 12 zeroes (one for each month)
$monthlyData = array_fill(0, 12, 0); 

// Loop through the result set and populate the monthly data array
while ($row = mysqli_fetch_assoc($result)) {
    $monthlyData[$row['month'] - 1] = $row['count']; // Store the count in the correct month index
}
// Assuming your database connection is in $conn
$user_id = $user['id']; // Get the user id dynamically

// SQL query to fetch count of "Active Fundraiser Applications" by month for the given user
$query_active = "SELECT MONTH(createDate) AS month, COUNT(*) AS count
                 FROM fund_raise_applications
                 WHERE status = 2 AND user_id = $user_id
                 GROUP BY MONTH(createDate)
                 ORDER BY MONTH(createDate)";

// SQL query to fetch count of "Canceled Fundraiser Applications" by month for the given user
$query_incomplete = "SELECT MONTH(createDate) AS month, COUNT(*) AS count
                   FROM fund_raise_applications
                   WHERE status = 0 AND user_id = $user_id
                   GROUP BY MONTH(createDate)
                   ORDER BY MONTH(createDate)";

// SQL query to fetch count of "Incomplete Fundraiser Applications" by month for the given user
$query_canceled = "SELECT MONTH(createDate) AS month, COUNT(*) AS count
                     FROM fund_raise_applications
                     WHERE status = 4 AND user_id = $user_id
                     GROUP BY MONTH(createDate)
                     ORDER BY MONTH(createDate)";

// Execute the queries using mysqli_query
$result_active = mysqli_query($conn, $query_active);
$result_canceled = mysqli_query($conn, $query_canceled);
$result_incomplete = mysqli_query($conn, $query_incomplete);

// Initialize the monthly data arrays with 12 zeroes (one for each month)
$monthlyDataActive = array_fill(0, 12, 0); 
$monthlyDataCanceled = array_fill(0, 12, 0); 
$monthlyDataIncomplete = array_fill(0, 12, 0); 

// Loop through the result sets and populate the monthly data arrays
while ($row = mysqli_fetch_assoc($result_active)) {
    $monthlyDataActive[$row['month'] - 1] = $row['count']; 
}

while ($row = mysqli_fetch_assoc($result_canceled)) {
    $monthlyDataCanceled[$row['month'] - 1] = $row['count']; 
}

while ($row = mysqli_fetch_assoc($result_incomplete)) {
    $monthlyDataIncomplete[$row['month'] - 1] = $row['count']; 
}
?>


<script>
    var options = {
        chart: {
            height: 350,
            type: 'area',
        },
        dataLabels: {
            enabled: false
        },
        colors: ['#00bcd4', '#7043c1', '#ff9800'], // Colors for each series
        stroke: {
            curve: 'smooth'
        },
        markers: {
            size: 3,
            opacity: 0.9,
            colors: ["#f93b7a"],
            strokeColor: "#fff",
            strokeWidth: 2,
            style: 'inverted',
            hover: {
                size: 5,
            }
        },
        series: [{
            name: 'Active Fundraiser Applications',
            data: <?php echo json_encode($monthlyDataActive); ?> // Inject PHP data for Active applications
        }, {
            name: 'Canceled Fundraiser Applications',
            data: <?php echo json_encode($monthlyDataCanceled); ?> // Inject PHP data for Canceled applications
        }, {
            name: 'Incomplete Fundraiser Applications',
            data: <?php echo json_encode($monthlyDataIncomplete); ?> // Inject PHP data for Incomplete applications
        }],
        xaxis: {
            type: 'month',
            categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        },
        tooltip: {
            x: {
                format: 'dd/MM/yy HH:mm'
            },
        }
    };

    var chart = new ApexCharts(document.querySelector("#d2_overview_user"), options);
    chart.render();
</script>
<?php
                }

?>


<?php


?>


<script>
$(document).ready(function() {
   //Buttons examples
  var table = $('#datatable-buttons-one').DataTable({
      lengthChange: false,
         dom: 'Bfrtip', // 👈 THIS is required for buttons to show
    buttons: ['copy', 'excel', 'pdf', 'colvis'],
  });
});
</script>
<script>
    
$(document).ready(function() {
// $( "#minDate" ).datepicker();
// $( "#maxDate" ).datepicker();
    $('#data_type').on('change',function(e){
        e.preventDefault();
        var val=$(this).val();
        window.location='?chart='+val+'&id='+<?php echo $user_id; ?>;
    })
    // Custom date filter
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        var min = $('#minDate').val();
        var max = $('#maxDate').val();
        var dateStr = data[4]; // Assuming the date is in the 5th column (index 4)

        // Convert d/m/Y to Y-m-d for comparison
        var parts = dateStr.split('/');
        if (parts.length !== 3) return false; // Skip if invalid date
        var formatted = parts[2] + '-' + parts[1] + '-' + parts[0]; // Y-m-d

        if (min && formatted < min) return false;
        if (max && formatted > max) return false;

        return true;
    });

var table = $('#dashboard_table_latest_fundraisers').DataTable({
    responsive: true,
    pageLength: 10,
    ordering: true,
    dom: 'Bfrtip', // 👈 THIS is required for buttons to show
    buttons: ['copy', 'excel', 'pdf', 'colvis'],
    language: {
        search: "Search fundraisers:"
    }
});


    // Re-draw table on date input change
    $('#minDate, #maxDate').on('change', function () {
        table.draw();
    });
});
</script>
<script>
        function loadNotes() {
        $.ajax({
            url: 'ajax_fetch_notes.php',
            type: 'GET',
            data: { user_id: currentUserId }, // 👈 pass here too if needed
            success: function (data) {
                $('#notesContainer').html(data);
            },
            error: function () {
                $('#notesContainer').html('<div class="text-danger">Failed to load notes.</div>');
            }
        });
    }
$(document).ready(function () {


    
    loadNotes(); // initial load

    $('#noteForm').submit(function (e) {
        e.preventDefault();

        var note = $('#note').val().trim();
        if (note === '') return;

        $.ajax({
            url: 'ajax_add_note.php',
            type: 'POST',
            data: {
                note: note,
                user_id: currentUserId // 👈 yeh lo user ID AJAX se
            },
            success: function () {
                $('#note').val('');
                loadNotes();
            },
            error: function () {
                alert('Error adding note.');
            }
        });
    });

});
   // 🧨 DELETE NOTE (Event delegation)
    $(document).on('click', '.delete-note', function () {
        var noteId = $(this).data('id');

        if (confirm('Are you sure you want to delete this note?')) {
            $.ajax({
                url: 'ajax_delete_note.php',
                type: 'POST',
                data: { id: noteId, user_id: currentUserId },
                success: function () {
                    loadNotes();
                },
                error: function () {
                    alert('Error deleting note.');
                }
            });
        }
    });
</script>

    </body>
</html>