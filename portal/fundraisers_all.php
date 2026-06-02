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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">All Fundraisers</a></li>
                        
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
                                    <h1 class="mt-0 header-title bold">Fundraisers</h1>
                                     <table class="table table-hover mb-0" id="datatable-buttons">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th class="border-top-0">Application</th>
                                                        <th class="border-top-0">Fundraising For</th>
                                                        <th class="border-top-0">Target</th>                                    
                                                        <th class="border-top-0">Location</th>
                                                        <th class="border-top-0">date</th>
                                                        <th class="border-top-0">Submitted By</th>
                                                        <th class="border-top-0">Status</th>
                                                        <th class="border-top-0">Action</th>
                                                    </tr><!--end tr-->
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    if(isset($_GET['type']) && $_GET['type']=='unasigned'){
                                                          $Q="SELECT * FROM `fund_raise_applications` where `specialist` IS NULL and status != '0'  and status != '4' and  status != '3' order by `createDate` desc "; 
                                                    }else{
                                                         $Q="SELECT * FROM `fund_raise_applications` where status != '0' and  status != '3' and status != '4' order by `createDate` desc"; 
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
                                                                        <span>$</span><?php echo number_format((float)$row['target_amount'], 0, '.', ','); ?>
                                                                    </td>
                                                                    <td><?php echo $row['state'].' - '.$row['zip']; ?></td>
                                                                    <td><?php
                                                                            $formattedDate = date('m/d/Y', strtotime($row['createDate']));
                                                                            echo $formattedDate;
                                                                        ?></td>  
                                                                    <td><?php
                                                                    $Qr="SELECT * FROM Users where id='".$row['user_id']."'";
                                                                    $rer=mysqli_query($conn,$Qr);
                                                                    $rowsr=mysqli_fetch_assoc($rer);
                                                                    echo $rowsr['fname']." ".$rowsr['lname'];
                                                                    
                                                                    ?></td>
                                                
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
                                                                               <?php
                                                                         if(userHasRole($userId,'User',$conn)){
                                                                                                 ?>
                                                                              <a href="view_fund_raiser.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="View Fundraisers Details">
                                                                                   <i class="fa fa-eye text-white"></i>
                                                                                </a>
                                                                                 <a href="update_status.php?id=<?php echo $row['id']; ?>&table=fund_raise_applications&column=status&status=4&page=fundraisers" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Cancel">
                                                                                   <i class="fa fa-ban text-white"></i>
                                                                                </a>
                                                                             
                                                                             <?php
                                                                        
                                                                              
                                                                                }else{
                                                                                       /*  href="update_status.php?id=<?php echo $row['id']; ?>&table=fund_raise_applications&column=status&status=3"*/
                                                                                        if (userHasPermission($userId, 'View Fundraiser Details', $conn)){
                                                                                          ?>
                                                                                            <a href="view_fund_raiser.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="View Fundraisers Details">
                                                                                                <i class="fa fa-eye text-white"></i>
                                                                                            </a>
                                                                                         
                                                                                          <?php
                                                                                        }else{
                                                                                            ?>
                                                                                            <a href="#" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop">
                                                                                               <i class="fa fa-eye text-white"></i>
                                                                                            </a>
                                                                                         
                                                                                          <?php
                                                                                        }
                                                                                    ?>
                                                                            <?php
                                                                               /*  href="update_status.php?id=<?php echo $row['id']; ?>&table=fund_raise_applications&column=status&status=3"*/
                                                                                            if (userHasPermission($userId, 'Update Fundraiser Status', $conn)){
                                                                                              ?>
                                                                                                <a href="#" class="btn btn-warning waves-effect waves-light update_fundraiser_status" data-fundraiser_id="<?php echo $row['id']; ?>" data-toggle="tooltip" data-placement="top" title="Update Fundraiser Status">
                                                                                                    <i class="mdi mdi-pan-right text-white"></i>
                                                                                                </a>
                                                                                              <?php
                                                                                            }else{
                                                                                                  ?>
                                                                                                            <a  class="btn btn-warning" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop">
                                                                                                   <i class="mdi mdi-pan-right text-white"></i>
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
                                                                            ?> 
                                                                       
                                                                            <?php 
                                                                      
                                                                       
                                                                        ?>                                                                   
                                                                      
                                                                    </td>
                                                                </tr>   <!--end tr-->
                                                            
                                                            <?php
                                                        }
                                                    }else{
                                                        ?>
                                                            <tr>
                                                                <td colspan="9" style="text-align:center;">No Record Available</td>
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
                                <option selected value='0'>--Select Status---</option>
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
        
                // $('#status_save_changes_btn').on('click',function(event){
                //     event.preventDefault();
                //     var select_status = $('#select_status').val();
                //     var fundraiser_id = $('#Fundraiser__ID___Hidden').val();
        
                //     if(select_status=='0'){
                //         $('#select_status').css('border','1px solid red');
                //     }else{
                //         if(select_status=='Rejected'){
                //               if($('#reason_selection').val()=='Other'){
                //                 var reason_selection = 'Rejected: '+$('#Other_reason').val();
                //           }else{
                //                  var reason_selection = 'Rejected: '+$('#reason_selection').val();
                //           }
                
                //           if($('#Other_reason').val()==''){
                //                 $('#Other_reason').css('border','1px solid red');
                //             }else{
                //                 type="update_status_rejected";
                //                 $.ajax({
                //                     url:"../inc/functions.php",
                //                     method:"post",
                //                     data:{ 
                //                         select_status:select_status,
                //                         reason_selection:reason_selection,
                //                         fundraiser_id:fundraiser_id,
                //                         type:type
                //                     },
                //                     success:function(data){
                //                         if(data==1){
                //                             $('#success_message_').show();
                //                             setTimeout(function(){
                //                                 window.location='';
                //                             },3000);
                                            
                //                         }
                //                     }
                //                 })
                //             }
                //         }
                //         if(select_status=='Info Needed'){
                           
                //             if($('#reason_selection_requested_info').val()=='Other'){
                //               var reason_selection_requested_info = 'Requested Info: '+$('#Other_reason').val();
                //             }else{
                //               var reason_selection_requested_info = 'Requested Info: '+$('#reason_selection_requested_info').val()+' ~ '+$('#Other_reason').val();
                //             }
                            
        
                //             if($('#Other_reason').val()==''){
                //                 $('#Other_reason').css('border','1px solid red');
                //             }else{
                //                 type="update_status_info_needed";
                //                 $.ajax({
                //                     url:"../inc/functions.php",
                //                              method:"post",
                //                     data:{ 
                //                         select_status:select_status,
                //                         reason_selection_requested_info:reason_selection_requested_info,
                //                         fundraiser_id:fundraiser_id,
                //                         type:type
                //                     },
                //                     success:function(data){
                //                          if(data==1){
                //                             $('#success_message_').show();
                //                             setTimeout(function(){
                //                                 window.location='';
                //                             },3000);
                                            
                //                         }
                //                     }
                //                 });
                //             }
                //         }
                //         if(select_status!='Info Needed' && select_status!='Rejected'){
                //             type="update_status_info_General";
                //             $.ajax({
                //                 url:"../inc/functions.php",
                //                 method:"post",
                //                 data:{ 
                //                     select_status:select_status,
                //                     fundraiser_id:fundraiser_id,
                //                     type:type
                //                 },
                //                 success:function(data){
                //                      if(data==1){
                //                         $('#success_message_').show();
                //                         setTimeout(function(){
                //                             window.location='';
                //                         },3000);
                                        
                //                     }
                //                 }
                //             });
                //         }
                //     }
                  
                // });
                
        $('#status_save_changes_btn').on('click', function(event){
            event.preventDefault();
        
            var select_status = $('#select_status').val();
            var fundraiser_id = $('#Fundraiser__ID___Hidden').val();
        
            // Reset borders
            $('#select_status, #Other_reason').css('border', '1px solid #ccc');
        
            if(select_status == '0'){
                $('#select_status').css('border', '1px solid red');
                return false;
            }
        
            var type = '';
            var postData = { select_status: select_status, fundraiser_id: fundraiser_id };
        
            // ===== Rejected Status =====
            if(select_status == 'Rejected'){
                var reason_selection = '';
        
                if($('#reason_selection').val() == 'Other'){
                    reason_selection = 'Rejected: ' + $('#Other_reason').val();
                } else {
                    reason_selection = 'Rejected: ' + $('#reason_selection').val();
                }
        
                if($('#reason_selection').val() == 'Other' && $('#Other_reason').val() == ''){
                    $('#Other_reason').css('border','1px solid red');
                    return false;
                }
        
                type = 'update_status_rejected';
                postData.reason_selection = reason_selection;
            }
        
            // ===== Info Needed Status =====
            else if(select_status == 'Info Needed'){
                var reason_selection_requested_info = '';
        
                if($('#reason_selection_requested_info').val() == 'Other'){
                    reason_selection_requested_info = 'Requested Info: ' + $('#Other_reason').val();
                } else {
                    reason_selection_requested_info = 'Requested Info: ' + $('#reason_selection_requested_info').val();
                    if($('#Other_reason').val() != ''){
                        reason_selection_requested_info += ' ~ ' + $('#Other_reason').val();
                    }
                }
        
                if($('#reason_selection_requested_info').val() == 'Other' && $('#Other_reason').val() == ''){
                    $('#Other_reason').css('border','1px solid red');
                    return false;
                }
        
                type = 'update_status_info_needed';
                postData.reason_selection_requested_info = reason_selection_requested_info;
            }
        
            // ===== Other Statuses =====
            else {
                type = 'update_status_info_General';
            }
        
            postData.type = type;
        
            // ===== AJAX Call =====
            $.ajax({
                url: "../inc/functions.php",
                method: "POST",
                data: postData,
                success: function(data){
                    if(data == 1){
                        $('#success_message_').show();
                        setTimeout(function(){
                            window.location = '';
                        }, 2000);
                    } else {
                        alert('Something went wrong. Please try again.');
                    }
                }
            });
        
        });

                
        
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





    </body>
</html>
