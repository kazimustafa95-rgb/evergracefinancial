<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Evergrace</title>
        <?php include('inc/links.php') ?>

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
                        <h5 class="text-light"><?php echo $_SESSION['user']['fname']." ".$_SESSION['user']['lname']; ?></h5>
                        <ul class="list-unstyled list-inline mb-0 mt-2">
                            <li class="list-inline-item">
                                <a href="edit-user.php?id=<?php echo $_SESSION['user']['id'] ?>" class=""><i class="mdi mdi-account text-light"></i></a>
                            </li>
          
                            <li class="list-inline-item">
                                <a href="logout.php" class=""><i class="mdi mdi-power text-danger"></i></a>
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Reset Password</a></li>
                        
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
                <style>
                    .toggle-password{
                        position: absolute;
                        bottom:10px;
                        right:20px;
                        cursor: pointer;
                    }
                </style>
                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                      <h1 class="mt-0 header-title bold">Reset Password</h1>
                                    
                                      <?php
                                      // safe flash
                                      if (isset($_GET['status'], $_GET['msg'])) {
                                          $cls = $_GET['status'] === 'true' ? 'text-success' : 'text-danger';
                                          echo '<p class="'.$cls.'">'.htmlspecialchars($_GET['msg'], ENT_QUOTES, 'UTF-8').'</p>';
                                      }
                                      ?>
                                    
                                      <form action="" method="post" autocomplete="off" novalidate>
                                        <div class="row">
                                          <div class="col-12 mb-4" style="position:relative;">
                                            <input type="password" id="current_pass" name="current_pass" class="form-control" placeholder="Current Password" required>
                                              <i class="fa fa-eye  toggle-password" toggle="#current_pass"></i>
                                          </div>
                                          <div class="col-12 mb-2"  style="position:relative;">
                                            <input type="password" id="new_pass" name="new_pass" class="form-control" placeholder="New Password (12–16 chars)" required>
                                              <i class="fa fa-eye  toggle-password" toggle="#new_pass"></i>
                                          </div>
                                    
                                          <!-- live rules -->
                                          <div class="col-12 mb-2">
                                            <ul id="pwRules" class="small" style="list-style:none;padding-left:0;margin:6px 0 0">
                                              <li data-rule="len"   class="bad">12–16 characters</li>
                                              <li data-rule="upper" class="bad">At least 1 uppercase</li>
                                              <li data-rule="lower" class="bad">At least 1 lowercase</li>
                                              <li data-rule="digit" class="bad">At least 1 number</li>
                                              <li data-rule="sym"   class="bad">At least 1 symbol</li>
                                              <li data-rule="neq"   class="bad">New ≠ Current</li>
                                              <li data-rule="match" class="bad">New = Confirm</li>
                                            </ul>
                                          </div>
                                    
                                          <div class="col-12 mb-4"  style="position:relative;">
                                            <input type="password" id="new_confirm_pass" name="new_confirm_pass" class="form-control" placeholder="Confirm Password" required>
                                              <i class="fa fa-eye  toggle-password" toggle="#new_confirm_pass"></i>
                                          </div>
                                          <div class="col-12 mb-4">
                                            <input type="hidden" name="submit" value="1">
                                            <input type="submit" id="submitBtn" class="btn btn-success waves-effect waves-light" value="Update Password" disabled>
                                          </div>
                                        </div>
                                      </form>
                                    
                                      <style>
                                        #pwRules li.ok::before{content:"✔ ";} #pwRules li.ok{color:#198754}
                                        #pwRules li.bad::before{content:"✖ ";} #pwRules li.bad{color:#dc3545}
                                      </style>
                                    
                                      <?php
                                    // ---------- SERVER SIDE (MySQLi, prepared, PLAINTEXT) ----------
                                    if (isset($_POST['submit'])) {
                                        if (!isset($_SESSION['user']['id'])) { echo '<script>location.href="?status=false&msg=Not authenticated";</script>'; exit; }
                                    
                                        $userId  = $_SESSION['user']['id'];
                                        $current = $_POST['current_pass'] ?? '';
                                        $new     = $_POST['new_pass'] ?? '';
                                        $confirm = $_POST['new_confirm_pass'] ?? '';
                                    
                                        // Fetch stored plaintext password
                                        $stmt = mysqli_prepare($conn, "SELECT `password` FROM `Users` WHERE `id` = ? LIMIT 1");
                                        mysqli_stmt_bind_param($stmt, "s", $userId);
                                        mysqli_stmt_execute($stmt);
                                        mysqli_stmt_bind_result($stmt, $stored);
                                        $found = mysqli_stmt_fetch($stmt);
                                        mysqli_stmt_close($stmt);
                                    
                                        if (!$found) { echo '<script>location.href="?status=false&msg=User not found";</script>'; exit; }
                                    
                                        // Verify current (plaintext)
                                        if (!hash_equals((string)$stored, (string)$current)) {
                                            echo '<script>location.href="?status=false&msg=Incorrect Current Password";</script>'; exit;
                                        }
                                    
                                        // Policy checks (runtime JS bhi laga hai, yeh server-side enforce karega)
                                        if (strlen($new) < 12 || strlen($new) > 16) { echo '<script>location.href="?status=false&msg=Password must be 12–16 characters";</script>'; exit; }
                                        if (!preg_match('/[A-Z]/', $new))          { echo '<script>location.href="?status=false&msg=Add at least one uppercase";</script>'; exit; }
                                        if (!preg_match('/[a-z]/', $new))          { echo '<script>location.href="?status=false&msg=Add at least one lowercase";</script>'; exit; }
                                        if (!preg_match('/\d/', $new))             { echo '<script>location.href="?status=false&msg=Add at least one number";</script>'; exit; }
                                        if (!preg_match('/[^A-Za-z0-9]/', $new))   { echo '<script>location.href="?status=false&msg=Add at least one symbol";</script>'; exit; }
                                        if ($new !== $confirm)                     { echo '<script>location.href="?status=false&msg=New passwords did not match";</script>'; exit; }
                                    
                                        // Disallow same as last password (plaintext compare)
                                        if (hash_equals((string)$new, (string)$stored)) {
                                            echo '<script>location.href="?status=false&msg=New password cannot be the same as the last password";</script>'; exit;
                                        }
                                    
                                        // Update plaintext password
                                        $upd = mysqli_prepare($conn, "UPDATE `Users` SET `password` = ? WHERE `id` = ?");
                                        mysqli_stmt_bind_param($upd, "ss", $new, $userId);
                                        mysqli_stmt_execute($upd);
                                        mysqli_stmt_close($upd);
                                    
                                        echo '<script>location.href="?status=true&msg=Your password has been successfully changed!";</script>'; exit;
                                    }
                                    
                                      ?>
                                    
                                      <script>
                                      (function(){
                                        const cur = document.getElementsByName('current_pass')[0];
                                        const neu = document.getElementsByName('new_pass')[0];
                                        const con = document.getElementsByName('new_confirm_pass')[0];
                                        const btn = document.getElementById('submitBtn');
                                    
                                        const rules = {
                                          len:   v => v.length >= 12 && v.length <= 16,
                                          upper: v => /[A-Z]/.test(v),
                                          lower: v => /[a-z]/.test(v),
                                          digit: v => /\d/.test(v),
                                          sym:   v => /[^A-Za-z0-9]/.test(v),
                                          neq:   v => v && v !== cur.value,
                                          match: v => v && v === con.value
                                        };
                                        const li = k => document.querySelector('#pwRules li[data-rule="'+k+'"]');
                                        const set = (el, ok) => { el.classList.toggle('ok', ok); el.classList.toggle('bad', !ok); };
                                    
                                        function validate(){
                                          const v = neu.value;
                                          set(li('len'),   rules.len(v));
                                          set(li('upper'), rules.upper(v));
                                          set(li('lower'), rules.lower(v));
                                          set(li('digit'), rules.digit(v));
                                          set(li('sym'),   rules.sym(v));
                                          set(li('neq'),   rules.neq(v));
                                          set(li('match'), rules.match(v));
                                    
                                          neu.setCustomValidity('');
                                          con.setCustomValidity('');
                                          if      (!rules.len(v))   neu.setCustomValidity('Password must be 12–16 characters.');
                                          else if (!rules.upper(v)) neu.setCustomValidity('Add at least one uppercase.');
                                          else if (!rules.lower(v)) neu.setCustomValidity('Add at least one lowercase.');
                                          else if (!rules.digit(v)) neu.setCustomValidity('Add at least one number.');
                                          else if (!rules.sym(v))   neu.setCustomValidity('Add at least one symbol.');
                                          else if (!rules.neq(v))   neu.setCustomValidity('New password cannot match current.');
                                          if (con.value && !rules.match(v)) con.setCustomValidity('Passwords do not match.');
                                    
                                          const allOk = Object.keys(rules).every(k => rules[k](v));
                                          btn.disabled = !allOk;
                                        }
                                        ['input','blur'].forEach(ev=>{
                                          cur.addEventListener(ev, validate);
                                          neu.addEventListener(ev, validate);
                                          con.addEventListener(ev, validate);
                                        });
                                        btn.disabled = true; validate();
                                      })();
                                      </script>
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
        <?php include('inc/footer_links.php') ?>
        <script>
            $(document).ready(function(){
                $('.reject_btn').on('click',function(e){
                    e.preventDefault();
                    var fundrais_id = $(this).data('fundrais_id');
                    var resion =$('#Reason_'+fundrais_id).val();
                    var type="reject_the_application";
                    if(resion){
                        $.ajax({
                            url:"../inc/functions.php",
                            method:"post",
                            data:{
                                fundrais_id:fundrais_id,
                                resion:resion,
                                type:type
                            },
                            success:function(data){
                               if(data==1){
                                   window.location='';
                               }else{
                                   alert('Something went wrong!');
                                     window.location='';
                               }
                            }
                        })
                    }else{
                        $('#Reason_'+fundrais_id).css('border',"1px solid red")
                    }
                })
            })
        </script>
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