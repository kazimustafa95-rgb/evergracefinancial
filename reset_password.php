<?php session_start(); ob_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Ever Grace</title>
  <?php $admin_page = "0";
  include('inc/links.php'); ?>
</head>
<style>
  .sign_in_page {
    padding: 60px 0px;
    background: #f6d7b050;
  }
  .signup_img {
    border-top-left-radius: 100px;
    border-bottom-left-radius: 100px;
    padding-left:60px;

  }
  .toggle-password{
    position: absolute;
    right:10px;
    z-index: 1;
    top:62%;
}
  .signup_h4 {
    color: #000;
    text-align: left;
    font-family: var(--font-family);
    font-size: 31px;
    font-style: normal;
    font-weight: 700;
    line-height: 35px;
    text-transform: capitalize;
  }
  .form-control {
    background-color: transparent;
    border: 1px solid #ccc;
    border-radius: 40px;
    color: #000;
    font-family: var(--font-family);
    font-size: 14px;
    font-weight: 500;
    line-height: normal;
    padding-right: 100px;
    /* Adds space on the right for the link */
  }
  .form-control::placeholder {
    color: #6C6C6C;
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
    font-weight: 700;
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
    color: #000;
   padding:60px 0px 30px;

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
    color: #000;
    text-decoration: none;
    margin: 0px 10px;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .signin-link {
    text-align: center;
    margin-top: 20px;
    color: #000;
    font-family: var(--font-family);
    font-size: 14px;
    font-weight: 500;

  }

  .signin-link a {
    color: #0F3DDE;
  }

  .form_control_signup {
    padding-right: 40px;
  }

  .signin_p {
    color: #000;
    font-family: var(--font-family);
    font-size: 16px;
    font-weight: 500;
  }

  .forget_password {
    text-decoration: none;
    position: absolute;
    font-family: var(--font-family);
    top: 15px;
    right: 0px;
    transform: translateY(-50%);
    font-size: 14px;
    color: #0C2A92;
    left: 31%;
    font-weight: 500;
    text-align: right;
  }
  @media(max-width:1500px) {
    .form_control_signup {
      padding-right: 30px;
    }

    .signup_btn {
      width: 100%;
    }

    .or_signup {

      padding-top: 30px;
      padding-right: 0px;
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
      padding: 5px 12px;
      font-size: 10px;
    }
    .signup_img{
      padding:0px;
    }
    .sign_in_page {
      padding: 20px 0px;
    }


    .form_control_signup{
      padding:0px;
    }

    .signin_p {
      text-align: center;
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

 

</style>

<body>
  <?php include('inc/header.php'); ?>

  <section class="sign_in_page">
    <div class="container-xl">
      <div class="row d-flex align-items-center">
        <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-6 col-sm-12 col-12 pt-5">
          <h4 class="signup_h4">Set New Password!</h4>
          <!--<p class="signin_p">Let's get you logged in.</p>-->
          <?php
          $token = $_GET['token'];
          if(isset($_GET['status']) && $_GET['status']=='false'){
              ?>
              <p class="alert alert-danger"><?php echo $_GET['msg']; ?></p>
              <?php
          }
            if(isset($_GET['status']) && $_GET['status']=='true'){
              ?>
              <p class="alert alert-success"><?php echo $_GET['msg']; ?></p>
              <?php
          }
          ?>
          <div class="form_control_signup">
               <!-- Password rules feedback -->
            <ul id="password-rules" style="list-style: none; padding-left: 0; font-size: 0.9em; margin-top: 10px;">
              <li id="rule-length" style="color: red;">✔ 8–16 characters</li>
              <li id="rule-upper" style="color: red;">✔ At least one uppercase letter</li>
              <li id="rule-lower" style="color: red;">✔ At least one lowercase letter</li>
              <li id="rule-number" style="color: red;">✔ At least one number</li>
              <li id="rule-symbol" style="color: red;">✔ At least one special symbol</li>
              <li id="rule-different" style="color: red;">✔ Not same as previous password</li>
            </ul>
            <form class=" pt-3" action="" method='post'>
              <div class="mb-3" style="position: relative;">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                <label class="form-label">Password</label>
                <input type="password" id="new_confirm_pass" class="form-control" name="Pass" placeholder="Enter your Password" required>
                <i class="fa fa-eye  toggle-password" toggle="#new_confirm_pass"></i>
              </div>
              <div class="text-center ">
                <button type="submit" class='signup_btn' disabled id="reset_btn">Reset</button>
              </div>
            </form>

          </div>
         
        </div>

        <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-6 col-sm-12 col-12">
          <img src="assets/08.jpg" alt="" srcset="assets/08.jpg" class="signup_img">
        </div>
      </div>
    </div>
  </section>
  <?php
$query = "SELECT * FROM Users WHERE reset_token='$token' AND reset_token_expiry > NOW()";
$result = $conn->query($query);

$oldPassword = ''; // Initialize variable

if ($result->num_rows > 0) {
    $userData = $result->fetch_assoc();
    $oldPassword = $userData['password']; // Assuming 'password' is the column name
}
?>

<script>
  const passwordInput = document.getElementById("new_confirm_pass");
  const resetBtn = document.getElementById("reset_btn");

  // Simulated old password (replace securely in real use)
  const oldPassword = "<?php echo $oldPassword; ?>";

  // Rule list items
  const rules = {
    length: document.getElementById("rule-length"),
    upper: document.getElementById("rule-upper"),
    lower: document.getElementById("rule-lower"),
    number: document.getElementById("rule-number"),
    symbol: document.getElementById("rule-symbol"),
    different: document.getElementById("rule-different"),
  };

  // Rule check functions
  const checks = {
    length: (pw) => pw.length >= 8 && pw.length <= 16,
    upper: (pw) => /[A-Z]/.test(pw),
    lower: (pw) => /[a-z]/.test(pw),
    number: (pw) => /[0-9]/.test(pw),
    symbol: (pw) => /[!@#\$%\^\&*\)\(+=._-]/.test(pw),
    different: (pw) => pw !== oldPassword,
  };

  passwordInput.addEventListener("keyup", () => {
    const pw = passwordInput.value;
    let allValid = true;

    for (let rule in checks) {
      if (checks[rule](pw)) {
        rules[rule].style.color = "green";
      } else {
        rules[rule].style.color = "red";
        allValid = false;
      }
    }

    // Enable button only if all rules pass
    if (allValid) {
      resetBtn.disabled = false;
      resetBtn.setAttribute("name", "Login_submit_btn");
    } else {
      resetBtn.disabled = true;
      resetBtn.removeAttribute("name");
    }
  });
</script>



<?php

// if (isset($_POST['Login_submit_btn'])) {
//     $token = $conn->real_escape_string($_POST['token']);
//     $newPassword = $_POST['Pass'];

//     $query = "SELECT * FROM Users WHERE reset_token='$token' AND reset_token_expiry > NOW()";
//     $result = $conn->query($query);

//     if ($result->num_rows > 0) {
//         $conn->query("UPDATE Users SET password='$newPassword', reset_token=NULL, reset_token_expiry=NULL WHERE reset_token='$token'");
 
//          echo "<script> window.location='?status=true&msg=Password reset successful.' </script>";
//         // echo "<script> window.location='/user/profile.php?status=true&msg=Password reset successful.' </script>";
        
//     } else {

//           echo "<script> window.location='?status=true&msg=Invalid or expired token.' </script>";
//     }
// }

if (isset($_POST['Login_submit_btn'])) {

    $token = $conn->real_escape_string($_POST['token']);
    $newPassword = $_POST['Pass'];

    $query = "SELECT * FROM Users WHERE reset_token='$token' AND reset_token_expiry > NOW()";
              
    $result = $conn->query($query);

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();
        $userId = $row['id'];

        $conn->query("UPDATE Users SET password='$newPassword', reset_token=NULL, reset_token_expiry=NULL WHERE id='$userId'");

        $_SESSION['user'] = $row;
        // echo "<script>window.location.href='portal/edit-user.php?id=".$userId."&status=true&msg=You are successfully logged in';</script>";
        echo "<script>window.location.href='user/profile.php?status=true&msg=Your password has been reset successfully';</script>";

        exit();

    } else {

        header("Location: ?status=false&msg=Invalid or expired token.");
        exit();
    }
}


?>
  <?php include('inc/footer.php'); ?>
  <?php include('inc/footer_links.php'); ?>

            <script>
//       $(".toggle-password").click(function() {

//   $(this).toggleClass("fa-eye fa-eye-slash");
//   var input = $($(this).attr("toggle"));
//   alert(input);
//   alert(input.attr("type"))
//   if (input.attr("type") == "password") {
//     input.attr("type", "text");
//   } else {
//     input.attr("type", "password");
//   }
// });
  </script>
</body>

</html>