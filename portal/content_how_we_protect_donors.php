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
        width:300px;
        height: 350px;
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

                <!-- Left Sidenav -->
                <?php include('inc/left_sidebar.php'); ?>
                <!-- end left-sidenav-->

  <?php
                            // Assume $conn is already defined and connected
                            
                            // Fetch existing record (we'll assume only 1 record exists)
                            $query = "SELECT * FROM content_how_we_protect_doners LIMIT 1";
                            $result = mysqli_query($conn, $query);
                            $data = mysqli_fetch_assoc($result);
                            ?>

                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                         <div class="row justify-content-center align-items-center">
                             <?php
                                if (isset($_POST['submit'])) {
                                    // Collect posted fields (trimmed)
                            $fieldNames = [
                                        'white_heading','yellow_heading','main_content','section_content',
                                        'left_column_heading','left_column_content',
                                        'step1_title','step1_desc','step2_title','step2_desc','step3_title','step3_desc','step4_title','step4_desc',
                                        'bills_title','bills_desc','bills_list',
                                        'trust_title','trust_desc',
                                        'verify_title','verify_subtitle',
                                        'verify_verified_title','verify_verified_desc',
                                        'verify_new_title','verify_new_desc',
                                        'verify_rejected_title','verify_rejected_desc',
                                        'why_title','why_list'
                                    ];
                                    $fields = [];
                                    foreach ($fieldNames as $fname) {
                                        $fields[$fname] = trim($_POST[$fname] ?? '');
                                    }
                                
                                    // Handle uploads
                                    $image_name = $data['right_column_image'] ?? '';
                                    if (!empty($_FILES['right_column_image']['name'])) {
                                        $ext = pathinfo($_FILES['right_column_image']['name'], PATHINFO_EXTENSION);
                                        $new_image_name = 'donor_img_' . time() . '.' . $ext;
                                        $upload_path = '../assets/images/' . $new_image_name;
                                        if (move_uploaded_file($_FILES['right_column_image']['tmp_name'], $upload_path)) {
                                            $image_name = $new_image_name;
                                        }
                                    }

                                    $verify_verified_img = $data['verify_verified_img'] ?? '';
                                    if (!empty($_FILES['verify_verified_img']['name'])) {
                                        $ext = pathinfo($_FILES['verify_verified_img']['name'], PATHINFO_EXTENSION);
                                        $new_name = 'donor_verify_verified_' . time() . '.' . $ext;
                                        $upload_path = '../assets/images/' . $new_name;
                                        if (move_uploaded_file($_FILES['verify_verified_img']['tmp_name'], $upload_path)) {
                                            $verify_verified_img = $new_name;
                                        }
                                    }

                                    $verify_new_img = $data['verify_new_img'] ?? '';
                                    if (!empty($_FILES['verify_new_img']['name'])) {
                                        $ext = pathinfo($_FILES['verify_new_img']['name'], PATHINFO_EXTENSION);
                                        $new_name = 'donor_verify_new_' . time() . '.' . $ext;
                                        $upload_path = '../assets/images/' . $new_name;
                                        if (move_uploaded_file($_FILES['verify_new_img']['tmp_name'], $upload_path)) {
                                            $verify_new_img = $new_name;
                                        }
                                    }

                                    $verify_rejected_img = $data['verify_rejected_img'] ?? '';
                                    if (!empty($_FILES['verify_rejected_img']['name'])) {
                                        $ext = pathinfo($_FILES['verify_rejected_img']['name'], PATHINFO_EXTENSION);
                                        $new_name = 'donor_verify_rejected_' . time() . '.' . $ext;
                                        $upload_path = '../assets/images/' . $new_name;
                                        if (move_uploaded_file($_FILES['verify_rejected_img']['tmp_name'], $upload_path)) {
                                            $verify_rejected_img = $new_name;
                                        }
                                    }

                                    // Build insert/update
                                    $isUpdate = !empty($data);
                                    $placeholders = [];
                                    $types = '';
                                    $values = [];
                                    foreach ($fields as $v) {
                                        $placeholders[] = '?';
                                        $types .= 's';
                                        $values[] = $v;
                                    }
                                    // include image columns
                                    $imgFields = [
                                        'right_column_image' => $image_name,
                                        'verify_verified_img' => $verify_verified_img,
                                        'verify_new_img' => $verify_new_img,
                                        'verify_rejected_img' => $verify_rejected_img
                                    ];
                                    foreach ($imgFields as $imgVal) {
                                        $placeholders[] = '?';
                                        $types .= 's';
                                        $values[] = $imgVal;
                                    }

                                    if ($isUpdate) {
                                        $setParts = [];
                                        $i = 0;
                                        foreach (array_keys($fields) as $col) {
                                            $setParts[] = "$col = ?";
                                            $i++;
                                        }
                                        foreach (array_keys($imgFields) as $col) {
                                            $setParts[] = "$col = ?";
                                        }
                                        $sql = "UPDATE content_how_we_protect_doners SET ".implode(', ', $setParts)." WHERE id = ?";
                                        $types .= 'i';
                                        $values[] = (int)$data['id'];
                                    } else {
                                        $cols = array_keys($fields);
                                        $cols = array_merge($cols, array_keys($imgFields));
                                        $sql = "INSERT INTO content_how_we_protect_doners (".implode(', ', $cols).") VALUES (".implode(', ', $placeholders).")";
                                    }

                                    $stmt = mysqli_prepare($conn, $sql);
                                    if ($stmt === false) {
                                        echo "<div class='alert alert-danger'>Error preparing statement: " . mysqli_error($conn) . "</div>";
                                    } else {
                                        mysqli_stmt_bind_param($stmt, $types, ...$values);
                                        if (mysqli_stmt_execute($stmt)) {
                                            echo "<script> window.location=''; </script>";
                                        } else {
                                            echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
                                        }
                                    }
                                }
                                ?>

                            <!-- FAQ List Table -->
                      
                            
                            <div class="col-12 mt-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">How We Protect Donors - CMS</h4>
                                        <form method="POST" enctype="multipart/form-data">
                                            <div class="row">
                                                <div class="col-md-12 mb-3">
                                                    <div class="form-group">
                                                        <label>White Heading</label>
                                                        <input type="text" name="white_heading" class="form-control" value="<?= htmlspecialchars($data['white_heading'] ?? '') ?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Yellow Heading</label>
                                                        <input type="text" name="yellow_heading" class="form-control" value="<?= htmlspecialchars($data['yellow_heading'] ?? '') ?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Hero/Main Content</label>
                                                        <textarea name="main_content" class="form-control" rows="3"><?= htmlspecialchars($data['main_content'] ?? '') ?></textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Section Subtitle (under H2)</label>
                                                        <textarea name="section_content" class="form-control" rows="3"><?= htmlspecialchars($data['section_content'] ?? '') ?></textarea>
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <h5 class="mt-3">Review Steps (left column)</h5>
                                                </div>
                                                <?php for($i=1;$i<=4;$i++): ?>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Step <?= $i ?> Title</label>
                                                            <input type="text" name="step<?= $i ?>_title" class="form-control" value="<?= htmlspecialchars($data["step{$i}_title"] ?? '') ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Step <?= $i ?> Description</label>
                                                            <textarea name="step<?= $i ?>_desc" class="form-control" rows="2"><?= htmlspecialchars($data["step{$i}_desc"] ?? '') ?></textarea>
                                                        </div>
                                                    </div>
                                                <?php endfor; ?>

                                                <div class="col-md-6">
                                                    <h5 class="mt-4">Bills Categorized Card</h5>
                                                    <div class="form-group">
                                                        <label>Card Title</label>
                                                        <input type="text" name="bills_title" class="form-control" value="<?= htmlspecialchars($data['bills_title'] ?? '') ?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Card Subtitle</label>
                                                        <textarea name="bills_desc" class="form-control" rows="2"><?= htmlspecialchars($data['bills_desc'] ?? '') ?></textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Categories (one per line)</label>
                                                        <textarea name="bills_list" class="form-control" rows="4"><?= htmlspecialchars($data['bills_list'] ?? '') ?></textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Built for Trust Title</label>
                                                        <input type="text" name="trust_title" class="form-control" value="<?= htmlspecialchars($data['trust_title'] ?? '') ?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Built for Trust Description</label>
                                                        <textarea name="trust_desc" class="form-control" rows="3"><?= htmlspecialchars($data['trust_desc'] ?? '') ?></textarea>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <h5 class="mt-4">Verification Card</h5>
                                                    <div class="form-group">
                                                        <label>Card Title</label>
                                                        <input type="text" name="verify_title" class="form-control" value="<?= htmlspecialchars($data['verify_title'] ?? '') ?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Card Subtitle</label>
                                                        <textarea name="verify_subtitle" class="form-control" rows="2"><?= htmlspecialchars($data['verify_subtitle'] ?? '') ?></textarea>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12"><h6 class="mt-3">Verification Items</h6></div>
                                                        <div class="col-md-6">
                                                            <label>Verified Providers Title</label>
                                                            <input type="text" name="verify_verified_title" class="form-control" value="<?= htmlspecialchars($data['verify_verified_title'] ?? '') ?>">
                                                            <label class="mt-2">Verified Providers Description</label>
                                                            <textarea name="verify_verified_desc" class="form-control" rows="2"><?= htmlspecialchars($data['verify_verified_desc'] ?? '') ?></textarea>
                                                            <label class="mt-2">Verified Providers Icon</label>
                                                            <input type="file" name="verify_verified_img" class="form-control" accept="image/*">
                                                            <?php if (!empty($data['verify_verified_img']) && file_exists('../assets/images/' . $data['verify_verified_img'])): ?>
                                                                <img src="../assets/images/<?= $data['verify_verified_img'] ?>" width="120" class="mt-2"><br>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label>New Providers Title</label>
                                                            <input type="text" name="verify_new_title" class="form-control" value="<?= htmlspecialchars($data['verify_new_title'] ?? '') ?>">
                                                            <label class="mt-2">New Providers Description</label>
                                                            <textarea name="verify_new_desc" class="form-control" rows="2"><?= htmlspecialchars($data['verify_new_desc'] ?? '') ?></textarea>
                                                            <label class="mt-2">New Providers Icon</label>
                                                            <input type="file" name="verify_new_img" class="form-control" accept="image/*">
                                                            <?php if (!empty($data['verify_new_img']) && file_exists('../assets/images/' . $data['verify_new_img'])): ?>
                                                                <img src="../assets/images/<?= $data['verify_new_img'] ?>" width="120" class="mt-2"><br>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="col-md-6 mt-3">
                                                            <label>Rejected Providers Title</label>
                                                            <input type="text" name="verify_rejected_title" class="form-control" value="<?= htmlspecialchars($data['verify_rejected_title'] ?? '') ?>">
                                                            <label class="mt-2">Rejected Providers Description</label>
                                                            <textarea name="verify_rejected_desc" class="form-control" rows="2"><?= htmlspecialchars($data['verify_rejected_desc'] ?? '') ?></textarea>
                                                            <label class="mt-2">Rejected Providers Icon</label>
                                                            <input type="file" name="verify_rejected_img" class="form-control" accept="image/*">
                                                            <?php if (!empty($data['verify_rejected_img']) && file_exists('../assets/images/' . $data['verify_rejected_img'])): ?>
                                                                <img src="../assets/images/<?= $data['verify_rejected_img'] ?>" width="120" class="mt-2"><br>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="col-md-6 mt-3">
                                                            <label>Right Column Image (optional)</label>
                                                            <input type="file" name="right_column_image" class="form-control" accept="image/*">
                                                            <br>
                                                            <?php if (!empty($data['right_column_image']) && file_exists('../assets/images/' . $data['right_column_image'])): ?>
                                                                <img src="../assets/images/<?= $data['right_column_image'] ?>" width="100%"><br><br>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <h5 class="mt-4">Why This Matters (bullet list)</h5>
                                                    <div class="form-group">
                                                        <label>Heading</label>
                                                        <input type="text" name="why_title" class="form-control" value="<?= htmlspecialchars($data['why_title'] ?? '') ?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Bullet Points (one per line)</label>
                                                        <textarea name="why_list" class="form-control" rows="5"><?= htmlspecialchars($data['why_list'] ?? '') ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                          
                                           
                                           
                                         
                                            <button type="submit" name="submit" class="btn btn-primary">Save</button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </div><!-- end row -->
                    </div><!-- container -->
                    <?php include('inc/footer.php') ?>
                </div>
                <!-- end page content -->
            </div>
        </div>
        <!-- end page-wrapper -->

      <?php include('inc/footer_links.php'); ?>
     
    </body>
</html>
