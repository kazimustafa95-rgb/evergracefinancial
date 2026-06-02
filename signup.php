<?php
session_start();
?>
<html>

<head>

  <?php $admin_page = "0";
  include('inc/links.php'); ?>
  <?php
  // DB connection
  // include 'db.php'; // Make sure this is included

  $page = 'Sign Up';

  $stmt = $conn->prepare("SELECT * FROM seo_content WHERE page_name = ?");
  $stmt->bind_param("s", $page);
  $stmt->execute();
  $result = $stmt->get_result();
  $seo = $result->fetch_assoc();

  ?>

  <title><?= htmlspecialchars($seo['meta_title'] ?? 'Default Site Title') ?></title>
  <meta name="description" content="<?= htmlspecialchars($seo['meta_description'] ?? 'Default description here') ?>">
  <meta name="keywords" content="<?= htmlspecialchars($seo['meta_keywords'] ?? '') ?>">
  <link rel="canonical" href="<?= htmlspecialchars($seo['canonical_url'] ?? 'https://yourwebsite.com') ?>">

  <!-- OG Tags -->
  <meta property="og:title" content="<?= htmlspecialchars($seo['og_title'] ?? '') ?>">
  <meta property="og:description" content="<?= htmlspecialchars($seo['og_description'] ?? '') ?>">
  <meta property="og:image" content="<?= htmlspecialchars($seo['og_image'] ?? '') ?>">
  <meta property="og:url" content="<?= htmlspecialchars($seo['canonical_url'] ?? 'https://yourwebsite.com') ?>">
  <meta property="og:type" content="website">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="<?= htmlspecialchars($seo['twitter_card'] ?? 'summary') ?>">
  <meta name="twitter:title" content="<?= htmlspecialchars($seo['og_title'] ?? '') ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($seo['og_description'] ?? '') ?>">
  <meta name="twitter:image" content="<?= htmlspecialchars($seo['og_image'] ?? '') ?>">

  <!-- Robots -->
  <meta name="robots" content="<?= htmlspecialchars($seo['robots_meta'] ?? 'index, follow') ?>">

  <!-- Optional H1 Heading Later in Body -->
  <!-- Optional JSON-LD -->
  <?php if (!empty($seo['json_ld'])): ?>
    <script type="application/ld+json">
      <?= $seo['json_ld'] ?>
    </script>
  <?php endif; ?>
</head>
<style>
  .sign_in_page {
    padding: 60px 0px;
    background: #f6d7b050;
  }

  .signup_img {
    border-top-left-radius: 100px;
    border-bottom-left-radius: 100px;
    padding-left: 60px;

  }

  .signup_h4 {
    color: #000;
    text-align: left;
    font-family: var(--font-family);
    font-size: 31px;
    font-style: normal;
    font-weight: 700;
    line-height: 35px;
    /* 112.903% */
    text-transform: capitalize;
  }

  .form-control {
    background-color: transparent;
    border: 1px solid #ccc;
    border-radius: 40px;
    color: #000;
    font-family: var(--font-family);
    font-size: 14px;
    font-style: normal;
    font-weight: 500;
    line-height: normal;
  }

  .form-control::placeholder {
    color: #6C6C6C;
    font-family: var(--font-family);

  }

  .form-control:focus {
    background-color: transparent !important;
    border-color: #80bdff;
    box-shadow: none;
  }

  .signup_btn {

    display: flex;
    width: 100%;
    height: 32px;
    padding: 10px 0px 10px 10px;
    justify-content: center;
    align-items: center;
    gap: 10px;
    border-radius: 10px;
    border: 1px solid #FACC15;
    background: #FACC15;
    color: #FFF;
    font-family: var(--font-family);
    font-size: 13px;
    font-style: normal;
    font-weight: 700;
    line-height: normal;
    border: 1px solid #FACC15;
  }


  .signup_btn a {
    color: #FFF;
    text-decoration: none;
  }

  .signup_btn a:hover {
    color: #FFF;
    text-decoration: none;
  }



  .form-check-label a {
    color: black;
  }

  .or_signup {
    overflow: hidden;
    text-align: center;
    font-family: var(--font4);
    font-weight: 700;
    font-size: 9px;
    line-height: 1.4;
    text-transform: capitalize;
    text-align: center;
    color: #000;
    padding: 60px 0px 40px;

  }

  .or_signup:before,
  .or_signup:after {
    background: #000;
    content: "";
    display: inline-block;
    height: 2px;
    position: relative;
    vertical-align: middle;
    width: 45%;
  }

  .signin_with_ggogle_btn {
    text-align: left;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .signin_with_ggogle_btn a {
    border-radius: 50px;
    padding: 4px 20px;
    border: 1px solid #6C6C6C;
    font-family: var(--font-family);
    font-weight: 500;
    font-size: 12px;
    text-align: center;
    color: #000;
    text-decoration: none;
    margin: 0px 10px;

  }

  .signin-link {
    text-align: center;
    margin-top: 20px;
    color: #000;

    font-family: var(--font-family);
    font-size: 14px;
    font-style: normal;
    font-weight: 500;
    line-height: normal;

  }

  .toggle-password {
    position: absolute;
    right: 10px;
    z-index: 1;
    top: 62%;
  }

  .signin-link a {
    color: #0F3DDE;
  }

  .form_control_signup {
    padding-right: 90px;

  }

  @media(max-width:1500px) {
    .signin_with_ggogle_btn a {
      font-size: 10px;
    }

    .form_control_signup {
      padding-right: 50px;
    }
  }

  @media screen and (max-width: 768px) {
    .signup_btn {
      width: 100%;
    }

    .form_control_signup {
      padding-right: 0px;
    }

    .signup_h4 {

      font-size: 19px;

      text-align: center;
    }

    .or_signup {

      padding-right: 0px;
    }

    .signin-link {
      padding-right: 0px;
      margin-top: 1px;
    }

    .signin_with_ggogle_btn a {

      padding: 9px 22px;

      font-size: 7px;

    }

    .sign_in_page {
      padding: 20px 0px;
    }

  }

  @media (min-width: 425px) and (max-width: 768px) {
    .signin_with_ggogle_btn {
      text-align: center;
    }
  }

  @media (min-width: 375px) and (max-width:768px) {
    .signin_with_ggogle_btn {
      text-align: center;
    }
  }

  .avatar-grid {
    display: grid;
    /* grid-template-columns: repeat(auto-fill, minmax(60px, 1fr)); */
    grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
    gap: 10px;
    margin-top: 10px;
  }

  .avatar-cell {
    border: 2px solid transparent;
    border-radius: 10px;
    padding: 4px;
    background: #fff;
    cursor: pointer;
    transition: 0.15s;
  }

  .avatar-cell:hover {
    box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
  }

  .avatar-cell.selected {
    border-color: #0d6efd;
    background: #eef5ff;
  }

  .avatar-cell img {
    width: 100%;
    aspect-ratio: 1/1;
    object-fit: cover;
    border-radius: 8px;
  }

  .signup_img {
       width: 100%;
      height: 80vh;
      object-fit: cover;
      position: sticky;
      margin-top: 50px;
  }
</style>

<body>
  <?php include('inc/header.php'); ?>
  <?php
  // Load available avatars for signup
  $avatars = [];
  $avatars_rs = $conn->query("SELECT id, name, file_path FROM user_avatars ORDER BY sort_order ASC, id ASC");
  while ($avatars_rs && $row = $avatars_rs->fetch_assoc()) {
    $avatars[] = $row;
  }
  ?>


  <section class="sign_in_page">
    <div class="container-xl">
      <div class="row d-flex row min-vh-100">
        <?php if (isset($_GET['status']) && $_GET['status'] == 'false') {
        ?>

          <div class="col-xx-12">
            <div class="alert alert-danger">
              <?php echo $_GET['msg']; ?>
            </div>
          </div>
        <?php
        }
        ?>

        <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-6 col-sm-12 col-12 pt-5 ">
          <h4 class="signup_h4 ">Welcome! Let's get started.</h4>
          <div class="form_control_signup">
            <form class="" action="" method="post" enctype="multipart/form-data">
              <div class="mb-3">
                <label for="firstName" class="form-label">First (name)</label>
                <input type="text" class="form-control" name="fname" id="firstName1" placeholder="Enter your name" required>
              </div>

              <div class="mb-3">
                <label for="lastName" class="form-label">Last (name)</label>
                <input type="text" class="form-control" name="lname" id="lastName1" placeholder="Enter your last name" required>
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" name="email" id="email1" placeholder="Enter your email" required>
              </div>

              <div class="mb-3" style="position:relative;">
                <label for="password" class="form-label">Create Password</label>
                <input type="password" class="form-control" name='password' id="password1" placeholder="Enter your password" required>
                <i class="fa fa-eye  toggle-password" toggle="#password1"></i>
                <!--<i class="fa fa-eye-slash"></i>-->
              </div>

              <!-- Profile image / avatar (optional) -->
              <div class="mb-3">
                <label class="form-label">Profile photo (optional)</label>
                <div class="mb-2 text-center">
                  <img id="signup_preview"
                    src="assets/images/plam-tree-auto.png"
                    alt="Preview"
                    style="max-width: 80px; border-radius: 50%; border:1px solid #eee;">
                </div>
                <input type="file" name="image" id="signup_image" class="form-control" accept="image/*">
              </div>

              <?php if (!empty($avatars)): ?>
                <div class="mb-3">
                  <label class="form-label">Or choose an avatar</label>
                  <input type="hidden" name="avatar_id" id="signup_avatar_id" value="">

                  <div class="avatar-grid" id="signupAvatarGrid" style="max-height: 400px; overflow-y: auto;">
                    <?php foreach ($avatars as $index => $ava):
                      $publicUrl = 'portal/' . ltrim($ava['file_path'], '/');
                    ?>
                      <div class="avatar-cell <?php echo ($index >= 15) ? 'd-none extra-avatar' : ''; ?>"
                        data-id="<?php echo (int)$ava['id']; ?>"
                        data-src="<?php echo htmlspecialchars($publicUrl); ?>">

                        <img src="<?php echo htmlspecialchars($publicUrl); ?>"
                          alt="<?php echo htmlspecialchars($ava['name']); ?>">
                      </div>
                    <?php endforeach; ?>
                  </div>

                  <?php if (count($avatars) > 15): ?>
                    <div class="text-center mt-2">
                      <button type="button" id="viewMoreAvatars" class="btn btn-sm btn-primary">
                        View More
                      </button>
                      <button type="button" id="viewLessAvatars" class="btn btn-sm btn-secondary d-none">
                        View Less
                      </button>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endif; ?>

              <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" name="terms" id="terms" required>
                <label class="form-check-label" for="terms">I agree to the <a href="terms.php" target="_blank">terms & policy</a></label>
              </div>

              <div class="text-center  ">
                <button type="submit" name="submit" class="signup_btn">Sign Up</button>
              </div>
            </form>

            <div class="or_signup">or</div>
            
            <?php


              include_once "google/libraries/vendor/autoload.php";

              $google_client = new Google_Client();
              $google_client->setClientId('187083867404-dhmn85vfgqq948trnm63ibo05a1dk64f.apps.googleusercontent.com'); //Define your ClientID
              $google_client->setClientSecret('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'); //Define your Client Secret Key
              $google_client->setRedirectUri('https://evergracefinancial.com/signup.php'); //Define your Redirect Uri
              $google_client->addScope('email');
              $google_client->addScope('profile');

              if (isset($_GET["code"])) {
                $token = $google_client->fetchAccessTokenWithAuthCode($_GET["code"]);

                if (!isset($token["error"])) {
                  $google_client->setAccessToken($token['access_token']);

                  // $_SESSION['access_token']=$token['access_token'];

                  $google_service = new Google_Service_Oauth2($google_client);

                  $data = $google_service->userinfo->get();

                  $current_datetime = date('Y-m-d H:i:s');

                  print_r($data);
                  // Step 1: Check if email already exists
                  $email_check_query = "SELECT * FROM `Users` WHERE `email` = '" . $data['email'] . "'";
                  $result = mysqli_query($conn, $email_check_query);

                  if (mysqli_num_rows($result) > 0) {
                    $user = mysqli_fetch_assoc($result);
                    $code = rand(111111, 999999);
                    $SQL = "UPDATE `Users` SET `fname`='" . $data['given_name'] . "',`lname`='" . $data['family_name'] . "',`email`='" . $data['email'] . "' WHERE id='" . $user['id'] . "'";
                    mysqli_query($conn, $SQL);
                    $QQQ = "SELECT * FROM Users where email='" . $data['email'] . "'";
                    $reQQ = mysqli_query($conn, $QQQ);
                    $rowQQ = mysqli_fetch_assoc($reQQ);
                    $_SESSION['user'] = $rowQQ;
                    echo '<script> window.location="/"; </script>';
                    // echo "<script>window.location='?status=true&msg=You are successfully logged in'; </script>";

                  } else {
                    $Q = "SELECT * FROM roles where role_name='User' order by id desc";
                    $re = mysqli_query($conn, $Q);
                    $row = mysqli_fetch_assoc($re);
                    $Qn = "INSERT INTO `Users`(`fname`, `lname`, `email`, `password`, `status`, `Bio`, `verify_code`, `IsVerify`,`role_id` )
                    VALUES ('" . $data['given_name'] . "','" . $data['family_name'] . "','" . $data['email'] . "','','','','','Yes','" . $row['id'] . "')";
                    if (mysqli_query($conn, $Qn)) {
                      // Insert success, show modal using JavaScript
                      // Step 1: Check if email already exists
                      $email_check_query = "SELECT * FROM `Users` WHERE `email` = '" . $data['email'] . "' order by `id` desc";
                      $result = mysqli_query($conn, $email_check_query);
                      $row = mysqli_fetch_assoc($result);

                      $_SESSION['user'] = $row;
                      echo '<script> window.location="/"; </script>';
                      // echo "<script>window.location='?status=true&msg=You are successfully logged in'; </script>";
                    }
                  }
                }
              }

              $login_button = '';

              if (!isset($_SESSION['user'])) {
                $login_button = $google_client->createAuthUrl();
              }

            ?>

            <div class="signin_with_ggogle_btn ">

              <a href="<?php echo $login_button; ?>" class="sign_up_with_google" id="signup_with_google"> <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M21.8055 10.0415H21V10H12V14H17.6515C16.827 16.3285 14.6115 18 12 18C8.6865 18 6 15.3135 6 12C6 8.6865 8.6865 6 12 6C13.5295 6 14.921 6.577 15.9805 7.5195L18.809 4.691C17.023 3.0265 14.634 2 12 2C6.4775 2 2 6.4775 2 12C2 17.5225 6.4775 22 12 22C17.5225 22 22 17.5225 22 12C22 11.3295 21.931 10.675 21.8055 10.0415Z" fill="#FFC107" />
                  <path d="M3.15234 7.3455L6.43784 9.755C7.32684 7.554 9.47984 6 11.9993 6C13.5288 6 14.9203 6.577 15.9798 7.5195L18.8083 4.691C17.0223 3.0265 14.6333 2 11.9993 2C8.15834 2 4.82734 4.1685 3.15234 7.3455Z" fill="#FF3D00" />
                  <path d="M12.0002 22.0001C14.5832 22.0001 16.9302 21.0116 18.7047 19.4041L15.6097 16.7851C14.6057 17.5456 13.3577 18.0001 12.0002 18.0001C9.39916 18.0001 7.19066 16.3416 6.35866 14.0271L3.09766 16.5396C4.75266 19.7781 8.11366 22.0001 12.0002 22.0001Z" fill="#4CAF50" />
                  <path d="M21.8055 10.0415H21V10H12V14H17.6515C17.2555 15.1185 16.536 16.083 15.608 16.7855L15.6095 16.7845L18.7045 19.4035C18.4855 19.6025 22 17 22 12C22 11.3295 21.931 10.675 21.8055 10.0415Z" fill="#1976D2" />
                </svg>
                <span> Sign in with Google</a></span>


              <!-- <a href="#"><svg width="21" height="24" viewBox="0 0 21 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M14.4845 -9.8604e-05C13.1232 0.0917763 11.6663 0.901776 10.7645 1.9949C9.97508 2.95678 9.3132 4.36865 9.56445 5.8349C9.33945 5.76553 9.13508 5.75803 8.88945 5.6699C8.22008 5.43178 7.45508 5.1749 6.50445 5.1749C4.61633 5.1749 2.6832 6.29803 1.46445 8.1749C-0.309298 10.9012 0.0469513 15.6993 2.73945 19.7999C3.21383 20.5199 3.76695 21.3055 4.44945 21.9299C5.13195 22.5543 5.95695 23.0305 6.92445 23.0399C7.75133 23.0493 8.32695 22.7737 8.84445 22.5449C9.36195 22.3162 9.84383 22.1137 10.7495 22.1099C10.7551 22.1099 10.7588 22.1099 10.7645 22.1099C11.6663 22.1024 12.1332 22.3012 12.6395 22.5299C13.1457 22.7587 13.7157 23.0474 14.5445 23.0399C15.5307 23.0324 16.3688 22.4924 17.0645 21.8249C17.7601 21.1574 18.332 20.338 18.8045 19.6199C19.4813 18.5887 19.7532 18.0262 20.2745 16.8749C20.3288 16.7549 20.3307 16.6162 20.2782 16.4943C20.2276 16.3724 20.1282 16.2768 20.0045 16.2299C18.2982 15.5849 17.3251 14.0755 17.1845 12.4799C17.0438 10.8843 17.7188 9.24178 19.4195 8.3099C19.5451 8.2424 19.6332 8.12428 19.6632 7.98553C19.6913 7.84678 19.6576 7.70053 19.5695 7.5899C18.3488 6.07303 16.6313 5.1749 14.9495 5.1749C13.877 5.1749 13.0895 5.42803 12.4445 5.6699C12.3376 5.71115 12.2588 5.7074 12.1595 5.7449C12.8138 5.3999 13.3913 4.92178 13.8245 4.3649C14.612 3.35428 15.2195 1.91615 14.9945 0.404901C14.957 0.157401 14.7338 -0.0188486 14.4845 -9.8604e-05ZM13.9745 1.1399C13.9426 2.10928 13.6107 3.05803 13.0595 3.7649C12.482 4.5074 11.5107 5.02115 10.5695 5.1749C10.5863 4.24303 10.9538 3.2774 11.5145 2.5949C12.1032 1.8824 13.0782 1.36865 13.9745 1.1399ZM6.50445 6.1349C6.92445 6.1349 7.89945 6.33553 8.55945 6.5699C9.21945 6.80428 9.91508 7.0799 10.7345 7.0799C11.5351 7.0799 12.1688 6.8024 12.7895 6.5699C13.4101 6.3374 14.0288 6.1349 14.9495 6.1349C16.1513 6.1349 17.4507 6.75928 18.4745 7.8449C16.8357 9.00178 16.0688 10.8055 16.2245 12.5549C16.3801 14.323 17.4451 16.0012 19.1945 16.8749C19.1919 16.8804 19.1894 16.8858 19.187 16.8912C18.8124 17.7071 18.5626 18.2511 18.0095 19.0949C17.5501 19.7943 17.0045 20.5593 16.4045 21.1349C15.8045 21.7105 15.1688 22.0743 14.5295 22.0799C13.9126 22.0855 13.562 21.9018 13.0295 21.6599C12.497 21.418 11.8088 21.1405 10.7495 21.1499C9.69195 21.1555 8.99445 21.4218 8.45445 21.6599C7.91445 21.898 7.56008 22.0855 6.93945 22.0799C6.2832 22.0743 5.67383 21.7555 5.09445 21.2249C4.51508 20.6943 3.99195 19.9705 3.53445 19.2749C1.01445 15.4349 0.811951 10.9237 2.25945 8.6999C3.3207 7.06678 6.08445 6.1349 6.50445 6.1349Z" fill="black" />
                  <path d="M6.50445 6.1349C6.92445 6.1349 7.89945 6.33553 8.55945 6.5699C9.21945 6.80428 9.91508 7.0799 10.7345 7.0799C11.5351 7.0799 12.1688 6.8024 12.7895 6.5699C13.4101 6.3374 14.0288 6.1349 14.9495 6.1349C16.1513 6.1349 17.4507 6.75928 18.4745 7.8449C16.8357 9.00178 16.0688 10.8055 16.2245 12.5549C16.3801 14.323 17.4451 16.0012 19.1945 16.8749L19.187 16.8912C18.8124 17.7071 18.5626 18.2511 18.0095 19.0949C17.5501 19.7943 17.0045 20.5593 16.4045 21.1349C15.8045 21.7105 15.1688 22.0743 14.5295 22.0799C13.9126 22.0855 13.562 21.9018 13.0295 21.6599C12.497 21.418 11.8088 21.1405 10.7495 21.1499C9.69195 21.1555 8.99445 21.4218 8.45445 21.6599C7.91445 21.898 7.56008 22.0855 6.93945 22.0799C6.2832 22.0743 5.67383 21.7555 5.09445 21.2249C4.51508 20.6943 3.99195 19.9705 3.53445 19.2749C1.01445 15.4349 0.811951 10.9237 2.25945 8.6999C3.3207 7.06678 6.08445 6.1349 6.50445 6.1349Z" fill="black" />
                  <path d="M13.9745 1.1399C13.9426 2.10928 13.6107 3.05803 13.0595 3.7649C12.482 4.5074 11.5107 5.02115 10.5695 5.1749C10.5863 4.24303 10.9538 3.2774 11.5145 2.5949C12.1032 1.8824 13.0782 1.36865 13.9745 1.1399Z" fill="black" />
                </svg>
                <span> Sign in with Apple</span></a> -->

              <div id="g-signin2"></div>


            </div>

            <?php if ($_GET['for'] && $_GET['for'] == 'CompanyLogin') { ?>

              <div class="signin-link pt-3">
                <p>Have an account? <a href="signin.php?for=CompanyLogin">Sign In</a></p>
              </div>

            <?php } else { ?>

              <div class="signin-link pt-3">
                <p>Have an account? <a href="signin.php">Sign In</a></p>
              </div>

            <?php } ?>
          </div>
        </div>

        <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-6 col-sm-12 col-12 p-0 d-none d-md-block">
          <img src="assets/08.jpg" alt="" class="signup_img" 
              style="width:100%; height:100vh; object-fit:cover; position:sticky; top:0;">
        </div>

        <!-- <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-6 col-sm-12 col-12">
          <img src="assets/08.jpg" alt="" srcset="assets/08.jpg" title="" class="signup_img">
        </div> -->
      </div>
    </div>
  </section>
  <?php include('inc/footer.php'); ?>
  <?php include('inc/footer_links.php'); ?>
  <script>
    $(".toggle-password").click(function() {

      $(this).toggleClass("fa-eye fa-eye-slash");
      var input = $($(this).attr("toggle"));
      if (input.attr("type") == "password") {
        input.attr("type", "text");
      } else {
        input.attr("type", "password");
      }
    });
  </script>
  <?php
  if (isset($_SESSION['user']) && $_SESSION['user']['IsVerify'] == 'No') {
  ?>
    <script>
      $(document).ready(function() {
        email = '<?php echo $_SESSION['user']['email'] ?>';
        $('#emaillll').val(email);
        $('#email_address').val(email);
        // Masking: first letter + ****@***.com
        var maskedemail = email.replace(/^(.)(.*)(@.*)$/, function(match, p1, p2, p3) {
          return p1 + '****' + '@***' + p3.slice(p3.lastIndexOf('.'));
        });

        $('#maskedPhone_num').html(maskedemail);
        // $('#resend_code').attr('data-code_type',email);
        // Modal ko show karte hain
        $('#Sign_Up_modal').attr('data-bs-backdrop', 'static');
        $('#Sign_Up_modal').attr('data-bs-keyboard', 'false');
        $('#Sign_Up_modal').modal('show');

        // Ensure modal backdrop shows
        $('.modal-backdrop').show();

        // Hide other modals
        $('#sign_up_modal_wrapper').hide();
        $('#log_in_modal_wrapper').hide();
        $('#sign_up_verification_number_modal').show();
        $('#sign_up_verification_number_receive_modal').hide();
      });
    </script>
    <?php

  }

  // if(isset($_SESSION['user']) && $_SESSION['user']['IsVerify'] == 'Yes'){
  //       echo "<script>
  //                 window.location = '/';
  //               </script>";
  // }

  if (isset($_SESSION['user']) && $_SESSION['user']['IsVerify'] == 'Yes') {
    $role = strtolower($_SESSION['user']['u_type'] ?? $_SESSION['user']['role'] ?? '');
    $dest = ($role === 'admin') ? '/portal/index.php' : '/user/profile.php';
    echo "<script>window.location = '" . $dest . "';</script>";
  }


  if (isset($_POST['submit'])) {

    extract($_POST);

    // Step 1: Check if email already exists
    $email_check_query = "SELECT * FROM `Users` WHERE `email` = '$email'";
    $result = mysqli_query($conn, $email_check_query);

    if (mysqli_num_rows($result) > 0) {
      // Email already exists, redirect with error message using JavaScript
      echo "<script>
                window.location = '?status=false&msg=Email is already used';
              </script>";
      exit();
    } else {
      // Step 2: If email is not taken, hash the password and insert the new user

      $code = rand(111111, 999999);

      // --- image / avatar handling ---
      $imageFileName = '';

      // 1) Manual upload
      if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed) && $_FILES['image']['size'] <= 5 * 1024 * 1024) {
          $imagesDir = __DIR__ . '/user/Images';
          if (!is_dir($imagesDir)) {
            @mkdir($imagesDir, 0777, true);
          }
          $newName = uniqid('IMG_', true) . '.' . $ext;
          $destFs  = $imagesDir . '/' . $newName;
          if (move_uploaded_file($_FILES['image']['tmp_name'], $destFs)) {
            $imageFileName = $newName;
          }
        }
      }

      // 2) Avatar selected (only if no manual upload)
      if ($imageFileName === '') {
        $avatar_id = isset($_POST['avatar_id']) ? (int)$_POST['avatar_id'] : 0;
        if ($avatar_id > 0) {
          $resAva = $conn->query("SELECT file_path FROM user_avatars WHERE id=" . $avatar_id . " LIMIT 1");
          if ($resAva && $rowAva = $resAva->fetch_assoc()) {
            $srcRel = trim($rowAva['file_path'] ?? '');
            if ($srcRel !== '') {
              $DOCROOT = rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/');
              $candidates = [
                __DIR__ . '/portal/' . ltrim($srcRel, '/'),
                __DIR__ . '/' . ltrim($srcRel, '/'),
              ];
              if ($DOCROOT) {
                $candidates[] = $DOCROOT . '/portal/' . ltrim($srcRel, '/');
                $candidates[] = $DOCROOT . '/' . ltrim($srcRel, '/');
              }
              $candidates = array_filter($candidates);

              $srcFs = null;
              foreach ($candidates as $c) {
                if (is_file($c) && is_readable($c)) {
                  $srcFs = $c;
                  break;
                }
              }

              if ($srcFs) {
                $imagesDir = __DIR__ . '/user/Images';
                if (!is_dir($imagesDir)) {
                  @mkdir($imagesDir, 0777, true);
                }
                $ext = strtolower(pathinfo($srcFs, PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                  $ext = 'png';
                }
                $newName = uniqid('AV_', true) . '.' . $ext;
                $destFs  = $imagesDir . '/' . $newName;
                if (@copy($srcFs, $destFs)) {
                  $imageFileName = $newName;
                }
              }
            }
          }
        }
      }

      // 3) Default plam-tree-auto.png if still empty
      if ($imageFileName === '') {
        $defaultSrc = __DIR__ . '/assets/images/plam-tree-auto.png';
        if (is_file($defaultSrc)) {
          $imagesDir = __DIR__ . '/user/Images';
          if (!is_dir($imagesDir)) {
            @mkdir($imagesDir, 0777, true);
          }
          $ext = strtolower(pathinfo($defaultSrc, PATHINFO_EXTENSION));
          if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $ext = 'png';
          }
          $newName = uniqid('DFLT_', true) . '.' . $ext;
          $destFs  = $imagesDir . '/' . $newName;
          if (@copy($defaultSrc, $destFs)) {
            $imageFileName = $newName;
          }
        }
      }

      $imageDB = $conn->real_escape_string($imageFileName);

      // --- insert user ---

      if ($_GET['for'] && $_GET['for'] == 'CompanyLogin') {
        $Q = "SELECT * FROM roles WHERE role_name='Manager' ORDER BY id DESC";
      } else {
        $Q = "SELECT * FROM roles WHERE role_name='User' ORDER BY id DESC";
      }
      $re = mysqli_query($conn, $Q);
      $row = mysqli_fetch_assoc($re);

      if (isset($_GET['type'])) {
        $Q = "INSERT INTO `Users`
                    (`fname`, `lname`, `email`, `password`, `status`, `image`, `Bio`, `verify_code`, `IsVerify`, `role_id`, `u_type`)
                  VALUES
                    ('$fname','$lname','$email','$password','0','$imageDB','','{$code}','No','{$row['id']}','Donor')";
      } else {
        $Q = "INSERT INTO `Users`
                    (`fname`, `lname`, `email`, `password`, `status`, `image`, `Bio`, `verify_code`, `IsVerify`, `role_id`)
                  VALUES
                    ('$fname','$lname','$email','$password','0','$imageDB','','{$code}','No','{$row['id']}')";
      }

      if (mysqli_query($conn, $Q)) {
        // Insert success, show modal using JavaScript
        // Step 1: Check if email already exists
        $email_check_query = "SELECT * FROM `Users` WHERE `email` = '$email' order by `id` desc";
        $result = mysqli_query($conn, $email_check_query);
        $row = mysqli_fetch_assoc($result);

        $_SESSION['user'] = $row;
    ?>
        <script>
          $(document).ready(function() {
            email = '<?php echo $email ?>';
            $('#emaillll').val(email);
            $('#email_address').val(email);
            // Masking: first letter + ****@***.com
            var maskedemail = email.replace(/^(.)(.*)(@.*)$/, function(match, p1, p2, p3) {
              return p1 + '****' + '@***' + p3.slice(p3.lastIndexOf('.'));
            });

            $('#maskedPhone_num').html(maskedemail);
            // Modal ko show karte hain
            $('#Sign_Up_modal').attr('data-bs-backdrop', 'static');
            $('#Sign_Up_modal').attr('data-bs-keyboard', 'false');
            $('#Sign_Up_modal').modal('show');

            // Ensure modal backdrop shows
            $('.modal-backdrop').show();

            // Hide other modals
            $('#sign_up_modal_wrapper').hide();
            $('#log_in_modal_wrapper').hide();
            $('#sign_up_verification_number_modal').show();
            $('#sign_up_verification_number_receive_modal').hide();
          });
        </script>
  <?php
      }
    }
  }
  ?>
  <script>
    const viewMoreBtn = document.getElementById('viewMoreAvatars');
    const viewLessBtn = document.getElementById('viewLessAvatars');
    const extraAvatars = document.querySelectorAll('.extra-avatar');

    viewMoreBtn?.addEventListener('click', function() {
      extraAvatars.forEach(el => el.classList.remove('d-none'));
      viewMoreBtn.classList.add('d-none');
      viewLessBtn.classList.remove('d-none');
    });

    viewLessBtn?.addEventListener('click', function() {
      extraAvatars.forEach(el => el.classList.add('d-none'));
      viewLessBtn.classList.add('d-none');
      viewMoreBtn.classList.remove('d-none');

      document.getElementById('signupAvatarGrid').scrollTop = 0;
    });

    document.addEventListener('DOMContentLoaded', function() {
      var fileInput = document.getElementById('signup_image');
      var preview = document.getElementById('signup_preview');
      var avatarGrid = document.getElementById('signupAvatarGrid');
      var avatarId = document.getElementById('signup_avatar_id');

      if (fileInput && preview) {
        fileInput.addEventListener('change', function(e) {
          if (e.target.files && e.target.files[0]) {
            preview.src = URL.createObjectURL(e.target.files[0]);
            if (avatarId) avatarId.value = '';
            if (avatarGrid) {
              avatarGrid.querySelectorAll('.avatar-cell.selected')
                .forEach(function(el) {
                  el.classList.remove('selected');
                });
            }
          }
        });
      }

      if (avatarGrid && avatarId && preview) {
        avatarGrid.addEventListener('click', function(e) {
          var cell = e.target.closest('.avatar-cell');
          if (!cell) return;

          avatarGrid.querySelectorAll('.avatar-cell.selected')
            .forEach(function(el) {
              el.classList.remove('selected');
            });

          cell.classList.add('selected');
          avatarId.value = cell.dataset.id || '';

          if (cell.dataset.src) {
            preview.src = cell.dataset.src;
          }

          if (fileInput) fileInput.value = '';
        });
      }
    });
  </script>

</body>

</html>