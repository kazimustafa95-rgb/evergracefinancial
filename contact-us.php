<?php
session_start();
// unset($_SESSION['user']); // 💥 Clear fake session just this once
?>
<html>

<head>
        <meta charset="UTF-8">
    <title>Contact Customer Support</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>


    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <?php $admin_page="0"; include('inc/links.php'); ?>


      <style>
        .section-title {
            margin-top: 30px;
            font-weight: bold;
        }
         body {
            background-color: #f9f9f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            max-width: 600px;
            background-color: #FFFBF7;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 85px;
        }
        .avatar { width:80px; height:80px; border-radius:50%; object-fit:cover; }

        .btn-success {
            font-weight: bold;
            padding: 10px;
            border-radius: 8px;
        }

        h4 {
            font-family: 'Georgia', serif;
            font-weight: normal;
            color: #333;
        }
        .Top_heading {
            margin-top: 50px;
        }
        form#contactForm input {
            background: #FDF3E7;
            padding-bottom: 10px;
        }
        form#contactForm textarea {
            background: #FDF3E7;
        }
        #submitbtn {
            color: black;
            background-color: #FDF3E7;
            font-size: 16px;
            border-color: grey;
        }
        .Top_banner_for_inner_pages {
            margin-bottom: 85px;
        }
        .card {
            background-color: #FFFBF7;
            border: none;
        }
        .p-4 {
           padding: 0 !important;
        }
    </style>
</head>

    <body style="background: #FDF3E7;">
        <?php include('inc/header.php'); ?>
          <section class="Top_banner_for_inner_pages">
                <div class="container-xl">
                    <div class="row">
                        <div class="col-12">
                            <!-- <h1>Terms</h1> -->
                            <!--<p>Your security is our top priority. Here's how we ensure your peace of mind.</p>-->
                           <h1><span style="color: white;">Contact</span> Us</h1>
    
                        </div>
                    </div>
                </div>
          </section>
                <div class="col-xxl-12">

                        <div class="container mt-5">
  <div class="card p-4">
     <!--<h1 class="Top_heading">We are here to help!</h1>-->
 <h4 class="mt-3" style="text-align: center; padding-bottom:10px;">We are here to help!</h4>
    <form id="contactForm">
      <?php if (isset($_SESSION['user'])): ?>
<?php
$user = $_SESSION['user'];
$avatar = !empty($user['image']) 
    ? 'user/Images/' . $user['image'] 
    : 'user/Images/profile.png';
?>
<div class="d-flex align-items-center mb-3">
    <img src="<?php echo htmlspecialchars($avatar); ?>" alt="avatar" class="avatar me-3" style="width: 80px; height: 80px; border-radius: 50%;">
    <div>
        <div><strong><?php echo htmlspecialchars($user['fname'] . ' ' . $user['lname']); ?></strong></div>
        <div class="text-muted"><?php echo htmlspecialchars($user['email']); ?></div>
    </div>
</div>



        <!-- Hidden fields so server can know user's id (optional) -->
        <input type="hidden" name="first_name" value="<?php echo $user['fname']; ?>">
        <input type="hidden" name="last_name" value="<?php echo $user['lname']; ?>">
        <input type="hidden" name="phone" value="<?php echo $user['phone']; ?>">
        <input type="hidden" name="user_id" value="<?php echo (int)$_SESSION['user']['id']; ?>">

        <div class="mb-3">
          <label>Message</label>
          <textarea name="reason" class="form-control" rows="5" placeholder="Type your message here..." required></textarea>
        </div>

      <?php else: ?>
        <!-- USER NOT LOGGED IN: show all usual fields -->
        <div class="row mb-3">
          <div class="col-md-6">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" required>
          </div>
        </div>

        <div class="mb-3">
          <label>Email Address</label>
          <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Phone Number</label>
          <input type="text" name="phone" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Message</label>
          <textarea name="reason" class="form-control" rows="5" placeholder="Type your message here..." required></textarea>
        </div>
      <?php endif; ?>

      <div class="d-grid">
        <button type="submit" class="btn btn-success" id="submitbtn">Send Message</button>
      </div>
    </form>

    <div id="responseMsg" class="mt-3"></div>
  </div>
</div>

<script>
$('#contactForm').on('submit', function(e){
  e.preventDefault();
  $.ajax({
    url: 'submit.php',
    method: 'POST',
    data: $(this).serialize(),
    success: function(res){
      $('#responseMsg').html('<div class="alert alert-success">'+res+'</div>');
      $('#contactForm')[0].reset();
    },
    error: function(){
      $('#responseMsg').html('<div class="alert alert-danger">Error submitting form.</div>');
    }
  });
});
</script>

                    
                </div>



                <?php include('inc/footer_top.php'); ?>
                <?php include('inc/footer.php'); ?>
                <?php include('inc/footer_links.php'); ?>
            <?php

    
                        if(isset($_SESSION['user']) && $_SESSION['user']['IsVerify'] == 'No'){
                               ?>
                            <script>
                                $(document).ready(function(){
                                                var email = '<?php echo $_SESSION['user']['email'] ?>';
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
                                })
     
                                    // $(document).ready(function(){
                       
                                    // });
                            </script>
                    <?php
                    }
                    ?>
    </body>

</html>