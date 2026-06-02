<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Evergrace</title>
        <?php include('inc/links.php') ?>
                           <?php
             
                if (userHasPermission($userId, 'View Reactions', $conn)){
                  
                }else{
                    echo "<script> window.location='index.php'; </script>";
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
        
                                        <h1 class="mt-0 header-title bold">Fundraisers</h1>
                                     <table class="table table-hover mb-0" id="datatable-buttons">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>SN#</th>
                                                        <th class="border-top-0">Image</th>
                                                        <th class="border-top-0">Name</th>
                                                        <th class="border-top-0">Reaction</th>
                                                        <th class="border-top-0">date</th>
                                                 
                                                    </tr><!--end tr-->
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $Q="SELECT * FROM `reactions` WHERE `fundraise_id`='".$_GET['fundraise_id']."'";
                                                   
                                                    $re=mysqli_query($conn,$Q);
                                                    if(mysqli_num_rows($re)>0){
                                                        while($row=mysqli_fetch_assoc($re)){
                                                            ?>
                                                                 <tr>
                                                                    <td>
                                                                        
                                                                        <?php echo '#'.$row['id'] ?>
                                                                    </td>
                                                                    <td>
                                                                            <?php 
                                                                            $DS="SELECT * FROM Users where id='".$row['user_id']."'";
                                                                            $dsr=mysqli_query($conn,$DS);
                                                                            $DSuser=mysqli_fetch_assoc($dsr);
                                                                                if($DSuser['image']){
                                                                                    ?>
                                                                                        <img src="assets/images/users/<?php echo $DSuser['image'] ?>" alt="user" style="width:50px;height:50px;" class="rounded-circle img-thumbnail mb-1">
                                                                                    <?php
                                                                                }else{
                                                                                    ?>
                                                                                        <img src="assets/images/users/user-4.jpg" alt="user" class="rounded-circle img-thumbnail mb-1">
                                                                                    <?php
                                                                                }
                                                                            ?>    
                  
                                                                    </td>
                                                                    <td>                                                                
                                                                        <?php echo $DSuser['fname'].' '.$DSuser['lname']; ?>
                                                                    </td>
                                                                    <td><img src="../<?php echo $row['emoji']; ?>" style="width:30px;height:30px;"></td>
                                                                    <td><?php echo $row['createdate']; ?></td>  
                                       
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