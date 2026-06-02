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
        
                                        <h3 class="mt-0  bold">Under Review Fundraisers</h3>
                                     <table class="table table-hover mb-0" id="datatable-buttons">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th class="border-top-0">Application</th>
                                                        <th class="border-top-0">Fundraising For</th>
                                                       

                                                        <th class="border-top-0">Target</th>                                    
                                                        <th class="border-top-0">Location</th>
                                                        <th class="border-top-0">date</th>
                                                        <th class="border-top-0">Submitted By</th>
                                                        <!--<th class="border-top-0">Status</th>-->
                                                        <th class="border-top-0">Action</th>
                                                    </tr><!--end tr-->
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        if(userHasRole($userId,'User',$conn)){
                                                            $Q="SELECT * FROM `fund_raise_applications` where `user_id`='".$_SESSION['user']['id']."' and `status`='1' order by `id` desc ";
                                                        }else{
                                                            $Q="SELECT * FROM `fund_raise_applications` where `status`='1' order by `id` desc "; 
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
                                                                            <?php echo "$".number_format($row['target_amount']); ?>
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
                                                                                            /*  href="update_status.php?id=<?php echo $row['id']; ?>&table=fund_raise_applications&column=status&status=3"*/
                                                                                            if (userHasPermission($userId, 'Assign Fundraiser', $conn)){
                                                                                              ?>
                                                                                                <a href="edit-user.php?id=<?php echo $row['id']; ?>" class="btn btn-info waves-effect waves-light"  data-toggle="modal" data-target="#exampleModal<?php echo $row['id'] ?>" data-toggle="tooltip" data-placement="top" title="Assign Fundraisers">
                                                                                                    <i class="mdi mdi-account-multiple-plus-outline text-white"></i>
                                                                                                </a>
                                                                                                <!-- Modal -->
                                                                                                <div class="modal fade" id="exampleModal<?php echo $row['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                                                                  <div class="modal-dialog modal-dialog-centered">
                                                                                                    <div class="modal-content">
                                                                                                      <div class="modal-header align-items-center">
                                                                                                        <h5 class="modal-title mt-0" id="exampleModalLabel">Assing Specialists</h5>
                                                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                          <span aria-hidden="true">&times;</span>
                                                                                                        </button>
                                                                                                      </div>
                                                                                                      <div class="modal-body">
                                                                                                          <?php 
                                                                                                           $Qnnn="select * from roles where role_name='Specialist' limit 1";
                                                                                                            $rennn=mysqli_query($conn,$Qnnn);
                                                                                                            $rows=mysqli_fetch_assoc($rennn);
                                                                                                            $SQL="SELECT * FROM Users where role_id='".$rows['id']."'";
                                                                                                            $res=mysqli_query($conn,$SQL);
                                                                                                           if(mysqli_num_rows($res)==0){
                                                                                                               echo "<p class='text-danger'><strong>OOPS! </strong>Currently There is no Specialist added yet!</p>";
                                                                                                           } 
                                                                                                            
                                                                                                          ?>
                                                                                                          
                                                                                                        <label>Select Specialist</label>
                                                                                                        <select class="form-control" id="s_specialist_<?php echo $row['id']; ?>">
                                                                                                            <option value="0">--Select Specialist--</option>
                                                                                                            <?php
                                                                                                           
                                                                                                            while($users=mysqli_fetch_assoc($res)){
                                                                                                                if($row['specialist']==$users['id']){
                                                                                                                    ?>
                                                                                                                
                                                                                                                    <option value="<?php echo $users['id']; ?>" selected><?php echo $users['fname'].' '.$users['lname']; ?></option>
                                                                                                                    <?php 
                                                                                                                }else{
                                                                                                                    ?>
                                                                                                                
                                                                                                                    <option value="<?php echo $users['id']; ?>"><?php echo $users['fname'].' '.$users['lname']; ?></option>
                                                                                                                    <?php 
                                                                                                                }
                                                                                                                
                                                                                                            }
                                                                                                            
                                                                                                            ?>
                                                                                                        </select>
                                                                                                        
                                                                                                      </div>
                                                                                                      <div class="modal-footer">
                                                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                                                        <button type="button" class="btn btn-primary update_specialist_btn" data-modal_id='<?php echo $row['id']; ?>'>Save changes</button>
                                                                                                      </div>
                                                                                                    </div>
                                                                                                  </div>
                                                                                                </div>
      
                                                                                              <?php
                                                                                            }else{
                                                                                                  ?>
                                                                                                            <a href="#" class="btn btn-info" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop">
                                                                                                   <i class="mdi mdi-account-multiple-plus-outline text-white"></i>
                                                                                                </a>
                                                                                               
                                                                                              <?php
                                                                                            }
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

      <script>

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