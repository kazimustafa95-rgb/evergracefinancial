<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Dashboard | Evergrace</title>
            <?php include('inc/links.php'); ?>
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.1/themes/base/jquery-ui.min.css" integrity="sha512-TFee0335YRJoyiqz8hA8KV3P0tXa5CpRBSoM0Wnkn7JoJx1kaq1yXL/rb8YFpWXkMOjRcv5txv+C6UluttluCQ==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 
         
       <style>
           .dataTables_length, .dataTables_filter{
               display: inline-flex;
               width:100%;
               margin-top:10px;
           }
             .dataTables_filter{
               justify-content: flex-end;
           }
           #dashboard_table_latest_fundraisers_wrapper .btn-group{
               width: 100% important;
               display: block;
    
           }
       </style>
       <style>
            .update_reject_loader{
                position: absolute;
                top: 0px;
                left: 0px;
                width: 100%;
                height: 100%;
                z-index: 111;
                background: rgba(255, 255, 255, 0.2);
                backdrop-filter: blur(2px);
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .loader123 {
                width: fit-content;
                font-size: 40px;
                font-family: system-ui,sans-serif;
                font-weight: bold;
                text-transform: uppercase;
                color: #0000;
                -webkit-text-stroke: 1px #000;
                background:  linear-gradient(90deg,#0000 33%,#000 0 67%,#0000 0) 0/300% 100% no-repeat text;
                animation: l2 2s linear infinite;
            }
            .loader123:before {
              content: "Loading";
            }
            @keyframes l2 {
              0%{background-position: 100%}
            }
            
            .header-title{
                min-height: 50px;
                font-size:12px;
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
                                <a href="logout.php" data-toggle="tooltip" title="Logout" class=""><i class="mdi mdi-power text-danger"></i></a>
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
        
        <div class="page-wrapper">
            <div class="page-wrapper-inner">

                <!-- Left Sidenav -->
                <?php include('inc/left_sidebar.php'); ?>
           
                <!-- end left-sidenav-->

                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                    <?php
                        if (userHasPermission($userId, 'View Dashboard report boxes', $conn)){
                           ?>
                              <div class="row">
          
                            
                              <div class="col-lg-2">
                                    <div class="card">
                                        <div class="card-body mb-0 p-2">
                                            <div class="">
                                                <div class="row">                                            
                                                    <div class="col-12 align-self-center">
                                                        <div class="text-center">
                                                            <?php
                                                                 if(userHasRole($userId,'User',$conn)){
                              
                             
                                                                 }else{
                                                                     ?>
                                                                     
                                                                        <div class="dropdown">
                                                                            <a style="position:absolute;top:0px;right:0px;padding:0px;line-height:1;" class="nav-link dropdown-toggle waves-effect waves-light nav-user" data-toggle="dropdown" href="#" role="button"
                                                                                aria-haspopup="false" aria-expanded="false">
                                                                              <svg  fill="#000000" height="20px" width="20px" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 32.055 32.055" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path d="M3.968,12.061C1.775,12.061,0,13.835,0,16.027c0,2.192,1.773,3.967,3.968,3.967c2.189,0,3.966-1.772,3.966-3.967 C7.934,13.835,6.157,12.061,3.968,12.061z M16.233,12.061c-2.188,0-3.968,1.773-3.968,3.965c0,2.192,1.778,3.967,3.968,3.967 s3.97-1.772,3.97-3.967C20.201,13.835,18.423,12.061,16.233,12.061z M28.09,12.061c-2.192,0-3.969,1.774-3.969,3.967 c0,2.19,1.774,3.965,3.969,3.965c2.188,0,3.965-1.772,3.965-3.965S30.278,12.061,28.09,12.061z"></path> </g> </g></svg>
                                                                            </a><?php
                                                                                // Get current year
                                                                                $currentYear = date('Y');
                                                                                
                                                                                // Query to count users grouped by year
                                                                                $query = "SELECT YEAR(createDate) as year, COUNT(*) as user_count 
                                                                                          FROM Users 
                                                                                           where role_id='10'
                                                                                           and status !='2'
                                                                                          GROUP BY YEAR(createDate) 
                                                                                          ORDER BY year DESC";
                                                                                
                                                                                $result = mysqli_query($conn, $query);
                                                                                ?>
                                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                                    <!-- User Count by Year Dropdown -->
                                                                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                                                                        <a class="dropdown-item disabled" href="#">
                                                                                            <?php echo ($row['year'] == $currentYear ? 'Current' : $row['year']); ?> 
                                                                                            (<?php echo $row['user_count']; ?>)
                                                                                        </a>
                                                                                    <?php endwhile; ?>
                                                                            </div>
                                                                        </div>
                                                                     <?php
                                                                 }
                                                            
                                                            
                                                            ?>
                                                                 
                                                            <h4 class="mt-0 header-title text-left"> 
                                                            
                                                                <?php
                                                                    echo "Total Users";
                                                                ?>
                                                            </h4>
                                                            <div class="icon-info my-3">
                                                                     <i class="dripicons-user bg-soft-warning"></i>
                                                            </div>
                                                            <h2 class="mt-0 font-weight-bold text-dark"> 
                                                            <?php 

                                                                $Q="SELECT count(*) as total_users FROM Users where role_id='10'  and status !='2'";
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
                                                                       
                                                                     
                                                                           <div class="dropdown">
                                                                            <a style="position:absolute;top:0px;right:0px;padding:0px;line-height:1;" class="nav-link dropdown-toggle waves-effect waves-light nav-user" data-toggle="dropdown" href="#" role="button"
                                                                                aria-haspopup="false" aria-expanded="false">
                                                                              <svg  fill="#000000" height="20px" width="20px" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 32.055 32.055" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path d="M3.968,12.061C1.775,12.061,0,13.835,0,16.027c0,2.192,1.773,3.967,3.968,3.967c2.189,0,3.966-1.772,3.966-3.967 C7.934,13.835,6.157,12.061,3.968,12.061z M16.233,12.061c-2.188,0-3.968,1.773-3.968,3.965c0,2.192,1.778,3.967,3.968,3.967 s3.97-1.772,3.97-3.967C20.201,13.835,18.423,12.061,16.233,12.061z M28.09,12.061c-2.192,0-3.969,1.774-3.969,3.967 c0,2.19,1.774,3.965,3.969,3.965c2.188,0,3.965-1.772,3.965-3.965S30.278,12.061,28.09,12.061z"></path> </g> </g></svg>
                                                                            </a><?php
                                                                                    // Query to get total donated amount grouped by year
                                                                                    $donationQuery = "SELECT YEAR(createDate) as year, SUM(donated_amount) as total 
                                                                                                      FROM donations 
                                                                                                      GROUP BY YEAR(createDate) 
                                                                                                      ORDER BY year DESC";
                                                                                    
                                                                                    $donationResult = mysqli_query($conn, $donationQuery);
                                                                                ?>
                                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                                    <!-- User Count by Year Dropdown -->
                                                                                    <?php while ($donationRow = mysqli_fetch_assoc($donationResult)): ?>
                                                                                        <a class="dropdown-item disabled" href="#">
                                                                                            <?php echo ($donationRow['year'] == $currentYear ? 'Current' : $donationRow['year']); ?> 
                                                                                            ($<?php echo number_format($donationRow['total']); ?>)
                                                                                        </a>
                                                                                    <?php endwhile; ?>
                                                                            </div>
                                                                        </div>
                                                               
                                                            <h4 class="mt-0 header-title text-left">        <?php
                                                            echo "Total Donations";
                                                        ?></h4>
                                                            <div class="icon-info my-3">
                                                                          <i class="dripicons-wallet bg-soft-success"></i>
                                                            </div>
                                                            <h2 class="mt-0 font-weight-bold text-dark"> 
                                                                        <?php 
         
                                                                  $Q="SELECT SUM(`donated_amount`) as total_donated_ammount FROM `donations`";
                                                                   if($re=mysqli_query($conn,$Q)){
                                                                       $row=mysqli_fetch_assoc($re);
                                                                       echo '$'.number_format($row['total_donated_ammount']);
                                                                   }

                                             
                                                           
                                                           ?></h2> 
                                                        </div>
                                                    </div><!--end col-->                                                        
                                                </div><!--end row-->                                                    
                                            </div><!--end carousel-item-->
                                        </div><!--end card-body-->
                                                                                                         
                                    </div><!--end card-->
                                </div><!--end col-->
                            <?php 
                            
                             if(userHasRole($userId,'User',$conn)){
                              
                             
                             }else{
                                     ?>
                                 <div class="col-lg-2">
                                    <div class="card">
                                        <div class="card-body mb-0 p-2">
                                            <div class="">
                                                <div class="row">                                            
                                                    <div class="col-12 align-self-center">
                                                        <div class="text-center">
                                                                        <div class="dropdown">
                                                                            <a style="position:absolute;top:0px;right:0px;padding:0px;line-height:1;" class="nav-link dropdown-toggle waves-effect waves-light nav-user" data-toggle="dropdown" href="#" role="button"
                                                                                aria-haspopup="false" aria-expanded="false">
                                                                              <svg  fill="#000000" height="20px" width="20px" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 32.055 32.055" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path d="M3.968,12.061C1.775,12.061,0,13.835,0,16.027c0,2.192,1.773,3.967,3.968,3.967c2.189,0,3.966-1.772,3.966-3.967 C7.934,13.835,6.157,12.061,3.968,12.061z M16.233,12.061c-2.188,0-3.968,1.773-3.968,3.965c0,2.192,1.778,3.967,3.968,3.967 s3.97-1.772,3.97-3.967C20.201,13.835,18.423,12.061,16.233,12.061z M28.09,12.061c-2.192,0-3.969,1.774-3.969,3.967 c0,2.19,1.774,3.965,3.969,3.965c2.188,0,3.965-1.772,3.965-3.965S30.278,12.061,28.09,12.061z"></path> </g> </g></svg>
                                                                            </a><?php
                                                                                    // Query to get total donated amount grouped by year
                                                                                    $donationQuery = "SELECT YEAR(createDate) as year, SUM(tip) as total 
                                                                                                      FROM donations 
                                                                                                      GROUP BY YEAR(createDate) 
                                                                                                      ORDER BY year DESC";
                                                                                    
                                                                                    $donationResult = mysqli_query($conn, $donationQuery);
                                                                                ?>
                                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                                    <!-- User Count by Year Dropdown -->
                                                                                    <?php while ($donationRow = mysqli_fetch_assoc($donationResult)): ?>
                                                                                        <a class="dropdown-item disabled" href="#">
                                                                                            <?php echo ($donationRow['year'] == $currentYear ? 'Current' : $donationRow['year']); ?> 
                                                                                            ($<?php echo number_format($donationRow['total']); ?>)
                                                                                        </a>
                                                                                    <?php endwhile; ?>
                                                                            </div>
                                                                        </div>
                                                               
                                                            <h4 class="mt-0 header-title text-left">Total Tips</h4>
                                                            <div class="icon-info my-3">
                                                                <i class="fas fa-money-bill bg-soft-info"></i>
                                                            </div>
                                                            <h2 class="mt-0 font-weight-bold text-dark"> 
                                                                <?php
                                                           
                                                                                  $SQL="SELECT SUM(`tip`) as total FROM `donations`";
                                                             
                                                                   
                                                         
                                                                    $re=mysqli_query($conn,$SQL);
                                                                    $rss=mysqli_fetch_assoc($re);
                                                                          echo '$'.number_format($rss['total']);
                                                                
                                                                ?></h2> 
                                                        </div>
                                                    </div><!--end col-->                                                        
                                                </div><!--end row-->                                                    
                                            </div><!--end carousel-item-->
                                        </div><!--end card-body-->
                                                                                                         
                                    </div><!--end card-->
                                </div><!--end col-->
                                 <?php
                             }
                            
                            ?>
                             
                             <div class="col-lg-2">
                                <div class="card">
                                    <div class="card-body mb-0 p-2">
                                          <div>
                                            <div class="row">                                            
                                                <div class="col-12 align-self-center">
                                                    <div class="text-center">
                                                                          <div class="dropdown">
                                                                            <a style="position:absolute;top:0px;right:0px;padding:0px;line-height:1;" class="nav-link dropdown-toggle waves-effect waves-light nav-user" data-toggle="dropdown" href="#" role="button"
                                                                                aria-haspopup="false" aria-expanded="false">
                                                                              <svg  fill="#000000" height="20px" width="20px" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 32.055 32.055" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path d="M3.968,12.061C1.775,12.061,0,13.835,0,16.027c0,2.192,1.773,3.967,3.968,3.967c2.189,0,3.966-1.772,3.966-3.967 C7.934,13.835,6.157,12.061,3.968,12.061z M16.233,12.061c-2.188,0-3.968,1.773-3.968,3.965c0,2.192,1.778,3.967,3.968,3.967 s3.97-1.772,3.97-3.967C20.201,13.835,18.423,12.061,16.233,12.061z M28.09,12.061c-2.192,0-3.969,1.774-3.969,3.967 c0,2.19,1.774,3.965,3.969,3.965c2.188,0,3.965-1.772,3.965-3.965S30.278,12.061,28.09,12.061z"></path> </g> </g></svg>
                                                                            </a><?php
                                                                                    // Query to get total donated amount grouped by year
                                                                                    $donationQuery = "SELECT YEAR(createDate) as year, count(*) as total 
                                                                                                      FROM fund_raise_applications 
                                                                                                        WHERE `status` != '0' and status != '4' 
                                                                          AND `reason` NOT LIKE '%Rejected:%'
                                                                                                      GROUP BY YEAR(createDate) 
                                                                                                      ORDER BY year DESC";
                                                                                    
                                                                                    $donationResult = mysqli_query($conn, $donationQuery);
                                                                                ?>
                                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                                    <!-- User Count by Year Dropdown -->
                                                                                    <?php while ($donationRow = mysqli_fetch_assoc($donationResult)): ?>
                                                                                        <a class="dropdown-item disabled" href="#">
                                                                                            <?php echo ($donationRow['year'] == $currentYear ? 'Current' : $donationRow['year']); ?> 
                                                                                            (<?php echo number_format($donationRow['total']); ?>)
                                                                                        </a>
                                                                                    <?php endwhile; ?>
                                                                            </div>
                                                                        </div>
                                                        <h4 class="mt-0 header-title text-left">
                                                                 Total Fundraisers
                                                            </h4>
                                                        <div class="icon-info my-3">
                                                           <i class="mdi mdi-cash-usd bg-soft-pink"></i>
                                                        </div>
                                                        <h2 class="mt-0 font-weight-bold text-dark">
                                                            <?php
                                                             $SQL = "SELECT COUNT(*) AS total 
                                                                        FROM `fund_raise_applications` 
                                                                        WHERE `status` != '0'  and status != '4' 
                                                                          AND `reason` NOT LIKE '%Rejected:%'";

                                                            ?>
                                                            <?php
                                                                $re=mysqli_query($conn,$SQL);
                                                                $rss=mysqli_fetch_assoc($re);
                                                                echo $rss['total'];
                                                            
                                                            ?>
                                                        </h2> 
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
                                        <div class=" ">
                                            <div class="row">                                            
                                                <div class="col-12 align-self-center">
                                                    <div class="text-center">
                                                                        <div class="dropdown">
                                                                            <a style="position:absolute;top:0px;right:0px;padding:0px;line-height:1;" class="nav-link dropdown-toggle waves-effect waves-light nav-user" data-toggle="dropdown" href="#" role="button"
                                                                                aria-haspopup="false" aria-expanded="false">
                                                                              <svg  fill="#000000" height="20px" width="20px" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 32.055 32.055" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path d="M3.968,12.061C1.775,12.061,0,13.835,0,16.027c0,2.192,1.773,3.967,3.968,3.967c2.189,0,3.966-1.772,3.966-3.967 C7.934,13.835,6.157,12.061,3.968,12.061z M16.233,12.061c-2.188,0-3.968,1.773-3.968,3.965c0,2.192,1.778,3.967,3.968,3.967 s3.97-1.772,3.97-3.967C20.201,13.835,18.423,12.061,16.233,12.061z M28.09,12.061c-2.192,0-3.969,1.774-3.969,3.967 c0,2.19,1.774,3.965,3.969,3.965c2.188,0,3.965-1.772,3.965-3.965S30.278,12.061,28.09,12.061z"></path> </g> </g></svg>
                                                                            </a><?php
                                                                                    // Query to get total donated amount grouped by year
                                                                                    $donationQuery = "SELECT YEAR(createDate) as year, count(*) as total 
                                                                                                      FROM fund_raise_applications 
                                                                                                      WHERE `status`='2'
                                                                                                      GROUP BY YEAR(createDate) 
                                                                                                      ORDER BY year DESC";
                                                                                    
                                                                                    $donationResult = mysqli_query($conn, $donationQuery);
                                                                                ?>
                                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                                    <!-- User Count by Year Dropdown -->
                                                                                    <?php while ($donationRow = mysqli_fetch_assoc($donationResult)): ?>
                                                                                        <a class="dropdown-item disabled" href="#">
                                                                                            <?php echo ($donationRow['year'] == $currentYear ? 'Current' : $donationRow['year']); ?> 
                                                                                            (<?php echo number_format($donationRow['total']); ?>)
                                                                                        </a>
                                                                                    <?php endwhile; ?>
                                                                            </div>
                                                                        </div>
                                                        <h4 class="mt-0 header-title text-left">Approved Fundraisers</h4>
                                                        <div class="icon-info my-3">
                                                            <i class="dripicons-checkmark bg-soft-primary"></i>
                                                        </div>
                                                        <h2 class="mt-0 font-weight-bold text-dark">                                                                    
                                                            <?php
                                                                 $SQL="SELECT count(*) as total FROM `fund_raise_applications` WHERE `status`='2'";
                                                                $re=mysqli_query($conn,$SQL);
                                                                $rss=mysqli_fetch_assoc($re);
                                                                echo $rss['total'];
                                                            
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
                                                                               <div class="dropdown">
                                                                            <a style="position:absolute;top:0px;right:0px;padding:0px;line-height:1;" class="nav-link dropdown-toggle waves-effect waves-light nav-user" data-toggle="dropdown" href="#" role="button"
                                                                                aria-haspopup="false" aria-expanded="false">
                                                                              <svg  fill="#000000" height="20px" width="20px" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 32.055 32.055" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path d="M3.968,12.061C1.775,12.061,0,13.835,0,16.027c0,2.192,1.773,3.967,3.968,3.967c2.189,0,3.966-1.772,3.966-3.967 C7.934,13.835,6.157,12.061,3.968,12.061z M16.233,12.061c-2.188,0-3.968,1.773-3.968,3.965c0,2.192,1.778,3.967,3.968,3.967 s3.97-1.772,3.97-3.967C20.201,13.835,18.423,12.061,16.233,12.061z M28.09,12.061c-2.192,0-3.969,1.774-3.969,3.967 c0,2.19,1.774,3.965,3.969,3.965c2.188,0,3.965-1.772,3.965-3.965S30.278,12.061,28.09,12.061z"></path> </g> </g></svg>
                                                                            </a><?php
                                                                                    // Query to get total donated amount grouped by year
                                                                                    $donationQuery = "SELECT YEAR(createDate) as year, count(*) as total 
                                                                                                      FROM fund_raise_applications 
                                                                                                      WHERE `status`='3' and `reason`  LIKE '%Rejected:%'
                                                                                                      GROUP BY YEAR(createDate) 
                                                                                                      ORDER BY year DESC";
                                                                                    
                                                                                    $donationResult = mysqli_query($conn, $donationQuery);
                                                                                ?>
                                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                                    <!-- User Count by Year Dropdown -->
                                                                                    <?php while ($donationRow = mysqli_fetch_assoc($donationResult)): ?>
                                                                                        <a class="dropdown-item disabled" href="#">
                                                                                            <?php echo ($donationRow['year'] == $currentYear ? 'Current' : $donationRow['year']); ?> 
                                                                                            (<?php echo number_format($donationRow['total']); ?>)
                                                                                        </a>
                                                                                    <?php endwhile; ?>
                                                                            </div>
                                                                        </div>
                                                        <h4 class="mt-0 header-title text-left">Rejected Fundraisers</h4>
                                                        <div class="icon-info my-3">
                                                            <i class="fas fa-ban bg-soft-warning"></i>
                                                        </div>
                                                        <h2 class="mt-0 font-weight-bold text-dark"> 
                                                            <?php
                                                                $SQL="SELECT count(*) as total FROM `fund_raise_applications` WHERE `status`='3' and `reason` LIKE '%Rejected:%'";
                                                                $re=mysqli_query($conn,$SQL);
                                                                $rss=mysqli_fetch_assoc($re);
                                                                echo $rss['total'];
                                                            
                                                            ?></h2> 
                                                    </div>
                                                </div><!--end col-->                                                        
                                            </div><!--end row-->                                                    
                                        </div><!--end carousel-item-->
                                    </div><!--end card-body-->
                                                                                         
                                </div><!--end card-->
                            </div><!--end col-->
                             
                        </div><!--end row-->
                           <?php
                        }
                    
                    ?>
                       
      

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body new-user order-list">
                                        <div class="row">
                                            <div class="col-md-8">
                                                  <h4 class="header-title mt-0 mb-3">Latest Fundraisers</h4>
                                            </div>
                                          
                                            <div class="col-md-4 text-right">
                                               <div class="d-flex" style="gap:10px;    justify-content: flex-end;">
                                                    <label style="display:flex;align-items-center:center;gap:10px;">From: <input type="date" id="minDate" placeholder="mm/dd/yyyy"></label>
                                                    <label style="display:flex;align-items-center:center;gap:10px;">To: <input type="date" id="maxDate" placeholder="mm/dd/yyyy"></label>
                                                </div>
                                            </div>
                                        </div>
                                                                                
                                        <?php
                                        
                                        
                                            $SQLL = "UPDATE fund_raise_applications 
                                                     SET status = '5' 
                                                     WHERE status = '2' 
                                                     AND createDate <= DATE_SUB(NOW(), INTERVAL 91 DAY)";
                                            
                                            if (mysqli_query($conn, $SQLL)) {
                                                // echo "Records updated successfully.";
                                            } else {
                                                // echo "Error updating records: " . mysqli_error($conn);
                                            }
                                        
                                        ?>

                                        <div class="table-responsive">
                                            <table class="table table-hover mb-0" id="datatable-buttons">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th class="border-top-0">Application</th>
                                                        <th class="border-top-0">Fundraising For</th>
                                                        <th class="border-top-0">Target</th>                                    
                                                        <th class="border-top-0">Location</th>
                                                        <th class="border-top-0">Date</th>
                                                        <th class="border-top-0">Submitted By</th>
                                                        <th class="border-top-0">Status</th>
                                                        <th class="border-top-0">Action</th>
                                                    </tr><!--end tr-->
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        if(userHasRole($userId,'User',$conn)){
                                                            $Q="SELECT * FROM `fund_raise_applications` where `user_id`='".$_SESSION['user']['id']."'  and  status != '3' and status != '4' order by `id` desc  "; 
                                                        }else{
                                                            $Q="SELECT * FROM `fund_raise_applications` where status!='0'  and  status != '3' and status != '4' order by `id` desc   "; 
                                                        }
                                       
                                                //   echo $Q;
                                                    $re=mysqli_query($conn,$Q);
                                                    if(mysqli_num_rows($re)>0){
                                                        while($row=mysqli_fetch_assoc($re)){
                                                            ?>
                                                                 <tr>
                                                                    <td>
                                                                               <?php
                                                                                 if(userHasRole($userId,'User',$conn)){
                                                                                   ?>
                                                                                      <a href="view_fund_raiser.php?id=<?php echo $row['id']; ?>">
                                                                                       <?php echo str_pad(((int)$row['id']), 2, '0', STR_PAD_LEFT); ?>

                                                                                        </a>
                                                           
                                                                                   <?php
                                                                                }else{
                                                                                    if (userHasPermission($userId, 'View Fundraiser Details', $conn)){
                                                                                       ?>
                                                                                          <a href="view_fund_raiser.php?id=<?php echo $row['id']; ?>">
                                                                                           <?php echo str_pad(((int)$row['id']), 2, '0', STR_PAD_LEFT); ?>
                                                                                            </a>
                                                               
                                                                                       <?php
                                                                                    }else{
                                                                                          ?>
                                                                                          <a href="#" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop">
                                                                                            <?php echo str_pad(((int)$row['id']), 2, '0', STR_PAD_LEFT); ?>
                                                                                            </a>
                                                               
                                                                                       <?php
                                                                                    }
                                                                                }
                                                                            ?>
                                                                 
                                                              
                                                                    </td>
                                                                    <td>
                                                                       <?php echo $row['fundraising_for']; ?>
                                                                    </td>
                                                                    <td>                                                                
                                                                        <?php echo "$".number_format($row['target_amount']); ?>
                                                                    </td>
                                                                    <td><?php echo $row['state'].' - '.$row['zip']; ?></td>
                                                                    <td><?php
                                                                            $formattedDate = date('m/d/Y', strtotime($row['createDate']));
                                                                            echo $formattedDate;
                                                                        ?>
                                                                    </td>  
                                                                    <td><?php
                                                                            $QQ="SELECT * FROM Users where id='".$row['user_id']."'";
                                                                            $reQ=mysqli_query($conn,$QQ);
                                                                            $rowsQ=mysqli_fetch_assoc($reQ);
                                                                            echo $rowsQ['fname']." ".$rowsQ['lname'];
                                                                         ?>
                                                                    </td>
                                                                      <td><?php
                                      
                                                                        if($row['status']=='0'){
                                                                            ?>
                                                                             <span class="badge badge-boxed  badge-soft-warning">Incomplete</span>
                                                                             <?php
                                                                        }
                                                                          if($row['status']=='1'){
                                                                            ?>
                                                                             <span class="badge badge-boxed  badge-soft-primary">Under Review</span>
                                                                             <?php
                                                                        }
                                                                            if($row['status']=='2'){
                                                                            ?>
                                                                             <span class="badge badge-boxed  badge-soft-success">Accepted</span>
                                                                             <?php
                                                                        }
                                                                                     if ($row['status'] == '3') {
                                                                            if (strpos($row['reason'], 'Rejected:') !== false) {
                                                                                // Rejected with reason
                                                                                ?>
                                                                                <span class="badge badge-boxed badge-soft-danger">Rejected</span>
                                                                                <?php
                                                                            } else {
                                                                                // Just a request for more info
                                                                                ?>
                                                                                <span class="badge badge-boxed badge-soft-warning">Requested Info</span>
                                                                                <?php
                                                                            }
                                                                        }
                                                                            if($row['status']=='4'){
                                                                            ?>
                                                                             <span class="badge badge-boxed  badge-soft-info">Canceled</span>
                                                                             <?php
                                                                        }
                                                                            if($row['status']=='5'){
                                                                            ?>
                                                                             <span class="badge badge-boxed  badge-soft-dark">Expired</span>
                                                                             <?php
                                                                        }
                                                                                     if($row['status']=='6'){
                                                                            ?>
                                                                             <span class="badge badge-boxed  badge-soft-dark" style="    background-color: aliceblue !important;color: thead-light !important;">Completed</span>
                                                                             <?php
                                                                        }
                                                                    ?></td>
                                                                    <td>
                                                                        <div style="display: flex;align-items: center;justify-content: space-evenly;">
                                                                             <?php
                                                                                if(userHasRole($userId,'User',$conn)){
                                                                                    ?>
                                                                                      <a href="view_fund_raiser.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="View Fundraiser Details">
                                                                                           <i class="fa fa-eye text-white"></i>
                                                                                        </a>
                                                                                         <a href="update_status.php?id=<?php echo $row['id']; ?>&table=fund_raise_applications&column=status&status=4&page=index" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Cancel">
                                                                                           <i class="fa fa-ban text-white"></i>
                                                                                        </a>
                                                                                       <a href="view_fund_raiser.php?id=<?php echo $row['id']; ?>&print=true" class="btn btn-warning" data-toggle="tooltip" data-placement="top" title="Download">
                                                                                               <i class="fa fa-download text-white"></i>
                                                                                        </a> 
                                                                                     <?php
                                                                                }else{
                                                                                    
                                                                                }
                                                                                /*  href="update_status.php?id=<?php echo $row['id']; ?>&table=fund_raise_applications&column=status&status=3"*/
                                                                                if($_SESSION['user']['role']=='admin'){
                                                                                    if (userHasPermission($userId, 'View Fundraiser Details', $conn)){
                                                                                       ?>
                                                                                           <a href="view_fund_raiser.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="View Fundraiser Details">
                                                                                           <i class="fa fa-eye text-white"></i>
                                                                                        </a>
                                                               
                                                                                       <?php
                                                                                    }else{
                                                                                        ?>
                                                                                            <a class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop;">
                                                                                               <i class="fa fa-eye text-white"></i>
                                                                                            </a>
                                                                                       <?php
                                                                                    }
                                                                                    
                                                                                    
                                                                                    if (userHasPermission($userId, 'Accept/Reject Fundraisers', $conn)){
                                                                                       ?>
                                                                                            <a href="update_status.php?id=<?php echo $row['id']; ?>&table=fund_raise_applications&column=status&status=2&page=index" class="btn btn-success"  data-toggle="tooltip" data-placement="top" title="Mark as Approved">
                                                                                               <i class="fa fa-check text-white"></i>
                                                                                            </a>
                                                                                            <a href="#" data-toggle="modal" data-animation="bounce" data-target=".bs-example-modal-center<?php echo $row['id']; ?>"  class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Mark as Rejected">
                                                                                               <i class="fa fa-ban text-white"></i>
                                                                                            </a>
                                                                                       <?php
                                                                                    }else{
                                                                                        ?>
                                                                                            <a class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop;">
                                                                                               <i class="fa fa-check text-white"></i>
                                                                                            </a>
                                                                                            <a class="btn btn-danger"  data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop;">
                                                                                               <i class="fa fa-ban text-white"></i>
                                                                                            </a>
                                                                                       <?php
                                                                                    }
                                                                                  
                                                                                    ?>
                                                                                    
                                                                                     
                                                                                      
                                                                                        <div class="modal fade bs-example-modal-center<?php echo $row['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                                                                                            <div class="modal-dialog modal-dialog-centered">
                                                                                                <div class="modal-content">
                                                                                                       <div class="update_reject_loader">
                                                                                                             <div class="loader123"></div> 
                                                                                                       
                                                                                                        </div>
                                                                                                    <div class="modal-header">
                                                                                                        <h5 class="modal-title mt-0" id="exampleModalLabel">Are You Sure?</h5>
                                                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                            <span aria-hidden="true">&times;</span>
                                                                                                        </button>
                                                                                                    </div>
                                                                                                    <div class="modal-body">
                                                                                                     
                                                                                                        <div class="row">
                                                                                                            <div class="col-md-12">
                                                                                                                 <h4>Rejected</h4>
                                                                                                                <select class="form-control w-100" id="reason_selection_<?php echo $row['id']; ?>">
                                                                                                                    <option value='0'>--- SELECT ---</option>
                                                                                                                    <option value="Bill Rejected" <?php if($row['Rejected']=='Bill Rejected'){ echo 'selected'; } ?>>Bill Rejected</option>
                                                                                                                    <option value="Lender Rejected" <?php if($row['Rejected']=='Lender Rejected'){ echo 'selected'; } ?>>Lender Rejected</option>
                                                                                                                    <option value="Time Rejected"  <?php if($row['Rejected']=='Time Rejected'){ echo 'selected'; } ?>>Time Rejected</option>
                                                                                                                </select>
                                                                                                            </div>
                                                                                                               <div class="col-md-12">
                                                                                                                   <h4>Requested Info</h4>
                                                                                                                <select class="form-control w-100" id="reason_selection_requested_info_<?php echo $row['id']; ?>">
                                                                                                                    <option value='0'>--- SELECT ---</option>
                                                                                                                    <option value="Unclear Bill Details"  <?php if($row['requested_info']=='Unclear Bill Details'){ echo 'selected'; } ?>>Unclear Bill Details</option>
                                                                                                                    <option value="Unclear Lender Details" <?php if($row['requested_info']=='Unclear Lender Details'){ echo 'selected'; } ?>>Unclear Lender Details</option>
                                                                                                                    <option value="Unclear Fundraiser" <?php if($row['requested_info']=='Unclear Fundraiser'){ echo 'selected'; } ?>>Unclear Fundraiser</option>
                                                                                                                </select>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <h4>Please Specify Reason:</h4>
                                                                                                        <textarea placeholder="write details here...." class="form-control w-100" row="3" id="Reason_<?php echo $row['id']; ?>"><?php echo $row['reason'] ?></textarea>
                                                                                                    </div>
                                                                                                    <div class="modal-footer">
                                                                                                        <button type="button" class="btn btn-danger waves-effect waves-light reject_btn"  data-fundrais_id="<?php echo $row['id']; ?>">Reject</button>
                                                                                                    </div>
                                                                                                </div><!-- /.modal-content -->
                                                                                            </div><!-- /.modal-dialog -->
                                                                                        </div><!-- /.modal -->
                                                                                    <?php 
                                                                                }
                                                                               if (userHasPermission($userId, 'Download Fundraise Applications PDF', $conn)){
                                                                                       ?>
                                                                                        <a href="view_fund_raiser.php?id=<?php echo $row['id']; ?>&print=true" class="btn btn-warning" data-toggle="tooltip" data-placement="top" title="Download">
                                                                                            <i class="fa fa-download text-white"></i>
                                                                                        </a> 
                                                                                       <?php
                                                                                    }else{
                                                                                        ?>
                                                                                        <a class="btn btn-warning" data-toggle="tooltip" data-placement="top" title="you don't have enoght permisssions!" style="opacity:0.6;cursor:no-drop;">
                                                                                            <i class="fa fa-download text-white"></i>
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
                                                            <!--<tr>-->
                                                            <!--    <td colspan="7" style="text-align:center;">No Record Available</td>-->
                                                            <!--</tr>-->
                                                        <?php
                                                    }
                                            
                                                    ?>
                                               
                                                 
                                                                                          
                                                </tbody>
                                            </table> <!--end table-->                                               
                                        </div><!--end /div-->
                                    </div><!--end card-body-->
                                </div><!--end card-->
                            </div><!--end col-->
                        </div><!--end row-->

           
                    </div><!-- container -->

                    <?php include('inc/footer.php') ?>
                </div>
                <!-- end page content -->
            </div>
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
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.1/jquery-ui.min.js" integrity="sha512-MSOo1aY+3pXCOCdGAYoBZ6YGI0aragoQsg1mKKBHXCYPIWxamwOE7Drh+N5CPgGI5SA9IEKJiPjdfqWFWmZtRA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
          <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.colVis.min.js"></script>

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
               <?php 
                             if($_SESSION['user']['role']=='admin'){
                            ?>
                                    name: 'Users',  // Setting the name for the series
                            <?php 
                             }else{
                                    ?>
                                        name: 'Fundraiser Application',  // Setting the name for the series
                                    <?php  
                             }
                    
                    ?>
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
             
                $sql = "SELECT DATE(createDate) AS date, SUM(donated_amount) AS user_count 
                        FROM donations 
                        WHERE createDate >= CURDATE() - INTERVAL 7 DAY
                        GROUP BY DATE(createDate)
                        ORDER BY DATE(createDate) ASC";
           }
            if($_SESSION['user']['role']=='user'){

                 $sql = "SELECT DATE(createDate) AS date, COUNT(*) AS user_count 
                        FROM fund_raise_applications 
                        WHERE createDate >= CURDATE() - INTERVAL 7 DAY
                         AND user_id = '".$_SESSION['user']['id']."'
                          AND status='0'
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
var count_users1 = {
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
        <?php 
                 if($_SESSION['user']['role']=='admin'){
                ?>
                        name: 'Donation',  // Setting the name for the series
                <?php 
                 }else{
                        ?>
                            name: 'Incomplete Fundraiser',  // Setting the name for the series
                        <?php  
                 }
        
        ?>

        data: <?php echo json_encode($final_data); ?>  // PHP-generated JSON data
    }],
    yaxis: {
        min: 0
    },
    colors: ['#fbb624'],
}

new ApexCharts(document.querySelector("#apex_column123"), count_users1).render();
</script>
<script>
    $(document).ready(function(){
      $('.update_reject_loader').hide();
        $('.reject_btn').on('click',function(e){
            e.preventDefault();
            var fundrais_id = $(this).data('fundrais_id');
            var resion =$('#Reason_'+fundrais_id).val();
            var reason_selection= $('#reason_selection_'+fundrais_id).val();
                   var reason_selection_requested_info= $('#reason_selection_requested_info_'+fundrais_id).val();
            var type="reject_the_application";
            if(reason_selection!='0'){
                   if(reason_selection_requested_info!='0'){
                        if(resion){
                             $('.update_reject_loader').show();
                             $.ajax({
                                url:"../inc/functions.php",
                                method:"post",
                                data:{
                                    fundrais_id:fundrais_id,
                                    resion:resion,
                                    type:type,
                                    reason_selection:reason_selection,
                                    reason_selection_requested_info:reason_selection_requested_info
                                    
                                },
                                success:function(data){
                                   if(data==1){
                                       window.location='?status=true';
                                   }else{
                                       alert('Something went wrong!');
                                         window.location='?status=false';
                                   }
                                }
                            })
                        }else{
                            $('#Reason_'+fundrais_id).css('border',"1px solid red");
                        }
                    }else{
                         $('#reason_selection_requested_info_'+fundrais_id).css('border',"1px solid red");
                    }
              
               
            }else{
                 $('#reason_selection_'+fundrais_id).css('border',"1px solid red");
               
            }
        })
    })
</script>
<script>
$(document).ready(function() {
//     $( "#minDate" ).datepicker();
// $( "#maxDate" ).datepicker();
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
    responsive: false,
    pageLength: 10,
    lengthChange: true, // Show the "entries per page" dropdown
    ordering: true,
    language: {
        search: "Search fundraisers:"
    },
    dom: 'Blfrtip', // Make sure 'l' (length menu) is included in the dom string
    buttons: [
        'copy', 'excel', 'pdf', 'print'
        
    ]
});


    // Re-draw table on date input change
    $('#minDate, #maxDate').on('change', function () {
        table.draw();
    });
});




</script>


    </body>
</html>