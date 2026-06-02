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
    // Table ka naam badal kar content_fundraiser_checklist kar diya gaya hai
    $query = "SELECT * FROM content_fundraiser_checklist LIMIT 1";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);
    ?>

    <div class="page-content">
        <div class="container-fluid"> 
            <div class="row justify-content-center align-items-center">
                <?php
                if (isset($_POST['submit'])) {
                    // Form fields capture kar rahe hain
                    $main_title = $_POST['main_title'];
                    $main_subtitle = $_POST['main_subtitle'];
                    $btn_text = $_POST['btn_text'];
                    
                    // Steps data
                    $step1_title = $_POST['step1_title'];
                    $step1_desc = $_POST['step1_desc'];
                    $step2_title = $_POST['step2_title'];
                    $step2_desc = $_POST['step2_desc'];
                    $step3_title = $_POST['step3_title'];
                    $step3_desc = $_POST['step3_desc'];
                    $step4_title = $_POST['step4_title'];
                    $step4_desc = $_POST['step4_desc'];
                    $step5_title = $_POST['step5_title'];
                    $step5_desc = $_POST['step5_desc'];
                    $step6_title = $_POST['step6_title'];
                    $step6_desc = $_POST['step6_desc'];

                    // Illustration Image handling
                    $illustration_name = $data['main_illustration'] ?? '';
                    if (!empty($_FILES['main_illustration']['name'])) {
                        $ext = pathinfo($_FILES['main_illustration']['name'], PATHINFO_EXTENSION);
                        $new_name = 'checklist_img_' . time() . '.' . $ext;
                        if (move_uploaded_file($_FILES['main_illustration']['tmp_name'], '../assets/images/' . $new_name)) {
                            $illustration_name = $new_name;
                        }
                    }

                    if ($data) {
                        // UPDATE Query
                        $sql = "UPDATE content_fundraiser_checklist SET 
                                main_title=?, main_subtitle=?, btn_text=?, main_illustration=?,
                                step1_title=?, step1_desc=?, step2_title=?, step2_desc=?, 
                                step3_title=?, step3_desc=?, step4_title=?, step4_desc=?,
                                step5_title=?, step5_desc=?, step6_title=?, step6_desc=? 
                                WHERE id=?";
                        $stmt = mysqli_prepare($conn, $sql);
                        mysqli_stmt_bind_param($stmt, 'ssssssssssssssssi', 
                            $main_title, $main_subtitle, $btn_text, $illustration_name,
                            $step1_title, $step1_desc, $step2_title, $step2_desc,
                            $step3_title, $step3_desc, $step4_title, $step4_desc,
                            $step5_title, $step5_desc, $step6_title, $step6_desc, $data['id']);
                    } else {
                        // INSERT Query
                        $sql = "INSERT INTO content_fundraiser_checklist 
                                (main_title, main_subtitle, btn_text, main_illustration, step1_title, step1_desc, step2_title, step2_desc, step3_title, step3_desc, step4_title, step4_desc, step5_title, step5_desc, step6_title, step6_desc) 
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                        $stmt = mysqli_prepare($conn, $sql);
                        mysqli_stmt_bind_param($stmt, 'ssssssssssssssss', 
                            $main_title, $main_subtitle, $btn_text, $illustration_name,
                            $step1_title, $step1_desc, $step2_title, $step2_desc,
                            $step3_title, $step3_desc, $step4_title, $step4_desc,
                            $step5_title, $step5_desc, $step6_title, $step6_desc);
                    }

                    if (mysqli_stmt_execute($stmt)) {
                        echo "<script>window.location='';</script>";
                    } else {
                        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
                    }
                }
                ?>

                <div class="col-12 mt-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="header-title">Edit Fundraiser Checklist</h4>
                            <form method="POST" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Main Title (e.g. Checklist for Your Fundraiser)</label>
                                            <input type="text" name="main_title" class="form-control" value="<?= htmlspecialchars($data['main_title'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Button Text</label>
                                            <input type="text" name="btn_text" class="form-control" value="<?= htmlspecialchars($data['btn_text'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Main Subtitle / Intro</label>
                                            <textarea name="main_subtitle" class="form-control" rows="2"><?= htmlspecialchars($data['main_subtitle'] ?? '') ?></textarea>
                                        </div>
                                    </div>

                                    <?php for($i=1; $i<=6; $i++): ?>
                                    <div class="col-md-6 border-bottom mb-3 pb-2">
                                        <h5>Step <?= $i ?></h5>
                                        <div class="form-group">
                                            <label>Title</label>
                                            <input type="text" name="step<?= $i ?>_title" class="form-control" value="<?= htmlspecialchars($data["step{$i}_title"] ?? '') ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Description</label>
                                            <textarea name="step<?= $i ?>_desc" class="form-control" rows="3"><?= htmlspecialchars($data["step{$i}_desc"] ?? '') ?></textarea>
                                        </div>
                                    </div>
                                    <?php endfor; ?>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Right Side Illustration</label>
                                            <input type="file" name="main_illustration" class="form-control" accept="image/*">
                                            <?php if (!empty($data['main_illustration'])): ?>
                                                <img src="../assets/images/<?= $data['main_illustration'] ?>" class="mt-2" width="200">
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" name="submit" class="btn btn-success mt-3">Update Checklist</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div></div><?php include('inc/footer.php') ?>
    </div>
</div>
        <!-- end page-wrapper -->

      <?php include('inc/footer_links.php'); ?>
     
    </body>
</html>