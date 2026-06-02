<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Evergrace</title>
        <?php include('inc/links.php') ?>
        <?php
             if(userHasRole($userId,'User',$conn)){
               
            }else{
                if (userHasPermission($userId, 'View Team', $conn) ){
                  
                }else{
                    echo "<script> window.location='index.php'; </script>";
                }
            }
        ?>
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Users</a></li>
                        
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
        
                                        <h3 class="mt-0  bold">Assigned Fundraisers <b>( Specialist : <?php 
                                            $QSQL=$conn->prepare("SELECT * FROM Users where id = ?");
                                            $QSQL->bind_param('i',$_GET['id']);
                                             $QSQL->execute();
                                            $res = $QSQL->get_result();
                                            $specialist = $res->fetch_assoc();
                                            echo $specialist['fname'].' '.$specialist['lname'];
                                        ?> )</b></h3>
                                        
                                        <div class="row">
                                          <div class="col-lg-3">
                                                <div class="card">
                                                    <div class="card-body mb-0 p-2">
                                                        <div class="">
                                                            <div class="row">                                            
                                                                <div class="col-12 align-self-center">
                                                                    <div class="text-center">
  
                                                                        <h4 class="mt-0 header-title text-center">   
                                                                            <?php
                                                                                echo "Live Fundraisers ";
                                                                            ?>
                                                                        </h4>
                                                                        <div class="icon-info my-3">
                                                                                 <i class="dripicons-user bg-soft-success"></i>
                                                                        </div>
                                                                        <h2 class="mt-0 font-weight-bold text-dark"> 
                                                                        <?php 
            
                                                                             $Q="SELECT count(*) as total_users FROM fund_raise_applications where specialist='".$_GET['id']."' and status = 1";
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
                                            <div class="col-lg-3">
                                                <div class="card">
                                                    <div class="card-body mb-0 p-2">
                                                        <div class="">
                                                            <div class="row">                                            
                                                                <div class="col-12 align-self-center">
                                                                    <div class="text-center">
  
                                                                        <h4 class="mt-0 header-title text-center">   
                                                                            <?php
                                                                                echo "Approved Fundraisers";
                                                                            ?>
                                                                        </h4>
                                                                        <div class="icon-info my-3">
                                                                                 <i class="dripicons-checkmark bg-soft-primary"></i>
                                                                        </div>
                                                                        <h2 class="mt-0 font-weight-bold text-dark"> 
                                                                        <?php 
            
                                                                            $Q="SELECT count(*) as total_users FROM fund_raise_applications where specialist='".$_GET['id']."' and status='2'";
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
                                            <div class="col-lg-3">
                                                <div class="card">
                                                    <div class="card-body mb-0 p-2">
                                                        <div class="">
                                                            <div class="row">                                            
                                                                <div class="col-12 align-self-center">
                                                                    <div class="text-center">
  
                                                                        <h4 class="mt-0 header-title text-center">   
                                                                            <?php
                                                                                echo "Rejected Fundraisers";
                                                                            ?>
                                                                        </h4>
                                                                        <div class="icon-info my-3">
                                                                                 <i class="fas fa-ban bg-soft-danger"></i>
                                                                        </div>
                                                                        <h2 class="mt-0 font-weight-bold text-dark"> 
                                                                        <?php 
            
                                                                            $Q="SELECT count(*) as total_users FROM fund_raise_applications where specialist='".$_GET['id']."' and status='3' and reason like '%Rejected:%'";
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
                                            
                                            <div class="col-lg-3">
                                                <div class="card">
                                                    <div class="card-body mb-0 p-2">
                                                        <div class="">
                                                            <div class="row">                                            
                                                                <div class="col-12 align-self-center">
                                                                    <div class="text-center">
  
                                                                        <h4 class="mt-0 header-title text-center">   
                                                                            <?php
                                                                                echo "Requested Info Fundraisers";
                                                                            ?>
                                                                        </h4>
                                                                        <div class="icon-info my-3">
                                                                                 <i class="mdi mdi-help-rhombus bg-soft-warning"></i>
                                                                        </div>
                                                                        <h2 class="mt-0 font-weight-bold text-dark"> 
                                                                        <?php 
            
                                                                            $Q="SELECT count(*) as total_users FROM fund_raise_applications where specialist='".$_GET['id']."' and status='3' and reason like '%Requested Info:%'";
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
                                        </div>
                                        <div class="row">
                                            <div class="col-12 text-right mb-3">
                                                <div class="dropdown">
                                                  <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1" data-toggle="dropdown" aria-expanded="false">
                                                    View By
                                                  </button>
                                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                                    <li><a class="dropdown-item" href="?id=<?php echo $_GET['id'] ?>&type=live">Live</a></li>
                                                    <li><a class="dropdown-item" href="?id=<?php echo $_GET['id'] ?>&type=month">This Month</a></li>
                                                    <li><a class="dropdown-item" href="?id=<?php echo $_GET['id'] ?>&type=year">This Year</a></li>
                                                    <li><a class="dropdown-item" href="?id=<?php echo $_GET['id'] ?>&type=total">Total</a></li>
                                                  </ul>
                                                </div>
                                            </div>
                                        </div>
                                     <table class="table table-hover mb-0" id="datatable-buttons">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th class="border-top-0">Application</th>
                                                        <th class="border-top-0">Fundraising For</th>
                                                       

                                                        <th class="border-top-0">Target</th>                                    
                                                        <th class="border-top-0">Location</th>
                                                        <th class="border-top-0">date</th>
                                                        <th class="border-top-0">Specialist</th>
                                                        <!--<th class="border-top-0">Status</th>-->
                                                        <th class="border-top-0">Action</th>
                                                    </tr><!--end tr-->
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    if(isset($_GET['type']) && $_GET['type']=='live'){
                                                         $Q="SELECT * FROM `fund_raise_applications` where specialist='".$_GET['id']."' and status = '1' order by `id` desc "; 
                                                    }
                                                  if (isset($_GET['type']) && $_GET['type'] == 'month') {
                                                    $Q = "SELECT * FROM `fund_raise_applications` 
                                                          WHERE specialist = '" . $_GET['id'] . "' 
                                                     
                                                          AND MONTH(createDate) = MONTH(CURRENT_DATE()) 
                                                          AND YEAR(createDate) = YEAR(CURRENT_DATE())
                                                          ORDER BY `id` DESC";
                                                }
                                          if (isset($_GET['type']) && $_GET['type'] == 'year') {
                                                 $Q = "SELECT * FROM `fund_raise_applications` 
                                                      WHERE specialist = '" . $_GET['id'] . "' 
                                                      
                                                      AND YEAR(createDate) = YEAR(CURRENT_DATE())
                                                      ORDER BY `id` DESC";
                                            }
                                             if (isset($_GET['type']) && $_GET['type'] == 'total') {
                                                $Q="SELECT * FROM `fund_raise_applications` where specialist='".$_GET['id']."' order by `id` desc "; 
                                            }
                                                if(!isset($_GET)){
                                                    $Q="SELECT * FROM `fund_raise_applications` where specialist='".$_GET['id']."' order by `id` desc "; 
                                                }
                                                                                                    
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
                                                                        <?php echo "$".$row['target_amount']; ?>
                                                                    </td>
                                                                    <td><?php echo $row['state'].' - '.$row['zip']; ?></td>
                                                                    <td><?php
                                                                            $formattedDate = date('m/d/Y', strtotime($row['createDate']));
                                                                            echo $formattedDate;
                                                                        ?></td>  
                                                                    <td><?php
                                                                    $Qr="SELECT * FROM Users where id='".$row['specialist']."'";
                                                                    $rer=mysqli_query($conn,$Qr);
                                                                    $rowsr=mysqli_fetch_assoc($rer);
                                                                    echo $rowsr['fname']." ".$rowsr['lname']." (ID: ".$rowsr['id'].")";
                                                                    
                                                                    ?></td>
                                                                    <!--td><?php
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
                                                                    ?></td-->
                                                                        <td>
                                                                                <?php
                                                                               /*  href="update_status.php?id=<?php echo $row['id']; ?>&table=fund_raise_applications&column=status&status=3"*/
                                                                                if (userHasPermission($userId, 'View Fundraiser Details', $conn)){
                                                                                  ?>
                                                                                    <a href="view_fund_raiser.php?id=<?php echo $row['id']; ?>" class="btn btn-primary waves-effect waves-light" data-toggle="tooltip" data-placement="top" title="View Fundraisers Details">
                                                                                        <i class="mdi mdi-eye-circle text-white"></i>
                                                                                    </a>
                                                                                  <?php
                                                                                }else{
                                                                                      ?>
                                                                                                <a href="#" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop">
                                                                                       <i class="fa fa-eye text-white"></i>
                                                                                    </a>
                                                                                   
                                                                                  <?php
                                                                                }
                                                                         
                                                                                if(userHasPermission($userId, 'Accept Fundraise Review Request', $conn)){
                                                                                   ?>
                                                                                         <a href="update_status.php?id=<?php echo $row['id']; ?>&table=fund_raise_applications&column=Is_Accept&status=1&page=need-review-fundraisers" class="btn btn-dark waves-effect waves-light" data-toggle="tooltip" data-placement="top" title="Accept Fundraiser">
                                                                                                    <i class="mdi mdi-check-network-outline text-white"></i>
                                                                                                </a>  
                                                           
                                                                                   <?php
                                                                                }else{
                                                                                    ?>
                                                                                    
                                                                                        <a style="cursor:no-drop;opacity:0.6;" class="btn btn-dark waves-effect waves-light" data-toggle="tooltip" data-placement="top" title="Manager Access Only.">
                                                                                                    <i class="mdi mdi-check-network-outline text-white"></i>
                                                                                                </a>  
                                                                                    <?php
                                                                                }
                                                                                ?>
                                                                        </td>
                                                                </tr>   <!--end tr-->
                                                            
                                                            <?php
                                                        }
                                                    }else{
                                                        ?>
                                                            <tr>
                                                                <td colspan="7" style="text-align:center;">No Record Available</td>
                                                            </tr>
                                                        <?php
                                                    }
                                            
                                                    ?>
                                               
                                                 
                                                                                          
                                                </tbody>
                                            </table> <!--end table-->     
        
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
    <!-- Modal -->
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
                                <option selected disabled>--Select Status---</option>
                                <option value="Approved">Approved</option>
                                <option value="Rejected">Rejected</option>
                                <option value="Info Needed">Info Needed</option>
                                <option value="Under Medical Verification">Send to Medical Verification</option>
                                <option value="Under Living Exapnses Verification">Send to Living Exapnses Verification</option>
                                <option value="Under Memorial Verification">Memorial Verification</option>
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
    <script>
   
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
            if(select_status==null){
                $('#select_status').css('border','1px solid red');
            }else{
                if(select_status=='Rejected'){
                   var reason_selection = $('#reason_selection').val();
                   if(reason_selection==null){
                        $('#reason_selection').css('border','1px solid red');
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
                   
                    var reason_selection_requested_info = $('#reason_selection_requested_info').val();
                     alert(reason_selection_requested_info);
                    if(reason_selection_requested_info==null){
                        $('#reason_selection_requested_info').css('border','1px solid red');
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
            }
            if(select_status!='Info Needed' && select_status!='Rejected'){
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
    </body>
</html>