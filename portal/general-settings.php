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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">General Settings</a></li>
                        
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
        
                                        <h1 class="mt-0 header-title bold">General Settings</h1>
                                              <?php
                                            if(isset($_POST['submit_general_settings'])){
                                         
                                                $Q="SELECT * FROM payment_gateways WHERE gateway_name='paypal' limit 1";
                                                $re=mysqli_query($conn,$Q);
                                                if(mysqli_num_rows($re)>0){
                                                    $row=mysqli_fetch_assoc($re);
                                                    $QN="UPDATE `payment_gateways` SET `gateway_name`='paypal',
                                                    `mode`='".$_POST['paypal_modes']."',
                                                    `public_key`='".$_POST['paypal_live_public']."',
                                                    `secret_key`='".$_POST['paypal_live_secret']."',
                                                    `t_pk`='".$_POST['paypal_test_public']."',
                                                    `t_sk`='".$_POST['paypal_test_secret']."'
                                                    WHERE `id`='".$row['id']."'";
                                                    mysqli_query($conn,$QN);
                                                }else{
                                                    $QN="INSERT INTO `payment_gateways`(`gateway_name`, `mode`, `public_key`, `secret_key`,`t_pk`, `t_sk`) 
                                                    VALUES ('paypal','".$_POST['paypal_modes']."','".$_POST['paypal_live_public']."','".$_POST['paypal_live_secret']."','".$_POST['paypal_test_public']."','".$_POST['paypal_test_secret']."')";
                                                     mysqli_query($conn,$QN);
                                                }
                                                
                                                
                                                     $Q="SELECT * FROM payment_gateways WHERE gateway_name='stripe' limit 1";
                                                $re=mysqli_query($conn,$Q);
                                                if(mysqli_num_rows($re)>0){
                                                    $row=mysqli_fetch_assoc($re);
                                                    $QN="UPDATE `payment_gateways` SET `gateway_name`='stripe',
                                                    `mode`='".$_POST['stripe_modes']."',
                                                    `public_key`='".$_POST['stripe_live_public']."',
                                                    `secret_key`='".$_POST['stripe_live_secret']."',
                                                    `t_pk`='".$_POST['stripe_test_public']."',
                                                    `t_sk`='".$_POST['stripe_test_secret']."'
                                                    WHERE `id`='".$row['id']."'";
                                                    mysqli_query($conn,$QN);
                                                }else{
                                                    $QN="INSERT INTO `payment_gateways`(`gateway_name`, `mode`, `public_key`, `secret_key`,`t_pk`, `t_sk`) 
                                                    VALUES ('stripe','".$_POST['stripe_modes']."','".$_POST['stripe_live_public']."','".$_POST['stripe_live_secret']."','".$_POST['stripe_test_public']."','".$_POST['stripe_test_secret']."')";
                                                     mysqli_query($conn,$QN);
                                                }
                                                echo "<script> window.location=''; </script>";
                                            }
                                         
                                        ?>
                                           <!-- Minimal HTML Form -->
                                            <form action="" method="post">
                                                <h3 class="pb-2">PayPal Settings</h3><hr>
                                                <?php
                                                    
                                                $Q="SELECT * FROM payment_gateways WHERE gateway_name='paypal' limit 1";
                                                $re=mysqli_query($conn,$Q);
                                                if(mysqli_num_rows($re)>0){
                                                    $paypal_details=mysqli_fetch_assoc($re);
                                                }
                                                ?>
                                                   <?php
                                                    
                                                $Q="SELECT * FROM payment_gateways WHERE gateway_name='stripe' limit 1";
                                                $re=mysqli_query($conn,$Q);
                                                if(mysqli_num_rows($re)>0){
                                                    $stripe_details=mysqli_fetch_assoc($re);
                                                }
                                                ?>
                                                <label style="display:flex;align-items:center;gap:10px;"><input type="checkbox" name="paypal_modes" <?php if($paypal_details['mode']=='test'){ echo "checked"; } ?> value="test" >Enable Test Mode</label>
                                               
                                                <label>Client ID (test)</label>
                                                <input type="text" name="paypal_test_public" class="mb-3 form-control" value="<?php echo $paypal_details['t_pk'] ?>" placeholder="PayPal Test Public Key">
                                                <label>Client Secret (test)</label>
                                                <input type="text" name="paypal_test_secret" class="mb-3 form-control" value="<?php echo $paypal_details['t_sk'] ?>"  placeholder="PayPal Test Secret Key">
                                            
                                                <label>Public Key (live)</label>
                                                <input type="text" name="paypal_live_public" class="mb-3 form-control" value="<?php echo $paypal_details['public_key'] ?>" placeholder="PayPal Live Public Key">
                                                <label>Secret Key (live)</label>
                                                <input type="text" name="paypal_live_secret" class="mb-3 form-control" value="<?php echo $paypal_details['secret_key'] ?>" placeholder="PayPal Live Secret Key">
                                            
                                                <h3 class="pb-2">Stripe Settings</h3><hr>
                                                <label style="display:flex;align-items:center;gap:10px;"><input type="checkbox" name="stripe_modes"  <?php if($stripe_details['mode']=='test'){ echo "checked"; } ?> value="test">Enable Test Mode</label>
                                                <br>
                                                <label>Public Key (test)</label>
                                                <input type="text" name="stripe_test_public" class="mb-3 form-control" value="<?php echo $stripe_details['t_pk'] ?>" placeholder="Stripe Test Public Key">
                                                <label>Secret Key (test)</label>
                                                <input type="text" name="stripe_test_secret" class="mb-3 form-control" value="<?php echo $stripe_details['t_sk'] ?>" placeholder="Stripe Test Secret Key">
                                            
                                                 <label>Public Key (live)</label>
                                                <input type="text" name="stripe_live_public" class="mb-3 form-control" value="<?php echo $stripe_details['public_key'] ?>" placeholder="Stripe Live Public Key">
                                                <label>Secret Key (live)</label>
                                                <input type="text" name="stripe_live_secret" class="mb-3 form-control" value="<?php echo $stripe_details['secret_key'] ?>" placeholder="Stripe Live Secret Key">
                                            
                                                <button type="submit" name="submit_general_settings" class="btn btn-primary">Save Keys</button>
                                            </form>
                                        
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