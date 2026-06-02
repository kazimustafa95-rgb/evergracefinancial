<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Dashboard | Evergrace</title>
        <?php include('inc/links.php'); ?>
                           <?php
             
                if (userHasPermission($userId, 'Manage Permissions', $conn)){
                  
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
                                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                     <?php
// Assuming you have an existing database connection ($conn)

// Handle the Add Role with Permissions
if (isset($_POST['create'])) {
    $roleName = trim($_POST['role_name']);
    $permissions = isset($_POST['permissions']) ? $_POST['permissions'] : [];

    if (!empty($roleName)) {
        // Insert into roles table
        $stmt = $conn->prepare("INSERT INTO roles (role_name) VALUES (?)");
        $stmt->bind_param("s", $roleName);
        $stmt->execute();
        $roleId = $stmt->insert_id;

        // Insert permissions
        if (!empty($permissions)) {
            $stmt = $conn->prepare("INSERT INTO role_permissions (role_id, permission_id) VALUES (?, ?)");
            foreach ($permissions as $permId) {
                $stmt->bind_param("ii", $roleId, $permId);
                $stmt->execute();
            }
          
        }
           echo "<script> window.location=''; </script>";
    }
}

// Handle role update request
if (isset($_POST['update'])) {
    $roleId = $_POST['role_id'];
    $roleName = trim($_POST['role_name']);
    $permissions = isset($_POST['permissions']) ? $_POST['permissions'] : [];

    if (!empty($roleName)) {
        // Update the role name
        $stmt = $conn->prepare("UPDATE roles SET role_name = ? WHERE id = ?");
        $stmt->bind_param("si", $roleName, $roleId);
        $stmt->execute();

        // Delete the existing permissions for the role
        $stmt = $conn->prepare("DELETE FROM role_permissions WHERE role_id = ?");
        $stmt->bind_param("i", $roleId);
        $stmt->execute();

        // Insert the new permissions
        if (!empty($permissions)) {
            $stmt = $conn->prepare("INSERT INTO role_permissions (role_id, permission_id) VALUES (?, ?)");
            foreach ($permissions as $permId) {
                $stmt->bind_param("ii", $roleId, $permId);
                $stmt->execute();
            }
        }

      echo "<script> window.location=''; </script>";
    }
}

// Fetch all permissions
$allPermissions = [];
$permsResult = $conn->query("SELECT * FROM permissions ORDER BY permission_name ASC");
while ($row = $permsResult->fetch_assoc()) {
    $allPermissions[] = $row;
}

// Fetch roles for display
$rolesWithPermissions = [];
$query = "
    SELECT r.id as role_id, r.role_name, GROUP_CONCAT(p.permission_name SEPARATOR ', ') as permissions
    FROM roles r
    LEFT JOIN role_permissions rp ON r.id = rp.role_id
    LEFT JOIN permissions p ON rp.permission_id = p.id
    GROUP BY r.id, r.role_name
    ORDER BY r.id DESC
";
$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    $rolesWithPermissions[] = $row;
}

// Check if we are editing a role
if (isset($_GET['edit_role_id'])) {
    $roleIdToEdit = $_GET['edit_role_id'];

    // Fetch the role data for editing
    $stmt = $conn->prepare("SELECT * FROM roles WHERE id = ?");
    $stmt->bind_param("i", $roleIdToEdit);
    $stmt->execute();
    $roleResult = $stmt->get_result();
    $roleToEdit = $roleResult->fetch_assoc();

    // Fetch the permissions assigned to this role
    $stmt = $conn->prepare("
        SELECT permission_id 
        FROM role_permissions 
        WHERE role_id = ?
    ");
    $stmt->bind_param("i", $roleIdToEdit);
    $stmt->execute();
    $permissionsResult = $stmt->get_result();
    $assignedPermissions = [];
    while ($perm = $permissionsResult->fetch_assoc()) {
        $assignedPermissions[] = $perm['permission_id'];
    }
    
}
?>

<!-- Add Role with Permissions Form -->
<div class="col-12 mt-4">
    <div class="card">
        <div class="card-body">
            <h4 class="header-title">Add New Role</h4>
            <form method="POST" action="">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <input type="text" name="role_name" class="form-control" placeholder="Enter role name" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label><strong>Assign Permissions:</strong></label><br>
                        <?php foreach ($allPermissions as $perm) : ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="permissions[]" value="<?= $perm['id'] ?>" id="perm<?= $perm['id'] ?>">
                                <label class="form-check-label" for="perm<?= $perm['id'] ?>"><?= htmlspecialchars($perm['permission_name']) ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" name="create">Create Role</button>
            </form>
        </div>
    </div>
</div>

<!-- Edit Role Form (If editing a role) -->
<?php if (isset($roleToEdit)) : ?>
    <div class="col-12 mt-4">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">Edit Role: <?= htmlspecialchars($roleToEdit['role_name']) ?></h4>
                <form method="POST" action="">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input type="text" name="role_name" class="form-control" value="<?= htmlspecialchars($roleToEdit['role_name']) ?>" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label><strong>Assign Permissions:</strong></label><br>
                            <?php foreach ($allPermissions as $perm) : ?>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="<?= $perm['id'] ?>" id="aperm<?= $perm['id'] ?>"
                                        <?php if (in_array($perm['id'], $assignedPermissions)) echo 'checked'; ?>>
                                    <label class="form-check-label" for="aperm<?= $perm['id'] ?>"><?= htmlspecialchars($perm['permission_name']) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <input type="hidden" name="role_id" value="<?= $roleToEdit['id'] ?>"> <!-- Hidden role_id to know which role to update -->
                    <button type="submit" name="update" class="btn btn-success">Update Role</button>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Roles List Table with Permissions -->
<div class="col-12 mt-4">
    <div class="card">
        <div class="card-body">
            <h4 class="header-title">Roles List</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Role Name</th>
                        <th>Permissions</th>
                        <th>Actions</th> <!-- Added Actions column for edit -->
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($rolesWithPermissions)) : ?>
                        <?php foreach ($rolesWithPermissions as $index => $role) : ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($role['role_name']) ?></td>
                                <td><?= htmlspecialchars($role['permissions'] ?? 'No permissions') ?></td>
                                <td>
                                    <?php 
                                    if($role['role_name']=='User'){
                                        
                                    }else{
                                        if(userHasRole($userId,'Manager',$conn)){
                                            if($role['role_name']=='Manager' ||  $role['role_name']=='admin' ||  $role['role_name']=='Executive'){
                                                
                                            }else{
                                                 ?>
                                        
                                             <a href="?edit_role_id=<?= $role['role_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <?php 
                                            }
                                        }else{
                                                 ?>
                                        
                                             <a href="?edit_role_id=<?= $role['role_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <?php 
                                        }
                                       
                                    }
                                    
                                    ?>
                               
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="4">No roles found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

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