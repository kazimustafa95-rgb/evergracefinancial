<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Dashboard | Evergrace</title>
        <?php include('inc/links.php'); ?>
        <?php
            // Keep your existing permission guard; change to a specific permission if you prefer.
            if (userHasPermission($userId, 'Manage CMS', $conn)){
            }else{
                echo "<script> window.location='index.php'; </script>";
                exit;
            }
            // ---- Sorting helpers ----
            function next_sort_order(mysqli $conn): int {
                $r = $conn->query("SELECT COALESCE(MAX(sort_order), 0) AS mx FROM user_avatars");
                $mx = ($r && $row = $r->fetch_assoc()) ? (int)$row['mx'] : 0;
                return $mx + 10; // gaps of 10 make later inserts easy
            }
            function swap_sort_orders(mysqli $conn, int $idA, int $idB): void {
                $ra = $conn->query("SELECT id, sort_order FROM user_avatars WHERE id=$idA");
                $rb = $conn->query("SELECT id, sort_order FROM user_avatars WHERE id=$idB");
                if (!$ra || !$rb || !$ra->num_rows || !$rb->num_rows) return;
                $a = $ra->fetch_assoc(); $b = $rb->fetch_assoc();
                $sa = (int)$a['sort_order']; $sb = (int)$b['sort_order'];
                $conn->query("UPDATE user_avatars SET sort_order=$sb, updated_at=NOW() WHERE id=$idA");
                $conn->query("UPDATE user_avatars SET sort_order=$sa, updated_at=NOW() WHERE id=$idB");
            }
            function neighbor_id(mysqli $conn, int $id, string $dir): ?int {
                // $dir: 'up' or 'down'
                $r = $conn->query("SELECT sort_order FROM user_avatars WHERE id=$id");
                if (!$r || !$r->num_rows) return null;
                $me = (int)$r->fetch_assoc()['sort_order'];
                if ($dir === 'up') {
                    $q = $conn->query("SELECT id FROM user_avatars WHERE sort_order < $me ORDER BY sort_order DESC, id DESC LIMIT 1");
                } else {
                    $q = $conn->query("SELECT id FROM user_avatars WHERE sort_order > $me ORDER BY sort_order ASC, id ASC LIMIT 1");
                }
                if ($q && $row = $q->fetch_assoc()) return (int)$row['id'];
                return null;
            }
            function reindex_sort_orders(mysqli $conn): void {
                $res = $conn->query("SELECT id FROM user_avatars ORDER BY sort_order ASC, id ASC");
                $pos = 10;
                while ($res && $row = $res->fetch_assoc()) {
                    $id = (int)$row['id'];
                    $conn->query("UPDATE user_avatars SET sort_order=$pos, updated_at=NOW() WHERE id=$id");
                    $pos += 10;
                }
            }

            // ---- Moves via GET ----
            if (isset($_GET['move']) && isset($_GET['id'])) {
                $id = (int)$_GET['id'];
                $dir = $_GET['move'] === 'up' ? 'up' : 'down';
                if ($id > 0) {
                    $nid = neighbor_id($conn, $id, $dir);
                    if ($nid) { swap_sort_orders($conn, $id, $nid); }
                }
                echo "<script>location.href='?';</script>";
                exit;
            }
            if (isset($_GET['reindex']) && $_GET['reindex'] === '1') {
                reindex_sort_orders($conn);
                echo "<script>location.href='?';</script>";
                exit;
            }

            // Ensure table exists
            $conn->query("
                CREATE TABLE IF NOT EXISTS `user_avatars` (
                  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                  `name` VARCHAR(120) NOT NULL,
                  `file_path` VARCHAR(255) NOT NULL,
                  `sort_order` INT NOT NULL DEFAULT 1000,
                  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                  `updated_at` DATETIME NULL,
                  PRIMARY KEY (`id`),
                  KEY `idx_sort` (`sort_order`,`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");

            // Prepare upload dir
            $AVATAR_DIR_FS  = __DIR__ . '/assets/avatars'; // filesystem
            $AVATAR_DIR_URL = 'assets/avatars';            // URL
            if (!is_dir($AVATAR_DIR_FS)) { @mkdir($AVATAR_DIR_FS, 0775, true); }

            // Helpers
            function clean($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
            function saveUploadedAvatar($file, $AVATAR_DIR_FS, $AVATAR_DIR_URL, &$error){
                if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
                    $error = 'Avatar image is required.'; return null;
                }
                if ($file['size'] <= 0 || $file['size'] > 2*1024*1024) {
                    $error = 'Max file size is 2MB.'; return null;
                }
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, ['png','jpg','jpeg','webp'])) {
                    $error = 'Only PNG, JPG, JPEG, WEBP allowed.'; return null;
                }
                $name = bin2hex(random_bytes(8)) . '.' . $ext;
                $dest = $AVATAR_DIR_FS . '/' . $name;
                if (!move_uploaded_file($file['tmp_name'], $dest)) {
                    $error = 'Upload failed.'; return null;
                }
                return $AVATAR_DIR_URL . '/' . $name;
            }

            // State for edit
            $id = 0; $name = ""; $sort_order = 1000; $image_url = ""; $update = false;
            $errors = [];

            // Handle Edit
            if (isset($_GET['edit'])) {
                $id = (int)$_GET['edit'];
                $res = $conn->query("SELECT * FROM user_avatars WHERE id=$id");
                if ($res && $res->num_rows) {
                    $row = $res->fetch_assoc();
                    $name = $row['name'];
                    $sort_order = (int)$row['sort_order'];
                    $image_url = $row['file_path'];
                    $update = true;
                }
            }

            // Handle Delete
            if (isset($_GET['delete'])) {
                $id = (int)$_GET['delete'];
                // delete file from disk (optional but tidy)
                $q = $conn->query("SELECT file_path FROM user_avatars WHERE id=$id");
                if ($q && $r=$q->fetch_assoc()) {
                    $fs = realpath(__DIR__ . '/' . $r['file_path']);
                    if ($fs && is_file($fs)) @unlink($fs);
                }
                $conn->query("DELETE FROM user_avatars WHERE id=$id");
                echo "<script>window.location='';</script>";
                exit;
            }

            // Handle Insert/Update
            if (isset($_POST['submit'])) {
                $id         = (int)($_POST['id'] ?? 0);
                $name       = trim((string)($_POST['name'] ?? ''));
                $sort_order = (int)($_POST['sort_order'] ?? 1000);

                if ($name === '') $errors[] = 'Name is required.';

                // CREATE
                if ($id === 0) {
                    $file_error = null;
                    $saved = saveUploadedAvatar($_FILES['image'] ?? null, $AVATAR_DIR_FS, $AVATAR_DIR_URL, $file_error);
                    if (!$saved) $errors[] = $file_error ?: 'Upload error.';

                    if (!$errors) {
                        $so = next_sort_order($conn);
                        $stmt = $conn->prepare("INSERT INTO user_avatars (name,file_path,sort_order,updated_at) VALUES (?,?,?,NOW())");
                        $stmt->bind_param('ssi', $name, $saved, $so);
                        $stmt->execute(); $stmt->close();
                        echo "<script>window.location='';</script>";
                        exit;
                    }
                } else {
                    // UPDATE (no sort field)
                    $fileSql = '';
                    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                        $file_error = null;
                        $saved = saveUploadedAvatar($_FILES['image'], $AVATAR_DIR_FS, $AVATAR_DIR_URL, $file_error);
                        if (!$saved) { $errors[] = $file_error ?: 'Upload error.'; }
                        else {
                            $q = $conn->query("SELECT file_path FROM user_avatars WHERE id=$id");
                            if ($q && $r=$q->fetch_assoc()) {
                                $fs = realpath(__DIR__ . '/' . $r['file_path']);
                                if ($fs && is_file($fs)) @unlink($fs);
                            }
                            $fileSql = ", file_path='".$conn->real_escape_string($saved)."'";
                        }
                    }
                    if (!$errors) {
                        $stmt = $conn->prepare("UPDATE user_avatars SET name=?, updated_at=NOW() $fileSql WHERE id=?");
                        $stmt->bind_param('si', $name, $id);
                        $stmt->execute(); $stmt->close();
                        echo "<script>window.location='?edit=".$id."';</script>";
                        exit;
                    }
                }

            }
        ?>
<style>
    .page_content_wrapper img{
        width:600px;
        height: 400px;
        object-fit: contain;
        object-position:  center center;
    }
    .thumb { width:100px; height:100px; object-fit:contain; border:1px solid #eee; border-radius:8px; }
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
                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                        <div class="row justify-content-center align-items-center">
                            <div class="col-12 mt-4">

                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title"><?php echo $update ? 'Edit' : 'Add'; ?> Avatar</h4>

                                        <?php if (!empty($errors)): ?>
                                            <div class="alert alert-danger">
                                                <?php foreach($errors as $e) echo '<div>'.clean($e).'</div>'; ?>
                                            </div>
                                        <?php endif; ?>

                                        <form method="POST" enctype="multipart/form-data">
                                            <input type="hidden" name="id" value="<?php echo $update ? (int)$id : 0; ?>">

                                            <div class="mb-3">
                                                <label>Name</label>
                                                <input type="text" name="name" class="form-control" required value="<?php echo clean($name); ?>">
                                            </div>

                                            <div class="mb-3">
                                                <label>Avatar Image (PNG/JPG/WEBP · ≤ 2MB)</label>
                                                <input type="file" name="image" class="form-control" <?php if(!$update){ echo "required"; } ?> accept=".png,.jpg,.jpeg,.webp">
                                                <?php if ($update && $image_url): ?>
                                                    <img src="<?php echo clean($image_url); ?>" class="mt-2 thumb" alt="avatar">
                                                <?php endif; ?>
                                            </div>

                                            <button type="submit" name="submit" class="btn btn-primary"><?php echo $update ? 'Update' : 'Add'; ?></button>
                                            <?php if ($update): ?>
                                                <a href="?" class="btn btn-secondary">Back to add avatar</a>
                                            <?php endif; ?>
                                        </form>

                                        <hr>

                                        <h4 class="header-title mt-4 d-flex align-items-center justify-content-between">
                                            <span>All Avatars</span>
                                            <a href="?reindex=1" class="btn btn-sm btn-outline-secondary" title="Normalize order numbers">Reindex</a>
                                        </h4>

                                        <table class="table table-bordered mt-3">
                                            <thead>
                                                <tr>
                                                <th style="width:60px;">Order</th>
                                                <th>Name</th>
                                                <th>Image</th>
                                                <th style="width:180px;">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rows = $conn->query("SELECT * FROM user_avatars ORDER BY sort_order ASC, id ASC");
                                                // collect ids to detect top/bottom for disabling arrows
                                                $ids = [];
                                                while ($rows && $r = $rows->fetch_assoc()) { $ids[] = $r; }
                                                $count = count($ids);
                                                foreach ($ids as $idx => $row):
                                                    $isTop = ($idx === 0);
                                                    $isBottom = ($idx === $count-1);
                                                ?>
                                                <tr>
                                                <td class="text-nowrap">
                                                    <div class="btn-group btn-group-sm" role="group">
                                                    <a href="<?php echo $isTop ? 'javascript:void(0);' : '?move=up&id='.(int)$row['id']; ?>"
                                                        class="btn btn-light <?php echo $isTop?'disabled':''; ?>" title="Move up">
                                                        <i class="mdi mdi-arrow-up"></i>
                                                    </a>
                                                    <a href="<?php echo $isBottom ? 'javascript:void(0);' : '?move=down&id='.(int)$row['id']; ?>"
                                                        class="btn btn-light <?php echo $isBottom?'disabled':''; ?>" title="Move down">
                                                        <i class="mdi mdi-arrow-down"></i>
                                                    </a>
                                                    </div>
                                                </td>
                                                <td><?php echo clean($row['name']); ?></td>
                                                <td>
                                                    <?php if ($row['file_path']): ?>
                                                    <img src="<?php echo clean($row['file_path']); ?>" class="thumb" alt="">
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="?edit=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                                    <a href="?delete=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Delete this avatar?')">Delete</a>
                                                </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>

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
