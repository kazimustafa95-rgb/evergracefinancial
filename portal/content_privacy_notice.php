<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Dashboard | Evergrace</title>
        <?php include('inc/links.php'); ?>

        <?php
             
            if (userHasPermission($userId, 'Manage CMS', $conn)){
                
            }else{
                echo "<script> window.location='index.php'; </script>";
            }
           
        ?>
        <style>
            .page_content_wrapper img{
                width:600px;
                height: 400px;
                object-fit: contain;
                object-position:  center center;
            }
        </style>
    </head>

    <body>

        <!-- Top Bar Start -->
        <?php include('inc/topbar.php'); ?>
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
                        <h5 class="text-light"><?php echo $_SESSION['user']['fname']." ".$_SESSION['user']['lname']; ?> </h5>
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
                            
                            <h4 class="page-title mb-2"><i class="mdi mdi-monitor mr-2"></i>Dashboard</h4>  
                            <div class="">
                                <ol class="breadcrumb">
   
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>

                                </ol>
                            </div>                                      
                        </div>
                    </div>
                </div>
                <!-- end page title end breadcrumb -->
            </div>
        </div>
        
        <div class="page-wrapper page_content_wrapper">
            <div class="page-wrapper-inner">

                <?php include('inc/left_sidebar.php'); ?>
                <?php 
                    $Q="SELECT * FROM home_page_content order by id desc limit 1";
                    $re=mysqli_query($conn,$Q);
                    $row=mysqli_fetch_assoc($re);
     
                ?>

                <?php
                    if (isset($_POST['save_privacy_policy_section'])) {
                        $privacy_policy_heading = mysqli_real_escape_string($conn, $_POST['privacy_policy_heading']);
                        $privacy_policy_content = mysqli_real_escape_string($conn, $_POST['privacy_policy_content']);

                        $check = mysqli_query($conn, "SELECT * FROM privacy_policy WHERE id = 1");

                        if (mysqli_num_rows($check) > 0) {
                            $update = "UPDATE privacy_policy SET heading='$privacy_policy_heading', content='$privacy_policy_content' WHERE id = 1";
                            mysqli_query($conn, $update);
                        } else {
                            $insert = "INSERT INTO privacy_policy (id, heading, content) VALUES (1, '$privacy_policy_heading', '$privacy_policy_content')";
                            mysqli_query($conn, $insert);
                        }

                        echo "<script>window.location.href=window.location.href;</script>";
                    }

                    $privacy_policy_section = mysqli_query($conn, "SELECT * FROM privacy_policy WHERE id = 1");
                    $section_data = mysqli_fetch_assoc($privacy_policy_section);
                ?>

                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                        

                        <!-- HTML Form for privacy_policy Heading and Content -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">Privacy Notice Section Heading & Content</h4>
                                        <form method="POST" onsubmit="tinymce.triggerSave();">
                                            <div class="form-group">
                                                <label>Heading</label>
                                                <input type="text" name="privacy_policy_heading" class="form-control" required value="<?php echo $section_data['heading'] ?? ''; ?>">
                                            </div>
                                            <div class="form-group">
                                                <label>Content</label>
                                                <textarea name="privacy_policy_content" id="privacy_policy" class="form-control" rows="5"><?php echo $section_data['content'] ?? ''; ?></textarea>

                                            </div>
                                            <button type="submit" name="save_privacy_policy_section" class="btn btn-primary">Save</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php include('inc/footer.php') ?>
                    </div>
                    <!-- end page content -->
                </div>
            </div>
            <!-- end page-wrapper -->

            <?php include('inc/footer_links.php'); ?>
        </div>
        <!-- <script src="https://cdn.tiny.cloud/1/1xui6nimdlwxu9aq45cd2re1iq4lxilmckwvn1p8crmrjfhh/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script> -->
        <script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js" referrerpolicy="origin"></script>
        <!-- <script>
            tinymce.init({
                selector: 'textarea#privacy_policy',
                plugins: [
                    "advlist", "anchor", "autolink", "charmap", "code", "fullscreen",
                    "help", "image", "insertdatetime", "link", "lists", "media",
                    "preview", "searchreplace", "table", "visualblocks",
                ],
                toolbar: "undo redo | styles | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image",
            });
        </script> -->

        <script>
            tinymce.init({
                selector: 'textarea#privacy_policy',
                plugins: [
                    "advlist", "anchor", "autolink", "charmap", "code", "fullscreen",
                    "help", "image", "insertdatetime", "link", "lists", "media",
                    "preview", "searchreplace", "table", "visualblocks",
                ],
                toolbar: "undo redo | styles | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image",
                setup: function (editor) {
                    editor.on('change', function () {
                        editor.save(); // 🔥 textarea ko update karta hai
                    });
                }
            });
        </script>
    </body>
</html>