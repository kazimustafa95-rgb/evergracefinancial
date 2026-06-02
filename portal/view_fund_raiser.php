<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Dashboard | Evergrace</title>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
        <?php include('inc/links.php'); ?>
            <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
                     <?php
             if(userHasRole($userId,'User',$conn)){
               
            }else{
                if (userHasPermission($userId, 'View Fundraiser Details', $conn)){
                }else{
                    echo "<script> window.location='index.php'; </script>";
                }
            }
        ?>
        <style>
            
            .message {
                font-size: 14px;
                color: #222;
            }status_save_changes_btn
        
            .step.active .icon::before {
                content: '✔';
                color: green;
            }
            .step label:after{
                content:"";
                height: 1px ;
                width: 100px;
                background:#000;
            }
            .message-center {
                max-width: 100%;
                min-width: 0%;
                width: 90%;
                margin: auto;
                border-top: 1px solid #eee;
            }
        
            .message-center h2 {
                text-align: center;
                position: relative;
                font-size: 22px;
                font-weight: bold;
                margin: 30px 0 15px;
            }
        
            .message-center h2::before {
              content: '✉️';
              position: absolute;
              left: 50%;
              top: -20px;
              transform: translateX(-50%);
              font-size: 20px;
            }
        
            .intro {
              text-align: center;
              font-size: 14px;
              max-width: 600px;
              margin: 0 auto 20px;
              font-weight: bold;
            }
        
            .chat-area {
              border-radius: 6px;
              border: 1px solid #ccc;
              padding: 15px;
              max-height: 250px;
              overflow-y: auto;
              margin-bottom: 20px;
              min-height: 300px;
              max-height: 300px;
            }
        
            .msg {
              margin-bottom: 15px;
              font-size: 14px;
            }
        
            .msg.admin {
              text-align: left;
            }
        
            .msg.user {
              text-align: right;
            }
        
            .input-area {
              display: flex;
              flex-direction: column;
              gap: 10px;
            }
        
            textarea {
              width: 100%;
              height: 80px;
              padding: 10px;
              font-size: 14px;
              border-radius: 8px;
              border: 1px solid #ccc;
              resize: none;
            }
        
            .attach {
              text-align: right;
              font-size: 13px;
              color: #222;
              cursor: pointer;
            }
        
            .attach:hover {
              text-decoration: underline;
            }
        
            .send-btn {
              align-self: flex-end;
              padding: 8px 20px;
              background-color: #007bff;
              color: white;
              border: none;
              border-radius: 6px;
              font-size: 14px;
              cursor: pointer;
              transition: background-color 0.2s ease;
            }
        
            .send-btn:hover {
              background-color: #0056b3;
            }
           
        </style>
    </head>

    <body>
        <?php if(isset($_GET['print']) && $_GET['print']==true){ 
            ?>
             
            <div style="position:fixed;top:0px;left:0px;width:100%;height:100%;z-index:1111111111;background:#fff;"></div>
            
            <?php
        } ?>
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
        
        <div class="page-wrapper">
            <?php
                $Q="SELECT * FROM fund_raise_applications where id='".$_GET['id']."'";
                $re=mysqli_query($conn,$Q);
                $application=mysqli_fetch_assoc($re);
      
                
                $SQL="SELECT * FROM confirm_bill_data where application_id='".$_GET['id']."'";
                $rs=mysqli_query($conn,$SQL);
                $confirm_bill_data=mysqli_fetch_assoc($rs);
    
                
                $SQ="SELECT * FROM donee_information where application_id='".$_GET['id']."'";
                $rsq=mysqli_query($conn,$SQ);
                // $donee_information=mysqli_fetch_assoc($rsq);
     
                $fundraiserQuery = "SELECT * FROM Users WHERE id = '" . $application['user_id'] . "'";
                $fundraiserResult = mysqli_query($conn, $fundraiserQuery);
                $fundraiserUser = mysqli_fetch_assoc($fundraiserResult);

                $SQQ="SELECT * FROM Supporting_Documentation where application_id='".$_GET['id']."'";
                $rsqQ=mysqli_query($conn,$SQQ);
                $Supporting_Documentation=mysqli_fetch_assoc($rsqQ);
       
            ?>
            <div class="page-wrapper-inner">

                <!-- Left Sidenav -->
                <?php include('inc/left_sidebar.php'); ?>
                <!-- end left-sidenav-->
                <style>
                    .edit_and_icon_wrapper{
                        display: flex;
                        flex-wrap: nowrap;
                        align-content: center;
                        justify-content: flex-end;
                        align-items: center;
                        gap:20px;
                    }
                     .edit_and_icon_wrapper a{
                         color:red;
                         text-transform: capitalize;
                     }
                </style>
                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body border-bottom">
                                        <div class="fro_profile">
                                            <div class="row">
                                                <div class="col-lg-3 mb-3 mb-lg-0">
                                                     <div class="card">
                                                        <div class="card-body mb-0">
                                                            <div class="row">                                            
                                                                <div class="col-8 align-self-center">
                                                                    <div class="">
                                                                        <h4 class="mt-0 header-title"> Target Amount </h4>
                                                                            <h2 class="mt-0 font-weight-bold text-dark">
                                                                               <?php 
                                                                                    echo '$'.number_format($application['target_amount']);
                                                                               ?>
                                                                            </h2> 
                                                                    </div>
                                                                </div><!--end col-->
                                                                <div class="col-4 align-self-center edit_and_icon_wrapper">
                                                                    <a href="#" class="edit_ammount_button" data-fundraiser_id="<?php echo $_GET['id']; ?>" data-amount="<?php echo $application['target_amount']; ?>">edit</a>
                                                                    <div class="icon-info text-right">
                                                                        <i class="fas fa-money-bill bg-soft-warning"></i>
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
                                                <div class="col-lg-3 mb-2 mb-lg-0">
                                                  <div class="card">
                                                    <div class="card-body mb-0">
                                                        <div class="row">                                            
                                                            <div class="col-8 align-self-center">
                                                                <div class="">
                                                                    <h4 class="mt-0 header-title">
                                                                           Donated Amount
                                                                        </h4>
                                                                    <h2 class="mt-0 font-weight-bold text-dark">
                                                                            <?php 
                                                                         
                                                                                 $Q="SELECT  SUM(`donated_amount`) as total_donated_ammount  FROM `donations` WHERE `fundraiser_id`='".$_GET['id']."'";
                                                                      
                                                                           
                                                                                $re=mysqli_query($conn,$Q);
                                                                                $row=mysqli_fetch_assoc($re);
                                                                                if($row['total_donated_ammount']){
                                                                                    echo '$'.number_format($row['total_donated_ammount']);
                                                                               }else{
                                                                                   echo '$0';
                                                                               }
                                                                           ?>
                                                                    </h2> 
                                                                </div>
                                                            </div><!--end col-->
                                                            <div class="col-4 align-self-center edit_and_icon_wrapper">
                                                                <a href="#"  class="edit_ammount_button_get_donations" data-fundraiser_id="<?php echo $_GET['id']; ?>" >edit</a>
                                                                <div class="icon-info text-right">
                                                                    <i class="fas fa-money-bill bg-soft-success"></i>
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
                                                <div class="col-lg-3 mb-2 mb-lg-0">
                                                  <div class="card">
                                                    <div class="card-body mb-0">
                                                        <div class="row">                                            
                                                            <div class="col-8 align-self-center">
                                                                <div class="">
                                                                    <h4 class="mt-0 header-title">
                                                                           Remaining Amount
                                                                       
                                                                        </h4>
                                                                    <h2 class="mt-0 font-weight-bold text-dark">
                                                                        <?php
                                                                        
                                                                        echo '$'.number_format(($application['target_amount']-$row['total_donated_ammount']));
                                                                        ?>
                                                                    </h2> 
                                                                </div>
                                                            </div><!--end col-->
                                                            <div class="col-4 align-self-center edit_and_icon_wrapper">
                                                                <div class="icon-info text-right">
                                                                    <i class="fas fa-money-bill bg-soft-danger"></i>
                                                                </div>
                                                            </div><!--end col-->
                                                        </div><!--end row-->
                                                    </div><!--end card-body-->
                                                    <div class="card-body overflow-hidden p-0">
                                                        <div class="d-flex mb-0 h-100 dash-danger-box">
                                                            <div class="w-100">                                                
                                                                <div class="apexchart-wrapper">
                                                                    <div id="apex_column123" class="chart-gutters"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div><!--end card-body-->                                                                    
                                                </div><!--end card-->
                                                </div><!--end col-->
                                                  <div class="col-lg-3 mb-2 mb-lg-0">
                                                  <div class="card">
                                                    <div class="card-body mb-0">
                                                        <div class="row">                                            
                                                            <div class="col-8 align-self-center">
                                                                <div class="">
                                                                    <h4 class="mt-0 header-title">
                                                                          Total Tip
                                                                       
                                                                        </h4>
                                                                    <h2 class="mt-0 font-weight-bold text-dark">
                                                                        <?php
                                                                        $SQL="SELECT SUM(`tip`) as total_tip FROM `donations` WHERE `fundraiser_id`='".$_GET['id']."'";
                                                                        $RSQL=mysqli_query($conn,$SQL);
                                                                        $row_SQL=mysqli_fetch_assoc($RSQL);
                                                                        echo '$'.number_format($row_SQL['total_tip']);
                                                                        ?>
                                                                    </h2> 
                                                                </div>
                                                            </div><!--end col-->
                                                            <div class="col-4 align-self-center edit_and_icon_wrapper">
                                                                <div class="icon-info text-right">
                                                                    <i class="fas fa-money-bill bg-soft-danger"></i>
                                                                </div>
                                                            </div><!--end col-->
                                                        </div><!--end row-->
                                                    </div><!--end card-body-->
                                                    <div class="card-body overflow-hidden p-0">
                                                        <div class="d-flex mb-0 h-100 dash-danger-box">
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
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body new-user order-list">
                                        
                                        <h4 class="header-title mt-0 mb-3">Fundraiser Application #<?php echo $_GET['id']; ?> -
                                        <?php 
                                        if($application['docsign']){
                                            ?>
                                                 <a href="../<?php echo $application['docsign']; ?>" >Download</a></h4>
                                            
                                            <?php
                                        }else{
                                            ?>
                                            
                                                 <a href="#" id="review_application_btn">Download</a></h4>
                                            <?php
                                        }
                                        ?>
                                        <?php
                                            $user_id=$_SESSION['user']['id'];
                                            if(isset($_POST["statusUpdate"]) && isset($_POST["fundraiser_id"])){
                                                $application_id = $_POST["fundraiser_id"];
                                                $status = $_POST["statusUpdate"];
                                                $insertQuery = "INSERT INTO `fund_raise_application_updates`
                                                    (`user_id`, `application_id`, `status`)
                                                    VALUES ('$user_id', '$application_id', '$status')";
                                                
                                                if (mysqli_query($conn, $insertQuery)) {
                                                    echo '<div class="alert alert-success">Status update added!</div>';
                                                } else {
                                                    echo '<div class="alert alert-danger">Error occured, please try again after few seconds!</div>';
                                                }
                                            }
                                        ?>
                                        <?php
                                            
                                            if (isset($_POST['update_expiry_btn'])) {
                                                $id = intval($_POST['id']);
                                                $new_expiry = $_POST['new_expiry'];
                                            
                                                if ($id > 0 && preg_match('/^\d{4}-\d{2}-\d{2}$/', $new_expiry)) {
                                                    $new_exp_date = new DateTime($new_expiry);
                                                    $new_create_date = $new_exp_date->modify('-90 days')->format('Y-m-d');
                                            
                                                    $sql = "UPDATE fund_raise_applications 
                                                            SET status = '2', createDate = '$new_create_date' 
                                                            WHERE id = $id";
                                            
                                                    if (mysqli_query($conn, $sql)) {
                                                        echo "<script> window.location=''; </script>";
                                                    } else {
                                                        echo "Database error: " . mysqli_error($conn);
                                                    }
                                                } else {
                                                    echo "Invalid data.";
                                                }
                                            } 
                                        ?>

                                        <?php
                                        
                                        if(isset($application['status']) && $application['status']=='3'){
                                            ?>
                                            <p class="alert alert-danger">Status : Rejected!</p>
                                            <?php
                                        }
                                         if(isset($application['status']) && $application['status']=='0'){
                                            ?>
                                            <p class="alert alert-warning">Status : Incomplete!</p>
                                            <?php
                                        }
                                         if(isset($application['status']) && $application['status']=='2'){
                                                   $QWERTY = $conn->prepare(
                                                       
                                                            'SELECT SUM(donated_amount) AS total_fundraiser_donated_amount FROM donations WHERE fundraiser_id = ?'
                                                        );
                                                        $QWERTY->bind_param('i', $_GET['id']);
                                                        $QWERTY->execute();
                                                        $result = $QWERTY->get_result();
                                                        $donationData = $result->fetch_assoc();
                                                        $nd= $donationData['total_fundraiser_donated_amount'];
                                                            if($nd>=$application['target_amount']){
                                                                ?>
                                                                <p class="alert alert-success">Status : Completed!</p>
                                                                <?php
                                                            }else{
                                                                ?>
                                                                <p class="alert alert-success">Status : Accepted!</p>
                                                                <?php
                                                            }
                                            
                                        }
                                     
                                        ?>
                                        <?php 
                                            if (isset($application['status']) && ($application['status'] == '2' || $application['status'] == '5')) {
                                            
                                                if($application['status'] == '2'  || $application['status'] == '5'){
                                                      $QWERTY = $conn->prepare(
                                                            'SELECT SUM(donated_amount) AS total_fundraiser_donated_amount FROM donations WHERE fundraiser_id = ?'
                                                        );
                                                        $QWERTY->bind_param('i',$_GET['id']);
                                                        $QWERTY->execute();
                                                        $result = $QWERTY->get_result();
                                                        $donationData = $result->fetch_assoc();
                                                         $nd= $donationData['total_fundraiser_donated_amount'] ?? 0;
                                                        $application['target_amount'];
                                                            if($nd>=$application['target_amount']){
                                                      
                                                            if(isset($application['status']) && $application['status']=='5'){
                                                                ?>
                                                                <p class="alert alert-success">Status : Completed!</p>
                                                                <?php
                                                            }
                                                                ?>
                                                                
                                                                    <div class="form-group">
                                                                        <label class="font-weight-bold d-block mb-2">Fundraiser Paid?</label>
                                                                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                                                            <label class="btn btn-outline-success mr-2 custom-radio <?php if($application['IsPaid']=='1'){ echo "active"; } ?>">
                                                                                <input type="radio" name="fundraiser_paid" id="paid_yes" <?php if($application['IsPaid']=='1'){ echo "checked"; } ?> value="1" autocomplete="off"> Yes
                                                                            </label>
                                                                            <label class="btn btn-outline-danger custom-radio <?php if($application['IsPaid']=='0'){ echo "active"; } ?>">
                                                                                <input type="radio" name="fundraiser_paid" id="paid_no" <?php if($application['IsPaid']=='0'){ echo "checked"; } ?> value="0" autocomplete="off"> No
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <style>
                                                                    /* Add spacing and active color override */
                                                                    .custom-radio {
                                                                        min-width: 80px;
                                                                        text-align: center;
                                                                        font-weight: 500;
                                                                        border-width: 2px;
                                                                
                                                                    }
                                                                    
                                                                    /* Show active color when selected */
                                                                    .custom-radio input[type="radio"] {
                                                                        display: none;
                                                                    }
                                                                    
                                                                    .custom-radio.active.btn-outline-success {
                                                                        background-color: #28a745;
                                                                        color: #fff;
                                                                        border-width: 2px;
                                                                        border-color: #28a745;
                                                                    }
                                                                    
                                                                    .custom-radio.active.btn-outline-danger {
                                                                        background-color: #dc3545;
                                                                        color: #fff;
                                                                        border-width: 2px;
                                                                        border-color: #dc3545;
                                                                    }
                                                                    .btn-outline-success:hover{
                                                                             border: 2px solid #1bb4a4;
                                                                    }
                                                                     .btn-outline-danger:hover{
                                                                             border: 2px solid #f82269;
                                                                      
                                                                    }
                                                                    </style>


                                                                <?php
                                                                
                                                            }else{
                                                            
                                                             
                                                                if(isset($application['status']) && $application['status']=='5'){
                                                                    ?>
                                                                         <p class="alert alert-dark">Status : Expired!</p>
                                                                    <?php
                                                                }
                                                                    $create_date_str = trim($application['createDate']);
                                                                    $create_date = new DateTime($create_date_str);
                                                                    $expiry_date = $create_date->modify('+90 days')->format('Y-m-d');
                                                                    $id = $application['id'];
                                                                    ?>
                                                                        <form method="post" action="">
                                                                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                                                                        <div class="row align-items-end mb-3">
                                                                            <div  class="col-md-10">
                                                                                <label>Expiry Date:</label>
                                                                                <?php
                                                                                     $today = date('Y-m-d');
                                                                                ?>
                                                                                <input type="date" name="new_expiry" class="form-control" value="<?php echo $expiry_date; ?>" <?php         if (userHasPermission($userId, 'update expiry date', $conn)){ }else{ echo 'disabled'; ?> data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop;" <?php  } ?> min="<?php echo $today; ?>" required>
                    
                                                                            </div>
                                                                            <div class="col-md-2">
                                                                                <?php if (userHasPermission($userId, 'update expiry date', $conn)){ 
                                                                                    ?>
                                                                                      <button type="submit" name="update_expiry_btn" class="btn btn-dark w-100">Update</button>
                                                                                    <?php
                                                                                }else{ 
                                                                                    
                                                                                    ?>
                                                                                      <a type="submit" name="update_expiry_btn" class="btn btn-dark w-100 text-white" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop;">Update</a>
                                                                                    <?php
                                                                                    
                                                                                } ?>
                                                                                 
                                                                            </div>
                                                                        </div>
                                                                  
                                                                     
                                                                    </form>
                                                                    <?php 
                                                            }
                                                    

                                                    
                                                }else{
                                               
                                                        $create_date_str = trim($application['createDate']);
                                                        $create_date = new DateTime($create_date_str);
                                                        $expiry_date = $create_date->modify('+90 days')->format('Y-m-d');
                                                        $id = $application['id'];
                                                        ?>
                                                    
                                                        <form method="post" action="">
                                                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                                                            <div class="row align-items-end mb-3">
                                                                <div  class="col-md-10">
                                                                    <label>Expiry Date:</label>
                                                                    <?php
                                                                         $today = date('Y-m-d');
                                                                    ?>
                                                                    <input type="date" name="new_expiry" class="form-control" value="<?php echo $expiry_date; ?>" <?php         if (userHasPermission($userId, 'update expiry date', $conn)){ }else{ echo 'disabled'; ?> data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop;" <?php  } ?> min="<?php echo $today; ?>" required>
        
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <?php if (userHasPermission($userId, 'update expiry date', $conn)){ 
                                                                        ?>
                                                                          <button type="submit" name="update_expiry_btn" class="btn btn-dark w-100">Update</button>
                                                                        <?php
                                                                    }else{ 
                                                                        
                                                                        ?>
                                                                          <a type="submit" name="update_expiry_btn" class="btn btn-dark w-100 text-white" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop;">Update</a>
                                                                        <?php
                                                                        
                                                                    } ?>
                                                                     
                                                                </div>
                                                            </div>
                                                      
                                                         
                                                        </form>
                                                    
                                                    <?php  
                                                }
                                         
                                            }else{
                                                if($application['status']=='6'){
                                                      ?>
                                                                 <p class="alert alert-success">Status : Completed!</p>
                                                                   <div class="form-group">
                                                                        <label class="font-weight-bold d-block mb-2">Fundraiser Paid?</label>
                                                                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                                                            <label class="btn btn-outline-success mr-2 custom-radio <?php if($application['IsPaid']=='1'){ echo "active"; } ?>">
                                                                                <input type="radio" name="fundraiser_paid" id="paid_yes" <?php if($application['IsPaid']=='1'){ echo "checked"; } ?> value="1" autocomplete="off"> Yes
                                                                            </label>
                                                                            <label class="btn btn-outline-danger custom-radio <?php if($application['IsPaid']=='0'){ echo "active"; } ?>">
                                                                                <input type="radio" name="fundraiser_paid" id="paid_no" <?php if($application['IsPaid']=='0'){ echo "checked"; } ?> value="0" autocomplete="off"> No
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <style>
                                                                    /* Add spacing and active color override */
                                                                    .custom-radio {
                                                                        min-width: 80px;
                                                                        text-align: center;
                                                                        font-weight: 500;
                                                                        border-width: 2px;
                                                                
                                                                    }
                                                                    
                                                                    /* Show active color when selected */
                                                                    .custom-radio input[type="radio"] {
                                                                        display: none;
                                                                    }
                                                                    
                                                                    .custom-radio.active.btn-outline-success {
                                                                        background-color: #28a745;
                                                                        color: #fff;
                                                                        border-width: 2px;
                                                                        border-color: #28a745;
                                                                    }
                                                                    
                                                                    .custom-radio.active.btn-outline-danger {
                                                                        background-color: #dc3545;
                                                                        color: #fff;
                                                                        border-width: 2px;
                                                                        border-color: #dc3545;
                                                                    }
                                                                    .btn-outline-success:hover{
                                                                             border: 2px solid #1bb4a4;
                                                                    }
                                                                     .btn-outline-danger:hover{
                                                                             border: 2px solid #f82269;
                                                                      
                                                                    }
                                                                    </style>


                                                                <?php
                                                }
                                            }
                                        ?>

                                        <div class="expiry_date_wrapper">
                                            
                                        </div>

                                        <div class="form-group">
                                            <label class="font-weight-bold d-block mb-2">GO Live?</label>
                                            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                                <label class="btn btn-outline-success mr-2 custom-radio <?php if($application['goLive']=='1'){ echo "active"; } ?>">
                                                    <input type="radio" name="fundraiser_goLive" id="goLive_yes" <?php if($application['goLive']=='1'){ echo "checked"; } ?> value="1" autocomplete="off"> Yes
                                                </label>
                                                <label class="btn btn-outline-danger custom-radio <?php if($application['goLive']=='0'){ echo "active"; } ?>">
                                                    <input type="radio" name="fundraiser_goLive" id="goLive_no" <?php if($application['goLive']=='0'){ echo "checked"; } ?> value="0" autocomplete="off"> No
                                                </label>
                                            </div>
                                        </div>
                                                                                                            
                                        <style>
                                            .custom-radio {
                                                min-width: 80px;
                                                text-align: center;
                                                font-weight: 500;
                                                border-width: 2px;

                                            }

                                            .custom-radio input[type="radio"] {
                                                display: none;
                                            }

                                            .custom-radio.active.btn-outline-success {
                                                background-color: #28a745;
                                                color: #fff;
                                                border-width: 2px;
                                                border-color: #28a745;
                                            }

                                            .custom-radio.active.btn-outline-danger {
                                                background-color: #dc3545;
                                                color: #fff;
                                                border-width: 2px;
                                                border-color: #dc3545;
                                            }
                                            .btn-outline-success:hover{
                                                        border: 2px solid #1bb4a4;
                                            }
                                            .btn-outline-danger:hover{
                                                border: 2px solid #f82269;
                                            }
                                        </style>

                                        <div class="table-responsive">
                        <table id="review_application" class="table mb-0" width='100%'>
                            <tr>
                                <th colspan="4" style="border:1px solid #e9e9e9;padding:10px;text-align:center;position:relative;" align='center'>
                                    cover photo 
                                    <!-- <a href="#" id="update_cover_phone">Edit</a>     -->
                                </th>
                            </tr>
                            <tr>
                                
                                <td colspan="4" id="cover_photo_pdf" style="border:1px solid #e9e9e9;padding:10px;text-align:center">
                                    <?php
                                
                                    if($application['cover_photo']){
                                        ?>
                                        <img src="../<?php echo $application['cover_photo']; ?>" style="width:250px;">
                                        <?php
                                    }else{
                                        ?>
                                        <h5 style="text-align:center;">?</h5>
                                        <?php
                                    }
                                ?>
                                    
                                </td>
                            </tr>

                            <tr>
                                <td colspan='4'  style="border:1px solid #e9e9e9;padding:10px;text-align:center;background: #ededed;">
                                    <h5 style="text-align:center;">Account Holder Details    
                                    </h5>
                                </td>
                            </tr>

                            <tr>
                                <th colspan="1" style="border:1px solid #e9e9e9;padding:5px;" style="border:1px solid #e9e9e9;padding:10px;">First Name</th>
                                <th colspan="1" style="border:1px solid #e9e9e9;padding:5px;" style="border:1px solid #e9e9e9;padding:10px;">Last Name</th>
                                <th colspan="1" style="border:1px solid #e9e9e9;padding:5px;" style="border:1px solid #e9e9e9;padding:10px;">Email</th>
                                <th colspan="1" style="border:1px solid #e9e9e9;padding:5px;" style="border:1px solid #e9e9e9;padding:10px;">Phone</th>
                            </tr>

                            <tr>
                                <td colspan="1" id="First_Name_pdf" style="border:1px solid #e9e9e9;padding:10px;">
                                    <?php echo $fundraiserUser['fname']; ?>
                                </td>
                                <td colspan="1" id="Last_Name_pdf" style="border:1px solid #e9e9e9;padding:10px;">
                                    <?php echo $fundraiserUser['lname']; ?>
                                </td>
                                <td colspan="1" id="Email_pdf" style="border:1px solid #e9e9e9;padding:10px;">
                                    <?php echo $fundraiserUser['email']; ?>
                                </td>
                                <td colspan="1" id="Phone_pdf" style="border:1px solid #e9e9e9;padding:10px;">
                                    <?php echo $fundraiserUser['phone']; ?>
                                </td>
                            </tr>

                            <tr>
                                <td colspan='4'  style="border:1px solid #e9e9e9;padding:10px;text-align:center;background: #ededed;">
                                    <h5 style="text-align:center;">Fundraiser Details     
                                        <a href="#" id="Edit_fundraiser_details">Edit</a>   
                                    </h5>
                                </td>
                            </tr>

                            <tr>
                                <th colspan="1" style="border:1px solid #e9e9e9;padding:5px;" style="border:1px solid #e9e9e9;padding:10px;">First Name</th>
                                <th colspan="1" style="border:1px solid #e9e9e9;padding:5px;" style="border:1px solid #e9e9e9;padding:10px;">Last Name</th>
                                <th colspan="1" style="border:1px solid #e9e9e9;padding:5px;" style="border:1px solid #e9e9e9;padding:10px;">Email</th>
                                <th colspan="1" style="border:1px solid #e9e9e9;padding:5px;" style="border:1px solid #e9e9e9;padding:10px;">Phone</th>
                            </tr>

                            <tr>
                                <td colspan="1" id="First_Name_pdf" style="border:1px solid #e9e9e9;padding:10px;">
                                    <?php echo $fundraiserUser['fname']; ?>
                                </td>
                                <td colspan="1" id="Last_Name_pdf" style="border:1px solid #e9e9e9;padding:10px;">
                                    <?php echo $fundraiserUser['lname']; ?>
                                </td>
                                <td colspan="1" id="Email_pdf" style="border:1px solid #e9e9e9;padding:10px;">
                                    <?php echo $fundraiserUser['email']; ?>
                                </td>
                                <td colspan="1" id="Phone_pdf" style="border:1px solid #e9e9e9;padding:10px;">
                                    <?php echo $fundraiserUser['phone']; ?>
                                </td>
                            </tr>

                            <tr>
                                <th colspan="2" style="border:1px solid #e9e9e9;padding:5px;" style="border:1px solid #e9e9e9;padding:10px;">Where will the funds go?</th>
                                <td colspan="2" id="Location_for_funds_pdf" style="border:1px solid #e9e9e9;padding:10px;">
                                    <?php echo $application['state'].' - '.$application['zip']; ?>
                                </td>
                            </tr>
                            <?php
                                // Split "What best describes" into separate boxes so the data is trackable:
                                //   Box 1 = the general category (Medical / Living / Memorial / School), derived from
                                //           what_best_desc_type (lowercased in the DB) and shown capitalized.
                                //   Boxes 2..N = each specific bill type from what_best_desc (comma-separated).
                                $rawType    = trim((string)($application['what_best_desc_type'] ?? ''));
                                $generalCat = $rawType !== '' ? ucwords($rawType) : '—';
                                $rawDesc    = (string)($application['what_best_desc'] ?? '');
                                // Strip JSON brackets/quotes in case the value is stored as ["A","B"]
                                $rawDesc    = trim(str_replace(['[', ']', '"'], '', $rawDesc));
                                $billTypes  = array_filter(array_map('trim', explode(',', $rawDesc)), function($v){ return $v !== ''; });
                            ?>
                            <tr>
                                <th rowspan="2" style="border:1px solid #e9e9e9;padding:10px;">What best describes why you're fundraising?</th>
                                <th style="border:1px solid #e9e9e9;padding:10px;background:#f7f3eb;">Category</th>
                                <th colspan="2" style="border:1px solid #e9e9e9;padding:10px;background:#f7f3eb;">Specific Bill Types</th>
                            </tr>
                            <tr>
                                <td style="border:1px solid #e9e9e9;padding:10px;font-weight:600;" id="What_best_describes_category_pdf"><?= htmlspecialchars($generalCat) ?></td>
                                <td colspan="2" style="border:1px solid #e9e9e9;padding:10px;" id="What_best_describes_bill_types_pdf">
                                    <?php if (empty($billTypes)): ?>
                                        —
                                    <?php else: ?>
                                        <?php foreach ($billTypes as $bt): ?>
                                            <span style="display:inline-block;background:#eef3f0;color:#2f4f4f;padding:3px 10px;border-radius:999px;margin:2px 4px 2px 0;font-size:13px;font-weight:600;"><?= htmlspecialchars($bt) ?></span>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th colspan="2" style="border:1px solid #e9e9e9;padding:10px;">Who are you fundraising for?</th>
                                <td colspan="2" id="Who_are_you_fundraising_for_pdf" style="border:1px solid #e9e9e9;padding:10px;"><?php echo $application['fundraising_for']; ?></td>
                            </tr>
                            <tr>
           
                                   <th style="border:1px solid #e9e9e9;padding:10px;" >Target Amount</th>
                                <td  id="Target_Amount_pdf" style="border:1px solid #e9e9e9;padding:10px;"><?php echo '$'.number_format($application['target_amount']); ?></td>
                                 <th style="border:1px solid #e9e9e9;padding:10px;">Youtube Link</th>
                                <td colspan="2" id="Youtube_Link_pdf" style="border:1px solid #e9e9e9;padding:10px;"><?php echo $application['youtube_vide_link']; ?></td>
                            </tr>
                         
                         
                          
                            <tr>
                                <th  style="border:1px solid #e9e9e9;padding:10px;">Tell your story</th>
                                <td colspan="3" id="Tell_your_story_pdf" style="border:1px solid #e9e9e9;padding:10px;">
                                          <?php
                                
                                    if($application['story']){
                                        ?>
                                        <?php echo $application['story']; ?>
                                        <?php
                                    }else{
                                        ?>
                                        <h5 style="text-align:center;">Step Skipped</h5>
                                        <?php
                                    }
                                ?>
                                    </td>
                            </tr>
                            <tr>
                                <th  style="border:1px solid #e9e9e9;padding:10px;">Give your fundraiser a title</th>
                                <td colspan="3" id="Give_your_fundraiser_a_title_pdf" style="border:1px solid #e9e9e9;padding:10px;"><?php echo $application['fundraiser_title']; ?></td>
                            </tr>
                            <?php
                                /**
                                 * Several fundraiser filter columns (Demographic, Interest, religion, etc.)
                                 * are stored as JSON-array-style strings: ["Single Parent","First Responders"]
                                 * Clean them for display: drop [, ], and ", then trim.
                                 * Returns '—' if value is empty after cleaning.
                                 */
                                function eg_clean_filter_value($raw) {
                                    if ($raw === null || $raw === '') return '—';
                                    // Try JSON first — if it parses to an array, comma-join the values
                                    $decoded = json_decode($raw, true);
                                    if (is_array($decoded)) {
                                        $filtered = array_filter(array_map('trim', $decoded), function($v){ return $v !== ''; });
                                        return $filtered ? implode(', ', $filtered) : '—';
                                    }
                                    // Otherwise strip JSON characters and trim
                                    $clean = trim(str_replace(['[', ']', '"'], '', $raw));
                                    return $clean !== '' ? $clean : '—';
                                }
                            ?>
                            <tr>
                                <th style="border:1px solid #e9e9e9;padding:10px;">Religion</th>
                                <th style="border:1px solid #e9e9e9;padding:10px;">University</th>
                                <th style="border:1px solid #e9e9e9;padding:10px;">Interest</th>
                                <th style="border:1px solid #e9e9e9;padding:10px;">Organizations</th>
                                <th style="border:1px solid #e9e9e9;padding:10px;">Demographics</th>
                            </tr>
                            <tr>
                                <td style="border:1px solid #e9e9e9;padding:10px;" id="Religion_pdf"><?php echo htmlspecialchars(eg_clean_filter_value($application['religion'] ?? null)); ?></td>
                                <td style="border:1px solid #e9e9e9;padding:10px;" id="University_pdf"><?php echo htmlspecialchars(eg_clean_filter_value($application['university'] ?? null)); ?></td>
                                <td style="border:1px solid #e9e9e9;padding:10px;" id="Interest_pdf"><?php echo htmlspecialchars(eg_clean_filter_value($application['interest'] ?? null)); ?></td>
                                <td style="border:1px solid #e9e9e9;padding:10px;" id="Organizations_pdf"><?php echo htmlspecialchars(eg_clean_filter_value($application['organization'] ?? null)); ?></td>
                                <td style="border:1px solid #e9e9e9;padding:10px;" id="Demographics_pdf"><?php echo htmlspecialchars(eg_clean_filter_value($application['Demographic'] ?? $application['demographic'] ?? null)); ?></td>
                            </tr>
                            
                            
                            <!-- <tr>
                                <th colspan="4" style="text-align:center;border:1px solid #e9e9e9;padding:10px;background: #ededed;">Confirm Bill </th>
                            </tr> -->

                            <?php
                                // $confirm_bill_data = json_decode($confirm_bill_data['data']); 
                                // foreach ($confirm_bill_data as $company_data) {
                                // echo '<tr>';
                                //         echo '<th  style="border:1px solid #e9e9e9;padding:10px;" >Company Name</th>';
                                //            echo '<th  style="border:1px solid #e9e9e9;padding:10px;" >Address</th>';
                                //            echo '<th  style="border:1px solid #e9e9e9;padding:10px;" >Email</th>';
                                //            echo '<th  style="border:1px solid #e9e9e9;padding:10px;" >Phone</th>';
                                      
                                //     echo'</tr>';
                                //     echo "<tr>";
                                //     echo "<td style='border:1px solid #e9e9e9;padding:10px;'>" . (isset($company_data->company_name) ? $company_data->company_name : '') . "</td>";
                                //     echo "<td style='border:1px solid #e9e9e9;padding:10px;'>" . (isset($company_data->address) ? $company_data->address : '') . "</td>";
                                //     echo "<td style='border:1px solid #e9e9e9;padding:10px;'>" . (isset($company_data->email) ? $company_data->email : '') . "</td>";
                                //     echo "<td style='border:1px solid #e9e9e9;padding:10px;'>" . (isset($company_data->phone) ? $company_data->phone : '') . "</td>";
                                //     echo "</tr>";
                                
                                //     if (isset($company_data->website)) {
                                //         echo "<tr>";
                                //         echo "<th style='border:1px solid #e9e9e9;padding:10px;'>Website</th>";
                                //         echo "<td colspan='4' style='border:1px solid #e9e9e9;padding:10px;'> " . $company_data->website . "</td>";
                                //         echo "</tr>";
                                //     }
                                // }
                            ?>

                            <?php
                                $descArray = array_map('trim', explode(',', $application['what_best_desc']));
                                $totalExpected = count($descArray);

                                $SQLQuery = "SELECT * FROM Supporting_Documentation 
                                            WHERE application_id = '".$conn->real_escape_string($_GET['id'])."'";
                                $result = mysqli_query($conn, $SQLQuery);

                                $billRecords = [];
                                if(mysqli_num_rows($result) > 0){
                                    while($row = mysqli_fetch_assoc($result)){
                                        $billRecords[] = $row;
                                    }
                                }

                                $totalRecords = count($billRecords);
                                ?>

                                <?php
                                
                                for($i = 0; $i < $totalExpected; $i++){

                                    $count = $i + 1;

                                    if(isset($billRecords[$i])){
                                        $billInfo = $billRecords[$i];
                                ?>

                                <tr>
                                    <th colspan="4" style="border:1px solid #e9e9e9;padding:10px; text-align:center;">
                                        Confirm Bill <?php echo $count; ?>
                                    </th>
                                </tr>

                                <tr>
                                    <th style="border:1px solid #e9e9e9;padding:10px;">Bill ID Number</th>
                                    <th style="border:1px solid #e9e9e9;padding:10px;">Name of the Bill Holder</th>
                                    <th colspan="2" style="border:1px solid #e9e9e9;padding:10px;">Billing Address</th>
                                </tr>

                                <tr>
                                    <td style="border:1px solid #e9e9e9;padding:10px;"><?php echo !empty($billInfo['Bill_no']) ? $billInfo['Bill_no'] : 'N/A'; ?></td>
                                    <td style="border:1px solid #e9e9e9;padding:10px;"><?php echo !empty($billInfo['bill_holder_name']) ? $billInfo['bill_holder_name'] : 'N/A'; ?></td>
                                    <td colspan="2" style="border:1px solid #e9e9e9;padding:10px;"><?php echo !empty($billInfo['Bill_address']) ? $billInfo['Bill_address'] : 'N/A'; ?></td>
                                </tr>

                                <tr>
                                    <th style="border:1px solid #e9e9e9;padding:10px;">Amount Due</th>
                                    <th style="border:1px solid #e9e9e9;padding:10px;">Due Date</th>
                                    <th colspan="2" style="border:1px solid #e9e9e9;padding:10px;">Past Due Date</th>
                                </tr>

                                <tr>
                                    <td style="border:1px solid #e9e9e9;padding:10px;">
                                        <?php
                                        if($billInfo['Amount_due']){
                                            echo "$".number_format($billInfo['Amount_due']);
                                        }
                                        ?>
                                    </td>
                                    <td style="border:1px solid #e9e9e9;padding:10px;"><?php echo date('d/m/Y', strtotime($billInfo['due_date'])); ?></td>
                                    <td colspan="2" style="border:1px solid #e9e9e9;padding:10px;"><?php echo date('d/m/Y', strtotime($billInfo['post_due_date'])); ?></td>
                                </tr>

                                <tr>
                                    <th style="border:1px solid #e9e9e9;padding:10px;">Account Information</th>
                                    <td colspan="3" style="border:1px solid #e9e9e9;padding:10px;"><?php echo $billInfo['Account_info']; ?></td>
                                </tr>

                                <?php
                                    } else {
                                ?>

                                <tr>
                                    <th colspan="4" style="text-align:center;border:1px solid #e9e9e9;padding:10px;background:#f9f9f9;">
                                        Confirm Bill <?php echo $count; ?>
                                    </th>
                                </tr>

                                <tr>
                                    <td colspan="4" style="text-align:center;border:1px solid #e9e9e9;padding:15px;color:#777;">
                                        Record same as above
                                    </td>
                                </tr>

                                <?php
                                    }
                                }
                            ?>

                            <?php $counter = 1; while($donee_information = mysqli_fetch_assoc($rsq)) { ?>

                                <tr>
                                    <th colspan="4" style="text-align:center;border:1px solid #e9e9e9;padding:10px;background:#ededed;">
                                        DONEE INFORMATION <?php echo $counter; ?>
                                        <a href="#" 
                                        class="editDoneeBtn"
                                        data-id="<?php echo $donee_information['id']; ?>"
                                        data-fname="<?php echo $donee_information['fname']; ?>"
                                        data-lname="<?php echo $donee_information['lname']; ?>"
                                        data-account="<?php echo $donee_information['Account_No']; ?>"
                                        data-dob="<?php echo $donee_information['DOB']; ?>"
                                        data-email="<?php echo $donee_information['Email']; ?>"
                                        data-phone="<?php echo $donee_information['Phonee']; ?>">
                                        EDIT
                                        </a>
                                    </th>
                                </tr>

                                <tr>
                                    <th  style="border:1px solid #e9e9e9;padding:10px;" >First Name</th>
                                    <th  style="border:1px solid #e9e9e9;padding:10px;" >Last Name</th>
                                    <th  style="border:1px solid #e9e9e9;padding:10px;" >Account No</th>
                                    <th  style="border:1px solid #e9e9e9;padding:10px;" >Date Of Birth</th>
                                </tr>

                                <tr>
                                    <td style="border:1px solid #e9e9e9;padding:10px;" id="first_name_pdf"><?php echo $donee_information['fname'] ?></td>
                                    <td style="border:1px solid #e9e9e9;padding:10px;" id="last_name_pdf"><?php echo $donee_information['lname'] ?></td>
                                    <td style="border:1px solid #e9e9e9;padding:10px;" id="account_no_pdf"><?php echo $donee_information['Account_No'] ?></td>
                                    <td style="border:1px solid #e9e9e9;padding:10px;" id="date_of_birth_pdf"><?php $formattedDate = date('d/m/Y', strtotime($donee_information['DOB'])); echo $formattedDate; ?></td>
                                </tr>
                            
                                <tr>
                                    <th colspan="2" style="border:1px solid #e9e9e9;padding:10px;" >Email</th>
                                    <th colspan="2" style="border:1px solid #e9e9e9;padding:10px;" >Phone</th>
                                </tr>

                                <tr>
                                    <td colspan="2" style="border:1px solid #e9e9e9;padding:10px;"  id="Email_pdf"><?php echo $donee_information['Email'] ?></td>
                                    <td colspan="2" style="border:1px solid #e9e9e9;padding:10px;"  id="Phone_pdf"><?php echo $donee_information['Phonee'] ?></td>
                                </tr>
                            <?php $counter++; } ?>

                            <?php
                                $SQLQuery = "SELECT * FROM Supporting_Documentation 
                                             WHERE application_id = '".$conn->real_escape_string($_GET['id'])."'";
                                $result = mysqli_query($conn, $SQLQuery);
                                ?>
                                
                                <?php $count = 1;
                                if(mysqli_num_rows($result) > 0){
                                    while($billInfo = mysqli_fetch_assoc($result)){
                                ?>

                                <tr>
                                    <th colspan="4" style="text-align:center;border:1px solid #e9e9e9;padding:10px;background: #ededed;">Supporting Documentation <?php echo $count ?>    
                                        <a href="#" 
                                            class="edit_supporting_document"
                                            data-id="<?php echo $billInfo['id']; ?>"
                                            data-bill_no="<?php echo $billInfo['Bill_no']; ?>"
                                            data-holder="<?php echo htmlspecialchars($billInfo['bill_holder_name']); ?>"
                                            data-address="<?php echo htmlspecialchars($billInfo['Bill_address']); ?>"
                                            data-amount="<?php echo $billInfo['Amount_due']; ?>"
                                            data-due_date="<?php echo $billInfo['due_date']; ?>"
                                            data-post_due_date="<?php echo $billInfo['post_due_date']; ?>"
                                            data-account="<?php echo htmlspecialchars($billInfo['Account_info']); ?>"
                                            data-file="<?php echo $billInfo['uploaded_file_url']; ?>"
                                            >
                                            Edit
                                        </a>   
                                    </th>
                                </tr>

                                <tr>
                                    <th style="border:1px solid #e9e9e9;padding:10px;">Bill ID Number</th>
                                    <th style="border:1px solid #e9e9e9;padding:10px;">Name of the Bill Holder</th>
                                    <th style="border:1px solid #e9e9e9;padding:10px;" colspan="2">Billing Address</th>
                                </tr>

                                <tr>
                                    <td style="border:1px solid #e9e9e9;padding:10px;" id="Bill_ID_Number_pdf">
                                        <?php echo !empty($billInfo['Bill_no']) ? $billInfo['Bill_no'] : 'N/A'; ?>
                                    </td>
                                
                                    <td style="border:1px solid #e9e9e9;padding:10px;" id="Name_of_the_Bill_Holder_pdf">
                                        <?php echo !empty($billInfo['bill_holder_name']) ? $billInfo['bill_holder_name'] : 'N/A'; ?>
                                    </td>

                                    <td style="border:1px solid #e9e9e9;padding:10px;" id="Billing_Address_pdf" colspan="2">
                                        <?php echo !empty($billInfo['Bill_address']) ? $billInfo['Bill_address'] : 'N/A'; ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th  style="border:1px solid #e9e9e9;padding:10px;">Amount Due</th>
                                    <th style="border:1px solid #e9e9e9;padding:10px;" >Due Date</th>
                                    <th style="border:1px solid #e9e9e9;padding:10px;"  colspan="2">Past Due Date</th>
                                </tr>

                                <tr>
                                    <td style="border:1px solid #e9e9e9;padding:10px;" id="Amount_Due_pdf"><?php
                                        if($billInfo['Amount_due']){
                                            echo "$".number_format($billInfo['Amount_due']); 
                                        } ?>
                                    </td>
                                    <td style="border:1px solid #e9e9e9;padding:10px;" id="Due_Date_pdf">
                                        <?php
                                        $formattedDate = date('d/m/Y', strtotime($billInfo['due_date']));
                                        echo $formattedDate;
                                        ?>
                                    </td>
                                    <td style="border:1px solid #e9e9e9;padding:10px;" id="Past_Due_Date_pdf"  colspan="2"><?php $formattedDate = date('d/m/Y', strtotime($billInfo['post_due_date'])); echo $formattedDate; ?></td>
                                </tr>

                                <tr>
                                    <th style="border:1px solid #e9e9e9;padding:10px;">Account Information</th>
                                    <td colspan="3" style="border:1px solid #e9e9e9;padding:10px;" id="Account_Information_pdf"><?php echo $billInfo['Account_info'] ?></td>
                                </tr>

                                <?php 
                                  $count++;  }
                                } else {
                                ?>
                                <tr>
                                    <td colspan="4" style="border:1px solid #e9e9e9;padding:10px;text-align:center;">
                                        No Bill Records Found
                                    </td>
                                </tr>
                            <?php } ?>
                            
                            <tr>
                                <td colspan="4" style="border:1px solid #e9e9e9;padding:10px;" id="Upload_the_Bill_Directly_pdf">
                                    <label>Attached Bill Images</label>
                            
                                    <?php
                                    $SQLQuery = "SELECT * FROM fund_raise_application_documents 
                                                    WHERE application_id = '".$conn->real_escape_string($_GET['id'])."'";
                                    $result = mysqli_query($conn, $SQLQuery);
                                    $billCount = 1;
                                    if(mysqli_num_rows($result) > 0){
                                        while($row = mysqli_fetch_assoc($result)){
                                            if(!empty($row['uploaded_file_url'])){
                                    ?>
                                                <div style="margin-bottom:15px;">
                                                    <strong>Bill <?php echo $billCount; ?></strong><br>

                                                    <a href="../<?php echo $row['uploaded_file_url']; ?>" target="_blank">
                                                        <img src="../<?php echo $row['uploaded_file_url']; ?>" 
                                                                style="width:100%; height:100px; object-fit:contain; margin-bottom:10px;">
                                                    </a>
                                                </div>
                                    <?php
                                        $billCount++;    }
                                        }
                                    } else {
                                        echo "<p>No documents found.</p>";
                                    }
                                    ?>
                                </td>
                            </tr>

                        </table>
                                                                                   
                                        </div><!--end /div-->
                                          <form action="" method="post" class="">
                                            <div class="row">
                                                <div class="col-12 mt-2 d-none">
                                                    <div style="background:#F93B7A;color:#fff;padding:10px 5px;font-size:20px;">
                                                        Reason for Rejection
                                                    </div>
                                                </div>
                                                <div class="col-md-12 d-none">
                                                     <h4>Rejected</h4>
                                                    <select class="form-control w-100" id="reason_selection111"    <?php 
                                                    
                                                         if(userHasRole($userId,'User',$conn)){
                                                           echo "disabled";
                                                        }else{
                                                        
                                                         
                                                        }
                                                ?>>
                                                        <option value="0" >--- SELECT ---</option>
                                                        <option value="Bill Rejected" <?php if($application['Rejected']=='Bill Rejected'){ echo 'selected'; } ?>>Bill Rejected</option>
                                                        <option value="Lender Rejected" <?php if($application['Rejected']=='Lender Rejected'){ echo 'selected'; } ?>>Lender Rejected</option>
                                                        <option value="Time Rejected"  <?php if($application['Rejected']=='Time Rejected'){ echo 'selected'; } ?>>Time Rejected</option>
                                                    </select>
                                                </div>
                                                   <div class="col-md-12 d-none">
                                                       <h4>Requested Info</h4>
                                                    <select class="form-control w-100" id="reason_selection_requested_info1111"    <?php 
                                                    
                                                         if(userHasRole($userId,'User',$conn)){
                                                           echo "disabled";
                                                        }else{
                                                        
                                                         
                                                        }
                                                ?>>
                                                        <option value="0" >--- SELECT ---</option>
                                                        <option value="Unclear Bill Details"  <?php if($application['requested_info']=='Unclear Bill Details'){ echo 'selected'; } ?>>Unclear Bill Details</option>
                                                        <option value="Unclear Lender Details" <?php if($application['requested_info']=='Unclear Lender Details'){ echo 'selected'; } ?>>Unclear Lender Details</option>
                                                        <option value="Unclear Fundraiser" <?php if($application['requested_info']=='Unclear Fundraiser'){ echo 'selected'; } ?>>Unclear Fundraiser</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-12 d-none" style="padding-top:5px !important;">
                                                     <h4>Reason</h4>
                                                    <textarea class="form-control w-100" name="reason" id="Reason_<?php echo $_GET['id']; ?>"
                                                    
                                                    <?php 
                                                    
                                                         if(userHasRole($userId,'User',$conn)){
                                                           
                                                        }else{
                                                        
                                                            ?>  placeholder="Write something for rejection...." <?php
                                                        }
                                                ?>
                                                    rows="4"
                                                           <?php 
                                                    
                                                         if(userHasRole($userId,'User',$conn)){
                                                           echo "disabled";
                                                        }else{
                                                        
                                                         
                                                        }
                                                ?>
                                          
                                                    
                                                    ><?php if($application['status']=='3'){ echo $application['reason']; } ?></textarea>
                                                </div>
                                                <?php 
                                                   
                                             
                                                            if (userHasPermission($userId, 'Update Fundraiser Status', $conn)){
                                                                ?>
                                                                   <div class="col-md-12 pl-5 pr-5 text-center mt-3">
                                                                        <button type="submit" class="btn btn-danger waves-effect waves-light update_fundraiser_status d-none"  data-fundraiser_id="<?php echo $_GET['id']; ?>">Reject</button>
                                                                        <a href="update_status.php?id=<?php echo $_GET['id']; ?>&table=fund_raise_applications&column=status&status=2&page=view_fund_raiser"  data-fundraiser_id="<?php echo $_GET['id']; ?>" class="d-none btn btn-primary waves-effect waves-light update_fundraiser_status">Accept</a>
                                                                        <a href="update_status.php?id=<?php echo $_GET['id']; ?>&table=fund_raise_applications&column=status&status=2&page=view_fund_raiser"  data-fundraiser_id="<?php echo $_GET['id']; ?>" class="btn btn-success waves-effect waves-light update_fundraiser_status">Update Status</a>
                                                                    </div>
                                                                <?php
                                                            }else{
                                                                ?>
                                                                   <div class="col-md-12 pl-5 pr-5 text-center mt-3">
                                                                        <button type="submit" class="btn btn-danger waves-effect waves-light d-none" style="opacity:0.6;cursor:no-drop"  data-toggle="tooltip" data-placement="top" title="Manager Access Only.">Reject</button>
                                                                        <a style="opacity:0.6;cursor:no-drop" class="btn btn-success waves-effect waves-light d-none"  data-toggle="tooltip" data-placement="top" title="Manager Access Only.">Accept</a>
                                                                                   <a style="opacity:0.6;cursor:no-drop" class="btn btn-primary waves-effect waves-light"  data-toggle="tooltip" data-placement="top" title="Manager Access Only.">Update Status</a>
                                                                    </div>
                                                                <?php
                                                            }
                                                            
                                                ?>
                                                <?php if($application['status']=='2'){ ?>
                                                    <div class="col-md-12 pl-5 pr-5 text-center mt-3">
                                                        <a href="#"  data-fundraiser_id="<?php echo $_GET['id']; ?>" class="btn btn-primary waves-effect waves-light add-status-update">Add Status Updates</a>
                                                        <a href="#"  data-fundraiser_id="<?php echo $_GET['id']; ?>" class="btn btn-warning waves-effect waves-light add-status-doc-update">Upload Document</a>
                                                    </div>
                                               <?php } ?>
                                            </div>
                                         </form>
                                        <?php 
                                        $specialist_name="";
                                        if($application['specialist']){
                                            
                                            ?>
                                                <div class="specialist_div_wrapper">
                                                    <b>Specialist: </b>
                                                     <?php 
                                                         $specialist = $application['specialist'];
                                                         $QSS = $conn->prepare("SELECT * FROM Users where id = ?");
                                                         $QSS->bind_param('i',$specialist);
                                                         $QSS->execute();
                                                         $r=$QSS->get_result();
                                                         $ruser= $r->fetch_Assoc();
                                                         echo $ruser['fname']." ".$ruser['lname'];
                                                         $specialist_name = $ruser['fname']." ".$ruser['lname'];
                                                     ?>
                                                </div>
                                            <?php 
                                        }else{
                                            ?>
                                            
                                              <div class="specialist_div_wrapper">
                                             <b>Specialist: </b> N/A
                                            <?php
                                        }
                                        ?>
                                       
                                        <?php
                                            $fundraiser_id = $_GET['id'];
                                            
                                            // Prepared statement with JOIN to reduce multiple queries
                                            $stmt = $conn->prepare("
                                                SELECT ft.message, u.fname, u.lname, ft.created_at
                                                FROM f_timeline ft
                                                JOIN Users u ON ft.user_id = u.id
                                                WHERE ft.fundraiser_id = ?
                                                ORDER BY ft.id DESC
                                            ");
                                            $stmt->bind_param('i', $fundraiser_id);
                                            $stmt->execute();
                                            $result = $stmt->get_result();
                                            
                                            // Only display wrapper if there is at least one record
                                            if ($result->num_rows > 0) {
                                                echo '<div class="fundariase_activity_wrapper">';
                                                echo '<h3>Activity Log</h3>';
                                            
                                                while ($row = $result->fetch_assoc()) {
                                                    $date = new DateTime($row['created_at']);
                                                    $formatted_date = $date->format('d/m/Y');
                                            
                                                    echo "<p><b>" . $formatted_date . "</b> <b>" . htmlspecialchars($row['fname']) . " " . htmlspecialchars($row['lname']) . "</b> " . htmlspecialchars($row['message']) . 
                                                         "</p>";
                                                }
                                            
                                                echo '</div>'; // Close the wrapper
                                            }
                                            
                                            $stmt->close();
                                        ?>
                                        <?php 
                                            if (userHasPermission($userId, 'View or Send Message To Fundraisers', $conn)){
                                                    if($application['specialist']){
                                                      ?>
                                                      
                                                        <div class="message-center mt-3">
                                                            <h2>Message Center</h2>
                                                     
                                                            <div class="chat-area" id="all_chat_box">
                                                                <div class="msg admin">
                                                                  <strong>Admin:</strong> Hello! How can I help you today?
                                                                </div>
                                                                <div class="msg user">
                                                                  <strong>You:</strong> I need help with my fundraiser approval.
                                                                </div>
                                                                <div class="msg admin">
                                                                  <strong>Admin:</strong> Sure! Let me check it for you.
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="input-area">
                                                                <form id="chat_form_client">
                                                                        <textarea id="chat_area_field" placeholder="Type responses here...."></textarea>
                                                                <div style="display:flex;align-items:center;justify-content:space-between">
                                                                        <div class="attach">Attach a file  <input type="file" name="Attach_file" id="Attach_file"></div>
                                                                        <button class="send-btn" id="send_chat_btn">Send Message</button>
                                                                </form>
                                                            
                                                                </div>
                                                            </div>
                                                        </div>
                                                      <?php 
                                                  }else{
                                                      ?>
                                                      
                                                      <div class="alert-warning p-3 mt-3" style="display:block!important">Message Board Will Open Once Assigned To The Concern Specialist!</div>
                                                      <?php 
                                                  }
                                            }else{
                                                ?>
                                                    <div class="alert-warning p-3 mt-3" style="display:block!important">You don't have enough permisssions to view message board!</div>
                                                <?php 
                                            }
                                      ?>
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

      <?php include('inc/footer_links.php'); ?>
      <!-- jQuery-based Modal for Cover Photo -->
        <script>
            $(document).ready(function() {
                $('input[name="fundraiser_paid"]').on('change', function() {
                    var selectedValue = $('input[name="fundraiser_paid"]:checked').val();
                    var type = "change_paed_status";
                    var fundraiser_id="<?php echo $_GET['id']; ?>"
                      $.ajax({
                        url: '../inc/functions.php',
                        method: 'POST',
                        data: { fundraiser_id: fundraiser_id, type:type, selectedValue:selectedValue },
                        // dataType: 'html',
                        success: function (data) {
                            console.log(data);
                        }
                    });
                  
                });

                $('input[name="fundraiser_goLive"]').on('change', function() {
                    var selectedValue = $('input[name="fundraiser_goLive"]:checked').val();
                    var type = "fundraise_goLive";
                    var fundraiser_id="<?php echo $_GET['id']; ?>"
                      $.ajax({
                        url: '../inc/functions.php',
                        method: 'POST',
                        data: { fundraiser_id: fundraiser_id, type:type, selectedValue:selectedValue },
                        // dataType: 'html',
                        success: function (data) {
                            console.log(data);
                        }
                    });
                  
                });

                $('.add-status-update').on('click', function (e) {
                    e.preventDefault();
                    var fundraiser_id = $(this).data('fundraiser_id');
                    $("#statusUpdateFundraiserID").val(fundraiser_id);
                    $('#statusModal').modal('show');
                });
                $('.add-status-doc-update').on('click', function (e) {
                    e.preventDefault();
                    var fundraiser_id = $(this).data('fundraiser_id');
                    $("#statusDocUpdateFundraiserID").val(fundraiser_id);
                    $('#statusDocModal').modal('show');
                });
            });
        </script>
      <!-- Supporting Documentation Modal -->
        <div class="modal fade" id="supportingDocModal" tabindex="-1" aria-labelledby="supportingDocModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <form id="supportingDocForm" enctype="multipart/form-data">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Supporting Documentation</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
        
                <input type="hidden" name="id" id="supporting_doc_id">
                <input type="hidden" name="existing_file" id="existing_file">

                <div class="modal-body row">
                  <input type="hidden" name="application_id" value="<?php echo $_GET['id']; ?>">
                  <input type="hidden" name="existing_file" value="<?php echo $Supporting_Documentation['uploaded_file_url']; ?>">
        
                  <div class="col-md-6 mb-3">
                    <label>Bill ID Number</label>
                    <input type="text" name="Bill_no" class="form-control" value="<?php echo $Supporting_Documentation['Bill_no']; ?>" >
                  </div>
        
                  <div class="col-md-6 mb-3">
                    <label>Name of Bill Holder</label>
                    <input type="text" name="bill_holder_name" class="form-control" value="<?php echo $Supporting_Documentation['bill_holder_name']; ?>" >
                  </div>
        
                  <div class="col-md-12 mb-3">
                    <label>Billing Address</label>
                    <input type="text" name="Bill_address" class="form-control" value="<?php echo $Supporting_Documentation['Bill_address']; ?>" >
                  </div>
        
                  <div class="col-md-4 mb-3">
                    <label>Amount Due</label>
                    <input type="number" name="Amount_due" class="form-control" value="<?php echo $Supporting_Documentation['Amount_due']; ?>" >
                  </div>
        
                  <div class="col-md-4 mb-3">
                    <label>Due Date</label>
                    <input type="date" name="due_date" class="form-control" value="<?php echo $Supporting_Documentation['due_date']; ?>" >
                  </div>
        
                  <div class="col-md-4 mb-3">
                    <label>Past Due Date</label>
                    <input type="date" name="post_due_date" class="form-control" value="<?php echo $Supporting_Documentation['post_due_date']; ?>" >
                  </div>
        
                  <div class="col-md-12 mb-3">
                    <label>Account Information</label>
                    <textarea name="Account_info" class="form-control" rows="3" ><?php echo $Supporting_Documentation['Account_info']; ?></textarea>
                  </div>
        
                  <div class="col-md-12 mb-3">
                    <label>Upload New Bill Image (Optional)</label><br>
                    <?php if ($Supporting_Documentation['uploaded_file_url']): ?>
                      <img src="../<?php echo $Supporting_Documentation['uploaded_file_url']; ?>" style="max-width:100%; max-height:200px; object-fit:contain;" class="mb-2">
                    <?php endif; ?>
                    <input type="file" name="uploaded_file_url" class="form-control" accept="image/*">
                  </div>
                </div>
        
                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary">Update</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
              </div>
            </form>
          </div>
        </div>
        
        <!-- Donee Info Modal -->
        <div class="modal fade" id="doneeInfoModal" tabindex="-1" aria-labelledby="doneeInfoModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <form id="doneeInfoForm">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Donee Information</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
        
                 <input type="hidden" name="application_id" value="<?php echo $_GET['id']; ?>">
                 <input type="hidden" name="donee_id" id="donee_id"> 
                  <div class="mb-2">
                    <label>First Name</label>
                    <input type="text" name="fname" class="form-control" value="<?php echo $donee_information['fname']; ?>" >
                  </div>
        
                  <div class="mb-2">
                    <label>Last Name</label>
                    <input type="text" name="lname" class="form-control" value="<?php echo $donee_information['lname']; ?>" >
                  </div>
        
                  <div class="mb-2">
                    <label>Account No</label>
                    <input type="text" name="Account_No" class="form-control" value="<?php echo $donee_information['Account_No']; ?>" >
                  </div>
        
                  <div class="mb-2">
                    <label>Date of Birth</label>
                    <input type="date" name="DOB" class="form-control" value="<?php echo $donee_information['DOB']; ?>" >
                  </div>
        
                  <div class="mb-2">
                    <label>Email</label>
                    <input type="email" name="Email" class="form-control" value="<?php echo $donee_information['Email']; ?>" >
                  </div>
        
                  <div class="mb-2">
                    <label>Phone</label>
                    <input type="text" name="Phonee" class="form-control" value="<?php echo $donee_information['Phonee']; ?>" >
                  </div>
        
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary">Save Changes</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
              </div>
            </form>
          </div>
        </div>

        <!-- Bootstrap Modal for Fundraiser Details -->
        <div class="modal fade" id="fundraiserDetailsModal" tabindex="-1" aria-labelledby="fundraiserDetailsModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <form id="fundraiserForm" enctype="multipart/form-data">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Fundraiser Details</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row">
                  <?php
                    // Fetch dropdown options
                    $religions = $conn->query("SELECT id, name FROM Religion");
                    $universities = $conn->query("SELECT id, name FROM University");
                    $interests = $conn->query("SELECT id, name FROM Interest");
                    $organizations = $conn->query("SELECT id, org_name FROM organizations");
                  ?>
        
                  <input type="hidden" name="application_id" value="<?php echo $application['id']; ?>">
        
                  <div class="col-md-6 mb-3">
                    <label>Where will the funds go?</label>
                    <input type="text" name="state" class="form-control" value="<?php echo $application['state']; ?>">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label>Zip Code</label>
                    <input type="text" name="zip" class="form-control" value="<?php echo $application['zip']; ?>">
                  </div>
        
                  <div class="col-md-12 mb-3">
                    <label>Why you're fundraising?</label>
                    <input type="text" name="what_best_desc" class="form-control" value="<?php echo $application['what_best_desc']; ?>">
                  </div>
        
                  <div class="col-md-12 mb-3">
                    <label>Who are you fundraising for?</label>
                    <input type="text" name="fundraising_for" class="form-control" value="<?php echo $application['fundraising_for']; ?>">
                  </div>
        
                  <div class="col-md-6 mb-3">
                    <label>Target Amount</label>
                    <input type="number" name="target_amount" class="form-control" value="<?php echo $application['target_amount']; ?>">
                  </div>
        
                  <div class="col-md-6 mb-3">
                    <label>YouTube Link</label>
                    <input type="text" name="youtube_vide_link" class="form-control" value="<?php echo $application['youtube_vide_link']; ?>">
                  </div>
        
                  <div class="col-md-12 mb-3">
                    <label>Tell your story</label>
                    <textarea name="story" class="form-control" rows="4"><?php echo $application['story']; ?></textarea>
                  </div>
        
                  <div class="col-md-12 mb-3">
                    <label>Fundraiser Title</label>
                    <input type="text" name="fundraiser_title" class="form-control" value="<?php echo $application['fundraiser_title']; ?>">
                  </div>
        
                  <div class="col-md-4 mb-3">
                    <label>Religion</label>
                    <select name="religion" class="form-control" required>
                      <option value="">Select Religion</option>
                      <?php while($r = $religions->fetch_assoc()): ?>
                        <option value="<?php echo $r['name']; ?>" <?php if($application['religion'] == $r['name']) echo 'selected'; ?>>
                          <?php echo $r['name']; ?>
                        </option>
                      <?php endwhile; ?>
                    </select>
                  </div>
        
                  <div class="col-md-4 mb-3">
                    <label>University</label>
                    <select name="university" class="form-control" required>
                      <option value="">Select University</option>
                      <?php while($u = $universities->fetch_assoc()): ?>
                        <option value="<?php echo $u['name']; ?>" <?php if($application['university'] == $u['name']) echo 'selected'; ?>>
                          <?php echo $u['name']; ?>
                        </option>
                      <?php endwhile; ?>
                    </select>
                  </div>
        
                  <div class="col-md-4 mb-3">
                    <label>Interest</label>
                    <select name="interest" class="form-control" required>
                      <option value="">Select Interest</option>
                      <?php while($i = $interests->fetch_assoc()): ?>
                        <option value="<?php echo $i['name']; ?>" <?php if($application['interest'] == $i['name']) echo 'selected'; ?>>
                          <?php echo $i['name']; ?>
                        </option>
                      <?php endwhile; ?>
                    </select>
                  </div>

                  <div class="col-md-12 mb-3">
                    <label>Organization</label>
                    <?php
                        $selectedOrgs = array_map('trim', explode(',', $application['organization']));
                    ?>
                      <select name="organization[]" id="organization" class="form-control" multiple required>
                        <?php while ($i = $organizations->fetch_assoc()): ?>
                        <option value="<?php echo $i['org_name']; ?>"
                            <?php if (in_array($i['org_name'], $selectedOrgs)) echo 'selected'; ?>>
                            <?php echo $i['org_name']; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                  </div>

                  <div class="col-md-12 mb-3">
                    <label>Cover Image</label>
                    <input type="file" name="edit_cover_photo" class="form-control" id="edit_cover_photo">
                  </div>
        
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary">Save Changes</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
              </div>
            </form>
          </div>
        </div>


        <!-- Bootstrap Modal -->
        <div class="modal fade" id="coverPhotoModal" tabindex="-1" aria-labelledby="coverPhotoModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <form id="coverPhotoForm" enctype="multipart/form-data">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Update Cover Photo</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                  <img id="coverPreview" src="../<?php echo $application['cover_photo']; ?>" style="width:100%; max-height:300px; object-fit:cover; margin-bottom:10px;">
                  <input type="file" name="cover_photo" id="coverInput" class="form-control mt-2" accept="image/*" required>
                  <input type="hidden" name="application_id" value="<?php echo $application['id']; ?>">
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary">Upload & Save</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
              </div>
            </form>
          </div>
        </div>

        <!-- Donations Modal -->
        <div class="modal fade" id="donationsModal" tabindex="-1" role="dialog"  data-backdrop="static" data-keyboard="false" aria-labelledby="donationsModalLabel"  aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
        
              <!-- Modal Header -->
              <div class="modal-header">
                <h5 class="modal-title" id="donationsModalLabel">Manage Donations</h5>
                <button type="button" class="close" id="close_btn_donations_modal">
                  <span>&times;</span>
                </button>
              </div>
        
              <!-- Modal Body -->
              <div class="modal-body">
        
                <!-- Add Donation Form -->
                <div class="mb-4">
                  <h5>Add New Donation</h5>
                  <form id="addDonationForm" class=" w-100">
                    <input type="hidden" id="add_fundraiser_id" name="fundraiser_id">
                    <div class="form-group mr-2 mb-2 d-none">
                      <input type="text" class="form-control" id="donor_name" name="donor_name" placeholder="Donor Name" >
                    </div>
                    <div class="row">
                        <div class="col-md-10">
                            <div class="form-group mr-2 mb-2">
                              <input type="number" class="form-control" id="donated_amount" name="donated_amount" placeholder="Amount" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary mb-2">Add Donation</button>
                        </div>
                    </div>
                    
                    
                  </form>
                </div>
        
                <!-- Loader -->
                <div id="donations_list_loader" class="text-center my-4">
                  <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Loading...</span>
                  </div>
                </div>
        
                <!-- AJAX Response Area -->
                <div id="donations_list_content" class="table-responsive" style="display: none;">
                  <!-- Donation table or no-data message will be injected here -->
                </div>
        
              </div> <!-- end modal-body -->
        
            </div>
          </div>
        </div>

        <!-- Donations Modal -->
        <div class="modal fade" id="statusModal" tabindex="-1" role="dialog"  data-backdrop="static" data-keyboard="false" aria-labelledby="statusModalLabel"  aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
        
              <!-- Modal Header -->
              <div class="modal-header">
                <h5 class="modal-title" id="statusModalLabel">Add Status Updates</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
              </div>
        
              <!-- Modal Body -->
              <div class="modal-body">
        
                <!-- Add Donation Form -->
                <div class="mb-4">
                    <form action="" method="POST">
                        <input type="hidden" id="statusUpdateFundraiserID" name="fundraiser_id" value="">
                        <textarea class="mb-3 w-100" name="statusUpdate" id="statusUpdate" placeholder="Enter status update here..." rows="5" required=""></textarea>
                        <button type="submit" class="btn btn-success float-right" id="updateStatusBtn">Update</button>
                    </form>
                </div>
        
              </div> <!-- end modal-body -->
        
            </div>
          </div>
        </div>
        
        <!-- Status Docs Modal -->
        <div class="modal fade" id="statusDocModal" tabindex="-1" role="dialog"  data-backdrop="static" data-keyboard="false" aria-labelledby="statusDocsModalLabel"  aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
        
              <!-- Modal Header -->
              <div class="modal-header">
                <h5 class="modal-title" id="statusDocsModalLabel">Upload Document</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
              </div>
        
              <!-- Modal Body -->
              <div class="modal-body">
        
                <!-- Add Donation Form -->
                <div class="mb-4">
                    <form action="" method="POST">
                        <input type="hidden" id="statusDocUpdateFundraiserID" name="fundraiser_id" value="">
                        <textarea class="mb-3 w-100" name="statusDocMessage" id="statusUpdate" placeholder="Document Summary" rows="3" required=""></textarea>
                        <input type="file" name="document" required>
                        <button type="submit" class="btn btn-success float-right" id="updateStatusBtn">Upload</button>
                    </form>
                </div>
        
              </div> <!-- end modal-body -->
        
            </div>
          </div>
        </div>

    <div class="modal fade" id="update_fundraiser_status_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header align-items-center">
            <h5 class="modal-title mt-0" id="exampleModalLabel">Update Status</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
                <h3>Fundraiser ID: <span id="Fundraiser__ID"></span></h3>
                <form action="" method="psot">
                    <div calss="row">
                        <div class="col-12 mb-3">
                            <input type="hidden" id="Fundraiser__ID___Hidden">
                            <select name="select_status" id="select_status" class="form-control">
                                <option selected value="0">--Select Status---</option>
                                <option value="Approved">Approved</option>
                                <option value="Rejected">Rejected</option>
                                <option value="Under Review">Under Review</option>
                                <option value="Info Needed">Info Needed</option>
                                <!--<option value="Under Medical Verification">Send to Medical Verification</option>-->
                                <!--<option value="Under Living Exapnses Verification">Send to Living Exapnses Verification</option>-->
                                <!--<option value="Under Memorial Verification">Memorial Verification</option>-->
                            </select>
                        </div>
                        <div class="col-12 mb-3" id="reason_selection_wrapper">
                            <select class="form-control w-100" name="reason_selection" id="reason_selection">
                                <option value="0" selected disabled>--- SELECT ---</option>
                                <option value="Bill Rejected">Bill Rejected</option>
                                <option value="Lender Rejected">Lender Rejected</option>
                                <option value="Time Rejected">Time Rejected</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3" id="reason_selection_requested_info_wrapper">
                            <select class="form-control w-100" name="reason_selection_requested_info" id="reason_selection_requested_info">
                                <option value="0" selected disabled>--- SELECT ---</option>
                                <option value="Unclear Bill Details">Unclear Bill Details</option>
                                <option value="Unclear Lender Details">Unclear Lender Details</option>
                                <option value="Unclear Fundraiser">Unclear Fundraiser</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3" id="Other_reason_wrapepr">
                            <textarea name="Other_reason" id="Other_reason" class="form-control" rows="3" placeholder="specify reason here..."></textarea>
                        </div>
                        <p id="success_message_" class="text-danger">Please Wait...</p>
                    </div>
                </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" id="status_save_changes_btn">Save changes</button>
          </div>
        </div>
      </div>
    </div>
    
    <div class="modal fade" id="update_fundraiser_ammount_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="" method="psot">
              <div class="modal-header align-items-center">
                <h5 class="modal-title mt-0" id="exampleModalLabel">Update Amount</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                    <h3>Fundraiser ID: <span id="Fundraiser__ID___"></span></h3>
                    
                        <input type="hidden" id="Fundraiser__ID_______hidden" name="Fundraiser__ID___hidden">
                        <div class="row">
                            <div class="col-md-12 mt-3 d-none">
                                <label>Select Type</label>
                                <select class="form-control" name="amount_type" id="amount_type" required>
                                    <option value="0">--- Select ---</option>
                                    <option value="Target Amount">Target Amount</option>
                                    <option value="Donated Amount">Donated Amount</option>
                                </select>
                            </div>
                             <div class="col-md-12 mt-3">
                                <label>Enter Amount</label>
                                <input type="number" step="0.01" name="amount" id="amount_number" class="form-control">
                            </div>
                        </div>
                    </form>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="status_save__amount___changes_btn">Save changes</button>
              </div>
          </form>
        </div>
      </div>
    </div>
    <script>
$(document).ready(function(){

    // Open modal
    //   $('#edit_supporting_document').click(function(e){
    //     e.preventDefault();
    //     const modal = new bootstrap.Modal(document.getElementById('supportingDocModal'));
    //     modal.show();
    //   });

    $(document).on('click', '.edit_supporting_document', function(e){
        e.preventDefault();

        $('#supporting_doc_id').val($(this).data('id'));
        $('input[name="Bill_no"]').val($(this).data('bill_no'));
        $('input[name="bill_holder_name"]').val($(this).data('holder'));
        $('input[name="Bill_address"]').val($(this).data('address'));
        $('input[name="Amount_due"]').val($(this).data('amount'));
        $('input[name="due_date"]').val($(this).data('due_date'));
        $('input[name="post_due_date"]').val($(this).data('post_due_date'));
        $('textarea[name="Account_info"]').val($(this).data('account'));
        $('#existing_file').val($(this).data('file'));

        const modal = new bootstrap.Modal(document.getElementById('supportingDocModal'));
        modal.show();
    });

  // ✅ Show preview when a new image is selected
  $('input[name="uploaded_file_url"]').on('change', function(){
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e){
        // If there's already an image, replace it. Otherwise, append.
        if ($('#supportingDocModal img.preview').length) {
          $('#supportingDocModal img.preview').attr('src', e.target.result);
        } else {
          $('<img>')
            .attr('src', e.target.result)
            .addClass('preview')
            .css({
              'max-width': '100%',
              'max-height': '200px',
              'object-fit': 'contain',
              'margin-top': '10px'
            })
            .insertAfter('input[name="uploaded_file_url"]');
        }
      };
      reader.readAsDataURL(file);
    }
  });

  // ✅ Submit form via AJAX
  $('#supportingDocForm').submit(function(e){
    e.preventDefault();
    const formData = new FormData(this);

    $.ajax({
      url: '../inc/update_supporting_doc.php',
      type: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      success: function(response){
        if(response.status === 'success'){
          alert('Supporting documentation updated!');
          location.reload();
        } else {
          alert('Error: ' + response.message);
        }
      },
      error: function(){
        alert('Server error occurred.');
      }
    });
  });

});
</script>

    <script>
$(document).ready(function() {

  // Modal open trigger
//   $('#Donee_Information').on('click', function(e){
//     e.preventDefault();
//     const modal = new bootstrap.Modal(document.getElementById('doneeInfoModal'));
//     modal.show();
//   });

    $(document).on('click', '.editDoneeBtn', function(e){
        e.preventDefault();

        $('#donee_id').val($(this).data('id'));
        $('input[name="fname"]').val($(this).data('fname'));
        $('input[name="lname"]').val($(this).data('lname'));
        $('input[name="Account_No"]').val($(this).data('account'));
        $('input[name="DOB"]').val($(this).data('dob'));
        $('input[name="Email"]').val($(this).data('email'));
        $('input[name="Phonee"]').val($(this).data('phone'));

        const modal = new bootstrap.Modal(document.getElementById('doneeInfoModal'));
        modal.show();
    });

  // Submit form via AJAX
  $('#doneeInfoForm').on('submit', function(e){
    e.preventDefault();
    const formData = $(this).serialize();

    $.ajax({
      url: '../inc/update_donee_info.php',
      method: 'POST',
      data: formData,
      success: function(response){
        if(response.status === 'success'){
          alert('Donee information updated!');
          location.reload();
        } else {
          alert('Error: ' + response.message);
        }
      },
      error: function(){
        alert('Server error occurred.');
      }
    });
  });

});
</script>

    <script>
$(document).ready(function(){

    // Open modal
    $('#Edit_fundraiser_details').on('click', function(e){
        e.preventDefault();
        const modal = new bootstrap.Modal(document.getElementById('fundraiserDetailsModal'));
        modal.show();
    });

    // Submit form
    $('#fundraiserForm').on('submit', function(e){
        e.preventDefault();
        const formData = new FormData(this);

        $.ajax({
            url: '../inc/update_fundraiser_details.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json', // IMPORTANT
            success: function(response){
                if(response.status === 'success'){
                    alert('Fundraiser details updated!');
                    location.reload();
                } else {
                    alert('Update failed: ' + response.message);
                }
            },
            error: function(xhr){
                console.log(xhr.responseText);
                alert('Server error occurred.');
            }
        });
    });
});
</script>

<script>
$(document).ready(function() {

    // ✅ 1. Open Modal on Edit Click
    $('#update_cover_phone').on('click', function(e){
        e.preventDefault();
        const modal = new bootstrap.Modal(document.getElementById('coverPhotoModal'));
        modal.show();
    });

    // ✅ 2. Show Image Preview When File Selected
    $('#coverInput').on('change', function(){
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#coverPreview').attr('src', e.target.result);
            }
            reader.readAsDataURL(file);
        }
    });

    // ✅ 3. Submit Form via AJAX
    $('#coverPhotoForm').on('submit', function(e){
        e.preventDefault();

        const formData = new FormData(this);

        $.ajax({
            url: '../inc/upload_cover_photo.php',
            type: 'POST',
            data: formData,
            contentType: false, // Don't set content type (let browser handle it)
            processData: false, // Don't process the data
            success: function(response){
                if (response.status === 'success') {
                    alert('Cover photo updated successfully!');
                    location.reload();
                } else {
                    alert('Upload failed: ' + response.message);
                }
            },
            error: function(){
                alert('Something went wrong. Please try again.');
            }
        });
    });

});
</script>
        <script>
            $('#close_btn_donations_modal').on('click',function(e){
                e.preventDefault();
                window.location='';
            })
        $(document).on('click', '.edit_ammount_button_get_donations', function(e) {
            e.preventDefault();
            var fundraiser_id = $(this).data('fundraiser_id');
            var type = "get_donations_details_results";
            $('#add_fundraiser_id').val(fundraiser_id); // for add form
        
            $('#donationsModal').modal('show');
            $('#donations_list_loader').show();
            $('#donations_list_content').hide();
        
            $.ajax({
                url: '../inc/functions.php',
                method: 'POST',
                data: { fundraiser_id: fundraiser_id, type:type },
                dataType: 'html',
                success: function (data) {
                    $('#donations_list_loader').hide();
                    $('#donations_list_content').html(data).show();
                }
            });
        });
       // Add donation via AJAX
        $('#addDonationForm').on('submit', function (e) {
            e.preventDefault();
        
            var formData = {
                fundraiser_id: $('#add_fundraiser_id').val(),
                donor_name: $('#donor_name').val(),
                donated_amount: $('#donated_amount').val()
            };
        
            $.ajax({
                url: '../inc/add_donation.php',
                type: 'POST',
                dataType: 'json',
                data: formData,
                success: function (response) {
     
                    if (response.status === 'success') {
                        // Reload modal content dynamically
                        $('.edit_ammount_button_get_donations[data-fundraiser_id="' + formData.fundraiser_id + '"]').trigger('click');
        
                        // Clear input fields
                        $('#donor_name').val('');
                        $('#donated_amount').val('');
                         var type = "get_donations_details_results";
                                $.ajax({
                        url: '../inc/functions.php',
                        method: 'POST',
                        data: { fundraiser_id: fundraiser_id, type:type },
                        dataType: 'html',
                        success: function (data) {
                            $('#donations_list_loader').hide();
                            $('#donations_list_content').html(data).show();
                        }
                    });
                    } else {
                        alert('❌ Failed to add donation: ' + (response.message || 'Unknown error.'));
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    alert('❌ Could not connect to the server. Please try again later.');
                }
            });
        });

            
            // Update donation
            $(document).on('click', '.update_donation_btn', function () {
                var row = $(this).closest('tr');
                var id = row.data('id');
                var amount = row.find('.edit_donation_amount').val();
            
                $.post('../inc/update_donation.php', { id: id, amount: amount }, function (response) {
                    if (response.status === 'success') {
                        alert('✅ Donation updated.');
                    } else {
                        alert('❌ Failed to update.');
                    }
                }, 'json');
            });
            
            // Delete donation
            $(document).on('click', '.delete_donation_btn', function () {
                if (!confirm("Are you sure you want to delete this donation?")) return;
            
                var row = $(this).closest('tr');
                var id = row.data('id');
            
                $.post('../inc/delete_donation.php', { id: id }, function (response) {
                    if (response.status === 'success') {
                        row.remove();
                    } else {
                        alert('❌ Failed to delete.');
                    }
                }, 'json');
            });
            $('#status_save__amount___changes_btn').on('click', function(e) {
                var amount_type = $('#amount_type').val();
                var amount = $('#amount_number').val();
               
                var Fundraiser__ID_______hidden = $('#Fundraiser__ID_______hidden').val();
                var type = "update_fund_raiser_amount_details";
                   if (amount == "") {
                        $('#amount_number').css('border', '1px solid red');
                    } else {
                        $.ajax({
                            url:"../inc/functions.php",
                            method:"post",
                                dataType: "json", // <--- This is important

                            data:{
                                amount_type:amount_type,
                                amount:amount,
                                Fundraiser__ID_______hidden:Fundraiser__ID_______hidden,
                                type:type
                            },
                            success:function(data){
                                console.log(data);
                            }
                        })
                    }
            });
            $('.edit_ammount_button').on('click',function(e){
                e.preventDefault();
                var fundraiser_id = $(this).data('fundraiser_id');
                 var actual_amount = $(this).data('amount');
                $('#amount_number').val(actual_amount);
                $('#Fundraiser__ID_______hidden').val(fundraiser_id);
                $('#Fundraiser__ID___').html(fundraiser_id < 10 ? '0' + fundraiser_id : fundraiser_id);
                $('#update_fundraiser_ammount_modal').modal('show');
            });
        $('#reason_selection_wrapper').hide();
        $('#reason_selection_requested_info_wrapper').hide();
         $('#Other_reason_wrapepr').hide();
         $('#success_message_').hide();
         $('#select_status').on('change',function(e){
           e.preventDefault();
           var val = $(this).val();
           if(val=='Rejected'){
                $('#reason_selection_wrapper').show();
                $('#reason_selection_requested_info_wrapper').hide();
                $('#Other_reason_wrapepr').hide();
           }
            if(val=='Info Needed'){
                $('#reason_selection_wrapper').hide();
                $('#reason_selection_requested_info_wrapper').show();
           }
           
           if(val!='Info Needed' && val!='Rejected'){
                $('#reason_selection_wrapper').hide();
                $('#reason_selection_requested_info_wrapper').hide();
           }
        })
        
        $('#reason_selection').on('change',function(event){
            
            event.preventDefault();
            var val = $(this).val();
            if(val=='Other'){
                $('#Other_reason_wrapepr').show();
            }else{
                $('#Other_reason_wrapepr').hide();
                
            }
        })
        $('#reason_selection_requested_info').on('change',function(event){
            event.preventDefault();
            var val = $(this).val();
            if(val=='Other'){
                $('#Other_reason_wrapepr').show();
            }else{
                $('#Other_reason_wrapepr').hide();
                     $('#Other_reason_wrapepr').show();
            }
        })
        $(document).on('click','.update_fundraiser_status',function(e){
            e.preventDefault();
            var fundraiser_id = $(this).data('fundraiser_id');
            $('#Fundraiser__ID___Hidden').val(fundraiser_id);
            $('#Fundraiser__ID').html(fundraiser_id < 10 ? '0' + fundraiser_id : fundraiser_id);
            $('#update_fundraiser_status_modal').modal('show');
        })
        
        $('#status_save_changes_btn').on('click',function(event){
           
            event.preventDefault();
            var select_status = $('#select_status').val();
            var fundraiser_id = $('#Fundraiser__ID___Hidden').val();

            if(select_status=='0'){
                $('#select_status').css('border','1px solid red');
            }else{
               
                if(select_status=='Rejected'){
                    if($('#reason_selection').val()=='Other'){
                        var reason_selection = 'Rejected: '+$('#Other_reason').val();
                       }else{
                             var reason_selection = 'Rejected: '+$('#reason_selection').val();
                       }
        
                   if($('#Other_reason').val()==' '){
                        $('#Other_reason').css('border','1px solid red');
                    }else{
                        type="update_status_rejected";
                        $.ajax({
                            url:"../inc/functions.php",
                            method:"post",
                            data:{ 
                                select_status:select_status,
                                reason_selection:reason_selection,
                                fundraiser_id:fundraiser_id,
                                type:type
                            },
                            success:function(data){
                                if(data==1){
                                    $('#success_message_').show();
                                    setTimeout(function(){
                                        window.location='';
                                    },3000);
                                    
                                }
                            }
                        })
                    }
                }
                if(select_status=='Info Needed'){
                    var reason_selection_requested_info = "";
                    if($('#reason_selection_requested_info').val()=='Other'){
                        reason_selection_requested_info = 'Requested Info: '+$('#Other_reason').val();
                    }else{
                        reason_selection_requested_info = 'Requested Info: '+$('#reason_selection_requested_info').val();
                    }
                    

                    if($('#Other_reason').val()==' '){
                       
                        $('#Other_reason').css('border','1px solid red');
                    }else{
                     
                        type="update_status_info_needed";
                        $.ajax({
                            url:"../inc/functions.php",
                                     method:"post",
                            data:{ 
                                select_status:select_status,
                                reason_selection_requested_info:reason_selection_requested_info,
                                fundraiser_id:fundraiser_id,
                                type:type
                            },
                            success:function(data){
                                 if(data==1){
                                    $('#success_message_').show();
                                    setTimeout(function(){
                                        window.location='';
                                    },3000);
                                    
                                }
                            }
                        });
                    }
                }
                
            if(select_status=='Under Review'){
                type="update_status_Under_review";
                $.ajax({
                    url:"../inc/functions.php",
                    method:"post",
                    data:{ 
                        select_status:select_status,
                        fundraiser_id:fundraiser_id,
                        type:type
                    },
                    success:function(data){
                         if(data==1){
                            $('#success_message_').show();
                            setTimeout(function(){
                                window.location='';
                            },3000);
                            
                        }
                    }
                });
            }
            if(select_status!='Info Needed' && select_status!='Rejected' && select_status!='Under Review'){
                type="update_status_info_General";
                $.ajax({
                    url:"../inc/functions.php",
                    method:"post",
                    data:{ 
                        select_status:select_status,
                        fundraiser_id:fundraiser_id,
                        type:type
                    },
                    success:function(data){
                         if(data==1){
                            $('#success_message_').show();
                            setTimeout(function(){
                                window.location='';
                            },3000);
                            
                        }
                    }
                });
            }
            }
          
        })
        $(document).ready(function(){
          $('.update_specialist_btn').on('click',function(e){
             e.preventDefault();
            var modal_id = $(this).data('modal_id');
            var s_specialist = $('#s_specialist_'+modal_id).val();
            if(s_specialist==0){
                $('#s_specialist_'+modal_id).css('border','1px solid red');
            }else{
                $('#s_specialist_'+modal_id).css('border','1px solid green');
                var type="assign_fund_raiser";
                  $.ajax({
                    url:"../inc/functions.php",
                    method:"post",
                    data:{
                        s_specialist:s_specialist,
                        modal_id:modal_id,
                        type:type
                    },
                    success:function(data){
                       if(data==1){
                           window.location='';
                       }else{
                           alert('Something went wrong!');
                             window.location='';
                       }
                    }
                })
            }
          });
            $('.reject_btn').on('click',function(e){
                e.preventDefault();
                var fundrais_id = $(this).data('fundrais_id');
                var resion =$('#Reason_'+fundrais_id).val();
                var type="reject_the_application";
                if(resion){
                    $.ajax({
                        url:"../inc/functions.php",
                        method:"post",
                        data:{
                            fundrais_id:fundrais_id,
                            resion:resion,
                            type:type
                        },
                        success:function(data){
                           if(data==1){
                               window.location='';
                           }else{
                               alert('Something went wrong!');
                                 window.location='';
                           }
                        }
                    })
                }else{
                    $('#Reason_'+fundrais_id).css('border',"1px solid red")
                }
            })
        })
    </script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
      <?php
          if(isset($_GET['print']) && $_GET['print']==true){
              ?>
                <script>
                    window.onload = function() {
                        // Get the HTML content from the div with id 'review_application'
                        var content = document.getElementById('review_application');
                    
                        // Configure the PDF settings
                        var options = {
                            filename: 'review_application.pdf',
                            margin: 10,
                            image: { type: 'jpeg', quality: 0.98 },
                            html2canvas: { scale: 2 },
                            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
                        };
                    
                        // Generate and auto-download the PDF
                        html2pdf()
                            .from(content)
                            .set(options)
                            .save();
                            window.location='index.php';
                    };
                </script>
              <?php
          }
    ?>
    <script>
        // document.getElementById('review_application_btn').addEventListener('click', function() {
        //     // Get the HTML content from the div with id 'review_application'
        //     var content = document.getElementById('review_application');
        
        //     // Configure the PDF settings (optional)
        //     var options = {
        //         filename: 'review_application.pdf', // Specify the file name
        //         margin: 10, // Set margin around the content
        //         image: { type: 'jpeg', quality: 0.98 }, // Image quality setting
        //         html2canvas: { scale: 2 }, // Scale the canvas for higher resolution
        //         jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' } // PDF format and orientation
        //     };
        
        //     // Generate the PDF using html2pdf.js
        //     html2pdf()
        //         .from(content) // Content to be converted to PDF
        //         .set(options)  // Apply the options
        //         .save();       // Automatically download the generated PDF
        // });

        document.addEventListener('DOMContentLoaded', function () {

            var btn = document.getElementById('review_application_btn');
            var content = document.getElementById('review_application');

            if (!btn || !content) {
                console.error('Button ya content element nahi mila');
                return;
            }

            btn.addEventListener('click', function () {

                var options = {
                    filename: 'review_application.pdf',
                    margin: 10,
                    image: { type: 'jpeg', quality: 0.98 },
                    html2canvas: { scale: 2, useCORS: true },
                    jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
                };

                html2pdf()
                    .from(content)
                    .set(options)
                    .save();
            });

        });


        $(document).ready(function(){
            $('#fundraiserDetailsModal').on('shown.bs.modal', function () {
                $('#organization').select2({
                    placeholder: 'Select Organizations',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $('#fundraiserDetailsModal')
                });
            });                
            
            $('.reject_btn').on('click',function(e){
                e.preventDefault();
                var fundrais_id = $(this).data('fundrais_id');
                var resion =$('#Reason_'+fundrais_id).val();
                var reason_selection_requested_info=$('#reason_selection_requested_info').val();
                 var reason_selection=$('#reason_selection').val();
                var type="reject_the_application";
                    if(reason_selection!='0'){
                        if(reason_selection_requested_info!='0'){
                            if(resion){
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
                                           window.location='';
                                       }else{
                                           alert('Something went wrong!');
                                             window.location='';
                                       }
                                    }
                                })
                            }else{
                                $('#Reason_'+fundrais_id).css('border',"1px solid red")
                            }
                       }else{
                            $('#reason_selection_requested_info').css('border',"1px solid red")
                        }
                    }else{
                        $('#reason_selection').css('border',"1px solid red")
                    }
            })
        })
    </script>
    <script>
        $(function(){
        
            // Example values — replace with dynamic ones as needed
            const fundraiseId = <?php echo $_GET['id']; ?>; // Change to current fundraiser ID
            const senderId = <?php echo $_SESSION['user']['id']; ?>;  // Logged-in user/admin ID
            const senderType = 'admin'; // 'user' or 'admin'
            const senderName = '<?php echo $specialist_name; ?>';  // 👈 This will be dynamic for admin
        
        
            // Function to load all messages
            function loadMessages() {
                $.ajax({
                    url: '../user/chat_handler.php',
                    type: 'GET',
                    data: {
                        action: 'fetch',
                        fundraise_id: fundraiseId
                    },
                    dataType: 'json',
                    success: function(data) {
                        
                        const chatBox = $('#all_chat_box');
                        chatBox.empty();
                        data.forEach(function(msg) {
                            const className = msg.sender_type === 'admin' ? 'admin' : 'user';
                        const senderLabel = msg.sender_name || (msg.sender_type === 'admin' ? 'Admin' : 'Fundraiser');
        
                        chatBox.append(`
                            <div class="msg ${className}">
                                <strong>${senderLabel}:</strong> ${msg.message}
                                <br><small>${msg.msg_date} ${msg.msg_time}</small>
                            </div>
                        `);
        
                        });
                        chatBox.scrollTop(chatBox[0].scrollHeight);
                    }
                });
            }
        
            // Load messages initially and every 3 seconds
            loadMessages();
            setInterval(loadMessages, 3000);
        
            // Form submit handler
            $('#chat_form_client').on('submit', function(e){
                e.preventDefault();
        
                const message = $('#chat_area_field').val().trim();
                const file = $('#Attach_file')[0].files[0];
        
                if (!message && !file) return; // Ignore empty form
        
                const formData = new FormData();
                formData.append('action', 'send');
                formData.append('fundraise_id', fundraiseId);
                formData.append('sender_type', senderType);
                formData.append('sender_id', senderId);
                formData.append('message', message);
                formData.append('sender_name', senderName);
                if (file) {
                    formData.append('Attach_file', file);
                }
        
                $.ajax({
                    url: '../user/chat_handler.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response){
                        $('#chat_area_field').val('');
                        $('#Attach_file').val('');
                        loadMessages();
                    }
                });
            });
        });

</script>
    </body>
</html>