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
                if (userHasPermission($userId, 'View Comments & Queries', $conn)){
                  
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
                                <a   data-toggle="tooltip" title="Profile" href="edit-user.php?id=<?php echo $_SESSION['user']['id'] ?>" class=""><i class="mdi mdi-account text-light"></i></a>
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Queries And Comments</a></li>
                        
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
                                <!-- Left sidebar -->
                           
                                <!-- End Left sidebar -->
    
    
                                <!-- Right Sidebar -->
                                <div class="email-rightbar w-100 m-0">
                        
                                  
    
    
                                   <div class="card my-3">
    <ul class="message-list">
        <?php
        // Pagination logic
        $limit = 20; // Number of records per page
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Current page
        $start = ($page - 1) * $limit; // Start record for the query

        // Define query based on user role
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] == 'user') {
            $Q = "SELECT * FROM `fundraise_post_comments` WHERE `fundraise_user_id` = '" . $_SESSION['user']['id'] . "' order by `id` desc LIMIT $start, $limit";
        } else {
            $Q = "SELECT * FROM `fundraise_post_comments`  order by `id` desc  LIMIT $start, $limit";
        }

        $res = mysqli_query($conn, $Q);
        if(mysqli_num_rows($res)>0){
             while ($row = mysqli_fetch_assoc($res)) {
            ?>
            <li>
                <div class="col-mail col-mail-1">
                          <?php
                                                                       if (userHasPermission($userId, 'Delete Comments & Queries', $conn)){
                                                                                      ?>
                                                                                      <a href="delete.php?id=<?php echo $row['id']; ?>&table=fundraise_post_comments&page=comments_and_queries" class="checkbox-wrapper-mail btn btn-danger btn-sm d-flex align-items-center justify-content-center text-white" style="-webkit-box-shadow:none;box-shadow:none;">
                                                                                            <i class="fa fa-trash"></i>
                                                                                        </a>
                                                                                      
                                                                                      <?php
                                                                                    }else{
                                                                                          ?>
                                                                                            <a  class="checkbox-wrapper-mail btn btn-danger btn-sm d-flex align-items-center justify-content-center text-white" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop">
                                                                                            <i class="fa fa-trash"></i>
                                                                                        </a>
                                                                                   
                                                                                       
                                                                                      <?php
                                                                                    }
                                                                                    ?>
                    
                    <a href="read_comment.php?id=<?php echo $row['id']; ?>">
                        <p class="title"><?php echo $row['fname'] . " " . $row['lname']; ?></p>
                    </a>
                </div>
                <a href="read_comment.php?id=<?php echo $row['id']; ?>" class="col-mail col-mail-2">
                    <span class="teaser"><?php echo $row['comment']; ?></span>
                    <div class="date"><?php echo date("M, j", strtotime($row['createdate'])); ?></div>
                </a>
            </li>
            <?php
        }
        }else{
               ?>
            <li>
                <div class="col-mail col-mail-1 text-center w-100">
                   no record available
                </div>

            </li>
            <?php
        }
      

        // Calculate total records
        $countQuery = "SELECT COUNT(*) as total FROM `fundraise_post_comments`";
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] == 'user') {
            $countQuery .= " WHERE `fundraise_user_id` = '" . $_SESSION['user']['id'] . "'";
        }

        $countRes = mysqli_query($conn, $countQuery);
         $countRow = mysqli_fetch_assoc($countRes);
         
        $totalRecords = $countRow['total'];

        // Calculate total pages
        $totalPages = ceil($totalRecords / $limit);
        ?>
    </ul>
</div>
<?php

if($countRow['total']>0){
    ?>
        <div class="row mb-3">
            <div class="col-7 align-self-center">
                Showing <?php echo $start + 1; ?> - <?php echo min($start + $limit, $totalRecords); ?> of <?php echo $totalRecords; ?>
            </div>
            <div class="col-5">
                <div class="btn-group float-right">
                    <!-- Previous Page -->
                    <a href="?page=<?php echo $page - 1; ?>" class="btn btn-sm btn-primary waves-effect mb-0 <?php echo $page == 1 ? 'disabled' : ''; ?>">
                        <i class="fa fa-chevron-left"></i>
                    </a>
                    <!-- Next Page -->
                    <a href="?page=<?php echo $page + 1; ?>" class="btn btn-sm btn-primary waves-effect mb-0 <?php echo $page == $totalPages ? 'disabled' : ''; ?>">
                        <i class="fa fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>
    <?php
}

?>


                                </div> <!-- end email-rightbar -->
                            </div><!-- end Col -->
                        </div><!-- End row -->
    
                    </div><!-- container -->

                    <!-- Modal -->
                    <div id="custom-modal" class="modal-demo text-left">
                        <button type="button" class="close" onclick="Custombox.modal.close();">
                            <span>&times;</span><span class="sr-only">Close</span>
                        </button>
                        <h4 class="custom-modal-title">Compose Mail</h4>
                        <div class="card mb-0 p-3">
                            <form role="form">
                                <div class="form-group mb-3">
                                    <input type="email" class="form-control" placeholder="To">
                                </div><!--end form-group-->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="email" class="form-control" placeholder="Cc">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="email" class="form-control" placeholder="Bcc">
                                        </div>
                                    </div>
                                </div><!--end form-group-->
                                <div class="form-group mb-3">
                                    <input type="text" class="form-control" placeholder="Subject">
                                </div><!--end form-group-->
                                <div class="form-group mb-3">
                                    <div class="summernote">
                                        <h6>Hello Summernote</h6>
                                        <ul>
                                            <li>
                                                Select a text to reveal the toolbar.
                                            </li>
                                            <li>
                                                Edit rich document on-the-fly, so elastic!
                                            </li>
                                        </ul>
                                        <p>
                                            End of air-mode area
                                        </p>

                                    </div>
                                </div><!--end form-group-->

                               
                            </form><!--end form-->
                        </div><!--end card-->
                    </div><!--end custom-modal-->

                       <?php include('inc/footer.php'); ?>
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