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
        width:100%;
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
if (isset($_POST['submit'])) {

    // helpers
    function esc($conn, $val) { return mysqli_real_escape_string($conn, $val); }
    // returns SQL-literal NULL for empty values, else quoted/escaped string
    function q($conn, $val) {
        if (!isset($val)) return "NULL";
        $val = is_string($val) ? trim($val) : $val;
        return ($val === '' || $val === null) ? "NULL" : ("'".mysqli_real_escape_string($conn, $val)."'");
    }

    // main heading/content (kept for future if used elsewhere)
    $main_heading = $_POST['heading'] ?? null;
    $main_content = $_POST['content'] ?? null;

    // STEP FIELDS (existing)
    $heading_one   = $_POST['heading_one']   ?? null; $content_one   = $_POST['content_one']   ?? null;
    $heading_two   = $_POST['heading_two']   ?? null; $content_two   = $_POST['content_two']   ?? null;
    $heading_three = $_POST['heading_three'] ?? null; $content_three = $_POST['content_three'] ?? null;
    $heading_four  = $_POST['heading_four']  ?? null; $content_four  = $_POST['content_four']  ?? null;
    $heading_five  = $_POST['heading_five']  ?? null; $content_five  = $_POST['content_five']  ?? null;
    $heading_six   = $_POST['heading_six']   ?? null; $content_six   = $_POST['content_six']   ?? null;
    $heading_seven = $_POST['heading_seven'] ?? null; $content_seven = $_POST['content_seven'] ?? null;
    $heading_eight = $_POST['heading_eight'] ?? null; $content_eight = $_POST['content_eight'] ?? null;
    $heading_nine  = $_POST['heading_nine']  ?? null; $content_nine  = $_POST['content_nine']  ?? null;
    $heading_ten   = $_POST['heading_ten']   ?? null; $content_ten   = $_POST['content_ten']   ?? null;
    $heading_eleven= $_POST['heading_eleven']?? null; $content_eleven= $_POST['content_eleven']?? null;
    $heading_tweleve= $_POST['heading_tweleve']?? null; $content_tweleve= $_POST['content_tweleve']?? null;

    // NEW “second” fields (nullable)
    $heading_one_2    = $_POST['heading_one_2']    ?? null; $content_one_2    = $_POST['content_one_2']    ?? null;
    $heading_two_2    = $_POST['heading_two_2']    ?? null; $content_two_2    = $_POST['content_two_2']    ?? null;
    $heading_three_2  = $_POST['heading_three_2']  ?? null; $content_three_2  = $_POST['content_three_2']  ?? null; $explanatory_three_2  = $_POST['explanatory_three_2']  ?? null;
    $heading_four_2   = $_POST['heading_four_2']   ?? null; $content_four_2   = $_POST['content_four_2']   ?? null;
    $heading_five_2   = $_POST['heading_five_2']   ?? null; $content_five_2   = $_POST['content_five_2']   ?? null;
    $heading_six_2    = $_POST['heading_six_2']    ?? null; $content_six_2    = $_POST['content_six_2']    ?? null;
    $heading_seven_2  = $_POST['heading_seven_2']  ?? null; $content_seven_2  = $_POST['content_seven_2']  ?? null;
    $heading_eight_2  = $_POST['heading_eight_2']  ?? null; $content_eight_2  = $_POST['content_eight_2']  ?? null;
    $heading_nine_2   = $_POST['heading_nine_2']   ?? null; $content_nine_2   = $_POST['content_nine_2']   ?? null;
    $heading_ten_2    = $_POST['heading_ten_2']    ?? null; $content_ten_2    = $_POST['content_ten_2']    ?? null;
    $heading_eleven_2 = $_POST['heading_eleven_2'] ?? null; $content_eleven_2 = $_POST['content_eleven_2'] ?? null;
    $heading_tweleve_2= $_POST['heading_tweleve_2']?? null; $content_tweleve_2= $_POST['content_tweleve_2']?? null;

    $confirmation_text    = $_POST['confirmation_text']    ?? null; $confirmation_text_info    = $_POST['confirmation_text_info']    ?? null;

    // IMAGES (existing behavior)
    $image_one=$image_two=$image_three=$image_four=$image_five=$image_six=
    $image_seven=$image_eight=$image_nine=$image_ten=$image_eleven=$image_tweleve=null;

    function handle_image($key){
        if (!empty($_FILES[$key]['name'])) {
            $target = 'assets/images/' . time() . '_' . basename($_FILES[$key]['name']);
            @move_uploaded_file($_FILES[$key]['tmp_name'], $target);
            return $target;
        }
        return null;
    }
    $image_one     = handle_image('image_one');
    $image_two     = handle_image('image_two');
    $image_three   = handle_image('image_three');
    $image_four    = handle_image('image_four');
    $image_five    = handle_image('image_five');
    $image_six     = handle_image('image_six');
    $image_seven   = handle_image('image_seven');
    $image_eight   = handle_image('image_eight');
    $image_nine    = handle_image('image_nine');
    $image_ten     = handle_image('image_ten');
    $image_eleven  = handle_image('image_eleven');
    $image_tweleve = handle_image('image_tweleve');

    // Upsert
    $Q = "SELECT id FROM fundraiser_step_form LIMIT 1";
    $check = mysqli_query($conn, $Q);

    if ($check && mysqli_num_rows($check) > 0) {
        $row = mysqli_fetch_assoc($check);
        $id = (int)$row['id'];

        $sql = "UPDATE fundraiser_step_form SET 
            heading_one = ".q($conn,$heading_one).", content_one = ".q($conn,$content_one).",
            heading_two = ".q($conn,$heading_two).", content_two = ".q($conn,$content_two).",
            heading_three = ".q($conn,$heading_three).", content_three = ".q($conn,$content_three).",
            heading_four = ".q($conn,$heading_four).", content_four = ".q($conn,$content_four).",
            heading_five = ".q($conn,$heading_five).", content_five = ".q($conn,$content_five).",
            heading_six = ".q($conn,$heading_six).", content_six = ".q($conn,$content_six).",
            heading_seven = ".q($conn,$heading_seven).", content_seven = ".q($conn,$content_seven).",
            heading_eight = ".q($conn,$heading_eight).", content_eight = ".q($conn,$content_eight).",
            heading_nine = ".q($conn,$heading_nine).", content_nine = ".q($conn,$content_nine).",
            heading_ten = ".q($conn,$heading_ten).", content_ten = ".q($conn,$content_ten).",
            heading_eleven = ".q($conn,$heading_eleven).", content_eleven = ".q($conn,$content_eleven).",
            heading_tweleve = ".q($conn,$heading_tweleve).", content_tweleve = ".q($conn,$content_tweleve).",

            -- new second fields
            heading_one_2 = ".q($conn,$heading_one_2).", content_one_2 = ".q($conn,$content_one_2).",
            confirmation_text = ".q($conn,$confirmation_text).", confirmation_text_info = ".q($conn,$confirmation_text_info).",
            heading_two_2 = ".q($conn,$heading_two_2).", content_two_2 = ".q($conn,$content_two_2).",
            heading_three_2 = ".q($conn,$heading_three_2).", content_three_2 = ".q($conn,$content_three_2).", explanatory_three_2 = ".q($conn,$explanatory_three_2).",
            heading_four_2 = ".q($conn,$heading_four_2).", content_four_2 = ".q($conn,$content_four_2).",
            heading_five_2 = ".q($conn,$heading_five_2).", content_five_2 = ".q($conn,$content_five_2).",
            heading_six_2 = ".q($conn,$heading_six_2).", content_six_2 = ".q($conn,$content_six_2).",
            heading_seven_2 = ".q($conn,$heading_seven_2).", content_seven_2 = ".q($conn,$content_seven_2).",
            heading_eight_2 = ".q($conn,$heading_eight_2).", content_eight_2 = ".q($conn,$content_eight_2).",
            heading_nine_2 = ".q($conn,$heading_nine_2).", content_nine_2 = ".q($conn,$content_nine_2).",
            heading_ten_2 = ".q($conn,$heading_ten_2).", content_ten_2 = ".q($conn,$content_ten_2).",
            heading_eleven_2 = ".q($conn,$heading_eleven_2).", content_eleven_2 = ".q($conn,$content_eleven_2).",
            heading_tweleve_2 = ".q($conn,$heading_tweleve_2).", content_tweleve_2 = ".q($conn,$content_tweleve_2)."
        ";

        // append images only if newly uploaded
        if ($image_one)     $sql .= ", image_one = '".esc($conn,$image_one)."'";
        if ($image_two)     $sql .= ", image_two = '".esc($conn,$image_two)."'";
        if ($image_three)   $sql .= ", image_three = '".esc($conn,$image_three)."'";
        if ($image_four)    $sql .= ", image_four = '".esc($conn,$image_four)."'";
        if ($image_five)    $sql .= ", image_five = '".esc($conn,$image_five)."'";
        if ($image_six)     $sql .= ", image_six = '".esc($conn,$image_six)."'";
        if ($image_seven)   $sql .= ", image_seven = '".esc($conn,$image_seven)."'";
        if ($image_eight)   $sql .= ", image_eight = '".esc($conn,$image_eight)."'";
        if ($image_nine)    $sql .= ", image_nine = '".esc($conn,$image_nine)."'";
        if ($image_ten)     $sql .= ", image_ten = '".esc($conn,$image_ten)."'";
        if ($image_eleven)  $sql .= ", image_eleven = '".esc($conn,$image_eleven)."'";
        if ($image_tweleve) $sql .= ", image_tweleve = '".esc($conn,$image_tweleve)."'";

        $sql .= " WHERE id = $id";

        mysqli_query($conn, $sql);
        echo "<script> window.location='' </script>";

    } else {
        // INSERT
        $sql = "INSERT INTO fundraiser_step_form (
            image_one, heading_one, content_one, heading_one_2, content_one_2,confirmation_text,confirmation_text_info
            image_two, heading_two, content_two, heading_two_2, content_two_2,
            image_three, heading_three, content_three, heading_three_2, content_three_2, explanatory_three_2,
            image_four, heading_four, content_four, heading_four_2, content_four_2,
            image_five, heading_five, content_five, heading_five_2, content_five_2,
            image_six, heading_six, content_six, heading_six_2, content_six_2,
            image_seven, heading_seven, content_seven, heading_seven_2, content_seven_2,
            image_eight, heading_eight, content_eight, heading_eight_2, content_eight_2,
            image_nine, heading_nine, content_nine, heading_nine_2, content_nine_2,
            image_ten, heading_ten, content_ten, heading_ten_2, content_ten_2,
            image_eleven, heading_eleven, content_eleven, heading_eleven_2, content_eleven_2,
            image_tweleve, heading_tweleve, content_tweleve, heading_tweleve_2, content_tweleve_2
        ) VALUES (
            ".q($conn,$image_one).", ".q($conn,$heading_one).", ".q($conn,$content_one).", ".q($conn,$heading_one_2).", ".q($conn,$content_one_2).", ".q($conn,$confirmation_text).", ".q($conn,$confirmation_text_info).",
            ".q($conn,$image_two).", ".q($conn,$heading_two).", ".q($conn,$content_two).", ".q($conn,$heading_two_2).", ".q($conn,$content_two_2).",
            ".q($conn,$image_three).", ".q($conn,$heading_three).", ".q($conn,$content_three).", ".q($conn,$heading_three_2).", ".q($conn,$content_three_2).q($conn,$explanatory_three_2).",
            ".q($conn,$image_four).", ".q($conn,$heading_four).", ".q($conn,$content_four).", ".q($conn,$heading_four_2).", ".q($conn,$content_four_2).",
            ".q($conn,$image_five).", ".q($conn,$heading_five).", ".q($conn,$content_five).", ".q($conn,$heading_five_2).", ".q($conn,$content_five_2).",
            ".q($conn,$image_six).", ".q($conn,$heading_six).", ".q($conn,$content_six).", ".q($conn,$heading_six_2).", ".q($conn,$content_six_2).",
            ".q($conn,$image_seven).", ".q($conn,$heading_seven).", ".q($conn,$content_seven).", ".q($conn,$heading_seven_2).", ".q($conn,$content_seven_2).",
            ".q($conn,$image_eight).", ".q($conn,$heading_eight).", ".q($conn,$content_eight).", ".q($conn,$heading_eight_2).", ".q($conn,$content_eight_2).",
            ".q($conn,$image_nine).", ".q($conn,$heading_nine).", ".q($conn,$content_nine).", ".q($conn,$heading_nine_2).", ".q($conn,$content_nine_2).",
            ".q($conn,$image_ten).", ".q($conn,$heading_ten).", ".q($conn,$content_ten).", ".q($conn,$heading_ten_2).", ".q($conn,$content_ten_2).",
            ".q($conn,$image_eleven).", ".q($conn,$heading_eleven).", ".q($conn,$content_eleven).", ".q($conn,$heading_eleven_2).", ".q($conn,$content_eleven_2).",
            ".q($conn,$image_tweleve).", ".q($conn,$heading_tweleve).", ".q($conn,$content_tweleve).", ".q($conn,$heading_tweleve_2).", ".q($conn,$content_tweleve_2)."
        )";

        mysqli_query($conn, $sql);
        echo "<script> window.location='' </script>";
    }
}
?>


                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                         <div class="row justify-content-center align-items-center">
                            <!-- FAQ List Table -->
                      <div class="col-12 mt-4">
                     <?php 
                     // Check if data exists
                    $Q = "SELECT * FROM fundraiser_step_form LIMIT 1";
                    $check = mysqli_query($conn, $Q);
                     $row=mysqli_fetch_assoc($check);
                     ?>     
    <div class="card">
        <div class="card-body">
            <h4 class="header-title">Fundraise Steps Content Content</h4>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="row">
              
                     <div class="card w-100 mt-3">
                        <div class="card-header"><h3>Step 1</h3></div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                <!-- 1) Image Preview (unchanged) -->
                                <div class="col-md-3">
                                    <?php if(!empty($row['image_one'])) { ?>
                                    <img src="<?php echo $row['image_one']; ?>" style="width:100%;">
                                    <?php } else { ?>
                                    <img src="https://placehold.co/400x400">
                                    <?php } ?>
                                </div>

                                <!-- 2) Image input + primary heading/content (moved here) -->
                                <div class="col-md-5">
                                    <div class="form-group">
                                    <label for="image_one">Image:</label>
                                    <input type="file" name="image_one" id="image_one" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="heading_one">Heading (primary):</label>
                                    <input type="text" name="heading_one" id="heading_one"
                                            value="<?php echo htmlspecialchars($row['heading_one'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_one">Content (primary):</label>
                                    <textarea name="content_one" id="content_one" class="form-control"><?php echo htmlspecialchars($row['content_one'] ?? ''); ?></textarea>
                                    </div>
                                </div>

                                <!-- 3) NEW second heading/content -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <label for="heading_one_2">Second Heading (optional):</label>
                                    <input type="text" name="heading_one_2" id="heading_one_2"
                                            value="<?php echo htmlspecialchars($row['heading_one_2'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_one_2">Second Content (optional):</label>
                                    <textarea name="content_one_2" id="content_one_2" class="form-control"><?php echo htmlspecialchars($row['content_one_2'] ?? ''); ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="confirmation_text">Confirmation text:</label>
                                        <input type="text" name="confirmation_text" id="confirmation_text"
                                            value="<?php echo htmlspecialchars($row['confirmation_text'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="confirmation_text_info">Confirmation text (info):</label>
                                        <input type="text" name="confirmation_text_info" id="confirmation_text_info"
                                            value="<?php echo htmlspecialchars($row['confirmation_text_info'] ?? ''); ?>" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card w-100 mt-3">
                        <div class="card-header"><h3>Step 2</h3></div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                <div class="col-md-3">
                                    <?php if(!empty($row['image_two'])) { ?>
                                    <img src="<?php echo $row['image_two']; ?>" style="width:100%;">
                                    <?php } else { ?>
                                    <img src="https://placehold.co/400x400">
                                    <?php } ?>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                    <label for="image_two">Image:</label>
                                    <input type="file" name="image_two" id="image_two" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="heading_two">Heading (primary):</label>
                                    <input type="text" name="heading_two" id="heading_two"
                                            value="<?php echo htmlspecialchars($row['heading_two'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_two">Content (primary):</label>
                                    <textarea name="content_two" id="content_two" class="form-control"><?php echo htmlspecialchars($row['content_two'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <label for="heading_two_2">Second Heading (optional):</label>
                                    <input type="text" name="heading_two_2" id="heading_two_2"
                                            value="<?php echo htmlspecialchars($row['heading_two_2'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_two_2">Second Content (optional):</label>
                                    <textarea name="content_two_2" id="content_two_2" class="form-control"><?php echo htmlspecialchars($row['content_two_2'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card w-100 mt-3">
                        <div class="card-header"><h3>Step 3</h3></div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                <div class="col-md-3">
                                    <?php if(!empty($row['image_three'])) { ?>
                                    <img src="<?php echo $row['image_three']; ?>" style="width:100%;">
                                    <?php } else { ?>
                                    <img src="https://placehold.co/400x400">
                                    <?php } ?>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                    <label for="image_three">Image:</label>
                                    <input type="file" name="image_three" id="image_three" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="heading_three">Heading (primary):</label>
                                    <input type="text" name="heading_three" id="heading_three"
                                            value="<?php echo htmlspecialchars($row['heading_three'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_three">Content (primary):</label>
                                    <textarea name="content_three" id="content_three" class="form-control"><?php echo htmlspecialchars($row['content_three'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <label for="heading_three_2">Second Heading (optional):</label>
                                    <input type="text" name="heading_three_2" id="heading_three_2"
                                            value="<?php echo htmlspecialchars($row['heading_three_2'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_three_2">Second Content (optional):</label>
                                    <textarea name="content_three_2" id="content_three_2" class="form-control"><?php echo htmlspecialchars($row['content_three_2'] ?? ''); ?></textarea>
                                    </div>
                                    <div class="form-group">
                                    <label for="explanatory_three_2">Explanatory text (hover):</label>
                                    <textarea name="explanatory_three_2" id="explanatory_three_2" class="form-control"><?php echo htmlspecialchars($row['explanatory_three_2'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card w-100 mt-3">
                        <div class="card-header"><h3>Step 4</h3></div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                <div class="col-md-3">
                                    <?php if(!empty($row['image_four'])) { ?>
                                    <img src="<?php echo $row['image_four']; ?>" style="width:100%;">
                                    <?php } else { ?>
                                    <img src="https://placehold.co/400x400">
                                    <?php } ?>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                    <label for="image_four">Image:</label>
                                    <input type="file" name="image_four" id="image_four" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="heading_four">Heading (primary):</label>
                                    <input type="text" name="heading_four" id="heading_four"
                                            value="<?php echo htmlspecialchars($row['heading_four'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_four">Content (primary):</label>
                                    <textarea name="content_four" id="content_four" class="form-control"><?php echo htmlspecialchars($row['content_four'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <label for="heading_four_2">Second Heading (optional):</label>
                                    <input type="text" name="heading_four_2" id="heading_four_2"
                                            value="<?php echo htmlspecialchars($row['heading_four_2'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_four_2">Second Content (optional):</label>
                                    <textarea name="content_four_2" id="content_four_2" class="form-control"><?php echo htmlspecialchars($row['content_four_2'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card w-100 mt-3">
                        <div class="card-header"><h3>Step 5</h3></div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                <div class="col-md-3">
                                    <?php if(!empty($row['image_five'])) { ?>
                                    <img src="<?php echo $row['image_five']; ?>" style="width:100%;">
                                    <?php } else { ?>
                                    <img src="https://placehold.co/400x400">
                                    <?php } ?>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                    <label for="image_five">Image:</label>
                                    <input type="file" name="image_five" id="image_five" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="heading_five">Heading (primary):</label>
                                    <input type="text" name="heading_five" id="heading_five"
                                            value="<?php echo htmlspecialchars($row['heading_five'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_five">Content (primary):</label>
                                    <textarea name="content_five" id="content_five" class="form-control"><?php echo htmlspecialchars($row['content_five'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <label for="heading_five_2">Second Heading (optional):</label>
                                    <input type="text" name="heading_five_2" id="heading_five_2"
                                            value="<?php echo htmlspecialchars($row['heading_five_2'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_five_2">Second Content (optional):</label>
                                    <textarea name="content_five_2" id="content_five_2" class="form-control"><?php echo htmlspecialchars($row['content_five_2'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card w-100 mt-3">
                        <div class="card-header"><h3>Step 6</h3></div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                <div class="col-md-3">
                                    <?php if(!empty($row['image_six'])) { ?>
                                    <img src="<?php echo $row['image_six']; ?>" style="width:100%;">
                                    <?php } else { ?>
                                    <img src="https://placehold.co/400x400">
                                    <?php } ?>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                    <label for="image_six">Image:</label>
                                    <input type="file" name="image_six" id="image_six" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="heading_six">Heading (primary):</label>
                                    <input type="text" name="heading_six" id="heading_six"
                                            value="<?php echo htmlspecialchars($row['heading_six'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_six">Content (primary):</label>
                                    <textarea name="content_six" id="content_six" class="form-control"><?php echo htmlspecialchars($row['content_six'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <label for="heading_six_2">Second Heading (optional):</label>
                                    <input type="text" name="heading_six_2" id="heading_six_2"
                                            value="<?php echo htmlspecialchars($row['heading_six_2'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_six_2">Second Content (optional):</label>
                                    <textarea name="content_six_2" id="content_six_2" class="form-control"><?php echo htmlspecialchars($row['content_six_2'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card w-100 mt-3">
                        <div class="card-header"><h3>Review</h3></div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                <div class="col-md-3">
                                    <?php if(!empty($row['image_seven'])) { ?>
                                    <img src="<?php echo $row['image_seven']; ?>" style="width:100%;">
                                    <?php } else { ?>
                                    <img src="https://placehold.co/400x400">
                                    <?php } ?>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                    <label for="image_seven">Image:</label>
                                    <input type="file" name="image_seven" id="image_seven" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="heading_seven">Heading (primary):</label>
                                    <input type="text" name="heading_seven" id="heading_seven"
                                            value="<?php echo htmlspecialchars($row['heading_seven'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_seven">Content (primary):</label>
                                    <textarea name="content_seven" id="content_seven" class="form-control"><?php echo htmlspecialchars($row['content_seven'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <label for="heading_seven_2">Second Heading (optional):</label>
                                    <input type="text" name="heading_seven_2" id="heading_seven_2"
                                            value="<?php echo htmlspecialchars($row['heading_seven_2'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_seven_2">Second Content (optional):</label>
                                    <textarea name="content_seven_2" id="content_seven_2" class="form-control"><?php echo htmlspecialchars($row['content_seven_2'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card w-100 mt-3">
                        <div class="card-header"><h3>Step 7</h3></div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                <div class="col-md-3">
                                    <?php if(!empty($row['image_eight'])) { ?>
                                    <img src="<?php echo $row['image_eight']; ?>" style="width:100%;">
                                    <?php } else { ?>
                                    <img src="https://placehold.co/400x400">
                                    <?php } ?>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                    <label for="image_eight">Image:</label>
                                    <input type="file" name="image_eight" id="image_eight" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="heading_eight">Heading (primary):</label>
                                    <input type="text" name="heading_eight" id="heading_eight"
                                            value="<?php echo htmlspecialchars($row['heading_eight'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_eight">Content (primary):</label>
                                    <textarea name="content_eight" id="content_eight" class="form-control"><?php echo htmlspecialchars($row['content_eight'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <label for="heading_eight_2">Second Heading (optional):</label>
                                    <input type="text" name="heading_eight_2" id="heading_eight_2"
                                            value="<?php echo htmlspecialchars($row['heading_eight_2'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_eight_2">Second Content (optional):</label>
                                    <textarea name="content_eight_2" id="content_eight_2" class="form-control"><?php echo htmlspecialchars($row['content_eight_2'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card w-100 mt-3">
                        <div class="card-header"><h3>Step 8</h3></div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                <div class="col-md-3">
                                    <?php if(!empty($row['image_nine'])) { ?>
                                    <img src="<?php echo $row['image_nine']; ?>" style="width:100%;">
                                    <?php } else { ?>
                                    <img src="https://placehold.co/400x400">
                                    <?php } ?>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                    <label for="image_nine">Image:</label>
                                    <input type="file" name="image_nine" id="image_nine" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="heading_nine">Heading (primary):</label>
                                    <input type="text" name="heading_nine" id="heading_nine"
                                            value="<?php echo htmlspecialchars($row['heading_nine'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_nine">Content (primary):</label>
                                    <textarea name="content_nine" id="content_nine" class="form-control"><?php echo htmlspecialchars($row['content_nine'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <label for="heading_nine_2">Second Heading (optional):</label>
                                    <input type="text" name="heading_nine_2" id="heading_nine_2"
                                            value="<?php echo htmlspecialchars($row['heading_nine_2'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_nine_2">Second Content (optional):</label>
                                    <textarea name="content_nine_2" id="content_nine_2" class="form-control"><?php echo htmlspecialchars($row['content_nine_2'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card w-100 mt-3">
                        <div class="card-header"><h3>Step 9</h3></div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                <div class="col-md-3">
                                    <?php if(!empty($row['image_ten'])) { ?>
                                    <img src="<?php echo $row['image_ten']; ?>" style="width:100%;">
                                    <?php } else { ?>
                                    <img src="https://placehold.co/400x400">
                                    <?php } ?>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                    <label for="image_ten">Image:</label>
                                    <input type="file" name="image_ten" id="image_ten" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="heading_ten">Heading (primary):</label>
                                    <input type="text" name="heading_ten" id="heading_ten"
                                            value="<?php echo htmlspecialchars($row['heading_ten'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_ten">Content (primary):</label>
                                    <textarea name="content_ten" id="content_ten" class="form-control"><?php echo htmlspecialchars($row['content_ten'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <label for="heading_ten_2">Second Heading (optional):</label>
                                    <input type="text" name="heading_ten_2" id="heading_ten_2"
                                            value="<?php echo htmlspecialchars($row['heading_ten_2'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_ten_2">Second Content (optional):</label>
                                    <textarea name="content_ten_2" id="content_ten_2" class="form-control"><?php echo htmlspecialchars($row['content_ten_2'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card w-100 mt-3">
                        <div class="card-header"><h3>Step 10</h3></div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                <div class="col-md-3">
                                    <?php if(!empty($row['image_eleven'])) { ?>
                                    <img src="<?php echo $row['image_eleven']; ?>" style="width:100%;">
                                    <?php } else { ?>
                                    <img src="https://placehold.co/400x400">
                                    <?php } ?>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                    <label for="image_eleven">Image:</label>
                                    <input type="file" name="image_eleven" id="image_eleven" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="heading_eleven">Heading (primary):</label>
                                    <input type="text" name="heading_eleven" id="heading_eleven"
                                            value="<?php echo htmlspecialchars($row['heading_eleven'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_eleven">Content (primary):</label>
                                    <textarea name="content_eleven" id="content_eleven" class="form-control"><?php echo htmlspecialchars($row['content_eleven'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <label for="heading_eleven_2">Second Heading (optional):</label>
                                    <input type="text" name="heading_eleven_2" id="heading_eleven_2"
                                            value="<?php echo htmlspecialchars($row['heading_eleven_2'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_eleven_2">Second Content (optional):</label>
                                    <textarea name="content_eleven_2" id="content_eleven_2" class="form-control"><?php echo htmlspecialchars($row['content_eleven_2'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card w-100 mt-3">
                        <div class="card-header"><h3>Thank You</h3></div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                <div class="col-md-3">
                                    <?php if(!empty($row['image_tweleve'])) { ?>
                                    <img src="<?php echo $row['image_tweleve']; ?>" style="width:100%;">
                                    <?php } else { ?>
                                    <img src="https://placehold.co/400x400">
                                    <?php } ?>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                    <label for="image_tweleve">Image:</label>
                                    <input type="file" name="image_tweleve" id="image_tweleve" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="heading_tweleve">Heading (primary):</label>
                                    <input type="text" name="heading_tweleve" id="heading_tweleve"
                                            value="<?php echo htmlspecialchars($row['heading_tweleve'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_tweleve">Content (primary):</label>
                                    <textarea name="content_tweleve" id="content_tweleve" class="form-control"><?php echo htmlspecialchars($row['content_tweleve'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <label for="heading_tweleve_2">Title :</label>
                                    <input type="text" name="heading_tweleve_2" id="heading_tweleve_2"
                                            value="<?php echo htmlspecialchars($row['heading_tweleve_2'] ?? ''); ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                    <label for="content_tweleve_2">Second Content (optional):</label>
                                    <textarea name="content_tweleve_2" id="content_tweleve_2" class="form-control"><?php echo htmlspecialchars($row['content_tweleve_2'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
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