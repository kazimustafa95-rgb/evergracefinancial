<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Evergrace</title>
        <?php include('inc/links.php') ?>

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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Rejected Creditors</a></li>
                        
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
                                        <h3 class="mt-0 bold">Rejected Creditors</h3>
                                          
                    

                    
                                        <!-- Lenders Table Start -->
                    
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped mt-3" id="datatable-buttons">
                                                <thead>
                                                    <tr>
             <th>#</th>
                                                        <th>Company Name</th>
                                                        <th>Creditor Type</th>
                                                        <th>Creditor Focus</th>
                                                        <th>Address</th>
                                                        <th>Phone</th>
                                                        <th>Email</th>
                                          
                                                        <th>Created At</th>
                                                            <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    include 'db_connection.php';
                                                    $sql = "SELECT * FROM company_verifications where status = '2' ORDER BY created_at DESC";
                                                    $result = $conn->query($sql);
                                                    $i = 1;
                    
                                                    if ($result->num_rows > 0) {
                                                        while ($row = $result->fetch_assoc()) {
                                                            echo "<tr>
                                                          <td>{$i}</td>
                                                                <td>{$row['company_name']}</td>
                                                                <td>{$row['Lender_Type']}</td>
                                                                <td>{$row['Lender_Focus']}</td>
                                                                <td>{$row['address']}</td>
                                                                <td>{$row['phone']}</td>
                                                                <td>{$row['email']}</td>
                                                             
                                                                 <td>" . date('d/m/Y', strtotime($row['created_at'])) . "</td>";
                                                                if($row['status']=='0'){
                                                                    ?>
                                                                   <td><span class="badge badge-danger">Pending</span></td> 
                                                                    <?php
                                                                } 
                                                                    if($row['status']=='2'){
                                                                    ?>
                                                                    <td><span class="badge badge-warning">Rejected</span></td>
                                                                    <?php
                                                                }  
                                                                    if($row['status']=='1'){
                                                                    ?>
                                                                    <td><span class="badge badge-warning">Approved</span></td>
                                                                    <?php
                                                                }  
                                                            ?>
                                                            
                                                                <td> 
                                                                
                                                                           <div class="d-flex align-items-center" style="gap:5px;">
                                                                        <a href="view-lender.php?id=<?php echo $row['id']; ?>" class="btn btn-warning text-white" data-toggle="tooltip" data-placement="top" title="View Creditor">
                                                                            <i class="fa fa-eye"></i>
                                                                        </a>
                                                                        <?php 
                                                                            if (userHasPermission($userId, 'Delete Creditor', $conn)){
                                                                                ?>
                                                                                   <a href="delete.php?table=company_verifications&page=lenders&id=<?php echo $row['id']; ?>"  onclick="return confirm('Are you sure you want to delete this Creditor?');" class="d-none btn btn-danger waves-effect waves-light delete_user"  data-toggle="tooltip" data-placement="top" title="Delete Creditor">
                                                                                        <i class="mdi mdi-trash-can-outline text-white"></i>
                                                                                    </a>
                                                                                <?php
                  
                                                                            }else{
                                                                              
                                                                            }
                                                                        ?>
                                                                        <?php 
                                                                            if (userHasPermission($userId, 'Status Change Creditor', $conn)){
                                                                                ?>
                                                                                        <a href='change_status.php?id=<?php echo $row['id']; ?>&status=1&page=lenders'   data-toggle="tooltip" data-placement="top" title="Status Change" class='btn btn-sm btn-success update_lander_status' data-lid=<?php echo $row['id'];  ?>>    <i class="mdi mdi-pan-right text-white"></i> </a>
                                                                   
                                                                                <?php
                  
                                                                            }else{
                                                                              
                                                                            }
                                                                        ?>
                                                                        <a href="lenders.php?id=<?php echo $row['id']; ?>"  class="btn btn-primary waves-effect waves-light delete_user"  data-toggle="tooltip" data-placement="top" title="Edit Creditor">
                                                                            <i class="mdi mdi-pencil-outline text-white"></i>
                                                                        </a>
                                                                   </div>
                                                                </td>
                                                              </tr>
                                                            <?php
                                                          
                                                            $i++;
                                                        }
                                                    } else {
                                                      
                                                    }
                                            
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- Lenders Table End -->
                    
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




        <div class="modal fade" id="cahnge_status_modal" tabindex="-1" role="dialog">
          <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
              <div class="modal-header"><h5 class="modal-title">Update Status</h5></div>
              <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <input type="text" id="Lender_id" hidden>
                        <select id="select_new_status" class="form-control">
                            <option value="NILL" selected>---SELECT STATUS---</option>
                            <option value="0">Pedding</option>
                              <option value="1">Verified</option>
                              <option value="2">Reject</option>
                        </select>
                        <p class="pt-5" id="msg__update_lander">Status Updated Successfully! Please wait...</p>
                    </div>
                    
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="Update_status_modal">Save changes</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              </div>
            </div>
          </div>
        </div>


   

    <?php include('inc/footer_links.php') ?>
<script>
            $('#msg__update_lander').hide();
    
    $(document).on('click', '.update_lander_status', function (e) {
        e.preventDefault();
    
                var LID = $(this).data('lid');
                $('#Lender_id').val(LID);
                $('#cahnge_status_modal').modal('show');
    });

    $('#Update_status_modal').on('click',function(e){
        e.preventDefault();
         var LID =$('#Lender_id').val();
        var status = $('#select_new_status').val();
    
        if (status === 'NILL') {
            $('#select_new_status').css('border', '1px solid red');
        } else {
            $('#select_new_status').css('border', '');
            $('#msg__update_lander').show();
            // alert(status);
            // alert(LID);
            setTimeout(function () {
                window.location = 'change_status.php?id=' + LID + '&status=' + status + '&page=rejected-landers';
            }, 2000);
        }
    })
    $(document).ready(function(){
      $('.update_specialist_btn').on('click',function(e){
         e.preventDefault();
         alert();
        var modal_id = $(this).data('modal_id');
        alert('#s_specialist_'+modal_id);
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