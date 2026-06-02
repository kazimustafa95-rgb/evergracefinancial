<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Evergrace</title>
    <?php include('inc/links.php'); ?>

    <?php
        // Permission gate (same pattern as reference file)
        if (userHasRole($userId, 'User', $conn)) {
            // allowed
        } else {
            if (userHasPermission($userId, 'View Fundraisers', $conn)) {
                // allowed
            } else {
                echo "<script> window.location='index.php'; </script>";
                exit;
            }
        }

        // ==== CONFIG ====
        $tableName = 'school_categories'; // e.g. 'living_expanses_categories'

        $errors  = [];
        $success = '';

        // ---- DELETE ----
        if (isset($_GET['delete'])) {
            $id = (int)$_GET['delete'];
            if ($id > 0) {
                $stmt = $conn->prepare("DELETE FROM {$tableName} WHERE id = ?");
                $stmt->bind_param("i", $id);
                if ($stmt->execute()) {
                    $success = "Record deleted successfully.";
                } else {
                    $errors[] = "Delete failed: " . $conn->error;
                }
                $stmt->close();
            }
        }

        // ---- CREATE / UPDATE ----
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_record'])) {
            $id              = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $name            = trim($_POST['name'] ?? '');
            $permanent_order = (int)($_POST['permanent_order'] ?? 0);

            if ($name === '') {
                $errors[] = "Name is required.";
            }

            if (!$errors) {
                if ($id > 0) {
                    // UPDATE
                    $stmt = $conn->prepare("UPDATE {$tableName} SET name = ?, permanent_order = ? WHERE id = ?");
                    $stmt->bind_param("sii", $name, $permanent_order, $id);
                    if ($stmt->execute()) {
                        $success = "Record updated successfully.";
                    } else {
                        $errors[] = "Update failed: " . $conn->error;
                    }
                    $stmt->close();
                } else {
                    // INSERT
                    $stmt = $conn->prepare("INSERT INTO {$tableName} (name, permanent_order) VALUES (?, ?)");
                    $stmt->bind_param("si", $name, $permanent_order);
                    if ($stmt->execute()) {
                        $success = "Record created successfully.";
                    } else {
                        $errors[] = "Insert failed: " . $conn->error;
                    }
                    $stmt->close();
                }
            }
        }

        // ---- FETCH FOR EDIT ----
        $editRow = null;
        if (isset($_GET['edit'])) {
            $id = (int)$_GET['edit'];
            if ($id > 0) {
                $stmt = $conn->prepare("SELECT id, name, permanent_order FROM {$tableName} WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $res = $stmt->get_result();
                if ($res && $res->num_rows > 0) {
                    $editRow = $res->fetch_assoc();
                }
                $stmt->close();
            }
        }

        // ---- FETCH ALL ----
        $rows = [];
        $resAll = $conn->query("SELECT id, name, permanent_order FROM {$tableName} ORDER BY permanent_order ASC, id ASC");
        if ($resAll) {
            while ($r = $resAll->fetch_assoc()) {
                $rows[] = $r;
            }
        }
    ?>
</head>

<body>
    <!-- Top Bar Start -->
    <?php include('inc/topbar.php'); ?>
    <!-- Top Bar End -->

    <div class="page-wrapper-img">
        <div class="page-wrapper-img-inner">
            <div class="sidebar-user media">
                <?php 
                    if (!empty($_SESSION['user']['image'])) {
                        ?>
                        <img src="assets/images/users/<?php echo $_SESSION['user']['image']; ?>" alt="user" class="rounded-circle img-thumbnail mb-1">
                        <?php
                    } else {
                        ?>
                        <img src="assets/images/users/user-4.jpg" alt="user" class="rounded-circle img-thumbnail mb-1">
                        <?php
                    }
                ?>
                <span class="online-icon"><i class="mdi mdi-record text-success"></i></span>
                <div class="media-body">
                    <h5 class="text-light">
                        <?php echo htmlspecialchars($_SESSION['user']['fname'] . " " . $_SESSION['user']['lname']); ?>
                    </h5>
                    <ul class="list-unstyled list-inline mb-0 mt-2">
                        <li class="list-inline-item">
                            <a data-toggle="tooltip" title="Profile" href="edit-user.php?id=<?php echo (int)$_SESSION['user']['id']; ?>">
                                <i class="mdi mdi-account text-light"></i>
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a data-toggle="tooltip" title="Logout" href="logout.php">
                                <i class="mdi mdi-power text-danger"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <h4 class="page-title mb-2">
                            <i class="mdi mdi-table-large mr-2"></i>Simple Table Manager
                        </h4>
                        <div>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                <li class="breadcrumb-item active">Simple Table Manager</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->
        </div>
    </div>

    <div class="page-wrapper">
        <div class="page-wrapper-inner">
            <!-- Left Sidenav -->
            <?php include('inc/left_sidebar.php'); ?>
            <!-- end left-sidenav-->

            <!-- Page Content-->
            <div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">

                                    <?php if ($success): ?>
                                        <div class="alert alert-success">
                                            <?php echo htmlspecialchars($success); ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($errors): ?>
                                        <div class="alert alert-danger">
                                            <ul class="mb-0">
                                                <?php foreach ($errors as $e): ?>
                                                    <li><?php echo htmlspecialchars($e); ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>

                                    <h5 class="mb-3">
                                        <?php echo $editRow ? "Edit Record" : "Add New Record"; ?>
                                    </h5>

                                    <?php
                                        $formId    = $editRow['id'] ?? 0;
                                        $formName  = $editRow['name'] ?? '';
                                        $formOrder = $editRow['permanent_order'] ?? 0;
                                    ?>

                                    <!-- Form -->
                                    <form method="POST" class="mb-4">
                                        <input type="hidden" name="id" value="<?php echo (int)$formId; ?>">
                                        <div class="form-row align-items-end">
                                            <div class="col-md-5 mb-3">
                                                <label>Name *</label>
                                                <input type="text"
                                                       name="name"
                                                       class="form-control"
                                                       required
                                                       value="<?php echo htmlspecialchars($formName); ?>">
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label>Permanent Order</label>
                                                <input type="number"
                                                       name="permanent_order"
                                                       class="form-control"
                                                       value="<?php echo htmlspecialchars((string)$formOrder); ?>">
                                            </div>
                                            <div class="col-md-2 mb-3">
                                                <button type="submit"
                                                        name="save_record"
                                                        class="btn btn-<?php echo $formId ? 'warning' : 'primary'; ?>">
                                                    <?php echo $formId ? 'Update' : 'Add'; ?>
                                                </button>
                                            </div>
                                            <?php if ($formId): ?>
                                                <div class="col-md-2 mb-3">
                                                    <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="btn btn-secondary">
                                                        Cancel
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </form>

                                    <!-- List -->
                                    <h5 class="mb-3">Records</h5>
                                    <?php if (!$rows): ?>
                                        <p class="text-muted">No records found.</p>
                                    <?php else: ?>
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover">
                                                <thead class="thead-light">
                                                <tr>
                                                    <th style="width: 80px;">ID</th>
                                                    <th>Name</th>
                                                    <th style="width: 140px;">Permanent Order</th>
                                                    <th style="width: 150px;">Actions</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php foreach ($rows as $r): ?>
                                                    <tr>
                                                        <td><?php echo (int)$r['id']; ?></td>
                                                        <td><?php echo htmlspecialchars($r['name']); ?></td>
                                                        <td><?php echo (int)$r['permanent_order']; ?></td>
                                                        <td>
                                                            <a href="?edit=<?php echo (int)$r['id']; ?>"
                                                               class="btn btn-sm btn-warning">
                                                                Edit
                                                            </a>
                                                            <a href="?delete=<?php echo (int)$r['id']; ?>"
                                                               class="btn btn-sm btn-danger"
                                                               onclick="return confirm('Delete this record?');">
                                                                Delete
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            </div>
                        </div><!-- end col -->
                    </div><!-- end row -->

                </div><!-- container -->

                <?php include('inc/footer.php'); ?>
            </div>
            <!-- end page content -->
        </div>
        <!--end page-wrapper-inner -->
    </div>
    <!-- end page-wrapper -->

    <?php include('inc/footer_links.php'); ?>

</body>
</html>
