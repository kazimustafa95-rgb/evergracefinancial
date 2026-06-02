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
                $Q="SELECT * FROM home_page_content order by id desc limit 1";
                $re=mysqli_query($conn,$Q);
                $row=mysqli_fetch_assoc($re);
     
                ?>
                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                         <div class="row justify-content-center align-items-center">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title mt-0 mb-3">Update Home Page Content</h4>

                                        <form action="" method="POST" enctype="multipart/form-data">
                                            <div class="card">
                                                <div class="row justify-content-center align-items-center
                                                ">
                                                    <div class="col-md-6 text-center">
                                
                                                    <?php
                                                    if($row['banner_image']){
                                                        ?>
                                                        
                                                        <img id="bannerPreview" src="<?php echo $row['banner_image'] ?>" alt="Banner Image Preview" class="preview">
                                                        <?php 
                                                    }else{
                                                        ?>
                                                        <img id="bannerPreview" src="https://placehold.co/600x400" alt="Banner Image Preview" class="preview">
                                                        <?php
                                                    }
                                                    ?>
                                                        
                                                    </div>
                                                    <div class="col-md-6">
                                                        <!-- Banner Image -->
                                                            <div class="form-group">
                                                                <label for="bannerImage">Banner Image</label>
                                                                <input type="file" class="form-control" id="bannerImage" name="bannerImage" accept="image/*" onchange="previewImage(this, 'bannerPreview')" >
                                                            
                                                            </div>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                    
                                            <div class="row">
                                                <div class="col-md-12">
                                                        <div class="card p-4">
                                                            <h4>Three Boxes Section</h4>
                                                            <!-- Additional Section -->
                                                            <div class="form-group">
                                                                <label for="additionalHeading">Main Heading</label>
                                                                <input type="text" class="form-control" id="additionalHeading" value="<?php echo $row['heading'] ?>" name="heading" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="additionalContent">Mian Short Content</label>
                                                                <textarea class="form-control" id="additionalContent" name="shortContent" rows="4" required><?php echo $row['short_content'] ?></textarea>
                                                            </div>
                                                        </div>
                                                </div>
                                            <div class="col-md-4">
                                                <div class="card">
                                                    <div class="row">
                                                            <div class="col-12">
                                                                    <!-- Block 1 -->
                                                                    <div class="form-group">
                                                                        <div class="text-center" style="border:1px solid #e9e9e9">
                                                                            <img id="block1Preview" src="<?php echo $row['block1_image'] ?>" alt="Block 1 Image Preview" style="width:300px;height:200px;object-fit:contain;" class="preview">
                                                                        </div>
                                                                        <div class="px-4 pt-4">
                                                                            <label for="block1Image">Block 1 Image</label>
                                                                            <input type="file" class="form-control" id="block1Image"  name="block1Image" accept="image/*" onchange="previewImage(this, 'block1Preview')" >  
                                                                        </div>
                                                                    
                                                                    
                                                                    </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <!-- Heading -->
                                                                <div class="form-group  px-4 pt-2">
                                                                    <label for="heading">Heading</label>
                                                                    <input type="text" class="form-control" id="heading" value="<?php echo $row['block1_heading'] ?>" name="block1Heading" required>
                                                                </div>
                                                        </div>
                                                            <div class="col-12">
                                                                <!-- Short Content -->
                                                                <div class="form-group  px-4 pt-2">
                                                                    <label for="shortContent">Short Content</label>
                                                                    <textarea class="form-control" id="shortContent" name="block1Content" rows="4" required><?php echo $row['block1_content'] ?></textarea>
                                                                </div>
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                                <div class="col-md-4">
                                                <div class="card">
                                                    <div class="row">
                                                            <div class="col-12">
                                                                    <!-- Block 1 -->
                                                                    <div class="form-group">
                                                                        <div class="text-center" style="border:1px solid #e9e9e9">
                                                                            <img id="block2Preview"  src="<?php echo $row['block2_image'] ?>" alt="Block 2 Image Preview"  style="width:300px;height:200px;object-fit:contain;" class="preview">
                                                                        </div>
                                                                        <div class="px-4 pt-4">
                                                                        <label for="block2Image">Block 2 Image</label>
                                                                            <input type="file" class="form-control" id="block2Image" name="block2Image" accept="image/*" onchange="previewImage(this, 'block2Preview')" >
                                                                        </div>
                                                                    
                                                                    
                                                                    </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <!-- Heading -->
                                                                <div class="form-group  px-4 pt-2">
                                                                <label for="block2Heading">Block 2 Heading</label>
                                                                        <input type="text" class="form-control" id="block2Heading" name="block2Heading"  value="<?php echo $row['block2_heading'] ?>"  required>
                                                                </div>
                                                        </div>
                                                            <div class="col-12">
                                                                <!-- Short Content -->
                                                                <div class="form-group  px-4 pt-2">
                                                                    <label for="block2Content">Block 2 Content</label>
                                                                    <textarea class="form-control" id="block2Content" name="block2Content" rows="4" required><?php echo $row['block2_content'] ?></textarea>
                                                                </div>
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                                <div class="col-md-4">
                                                <div class="card">
                                                    <div class="row">
                                                            <div class="col-12">
                                                                    <!-- Block 1 -->
                                                                    <div class="form-group">
                                                                        <div class="text-center" style="border:1px solid #e9e9e9">
                                                                                        <img id="block3Preview" src="<?php echo $row['block3_image'] ?>"  style="width:300px;height:200px;object-fit:contain;" alt="Block 3 Image Preview" class="preview">
                                                                        </div>
                                                                        <div class="px-4 pt-4">
                                                                            <label for="block3Image">Block 3 Image</label>
                                                                            <input type="file" class="form-control" id="block3Image" name="block3Image" accept="image/*" onchange="previewImage(this, 'block3Preview')" >
                                                                        </div>
                                                                    
                                                                    
                                                                    </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <!-- Heading -->
                                                                <div class="form-group  px-4 pt-2">
                                                                                                <label for="block3Heading">Block 3 Heading</label>
                                                                    <input type="text" class="form-control" id="block3Heading" name="block3Heading" value="<?php echo $row['block3_heading'] ?>" required>
                                                                </div>
                                                        </div>
                                                            <div class="col-12">
                                                                <!-- Short Content -->
                                                                <div class="form-group  px-4 pt-2">
                                                                    <label for="block3Content">Block 3 Content</label>
                                                                <textarea class="form-control" id="block3Content" name="block3Content" rows="4" required><?php echo $row['block3_content'] ?></textarea>
                                                                </div>
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                            </div>

                                            <div class="card p-4">
                                                <h4>Filter section</h4>
                                                <!-- Additional Section -->
                                                <div class="form-group">
                                                    <label for="additionalHeading">Additional Heading</label>
                                                    <input type="text" class="form-control" id="additionalHeading" value="<?php echo $row['additional_heading'] ?>" name="additionalHeading" required>
                                                </div>
                                                <div class="form-group">
                                                    <label for="additionalContent">Additional Content</label>
                                                    <textarea class="form-control" id="additionalContent" name="additionalContent" rows="4" required><?php echo $row['additional_content'] ?></textarea>
                                                </div>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="font-weight-bold d-block mb-2">Show Complete Fundraiser Section?</label>
                                                <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                                    <label class="btn btn-outline-success mr-2 custom-radio <?php if($row['complete_fundraiser_section']=='1'){ echo "active"; } ?>">
                                                        <input type="radio" name="fundraiser_sec" id="fundraiser_sec_yes" <?php if($row['complete_fundraiser_section']=='1'){ echo "checked"; } ?> value="1" autocomplete="off"> Yes
                                                    </label>
                                                    <label class="btn btn-outline-danger custom-radio <?php if($row['complete_fundraiser_section']=='0'){ echo "active"; } ?>">
                                                        <input type="radio" name="fundraiser_sec" id="fundraiser_sec_no" <?php if($row['complete_fundraiser_section']=='0'){ echo "checked"; } ?> value="0" autocomplete="off"> No
                                                    </label>
                                                </div>
                                            </div>

                                            <button type="submit" name="update" class="btn btn-primary">Update Content</button>
                                        </form>
                                    </div><!-- end card-body -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                        </div><!-- end row -->
                    </div><!-- container -->
                    <?php include('inc/footer.php') ?>
                </div>
                <!-- end page content -->
            </div>
        </div>
        <!-- end page-wrapper -->

      <?php include('inc/footer_links.php'); ?>
      

<script>
    function previewImage(input, previewId) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById(previewId).src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
<?php
if(isset($_POST['update'])){

    // DB connection (assumed you already have $conn)
    // include 'db_connection.php'; // If needed

    // Get data from POST request
    $heading = $_POST['heading'];
    $shortContent = $_POST['shortContent'];
    $block1Heading = $_POST['block1Heading'];
    $block1Content = $_POST['block1Content'];
    $block2Heading = $_POST['block2Heading'];
    $block2Content = $_POST['block2Content'];
    $block3Heading = $_POST['block3Heading'];
    $block3Content = $_POST['block3Content'];
    $additionalHeading = $_POST['additionalHeading'];
    $additionalContent = $_POST['additionalContent'];
    $additionalContent = $_POST['additionalContent'];
    $fundraiser_sec = $_POST['fundraiser_sec'];

    // Update fundraiser section visibility
    $updateFundraiserSecQuery = "UPDATE home_page_content SET complete_fundraiser_section = '$fundraiser_sec' WHERE id = 1";
    mysqli_query($conn, $updateFundraiserSecQuery);

    // Function to handle image upload
    function uploadImage($imageField) {
        if (!empty($_FILES[$imageField]['name'])) {
            $imageName = $_FILES[$imageField]['name'];
            $imageTmp = $_FILES[$imageField]['tmp_name'];
            $imageExtension = pathinfo($imageName, PATHINFO_EXTENSION);
            $uniqueName = uniqid() . '.' . $imageExtension;
            $uploadDir = 'assets/images/';
            $targetPath = $uploadDir . $uniqueName;

            move_uploaded_file($imageTmp, $targetPath);
            return $targetPath;
        }
        return false; // No image uploaded
    }

    // Upload images only if present
    $bannerImagePath = uploadImage('bannerImage');
    $block1ImagePath = uploadImage('block1Image');
    $block2ImagePath = uploadImage('block2Image');
    $block3ImagePath = uploadImage('block3Image');

    // Check if record already exists in the database
    $query = "SELECT * FROM home_page_content WHERE id = 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // Record exists, update it dynamically
        $updateFields = [];

        if ($bannerImagePath) $updateFields[] = "banner_image = '$bannerImagePath'";
        $updateFields[] = "heading = '$heading'";
        $updateFields[] = "short_content = '$shortContent'";
        if ($block1ImagePath) $updateFields[] = "block1_image = '$block1ImagePath'";
        $updateFields[] = "block1_heading = '$block1Heading'";
        $updateFields[] = "block1_content = '$block1Content'";
        if ($block2ImagePath) $updateFields[] = "block2_image = '$block2ImagePath'";
        $updateFields[] = "block2_heading = '$block2Heading'";
        $updateFields[] = "block2_content = '$block2Content'";
        if ($block3ImagePath) $updateFields[] = "block3_image = '$block3ImagePath'";
        $updateFields[] = "block3_heading = '$block3Heading'";
        $updateFields[] = "block3_content = '$block3Content'";
        $updateFields[] = "additional_heading = '$additionalHeading'";
        $updateFields[] = "additional_content = '$additionalContent'";

        // Build and run the update query
        $updateQuery = "UPDATE home_page_content SET " . implode(', ', $updateFields) . " WHERE id = 1";

        if (mysqli_query($conn, $updateQuery)) {
                 echo "<script> window.location='?status=true'; </script>";
        } else {
           echo "<script> window.location='?status=false'; </script>";
        }

    } else {
        // No record exists, insert new record
        $insertQuery = "INSERT INTO home_page_content (
            banner_image, heading, short_content, 
            block1_image, block1_heading, block1_content, 
            block2_image, block2_heading, block2_content, 
            block3_image, block3_heading, block3_content, 
            additional_heading, additional_content
        ) VALUES (
            '$bannerImagePath', '$heading', '$shortContent', 
            '$block1ImagePath', '$block1Heading', '$block1Content', 
            '$block2ImagePath', '$block2Heading', '$block2Content', 
            '$block3ImagePath', '$block3Heading', '$block3Content', 
            '$additionalHeading', '$additionalContent'
        )";

        if (mysqli_query($conn, $insertQuery)) {
            echo "<script> window.location='?status=true'; </script>";
        } else {
            echo "<script> window.location='?status=false'; </script>";
        }
    }

}
?>


    </body>
</html>