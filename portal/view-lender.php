<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Evergrace</title>
        <?php include('inc/links.php') ?>

        <style>
            .lender-card {
                background: #fff;
                border: 1px solid #e0e6ed;
                border-radius: 12px;
                box-shadow: 0 6px 16px rgba(0,0,0,0.08);
                padding: 30px;
                transition: all 0.3s ease-in-out;
            }
        
            .lender-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 24px rgba(0,0,0,0.12);
            }
        
            .lender-card h4 {
                font-weight: 700;
                color: #333;
                margin-bottom: 25px;
            }
        
            .lender-info-row {
                margin-bottom: 15px;
                display: flex;
                align-items: center;
            }
        
            .lender-info-label {
                flex: 0 0 160px;
                font-weight: 600;
                color: #555;
            }
        
            .lender-info-value {
                flex: 1;
                color: #222;
            }
        
            .lender-icon {
                width: 20px;
                margin-right: 8px;
                color: #007bff;
            }
        
            .action-buttons {
                margin-top: 30px;
            }
        
            .action-buttons .btn i {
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
                        <h5 class="text-light"><?php echo $_SESSION['user']['fname']." ".$_SESSION['user']['lname']; ?></h5>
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Lenders</a></li>
                        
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
                                     <div class="lender-card">
                                        <?php 
                                            $id = $_GET['id'];
                                            $Q = $conn->prepare("SELECT * FROM company_verifications WHERE id = ?");
                                            $Q->bind_param('i', $id);
                                            $Q->execute();
                                            $result = $Q->get_result();
                                            $details = $result->fetch_assoc();
                                
                                            if ($details) {
                                        ?>
                                
                                        <h4><i class="bi bi-building"></i> Lender Details</h4>
                                
                                        <div class="lender-info-row">
                                            <div class="lender-info-label"><i class="bi bi-bank lender-icon"></i>Company Name:</div>
                                            <div class="lender-info-value"><?= htmlspecialchars($details['company_name']) ?></div>
                                        </div>
                                
                                        <div class="lender-info-row">
                                            <div class="lender-info-label"><i class="bi bi-geo-alt lender-icon"></i>Address:</div>
                                            <div class="lender-info-value"><?= htmlspecialchars($details['address']) ?></div>
                                        </div>
                                
                                        <div class="lender-info-row">
                                            <div class="lender-info-label"><i class="bi bi-telephone lender-icon"></i>Phone:</div>
                                            <div class="lender-info-value"><?= htmlspecialchars($details['phone']) ?></div>
                                        </div>
                                
                                        <div class="lender-info-row">
                                            <div class="lender-info-label"><i class="bi bi-envelope lender-icon"></i>Email:</div>
                                            <div class="lender-info-value"><?= htmlspecialchars($details['email']) ?></div>
                                        </div>
                                
                                        <div class="lender-info-row">
                                            <div class="lender-info-label"><i class="bi bi-person-badge lender-icon"></i>Added By:</div>
                                            <div class="lender-info-value"><?= htmlspecialchars($details['added_by']) ?></div>
                                        </div>
                                
                                        <div class="lender-info-row">
                                            <div class="lender-info-label"><i class="bi bi-tags lender-icon"></i>Lender Type:</div>
                                            <div class="lender-info-value"><?= htmlspecialchars($details['Lender_Type']) ?></div>
                                        </div>
                                
                                        <div class="lender-info-row">
                                            <div class="lender-info-label"><i class="bi bi-layers lender-icon"></i>Lender Focus:</div>
                                            <div class="lender-info-value"><?= htmlspecialchars($details['Lender_Focus']) ?></div>
                                        </div>
                                        
                                         <div class="lender-info-row">
                                            <div class="lender-info-label"><i class="bi bi-layers lender-icon"></i>Notes:</div>
                                            <div class="lender-info-value"><?= htmlspecialchars($details['note']) ?></div>
                                        </div>
                                        <!-- Action Buttons -->
                                        <div class="action-buttons d-flex gap-3 flex-wrap" style="gap:10px;">
                                            <a href="lenders.php?id=<?php echo $id ?>"  class="btn btn-primary waves-effect waves-light delete_user"  data-toggle="tooltip" data-placement="top" title="edit lenders">
                                                <i class="fa fa-pencil-alt"></i> Edit
                                            </a>
                                            <a  href="delete.php?table=company_verifications&page=lenders&id=<?php echo $id ?>"  onclick="return confirm('Are you sure you want to delete this lender?');" class="btn btn-danger waves-effect waves-light delete_user"  data-toggle="tooltip" data-placement="top" title="Delete lenders">
                                                <i class="fa fa-trash"></i> Delete
                                            </a>
                                            <a href="lenders.php" class="btn btn-secondary">
                                                <i class="fa fa-arrow-left"></i> Back
                                            </a>
                                        </div>
                                
                                        <?php } else { ?>
                                            <div class="alert alert-warning">No lender found for this ID.</div>
                                        <?php } ?>
                                
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                   <?php include('inc/footer.php') ?>
                </div>
                <!-- end page content -->
            </div>
            <!--end page-wrapper-inner -->
        </div>
        <!-- end page-wrapper -->
    <?php include('inc/footer_links.php') ?>

    </body>
</html>