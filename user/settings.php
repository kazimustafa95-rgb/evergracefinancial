<?php session_start(); ?>
<html>
    <style>
       
            .container {
            background-color: #FFFBF7;
            padding: 20px;
            border-radius: 20px;
            width: 100%;
            max-width: 100%;
            text-align: center;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            box-sizing: border-box;
            }
            .visibility{
            background-color: #f9eddc;
            display: inline-block;
            padding: 10px 20px;
            border-radius: 999px;
            font-size: 14px;
            margin-bottom: 20px;
            color: #444;
            }

            .visibility.icon {
              margin-right: 6px;
            }
            
            .visibility a {
              font-weight: bold;
              text-decoration: none;
              color: #222;
            }

            .avatar {
              width: 120px;
              height: 120px;
              border-radius: 50%;
              margin-top: 10px;
              margin-right:10px;
              /*object-fit: cover;*/
            }

            .username {
              margin: 20px 0;
              font-size: 20px;
              font-weight: 600;
            }

            .bio-box {
              border-radius: 15px;
              padding: 15px;
              border: 2px dashed #e0e0e0;
              margin: 20px 0;
              max-width: 500px;
              margin: 20px auto;
              
            }

            .add-bio-btn {
              margin-top: 10px;
              padding: 6px 12px;
              background-color: #f7f7f7;
              border: 1px solid #ccc;
              border-radius: 8px;
              cursor: pointer;
            }
            
            .action-buttons {
              display: flex;
              justify-content: center;
              gap: 10px;
            }

            .add-bio-btn1 {
              margin-top: 10px;
              padding: 10px 15px;
              background-color: #ffffff;
              border: 1px solid #ccc;
              border-radius: 8px;
              cursor: pointer;
              font-weight:bold;            
            }
            
          
            .area-container {
             text-align: center;
             padding: 20px;
             /*background-color: #fff;*/
            }

            .area-line {
              font-size: 16px;
              margin-bottom: 10px;
              color: #333;
              font-weight: bold;
              
            }

            .area-line span {
              margin: 0 10px;
            }

            .edit-link {
              color: red;
              text-decoration: none;
              font-weight: bold;
            }

            .bold-text {
              font-weight: bold;
              font-size: 16px;
              color: #222;
            }
          
            .bio-box_again {
              border-radius: 15px;
              padding: 15px;
              border: 2px dashed #e0e0e0;
              margin: 20px 0;
              max-width: 500px;
              margin: 20px auto;
              background-color: #f7f7f7;
              min-height: 200px;
              
            }          
          
            .bio-btn_again {
              margin-top: 10px;
              padding: 6px 12px;
              background-color: #f7f7f7;
              border: 1px solid #ccc;
              border-radius: 8px;
              cursor: pointer;
             
            }

            div.scrollmenu {

              overflow: auto;
              max-height:300px;
              display: flex;
              flex-direction: column;
            }
            
            div.scrollmenu a {
              display: inline-block;
              color: white;
              text-align: center;
              padding: 14px;
              text-decoration: none;
            }
            
            div.scrollmenu a:hover {
              background-color: #777;
            } 
              
            
            .donation-card-wrapper {
              display: flex;
              justify-content: center;
              margin-top: 20px;
              margin-bottom: 20px;
              flex-direction: column;
            }
            .donation-section {
              width: 100%;
              padding: 0 20px;
            }

            .donation-card {
              display: flex;
              background-color: #f9f9f9;
              border-radius: 12px;
              overflow: hidden;
              box-shadow: 0 2px 8px rgba(0,0,0,0.1);
              width: 80%;
              max-width: none;
              font-family: Arial, sans-serif;
              align-items: center;
              padding: 12px;
              margin: 20px auto;
              box-sizing: border-box;
            }

            .donation-image {
             width: 100px;
             height: 100px;
             border-radius: 12px;
             margin-right: 16px;
             max-width: 100%;
            }
        
             .donation-content {
               flex: 1;
             }
             
             .donation-title {
               font-size: 18px;
               font-weight: bold;
               margin: 0 0 8px 0;
             }
             
             
            .donation-options {
              position: absolute;
              top: 10px;
              right: 10px;
            }
            
            .options-icon {
              width: 20px;
              height: 7px;
              cursor: pointer;
            }
            
            .donation-card {
              position: relative; 
            }             
            
            .progress-bar {
              width: 100%;
              height: 12px;
              /*background-color: #d0f0e9;*/
              border-radius: 8px;
              overflow: hidden;
              margin-bottom: 6px;
            }
            
            .progress {
              height: 100%;
              width: 70%;
              border-radius: 8px 0 0 8px;
              transition: width 0.3s ease-in-out;
            }
            
            .amount-raised {
              font-size: 12px;
              color: #555;
              margin: 0;
              float:left;
            }
            
            .social-wrapper {
              text-align: center;
              margin-top: 40px;
            }
            
            .social-icons {
              display: flex;
              justify-content: center;
              gap: 16px;
              margin-bottom: 20px;
            }
            
            .social-icons img {
              width: 36px;
              height: 36px;
              border-radius: 50%;
              background-color: #f2f2f2;
              padding: 6px;
              transition: transform 0.2s ease;
            }

            .social-icons img:hover {
              transform: scale(1.1);
            }
            
            .add-social-btn {
              padding: 10px 20px;
              font-size: 16px;
              font-weight: bold;
              border: 1px solid #ccc;
              border-radius: 20px;
              background-color: #fff;
              cursor: pointer;
              transition: background-color 0.3s ease;
            }
            
            .add-social-btn:hover {
              background-color: #f0f0f0;
            }            
     
     
     
     
            .profile-share-card {
              display: flex;
              justify-content: space-between;
              background-color: #d4ede3;
              border-radius: 10px;
              padding: 20px;
              max-width: 80%;
              margin: 30px auto;
              font-family: Arial, sans-serif;
            }
            
            .left-content {
               width: 220px;
  padding-right: 20px;
            }
            
            .message {
              font-weight: bold;
              margin-bottom: 30px;
              max-width: 300px;
            }
            
            .share {
              font-weight: bold;
              font-size: 14px;
              margin-top: 20px;
            }
            
            .arrow {
              margin-left: 5px;
            }
            

            .avatar-stack {
              display: flex;
              justify-content: flex-end;
              align-items: center;
            }
                  
            .bubble {
              width: 100%;
  max-width: 180px;
  height: auto;
  object-fit: contain;
            }
            .btn{
                    background-color: #FDF3E7 !important;
                    color: #212529 !important;
            }

            @media screen and (max-width: 768px) {
  .donation-card {
    flex-direction: column;
    align-items: center;
  }

  .donation-image {
    margin-right: 0;
    margin-bottom: 12px;
    width: 80px;
    height: 80px;
  }

  .profile-share-card {
    flex-direction: column;
    align-items: center;
    text-align: center;
  }

  .left-content {
    padding-right: 0;
    width: 100%;
  }

  .avatar-stack {
    justify-content: center;
    margin-top: 10px;
  }

  .donation-title {
    font-size: 16px;
  }

  .username {
    font-size: 18px;
  }

  .bold-text,
  .area-line {
    font-size: 14px;
  }
}

.scrollmenu label {
    color: #FFF;
    padding: 10px;
    cursor: pointer;
    background-color: rgba(0, 0, 0, 0);
    text-align: left;
    color: #333;
    border: 1px dashed #333;
    margin-bottom: 5px;
    border-radius: 10px;

}

.scrollmenu input[type="checkbox"] {
  display: none;
}

.scrollmenu input[type="checkbox"]:checked + label {
  background-color: #333;
  color:#fff;
}
.pinning_here_icon_wrapper{
    width:200px;
    height: 200px;
    border: 10px double #fff;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #D0F0E9;
    border-radius: 20px;
}
.pinning_here_icon_wrapper i{
    padding:5px;
    color:#444;
    background: #a8f4e3;
    width: 40px;
    height: 40px;
    border-radius:50px;
    display: flex;
    align-items: center;
    justify-content: center;
        transform: rotate(45deg);
}
.pinned_fundraisers_headign_wrapper{
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 80%;
    margin: 0 auto;
}

    </style>

<head>
    <title>Setting</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $admin_page="1"; include('../inc/links.php'); ?>
  
</head>

<body style="background: #FDF3E7;">
    <?php include('../inc/header.php'); ?>
    <?php 
        $user_id=$_SESSION['user']['id'];
        $Q=$conn->prepare("SELECT * FROM Users where id = ?");
        $Q->bind_param('i',$user_id);
        $Q->execute();
        $result=$Q->get_result();
        $user=$result->fetch_assoc();

        // Load available admin avatars
        $avatars_rs = $conn->query("SELECT id, name, file_path FROM user_avatars ORDER BY sort_order ASC, id ASC");
        $avatars = [];
        while ($avatars_rs && $row = $avatars_rs->fetch_assoc()) { $avatars[] = $row; }
   
    ?>
    <?php
    if (isset($_POST['update_profile'])) {
      $id = (int)$_POST['user_id'];
      $fname   = $conn->real_escape_string($_POST['fname'] ?? $user['fname']);
      $lname   = $conn->real_escape_string($_POST['lname'] ?? $user['lname']);
      $email   = $conn->real_escape_string($_POST['email'] ?? $user['email']);
      $phone   = $conn->real_escape_string($_POST['phone'] ?? $user['phone']);
      $bio     = $conn->real_escape_string($_POST['Bio'] ?? $user['Bio']);
      $address = $conn->real_escape_string($_POST['address'] ?? $user['address']);
      $city    = $conn->real_escape_string($_POST['city'] ?? $user['city']);
      $zip     = $conn->real_escape_string($_POST['zip'] ?? $user['zip']);
      $country = $conn->real_escape_string($_POST['country'] ?? $user['country']);
      $dob     = isset($_POST['dob']) ? $conn->real_escape_string($_POST['dob']) : null;

      // --- BEGIN robust image/ avatar handling ---
$imgSQL = ""; // appended to UPDATE
// 1) If a file was uploaded, prefer that
if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg','jpeg','png','webp'])) {
        die("Unsupported image type.");
    }
    if ($_FILES['image']['size'] > 5*1024*1024) {
        die("Image too large.");
    }
    $newName = uniqid('IMG_') . '.' . $ext;
    $target  = __DIR__ . '/Images/' . $newName;
    if (!is_dir(__DIR__ . '/Images')) mkdir(__DIR__ . '/Images', 0777, true);
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        die("Image upload failed.");
    }
    $imgSQL = ", image='".$conn->real_escape_string($newName)."'";

} else {
    $avatar_id = isset($_POST['avatar_id']) ? (int)$_POST['avatar_id'] : 0;
    if ($avatar_id > 0) {
        $resAva = $conn->query("SELECT file_path FROM user_avatars WHERE id=".$avatar_id." LIMIT 1");
        if ($resAva && $rowAva = $resAva->fetch_assoc()) {
            $srcRel = trim($rowAva['file_path'] ?? '');   // e.g. "assets/avatars/4f5f....png"
            if ($srcRel !== '') {
                $PROJECT_ROOT = dirname(__DIR__);                  // parent of /user
                $DOCROOT      = rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/');

                // Try with and without "portal/" so both layouts work
                $candidates = [
                    // with portal/
                    $PROJECT_ROOT . '/portal/' . ltrim($srcRel, '/'),
                    __DIR__ . '/../portal/' . ltrim($srcRel, '/'),
                    $DOCROOT ? $DOCROOT . '/portal/' . ltrim($srcRel, '/') : null,

                    // fallback without portal/
                    $PROJECT_ROOT . '/' . ltrim($srcRel, '/'),
                    __DIR__ . '/../' . ltrim($srcRel, '/'),
                    $DOCROOT ? $DOCROOT . '/' . ltrim($srcRel, '/') : null,
                ];
                $candidates = array_filter($candidates);

                $srcFs = null;
                foreach ($candidates as $c) {
                    if (is_file($c) && is_readable($c)) { $srcFs = $c; break; }
                }

                if ($srcFs) {
                    $imagesDir = __DIR__ . '/Images';               // /user/Images
                    if (!is_dir($imagesDir)) @mkdir($imagesDir, 0777, true);
                    $ext = strtolower(pathinfo($srcFs, PATHINFO_EXTENSION));
                    if (!in_array($ext, ['jpg','jpeg','png','webp'])) $ext = 'png';
                    $newName = uniqid('AV_', true) . '.' . $ext;
                    $destFs  = $imagesDir . '/' . $newName;

                    if (@copy($srcFs, $destFs)) {
                        // keep existing rendering logic: Users.image holds just the filename in /user/Images
                        $imgSQL = ", image='" . $conn->real_escape_string($newName) . "'";
                    } else {
                        error_log("[profile] avatar copy FAILED $srcFs -> $destFs");
                    }
                } else {
                    error_log("[profile] avatar source not found for: $srcRel");
                }
            }
        }
    }
}

// --- END robust image/ avatar handling ---


      // Build UPDATE
      $sql = "UPDATE Users SET 
                fname='$fname', lname='$lname', email='$email', phone='$phone',
                Bio='$bio', address='$address', city='$city', zip='$zip', country='$country'"
                . ($dob !== null ? ", dob='$dob'" : "")
                . $imgSQL .
            " WHERE id=$id";

      if ($conn->query($sql)) {
          echo "<script> window.location=''; </script>";
          exit;
      } else {
          echo "Error: " . $conn->error;
      }
  }

?>
        <div class="container ">
        


            <form action="" method="post" class="d-none">
                <?php
                if($user['visibility']==0){
                    ?>
                        <div class="visibility">'
                            <input type="hidden" name="visibility" value="1">
                           <span class="icon"><i class="fa-solid fa-eye-slash"></i>️</span>
                            Your profile is Private 
                            <button type="submit" name="change_visibility" style="background:rgba(0,0,0,0);border:none;outline:none;box-shadow:none;font-weight:bold">Change Visibility</button>
                       </div>
                    <?php
                }else{
                      ?>
                        <div class="visibility">
                            <input type="hidden" name="visibility" value="0">
                           <span class="icon"><i class="fa-solid fa-eye"></i>️</span>
                            Your profile is Public 
                            <button type="submit" name="change_visibility" style="background:rgba(0,0,0,0);border:none;outline:none;box-shadow:none;font-weight:bold">Change Visibility</button>
                       </div>
                    <?php
                }
                ?>
            </form>
         <?php
            if (isset($_POST['change_visibility'])) {
                $visibility = $_POST['visibility'];
            
                // Update the visibility column
                $update = $conn->prepare("UPDATE Users SET visibility = ? WHERE id = ?");
                $update->bind_param('ii', $visibility, $user_id);
                
                if ($update->execute()) {
                    echo "<script>console.log('Visibility updated'); window.location=''; </script>";
                } else {
                    echo "<script>console.error('Failed to update visibility');  window.location='';  </script>";
                }
            }
        ?>

           
           <div class="profile-card w-50 mx-auto text-start">
                   <h3>Settings</h3>
               <div class="text-start">
                   <?php
    
                       if($user['image']){
                           ?>
                           
                           <img class="avatar" src="Images/<?php echo $user['image']; ?>" alt="Profile Picture" />
                           <?php
                       }else{
                           ?>
                           
                           <img class="avatar" src="Images/profile.png" alt="Profile Picture" />
                           <?php
                       }
                       
                       ?>
                       <a class="btn btn-outline-success ml-3 rounded" data-bs-toggle="modal" data-bs-target="#exampleModalUpdateProfile">change</a>
                </div>
                <hr>
                <div class="full_name_edit_wrapper">
                    <div class="row align-items-center">
                        <div class="col-md-6 text-start">
                            <span class="fw-bold">Name</span>
                            <p class="m-0"><?php echo $user['fname'].' '.$user['lname']; ?></p>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="#" class="btn btn-outline-dark"  data-bs-toggle="modal" data-bs-target="#exampleModalUpdatename">Edit</a>
                        </div>
                    </div>
                </div>
                <hr>
               <div class="full_name_edit_wrapper">
                    <div class="row align-items-center">
                        <div class="col-md-6 text-start">
                            <span class="fw-bold">Phone Number</span>
                           <?php 
                           if($user['phone']){
                               ?>
                                 <p class="m-0"><?php echo $user['phone']; ?></p>
                               <?php
                           }else{
                               ?>
                               
                                 <p class="m-0">Not Available</p>
                               <?php
                           }
                           
                           ?>
                          
                        </div>
                        <div class="col-md-6 text-end">
                            <?php
                            if(!$user['phone']){
                                ?>
                                <a href="#" class="btn btn-outline-dark"  data-bs-toggle="modal" data-bs-target="#exampleModalUpdateNumber">Edit</a>
                                <?php
                            }else{
                                ?>
                                <a data-toggle="tooltip" style="cursor:pointer" data-placement="bottom" title="Your phone number is linked to your account for security purposes. To change it, please visit our Help Center."><i class="fa-solid fa-circle-exclamation"></i></a>
                                
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="full_name_edit_wrapper">
                    <div class="row align-items-center">
                        <div class="col-md-6 text-start">
                            <span class="fw-bold">Email Address</span>
                           <?php 
                           if($user['email']){
                               ?>
                                 <p class="m-0"><?php echo $user['email']; ?></p>
                               <?php
                           }else{
                               ?>
                               
                                 <p class="m-0">Not Available</p>
                               <?php
                           }
                           
                           ?>
                          
                        </div>
                        <div class="col-md-6 text-end">
                            <?php
                            if(!$user['email']){
                                ?>
                                    <a data-toggle="tooltip" style="cursor:pointer" data-placement="bottom" title="Your email address is linked to your account for security purposes. To change it, please visit our Help Center."><i class="fa-solid fa-circle-exclamation"></i></a>
                                <?php
                            }else{
                                ?>
                                    <a data-toggle="tooltip" style="cursor:pointer" data-placement="bottom" title="Your email address is linked to your account for security purposes. To change it, please visit our Help Center."><i class="fa-solid fa-circle-exclamation"></i></a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
                
                <hr>
                     <div class="full_name_edit_wrapper">
                    <div class="row align-items-center">
                        <div class="col-md-6 text-start">
                            <span class="fw-bold">Birthday</span>
                            <?php
                            if($user['dob']){
                                ?>
                                <p class="m-0"><?php echo $user['dob']; ?></p>
                                <?php 
                            }else{
                                ?>
                                <p class="m-0">Add Your Birthday</p>
                                
                                <?php
                            }
                            
                            ?>
                            
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="#" class="btn btn-outline-dark"  data-bs-toggle="modal" data-bs-target="#exampleModalUpdatedob">Edit</a>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="full_name_edit_wrapper">
                    <div class="row align-items-center">
                        <div class="col-md-6 text-start">
                            <span class="fw-bold">Password</span>
                            <p class="m-0">***********</p>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="#" class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#exampleModalUpdatePassword">Edit</a>
                        </div>
                    </div>
                </div>

                <hr>
                <a class="btn btn-outline-warning rounded w-100 mb-1" href="<?php if($pge==0){ echo '../'; } ?>user/logout.php">Logout</a>
                <a class="btn btn-outline-danger rounded w-100"  data-bs-toggle="modal" data-bs-target="#exampleModalDeactivateAccount">Deactivate account</a>
            <!--<h2 class="username">Change Password</h2>-->
            <?php
              if (isset($_POST['update_password'])) {
                  $user_id = (int)($_POST['user_id'] ?? $_SESSION['user']['id']);
                  $new     = $_POST['new_password'] ?? '';
                  $confirm = $_POST['confirm_password'] ?? '';

                  // basic match check
                  if ($new !== $confirm) {
                      echo "<script>window.location.href='settings.php?alert=nomatch';</script>";
                      exit;
                  }

                  // optional: basic length check
                  if (strlen($new) < 6) {
                      echo "<script>window.location.href='settings.php?alert=nomatch';</script>";
                      exit;
                  }

                  $newEsc = $conn->real_escape_string($new);
                  $conn->query("UPDATE Users SET password = '$newEsc' WHERE id = $user_id");

                  echo "<script>window.location.href='settings.php?alert=updated';</script>";
                  exit;
              }
          ?>

            
            

                 
            </div>
        </div>
           
    </div>

    <?php include('../inc/footer_links.php'); ?>
<script>
    $('#pin_fundraisers_submit').hide();
    $('#pin_fundraisers').show();
    $('#pin_fundraisers').on('click',function(e){
        e.preventDefault();
        $('#pinnign_here_div').hide();
        $('#bioMenu').show();
        $(this).hide();
          $('#pin_fundraisers_submit').show();
    })
    $('#edit_pinned_fundraisers').on('click',function(e){
        e.preventDefault();
           $('#pinnign_here_div').hide();
        $('#bioMenu').show();
        $("#pin_fundraisers").hide();
          $('#pin_fundraisers_submit').show();
    })
</script>
<!-- Modal -->
<div class="modal fade" id="exampleModalDeactivateAccount" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <form action="" method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Are You Sure?</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Deactivating your account will remove all your activity and fundraisers from EverGrace. Any raised funds that have not yet been transferred to your creditor will be sent if the fundraiser is live and active on the EverGrace platform. However, no additional funds will be raised.</p>
        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
      </div>
      <div class="modal-footer">
        <a href="update_status.php?id=<?php echo $user_id ?>&table=Users&column=status&status=2&page=logout" name="update_social_links" class="btn btn-danger">Deactivate</a>
      </div>
    </form>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="exampleModalSocial" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="" method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Social Links</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Social Media Fields -->
        <div class="mb-3">
          <label for="facebook" class="form-label">Facebook</label>
          <input type="url" class="form-control" name="facebook" id="facebook" value="<?php echo htmlspecialchars($social['facebook'] ?? ''); ?>">
        </div>
        <div class="mb-3">
          <label for="linkedin" class="form-label">LinkedIn</label>
          <input type="url" class="form-control" name="linkedin" id="linkedin" value="<?php echo htmlspecialchars($social['linkedin'] ?? ''); ?>">
        </div>
        <div class="mb-3">
          <label for="twitter" class="form-label">Twitter</label>
          <input type="url" class="form-control" name="twitter" id="twitter" value="<?php echo htmlspecialchars($social['twitter'] ?? ''); ?>">
        </div>
        <div class="mb-3">
          <label for="pinterest" class="form-label">Pinterest</label>
          <input type="url" class="form-control" name="pinterest" id="pinterest" value="<?php echo htmlspecialchars($social['pinterest'] ?? ''); ?>">
        </div>
        <div class="mb-3">
          <label for="instagram" class="form-label">Instagram</label>
          <input type="url" class="form-control" name="instagram" id="instagram" value="<?php echo htmlspecialchars($social['instagram'] ?? ''); ?>">
        </div>
        <div class="mb-3">
          <label for="youtube" class="form-label">YouTube</label>
          <input type="url" class="form-control" name="youtube" id="youtube" value="<?php echo htmlspecialchars($social['youtube'] ?? ''); ?>">
        </div>
        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
      </div>
      <div class="modal-footer">
        <button type="submit" name="update_social_links" class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</div>


          
<?php
if (isset($_POST['update_social_links'])) {
    $user_id   = $_POST['user_id'];
    $facebook  = trim($_POST['facebook']);
    $linkedin  = trim($_POST['linkedin']);
    $twitter   = trim($_POST['twitter']);
    $pinterest = trim($_POST['pinterest']);
    $instagram = trim($_POST['instagram']);
    $youtube   = trim($_POST['youtube']);

    // Check if record exists
    $check = $conn->prepare("SELECT id FROM social_links WHERE user_id = ?");
    $check->bind_param("i", $user_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // UPDATE
        $update = $conn->prepare("UPDATE social_links SET facebook=?, linkedin=?, twitter=?, pinterest=?, instagram=?, youtube=? WHERE user_id=?");
        $update->bind_param("ssssssi", $facebook, $linkedin, $twitter, $pinterest, $instagram, $youtube, $user_id);
        $update->execute();
    } else {
        // INSERT
        $insert = $conn->prepare("INSERT INTO social_links (user_id, facebook, linkedin, twitter, pinterest, instagram, youtube) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $insert->bind_param("issssss", $user_id, $facebook, $linkedin, $twitter, $pinterest, $instagram, $youtube);
        $insert->execute();
    }

    echo "<script>window.location='';</script>";
}
?>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="" method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">

          <div class="col-md-6">
            <label>First Name</label>
            <input type="text" name="fname" class="form-control" value="<?php echo htmlspecialchars($user['fname']); ?>">
          </div>
          <div class="col-md-6">
            <label>Last Name</label>
            <input type="text" name="lname" class="form-control" value="<?php echo htmlspecialchars($user['lname']); ?>">
          </div>
          <div class="col-md-6">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>">
          </div>
          <div class="col-md-6">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>">
          </div>
          <div class="col-12">
            <label>Bio</label>
            <textarea name="Bio" class="form-control"><?php echo htmlspecialchars($user['Bio']); ?></textarea>
          </div>
          <div class="col-md-6">
            <label>Address</label>
            <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($user['address']); ?>">
          </div>
          <div class="col-md-3">
            <label>City</label>
            <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($user['city']); ?>">
          </div>
          <div class="col-md-3">
            <label>Zip</label>
            <input type="text" name="zip" class="form-control" value="<?php echo htmlspecialchars($user['zip']); ?>">
          </div>
          <div class="col-md-6">
            <label>State</label>
            <input type="text" name="country" class="form-control" value="<?php echo htmlspecialchars($user['country']); ?>">
          </div>
          <div class="col-md-6">
            <label>Profile Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*" onchange="previewImage(event)">
            <?php
              $existingImage = !empty($user['image']) ? 'Images/' . $user['image'] : 'Images/profile.png';
            ?>
            <img id="preview" src="<?php echo $existingImage; ?>" alt="Preview" style="max-width: 100px; margin-top: 10px;">

          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="update_profile" class="btn btn-primary">Save changes</button>
      </div>
    </form>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="exampleModalUpdateNumber" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <form action="" method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">

          <div class="col-md-12 d-none">
            <label>First Name</label>
            <input type="text" name="fname" class="form-control" value="<?php echo htmlspecialchars($user['fname']); ?>">
          </div>
          <div class="col-md-12 d-none">
            <label>Last Name</label>
            <input type="text" name="lname" class="form-control" value="<?php echo htmlspecialchars($user['lname']); ?>">
          </div>
          <div class="col-md-6 d-none">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>">
          </div>
          <div class="col-md-12">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>">
          </div>
          <div class="col-12 d-none">
            <label>Bio</label>
            <textarea name="Bio" class="form-control"><?php echo htmlspecialchars($user['Bio']); ?></textarea>
          </div>
          <div class="col-md-6 d-none">
            <label>Address</label>
            <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($user['address']); ?>">
          </div>
          <div class="col-md-3 d-none">
            <label>City</label>
            <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($user['city']); ?>">
          </div>
          <div class="col-md-3 d-none">
            <label>Zip</label>
            <input type="text" name="zip" class="form-control" value="<?php echo htmlspecialchars($user['zip']); ?>">
          </div>
          <div class="col-md-6 d-none">
            <label>State</label>
            <input type="text" name="country" class="form-control" value="<?php echo htmlspecialchars($user['country']); ?>">
          </div>
          <div class="col-md-12 d-none">
                <?php
              $existingImage = !empty($user['image']) ? 'Images/' . $user['image'] : 'Images/profile.png';
            ?>
            <img id="preview" src="<?php echo $existingImage; ?>" class="d-block" alt="Preview" style="max-width: 100px; margin-top: 10px;">
            <label class="mt-3">Profile Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*" onchange="previewImage(event)">
          

          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="update_profile" class="btn btn-primary">Save changes</button>
      </div>
    </form>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="exampleModalUpdatedob" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <form action="" method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
          <div class="col-md-12">
                <input type="date" name="dob" class="form-control" value="<?php echo $user['dob']; ?>">
          </div>
          <div class="col-md-12 d-none">
            <label>First Name</label>
            <input type="text" name="fname" class="form-control" value="<?php echo htmlspecialchars($user['fname']); ?>">
          </div>
          <div class="col-md-12 d-none">
            <label>Last Name</label>
            <input type="text" name="lname" class="form-control" value="<?php echo htmlspecialchars($user['lname']); ?>">
          </div>
          <div class="col-md-6 d-none">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>">
          </div>
          <div class="col-md-6 d-none">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>">
          </div>
          <div class="col-12 d-none">
            <label>Bio</label>
            <textarea name="Bio" class="form-control"><?php echo htmlspecialchars($user['Bio']); ?></textarea>
          </div>
          <div class="col-md-6 d-none">
            <label>Address</label>
            <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($user['address']); ?>">
          </div>
          <div class="col-md-3 d-none">
            <label>City</label>
            <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($user['city']); ?>">
          </div>
          <div class="col-md-3 d-none">
            <label>Zip</label>
            <input type="text" name="zip" class="form-control" value="<?php echo htmlspecialchars($user['zip']); ?>">
          </div>
          <div class="col-md-6 d-none">
            <label>State</label>
            <input type="text" name="country" class="form-control" value="<?php echo htmlspecialchars($user['country']); ?>">
          </div>
          <div class="col-md-12 d-none">
                <?php
              $existingImage = !empty($user['image']) ? 'Images/' . $user['image'] : 'Images/profile.png';
            ?>
            <img id="preview" src="<?php echo $existingImage; ?>" class="d-block" alt="Preview" style="max-width: 100px; margin-top: 10px;">
            <label class="mt-3">Profile Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*" onchange="previewImage(event)">
          

          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="update_profile" class="btn btn-primary">Save changes</button>
      </div>
    </form>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="exampleModalUpdateName" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <form action="" method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">

          <div class="col-md-12">
            <label>First Name</label>
            <input type="text" name="fname" class="form-control" value="<?php echo htmlspecialchars($user['fname']); ?>">
          </div>
          <div class="col-md-12">
            <label>Last Name</label>
            <input type="text" name="lname" class="form-control" value="<?php echo htmlspecialchars($user['lname']); ?>">
          </div>
          <div class="col-md-6 d-none">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>">
          </div>
          <div class="col-md-6 d-none">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>">
          </div>
          <div class="col-12 d-none">
            <label>Bio</label>
            <textarea name="Bio" class="form-control"><?php echo htmlspecialchars($user['Bio']); ?></textarea>
          </div>
          <div class="col-md-6 d-none">
            <label>Address</label>
            <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($user['address']); ?>">
          </div>
          <div class="col-md-3 d-none">
            <label>City</label>
            <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($user['city']); ?>">
          </div>
          <div class="col-md-3 d-none">
            <label>Zip</label>
            <input type="text" name="zip" class="form-control" value="<?php echo htmlspecialchars($user['zip']); ?>">
          </div>
          <div class="col-md-6 d-none">
            <label>State</label>
            <input type="text" name="country" class="form-control" value="<?php echo htmlspecialchars($user['country']); ?>">
          </div>
          <div class="col-md-12 d-none">
                <?php
              $existingImage = !empty($user['image']) ? 'Images/' . $user['image'] : 'Images/profile.png';
            ?>
            <img id="preview" src="<?php echo $existingImage; ?>" class="d-block" alt="Preview" style="max-width: 100px; margin-top: 10px;">
            <label class="mt-3">Profile Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*" onchange="previewImage(event)">
          

          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="update_profile" class="btn btn-primary">Save changes</button>
      </div>
    </form>
  </div>
</div>


<!-- Modal -->
<div class="modal fade" id="exampleModalUpdateProfile" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <form action="" method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="user_id" value="<?php echo (int)$user['id']; ?>">
        <input type="hidden" name="avatar_id" id="chosen_avatar_id" value="">
            <input type="hidden" name="fname" class="form-control" value="<?php echo htmlspecialchars($user['fname']); ?>">
            <input type="hidden" name="lname" class="form-control" value="<?php echo htmlspecialchars($user['lname']); ?>">
            <input type="hidden" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>">
            <input type="hidden" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>">
            <input type="hidden" name="Bio" class="form-control" value="<?php echo htmlspecialchars($user['Bio']); ?>">
            <input type="hidden" name="address" class="form-control" value="<?php echo htmlspecialchars($user['address']); ?>">
            <input type="hidden" name="city" class="form-control" value="<?php echo htmlspecialchars($user['city']); ?>">
            <input type="hidden" name="zip" class="form-control" value="<?php echo htmlspecialchars($user['zip']); ?>">
            <input type="hidden" name="country" class="form-control" value="<?php echo htmlspecialchars($user['country']); ?>">

        <!-- Preview (shared) -->
        <?php
          $existingImage = !empty($user['image']) ? 'Images/' . $user['image'] : 'Images/profile.png';
        ?>
        <div class="mb-3 text-center">
          <img id="preview" src="<?php echo htmlspecialchars($existingImage); ?>" alt="Preview" style="max-width: 120px; border-radius: 50%; border:1px solid #eee;">
        </div>

        <!-- Tabs -->
        <ul class="nav nav-tabs" id="imgTab" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="upload-tab" data-bs-toggle="tab" data-bs-target="#upload-pane" type="button" role="tab">Upload Photo</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="avatar-tab" data-bs-toggle="tab" data-bs-target="#avatar-pane" type="button" role="tab">Choose Avatar</button>
          </li>
        </ul>

        <div class="tab-content border border-top-0 p-3">
          <!-- Upload pane -->
          <div class="tab-pane fade show active" id="upload-pane" role="tabpanel" aria-labelledby="upload-tab">
            <label class="form-label">Profile Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            <div class="form-text">JPG/PNG up to 5MB.</div>
          </div>

          <!-- Avatar pane -->
          <div class="tab-pane fade" id="avatar-pane" role="tabpanel" aria-labelledby="avatar-tab">
            <?php if (count($avatars)): ?>
              <style>
                .avatar-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(90px,1fr));gap:12px;}
                .avatar-cell{border:2px solid transparent;border-radius:10px;padding:6px;background:#fff;cursor:pointer;transition:.15s;}
                .avatar-cell:hover{box-shadow:0 2px 8px rgba(0,0,0,.08)}
                .avatar-cell.selected{border-color:#0d6efd;background:#eef5ff;}
                .avatar-cell img{width:100%;aspect-ratio:1/1;object-fit:cover;border-radius:8px;}
                .avatar-name{font-size:12px;margin-top:6px;text-align:center;color:#444;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
              </style>
              <div class="avatar-grid" id="avatarGrid">
                  <?php
                    $avaRes = $conn->query("SELECT id, file_path, name FROM user_avatars ORDER BY sort_order, id");
                    while ($ava = $avaRes->fetch_assoc()):
                      // DB has "assets/avatars/xxx.png" but files live in "portal/assets/avatars/..."
                      $publicUrl = '../portal/' . ltrim($ava['file_path'], '/'); // 👈 add portal/
                    ?>
                      <div class="avatar-cell"
                          data-id="<?= (int)$ava['id'] ?>"
                          data-src="<?= htmlspecialchars($publicUrl) ?>"
                          style="width:72px;height:72px;border:2px dashed #ccc;border-radius:10px;display:flex;align-items:center;justify-content:center;cursor:pointer;">
                        <img src="<?= htmlspecialchars($publicUrl) ?>" alt=""
                            style="max-width:100%;max-height:100%;border-radius:8px;">
                      </div>
                    <?php endwhile; ?>
              </div>
              <div class="form-text mt-2">Click an avatar to select it. Saving will apply the selected avatar.</div>
            <?php else: ?>
              <div class="text-muted">No avatars available yet.</div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" name="update_profile" class="btn btn-primary" style=" color: #000; ">Save changes</button>
      </div>
    </form>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="exampleModalUpdatePassword" tabindex="-1" aria-labelledby="exampleModalUpdatePasswordLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <form action="" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalUpdatePasswordLabel">Update Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <div class="row g-3">
          <input type="hidden" name="user_id" value="<?php echo (int)$user['id']; ?>">

          <div class="col-md-12">
            <label>New Password</label>
            <input type="password" name="new_password" class="form-control" required>
          </div>

          <div class="col-md-12">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" name="update_password" class="btn btn-primary">Save changes</button>
      </div>
    </form>
  </div>
</div>

<script>
function previewImage(event) {
  const output = document.getElementById('preview');
  output.src = URL.createObjectURL(event.target.files[0]);
}
// $(function () {
//   $('[data-toggle="tooltip"]').tooltip()
// })
</script>
<script>
  // Preview on file upload
  document.getElementById('image')?.addEventListener('change', function(e){
    if (e.target.files && e.target.files[0]) {
      document.getElementById('preview').src = URL.createObjectURL(e.target.files[0]);
      // If uploading, clear avatar choice
      document.getElementById('chosen_avatar_id').value = '';
      document.querySelectorAll('.avatar-cell.selected').forEach(el=>el.classList.remove('selected'));
    }
  });

  // Avatar select
  document.getElementById('avatarGrid')?.addEventListener('click', function(e){
    const cell = e.target.closest('.avatar-cell');
    if (!cell) return;
    document.querySelectorAll('.avatar-cell.selected').forEach(el=>el.classList.remove('selected'));
    cell.classList.add('selected');
    document.getElementById('chosen_avatar_id').value = cell.dataset.id;
    // live preview update (optional)
    const prev = document.getElementById('preview');
    if (prev && cell.dataset.src) prev.src = cell.dataset.src;
    // clear uploader so it doesn't override avatar
    const file = document.getElementById('image');
    if (file) file.value = '';
  });


</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var pwdModal = document.getElementById('exampleModalUpdatePassword');
  if (!pwdModal) return;

  var form = pwdModal.querySelector('form');
  if (!form) return;

  form.addEventListener('submit', function (e) {
    var newPwd     = form.querySelector('input[name="new_password"]').value.trim();
    var confirmPwd = form.querySelector('input[name="confirm_password"]').value.trim();
    var errorMsg   = '';

    if (newPwd.length < 6) {
      errorMsg = 'Password must be at least 6 characters long.';
    } else if (newPwd !== confirmPwd) {
      errorMsg = 'New password and confirm password must match.';
    }

    if (errorMsg) {
      e.preventDefault();
      alert(errorMsg);
    }
  });
});
</script>


            <?php if (isset($_GET['alert'])): ?>
  <div class="alert alert-<?=
    $_GET['alert'] === 'updated' ? 'success' : 'danger'
  ?> alert-dismissible fade show position-fixed top-0 end-0 m-3" style="z-index:9999;" role="alert">
    <?php
      switch ($_GET['alert']) {
        case 'incorrect_old': echo 'Old password is incorrect.'; break;
        case 'nomatch': echo 'New passwords do not match.'; break;
        case 'updated': echo 'Password updated successfully.'; break;
      }
    ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
</body>

</html>