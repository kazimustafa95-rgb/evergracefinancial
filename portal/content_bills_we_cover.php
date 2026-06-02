<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Dashboard | Evergrace</title>
        <?php include('inc/links.php'); ?>
        <?php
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
            // Table: content_bills_we_cover
            $query = "SELECT * FROM content_bills_we_cover LIMIT 1";
            $result = mysqli_query($conn, $query);
            $data = mysqli_fetch_assoc($result);
            ?>

            <div class="page-content">
                <div class="container-fluid"> 
                    <div class="row justify-content-center align-items-center">
                        <?php
                        if (isset($_POST['submit'])) {
                            error_reporting(E_ALL);
                            ini_set('display_errors', 1);
                        
                            $main_title = $_POST['main_title'];
                            $website_url = $_POST['website_url'];
                            $main_description = $_POST['main_description'];
                            
                            $box1_title = $_POST['box1_title']; $box1_desc = $_POST['box1_desc'];
                            $box2_title = $_POST['box2_title']; $box2_desc = $_POST['box2_desc'];
                            $box3_title = $_POST['box3_title']; $box3_desc = $_POST['box3_desc'];
                            $box4_title = $_POST['box4_title']; $box4_desc = $_POST['box4_desc'];
                        
                            $bottom_text = $_POST['bottom_text'];
                            $bottom_desc = $_POST['bottom_desc'];
                        
                            // Images handling
                            $box1_img = $data['box1_img'] ?? '';
                            if (!empty($_FILES['box1_img']['name'])) {
                                $ext = pathinfo($_FILES['box1_img']['name'], PATHINFO_EXTENSION);
                                $new_name = 'bills_box1_' . time() . '.' . $ext;
                                if (move_uploaded_file($_FILES['box1_img']['tmp_name'], '../assets/images/' . $new_name)) {
                                    $box1_img = $new_name;
                                }
                            }

                            $box2_img = $data['box2_img'] ?? '';
                            if (!empty($_FILES['box2_img']['name'])) {
                                $ext = pathinfo($_FILES['box2_img']['name'], PATHINFO_EXTENSION);
                                $new_name = 'bills_box2_' . time() . '.' . $ext;
                                if (move_uploaded_file($_FILES['box2_img']['tmp_name'], '../assets/images/' . $new_name)) {
                                    $box2_img = $new_name;
                                }
                            }

                            $box3_img = $data['box3_img'] ?? '';
                            if (!empty($_FILES['box3_img']['name'])) {
                                $ext = pathinfo($_FILES['box3_img']['name'], PATHINFO_EXTENSION);
                                $new_name = 'bills_box3_' . time() . '.' . $ext;
                                if (move_uploaded_file($_FILES['box3_img']['tmp_name'], '../assets/images/' . $new_name)) {
                                    $box3_img = $new_name;
                                }
                            }

                            $box4_img = $data['box4_img'] ?? '';
                            if (!empty($_FILES['box4_img']['name'])) {
                                $ext = pathinfo($_FILES['box4_img']['name'], PATHINFO_EXTENSION);
                                $new_name = 'bills_box4_' . time() . '.' . $ext;
                                if (move_uploaded_file($_FILES['box4_img']['tmp_name'], '../assets/images/' . $new_name)) {
                                    $box4_img = $new_name;
                                }
                            }

                            $illustration_name = $data['main_illustration'] ?? '';
                            if (!empty($_FILES['main_illustration']['name'])) {
                                $ext = pathinfo($_FILES['main_illustration']['name'], PATHINFO_EXTENSION);
                                $new_name = 'bills_main_' . time() . '.' . $ext;
                                if (move_uploaded_file($_FILES['main_illustration']['tmp_name'], '../assets/images/' . $new_name)) {
                                    $illustration_name = $new_name;
                                }
                            }
                        
                            $checklist_img_name = $data['checklist_image'] ?? '';
                            if (!empty($_FILES['checklist_image']['name'])) {
                                $ext2 = pathinfo($_FILES['checklist_image']['name'], PATHINFO_EXTENSION);
                                $new_name2 = 'bills_icon_' . time() . '.' . $ext2;
                                if (move_uploaded_file($_FILES['checklist_image']['tmp_name'], '../assets/images/' . $new_name2)) {
                                    $checklist_img_name = $new_name2;
                                }
                            }
                        
                            if ($data) {
                                $sql = "UPDATE content_bills_we_cover SET 
                                        main_title=?, website_url=?, main_description=?, 
                                        box1_title=?, box1_desc=?, box1_img=?, 
                                        box2_title=?, box2_desc=?, box2_img=?, 
                                        box3_title=?, box3_desc=?, box3_img=?, 
                                        box4_title=?, box4_desc=?, box4_img=?, 
                                        bottom_text=?, main_illustration=?, bottom_desc=?, checklist_image=? 
                                        WHERE id=?";
                                
                                $stmt = mysqli_prepare($conn, $sql);
                                // 19 strings + 1 int id
                                mysqli_stmt_bind_param($stmt, 'sssssssssssssssssssi', 
                                    $main_title, $website_url, $main_description, 
                                    $box1_title, $box1_desc, $box1_img,
                                    $box2_title, $box2_desc, $box2_img,
                                    $box3_title, $box3_desc, $box3_img,
                                    $box4_title, $box4_desc, $box4_img,
                                    $bottom_text, $illustration_name, $bottom_desc, $checklist_img_name, $data['id']);
                            } else {
                                $sql = "INSERT INTO content_bills_we_cover (
                                        main_title, website_url, main_description, 
                                        box1_title, box1_desc, box1_img,
                                        box2_title, box2_desc, box2_img,
                                        box3_title, box3_desc, box3_img,
                                        box4_title, box4_desc, box4_img,
                                        bottom_text, main_illustration, bottom_desc, checklist_image) 
                                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                                
                                $stmt = mysqli_prepare($conn, $sql);
                                // 19 strings
                                mysqli_stmt_bind_param($stmt, 'sssssssssssssssssss', 
                                    $main_title, $website_url, $main_description, 
                                    $box1_title, $box1_desc, $box1_img,
                                    $box2_title, $box2_desc, $box2_img,
                                    $box3_title, $box3_desc, $box3_img,
                                    $box4_title, $box4_desc, $box4_img,
                                    $bottom_text, $illustration_name, $bottom_desc, $checklist_img_name);
                            }
                        
                            if ($stmt && mysqli_stmt_execute($stmt)) {
                                echo "<script>window.location='content_bills_we_cover.php';</script>";
                                exit; 
                            } else {
                                echo "Error: " . mysqli_error($conn);
                            }
                        }
                        ?>

                        <div class="col-12 mt-4">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title">Edit Bills We Cover Page</h4>
                                    <form method="POST" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="col-md-6 form-group">
                                                <label>Main Title</label>
                                                <input type="text" name="main_title" class="form-control" value="<?= htmlspecialchars($data['main_title'] ?? '') ?>">
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label>Sub-heading / URL Text</label>
                                                <input type="text" name="website_url" class="form-control" value="<?= htmlspecialchars($data['website_url'] ?? '') ?>">
                                            </div>
                                            <div class="col-md-12 form-group">
                                                <label>Intro Description</label>
                                                <textarea name="main_description" class="form-control" rows="3"><?= htmlspecialchars($data['main_description'] ?? '') ?></textarea>
                                            </div>

                                            <?php for($i=1; $i<=4; $i++): ?>
                                            <div class="col-md-6 border p-3 mb-2 bg-light">
                                                <h6><strong>Box <?= $i ?> Content</strong></h6>
                                                <label>Title</label>
                                                <input type="text" name="box<?= $i ?>_title" class="form-control mb-2" value="<?= htmlspecialchars($data["box{$i}_title"] ?? '') ?>">
                                                <label>Description</label>
                                                <textarea name="box<?= $i ?>_desc" class="form-control" rows="2"><?= htmlspecialchars($data["box{$i}_desc"] ?? '') ?></textarea>
                                                <label class="mt-2">Image</label>
                                                <input type="file" name="box<?= $i ?>_img" class="form-control">
                                                <?php $imgField = $data["box{$i}_img"] ?? ''; if (!empty($imgField)): ?>
                                                    <img src="../assets/images/<?= $imgField ?>" class="mt-2" width="120">
                                                <?php endif; ?>
                                            </div>
                                            <?php endfor; ?>

                                            <div class="col-md-12 mt-3">
                                                <div class="form-group">
                                                    <label><strong>Text Above Image</strong></label>
                                                    <textarea name="bottom_text" class="form-control" rows="2"><?= htmlspecialchars($data['bottom_text'] ?? '') ?></textarea>
                                                </div>
                                            </div>

                                            <div class="col-md-12 mt-2" style="display:none;">
                                                <div class="form-group">
                                                    <label><strong>Text Below Image</strong></label>
                                                    <textarea name="bottom_desc" class="form-control" rows="2"><?= htmlspecialchars($data['bottom_desc'] ?? '') ?></textarea>
                                                </div>
                                            </div>

                                            <div class="col-md-6 mt-3" style="display:none;">
                                                <label><strong>Main Illustration</strong></label>
                                                <input type="file" name="main_illustration" class="form-control">
                                                <?php if (!empty($data['main_illustration'])): ?>
                                                    <img src="../assets/images/<?= $data['main_illustration'] ?>" class="mt-2" width="120">
                                                <?php endif; ?>
                                            </div>

                                            <div class="col-md-6 mt-3" style="display:none;">
                                                <label><strong>Icon / Checklist Image</strong></label>
                                                <input type="file" name="checklist_image" class="form-control">
                                                <?php if (!empty($data['checklist_image'])): ?>
                                                    <img src="../assets/images/<?= $data['checklist_image'] ?>" class="mt-2" width="120">
                                                <?php endif; ?>
                                            </div>

                                        </div>
                                        <button type="submit" name="submit" class="btn btn-primary mt-3">Save</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- end page content -->
            </div>
          </div>
          <!-- end page-wrapper-inner -->

            <?php include('inc/footer_links.php'); ?>
        </div>
    </body>
</html>
