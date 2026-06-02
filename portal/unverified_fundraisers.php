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
                if (userHasPermission($userId, 'View Fundraisers', $conn)){
                  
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Completed Fundraisers</a></li>
                        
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
        
                                        <h1 class="mt-0 header-title bold">Completed Fundraisers</h1>
                                     <table class="table table-hover mb-0" id="datatable-buttons">
                                                <thead class="thead-light">
                                                    <tr>
                                                           <th class="border-top-0">Application</th>
                                                        <th class="border-top-0">Fundraising For</th>
                                                        <th class="border-top-0">Target</th>     
                                                        <th class="border-top-0">Raised</th>
                                                        <th class="border-top-0">Covered %</th>
                                                        <th class="border-top-0">Location</th>
                                                        <th class="border-top-0">Start</th>
                                                        <th class="border-top-0">End</th>
                                                        <th class="border-top-0">Submited By</th>
                                                        <th class="border-top-0">Specialist</th>
                                                        <th class="border-top-0">Action</th>
                                                    </tr><!--end tr-->
                                                </thead>
                                                <tbody>
                                                    <?php
                                                   if(userHasRole($userId,'Specialist',$conn)){
                                                            $Q="SELECT * FROM `fund_raise_applications` where (`status`='2' or `status`='6' or `status`='5') and IsPaid !='1' and specialist='".$_SESSION['user']['id']."' order by `id` desc "; 
                                                    }else{
                                                        $Q="SELECT * FROM `fund_raise_applications` where (`status`='2' or `status`='6' or `status`='5') and IsPaid !='1' order by `id` desc "; 
                                                    }

                                                         
                                                  
                                  
                                                    $re=mysqli_query($conn,$Q);
                                                    if(mysqli_num_rows($re)>0){
                                                        while($row=mysqli_fetch_assoc($re)){
                                                            $QWERTY = $conn->prepare(
                                                            'SELECT SUM(donated_amount) AS total_fundraiser_donated_amount FROM donations WHERE fundraiser_id = ?');
                                                            $QWERTY->bind_param('i', $row['id']);
                                                            $QWERTY->execute();
                                                            $result = $QWERTY->get_result();
                                                            $donationData = $result->fetch_assoc();
                                                            $nd= $donationData['total_fundraiser_donated_amount'] ?? 0;
                                             
                                                            if($nd>=$row['target_amount']){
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
                                                                            <?php echo "$" . number_format($row['target_amount']); ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php 
                                                                                $QWERTY = $conn->prepare(
                                                                                    'SELECT SUM(donated_amount) AS total_fundraiser_donated_amount FROM donations WHERE fundraiser_id = ?'
                                                                                );
                                                                                $QWERTY->bind_param('i', $row['id']);
                                                                                $QWERTY->execute();
                                                                                $result = $QWERTY->get_result();
                                                                                $donationData = $result->fetch_assoc();
                                                                                $nd = $donationData['total_fundraiser_donated_amount'] ?? 0;
                                                                                echo "$" . number_format($nd);
                                                                            ?>
                                                                        </td>
                                                                
                                                                    
                                                                        <td>
                                                                            <?php 
                                                                                $target = floatval($row['target_amount']);
                                                                                $percent = ($target > 0) ? ($nd / $target * 100) : 0;
                                                                                echo number_format($percent, 2) . "%";
                                                                            ?>
                                                                        </td>

                                                                        <td><?php echo $row['state'].' - '.$row['zip']; ?></td>
                                                                        <td><?php
                                                                            $formattedDate = date('m/d/Y', strtotime($row['createDate']));
                                                                            echo $formattedDate;?>
                                                                        </td>  
                                                                        <td><?php
                                                                            $formattedDate = date('m/d/Y', strtotime($row['PaidDate']));
                                                                            echo $formattedDate;?>
                                                                        </td> 
                                                                        <td><?php
                                                                            $Qr="SELECT * FROM Users where id='".$row['user_id']."'";
                                                                            $rer=mysqli_query($conn,$Qr);
                                                                            $rowsr=mysqli_fetch_assoc($rer);
                                                                            echo $rowsr['fname']." ".$rowsr['lname'];?>
                                                                        </td>
                                                                        <td><?php
                                                                            $Qr="SELECT * FROM Users where id='".$row['specialist']."'";
                                                                            $rer=mysqli_query($conn,$Qr);
                                                                            $rowsr=mysqli_fetch_assoc($rer);
                                                                            echo $rowsr['fname']." ".$rowsr['lname']." (ID: ".$rowsr['id'].")";?>
                                                                        </td>
                                                                        <td>
                                                                            <div class="d-flex align-items-cetner" style="gap:10px;">
                                                                                <a href="view_fund_raiser.php?id=<?php echo $row['id']; ?>"  class="btn btn-warning Confirmed_to_pay" data-fid="<?php echo $row['id']; ?>" data-toggle="tooltip" data-placement="top" title="Payment Confirmed">
                                                                                <i class="fa fa-money-bill text-white"></i>
                                                                                </a>

                                                                                <a href="view_fund_raiser.php?id=<?php echo $row['id']; ?>"  class="btn btn-success Confirmed_to_goLive" data-fid="<?php echo $row['id']; ?>" data-toggle="tooltip" data-placement="top" title="Go Live">
                                                                                    <i class="fa fa-upload text-white"></i>
                                                                                </a>

                                                                                <?php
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
                                                                                ?>
                                                                            </div>
                                                                        </td>
                                                                    </tr> 
                                                            
                                                                <?php
                                                                    } else {
                                                                    if($row['status']=='6' || $row['status']=='5'){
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
                                                                        <?php echo "$" . number_format($row['target_amount']); ?>
                                                                    </td>
                                                                    <td>
                                                                        <?php 
                                                                            $QWERTY = $conn->prepare(
                                                                                'SELECT SUM(donated_amount) AS total_fundraiser_donated_amount FROM donations WHERE fundraiser_id = ?'
                                                                            );
                                                                            $QWERTY->bind_param('i', $row['id']);
                                                                            $QWERTY->execute();
                                                                            $result = $QWERTY->get_result();
                                                                            $donationData = $result->fetch_assoc();
                                                                            $nd = $donationData['total_fundraiser_donated_amount'] ?? 0;
                                                                            echo "$" . number_format($nd);
                                                                        ?>
                                                                    </td>

                                                                    <td>
                                                                        <?php 
                                                                            $target = floatval($row['target_amount']);
                                                                            $percent = ($target > 0) ? ($nd / $target * 100) : 0;
                                                                            echo number_format($percent, 2) . "%";
                                                                        ?>
                                                                    </td>

                                                                    <td><?php echo $row['state'].' - '.$row['zip']; ?></td>
                                                                    <td><?php
                                                                        $formattedDate = date('m/d/Y', strtotime($row['createDate']));
                                                                        echo $formattedDate;?>
                                                                    </td>  
                                                                        <td><?php
                                                                        $formattedDate = date('m/d/Y', strtotime($row['PaidDate']));
                                                                        echo $formattedDate;?>
                                                                    </td> 
                                                                    <td><?php
                                                                        $Qr="SELECT * FROM Users where id='".$row['user_id']."'";
                                                                        $rer=mysqli_query($conn,$Qr);
                                                                        $rowsr=mysqli_fetch_assoc($rer);
                                                                        echo $rowsr['fname']." ".$rowsr['lname'];?>
                                                                    </td>
                                                                    <td><?php
                                                                        $Qr="SELECT * FROM Users where id='".$row['specialist']."'";
                                                                        $rer=mysqli_query($conn,$Qr);
                                                                        $rowsr=mysqli_fetch_assoc($rer);
                                                                        echo $rowsr['fname']." ".$rowsr['lname']." (ID: ".$rowsr['id'].")";?>
                                                                    </td>
                                                                    
                                                                    <td>
                                                                        <div class="d-flex align-items=center" style="gap:10px;">
                                                                            <?php
                                                                                /*  href="update_status.php?id=<?php echo $row['id']; ?>&table=fund_raise_applications&column=status&status=3"*/
                                                                                if (userHasPermission($userId, 'Update Fundraiser Status', $conn)){
                                                                            ?>
                                                                            <a href="#" class="btn btn-dark waves-effect waves-light update_fundraiser_status" data-fundraiser_id="<?php echo $row['id']; ?>" data-toggle="tooltip" data-placement="top" title="Update Fundraiser Status">
                                                                                <i class="mdi mdi-pan-right text-white"></i>
                                                                            </a>
                                                                            <?php
                                                                                }else{
                                                                            ?>
                                                                                <a  class="btn btn-dark" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop">
                                                                                    <i class="mdi mdi-pan-right text-white"></i>
                                                                                </a>
                                                                            
                                                                            <?php
                                                                                }
                                                                            ?>
                                                                            <a href="view_fund_raiser.php?id=<?php echo $row['id']; ?>" class="btn btn-warning Confirmed_to_pay" data-fid="<?php echo $row['id']; ?>" data-toggle="tooltip" data-placement="top" title="Payment Confirmed">
                                                                                <i class="fa fa-money-bill text-white"></i>
                                                                            </a>
                                                                            <?php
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
                                                                            ?>
                                                                            <a href="view_fund_raiser.php?id=<?php echo $row['id']; ?>"  class="btn btn-success Confirmed_to_goLive" data-fid="<?php echo $row['id']; ?>" data-toggle="tooltip" data-placement="top" title="Go Live">
                                                                                <i class="fa fa-upload text-white"></i>
                                                                            </a>
                                                                        </div>
                                                                    
                                                                    </td>
                                                                </tr>   
                                                                
                                                                <?php
                                                                    }
                                                            }
                                                        }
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
                                <option selected="" disabled="">--Select Status---</option>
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
                   
                    if($('#reason_selection_requested_info').val()=='Other'){
                       var reason_selection_requested_info = 'Requested Info: '+$('#Other_reason').val();
                    }else{
                       var reason_selection_requested_info = 'Requested Info: '+$('#reason_selection_requested_info').val()+' ~ '+$('#Other_reason').val();
                    }
                    

                    if($('#Other_reason').val()==''){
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
    <script>

$(document).ready(function () {
  $(document).on('click', '.Confirmed_to_pay', function (e) {
    e.preventDefault();

    const $btn = $(this);
    const fundraiser_id = $btn.data('fid');
    const type = "change_paed_status";
    const selectedValue = '1';

    if (!confirm("Mark as confirmed to pay?")) return; // <-- confirm first

    $btn.prop('disabled', true);

    $.ajax({
      url: '../inc/functions.php',
      method: 'POST',
      data: { fundraiser_id, type, selectedValue },
      success: function () {
        location.reload();
      },
      error: function () {
        alert('Failed to update. Try again.');
        $btn.prop('disabled', false);
      }
    });
  });

  $(document).on('click', '.Confirmed_to_goLive', function (e) {
    e.preventDefault();

    const $btn = $(this);
    const fundraiser_id = $btn.data('fid');
    const type = "fundraise_goLive";
    const selectedValue = 1;

    if (!confirm("Are you sure you want to publish this fundraiser?")) return;

    $btn.prop('disabled', true).text('Publishing...');

    $.ajax({
        url: '../inc/functions.php',
        method: 'POST',
        data: { fundraiser_id, type, selectedValue },
        dataType: 'json',
        success: function (response) {
            console.log(response);
            
            if(response.status === 'success') {
                alert(response.message);
                location.reload();
            } else {
                alert(response.message);
                $btn.prop('disabled', false).text('Go Live');
            }
        },
        error: function (xhr, status, error) {
            console.error('Error:', error);
            alert('Failed to update. Try again.');
            $btn.prop('disabled', false).text('Go Live');
        }
    });
});

});

    </script>
    <script>
        $(document).ready(function(){
          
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