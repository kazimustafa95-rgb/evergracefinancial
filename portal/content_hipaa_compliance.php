<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Dashboard | Evergrace</title>
        <?php include('inc/links.php'); ?>

        <?php
            // Only CMS managers can access
            if (!userHasPermission($userId, 'Manage CMS', $conn)){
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
                    // Handle form submission
                    if (isset($_POST['save_hipaa_compliance_section'])) {
                        $hipaa_heading = mysqli_real_escape_string($conn, $_POST['hipaa_compliance_heading']);
                        $hipaa_content = mysqli_real_escape_string($conn, $_POST['hipaa_compliance_content']);

                        $check = mysqli_query($conn, "SELECT * FROM hipaa_compliance WHERE id = 1");

                        if (mysqli_num_rows($check) > 0) {
                            $update = "UPDATE hipaa_compliance SET heading='$hipaa_heading', content='$hipaa_content' WHERE id = 1";
                            mysqli_query($conn, $update);
                        } else {
                            $insert = "INSERT INTO hipaa_compliance (id, heading, content) VALUES (1, '$hipaa_heading', '$hipaa_content')";
                            mysqli_query($conn, $insert);
                        }

                        echo "<script>window.location.href=window.location.href;</script>";
                    }

                    $hipaa_section = mysqli_query($conn, "SELECT * FROM hipaa_compliance WHERE id = 1");
                    $section_data = mysqli_fetch_assoc($hipaa_section);
                ?>

                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                        

                        <!-- HTML Form for HIPAA Compliance Heading and Content -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">HIPAA Compliance Section Heading & Content</h4>
                                        <form method="POST" onsubmit="tinymce.triggerSave();">
                                            <div class="form-group">
                                                <label>Heading</label>
                                                <input type="text" name="hipaa_compliance_heading" class="form-control" required value="<?php echo $section_data['heading'] ?? ''; ?>">
                                            </div>
                                            <div class="form-group">
                                                <label>Content</label>
                                                <textarea name="hipaa_compliance_content" id="hipaa_compliance_content" class="form-control" rows="5"><?php echo $section_data['content'] ?? ''; ?></textarea>

                                            </div>
                                            <button type="submit" name="save_hipaa_compliance_section" class="btn btn-primary">Save</button>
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
        <script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js" referrerpolicy="origin"></script>

        <script>
            tinymce.init({
                selector: 'textarea#hipaa_compliance_content',
                plugins: [
                    "advlist", "anchor", "autolink", "charmap", "code", "fullscreen",
                    "help", "image", "insertdatetime", "link", "lists", "media",
                    "preview", "searchreplace", "table", "visualblocks",
                ],
                toolbar: "undo redo | styles | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image",
                setup: function (editor) {
                    editor.on('change', function () {
                        editor.save(); // keep textarea updated
                    });
                }
            });
        </script>
    </body>
</html>
