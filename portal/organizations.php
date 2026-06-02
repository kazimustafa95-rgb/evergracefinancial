<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Evergrace — Organizations</title>
    <?php include('inc/links.php'); ?>
</head>
<body>

<?php include('inc/topbar.php'); ?>

<div class="page-wrapper-img">
  <div class="page-wrapper-img-inner">
    <div class="sidebar-user media">
      <?php if(!empty($_SESSION['user']['image'])){ ?>
        <img src="assets/images/users/<?php echo $_SESSION['user']['image'] ?>" class="rounded-circle img-thumbnail mb-1" alt="user">
      <?php } else { ?>
        <img src="assets/images/users/user-4.jpg" class="rounded-circle img-thumbnail mb-1" alt="user">
      <?php } ?>
      <span class="online-icon"><i class="mdi mdi-record text-success"></i></span>
      <div class="media-body">
        <h5 class="text-light"><?php echo $_SESSION['user']['fname']." ".$_SESSION['user']['lname']; ?></h5>
        <ul class="list-unstyled list-inline mb-0 mt-2">
          <li class="list-inline-item"><a data-toggle="tooltip" title="Profile" href="edit-user.php?id=<?php echo $_SESSION['user']['id'] ?>"><i class="mdi mdi-account text-light"></i></a></li>
          <li class="list-inline-item"><a data-toggle="tooltip" title="Logout" href="logout.php"><i class="mdi mdi-power text-danger"></i></a></li>
        </ul>
      </div>
    </div>
    <div class="row"><div class="col-sm-12">
      <div class="page-title-box">
        <h4 class="page-title mb-2"><i class="mdi mdi-domain mr-2"></i>Organizations</h4>
        <div class=""><ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
          <li class="breadcrumb-item active">Organizations</li>
        </ol></div>
      </div>
    </div></div>
  </div>
</div>

<div class="page-wrapper">
<div class="page-wrapper-inner">

<?php include('inc/left_sidebar.php'); ?>

<div class="page-content">
<div class="container-fluid">

<?php
// ---------- helpers ----------
function isPrivileged($conn){
  // Manager / Executive / Admin can approve/reject and add directly
  $uid = isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : 0;
  if(!$uid) return false;
  return userHasRole($uid,'admin',$conn) || userHasRole($uid,'Executive',$conn) || userHasRole($uid,'Manager',$conn);
}
function isSpecialist($conn){
  $uid = isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : 0;
  if(!$uid) return false;
  // either by name or by role id 8, cover both
  if (userHasRole($uid,'Specialist',$conn)) return true;
  $q = $conn->query("SELECT role_id FROM Users WHERE id=".$uid." LIMIT 1");
  $r = $q ? $q->fetch_assoc() : null;
  return $r && (int)$r['role_id']===8;
}

// ---------- ensure table ----------
$conn->query("
CREATE TABLE IF NOT EXISTS organizations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  org_name VARCHAR(255) NOT NULL,
  org_type ENUM('profit','non-profit') NOT NULL,
  org_focus VARCHAR(255) DEFAULT NULL,
  address TEXT DEFAULT NULL,
  phone VARCHAR(100) DEFAULT NULL,
  email VARCHAR(190) DEFAULT NULL,
  status TINYINT(1) NOT NULL DEFAULT 0, -- 0=pending,1=approved,2=rejected
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  added_by INT DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

// ---------- filter by status via ?status= ----------
$mapStatus = ['pending'=>0,'approved'=>1,'rejected'=>2];
$filterKey = isset($_GET['status']) ? strtolower($_GET['status']) : 'approved';
if (!isset($mapStatus[$filterKey])) $filterKey = 'approved';
$filterVal = $mapStatus[$filterKey];

// ---------- create / update ----------
$uid = (int)($_SESSION['user']['id'] ?? 0);
$priv = isPrivileged($conn);
$spec = isSpecialist($conn);

// Add / Update handler
if (isset($_POST['org_submit'])) {
  $org_name  = trim($_POST['org_name'] ?? '');
  $org_type  = ($_POST['org_type'] ?? 'profit') === 'non-profit' ? 'non-profit' : 'profit';
  $org_focus = trim($_POST['org_focus'] ?? '');
  $address   = trim($_POST['address'] ?? '');
  $phone     = trim($_POST['phone'] ?? '');
  $email     = trim($_POST['email'] ?? '');
  $idToEdit  = (int)($_POST['org_id'] ?? 0);

  // Specialist can only submit as Pending
  // Privileged users can choose status (pending/approved/rejected)
  $status_in = (int)($_POST['status'] ?? 0);
  if ($spec && !$priv) {
    $status = 0; // force pending
  } else {
    $status = in_array($status_in,[0,1,2],true) ? $status_in : 1; // default approved for privileged
  }

  if ($org_name==='') {
    echo '<div class="alert alert-danger">Organization name is required.</div>';
  } else {
    if ($idToEdit>0) {
      // Only privileged can edit status; specialists can edit their own pending submissions' content
      if ($priv) {
        $stmt = $conn->prepare("UPDATE organizations SET org_name=?, org_type=?, org_focus=?, address=?, phone=?, email=?, status=? WHERE id=?");
        $stmt->bind_param('ssssssii',$org_name,$org_type,$org_focus,$address,$phone,$email,$status,$idToEdit);
      } else {
        // specialist edit (no status change)
        $stmt = $conn->prepare("UPDATE organizations SET org_name=?, org_type=?, org_focus=?, address=?, phone=?, email=? WHERE id=? AND added_by=?");
        $stmt->bind_param('ssssssii',$org_name,$org_type,$org_focus,$address,$phone,$email,$idToEdit,$uid);
      }
      $stmt->execute(); $stmt->close();
      echo '<div class="alert alert-success">Organization updated.</div>';
    } else {
      $stmt = $conn->prepare("INSERT INTO organizations(org_name,org_type,org_focus,address,phone,email,status,added_by) VALUES (?,?,?,?,?,?,?,?)");
      $stmt->bind_param('ssssssii',$org_name,$org_type,$org_focus,$address,$phone,$email,$status,$uid);
      $stmt->execute(); $stmt->close();
      echo '<div class="alert alert-success">Organization submitted'.($priv && $status===1?' and approved.':' and pending approval.').'</div>';
    }
    echo "<script>setTimeout(function(){ window.location = '".$_SERVER['PHP_SELF']."?status=".$filterKey."'; }, 600);</script>";
  }
}

// Approve/Reject (privileged only)
if ($priv && isset($_GET['action'], $_GET['id']) && in_array($_GET['action'], ['approve','reject'], true)) {
  $oid = (int)$_GET['id'];
  $newStatus = $_GET['action']==='approve' ? 1 : 2;
  $conn->query("UPDATE organizations SET status=".$newStatus." WHERE id=".$oid." LIMIT 1");
  echo "<script>window.location='?status=".$filterKey."';</script>";
  exit;
}

// For edit form (optional)
$editRow = null;
if (isset($_GET['edit'])) {
  $eid=(int)$_GET['edit'];
  $q = $conn->query("SELECT * FROM organizations WHERE id=".$eid." LIMIT 1");
  $editRow = $q ? $q->fetch_assoc() : null;
}

// ---------- Add / Edit form ----------
?>
<div class="row">
  <div class="col-12">
    <div class="card"><div class="card-body">
      <h3 class="mt-0 bold"><?php echo $editRow ? 'Edit Organization' : 'Add Organization'; ?></h3>

      <form method="post" action="">
        <input type="hidden" name="org_id" value="<?php echo (int)($editRow['id'] ?? 0); ?>">

        <div class="form-group">
          <label>Organization Name</label>
          <input type="text" class="form-control" name="org_name" required
                 value="<?php echo htmlspecialchars($editRow['org_name'] ?? ''); ?>">
        </div>

        <div class="form-group">
          <label>Organization Type</label>
          <select class="form-control" name="org_type" required>
            <?php
              $t = $editRow['org_type'] ?? 'profit';
              echo '<option value="profit"'.($t==='profit'?' selected':'').'>Profit</option>';
              echo '<option value="non-profit"'.($t==='non-profit'?' selected':'').'>Non-profit</option>';
            ?>
          </select>
        </div>

        <div class="form-group">
          <label>Organization Focus</label>
          <input type="text" class="form-control" name="org_focus"
                 value="<?php echo htmlspecialchars($editRow['org_focus'] ?? ''); ?>">
        </div>

        <div class="form-group">
          <label>Address</label>
          <textarea class="form-control" rows="2" name="address"><?php echo htmlspecialchars($editRow['address'] ?? ''); ?></textarea>
        </div>

        <div class="form-group">
          <label>Phone</label>
          <input type="text" class="form-control" name="phone"
                 value="<?php echo htmlspecialchars($editRow['phone'] ?? ''); ?>">
        </div>

        <div class="form-group">
          <label>Email</label>
          <input type="email" class="form-control" name="email"
                 value="<?php echo htmlspecialchars($editRow['email'] ?? ''); ?>">
        </div>

        <?php if ($priv): ?>
          <div class="form-group">
            <label>Status</label>
            <select class="form-control" name="status">
              <?php
                $sv = isset($editRow) ? (int)$editRow['status'] : 1;
                echo '<option value="0"'.($sv===0?' selected':'').'>Pending</option>';
                echo '<option value="1"'.($sv===1?' selected':'').'>Approved</option>';
                echo '<option value="2"'.($sv===2?' selected':'').'>Rejected</option>';
              ?>
            </select>
          </div>
        <?php else: ?>
          <input type="hidden" name="status" value="0"><!-- Specialist force pending -->
        <?php endif; ?>

        <button type="submit" name="org_submit" class="btn btn-primary mt-2"><?php echo $editRow ? 'Update' : 'Submit'; ?></button>
        <?php if ($editRow): ?>
          <a class="btn btn-secondary mt-2" href="<?php echo $_SERVER['PHP_SELF'].'?status='.$filterKey; ?>">Cancel</a>
        <?php endif; ?>
      </form>
    </div></div>
  </div>
</div>

<hr>

<?php
// ---------- list by status ----------
$badge = function($s){
  if ($s==0) return '<span class="badge badge-warning">Pending</span>';
  if ($s==1) return '<span class="badge badge-success">Approved</span>';
  return '<span class="badge badge-danger">Rejected</span>';
};

// fetch
$sql = "SELECT * FROM organizations ORDER BY created_at DESC";
$res = $conn->query($sql);
?>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-center justify-content-between">
      <h4 class="mt-0">Organization Data</h4>
      <div>
        <a href="?status=pending"  class="btn btn-outline-secondary btn-sm <?php echo $filterKey==='pending'?'active':''; ?>">Pending</a>
        <a href="?status=approved" class="btn btn-outline-secondary btn-sm <?php echo $filterKey==='approved'?'active':''; ?>">Approved</a>
        <a href="?status=rejected" class="btn btn-outline-secondary btn-sm <?php echo $filterKey==='rejected'?'active':''; ?>">Rejected</a>
      </div>
    </div>
    <div class="table-responsive mt-2">
      <table class="table table-bordered table-striped" id="datatable-buttons">
        <thead>
          <tr>
            <th>#</th>
            <th>Organization</th>
            <th>Type</th>
            <th>Focus</th>
            <th>Fundraisers Completed</th>
            <th>Fundraisers Pending</th>
            <th>Total Fund Raised</th>
            <th>Created</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $i=1;
        if ($res && $res->num_rows){
          while($row=$res->fetch_assoc()){

            $orgName = $conn->real_escape_string($row['org_name']);

            $qCompleted = "
              SELECT COUNT(*) AS total 
              FROM fund_raise_applications 
              WHERE IsPaid = 1 
              AND FIND_IN_SET('$orgName', organization)
            ";
            $rCompleted = $conn->query($qCompleted);
            $completedFundraisers = $rCompleted->fetch_assoc()['total'] ?? 0;

            // Pending
            $qPending = "
              SELECT COUNT(*) AS total 
              FROM fund_raise_applications 
              WHERE IsPaid = 0 
              AND FIND_IN_SET('$orgName', organization)
            ";
            $rPending = $conn->query($qPending);
            $pendingFundraisers = $rPending->fetch_assoc()['total'] ?? 0;

            // Total Funds Raised
            $qFunds = "
              SELECT SUM(target_amount) AS total 
              FROM fund_raise_applications 
              WHERE IsPaid = 1 
              AND FIND_IN_SET('$orgName', organization)
            ";
            $rFunds = $conn->query($qFunds);
            $totalFunds = $rFunds->fetch_assoc()['total'] ?? 0;
            
            echo '<tr>';
            echo '<td>'.($i++).'</td>';
            echo '<td>'.htmlspecialchars($row['org_name']).'</td>';
            echo '<td>'.htmlspecialchars($row['org_type']).'</td>';
            echo '<td>'.htmlspecialchars($row['org_focus']).'</td>';
            echo '<td>'.$completedFundraisers.'</td>';
            echo '<td>'.$pendingFundraisers.'</td>';
            echo '<td>'.number_format($totalFunds).'</td>';
            echo '<td>'.date('d/m/Y', strtotime($row['created_at'])).'</td>';
            echo '<td>'.$badge((int)$row['status']).'</td>';
            echo '<td>';
              // View modal trigger
              echo '<button type="button" title="View" class="btn btn-warning text-white btn-sm viewOrgBtn" data-toggle="modal" data-target="#orgView'.$row['id'].'"><i class="fa fa-eye"></i></button> ';

              // Approve / Reject (only privileged)
              if ($priv) {
                if ((int)$row['status']!==1) {
                  echo '<a title="Approve" class="btn btn-success btn-sm approveBtn" href="?action=approve&id='.$row['id'].'&status='.$filterKey.'" title="Approve"><i class="mdi mdi-check"></i></a> ';
                }
                if ((int)$row['status']!==2) {
                  echo '<a title="Reject" class="btn btn-danger btn-sm rejectBtn" href="?action=reject&id='.$row['id'].'&status='.$filterKey.'" title="Reject"><i class="mdi mdi-close"></i></a> ';
                }
                // Edit shortcut
                echo '<a title="Edit" class="btn btn-primary btn-sm editBtn" href="?edit='.$row['id'].'&status='.$filterKey.'" title="Edit"><i class="mdi mdi-pencil"></i></a>';
              } else {
                // Specialists cannot change status
                echo '<span class="text-muted">—</span>';
              }
            echo '</td>';
            echo '</tr>';

            // Modal markup
            ?>
            <div class="modal fade viewOrgModal" id="orgView<?php echo $row['id']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
              <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                  <div class="modal-header"><h5 class="modal-title">Organization Details</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                  </div>
                  <div class="modal-body">
                    <div class="row">
                      <div class="col-md-6"><strong>Name:</strong> <?php echo htmlspecialchars($row['org_name']); ?></div>
                      <div class="col-md-6"><strong>Type:</strong> <?php echo htmlspecialchars($row['org_type']); ?></div>
                      <div class="col-md-12 mt-2"><strong>Focus:</strong> <?php echo htmlspecialchars($row['org_focus']); ?></div>
                      <div class="col-md-12 mt-2"><strong>Address:</strong><br><?php echo nl2br(htmlspecialchars($row['address'])); ?></div>
                      <div class="col-md-6 mt-2"><strong>Phone:</strong> <?php echo htmlspecialchars($row['phone']); ?></div>
                      <div class="col-md-6 mt-2"><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></div>
                      <div class="col-md-6 mt-2"><strong>Created:</strong> <?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></div>
                      <div class="col-md-6 mt-2"><strong>Status:</strong> <?php echo $badge((int)$row['status']); ?></div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <?php if ($priv): ?>
                      <?php if ((int)$row['status']!==1): ?>
                        <a class="btn btn-success" href="?action=approve&id=<?php echo $row['id']; ?>&status=<?php echo $filterKey; ?>">Approve</a>
                      <?php endif; ?>
                      <?php if ((int)$row['status']!==2): ?>
                        <a class="btn btn-danger" href="?action=reject&id=<?php echo $row['id']; ?>&status=<?php echo $filterKey; ?>">Reject</a>
                      <?php endif; ?>
                      <a class="btn btn-primary" href="?edit=<?php echo $row['id']; ?>&status=<?php echo $filterKey; ?>">Edit</a>
                    <?php endif; ?>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>
            <?php
          }
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include('inc/footer.php'); ?>

</div><!-- container -->
</div><!-- page-content -->
</div><!-- page-wrapper-inner -->
</div><!-- page-wrapper -->

<?php include('inc/footer_links.php'); ?>

<script> 

$(document).ready(function () {
    $('.viewOrgBtn').tooltip();
    $('.approveBtn').tooltip();
    $('.rejectBtn').tooltip();
    $('.editBtn').tooltip();
});

</script>

</body>

</html>
