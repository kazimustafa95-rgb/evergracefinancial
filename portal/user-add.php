<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Frogetor - Responsive Bootstrap 4 Admin Dashboard</title>
        <?php include('inc/links.php'); ?>
                   <?php
             
                if (userHasPermission($userId, 'Add Users', $conn)){
                  
                }else{
                    echo "<script> window.location='index.php'; </script>";
                }
                ?>
    </head>

    <body>

        <!-- Top Bar Start -->
        <?php include('inc/topbar.php') ?>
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
                        <h5 class="text-light"><?php echo $_SESSION['user']['fname']; ?></h5>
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
                         
                            <h4 class="page-title mb-2"><i class="mdi mdi-table-large mr-2"></i>Dashboard</h4>  
                            <div class="">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Add User / Teammate</a></li>
                        
                                </ol>
                            </div>                                      
                        </div><!--end page title box-->
                    </div><!--end col-->
                </div><!--end row-->
                <!-- end page title end breadcrumb -->
            </div><!--end page-wrapper-img-inner-->
        </div><!--end page-wrapper-img-->
        
        <div class="page-wrapper">
            <div class="page-wrapper-inner">

                <!-- Left Sidenav -->
            <?php include('inc/left_sidebar.php') ?>
                <!-- end left-sidenav-->

                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                      
        
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h1 class="mt-0 header-title bold">Add New User</h1>
                                        <?php
                                        if(isset($_GET)){
                                            if($_GET['status']=='true'){
                                                ?>
                                                <div class="alert alert-success"><?php echo $_GET['msg'] ?></div>
                                                <?php 
                                            }
                                            if($_GET['status']=='false'){
                                                ?>
                                                <div class="alert alert-danger"><?php echo $_GET['msg'] ?></div>
                                                <?php 
                                            }
                                        }
                                        ?>
                                         <form action="" method="POST" enctype="multipart/form-data">
                                            <div class="mb-3">
                                                <label for="fname" class="form-label">First Name</label>
                                                <input type="text" class="form-control" id="fname" name="fname" required>
                                            </div>
                                    
                                            <div class="mb-3">
                                                <label for="lname" class="form-label">Last Name</label>
                                                <input type="text" class="form-control" id="lname" name="lname" required>
                                            </div>
                                    
                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email" class="form-control" id="email" name="email" required>
                                            </div>
                                    
                                            <!--<div class="mb-3">-->
                                            <!--    <label for="password" class="form-label">Password</label>-->
                                            <!--    <input type="password" class="form-control" id="password" name="password" required>-->
                                            <!--</div>-->
                                    
                                            <div class="mb-3">
                                                <label for="phone" class="form-label">Phone</label>
                                                <input type="text" class="form-control" id="phone" name="phone" required>
                                            </div>
                                    
                                            <div class="mb-3">
                                                <label for="role" class="form-label">Role</label>
                                                <select class="form-select form-control" id="role" name="role" required>
                                                    <?php
                                                    $Q="SELECT * FROM roles order by id desc";
                                                    $re=mysqli_query($conn,$Q);
                                                    while($row=mysqli_fetch_assoc($re)){
                                                        ?>
                                                          <option value="<?php echo $row['id']; ?>"><?php echo $row['role_name']; ?></option>
                                                        <?php
                                                    }
                                                    
                                                    ?>
                                                 
                                                </select>
                                            </div>
                                    
                                            <div class="mb-3">
                                                <label for="image" class="form-label">Upload Image</label>
                                                <input type="file" class="form-control" id="image" name="image">
                                            </div>
                                    
                                            <button type="submit" name="submit" class="btn btn-primary">Create User</button>
                                        </form>
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->

                    </div><!-- container -->

                   <?php include('inc/footer.php') ?>
                </div>
                <!-- end page content -->
            </div>
            <!--end page-wrapper-inner -->
        </div>
        <!-- end page-wrapper -->


<?php
// Include your database connection
// Assuming $conn is already set up and connected

if (isset($_POST['submit'])) {
    // Get form data
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $status = '1';
    $isVerify = 'Yes';
    $role = $_POST['role'];
    $phone = $_POST['phone'];

    // 1. Generate a random password
    $plainPassword = bin2hex(random_bytes(4)); // Generates 8-character password


    // 2. Handle image upload
    $image = null;
    $imageName = '';
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        $imagePath = 'assets/images/users/' . $imageName;
        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
    }

    // 3. Check if email already exists
    $checkEmailQuery = "SELECT * FROM Users WHERE email = '$email'";
    $result = mysqli_query($conn, $checkEmailQuery);

    if (mysqli_num_rows($result) > 0) {
        echo "<script> window.location='?status=false&msg=Email is already available!' </script>";
    } else {
        // 4. Insert new user
        $sql = "INSERT INTO Users (fname, lname, email, password, status, image, IsVerify, role, phone, role_id) 
                VALUES ('$fname', '$lname', '$email', '$plainPassword', '$status', '$imageName', '$isVerify', '$role', '$phone', '$role')";

        if (mysqli_query($conn, $sql)) {
            // 5. Send password via email
            $subject = "Your Account Credentials";
            $message = "Dear $fname $lname,\n\nYour account has been created.\nLogin Email: $email\nPassword: $plainPassword\n\nPlease change your password after logging in.\n\nRegards,\nAdmin Team";
            $headers = "From: admin@yourdomain.com";

            mail($email, $subject, $message, $headers);

            echo "<script> window.location='?status=true&msg=User Has Been Created Successfully!' </script>";
        } else {
            echo "<script> window.location='?status=false&msg=Something Went Wrong!' </script>";
        }
    }
}


?>

      
   

    <?php include('inc/footer_links.php') ?>

    </body>
</html>