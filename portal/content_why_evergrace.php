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

                <!-- Left Sidenav -->
                <?php include('inc/left_sidebar.php'); ?>
                <!-- end left-sidenav-->

  <?php
                            // Assume $conn is already defined and connected
                            
                            // Fetch existing record (we'll assume only 1 record exists)
                            $query = "SELECT * FROM why_evergrace LIMIT 1";
                            $result = mysqli_query($conn, $query);
                            $data = mysqli_fetch_assoc($result);
                            ?>

                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                         <div class="row justify-content-center align-items-center">
                             <?php
                                if (isset($_POST['submit'])) {
                                    $white_heading = $_POST['white_heading'];
                                    $yellow_heading = $_POST['yellow_heading'];
                                    $main_content = $_POST['main_content'];
                                    $section_content = $_POST['section_content'];
                                    $left_column_heading = $_POST['left_column_heading'];
                                    $left_column_content = $_POST['left_column_content'];
                                
                                     $image_name = $data['right_column_image'] ?? '';
                                 
                                    // Image upload
                                    if (!empty($_FILES['right_column_image']['name'])) {
                                        $ext = pathinfo($_FILES['right_column_image']['name'], PATHINFO_EXTENSION);
                                        $new_image_name = 'donor_img_' . time() . '.' . $ext;
                                        $upload_path = 'assets/images/' . $new_image_name;
                                
                                        if (move_uploaded_file($_FILES['right_column_image']['tmp_name'], $upload_path)) {
                                            $image_name = $new_image_name;
                                        }
                                    }

                            // Assume $conn is already defined and connected
                            
                            // Fetch existing record (we'll assume only 1 record exists)
                            $query1= "SELECT * FROM why_evergrace LIMIT 1";
                            $result1 = mysqli_query($conn, $query1);
                            $data1 = mysqli_fetch_assoc($result1);
                
                                    // Check if record exists
                               if (mysqli_num_rows($result1)>0) {
    // Update query with placeholders
    $query = "UPDATE why_evergrace SET 
        white_heading = ?, 
        yellow_heading = ?, 
        main_content = ?, 
        section_content = ?, 
        left_column_heading = ?, 
        left_column_content = ?";

    // Check if image should be updated
    $params = [$white_heading, $yellow_heading, $main_content, $section_content, $left_column_heading, $left_column_content];

    if (!empty($image_name) && $image_name !== ($data['right_column_image'] ?? '')) {
        $query .= ", right_column_image = ?";
        $params[] = $image_name;
    }

    $query .= " WHERE id = ?";
    $params[] = $data['id'];

    // Prepare statement
    $stmt = mysqli_prepare($conn, $query);

    // Dynamically build the types string
    $types = str_repeat('s', count($params) - 1) . 'i'; // All strings except last (id)
    mysqli_stmt_bind_param($stmt, $types, ...$params);

} else {
    // Insert query with placeholders
    $query = "INSERT INTO why_evergrace 
        (white_heading, yellow_heading, main_content, section_content, left_column_heading, left_column_content, right_column_image)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'sssssss', 
        $white_heading, $yellow_heading, $main_content, $section_content,
        $left_column_heading, $left_column_content, $image_name
    );
}

// Execute the query
if (mysqli_stmt_execute($stmt)) {
    echo "<script> window.location=''; </script>";
} else {
    echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
}

                                }
                                ?>

                            <!-- FAQ List Table -->
                      
                            
                            <div class="col-12 mt-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">Tips for Donors Content</h4>
                                        <form method="POST" enctype="multipart/form-data">
                                            <div class="row">
                                                <div class="col-md-12">
                                                      <div class="form-group">
                                                            <label>White Heading</label>
                                                            <input type="text" name="white_heading" class="form-control" value="<?= htmlspecialchars($data['white_heading'] ?? '') ?>">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Yellow Heading</label>
                                                            <input type="text" name="yellow_heading" class="form-control" value="<?= htmlspecialchars($data['yellow_heading'] ?? '') ?>">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Main Content</label>
                                                            <textarea name="main_content" class="form-control" rows="4"><?= htmlspecialchars($data['main_content'] ?? '') ?></textarea>
                                                        </div>
                                                </div>
                                                <div class="col-md-12">
                                                     <div class="form-group">
                                                        <label>Section Content</label>
                                                        <textarea name="section_content" class="form-control" rows="4"><?= htmlspecialchars($data['section_content'] ?? '') ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Left Column Heading</label>
                                                            <input type="text" name="left_column_heading" class="form-control" value="<?= htmlspecialchars($data['left_column_heading'] ?? '') ?>">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Left Column Content</label>
                                                            <textarea name="left_column_content" class="form-control" rows="18"><?= htmlspecialchars($data['left_column_content'] ?? '') ?></textarea>
                                                        </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Right Column Image</label>
                                                         <input type="file" name="right_column_image" class="form-control" accept="image/*">
                                                        <br>
                                                        <?php if (!empty($data['right_column_image']) && file_exists('assets/images/' . $data['right_column_image'])): ?>
                                                            <img src="assets/images/<?= $data['right_column_image'] ?>" width="100%"><br><br>
                                                        <?php endif; ?>
                                                       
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