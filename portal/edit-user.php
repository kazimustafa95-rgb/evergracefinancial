<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Evergrace - Dashboard</title>
    <?php 
        include('inc/links.php');
        require_once __DIR__ . '/inc/helper.php'; 
    ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.1/themes/base/jquery-ui.min.css" integrity="sha512-TFee0335YRJoyiqz8hA8KV3P0tXa5CpRBSoM0Wnkn7JoJx1kaq1yXL/rb8YFpWXkMOjRcv5txv+C6UluttluCQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .activity .img-activity, .activity i { left:-10px; }
        .toggle-password{ position:absolute!important; bottom:0!important; right:20px!important; left:auto!important; cursor:pointer; }
        .badge-eligible{ background:#e6fbf3; color:#0ea66a; }
        .badge-restricted{ background:#fff4e5; color:#b86800; }
        .badge-progress{ background:#e8f0ff; color:#2f57d1; }
        .status-input{ width:110px; }
        .muted-cell{ color:#888; }
        .table-sticky th{ position:sticky; top:0; background:#f8f9fa; z-index:1; }
    </style>
</head>
<body>
<?php
// require_once 'inc/db.php'; // if not already included in links.php

// ———————————————————————————————————————————————————————————————
// Helpers
function currentUserRoleNameById($userId, $conn){
    $q = $conn->query("SELECT r.role_name FROM Users u JOIN roles r ON r.id=u.role_id WHERE u.id=".(int)$userId." LIMIT 1");
    $r = $q ? $q->fetch_assoc() : null;
    return $r ? $r['role_name'] : null;
}
function roleCanUpdate($conn){
    $me = isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : 0;
    if(!$me) return false;
    $name = currentUserRoleNameById($me, $conn);
    $allowed = ['Specialist','Manager','Executive','admin'];
    return in_array($name, $allowed, true);
}
function ensureStatusTable($conn){
    $conn->query("
        CREATE TABLE IF NOT EXISTS `user_category_status`(
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT NOT NULL,
            `category` ENUM('medical','living','memorial','school') NOT NULL,
            `until_date` DATE NULL,
            `in_progress` TINYINT(1) NOT NULL DEFAULT 0,
            `updated_by` INT NULL,
            `updated_at` DATETIME NULL,
            `note` VARCHAR(255) NULL,
            UNIQUE KEY `uniq_user_cat` (`user_id`,`category`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
}
function upsertBlankRowsForUser($uid, $conn){
    $cats = ['medical','living','memorial','school'];
    foreach($cats as $c){
        $uid = (int)$uid;
        $cEsc = mysqli_real_escape_string($conn, $c);
        $conn->query("INSERT IGNORE INTO user_category_status(user_id,category,in_progress,until_date,updated_at) VALUES($uid,'$cEsc',0,NULL,NOW())");
    }
}
function eligibilityForRow($row){
    // Returns [label, countdownText, countdownDaysInt]
    $today = new DateTime('today');
    if((int)$row['in_progress'] === 1){
        return ['In Progress','N/A', null];
    }
    if(!empty($row['until_date'])){
        $ud = DateTime::createFromFormat('Y-m-d', $row['until_date']);
        if($ud && $ud > $today){
            $diff = (int)$today->diff($ud)->format('%a');
            return ['Restricted', (string)$diff, $diff];
        }
    }
    return ['Eligible','0', 0];
}
function badgeFor($label){
    if($label==='Eligible') return '<span class="badge badge-eligible">Eligible</span>';
    if($label==='Restricted') return '<span class="badge badge-restricted">Restricted</span>';
    return '<span class="badge badge-progress">In&nbsp;Progress</span>';
}
// ———————————————————————————————————————————————————————————————

// Fetch target profile user
if(!isset($_GET['id'])){ echo "<script>location='index.php';</script>"; exit; }
$userIdParam = (int)$_GET['id'];
$Q="SELECT * FROM Users WHERE id='".$userIdParam."'";
$re=mysqli_query($conn,$Q);
$user=mysqli_fetch_assoc($re);
if(!$user){ echo "<script>location='index.php';</script>"; exit; }

// Selected year for Fundraiser Overview (default current year)
$selectedYear = (isset($_GET['year']) && preg_match('/^\d{4}$/', $_GET['year']))
  ? (int)$_GET['year']
  : (int)date('Y');

// Create status table and seed rows for this user
ensureStatusTable($conn);
upsertBlankRowsForUser($user['id'], $conn);

// Handle role update (existing)
if(isset($_POST['submit_change_role'])){
    $Qmm="UPDATE `Users` SET `role_id`='".(int)$_POST['select_user']."' WHERE `id`='".(int)$_POST['user_id']."'";
    mysqli_query($conn,$Qmm);
    echo "<script> window.location='' </script>";
    exit;
}

// AJAX: Update category status (inline edit)
if(isset($_POST['action']) && $_POST['action']==='update_category_status'){
    header('Content-Type: application/json');

    if(!roleCanUpdate($conn)){
        echo json_encode(['ok'=>false,'error'=>'Forbidden']); exit;
    }

    $uid   = (int)$user['id'];
    $cat   = isset($_POST['category']) ? trim($_POST['category']) : '';
    $input = isset($_POST['value'])    ? trim($_POST['value'])    : '';
    $allowed = ['medical','living','memorial','school'];
    if(!in_array($cat,$allowed,true)){ echo json_encode(['ok'=>false,'error'=>'Bad category']); exit; }

    $catEsc = mysqli_real_escape_string($conn,$cat);

    // --- fetch BEFORE state (for meta logging)
    $before = ['in_progress'=>0,'until_date'=>null];
    if ($resB = $conn->query("SELECT in_progress, until_date FROM user_category_status WHERE user_id={$uid} AND category='{$catEsc}' LIMIT 1")) {
        if ($resB && $resB->num_rows) $before = $resB->fetch_assoc();
    }
    // derive old label/days
    [$oldLabel,$oldCountdown,$oldDaysInt] = eligibilityForRow($before);

    // --- parse INPUT → new state
    $in_progress = 0;
    $until_date_sql = "NULL";
    $newDays = null;  // null for N/A, 0 for eligible, N>0 for restricted
    $newLabel = 'Eligible';
    $textForLog = '';

    if (strcasecmp($input,'N/A') === 0) {
        // In Progress: fundraiser live
        $in_progress = 1;
        $newDays = null;
        $newLabel = 'In Progress';
        $textForLog = 'Eligibility set to In Progress (fundraiser is live).';
    } elseif ($input === '0') {
        // Eligible now
        $in_progress = 0;
        $until_date_sql = "NULL";
        $newDays = 0;
        $newLabel = 'Eligible';
        $textForLog = 'Eligibility set to Eligible (0 days). You can create a fundraiser for yourself.';
    } elseif (ctype_digit($input) && (int)$input > 0) {
        // Restricted N days
        $days = (int)$input;
        $in_progress = 0;
        $until_date_sql = "DATE_ADD(CURDATE(), INTERVAL {$days} DAY)";
        $newDays = $days;
        $newLabel = 'Restricted';
        $textForLog = "Eligibility set to Restricted ({$days} days).";
    } else {
        echo json_encode(['ok'=>false,'error'=>'Enter N/A, 0, or a positive number']); exit;
    }

    // --- persist NEW state
    $updBy = isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : 'NULL';
    $sql = "UPDATE user_category_status 
            SET in_progress={$in_progress}, until_date={$until_date_sql}, updated_by={$updBy}, updated_at=NOW()
            WHERE user_id={$uid} AND category='{$catEsc}' LIMIT 1";
    mysqli_query($conn,$sql);

    // --- fetch AFTER state (for UI response)
    $res = $conn->query("SELECT * FROM user_category_status WHERE user_id={$uid} AND category='{$catEsc}' LIMIT 1");
    $row = $res->fetch_assoc();
    [$label,$countdown,$daysInt] = eligibilityForRow($row);

    // --- SYSTEM INBOX POST (log event for the user)
    try {
        inbox_system_post($conn, $uid, [
            'category' => $cat,                   // category-scoped
            'text'     => $textForLog,            // friendly description
            'meta'     => [
                'old_label' => $oldLabel,
                'old_days'  => $oldDaysInt,
                'new_label' => $newLabel,
                'new_days'  => $newDays,
                'by'        => $updBy === 'NULL' ? 'system' : ("staff:".$updBy)
            ]
        ]);
    } catch (\Throwable $e) {
        // Do not fail the UI on logging error; only surface if you want:
        // error_log('inbox_system_post failed: '.$e->getMessage());
    }

    echo json_encode([
        'ok'=>true,
        'category'=>$cat,
        'eligibility'=>$label,
        'countdown'=>$countdown
    ]);
    exit;
}


// JSON: expose eligibility summary for other pages to gray-out "Yourself"
if(isset($_GET['eligibility_json']) && $_GET['eligibility_json']=='1'){
    header('Content-Type: application/json');
    $out = [];
    $res = $conn->query("SELECT * FROM user_category_status WHERE user_id=".(int)$user['id']);
    while($row=$res->fetch_assoc()){
        [$label,$countdown,$daysInt] = eligibilityForRow($row);
        $out[$row['category']] = ['eligibility'=>$label,'countdown'=>$countdown];
    }
    echo json_encode(['user_id'=>$user['id'], 'categories'=>$out]);
    exit;
}

// CSV download
if(isset($_GET['download_status_csv']) && $_GET['download_status_csv']=='1'){
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="fundraiser_status_user_'.$user['id'].'.csv"');
    $out = fopen('php://output','w');
    fputcsv($out, ['Bill Type','Eligibility','Countdown (days)','Updated At']);
    $mapNames = ['medical'=>'Medical','living'=>'Living Expenses','memorial'=>'Memorial','school'=>'School'];
    $res = $conn->query("SELECT * FROM user_category_status WHERE user_id=".(int)$user['id']." ORDER BY FIELD(category,'medical','living','memorial','school')");
    while($row=$res->fetch_assoc()){
        [$label,$countdown,$_] = eligibilityForRow($row);
        fputcsv($out, [$mapNames[$row['category']], $label, $countdown, $row['updated_at'] ?: '']);
    }
    fclose($out);
    exit;
}
?>
<script>var currentUserId = <?php echo (int)$user['id']; ?>;</script>

<!-- Top Bar -->
<?php include('inc/topbar.php'); ?>
<div class="page-wrapper-img">
    <div class="page-wrapper-img-inner">
        <div class="sidebar-user media">
            <?php if(!empty($_SESSION['user']['image'])){ ?>
                <img src="assets/images/users/<?php echo $_SESSION['user']['image'] ?>" alt="user" class="rounded-circle img-thumbnail mb-1">
            <?php } else { ?>
                <img src="assets/images/users/user-4.jpg" alt="user" class="rounded-circle img-thumbnail mb-1">
            <?php } ?>
            <span class="online-icon"><i class="mdi mdi-record text-success"></i></span>
            <div class="media-body">
                <h5 class="text-light"><?php echo $_SESSION['user']['fname']." ".$_SESSION['user']['lname']; ?></h5>
                <ul class="list-unstyled list-inline mb-0 mt-2">
                    <li class="list-inline-item"><a data-toggle="tooltip" title="Profile" href="profile.php"><i class="mdi mdi-account text-light"></i></a></li>
                    <li class="list-inline-item"><a data-toggle="tooltip" title="Logout" href="logout.php"><i class="mdi mdi-power text-danger"></i></a></li>
                </ul>
            </div>
        </div>
        <div class="row"><div class="col-sm-12">
            <div class="page-title-box">
                <h4 class="page-title mb-2"><i class="mdi mdi-account mr-2"></i>Profile</h4>
                <div><ol class="breadcrumb"><li class="breadcrumb-item"><a href="index.php">Dashboard</a></li><li class="breadcrumb-item active">Profile</li></ol></div>
            </div>
        </div></div>
    </div>
</div>

<div class="page-wrapper">
<div class="page-wrapper-inner">
<?php include('inc/left_sidebar.php') ?>

<div class="page-content">
<div class="container-fluid">

<div class="row">
    <div class="col-12"><div class="card"><div class="card-body border-bottom">
        <div class="fro_profile">
            <div class="row">
                <div class="col-12 text-center">
                    <h2>Fundraiser Overview</h2>
                </div>
                <div class="col-lg-4 mb-3 mb-lg-0">
                    <div class="fro_profile-main">
                        <div class="fro_profile-main-pic">
                            <?php if($user['image']){ ?>
                                <img src="assets/images/users/<?php echo $user['image'] ?>" alt="user" class="rounded-circle img-thumbnail mb-1">
                            <?php } else { ?>
                                <img src="assets/images/users/user-4.jpg" alt="user" class="rounded-circle img-thumbnail mb-1">
                            <?php } ?>
                            <span class="fro-profile_main-pic-change"><i class="fas fa-camera"></i></span>
                        </div>
                        <div class="fro_profile_user-detail">
                            <h5 class="fro_user-name"><?php echo $user['fname']." ".$user['lname']; ?></h5>
                            <p class="mb-0 fro_user-name-post">
                                <?php
                                  $SQL="SELECT * FROM roles WHERE id='".$user['role_id']."'";
                                  $resql=mysqli_query($conn,$SQL);
                                  $role=mysqli_fetch_assoc($resql);
                                  echo $role['role_name'];
                                ?>
                                <?php if($_GET['id']!=$_SESSION['user']['id'] && $user['role_id']!='10'){ ?>
                                    <a class="text-danger" href="?edit-user.php&id=<?php echo $user['id']; ?>" data-toggle="modal" data-animation="bounce" data-target=".bs-example-modal-sm" id="edit_role_for_user">Edit</a>
                                <?php } ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- KPI Cards Row 1: Total, Approved, Rejected, Canceled -->
                <!-- Total (count of all fundraisers for the year) -->
<div class="col-lg-2">
  <div class="card">
    <div class="card-body mb-0 p-2">
      <div class="text-center">
        <h4 class="mt-0 header-title text-center">Total</h4>
        <div class="icon-info my-3"><i class="mdi mdi-format-list-bulleted bg-soft-warning"></i></div>
        <h2 class="mt-0 font-weight-bold text-dark">
          <?php
            $Q = "SELECT COUNT(*) AS total_cnt
                  FROM fund_raise_applications
                  WHERE user_id='".$user['id']."'";
            $re = mysqli_query($conn,$Q); $row = mysqli_fetch_assoc($re);
            echo (int)$row['total_cnt'];
          ?>
        </h2>
      </div>
    </div>
  </div>
</div>

<!-- Approved Fundraiser Overview (status=2) -->
<div class="col-lg-2">
  <div class="card">
    <div class="card-body mb-0 p-2">
      <div class="text-center">
        <h4 class="mt-0 header-title text-center">Approved</h4>
        <div class="icon-info my-3"><i class="mdi mdi-check-decagram bg-soft-primary"></i></div>
        <h2 class="mt-0 font-weight-bold text-dark">
          <?php
            $Q = "SELECT COUNT(*) AS approved_cnt
                  FROM fund_raise_applications
                  WHERE user_id='".$user['id']."' AND status='2'";
            $re = mysqli_query($conn,$Q); $row = mysqli_fetch_assoc($re);
            echo (int)$row['approved_cnt'];
          ?>
        </h2>
      </div>
    </div>
  </div>
</div>

<!-- Rejected (status=3) -->
<div class="col-lg-2">
  <div class="card">
    <div class="card-body mb-0 p-2">
      <div class="text-center">
        <h4 class="mt-0 header-title text-center">Rejected</h4>
        <div class="icon-info my-3"><i class="mdi mdi-close-octagon bg-soft-danger"></i></div>
        <h2 class="mt-0 font-weight-bold text-dark">
          <?php
            $Q = "SELECT COUNT(*) AS rejected_cnt
                  FROM fund_raise_applications
                  WHERE user_id='".$user['id']."' AND status='3'";
            $re = mysqli_query($conn,$Q); $row = mysqli_fetch_assoc($re);
            echo (int)$row['rejected_cnt'];
          ?>
        </h2>
      </div>
    </div>
  </div>
</div>

<!-- Cancelled (status=4) -->
<div class="col-lg-2">
  <div class="card">
    <div class="card-body mb-0 p-2">
      <div class="text-center">
        <h4 class="mt-0 header-title text-center">Cancelled</h4>
        <div class="icon-info my-3"><i class="mdi mdi-cancel bg-soft-info"></i></div>
        <h2 class="mt-0 font-weight-bold text-dark">
          <?php
            $Q = "SELECT COUNT(*) AS cancelled_cnt
                  FROM fund_raise_applications
                  WHERE user_id='".$user['id']."' AND status='4'";
            $re = mysqli_query($conn,$Q); $row = mysqli_fetch_assoc($re);
            echo (int)$row['cancelled_cnt'];
          ?>
        </h2>
      </div>
    </div>
  </div>
</div>

            </div><!-- row -->
        </div><!-- fro_profile -->
    </div></div></div>
</div>

<div class="row">
    <div class="col-lg-3">
        <div class="card"><div class="card-body profile-nav">
            <div class="nav flex-column nav-pills" id="profile-tab" aria-orientation="vertical">
                <a class="nav-link <?php if(!isset($_GET['chart']) && !isset($_GET['update_pass'])){ echo 'active'; } ?>" data-toggle="pill" href="#profile-settings" aria-selected="true">Profile Information</a>
                <a class="nav-link" data-toggle="pill" href="#profile-dash" aria-selected="false">Fundraiser Overview</a>
                <a class="nav-link" data-toggle="pill" href="#profile-activities" aria-selected="false">Donations</a>
                <a class="nav-link mb-0 d-flex justify-content-between align-items-center" data-toggle="pill" href="#profile-pro-stock" aria-selected="false">User Notes</a>
                <a class="nav-link mb-0 d-flex justify-content-between align-items-center <?php if(isset($_GET['update_pass'])){ echo 'active'; } ?>" data-toggle="pill" href="#reset-password" aria-selected="false">Reset Password</a>
            </div>
        </div></div>

        <div class="card"><div class="card-body">
            <h6>About :</h6>
            <p class="text-muted font-13"><?php echo $user['Bio']; ?></p>
        </div></div>

        <div class="card"><div class="card-body">
            <h4 class="mt-0 header-title mb-3">Contact</h4>
            <ul class="list-unstyled mb-0">
                <li><i class="mdi mdi-phone mr-2 text-success font-18"></i> <b> phone </b> : <?php echo $user['phone']; ?></li>
                <li class="mt-2"><i class="mdi mdi-email-outline text-success font-18 mt-2 mr-2"></i> <b> Email </b> : <?php echo $user['email']; ?></li>
                <li class="mt-2"><i class="mdi mdi-map-marker text-success font-18 mt-2 mr-2"></i> <b>Location</b> : <?php echo $user['address']." ".$user['zip'].' '.$user['city'].' '.$user['country']; ?></li>
            </ul>
        </div></div>
    </div>

    <div class="col-lg-9">
        <div class="card"><div class="card-body">
            <div class="tab-content" id="profile-tabContent">

                <!-- Reset Password (unchanged except cosmetics) -->
                <div class="tab-pane fade <?php if(isset($_GET['update_pass'])){ echo 'show active'; } ?>" id="reset-password">
                    <div class="activity">
                        <h1 class="mt-0 header-title bold">Reset Password</h1>
                        <?php
                        if(isset($_GET['status']) && $_GET['status']=='false'){ echo '<p class="text-danger">'.htmlspecialchars($_GET['msg']).'</p>'; }
                        if(isset($_GET['status']) && $_GET['status']=='true'){ echo '<p class="text-success">'.htmlspecialchars($_GET['msg']).'</p>'; }
                        ?>
                        <form action="" method="post">
                            <div class="row">
                                <div class="col-12 mb-4 d-none"><input type="password" name="current_pass" class="form-control" placeholder="Current Password"></div>
                                <div class="col-12 mb-4" style="position:relative">
                                    <input type="password" name="new_pass" class="form-control" id="new_pass" placeholder="New Password" required>
                                    <i class="fa fa-eye toggle-password" toggle="#new_pass"></i>
                                </div>
                                <div class="col-12 mb-4" style="position:relative">
                                    <input type="password" name="new_confirm_pass" id="new_confirm_pass" class="form-control" placeholder="Confirm Password" required>
                                    <i class="fa fa-eye toggle-password" toggle="#new_confirm_pass"></i>
                                </div>
                                <div class="col-12 mb-4"><input type="submit" class="btn btn-success waves-effect waves-light" name="submit"></div>
                            </div>
                        </form>
                        <?php
                        if(isset($_POST['submit'])){
                            $Q="SELECT * FROM Users WHERE id='".$_SESSION['user']['id']."' AND password='".$_POST['current_pass']."'";
                            $re=mysqli_query($conn,$Q);
                            if(mysqli_num_rows($re)>0){
                                if($_POST['new_pass']===$_POST['new_confirm_pass']){
                                    $SQL="UPDATE `Users` SET `password`='".$_POST['new_pass']."' WHERE `id`='".$user['id']."'";
                                    mysqli_query($conn,$SQL);
                                    echo '<script> location.search="?id='.$user['id'].'&status=true&msg=Password has been successfully changed!&update_pass=true"; </script>';
                                } else {
                                    echo '<script> location.search="?id='.$user['id'].'&status=false&msg=new passwords did not matched!&update_pass=true"; </script>';
                                }
                            } else {
                                if($_POST['new_pass']===$_POST['new_confirm_pass']){
                                    $SQL="UPDATE `Users` SET `password`='".$_POST['new_pass']."' WHERE `id`='".$user['id']."'";
                                    mysqli_query($conn,$SQL);
                                    echo '<script> location.search="?id='.$user['id'].'&status=true&msg=Password has been successfully changed!&update_pass=true"; </script>';
                                } else {
                                    echo '<script> location.search="?id='.$user['id'].'&status=false&msg=new passwords did not matched!&update_pass=true"; </script>';
                                }
                            }
                        }
                        ?>
                    </div>
                </div>

                <!-- Fundraiser Overview (graphs removed, add Status table) -->
                <div class="tab-pane fade" id="profile-dash">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="header-title mt-0" style="display: flex;">
                            Fundraiser Status (<span id="selectedYear"><?php echo $selectedYear; ?></span>)
                            <!-- 3-dots year dropdown -->
                            <div class="dropdown">
                                <button
                                    class="btn btn-link p-0 dropdown-toggle"
                                    type="button"
                                    data-toggle="dropdown" data-bs-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false"
                                    title="Change year"
                                >
                                    <i class="mdi mdi-dots-horizontal" style="font-size:20px;"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right" id="yearDropdown"></div>
                            </div>
                        </h4>

                        <div class="d-flex align-items-center" style="gap:8px;">
                            <a class="btn btn-outline-secondary btn-sm"
                                href="export_user_status_csv.php?id=<?php echo (int)$user['id']; ?>">
                                <i class="mdi mdi-download mr-1"></i> Download
                            </a>
                        </div>
                    </div>


                    <!-- Status table -->
                    <div class="table-responsive mt-3">
                        <table class="table table-hover table-sticky" id="fundraiser_status_table">
                            <thead class="thead-light">
                                <tr>
                                    <th>Bill Type</th>
                                    <th>Eligibility</th>
                                    <th>Countdown (days)</th>
                                    <th>Update</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $mapNames = ['medical'=>'Medical','living'=>'Living Expenses','memorial'=>'Memorial','school'=>'School'];
                                $editable = roleCanUpdate($conn);
                                $res = $conn->query("SELECT * FROM user_category_status WHERE user_id=".(int)$user['id']." ORDER BY FIELD(category,'medical','living','memorial','school')");
                                while($row=$res->fetch_assoc()){
                                    [$label,$countdown,$daysInt] = eligibilityForRow($row);
                                    $cat = $row['category'];
                                    echo '<tr data-category="'.$cat.'">';
                                    echo '<td>'.htmlspecialchars($mapNames[$cat]).'</td>';
                                    echo '<td class="eligibility-cell">'.badgeFor($label).'</td>';
                                    echo '<td class="countdown-cell">'.htmlspecialchars($countdown).'</td>';
                                    echo '<td>';
                                    if($editable){
                                        $placeholder = ($label==='In Progress') ? 'N/A' : ($daysInt===0 ? '0' : (string)$daysInt);
                                        echo '<div class="input-group input-group-sm" style="max-width:160px">';
                                        echo '<input type="text" class="form-control status-input" value="'.htmlspecialchars($placeholder).'" />';
                                        echo '<div class="input-group-append"><button class="btn btn-primary btn-sm apply-update" type="button">Update</button></div>';
                                        echo '</div>';
                                        echo '<div class="text-muted small mt-1">Enter N/A, 0, or days</div>';
                                    } else {
                                        echo '<span class="muted-cell">No access</span>';
                                    }
                                    echo '</td>';
                                    echo '</tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card shadow-none  overflow-hidden">
                                <div class="card-body bg-gradient2">
                                    <div class="">
                                        <div class="card-icon">
                                            <i class="fas fa-coins"></i>
                                        </div>
                                        <h2 class="font-weight-bold text-white">
                                            <?php
                                                // Assuming your database connection is in $conn
                                                $user_id = $user['id'];// Get the user id dynamically
                                                
                                                // SQL query to sum all donations for the given user
                                                    $query_donations = "
                                                    SELECT 
                                                        SUM(d.donated_amount) AS total_donations
                                                    FROM
                                                        donations d
                                                    INNER JOIN
                                                        fund_raise_applications fa ON d.fundraiser_id = fa.id
                                                    WHERE
                                                        fa.user_id = $user_id
                                                ";
                                                $re=mysqli_query($conn,$query_donations);
                                                $row=mysqli_fetch_assoc($re);
                                                echo "$".number_format($row['total_donations'],2);
                                            ?>
                                        </h2>
                                        <p class="text-white mb-0 font-16">Total Donations</p>                                            
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card shadow-none overflow-hidden">
                                <div class="card-body bg-gradient1">
                                    <div class="">
                                        <div class="card-icon">
                                            <i class="far fa-user"></i>
                                        </div>
                                        <h2 class="font-weight-bold text-white">
                                            <?php
                                                // Assuming your database connection is in $conn
                                                $user_id = $user['id'];// Get the user id dynamically
                                                
                                                // SQL query to sum all tips for the given user
                                                    $query_tips = "
                                                    SELECT 
                                                        SUM(d.tip) AS total_tips
                                                    FROM
                                                        donations d
                                                    INNER JOIN
                                                        fund_raise_applications fa ON d.fundraiser_id = fa.id
                                                    WHERE
                                                        fa.user_id = $user_id
                                                ";
                                                $re=mysqli_query($conn,$query_tips);
                                                $row=mysqli_fetch_assoc($re);
                                                echo "$".number_format($row['total_tips'],2);
                                            ?>
                                        </h2>
                                        <p class="text-white mb-0 font-16">Total Tips</p>                                            
                                    </div>
                                </div><!--end card-body-->
                            
                            </div><!--end card-->
                        </div>
                    </div>

                    <!-- Latest Fundraisers list preserved, date filter preserved -->
                    <div class="row mt-4">
                        <div class="col-md-6"><h4 class="header-title mt-0 mb-3">Latest Fundraisers</h4></div>
                        <div class="col-md-6 text-right">
                            <div class="d-flex" style="gap:10px; justify-content:flex-end;">
                                <label style="display:flex;align-items:center;gap:10px;">From: <input type="date" id="minDate" placeholder="mm/dd/yyyy"></label>
                                <label style="display:flex;align-items:center;gap:10px;">To: <input type="date" id="maxDate" placeholder="mm/dd/yyyy"></label>
                            </div>
                        </div>
                        <div class="col-md-12 table-responsive">
                            <table class="table table-hover mb-0 w-100" id="dashboard_table_latest_fundraisers">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Application</th>
                                        <th>Fundraising For</th>
                                        <th>Target</th>
                                        <th>Location</th>
                                        <th>date</th>
                                        <th>Submitted By</th>
                                        <th>Reactions</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $Q="SELECT * FROM `fund_raise_applications`
                                    WHERE `user_id`='".$user['id']."'
                                    AND YEAR(`createDate`) = ".$selectedYear."
                                    ORDER BY `id` DESC";
                                $re=mysqli_query($conn,$Q);
                                while($row=mysqli_fetch_assoc($re)){
                                    ?>
                                    <tr>
                                        <td>#<?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['fundraising_for']); ?></td>
                                        <td><?php echo "$".number_format((float)$row['target_amount'],2); ?></td>
                                        <td><?php echo htmlspecialchars($row['zip'].' - '.$row['state']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($row['createDate'])); ?></td>
                                        <td>
                                            <?php
                                            $Qr="SELECT fname,lname FROM Users WHERE id='".(int)$row['user_id']."'";
                                            $rer=mysqli_query($conn,$Qr); $rowsr=mysqli_fetch_assoc($rer);
                                            echo htmlspecialchars($rowsr['fname']." ".$rowsr['lname']);
                                            ?>
                                        </td>
                                        <td>
                                            <a href="view_reactions.php?fundraise_id=<?php echo $row['id']; ?>">
                                            <?php
                                            $SQL="SELECT * FROM `reactions` WHERE `fundraise_id` ='".$row['id']."' ORDER BY id DESC LIMIT 3";
                                            $res=mysqli_query($conn,$SQL);
                                            while($em=mysqli_fetch_assoc($res)){ echo '<img src="../'.htmlspecialchars($em['emoji']).'" style="width:30px;height:30px;">'; }
                                            $SQL="SELECT count(*) as total_reactions FROM `reactions` WHERE `fundraise_id` ='".$row['id']."'";
                                            $res=mysqli_query($conn,$SQL);
                                            $cnt=mysqli_fetch_assoc($res);
                                            if((int)$cnt['total_reactions']>3){ echo '<span>'.(int)$cnt['total_reactions'].'+</span>'; }
                                            ?>
                                            </a>
                                        </td>
                                        <td>
                                            <?php
                                            $s = (string)$row['status'];
                                            if($s==='0') echo '<span class="badge badge-boxed badge-soft-warning">Incomplete</span>';
                                            if($s==='1') echo '<span class="badge badge-boxed badge-soft-primary">Complete</span>';
                                            if($s==='2') echo '<span class="badge badge-boxed badge-soft-success">Verified</span>';
                                            if($s==='3') echo '<span class="badge badge-boxed badge-soft-danger">Rejected</span>';
                                            if($s==='4') echo '<span class="badge badge-boxed badge-soft-info">Canceled</span>';
                                            ?>
                                        </td>
                                        <td>
                                            <div style="display:flex;gap:10px;">
                                                <?php if($_SESSION['user']['role']=='admin'){ ?>
                                                    <a href="view_fund_raiser.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" data-toggle="tooltip" title="View"><i class="fa fa-eye text-white"></i></a>
                                                    <a href="update_status.php?id=<?php echo $row['id']; ?>&table=fund_raise_applications&column=status&status=2&page=fundraisers" class="btn btn-success" data-toggle="tooltip" title="Approve"><i class="fa fa-check text-white"></i></a>
                                                    <a data-toggle="modal" data-animation="bounce" data-target=".bs-example-modal-center<?php echo $row['id']; ?>" class="btn btn-danger" data-toggle="tooltip" title="Reject"><i class="fa fa-ban text-white"></i></a>
                                                    <div class="modal fade bs-example-modal-center<?php echo $row['id']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
                                                            <div class="modal-header"><h5 class="modal-title">Are You Sure?</h5><button type="button" class="close" data-dismiss="modal"><span>&times;</span></button></div>
                                                            <div class="modal-body"><h4>Please Specify Reason:</h4><textarea class="form-control w-100" row="3" id="Reason_<?php echo $row['id']; ?>" placeholder="write details here...."></textarea></div>
                                                            <div class="modal-footer"><button type="button" class="btn btn-danger waves-effect waves-light reject_btn" data-fundrais_id="<?php echo $row['id']; ?>">Reject</button></div>
                                                        </div></div>
                                                    </div>
                                                <?php } ?>
                                                <?php if($_SESSION['user']['role']=='user'){ ?>
                                                    <a href="view_fund_raiser.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" data-toggle="tooltip" title="View"><i class="fa fa-eye text-white"></i></a>
                                                    <a href="update_status.php?id=<?php echo $row['id']; ?>&table=fund_raise_applications&column=status&status=4&page=fundraisers" class="btn btn-danger" data-toggle="tooltip" title="Cancel"><i class="fa fa-ban text-white"></i></a>
                                                <?php } ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                } // while
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- End Latest Fundraisers -->
                </div>

                <!-- Donations tab (unchanged) -->
                <div class="tab-pane fade" id="profile-activities">
                    <div class="activity">
                        <table width="100%" class="table" id="datatable-buttons-one">
                            <thead>
                                <tr>
                                    <td><h4 class="mt-0 header-title mb-3">Date</h4></td>
                                    <td><h4 class="mt-0 header-title mb-3">Fundraiser</h4></td>
                                    <td><h4 class="mt-0 header-title mb-3">Amount</h4></td>
                                    <td><h4 class="mt-0 header-title mb-3">Comments</h4></td>
                                </tr>
                            </thead>
                            <?php
                            $Q="SELECT d.*, f.user_id FROM donations d INNER JOIN fund_raise_applications f ON d.fundraiser_id=f.id WHERE f.user_id='".$user['id']."'";
                            $re=mysqli_query($conn,$Q);
                            while($row=mysqli_fetch_assoc($re)){ ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($row['createDate'])); ?></td>
                                    <td>
                                        <?php
                                        if($row['dont_display_name']==="No"){
                                            if($row['user_id']){ echo '<h5 class="my-0">'.htmlspecialchars($row['name']).'</h5>'; }
                                            else { echo '<h5 class="my-0">Guest</h5>'; }
                                        } else { echo '<h5 class="my-0">Unknown</h5>'; }
                                        ?>
                                    </td>
                                    <td><?php echo number_format((float)$row['donated_amount'],2); ?></td>
                                    <td><?php echo htmlspecialchars($row['remarks']); ?></td>
                                </tr>
                            <?php } ?>
                        </table>
                    </div>
                </div>

                <!-- Notes tab (kept, minor tweaks) -->
                <div class="tab-pane fade" id="profile-pro-stock">
                    <h4 class="mt-0 header-title mb-4">📝 Notes</h4>
                    <form id="noteForm" class="mb-4">
                        <div class="form-group">
                            <label for="note">Add a new note:</label>
                            <textarea name="note" id="note" class="form-control shadow-sm" rows="3" placeholder="Write your note..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary mt-2"><i class="fas fa-plus mr-1"></i> Add Note</button>
                    </form>
                    <div id="notesContainer"><div class="text-muted">Loading notes...</div></div>
                </div>

                <!-- Profile settings (unchanged) -->
                <div class="tab-pane fade <?php if(!isset($_GET['chart']) && !isset($_GET['update_pass'])){ echo 'show active'; } ?>" id="profile-settings">
                    <div class="row"><div class="col-lg-12">
                        <form method="post" action="" enctype="multipart/form-data">
                            <?php if($user['image']){ ?>
                                <input type="file" id="input-file-now-custom-1" name="image" class="dropify" data-default-file="assets/images/users/<?php echo $user['image'] ?>"/>
                            <?php } else { ?>
                                <input type="file" id="input-file-now-custom-1" name="image" class="dropify" data-default-file="assets/images/users/user-4.jpg"/>
                            <?php } ?>
                            <div class="form-horizontal form-material mb-0">
                                <div class="form-group row">
                                    <div class="col-md-6"><input type="text" name="fname" placeholder="First Name" value="<?php echo $user['fname'] ?>" class="form-control"></div>
                                    <div class="col-md-6"><input type="text" name="lname" placeholder="Last Name" value="<?php echo $user['lname'] ?>" class="form-control"></div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-4"><input type="email" name="email" placeholder="Email" value="<?php echo $user['email'] ?>" class="form-control"></div>
                                    <div class="col-md-4"><input type="tel" name="phone" placeholder="phone" value="<?php echo $user['phone']; ?>" class="form-control"></div>
                                    <div class="col-md-4"><input type="text" placeholder="address" name="address" value="<?php echo $user['address'] ?>" class="form-control"></div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-4"><input type="text" name="zip" placeholder="Zip" value="<?php echo $user['zip'] ?>" class="form-control"></div>
                                    <div class="col-md-4"><input type="text" name="city" placeholder="city" value="<?php echo $user['city'] ?>" class="form-control"></div>
                                    <div class="col-md-4"><input type="text" name="country" placeholder="country" value="<?php echo $user['country'] ?>" class="form-control"></div>
                                </div>
                                <div class="form-group">
                                    <textarea rows="5" placeholder="About" name="about" class="form-control"><?php echo $user['Bio'] ?></textarea>
                                    <button class="btn btn-primary btn-sm text-light px-4 mt-3 float-right mb-0" type="submit" name="update_profile">Update Profile</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        if (isset($_POST['update_profile'])) {
                            $uid = (int)$user['id'];
                            $fname = mysqli_real_escape_string($conn, $_POST['fname']);
                            $lname = mysqli_real_escape_string($conn, $_POST['lname']);
                            $email = mysqli_real_escape_string($conn, $_POST['email']);
                            $phone = mysqli_real_escape_string($conn, $_POST['phone']);
                            $address = mysqli_real_escape_string($conn, $_POST['address']);
                            $zip = mysqli_real_escape_string($conn, $_POST['zip']);
                            $city = mysqli_real_escape_string($conn, $_POST['city']);
                            $country = mysqli_real_escape_string($conn, $_POST['country']);
                            $about = mysqli_real_escape_string($conn, $_POST['about']);

                            $imageNewName = $user['image'];
                            if(isset($_FILES['image']['name']) && $_FILES['image']['error']===0){
                                $image = $_FILES['image']['name'];
                                $imageTmpName = $_FILES['image']['tmp_name'];
                                $imageExt = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                                $allowedExts = ['jpg','jpeg','png'];
                                if(in_array($imageExt,$allowedExts)){
                                    if($_FILES['image']['size'] <= 5000000){
                                        $imageNewName = uniqid('', true) . '.' . $imageExt;
                                        $dest = 'assets/images/users/'.$imageNewName;
                                        if(!is_dir('assets/images/users/')){ mkdir('assets/images/users/',0777,true); }
                                        move_uploaded_file($imageTmpName,$dest);
                                    }
                                }
                            }

                            $updateQuery = "UPDATE Users SET 
                                fname='$fname', lname='$lname', email='$email', phone='$phone',
                                address='$address', zip='$zip', city='$city', country='$country',
                                Bio='$about', image='$imageNewName'
                                WHERE id=$uid";
                            if (mysqli_query($conn, $updateQuery)) {
                                $_SESSION['user']['image']=$imageNewName;
                                echo "<script> location.reload(); </script>";
                            } else {
                                echo "<script> location.reload(); </script>";
                            }
                        }
                        ?>
                    </div></div>
                </div>

            </div><!-- tab-content -->
        </div></div>
    </div>
</div><!-- row -->

</div><!-- container -->

<style>
.dropdown-menu .active:before{ content:"\2713"!important; display:block; color:#1ECAB8; }
.dropdown-menu .active{ display:flex!important; align-items:center; gap:10px; }
</style>

<?php include('inc/footer.php') ?>
</div></div>

<?php include('inc/footer_links.php'); ?>

<!-- Modal: change role (kept) -->
<div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title mt-0">Select New Role</h5><button type="button" class="close" data-dismiss="modal">×</button></div>
    <div class="modal-body">
      <form action="" method="post">
        <div class="row">
          <div class="col-md-12">
            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
            <select class="form-control" name="select_user">
            <?php
            $QQ=$conn->prepare("SELECT * FROM `roles` ORDER BY `role_name` ASC"); $QQ->execute(); $resss=$QQ->get_result();
            while ($roles = $resss->fetch_Assoc()){
                $sel = ($roles['id']==$user['role_id']) ? 'selected' : '';
                echo '<option value="'.$roles['id'].'" '.$sel.'>'.$roles['role_name'].'</option>';
            }
            ?>
            </select>
          </div>
          <div class="col-12 text-right"><input type="submit" name="submit_change_role" value="Update" class="form-control btn btn-primary mt-2"></div>
        </div>
      </form>
    </div>
  </div></div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.1/jquery-ui.min.js" integrity="sha512-MSOo1aY+3pXCOCdGAYoBZ6YGI0aragoQsg1mKKBHXCYPIWxamwOE7Drh+N5CPgGI5SA9IEKJiPjdfqWFWmZtRA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
$(function(){
  var $dd = $('#yearDropdown');
  var selected = parseInt('<?php echo $selectedYear; ?>', 10);
  var current  = new Date().getFullYear();
  var start = current;         // newest
  var end   = current - 6;     // show last 7 years

  for (var y = start; y >= end; y--) {
    var $item = $('<a class="dropdown-item" href="#"></a>');
    $item.text(y + (y === selected ? ' ✓' : ''));
    (function(year){
      $item.on('click', function(e){
        e.preventDefault();
        var params = new URLSearchParams(window.location.search);
        params.set('id', '<?php echo (int)$user['id']; ?>');
        params.set('year', year);
        window.location.search = params.toString();
      });
    })(y);
    $dd.append($item);
  }
});
</script>


<script>
$(".toggle-password").click(function(){
  $(this).toggleClass("fa-eye fa-eye-slash");
  var input = $($(this).attr("toggle"));
  if (input.attr("type") == "password") { input.attr("type","text"); } else { input.attr("type","password"); }
});
</script>

<!-- DataTables wiring for Donations and Latest Fundraisers -->
<script>
$(function(){
  // Donations table
  $('#datatable-buttons-one').DataTable({
    lengthChange:false,
    dom:'Bfrtip',
    buttons:['copy','excel','pdf','colvis']
  });

  // Latest fundraisers table with date range filter
  $.fn.dataTable.ext.search.push(function(settings,data){
      if(settings.nTable.id!=='dashboard_table_latest_fundraisers') return true;
      var min=$('#minDate').val(), max=$('#maxDate').val(), dateStr=data[4]||'';
      var p=dateStr.split('/'); if(p.length!==3) return true;
      var formatted=p[2]+'-'+p[1]+'-'+p[0];
      if(min && formatted<min) return false;
      if(max && formatted>max) return false;
      return true;
  });
  var table=$('#dashboard_table_latest_fundraisers').DataTable({
    responsive:true, pageLength:10, ordering:true,
    dom:'Bfrtip', buttons:['copy','excel','pdf','colvis'],
    language:{ search:'Search fundraisers:' }
  });
  $('#minDate,#maxDate').on('change', function(){ table.draw(); });

  // Inline Update for Status table
  $(document).on('click','.apply-update', function(){
    var $row=$(this).closest('tr');
    var cat=$row.data('category');
    var val=$row.find('input.status-input').val().trim();
    $(this).prop('disabled', true);
    $.post('', {action:'update_category_status', category:cat, value:val}, function(resp){
        if(resp && resp.ok){
            $row.find('.eligibility-cell').html(renderBadge(resp.eligibility));
            $row.find('.countdown-cell').text(resp.countdown);
        }else{
            alert(resp && resp.error ? resp.error : 'Update failed');
        }
    }, 'json').always(()=>{$('.apply-update', $row).prop('disabled', false);location.reload()});
  });

  function renderBadge(lab){
    if(lab==='Eligible') return '<span class="badge badge-eligible">Eligible</span>';
    if(lab==='Restricted') return '<span class="badge badge-restricted">Restricted</span>';
    return '<span class="badge badge-progress">In&nbsp;Progress</span>';
  }

  // Notes system unchanged
  function loadNotes(){
    $.get('ajax_fetch_notes.php', { user_id: currentUserId }, function(html){
      $('#notesContainer').html(html);
    }).fail(function(){ $('#notesContainer').html('<div class="text-danger">Failed to load notes.</div>'); });
  }
  loadNotes();
  $('#noteForm').on('submit', function(e){
    e.preventDefault();
    var note=$('#note').val().trim(); if(!note) return;
    $.post('ajax_add_note.php', { note:note, user_id:currentUserId }, function(){
      $('#note').val(''); loadNotes();
    }).fail(function(){ alert('Error adding note.'); });
  });
  $(document).on('click','.delete-note', function(){
    var id=$(this).data('id');
    if(confirm('Are you sure you want to delete this note?')){
      $.post('ajax_delete_note.php', { id:id, user_id:currentUserId }, function(){ loadNotes(); })
       .fail(function(){ alert('Error deleting note.'); });
    }
  });
});
</script>
</body>
</html>
