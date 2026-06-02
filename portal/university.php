<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Dashboard | Evergrace</title>
        <?php include('inc/links.php'); ?>

        <?php
            if (userHasPermission($userId, 'Manage CMS', $conn)){
                // allowed
            } else {
                echo "<script> window.location='index.php'; </script>";
            }
        ?>

        <style>
            .page_content_wrapper img{
                width:600px;
                height: 400px;
                object-fit: contain;
                object-position: center center;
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
                        } else {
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
                                <a data-toggle="tooltip" title="Profile" href="edit-user.php?id=<?php echo $_SESSION['user']['id'] ?>" class=""><i class="mdi mdi-account text-light"></i></a>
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

<?php 
// ------------------- University CRUD Logic -------------------

$name = "";
$parent_id = null;
$update = false;
$id = 0;

// Handle Edit
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM University WHERE id=$id") or die($conn->error);
    if ($result->num_rows) {
        $row = $result->fetch_assoc();
        $name = $row['name'];
        $sort = $row['sort'];
        $parent_id = $row['parent_id'];
        $update = true;
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM University WHERE id=$id") or die($conn->error);
    echo "<script>window.location='university.php';</script>";
    exit;
}

// Handle Insert/Update
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $id = $_POST['id'];
    $sort = $_POST['sort'];
    $parent_id = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : "NULL";

    if ($id) {
        // Update existing record
        $sql = "UPDATE University SET name='$name', parent_id=$parent_id, sort=$sort WHERE id=$id";
    } else {
        // Insert new record
        $sql = "INSERT INTO University (name, parent_id, sort) VALUES ('$name', $parent_id, $sort)";
    }

    $conn->query($sql) or die($conn->error);
    echo "<script>window.location='';</script>";
    exit;
}
?>

                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title"><?= $update ? 'Edit' : 'Add' ?> University</h4>

                                        <form method="POST">
                                            <input type="hidden" name="id" value="<?= $update ? $id : '' ?>">
                                            
                                            <div class="mb-3">
                                                <label>University Name</label>
                                                <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($name) ?>">
                                            </div>

                                            <div class="mb-3">
                                                <label>Sorting Order</label>
                                                <input type="number" name="sort" class="form-control" required value="<?= htmlspecialchars($sort) ?>">
                                            </div>

                                            <div class="mb-3">
                                                <label>Parent University (Optional)</label>
                                                <select name="parent_id" class="form-control">
                                                    <option value="">-- None (Top Level) --</option>
                                                    <?php
                                                    $parentOptions = $conn->query("SELECT id, name FROM University WHERE parent_id IS NULL OR parent_id = 0 ORDER BY name ASC");
                                                    while ($opt = $parentOptions->fetch_assoc()) {
                                                        $selected = ($update && $parent_id == $opt['id']) ? 'selected' : '';
                                                        echo "<option value='{$opt['id']}' $selected>{$opt['name']}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <button type="submit" name="submit" class="btn btn-primary"><?= $update ? 'Update' : 'Add' ?></button>
                                            <?php if ($update) { ?>
                                                <a href="university.php" class="btn btn-secondary">Back to Add University</a>
                                            <?php } ?>
                                        </form>

                                        <hr>

                                        <h4 class="header-title mt-4">All Universities</h4>
                                        <table class="table table-bordered mt-3">
                                            <thead>
                                                <tr>
                                                    <th>University Name</th>
                                                    <th>Parent University</th>
                                                    <th>Sorting Order</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $result = $conn->query("SELECT u1.*, u2.name AS parent_name 
                                                                        FROM University u1 
                                                                        LEFT JOIN University u2 ON u1.parent_id = u2.id 
                                                                        ORDER BY u1.id DESC");
                                                while ($row = $result->fetch_assoc()):
                                                ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                                    <td><?= $row['parent_name'] ? htmlspecialchars($row['parent_name']) : '<i>None</i>' ?></td>
                                                    <td><?= $row['sort'] ?></td>
                                                    <td>
                                                        <a href="?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                                        <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                                                           onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                                                    </td>
                                                </tr>
                                                <?php endwhile; ?>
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
