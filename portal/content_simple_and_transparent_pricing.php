<?php 
ob_start(); // Start output buffering
session_start();
?>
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
include 'config.php';

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

$success = null;
$error   = null;

// -----------------------
// Helper: upload image (returns DB path like "assets/images/xxx.png")
// -----------------------
function uploadImageToAssets($fileKey, $oldPath, &$error, $prefix = 'img') {
    if (!isset($_FILES[$fileKey]) || empty($_FILES[$fileKey]['name'])) {
        return $oldPath; // keep old
    }

    if (!empty($_FILES[$fileKey]['error']) && $_FILES[$fileKey]['error'] !== UPLOAD_ERR_OK) {
        $error = "Upload error for {$fileKey}.";
        return $oldPath;
    }

    $allowedExt = ['jpg','jpeg','png','webp','svg'];
    $ext = strtolower(pathinfo($_FILES[$fileKey]['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExt, true)) {
        $error = "Invalid image type for {$fileKey}. Allowed: " . implode(', ', $allowedExt);
        return $oldPath;
    }

    // save into ../assets/images/
    $newName = $prefix . '_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
    $target  = '../assets/images/' . $newName;

    if (!move_uploaded_file($_FILES[$fileKey]['tmp_name'], $target)) {
        $error = "Image upload failed for {$fileKey}.";
        return $oldPath;
    }

    // store relative path for front-end usage
    return 'assets/images/' . $newName;
}

// -----------------------
// Ensure single row exists (id=1)
// -----------------------
$check = mysqli_query($conn, "SELECT * FROM content_pricing_page WHERE id=1 LIMIT 1");
$data  = $check ? mysqli_fetch_assoc($check) : null;

if (!$data) {
    mysqli_query($conn, "INSERT INTO content_pricing_page (id) VALUES (1)");
    $check = mysqli_query($conn, "SELECT * FROM content_pricing_page WHERE id=1 LIMIT 1");
    $data  = mysqli_fetch_assoc($check);
}

// -----------------------
// Update Logic
// -----------------------
if (isset($_POST['submit'])) {
    // Text Fields
    $pricing_title          = $_POST['pricing_title'] ?? '';
    $pricing_subtitle_line1 = $_POST['pricing_subtitle_line1'] ?? '';
    $pricing_subtitle_line2 = $_POST['pricing_subtitle_line2'] ?? '';
    $hero_blue_box_text     = $_POST['hero_blue_box_text'] ?? '';

    $card_fee_label     = $_POST['card_fee_label'] ?? '';
    $card_percent       = $_POST['card_percent'] ?? '';
    $card_flat_fee      = $_POST['card_flat_fee'] ?? '';
    $card_footer_label  = $_POST['card_footer_label'] ?? '';
    $card_info_box_text = $_POST['card_info_box_text'] ?? '';

    // Checklist
    $tick_1 = $_POST['tick_1'] ?? '';
    $tick_2 = $_POST['tick_2'] ?? '';
    $tick_3 = $_POST['tick_3'] ?? '';
    $tick_4 = $_POST['tick_4'] ?? '';
    $tick_5 = $_POST['tick_5'] ?? '';
    $tick_6 = $_POST['tick_6'] ?? '';

    // Support
    $support_heading   = $_POST['support_heading'] ?? '';
    $support_desc_main = $_POST['support_desc_main'] ?? '';
    $support_desc_sub  = $_POST['support_desc_sub'] ?? '';

    // Security section
    $sec_title = $_POST['sec_title'] ?? '';

    $sec1_name = $_POST['sec1_name'] ?? '';
    $sec1_desc = $_POST['sec1_desc'] ?? '';
    $sec2_name = $_POST['sec2_name'] ?? '';
    $sec2_desc = $_POST['sec2_desc'] ?? '';
    $sec3_name = $_POST['sec3_name'] ?? '';
    $sec3_desc = $_POST['sec3_desc'] ?? '';
    $sec4_name = $_POST['sec4_name'] ?? '';
    $sec4_desc = $_POST['sec4_desc'] ?? '';

    // Payment texts
    $braintree_text      = $_POST['braintree_text'] ?? '';
    $other_gateways_text = $_POST['other_gateways_text'] ?? '';

    // CTA
    $cta_text = $_POST['cta_text'] ?? '';
    $cta_url  = $_POST['cta_url'] ?? '';

    // -----------------------
    // Image uploads (Mascot + Security icons + PayPal/Stripe logos)
    // -----------------------
    $mascot_path = $data['mascot_image_path'] ?? 'assets/images/simple_and_transparent_pricing_banner.png';
    $mascot_path = uploadImageToAssets('mascot_image', $mascot_path, $error, 'mascot');

    // Security icon images (file inputs: sec1_icon_image ... sec4_icon_image)
    $sec1_icon = uploadImageToAssets('sec1_icon_image', $data['sec1_icon'] ?? '', $error, 'sec1');
    $sec2_icon = uploadImageToAssets('sec2_icon_image', $data['sec2_icon'] ?? '', $error, 'sec2');
    $sec3_icon = uploadImageToAssets('sec3_icon_image', $data['sec3_icon'] ?? '', $error, 'sec3');
    $sec4_icon = uploadImageToAssets('sec4_icon_image', $data['sec4_icon'] ?? '', $error, 'sec4');

    // Payment logos (file inputs: paypal_logo_image, stripe_logo_image)
    $paypal_logo_url = uploadImageToAssets('paypal_logo_image', $data['paypal_logo_url'] ?? '', $error, 'paypal');
    $stripe_logo_url = uploadImageToAssets('stripe_logo_image', $data['stripe_logo_url'] ?? '', $error, 'stripe');

    // -----------------------
    // UPDATE (id=1)
    // -----------------------
    if (!$error) {
        $sql = "UPDATE content_pricing_page SET
            pricing_title=?,
            pricing_subtitle_line1=?,
            pricing_subtitle_line2=?,
            hero_blue_box_text=?,
            mascot_image_path=?,

            card_fee_label=?,
            card_percent=?,
            card_flat_fee=?,
            card_footer_label=?,
            card_info_box_text=?,

            tick_1=?, tick_2=?, tick_3=?, tick_4=?, tick_5=?, tick_6=?,

            support_heading=?,
            support_desc_main=?,
            support_desc_sub=?,

            sec_title=?,
            sec1_icon=?, sec1_name=?, sec1_desc=?,
            sec2_icon=?, sec2_name=?, sec2_desc=?,
            sec3_icon=?, sec3_name=?, sec3_desc=?,
            sec4_icon=?, sec4_name=?, sec4_desc=?,

            paypal_logo_url=?,
            stripe_logo_url=?,
            braintree_text=?,
            other_gateways_text=?,

            cta_text=?,
            cta_url=?
        WHERE id=1";

        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            $error = "Prepare failed: " . mysqli_error($conn);
        } else {
            // 38 placeholders => 38 strings
            $types = str_repeat('s', 38);

            mysqli_stmt_bind_param(
                $stmt,
                $types,
                $pricing_title,
                $pricing_subtitle_line1,
                $pricing_subtitle_line2,
                $hero_blue_box_text,
                $mascot_path,

                $card_fee_label,
                $card_percent,
                $card_flat_fee,
                $card_footer_label,
                $card_info_box_text,

                $tick_1,
                $tick_2,
                $tick_3,
                $tick_4,
                $tick_5,
                $tick_6,

                $support_heading,
                $support_desc_main,
                $support_desc_sub,

                $sec_title,
                $sec1_icon,
                $sec1_name,
                $sec1_desc,
                $sec2_icon,
                $sec2_name,
                $sec2_desc,
                $sec3_icon,
                $sec3_name,
                $sec3_desc,
                $sec4_icon,
                $sec4_name,
                $sec4_desc,

                $paypal_logo_url,
                $stripe_logo_url,
                $braintree_text,
                $other_gateways_text,

                $cta_text,
                $cta_url
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: content_simple_and_transparent_pricing.php?updated=1");
                exit;
            } else {
                $error = "Execute failed: " . mysqli_stmt_error($stmt);
            }
        }
    }
}

// Reload on GET after redirect
if (isset($_GET['updated'])) {
    $success = "Pricing & Transparency page updated successfully.";
}

// Refresh $data for showing latest values (even without redirect)
$check = mysqli_query($conn, "SELECT * FROM content_pricing_page WHERE id=1 LIMIT 1");
$data  = $check ? mysqli_fetch_assoc($check) : $data;
?>

<div class="page-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12 mt-4">
        <div class="card">
          <div class="card-body">
            <h4 class="header-title mb-4">Edit Pricing & Transparency Page</h4>

            <?php if ($success): ?>
              <div class="alert alert-success"><?= e($success) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
              <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

              

              <!-- 2. Pricing & Mascot -->
              <div class="row border-bottom mb-4 pb-3 bg-light p-3">
                <div class="col-md-12"><h5><strong>1. Pricing & Mascot Section</strong></h5></div>

                <div class="col-md-6 form-group">
                  <label>Pricing Title</label>
                  <input type="text" name="pricing_title" class="form-control" value="<?= e($data['pricing_title'] ?? '') ?>">
                </div>

                <div class="col-md-3 form-group">
                  <label>Subtitle Line 1 (Bold)</label>
                  <input type="text" name="pricing_subtitle_line1" class="form-control" value="<?= e($data['pricing_subtitle_line1'] ?? '') ?>">
                </div>

                <div class="col-md-3 form-group">
                  <label>Subtitle Line 2 (Small)</label>
                  <input type="text" name="pricing_subtitle_line2" class="form-control" value="<?= e($data['pricing_subtitle_line2'] ?? '') ?>">
                </div>

                <div class="col-md-8 form-group mt-3">
                  <label>Hero Blue Box Text (Main Message)</label>
                  <textarea name="hero_blue_box_text" class="form-control" rows="4"><?= e($data['hero_blue_box_text'] ?? '') ?></textarea>
                </div>

                <div class="col-md-4 form-group mt-3">
                  <label>Mascot Image (Right Side)</label>
                  <input type="file" name="mascot_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                  <?php if (!empty($data['mascot_image_path'])): ?>
                    <img src="../<?= e($data['mascot_image_path']) ?>" width="140" class="mt-2 img-thumbnail" alt="Mascot">
                    <div class="small text-muted mt-1"><?= e($data['mascot_image_path']) ?></div>
                  <?php endif; ?>
                </div>
              </div>

              <!-- 3. Fee Structure & Checklist -->
              <div class="row border-bottom mb-4 pb-3">
                <div class="col-md-12"><h5><strong>2. Fee Structure & Checklist</strong></h5></div>

                <div class="col-md-3 form-group">
                  <label>Fee Label (e.g. PLATFORM FEE)</label>
                  <input type="text" name="card_fee_label" class="form-control" value="<?= e($data['card_fee_label'] ?? '') ?>">
                </div>

                <div class="col-md-2 form-group">
                  <label>Percent (%)</label>
                  <input type="text" name="card_percent" class="form-control" value="<?= e($data['card_percent'] ?? '') ?>">
                </div>

                <div class="col-md-2 form-group">
                  <label>Flat Fee</label>
                  <input type="text" name="card_flat_fee" class="form-control" value="<?= e($data['card_flat_fee'] ?? '') ?>">
                </div>

                <div class="col-md-5 form-group">
                  <label>Card Footer Text</label>
                  <input type="text" name="card_footer_label" class="form-control" value="<?= e($data['card_footer_label'] ?? '') ?>">
                </div>

                <div class="col-md-12 form-group mt-3">
                  <label>Card Info Box Text (under fee card)</label>
                  <textarea name="card_info_box_text" class="form-control" rows="2"><?= e($data['card_info_box_text'] ?? '') ?></textarea>
                </div>

                <div class="col-md-12 mt-3 mb-2"><strong>Pricing Checklist Points:</strong></div>
                <?php for ($i=1; $i<=6; $i++): ?>
                  <div class="col-md-4 form-group mb-2">
                    <label>Point <?= $i ?></label>
                    <input type="text" name="tick_<?= $i ?>" class="form-control form-control-sm" value="<?= e($data["tick_{$i}"] ?? '') ?>">
                  </div>
                <?php endfor; ?>
              </div>

              <!-- 4. Support EverGrace -->
              <div class="row border-bottom mb-4 pb-3 bg-light p-3">
                <div class="col-md-12"><h5><strong>3. Support EverGrace (Optional)</strong></h5></div>

                <div class="col-md-4 form-group">
                  <label>Support Heading</label>
                  <input type="text" name="support_heading" class="form-control" value="<?= e($data['support_heading'] ?? '') ?>">
                </div>

                <div class="col-md-8 form-group">
                  <label>Support Description (Main)</label>
                  <textarea name="support_desc_main" class="form-control" rows="2"><?= e($data['support_desc_main'] ?? '') ?></textarea>
                </div>

                <div class="col-md-12 form-group mt-2">
                  <label>Support Description (Sub)</label>
                  <textarea name="support_desc_sub" class="form-control" rows="2"><?= e($data['support_desc_sub'] ?? '') ?></textarea>
                </div>
              </div>

              <!-- 5. Security -->
              <div class="row border-bottom mb-4 pb-3">
                <div class="col-md-12"><h5><strong>4. Security Features & Trust Partners</strong></h5></div>

                <div class="col-md-12 mb-2">
                  <label>Section Title</label>
                  <input type="text" name="sec_title" class="form-control w-50" value="<?= e($data['sec_title'] ?? '') ?>">
                </div>

                <?php for ($j=1; $j<=4; $j++): ?>
                  <div class="col-md-3">
                    <div class="border rounded p-2 h-100">
                      <label>Icon <?= $j ?> (Image)</label>
                        <input type="file" name="sec<?= $j ?>_icon_image" class="form-control mb-2" accept=".jpg,.jpeg,.png,.webp,.svg">
                        
                        <?php if (!empty($data["sec{$j}_icon"])): ?>
                          <img src="../<?= e($data["sec{$j}_icon"]) ?>" width="80" class="mt-1 img-thumbnail" alt="Icon <?= $j ?>">
                          <div class="small text-muted"><?= e($data["sec{$j}_icon"]) ?></div>
                        <?php endif; ?>

                      <label>Name</label>
                      <input type="text" name="sec<?= $j ?>_name" class="form-control mb-2" value="<?= e($data["sec{$j}_name"] ?? '') ?>">

                      <label>Desc</label>
                      <input type="text" name="sec<?= $j ?>_desc" class="form-control" value="<?= e($data["sec{$j}_desc"] ?? '') ?>">
                    </div>
                  </div>
                <?php endfor; ?>
              </div>

              <!-- 6. Payment + CTA -->
                <div class="row mb-4">
                  <div class="col-md-12"><h5><strong>5. Payment Methods & Final CTA</strong></h5></div>
                
                  <!-- PayPal Image Upload -->
                  <div class="col-md-3">
                    <label>PayPal Logo</label>
                    <input type="file" name="paypal_logo_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    <?php if (!empty($data['paypal_logo_url'])): ?>
                      <img src="../<?= e($data['paypal_logo_url']) ?>" width="100" class="mt-2 img-thumbnail" alt="PayPal Logo">
                    <?php endif; ?>
                  </div>
                
                  <!-- Stripe Image Upload -->
                  <div class="col-md-3">
                    <label>Stripe Logo</label>
                    <input type="file" name="stripe_logo_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    <?php if (!empty($data['stripe_logo_url'])): ?>
                      <img src="../<?= e($data['stripe_logo_url']) ?>" width="100" class="mt-2 img-thumbnail" alt="Stripe Logo">
                    <?php endif; ?>
                  </div>
                
                  <!-- Braintree Text -->
                  <div class="col-md-3">
                    <label>Braintree Text</label>
                    <input type="text" name="braintree_text" class="form-control" value="<?= e($data['braintree_text'] ?? '') ?>">
                  </div>
                
                  <!-- Other Gateways Text -->
                  <div class="col-md-3">
                    <label>Other Gateways Text</label>
                    <input type="text" name="other_gateways_text" class="form-control" value="<?= e($data['other_gateways_text'] ?? '') ?>">
                  </div>
                
                  <div class="col-md-6 mt-3">
                    <label>CTA Button Text</label>
                    <input type="text" name="cta_text" class="form-control" value="<?= e($data['cta_text'] ?? '') ?>">
                  </div>
                
                  <div class="col-md-6 mt-3">
                    <label>CTA Button URL</label>
                    <input type="text" name="cta_url" class="form-control" value="<?= e($data['cta_url'] ?? '') ?>">
                  </div>
                </div>

              <button type="submit" name="submit" class="btn btn-success btn-lg mt-4 w-100">
                Update All Pricing Changes
              </button>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
    <?php include('inc/footer.php') ?>
</div>
        <!-- end page-wrapper -->

      <?php include('inc/footer_links.php'); ?>
     
    </body>
</html>