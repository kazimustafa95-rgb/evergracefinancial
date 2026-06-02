<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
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
// 1) Fetch single row
$query  = "SELECT * FROM content_helpful_tips_for_donors ORDER BY id ASC LIMIT 1";
$result = mysqli_query($conn, $query);
$data   = mysqli_fetch_assoc($result);

// 2) If table is empty, create one row first
if (!$data) {
    mysqli_query($conn, "INSERT INTO content_helpful_tips_for_donors (main_title) VALUES ('')");
    $result = mysqli_query($conn, $query);
    $data   = mysqli_fetch_assoc($result);
}

// 3) Helper: upload icon (keeps old if no new file)
function uploadIcon($fileKey, $oldValue) {
    if (!isset($_FILES[$fileKey]) || empty($_FILES[$fileKey]['name'])) {
        return $oldValue;
    }

    // basic safety
    $ext = strtolower(pathinfo($_FILES[$fileKey]['name'], PATHINFO_EXTENSION));
    $allowed = ['png','jpg','jpeg','webp','gif','svg'];
    if (!in_array($ext, $allowed, true)) {
        return $oldValue; // or throw error
    }

    $newName = $fileKey . '_' . time() . '.' . $ext;
    $dest = __DIR__ . '/../assets/images/' . $newName;

    if (move_uploaded_file($_FILES[$fileKey]['tmp_name'], $dest)) {
        return $newName;
    }
    return $oldValue;
}

if (isset($_POST['update_tips'])) {

    // Text fields (use null coalescing to avoid undefined index)
    $main_title       = $_POST['main_title'] ?? '';
    $main_subtitle    = $_POST['main_subtitle'] ?? '';
    $section_heading  = $_POST['section_heading'] ?? '';

    // Trust boxes
    $trust_box1_title = $_POST['trust_box1_title'] ?? '';
    $trust_box1_desc  = $_POST['trust_box1_desc'] ?? '';
    $trust_box2_title = $_POST['trust_box2_title'] ?? '';
    $trust_box2_desc  = $_POST['trust_box2_desc'] ?? '';
    $trust_box3_title = $_POST['trust_box3_title'] ?? '';
    $trust_box3_desc  = $_POST['trust_box3_desc'] ?? '';
    $trust_box4_title = $_POST['trust_box4_title'] ?? '';
    $trust_box4_desc  = $_POST['trust_box4_desc'] ?? '';

    // Choose section
    $choose_heading        = $_POST['choose_heading'] ?? '';
    $choose_step1_title    = $_POST['choose_step1_title'] ?? '';
    $choose_step1_desc     = $_POST['choose_step1_desc'] ?? '';
    $choose_step2_title    = $_POST['choose_step2_title'] ?? '';
    $choose_step2_desc     = $_POST['choose_step2_desc'] ?? '';
    $choose_step3_title    = $_POST['choose_step3_title'] ?? '';
    $choose_step3_desc     = $_POST['choose_step3_desc'] ?? '';
    $choose_step4_title    = $_POST['choose_step4_title'] ?? '';
    $choose_step4_desc     = $_POST['choose_step4_desc'] ?? '';

    // Donation section
    $donation_heading      = $_POST['donation_heading'] ?? '';
    $donation_desc         = $_POST['donation_desc'] ?? '';
    $donation_subtext      = $_POST['donation_subtext'] ?? '';
    $donation_example_text = $_POST['donation_example_text'] ?? '';

    // FAQ section
    $faq_heading = $_POST['faq_heading'] ?? '';
    $faq1_q      = $_POST['faq1_q'] ?? '';
    $faq1_a      = $_POST['faq1_a'] ?? '';
    $faq2_q      = $_POST['faq2_q'] ?? '';
    $faq2_a      = $_POST['faq2_a'] ?? '';
    $faq3_q      = $_POST['faq3_q'] ?? '';
    $faq3_a      = $_POST['faq3_a'] ?? '';

    // Bottom CTA (table me hai, form me add karna hoga agar use karna hai)
    $bottom_cta_title   = $_POST['bottom_cta_title'] ?? '';
    $bottom_cta_desc    = $_POST['bottom_cta_desc'] ?? '';
    $bottom_button_text = $_POST['bottom_button_text'] ?? '';

    // Upload icons (keep old if not uploaded)
    $trust_box1_icon   = uploadIcon('trust_box1_icon', $data['trust_box1_icon'] ?? '');
    $trust_box2_icon   = uploadIcon('trust_box2_icon', $data['trust_box2_icon'] ?? '');
    $trust_box3_icon   = uploadIcon('trust_box3_icon', $data['trust_box3_icon'] ?? '');
    $trust_box4_icon   = uploadIcon('trust_box4_icon', $data['trust_box4_icon'] ?? '');

    $choose_step1_icon  = uploadIcon('choose_step1_icon', $data['choose_step1_icon'] ?? '');
    $choose_step2_icon  = uploadIcon('choose_step2_icon', $data['choose_step2_icon'] ?? '');
    $choose_step3_icon  = uploadIcon('choose_step3_icon', $data['choose_step3_icon'] ?? '');
    $choose_step4_icon  = uploadIcon('choose_step4_icon', $data['choose_step4_icon'] ?? '');

    $donation_icon      = uploadIcon('donation_icon', $data['donation_icon'] ?? '');
    $faq_icon           = uploadIcon('faq_icon', $data['faq_icon'] ?? '');

   // 1. Prepared statement UPDATE (Checked: Exactly 41 + 1 placeholders)
    $sql = "UPDATE content_helpful_tips_for_donors SET
    main_title=?,
    main_subtitle=?,
    section_heading=?,

    trust_box1_title=?, trust_box1_desc=?, trust_box1_icon=?,
    trust_box2_title=?, trust_box2_desc=?, trust_box2_icon=?,
    trust_box3_title=?, trust_box3_desc=?, trust_box3_icon=?,
    trust_box4_title=?, trust_box4_desc=?, trust_box4_icon=?,

    choose_heading=?,
    choose_step1_title=?, choose_step1_desc=?, choose_step1_icon=?,
    choose_step2_title=?, choose_step2_desc=?, choose_step2_icon=?,
    choose_step3_title=?, choose_step3_desc=?, choose_step3_icon=?,
    choose_step4_title=?, choose_step4_desc=?, choose_step4_icon=?,

    donation_heading=?, donation_desc=?, donation_subtext=?, donation_example_text=?, donation_icon=?,

    faq_heading=?, faq_icon=?,
    faq1_q=?, faq1_a=?,
    faq2_q=?, faq2_a=?,
    faq3_q=?, faq3_a=?,

    bottom_cta_title=?, bottom_cta_desc=?, bottom_button_text=?
    WHERE id=?";

    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        die("Prepare failed: " . mysqli_error($conn));
    }

    // 2. Variables list - Sequence match with query
    $params = [
    $main_title, $main_subtitle, $section_heading,
    $trust_box1_title, $trust_box1_desc, $trust_box1_icon,
    $trust_box2_title, $trust_box2_desc, $trust_box2_icon,
    $trust_box3_title, $trust_box3_desc, $trust_box3_icon,
    $trust_box4_title, $trust_box4_desc, $trust_box4_icon,
    $choose_heading,
    $choose_step1_title, $choose_step1_desc, $choose_step1_icon,
    $choose_step2_title, $choose_step2_desc, $choose_step2_icon,
    $choose_step3_title, $choose_step3_desc, $choose_step3_icon,
    $choose_step4_title, $choose_step4_desc, $choose_step4_icon,
    $donation_heading, $donation_desc, 
    $donation_subtext, // <--- Ye naya parameter hai
    $donation_example_text, $donation_icon,
    $faq_heading, $faq_icon,
    $faq1_q, $faq1_a,
    $faq2_q, $faq2_a,
    $faq3_q, $faq3_a,
    $bottom_cta_title, $bottom_cta_desc, $bottom_button_text,
    $data['id']
];

    // 3. Bind using dynamic count to avoid manual mistakes
    $type_string = str_repeat('s', count($params) - 1) . 'i';
    mysqli_stmt_bind_param($stmt, $type_string, ...$params);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>window.location='content_helpful_tips_for_donors.php';</script>";
    // echo "<script>alert('Data Saved Successfully!'); window.location='content_helpful_tips_for_donors.php';</script>";
    exit;
} else {
        die("Execute failed: " . mysqli_stmt_error($stmt));
    }
}
?>

  <!--         <div class="col-10 mt-4">-->
  <!--<div class="card p-4">-->
  <!--  <h3 class="mb-4 text-primary">Edit Helpful Tips Page</h3>-->
    <div class="col-10 mt-4">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title">Edit Helpful Tips Page</h4>

    <form method="POST" enctype="multipart/form-data">

      <!-- 0) Header -->
      <div class="row mb-4 shadow-sm p-3 bg-white rounded">
        <div class="col-12">
          <h5 class="mb-2">Header &amp; Introduction</h5>
          <hr>
        </div>
        
        <div class="col-md-6 mb-3">
  <label>Section Heading</label>
  <input type="text" name="section_heading" class="form-control"
         value="<?= htmlspecialchars($data['section_heading'] ?? '') ?>">
</div>

        <div class="col-md-6 mb-3">
          <label>Main Title</label>
          <input type="text" name="main_title" class="form-control"
                 value="<?= htmlspecialchars($data['main_title'] ?? '') ?>">
        </div>

        <div class="col-md-6 mb-3">
          <label>Sub-title / Description</label>
          <input type="text" name="main_subtitle" class="form-control"
                 value="<?= htmlspecialchars($data['main_subtitle'] ?? '') ?>">
        </div>
      </div>

      <!-- 1) Why Donors Trust -->
      <div class="row mb-4 shadow-sm p-3 bg-white rounded">
        <div class="col-12">
          <h5 class="mb-2">1. Why Donors Trust Section</h5>
          <small class="text-muted">2 columns, each column has 2 items (icon + title + desc)</small>
          <hr>
        </div>

        <!-- Left column items -->
        <div class="col-lg-6 border-end">
          <h6 class="mb-3">Left Column</h6>

          <div class="mb-3 p-3 border rounded">
            <label class="fw-bold">Item 1 Title</label>
            <input type="text" name="trust_box1_title" class="form-control mb-2"
                   value="<?= htmlspecialchars($data['trust_box1_title'] ?? '') ?>">

            <label>Item 1 Description</label>
            <textarea name="trust_box1_desc" class="form-control mb-2" rows="2"><?= htmlspecialchars($data['trust_box1_desc'] ?? '') ?></textarea>

            <label>Item 1 Icon</label>
            <input type="file" name="trust_box1_icon" class="form-control">
            <?php if (!empty($data['trust_box1_icon'])): ?>
              <img src="../assets/images/<?= htmlspecialchars($data['trust_box1_icon']) ?>"
                   width="44" class="my-2 p-1 border rounded" alt="">
            <?php endif; ?>
          </div>

          <div class="mb-3 p-3 border rounded">
            <label class="fw-bold">Item 2 Title</label>
            <input type="text" name="trust_box2_title" class="form-control mb-2"
                   value="<?= htmlspecialchars($data['trust_box2_title'] ?? '') ?>">

            <label>Item 2 Description</label>
            <textarea name="trust_box2_desc" class="form-control mb-2" rows="2"><?= htmlspecialchars($data['trust_box2_desc'] ?? '') ?></textarea>

            <label>Item 2 Icon</label>
            <input type="file" name="trust_box2_icon" class="form-control">
            <?php if (!empty($data['trust_box2_icon'])): ?>
              <img src="../assets/images/<?= htmlspecialchars($data['trust_box2_icon']) ?>"
                   width="44" class="my-2 p-1 border rounded" alt="">
            <?php endif; ?>
          </div>
        </div>

        <!-- Right column items -->
        <div class="col-lg-6">
          <h6 class="mb-3">Right Column</h6>

          <div class="mb-3 p-3 border rounded">
            <label class="fw-bold">Item 3 Title</label>
            <input type="text" name="trust_box3_title" class="form-control mb-2"
                   value="<?= htmlspecialchars($data['trust_box3_title'] ?? '') ?>">

            <label>Item 3 Description</label>
            <textarea name="trust_box3_desc" class="form-control mb-2" rows="2"><?= htmlspecialchars($data['trust_box3_desc'] ?? '') ?></textarea>

            <label>Item 3 Icon</label>
            <input type="file" name="trust_box3_icon" class="form-control">
            <?php if (!empty($data['trust_box3_icon'])): ?>
              <img src="../assets/images/<?= htmlspecialchars($data['trust_box3_icon']) ?>"
                   width="44" class="my-2 p-1 border rounded" alt="">
            <?php endif; ?>
          </div>

          <div class="mb-3 p-3 border rounded">
            <label class="fw-bold">Item 4 Title</label>
            <input type="text" name="trust_box4_title" class="form-control mb-2"
                   value="<?= htmlspecialchars($data['trust_box4_title'] ?? '') ?>">

            <label>Item 4 Description</label>
            <textarea name="trust_box4_desc" class="form-control mb-2" rows="2"><?= htmlspecialchars($data['trust_box4_desc'] ?? '') ?></textarea>

            <label>Item 4 Icon</label>
            <input type="file" name="trust_box4_icon" class="form-control">
            <?php if (!empty($data['trust_box4_icon'])): ?>
              <img src="../assets/images/<?= htmlspecialchars($data['trust_box4_icon']) ?>"
                   width="44" class="my-2 p-1 border rounded" alt="">
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- 2) How to choose -->
      <div class="row mb-4 shadow-sm p-3 bg-white rounded">
        <div class="col-12">
          <h5 class="mb-2">2. How to Choose a Fundraiser</h5>
          <hr>
        </div>

        <div class="col-md-6 mb-3">
          <label>Section Title</label>
          <input type="text" name="choose_heading" class="form-control"
                 value="<?= htmlspecialchars($data['choose_heading'] ?? '') ?>">
        </div>

        <?php for ($i=1; $i<=4; $i++): ?>
          <div class="col-lg-6 mb-3">
            <div class="p-3 border rounded">
              <h6 class="mb-3">Step <?= $i ?></h6>

              <label>Step <?= $i ?> Title</label>
              <input type="text" name="choose_step<?= $i ?>_title" class="form-control mb-2"
                     value="<?= htmlspecialchars($data["choose_step{$i}_title"] ?? '') ?>">

              <label>Step <?= $i ?> Description</label>
              <textarea name="choose_step<?= $i ?>_desc" class="form-control mb-2" rows="2"><?= htmlspecialchars($data["choose_step{$i}_desc"] ?? '') ?></textarea>

              <label>Step <?= $i ?> Icon</label>
              <input type="file" name="choose_step<?= $i ?>_icon" class="form-control">
              <?php if (!empty($data["choose_step{$i}_icon"])): ?>
                <img src="../assets/images/<?= htmlspecialchars($data["choose_step{$i}_icon"]) ?>"
                     width="44" class="my-2 p-1 border rounded" alt="">
              <?php endif; ?>
            </div>
          </div>
        <?php endfor; ?>
      </div>

      <!-- 3) Feel Good CTA -->
      <div class="row mb-4 shadow-sm p-3 bg-white rounded">
        <div class="col-12">
          <h5 class="mb-2">3. Feel Good About Giving (CTA Box)</h5>
          <hr>
        </div>

        <div class="col-md-6 mb-3">
          <label>CTA Title</label>
          <input type="text" name="bottom_cta_title" class="form-control"
                 value="<?= htmlspecialchars($data['bottom_cta_title'] ?? '') ?>">
        </div>

        <div class="col-md-6 mb-3">
          <label>CTA Button Text</label>
          <input type="text" name="bottom_button_text" class="form-control"
                 value="<?= htmlspecialchars($data['bottom_button_text'] ?? '') ?>">
        </div>

        <div class="col-md-12 mb-3">
          <label>CTA Description</label>
          <textarea name="bottom_cta_desc" class="form-control" rows="2"><?= htmlspecialchars($data['bottom_cta_desc'] ?? '') ?></textarea>
        </div>

        <!--<div class="col-md-12 mb-3">-->
        <!--  <label>CTA Button Link</label>-->
        <!--  <input type="text" name="cta_button_link" class="form-control"-->
        <!--         value="<?= htmlspecialchars($data['cta_button_link'] ?? '#') ?>">-->
        <!--</div>-->
      </div>

      <!-- 4) Where your donation goes -->
      <div class="row mb-4 shadow-sm p-3 bg-white rounded">
            <div class="col-12">
                <h5 class="mb-2">4. Where Your Donation Goes (Right column card)</h5>
                <hr>
            </div>

            <div class="col-md-6 mb-3">
                <label>Card Title</label>
                <input type="text" name="donation_heading" class="form-control"
                       value="<?= htmlspecialchars($data['donation_heading'] ?? '') ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label>Card Icon</label>
                <input type="file" name="donation_icon" class="form-control">
                <?php if (!empty($data['donation_icon'])): ?>
                    <img src="../assets/images/<?= htmlspecialchars($data['donation_icon']) ?>"
                         width="44" class="mt-2 p-1 border rounded" alt="">
                <?php endif; ?>
            </div>

            <div class="col-md-12 mb-3">
                <label>Top Description</label>
                <textarea name="donation_desc" class="form-control" rows="2"><?= htmlspecialchars($data['donation_desc'] ?? '') ?></textarea>
            </div>

            <div class="col-md-12 mb-3">
                <label>Sub Text (Creditor Info Line)</label>
                <textarea name="donation_subtext" class="form-control" rows="2"><?= htmlspecialchars($data['donation_subtext'] ?? '') ?></textarea>
            </div>

            <div class="col-md-12 mb-3">
                <label>Example Text</label>
                <input type="text" name="donation_example_text" class="form-control"
                       value="<?= htmlspecialchars($data['donation_example_text'] ?? '') ?>">
            </div>
        </div>

      <!-- 5) Common questions -->
      <div class="row mb-4 shadow-sm p-3 bg-white rounded">
        <div class="col-12">
          <h5 class="mb-2">5. Common Donor Questions (FAQ)</h5>
          <hr>
        </div>

        <div class="col-md-6 mb-3">
          <label>FAQ Title</label>
          <input type="text" name="faq_heading" class="form-control"
                 value="<?= htmlspecialchars($data['faq_heading'] ?? '') ?>">
        </div>

        <div class="col-md-6 mb-3">
          <label>FAQ Icon</label>
          <input type="file" name="faq_icon" class="form-control">
          <?php if (!empty($data['faq_icon'])): ?>
            <img src="../assets/images/<?= htmlspecialchars($data['faq_icon']) ?>"
                 width="44" class="mt-2 p-1 border rounded" alt="">
          <?php endif; ?>
        </div>

        <?php for ($q=1; $q<=3; $q++): ?>
  <div class="col-lg-4 mb-3">
    <div class="p-3 border rounded">
      <label class="fw-bold">Question <?= $q ?></label>
      <input type="text" name="faq<?= $q ?>_q" class="form-control mb-2"
             value="<?= htmlspecialchars($data["faq{$q}_q"] ?? '') ?>">

      <label>Answer <?= $q ?></label>
      <textarea name="faq<?= $q ?>_a" class="form-control" rows="2"><?= htmlspecialchars($data["faq{$q}_a"] ?? '') ?></textarea>
    </div>
  </div>
<?php endfor; ?>
      </div>

      <div class="text-center mt-4">
        <button type="submit" name="update_tips" class="btn btn-success btn-lg px-5 shadow">
          Save All Changes
        </button>
      </div>

    </form>
  </div>
</div>
    </div>
    
  

    <?php include('inc/footer.php') ?>
</div>
        <!-- end page-wrapper -->

      <?php include('inc/footer_links.php'); ?>
     
    </body>
</html>