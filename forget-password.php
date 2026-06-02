<?php
session_start();
require_once('db/config.php');

// ====================================================================
// Forgot Password — form processing (runs BEFORE any HTML output)
// Uses server-side header() redirect instead of JS redirect so the
// confirmation message reliably shows after submission.
// ====================================================================
if (isset($_POST['Login_submit_btn'])) {
    $email  = $conn->real_escape_string($_POST['email']);
    $token  = bin2hex(random_bytes(32));
    $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));
    $check  = $conn->query("SELECT * FROM Users WHERE email = '$email'");

    if ($check && $check->num_rows > 0) {
        $conn->query("UPDATE Users SET reset_token='$token', reset_token_expiry='$expiry' WHERE email='$email'");

        $to        = $email;
        $subject   = "EverGrace - Reset Your Password";
        $resetLink = "https://evergracefinancial.com/reset_password.php?token=$token";

        $message = "
        <html><head><meta charset='UTF-8'><title>EverGrace - Reset Your Password</title></head>
        <body style='font-family: Arial, sans-serif; background:#f6f6f6; padding:20px;'>
        <div style='max-width:600px; margin:0 auto; background:#ffffff; border-radius:10px; padding:20px; border:1px solid #eee;'>
            <h2 style='color:#0C2A92; margin-top:0;'>EverGrace &ndash; Reset Your Password</h2>
            <p style='color:#333; font-size:14px;'>We received a request to reset the password for your EverGrace account.</p>
            <p style='text-align:center; margin:25px 0;'>
              <a href='{$resetLink}' style='background:#FACC15; color:#000; padding:12px 18px; text-decoration:none; border-radius:8px; display:inline-block; font-weight:bold;'>Reset Password</a>
            </p>
            <p style='color:#333; font-size:14px;'>If the button doesn&rsquo;t work, copy and paste this link into your browser:<br><a href='{$resetLink}'>{$resetLink}</a></p>
            <p style='color:#666; font-size:12px; margin-top:25px;'>This link will expire in 1 hour. If you didn&rsquo;t request a password reset, you can ignore this email.</p>
            <hr style='border:none; border-top:1px solid #eee; margin:20px 0;'>
            <p style='color:#666; font-size:12px;'>Regards,<br>EverGrace Support<br><a href='https://evergracefinancial.com' style='color:#0C2A92; text-decoration:none;'>evergracefinancial.com</a></p>
        </div></body></html>";

        $headers  = "From: EverGrace Support <support@evergracefinancial.com>\r\n";
        $headers .= "Reply-To: support@evergracefinancial.com\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

        // Suppress any mail() warnings so they don't break the header redirect
        $sent = @mail($to, $subject, $message, $headers);

        if ($sent) {
            header("Location: forget-password.php?status=true&msg=" . urlencode("Reset link sent! Please check your inbox (and spam folder)."));
        } else {
            header("Location: forget-password.php?status=false&msg=" . urlencode("Failed to send reset email. Please try again or contact support."));
        }
        exit;
    } else {
        header("Location: forget-password.php?status=false&msg=" . urlencode("No account found with that email."));
        exit;
    }
}
?>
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
          <h4 class="signup_h4">Forgot Password!</h4>
          <!--<p class="signin_p">Let's get you logged in.</p>-->
          <?php
          if(isset($_GET['status']) && $_GET['status']=='false'){
              ?>
              <div class="alert alert-danger" style="font-size:15px; padding:15px 18px; margin:15px 0; border-radius:8px; border-left:4px solid #b02a37;">
                  <strong>&#9888;</strong> <?php echo htmlspecialchars($_GET['msg']); ?>
              </div>
              <?php
          }
          ?>
           <?php
          if(isset($_GET['status']) && $_GET['status']=='true'){
              ?>
              <div class="alert alert-success" style="font-size:15px; padding:15px 18px; margin:15px 0; border-radius:8px; border-left:4px solid #146c43;">
                  <strong>&#10004;</strong> <?php echo htmlspecialchars($_GET['msg']); ?>
              </div>
              <?php
          }
          ?>
          <div class="form_control_signup">
          <form class=" pt-3" action="" method='post'>
            <div class="mb-3">
              <label for="email" class="form-label">Email address</label>
              <input type="email" class="form-control" name="email" placeholder="Enter your Email" required>
            </div>



            <div class="text-center ">
              <button type="submit" class='signup_btn' name="Login_submit_btn">Verify</button>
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
</body>

</html>