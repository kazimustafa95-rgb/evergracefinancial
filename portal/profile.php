<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Profile</title>
 <?php include('inc/links.php') ?>
    </head>

    <body>
        <?php
        $Q="SELECT * FROM Users where id='".$_SESSION['user']['id']."'";
        $re=mysqli_query($conn,$Q);
        $user=mysqli_fetch_assoc($re);

        
        ?>
        <!-- Top Bar Start -->
       <?php include('inc/topbar.php'); ?>
        <!-- Top Bar End -->
        <div class="page-wrapper-img">
            <div class="page-wrapper-img-inner">
                <div class="sidebar-user media">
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
                    
                    <span class="online-icon"><i class="mdi mdi-record text-success"></i></span>
                    <div class="media-body">
                        <h5 class="text-light"><?php echo $user['fname']." ".$user['lname']; ?> </h5>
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
                                                                            if($user['role']=='admin'){
                                                                                echo 'Admin';
                                                                            }else{
                                                                                echo 'User';
                                                                            }
                                                                            
                                                                            ?></p>
                                                        </div>
                                                    </div>
                                                </div><!--end col-->

                                                <div class="col-lg-4 mb-3 mb-lg-0">
                                                     <div class="card">
                                                        <div class="card-body mb-0">
                                                            <div class="row">                                            
                                                                <div class="col-8 align-self-center">
                                                                    <div class="">
                                                                        <h4 class="mt-0 header-title">
                                                                            <?php
                                                                            if($user['role']=='admin'){
                                                                                echo 'Total Users';
                                                                            }else{
                                                                                echo 'Total Fundraisers';
                                                                            }
                                                                            
                                                                            ?>
                                                                            
                                                                            
                                                                            </h4>
                                                                        <h2 class="mt-0 font-weight-bold text-dark">
                                                                           <?php 
                                                                           if($user['role']=='admin'){
                                                                                 $Q="SELECT count(*) as total_users FROM Users where role ='user'";
                                                                            }else{
                                                                                $Q="SELECT  count(*) as total_users  FROM `fund_raise_applications` WHERE user_id='".$_SESSION['user']['id']."'";
                                                                            }
                                                                           
                                                                           if($re=mysqli_query($conn,$Q)){
                                                                               $row=mysqli_fetch_assoc($re);
                                                                               echo $row['total_users'];
                                                                           }
                                                                           
                                                                           ?></h2> 
                                                                    </div>
                                                                </div><!--end col-->
                                                                <div class="col-4 align-self-center">
                                                                    <div class="icon-info text-right">
                                                                        <i class="dripicons-user bg-soft-warning"></i>
                                                                    </div>
                                                                </div><!--end col-->
                                                            </div><!--end row-->
                                                        </div><!--end card-body-->
                                                        <div class="card-body overflow-hidden p-0">
                                                            <div class="d-flex mb-0 h-100 dash-info-box">
                                                                <div class="w-100">                                                
                                                                    <div class="apexchart-wrapper">
                                                                        <div id="count_users" class="chart-gutters"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div><!--end card-body-->                                                                    
                                                    </div><!--end card-->
                                                </div><!--end col-->
                                                <div class="col-lg-4 mb-2 mb-lg-0">
                                                  <div class="card">
                                                    <div class="card-body mb-0">
                                                        <div class="row">                                            
                                                            <div class="col-8 align-self-center">
                                                                <div class="">
                                                                    <h4 class="mt-0 header-title">
                                                                           <?php
                                                                            if($user['role']=='admin'){
                                                                                echo 'Verified Users';
                                                                            }else{
                                                                                echo 'Approved Fundraisers';
                                                                            }
                                                                            
                                                                            ?>
                                                                       
                                                                        </h4>
                                                                    <h2 class="mt-0 font-weight-bold text-dark">
                                                                        <?php 
                                                                           if($user['role']=='admin'){
                                                                                $Q="SELECT count(*) as total_users FROM Users where role ='user' and phone!=''";
                                                                            }else{
                                                                                $Q="SELECT  count(*) as total_users  FROM `fund_raise_applications` WHERE user_id='".$_SESSION['user']['id']."' and `status`='2'";
                                                                            }
                                                                           
                                                                           if($re=mysqli_query($conn,$Q)){
                                                                               $row=mysqli_fetch_assoc($re);
                                                                               echo $row['total_users'];
                                                                           }
                                                                           
                                                                           ?>
                                                                    </h2> 
                                                                </div>
                                                            </div><!--end col-->
                                                            <div class="col-4 align-self-center">
                                                                <div class="icon-info text-right">
                                                                    <i class="dripicons-wallet bg-soft-success"></i>
                                                                </div>
                                                            </div><!--end col-->
                                                        </div><!--end row-->
                                                    </div><!--end card-body-->
                                                    <div class="card-body overflow-hidden p-0">
                                                        <div class="d-flex mb-0 h-100 dash-info-box">
                                                            <div class="w-100">                                                
                                                                <div class="apexchart-wrapper">
                                                                    <div id="apex_column123" class="chart-gutters"></div>
                                                                </div>
                                                            </div>
                                                        </div>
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
                                            <a class="nav-link active" id="profile-settings-tab" data-toggle="pill" href="#profile-settings" aria-selected="true">Profile Information</a>
                                            <!--<a class="nav-link " id="profile-dash-tab" data-toggle="pill" href="#profile-dash" aria-selected="false">Quick Actions</a>-->
                                            <!--<a class="nav-link" id="profile-activities-tab" data-toggle="pill" href="#profile-activities" aria-selected="false">Goal Tracker</a>-->
                                            <!--<a class="nav-link  mb-0 d-flex justify-content-between align-items-center" id="profile-pro-stock-tab" data-toggle="pill" href="#profile-pro-stock" aria-selected="false">-->
                                            <!--    Products Stock-->
                                            <!--    <span class="badge badge-warning">8</span>-->
                                            <!--</a>-->
                                            
                                        </div>
                                    </div><!--end card-body-->
                                </div><!--end card-->

                                <div class="card">
                                    <div class="card-body">
              
                                        <h6>About :</h6>
                                        <p class="text-muted font-13"><?php echo $user['Bio']; ?>
                                        </p>
                                        <hr>
                                        <div class="button-list btn-social-icon">                                                
                                            <button type="button" class="btn btn-facebook btn-round">
                                                <i class="fab fa-facebook-f"></i>
                                            </button>
    
                                            <button type="button" class="btn btn-twitter btn-round ml-2">
                                                <i class="fab fa-twitter"></i>
                                            </button>
    
                                            <button type="button" class="btn btn-info btn-round  ml-2">
                                                <i class="fab fa-linkedin"></i>
                                            </button>
    
                                            <button type="button" class="btn btn-pink btn-round  ml-2">
                                                <i class="fab fa-dribbble"></i>
                                            </button>
                                        </div>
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
                                            <div class="tab-pane fade " id="profile-dash">
                                                <h4 class="header-title mt-0">Overview</h4>                                         
                                                <div class="chart-demo dash-apex-chart m-0">
                                                    <div id="d2_overview" class="apex-charts"></div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="card shadow-none  overflow-hidden">
                                                            <div class="card-body bg-gradient2">
                                                                <div class="">
                                                                    <div class="card-icon">
                                                                        <i class="fas fa-coins"></i>
                                                                    </div>
                                                                    <h2 class="font-weight-bold text-white">$85750.00</h2>
                                                                    <p class="text-white mb-0 font-16">Total payments</p>                                            
                                                                </div>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="">
                                                                    <div id="d1_payment" class="apex-charts"></div>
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
                                                                    <h2 class="font-weight-bold text-white">10</h2>
                                                                    <p class="text-white mb-0 font-16">Top 10 Best Saler This Month</p>                                            
                                                                </div>
                                                            </div><!--end card-body-->
                                                            <div class="card-body dash-info-carousel">                                        
                                                                <div id="carousel_best_saler" class="carousel slide" data-ride="carousel">
                                                                    <div class="carousel-inner">
                                                                        <div class="carousel-item active">
                                                                            <div class="text-center">
                                                                                <img src="assets/images/users/user-4.jpg" alt="user" class="rounded-circle thumb-xl img-thumbnail mb-1">
                                                                                <h5>Nancy Flanary</h5>
                                                                                <p class="font-12 text-muted"><i class="fas fa-globe mr-2"></i>USA Dealer</p>
                                                                                <p class="mb-0 text-muted">Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin.</p>
                                                                                <div class="mt-2 align-item-center">
                                                                                    <h5 class="font-20 d-inline-block mb-0 mr-3 align-self-center">$34800.00</h5>
                                                                                    <a class="btn btn-sm btn-primary text-light mb-2"><i class="mdi mdi-email-outline mr-1"></i>Message</a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="carousel-item">
                                                                            <div class="text-center">
                                                                                <img src="assets/images/users/user-4.jpg" alt="user" class="rounded-circle thumb-xl img-thumbnail mb-1">
                                                                                <h5>Donald Gardner</h5>
                                                                                <p class="font-12 text-muted"><i class="fas fa-globe mr-2"></i>Russia Dealer</p>
                                                                                <p class="mb-0 text-muted">Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin.</p>
                                                                                <div class="mt-2 align-item-center">
                                                                                    <h5 class="font-20 d-inline-block mb-0 mr-3 align-self-center">$31200.00</h5>
                                                                                    <a class="btn btn-sm btn-primary text-light mb-2"><i class="mdi mdi-email-outline mr-1"></i>Message</a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="carousel-item">
                                                                            <div class="text-center">
                                                                                <img src="assets/images/users/user-4.jpg" alt="user" class="rounded-circle thumb-xl img-thumbnail mb-1">
                                                                                <h5>Matt Rosales</h5>
                                                                                <p class="font-12 text-muted"><i class="fas fa-globe mr-2"></i>Spain Dealer</p>
                                                                                <p class="mb-0 text-muted">Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin.</p>
                                                                                <div class="mt-2 align-item-center">
                                                                                    <h5 class="font-20 d-inline-block mb-0 mr-3 align-self-center">$29200.00</h5>
                                                                                    <a class="btn btn-sm btn-primary text-light mb-2"><i class="mdi mdi-email-outline mr-1"></i>Message</a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <a class="carousel-control-prev" href="#carousel_best_saler" role="button" data-slide="prev">
                                                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                                    <span class="sr-only">Previous</span>
                                                                    </a>
                                                                    <a class="carousel-control-next" href="#carousel_best_saler" role="button" data-slide="next">
                                                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                                    <span class="sr-only">Next</span>
                                                                    </a>
                                                                </div>
                                                            </div><!--end card-body-->
                                                        </div><!--end card-->
                                                    </div><!--end col-->
                                                </div><!--end row-->                                                
                                            </div><!--end tab-pane-->

                                            <div class="tab-pane fade" id="profile-activities">
                                                <h4 class="mt-0 header-title mb-3">Activity</h4>
                                                <div class="activity">
                                                    <i class="mdi mdi-check text-primary"></i>
                                                    <div class="time-item">
                                                        <div class="item-info">
                                                            <div class="text-muted text-right font-10">5 minutes ago</div>
                                                            <h5 class="my-0">Task finished</h5>
                                                            <p class="text-muted font-13">Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                                                <a href="#" class="text-info">[more info]</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <img src="assets/images/users/user-4.jpg" alt="" class="img-activity">                                                                                                            
                                                    <div class="time-item">
                                                        <div class="item-info">
                                                            <div class="text-muted text-right font-10">30 minutes ago</div>
                                                            <h5 class="my-0">Task Overdue</h5>
                                                            <p class="text-muted font-13">Lorem ipsum dolor sit amet.
                                                                <a href="#" class="text-info">[more info]</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <i class="mdi mdi-alert-outline text-danger"></i>    
                                                    <div class="time-item ">
                                                        <div class="item-info">
                                                            <div class="text-muted text-right font-10">50 minutes ago</div>
                                                            <h5 class="my-0">Task finished</h5>
                                                            <p class="text-muted font-13">There are many variations of passages of Lorem Ipsum available.
                                                                <a href="#" class="text-info">[more info]</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <img src="assets/images/users/user-6.jpg" alt="" class="img-activity">
                                                    <div class="time-item ">
                                                        <div class="item-info">
                                                            <div class="text-muted text-right font-10">1 Day ago</div>
                                                            <h5 class="my-0">New Comment</h5>
                                                            <p class="text-muted font-13">Lorem ipsum dolor sit amet.
                                                                <a href="#" class="text-info">[more info]</a>
                                                            </p>
                                                            <img src="assets/images/products/img-4.png" alt="" class="thumb-sm rounded">
                                                            <img src="assets/images/products/img-5.png" alt="" class="thumb-sm rounded">
                                                        </div>
                                                    </div>
                                                    <img src="assets/images/users/user-8.jpg" alt="" class="img-activity">                                                                                                                                
                                                    <div class="time-item">
                                                        <div class="item-info">
                                                            <div class="text-muted text-right font-10">3 Day ago</div>
                                                            <h5 class="my-0">Task finished</h5>
                                                            <p class="text-muted font-13 mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                                                <a href="#" class="text-info">[more info]</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <i class="mdi mdi-comment-outline text-info"></i>
                                                    <div class="time-item">
                                                        <div class="item-info">
                                                            <div class="text-muted text-right font-10">5 minutes ago</div>
                                                            <h5 class="my-0">Task finished</h5>
                                                            <p class="text-muted font-13">Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                                                <a href="#" class="text-info">[more info]</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <img src="assets/images/users/user-8.jpg" alt="" class="img-activity">                                                                                                            
                                                    <div class="time-item">
                                                        <div class="item-info">
                                                            <div class="text-muted text-right font-10">30 minutes ago</div>
                                                            <h5 class="my-0">Task Overdue</h5>
                                                            <p class="text-muted font-13">Lorem ipsum dolor sit amet.
                                                                <a href="#" class="text-info">[more info]</a>
                                                            </p>
                                                            <img src="assets/images/products/img-2.png" alt="" class="thumb-sm rounded">
                                                        </div>
                                                    </div>
                                                    <i class="mdi mdi-check text-primary"></i>
                                                    <div class="time-item">
                                                        <div class="item-info">
                                                            <div class="text-muted text-right font-10">5 minutes ago</div>
                                                            <h5 class="my-0">Task finished</h5>
                                                            <p class="text-muted font-13">Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                                                <a href="#" class="text-info">[more info]</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <img src="assets/images/users/user-8.jpg" alt="" class="img-activity">                                                                                                            
                                                    <div class="time-item">
                                                        <div class="item-info">
                                                            <div class="text-muted text-right font-10">30 minutes ago</div>
                                                            <h5 class="my-0">Task Overdue</h5>
                                                            <p class="text-muted font-13">Lorem ipsum dolor sit amet.
                                                                <a href="#" class="text-info">[more info]</a>
                                                            </p>                                                            
                                                        </div>
                                                    </div>                                                                
                                                </div> <!--end activity-->

                                                <div class="activity-meeting">
                                                    <div class="meeting-title">
                                                        <p class="text-muted mb-0 float-right"><i class="mdi mdi-calendar mr-1"></i>14 Feb 2019</p>
                                                        <h4 class="header-title mb-3">Meeting With Managers</h4>
                                                        <div class="card-body bg-light">
                                                            <ul class=" mb-0">
                                                                <li>There are many variations of passages of Lorem Ipsum available</li>
                                                                <li>Contrary to popular belief, Lorem Ipsum is not simply random text. </li>
                                                                <li>Various versions have evolved over the years, sometimes by accident.</li>
                                                                <li>This book is a treatise on the theory of ethics, very popular during the Renaissance. </li>
                                                            </ul>
                                                        </div><!--end card-body-->
                                                    </div>
                                                </div>
                                            </div><!--end tab-pane-->

                                            <div class="tab-pane fade" id="profile-pro-stock">
                                                <h4 class="mt-0 header-title mb-3">Stock Products</h4>
                                                <div class="table-responsive">
                                                    <table class="table table-hover mb-0">
                                                        <thead>
                                                            <tr class="align-self-center">
                                                                <th>No</th>
                                                                <th>Product Name</th>
                                                                <th>Company</th>                                                                
                                                                <th>Sku</th>
                                                                <th>Color</th>
                                                                <th>Size</th>
                                                                <th>Pics</th>
                                                                <th>Rating</th>                                                                                    
                                                            </tr><!--end tr-->
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td><img src="assets/images/products/img-2.png" alt="" class="thumb-sm rounded-circle mr-2">Watch</td>
                                                                <td>Rado</td>
                                                                <td>F500</td>
                                                                <td>White, <del>Blue</del></td>
                                                                <td>3,<del>4</del>,5</td>
                                                                <td>55</td>
                                                                <td>
                                                                    <i class="mdi mdi-star text-warning"></i>
                                                                    <i class="mdi mdi-star text-warning"></i>
                                                                    <i class="mdi mdi-star text-warning"></i>
                                                                    <i class="mdi mdi-star-half text-warning"></i>
                                                                    <i class="mdi mdi-star-outline  text-warning"></i>
                                                                </td>                                                                        
                                                            </tr><!--end tr-->
                                                            <tr>
                                                                <td>2</td>
                                                                <td><img src="assets/images/products/img-4.png" alt="" class="thumb-sm rounded-circle mr-2">Purse</td>
                                                                <td>Lavie</td>
                                                                <td>P500</td>
                                                                <td>Green,Blue <del>Red</del></td>
                                                                <td>Medium ,<del>Long</del></td>
                                                                <td>14</td>
                                                                <td>
                                                                    <i class="mdi mdi-star text-warning"></i>
                                                                    <i class="mdi mdi-star text-warning"></i>
                                                                    <i class="mdi mdi-star text-warning"></i>
                                                                    <i class="mdi mdi-star-half text-warning"></i>
                                                                    <i class="mdi mdi-star-outline  text-warning"></i>
                                                                </td>                                         
                                                            </tr><!--end tr-->
                                                            
                                                            <tr>
                                                                <td>3</td>
                                                                <td><img src="assets/images/products/img-5.png" alt="" class="thumb-sm rounded-circle mr-2">Shoes</td>
                                                                <td>Reebok</td>
                                                                <td>R400</td>
                                                                <td>White,Gray <del>Red</del></td>
                                                                <td>5 to 10 <del>11, 12</del></td>
                                                                <td>10</td>
                                                                <td>
                                                                    <i class="mdi mdi-star text-warning"></i>
                                                                    <i class="mdi mdi-star text-warning"></i>
                                                                    <i class="mdi mdi-star text-warning"></i>
                                                                    <i class="mdi mdi-star-half text-warning"></i>
                                                                    <i class="mdi mdi-star-outline  text-warning"></i>
                                                                </td>                                         
                                                            </tr><!--end tr-->
                                                            
                                                            <tr>
                                                                <td>4</td>
                                                                <td><img src="assets/images/products/img-3.png" alt="" class="thumb-sm rounded-circle mr-2">Headphone</td>
                                                                <td>MI</td>
                                                                <td>Mi450</td>
                                                                <td>Black, Blue <del>white</del></td>
                                                                <td>-</td>
                                                                <td>4</td>
                                                                <td>
                                                                    <i class="mdi mdi-star text-warning"></i>
                                                                    <i class="mdi mdi-star text-warning"></i>
                                                                    <i class="mdi mdi-star text-warning"></i>
                                                                    <i class="mdi mdi-star-half text-warning"></i>
                                                                    <i class="mdi mdi-star-outline  text-warning"></i>
                                                                </td>                                         
                                                            </tr><!--end tr-->
                                                        </tbody><!--end tbody-->
                                                    </table><!--end table-->
                                                </div><!--end table-responsive-->
                                                <div class="pt-3 border-top text-right">
                                                    <a href="#" class="text-primary">View all <i class="mdi mdi-arrow-right"></i></a>
                                                </div> 

                                                <div class="new-product mt-5">
                                                    <h4 class="mt-0 header-title">Coming Soon Products</h4>
                                                    <p class="text-muted">There are many variations of passages of Lorem Ipsum available but the majority have suffered alteration in some form, by injected. </p>
                                                    <div class="row">
                                                        <div class="col-lg-4">
                                                            <div class="new-product-img">
                                                                <div class="card-body text-center">
                                                                    <img src="assets/images/products/img-1.png" alt="" height="220" class="">
                                                                    <h4 class="mb-0">Nike Bag</h4>
                                                                    <small class="text-muted">New Modal Nike Bag</small>
                                                                    <h6>MRP: $99.00</h6>
                                                                </div>
                                                            </div>
                                                        </div><!--end col-->
                                                        <div class="col-lg-4">
                                                            <div class="new-product-img">
                                                                <div class="card-body text-center">
                                                                    <img src="assets/images/products/img-5.png" alt="" height="220" class="">
                                                                    <h4 class="mb-0">Nike Shoes</h4>
                                                                    <small class="text-muted">PU Leather Pasted 20</small>
                                                                    <h6>MRP: $12.00</h6>
                                                                </div>
                                                            </div>
                                                        </div><!--end col-->
                                                        <div class="col-lg-4">
                                                            <div class="new-product-img">
                                                                <div class="card-body text-center">
                                                                    <img src="assets/images/products/img-3.png" alt="" height="220" class="">
                                                                    <h4 class="mb-0">Headphone F2019</h4>
                                                                    <small class="text-muted">Wired Connectivity</small>
                                                                    <h6>MRP: $199.00</h6>
                                                                </div>
                                                            </div>
                                                        </div><!--end col-->
                                                    </div><!--end row-->
                                                </div><!--end new-product-->
                                            </div><!--end tab-pen-->

                                            <div class="tab-pane fade show active" id="profile-settings">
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
                                                                $userId = $_SESSION['user']['id'];
                                                            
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
                                                                    echo "<script> window.location='profile.php?status=true'; </script>";
                                                                } else {
                                                                     echo "<script> window.location='profile.php?status=true'; </script>";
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

                    <?php include('inc/footer.php') ?>
                </div>
                <!-- end page content -->
            </div>
            <!--end page-wrapper-inner -->
        </div>
        <!-- end page-wrapper -->

        <?php include('inc/footer_links.php'); 
            if($_SESSION['user']['role']=='admin'){
             
                $sql = "SELECT DATE(createDate) AS date, COUNT(*) AS user_count 
                        FROM Users 
                        WHERE createDate >= CURDATE() - INTERVAL 7 DAY
                         AND role = 'user'
                    
                        GROUP BY DATE(createDate)
                        ORDER BY DATE(createDate) ASC";
           }
            if($_SESSION['user']['role']=='user'){

                $sql = "SELECT DATE(createDate) AS date, COUNT(*) AS user_count 
                        FROM fund_raise_applications 
                        WHERE createDate >= CURDATE() - INTERVAL 7 DAY
                         AND user_id = '".$_SESSION['user']['id']."'
                        GROUP BY DATE(createDate)
                        ORDER BY DATE(createDate) ASC";
           }

            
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
              
            if($_SESSION['user']['role']=='admin'){
             
               echo  $sql = "SELECT DATE(createDate) AS date, COUNT(*) AS user_count 
                        FROM Users 
                        WHERE createDate >= CURDATE() - INTERVAL 7 DAY
                         AND role = 'user'
                              AND phone !=''
                        GROUP BY DATE(createDate)
                        ORDER BY DATE(createDate) ASC";
           }
            if($_SESSION['user']['role']=='user'){

                $sql = "SELECT DATE(createDate) AS date, COUNT(*) AS user_count 
                        FROM fund_raise_applications 
                        WHERE createDate >= CURDATE() - INTERVAL 7 DAY
                         AND user_id = '".$_SESSION['user']['id']."'
                         AND status='2'
                        GROUP BY DATE(createDate)
                        ORDER BY DATE(createDate) ASC";
           }

            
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
    </body>
</html>