<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Evergrace | Dashboard</title>
  

        <link href="assets/plugins/summernote/summernote-bs4.css" rel="stylesheet" />
        <link href="assets/plugins/custombox/custombox.min.css" rel="stylesheet" type="text/css">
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
                             
    
    
                                <!-- Right Sidebar -->
                                <div class="email-rightbar m-0">
                                <?php
                                $SQL="SELECT * FROM fundraise_post_comments where id='".$_GET['id']."'";
                                $res=mysqli_query($conn,$SQL);
                                while($row=mysqli_fetch_assoc($res)){
                                    ?>
                                    <div class="card mt-3">
                                        <div class="card-body">
    
                                            <div class="media mb-3">
                                                <div class="media-body align-self-center">
                                                    <h4 class="font-14 m-0"><?php echo $row['fname']." ".$row['lname'] ?></h4>
                                                    <small class="text-muted"><?php echo $row['email']; ?></small>
                                                </div>
                                            </div>
    
                                                <div class="mt-3 mb-3">
                                                    <?php echo $row['comment']; ?>
                                                </div>
                                            
    
    
                                            <a href="#custom-modal" class="btn btn-primary waves-effect"  data-animation="fadein" data-plugin="custommodal"
                                            data-overlaySpeed="200" data-overlayColor="#36404a"><i class="mdi mdi-reply"></i> Reply</a>
                                        </div>
    
                                    </div>
                                     <div id="custom-modal" class="modal-demo text-left">
                                        <button type="button" class="close" onclick="Custombox.modal.close();">
                                            <span>&times;</span><span class="sr-only">Close</span>
                                        </button>
                                        <h4 class="custom-modal-title">Compose Mail</h4>
                                        <div class="card mb-0 p-3">
                                      <form role="form" method="POST" id="send_reply_from" action="send_reply.php">
                                        <div class="form-group mb-3">
                                            <input type="hidden" name="comment_id" value="<?php echo $row['id']; ?>">
                                            <input type="email" class="form-control" name="to_email" id="to_email" value="<?php echo $row['email']; ?>" placeholder="To" required>
                                        </div><!--end form-group-->
                                        
                                        <div class="form-group mb-3">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <input type="email" class="form-control" id="cc" name="cc" value="noreply@example.com" placeholder="Cc">
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="email" class="form-control" name="bcc" value="noreply@example.com" placeholder="Bcc">
                                                </div>
                                            </div>
                                        </div><!--end form-group-->
                                        
                                        <div class="form-group mb-3">
                                            <input type="text" class="form-control" name="subject" placeholder="Subject" value="Reply to your fundraise query" required>
                                        </div><!--end form-group-->
                                        
                                        <div class="form-group mb-3">
                                            <div class="summernote">
                                                <!-- Summernote content will go here -->
                                            </div>
                                            <textarea  name="message" id="message" hidden></textarea>
                                        </div><!--end form-group-->
                                        
                                        <div class="btn-toolbar form-group mb-0">
                                            <div class="pull-right">
                                                <button class="btn btn-info waves-effect waves-light" type="submit" id="send_reply_to_query"><span>Send</span> <i class="far fa-paper-plane ml-3"></i></button>
                                            </div>
                                        </div><!--end form-group-->
                                    </form><!--end form-->
                                        </div><!--end card-->
                                    </div><!--end custom-modal-->
                                    <?php
                                }
                                ?>
                                 <?php 
                                 
                                 $Q="SELECT * FROM `comments_query_reply` WHERE `comment_id`='".$_GET['id']."'";
                                 $re=mysqli_query($conn,$Q);
                                 while($row=mysqli_fetch_assoc($re)){
                                     ?>
                                                    <div class="card mt-3">
                                        <div class="card-body">
    
                                            <div class="media mb-3">
                                                <div class="media-body align-self-center">
                                                    <h4 class="font-14 m-0">
                                                        <?php 
                                                        
                                                        $QQ="SELECT * FROM Users where id='".$row['user_id']."'";
                                                        $re=mysqli_query($conn,$QQ);
                                                        while($rows=mysqli_fetch_assoc($re)){
                                                            echo 'Relied By: '.$rows['fname'];
                                                        }
                                                        ?>
                                                    </h4>
                                                    <p><?php echo $row['reply']; ?></p>
                                                    <small class="text-muted">Dated : <?php echo $row['createDate']; ?></small>
                                                </div>
                                            </div>
    
                                                <div class="mt-3 mb-3">
                                                    <?php echo $row['comment']; ?>
                                                </div>
                                            
    
    
                                        </div>
    
                                    </div>
                                     
                                     <?php
                                 }
                                 ?>
    
                         
                                    
    
    
                                </div> <!-- end Col -->
    
                            </div>
    
                        </div><!-- End row -->
    
                    </div><!-- container -->

                     <!-- Modal -->
                   

                         <?php include('inc/footer.php') ?>
                </div>
                <!-- end page content -->
            </div>
            <!--end page-wrapper-inner -->
        </div>
        <!-- end page-wrapper -->

      <?php include('inc/footer_links.php') ?>


        <!-- App js -->

        <script>
            jQuery(document).ready(function(){

                $('.summernote').summernote({
                    height: 320,                 // set editor height
                    minHeight: null,             // set minimum height of editor
                    maxHeight: null,             // set maximum height of editor
                    focus: false                 // set focus to editable area after initializing summernote
                });

            });
            $('[data-plugin="custommodal"]').on('click', function( e ) {
                var modal = new Custombox.modal({
                    content: {
                        target: $(this).attr("href"),
                        effect: $(this).attr("data-animation")
                    }
                });
                modal.open();
            });
            
            $(document).ready(function(){
                $('#send_reply_to_query').on('click',function(e){
                    e.preventDefault();
                    // To get the content of the Summernote editor
var content = $('.summernote').summernote('code');
console.log(content); // This will log the HTML content of the editor'
$('#message').val(content);
$('#send_reply_from').submit();

                })
            })
 
        </script>


    </body>
</html>