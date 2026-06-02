                <script src="<?php if ($admin_page == "1") {
                                    echo '../';
                                } ?>assets/js/jquery-3.7.1.min.js"></script>

                <script src="<?php if ($admin_page == "1") {
                                    echo '../';
                                } ?>assets/js/bootstrap.min.js"></script>



                <script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>

                <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.2.1/build/js/intlTelInput.min.js"></script>
                
                <script>
                    
                $(window).on('load', function() {
                    
                    setTimeout(function() {
                        $('#Fundraiser_loader_wrapper').hide();
                    }, 2000); // Hide after 2 seconds
                });

                    $(document).ready(function() {
 
                        $('#header_search_wrapper').hide();
                        $('#searchs_header').on('keyup',function(e){
                            e.preventDefault();
                            var val = $(this).val();
                           
                            var type="fundraiser_top_section_search";
                            $.ajax({
                                url:"inc/functions.php",
                                method:"post",
                                data:{
                                    val:val,
                                    type:type
                                },
                                success:function(data){
                                    console.log(data);         if(val==""){
                                      $('#header_search_wrapper').hide();
                                    }else{
                                        
                                            if(data!=0){
                                                   $('#header_search_wrapper').html(data);
                                                    $('#header_search_wrapper').show();
                                            }else{
                                                 $('#header_search_wrapper').html(' <a href="#"><p>Nothing Matched</p></a>');
                                                    $('#header_search_wrapper').show();
                                            }
                                     }
                                   
                                }
                            });
                          
                        });
                        $('#close_button').hide();
                        $('#open_button').click(function(e){
                            $('#open_and_show_wrapper').css('right','0px');
                            $('#close_button').show();
                        })
                        $('#close_button').click(function(e){
                            $('#open_and_show_wrapper').css('right','-300px');
                            $('#close_button').hide();
                        })
                        // Function to close all dropdowns
                        function closeAllDropdowns() {
                            $('#area_dropdown').hide();
                            $('#area_bill_type_dropdown').hide();
                            $('#area_Medical_dropdown').hide();
                            $('#area_Religion_dropdown').hide();
                            $('#area_University_dropdown').hide();
                            $('#area_Interests_dropdown').hide();
                             $('#area_Demographic_dropdown').hide();
                        }

                        // When clicking on any dropdown button, toggle its visibility
                        $('#Select_Demographic_dropdown').on('click', function(e) {
                            e.preventDefault();
                            if ($('#area_Demographic_dropdown').is(':visible')) {
                                $('#area_Demographic_dropdown').hide(); // Close it if already open
                            } else {
                                closeAllDropdowns(); // Close all dropdowns if clicking a new one
                                $('#area_Demographic_dropdown').show(); // Open the specific one
                            }
                        });
                        $('#Select_area_dropdown').on('click', function(e) {
                            e.preventDefault();
                            if ($('#area_dropdown').is(':visible')) {
                                $('#area_dropdown').hide(); // Close it if already open
                            } else {
                                closeAllDropdowns(); // Close all dropdowns if clicking a new one
                                $('#area_dropdown').show(); // Open the specific one
                            }
                        });
                        $('#Select_bill_type_dropdown').on('click', function(e) {
                            e.preventDefault();
                            if ($('#area_bill_type_dropdown').is(':visible')) {
                                $('#area_bill_type_dropdown').hide(); // Close it if already open
                            } else {
                                closeAllDropdowns(); // Close all dropdowns if clicking a new one
                                $('#area_bill_type_dropdown').show(); // Open the specific one
                            }
                        });

                        $('#Select_Medical_dropdown').on('click', function(e) {
                            e.preventDefault();
                            if ($('#area_Medical_dropdown').is(':visible')) {
                                $('#area_Medical_dropdown').hide(); // Close it if already open
                            } else {
                                closeAllDropdowns(); // Close all dropdowns if clicking a new one
                                $('#area_Medical_dropdown').show(); // Open the specific one
                            }
                        });

                        $('#Select_Religion_dropdown').on('click', function(e) {
                            e.preventDefault();
                            if ($('#area_Religion_dropdown').is(':visible')) {
                                $('#area_Religion_dropdown').hide(); // Close it if already open
                            } else {
                                closeAllDropdowns(); // Close all dropdowns if clicking a new one
                                $('#area_Religion_dropdown').show(); // Open the specific one
                            }
                        });

                        $('#Select_University_dropdown').on('click', function(e) {
                            e.preventDefault();
                            if ($('#area_University_dropdown').is(':visible')) {
                                $('#area_University_dropdown').hide(); // Close it if already open
                            } else {
                                closeAllDropdowns(); // Close all dropdowns if clicking a new one
                                $('#area_University_dropdown').show(); // Open the specific one
                            }
                        });

                        $('#Select_Interests_dropdown').on('click', function(e) {
                            e.preventDefault();
                            if ($('#area_Interests_dropdown').is(':visible')) {
                                $('#area_Interests_dropdown').hide(); // Close it if already open
                            } else {
                                closeAllDropdowns(); // Close all dropdowns if clicking a new one
                                $('#area_Interests_dropdown').show(); // Open the specific one
                            }
                        });


                    })
                </script>
                <style>
                    #sign_up_verification_number_receive_modal .otc {
                        position: relative;
                        width: 320px;
                        margin: 0 auto;
                    }

                    #sign_up_verification_number_receive_modal .otc fieldset {
                        border: 0;
                        padding: 0;
                        margin: 0;
                    }

                    #sign_up_verification_number_receive_modal .otc fieldset div {
                        display: flex;
                        align-items: center;
                        justify-content: center
                    }

                    #sign_up_verification_number_receive_modal .otc span {
                        color: #353535;
                        font-family: var(--font-family);
                        font-size: 12px;
                        font-style: normal;
                        font-weight: 400;
                        line-height: normal;
                    }

                    #sign_up_verification_number_receive_modal input[type="number"] {
                        width: 44px;
                        height: 39px;

                        line-height: 1;
                        margin: .1em;
                        padding: 8px 0 4px;
                        font-size: 1.6em;
                        text-align: center;
                        appearance: textfield;
                        -webkit-appearance: textfield;
                        border: 0;
                        color: #073A39;
                        border-radius: 6px;
                        border-radius: 10px;
                        border: 1px solid #D9D9D9;
                    }

                    #sign_up_verification_number_receive_modal input::-webkit-outer-spin-button,
                    #sign_up_verification_number_receive_modal input::-webkit-inner-spin-button {
                        -webkit-appearance: none;
                        margin: 0;
                    }

                    /* 2 groups of 3 items */
                    #sign_up_verification_number_receive_modal input[type="number"]:nth-child(n+4) {
                        order: 2;
                    }

                    #sign_up_verification_number_receive_modal .otc div::before {
                        content: '';
                        height: 2px;
                        width: 12px;
                        margin: 0 .25em;
                        order: 1;
                        background: #fff;
                        border-radius: 2px;
                        opacity: .4;
                    }

                    /* From: https://gist.github.com/ffoodd/000b59f431e3e64e4ce1a24d5bb36034 */
                    .otc label {
                        border: 0 !important;
                        clip: rect(1px, 1px, 1px, 1px) !important;
                        -webkit-clip-path: inset(50%) !important;
                        clip-path: inset(50%) !important;
                        height: 1px !important;
                        margin: -1px !important;
                        overflow: hidden !important;
                        padding: 0 !important;
                        position: absolute !important;
                        width: 1px !important;
                        white-space: nowrap !important;
                    }
                    .toggle-password{
                        position: absolute;
                        right:10px;
                        z-index: 1;
                        top:62%;
                    }
                    .avatar-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(72px,1fr));gap:12px;}
                    .avatar-cell{border:2px solid transparent;border-radius:10px;padding:6px;background:#fff;cursor:pointer;transition:.15s;display:flex;align-items:center;justify-content:center;}
                    .avatar-cell:hover{box-shadow:0 2px 8px rgba(0,0,0,.08)}
                    .avatar-cell.selected{border-color:#0d6efd;background:#eef5ff;}
                    .avatar-cell img{width:100%;height:100%;object-fit:cover;border-radius:8px;}
                </style>
                <?php
                    $signupAvatars = [];
                    if (isset($conn) && $conn instanceof mysqli) {
                        $avaResSignup = $conn->query("SELECT id, file_path, name FROM user_avatars ORDER BY sort_order ASC, id ASC");
                        while ($avaResSignup && $rowAva = $avaResSignup->fetch_assoc()) { $signupAvatars[] = $rowAva; }
                    }
                ?>
                <!-- Modal -->
                <div class="modal fade modal_sign_up_login" id="Sign_Up_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Get Started Now</h5>
                                <button type="button" class="btn-close d-block" data-bs-dismiss="modal" aria-label="Close"></button>

                            </div>
                            <div class="modal-body" id="sign_up_modal_wrapper">
                                <form style="position:relative">
                                    <div class="mb-2">
                                        <label for="Name" class="form-label">Name</label>
                                        <input type="text" class="form-control" id="Name" aria-describedby="Enter your name" placeholder="Enter your name">
                                    </div>
                                    <div class="mb-2">
                                        <label for="lname" class="form-label">Last Name</label>
                                        <input type="text" class="form-control" id="lname" placeholder="Enter your last name">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label" for="email">Email address</label>
                                        <input type="email" class="form-control" id="email" placeholder="Enter your email" autocomplete="off">

                                    </div>
                                    <div class="mb-2"  style="position: relative;">
                                        <label class="form-label" for="Password">Password</label>
                                        <input type="Password" class="form-control" id="Passwordddddd" placeholder="Password" autocomplete="off">
                                        <i class="fa fa-eye  toggle-password" toggle="#Passwordddddd"></i>
                                    </div>
                                    <?php if (count($signupAvatars)): ?>
                                    <div class="mb-3">
                                        <label class="form-label">Choose an avatar</label>
                                        <input type="hidden" id="sign_up_avatar_id" value="">

                                        <div class="avatar-grid" id="signUpAvatarGrid">
                                            <?php foreach ($signupAvatars as $index => $ava): 
                                                $publicUrl = 'portal/' . ltrim($ava['file_path'], '/'); ?>
                                                
                                                <div class="avatar-cell <?= ($index >= 15) ? 'd-none extra-avatar-2' : '' ?>"
                                                    data-id="<?= (int)$ava['id'] ?>" 
                                                    data-src="<?= htmlspecialchars($publicUrl) ?>">
                                                    
                                                    <img src="<?= htmlspecialchars($publicUrl) ?>" 
                                                        alt="<?= htmlspecialchars($ava['name'] ?? 'Avatar') ?>">
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <?php if (count($signupAvatars) > 15): ?>
                                        <div class="text-center mt-2">
                                            <button type="button" id="viewMoreAvatars2" class="btn btn-sm btn-primary">
                                                View More
                                            </button>
                                            <button type="button" id="viewLessAvatars2" class="btn btn-sm btn-secondary d-none">
                                                View Less
                                            </button>
                                        </div>
                                        <?php endif; ?>

                                        <div class="form-text mt-1">Click an avatar to select it. You can change it later.</div>
                                    </div>
                                    <?php endif; ?>
                                    <div class="mb-2 form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1">
                                        <label class="form-check-label" for="exampleCheck1">I agree to the <a href="terms.php" target="_blank">terms & policy</a></label>
                                    </div>
                                    <button type="submit" class="btn_submit_form" id="sign_up_btn_1234">Signup</button>
                                    <p class="text-danger" id="error_message_sign_up_form"></p>
                                </form>
                                <div class="drag_upload_photo_divider_for_sign_up_login_form">
                                    <span class="line"></span> or <span class="line"></span>
                                </div>
                                <?php
                                if ($admin_page == "1") {
                                    include_once "../google/libraries/vendor/autoload.php";
                                }else{
                                    include_once "google/libraries/vendor/autoload.php";
                                }
                                    $google_client = new Google_Client();
                                    $google_client->setClientId('187083867404-dhmn85vfgqq948trnm63ibo05a1dk64f.apps.googleusercontent.com'); //Define your ClientID
                                    $google_client->setClientSecret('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'); //Define your Client Secret Key
                                    $google_client->setRedirectUri('https://evergracefinancial.com/donee.php'); //Define your Redirect Uri
                                    $google_client->addScope('email');
                                    $google_client->addScope('profile');

                                    if(isset($_GET["code"])){

                                        $token = $google_client->fetchAccessTokenWithAuthCode($_GET["code"]);
                                        print_r($token);
                                        if(!isset($token["error"])){
                                            $google_client->setAccessToken($token['access_token']);

                                            $google_service = new Google_Service_Oauth2($google_client);

                                            $data = $google_service->userinfo->get();

                                            $current_datetime = date('Y-m-d H:i:s');

                                            print_r($data);
                                            $email_check_query = "SELECT * FROM `Users` WHERE `email` = '".$data['email']."'";
                                            $result = mysqli_query($conn, $email_check_query);

                                            if(mysqli_num_rows($result) > 0) {
                                                $user=mysqli_fetch_assoc($result);
                                                $code = rand(111111, 999999);
                                                $SQL="UPDATE `Users` SET `fname`='".$data['given_name']."',`lname`='".$data['family_name']."',`email`='".$data['email']."' WHERE id='".$user['id']."'";
                                                mysqli_query($conn,$SQL);
                                                $QQQ="SELECT * FROM Users where email='".$data['email']."'";
                                                $reQQ=mysqli_query($conn,$QQQ);
                                                $rowQQ=mysqli_fetch_assoc($reQQ);
                                                $_SESSION['user'] = $rowQQ;
                                                echo "<script>window.location='?status=true&msg=You are successfully logged in'; </script>";
                                                
                                            } else {
                                                    $Q="SELECT * FROM roles where role_name='User' order by id desc";
                                                    $re=mysqli_query($conn,$Q);
                                                    $row=mysqli_fetch_assoc($re);
                                                    $Qn = "INSERT INTO `Users`(`fname`, `lname`, `email`, `password`, `status`, `Bio`, `verify_code`, `IsVerify`,`role_id` )
                                                    VALUES ('".$data['given_name']."','".$data['family_name']."','".$data['email']."','1','','','','Yes','".$row['id']."')";
                                                    if(mysqli_query($conn, $Qn)) {
                                                        // Insert success, show modal using JavaScript
                                                        // Step 1: Check if email already exists
                                                        $email_check_query = "SELECT * FROM `Users` WHERE `email` = '".$data['email']."' order by `id` desc";
                                                        $result = mysqli_query($conn, $email_check_query);
                                                        $row=mysqli_fetch_assoc($result);

                                                        $_SESSION['user']=$row;
                                                        echo "<script>window.location='?status=true&msg=You are successfully logged in'; </script>";
                                                    }  
                                            }
                                        }
                                    }
                                    
                                    $login_button = '';
                                    if(!isset($_SESSION['user']))
                                    {
                                        $login_button = $google_client->createAuthUrl();
                                    }
                                ?>
                                <div class="other_sign_up_options_wrapper">
                                    <a href="<?= $login_button ?>" target="_blank">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M21.8055 10.0415H21V10H12V14H17.6515C16.827 16.3285 14.6115 18 12 18C8.6865 18 6 15.3135 6 12C6 8.6865 8.6865 6 12 6C13.5295 6 14.921 6.577 15.9805 7.5195L18.809 4.691C17.023 3.0265 14.634 2 12 2C6.4775 2 2 6.4775 2 12C2 17.5225 6.4775 22 12 22C17.5225 22 22 17.5225 22 12C22 11.3295 21.931 10.675 21.8055 10.0415Z" fill="#FFC107" />
                                            <path d="M3.15234 7.3455L6.43784 9.755C7.32684 7.554 9.47984 6 11.9993 6C13.5288 6 14.9203 6.577 15.9798 7.5195L18.8083 4.691C17.0223 3.0265 14.6333 2 11.9993 2C8.15834 2 4.82734 4.1685 3.15234 7.3455Z" fill="#FF3D00" />
                                            <path d="M12.0002 22C14.5832 22 16.9302 21.0115 18.7047 19.404L15.6097 16.785C14.6057 17.5455 13.3577 18 12.0002 18C9.39916 18 7.19066 16.3415 6.35866 14.027L3.09766 16.5395C4.75266 19.778 8.11366 22 12.0002 22Z" fill="#4CAF50" />
                                            <path d="M21.8055 10.0415H21V10H12V14H17.6515C17.2555 15.1185 16.536 16.083 15.608 16.7855L15.6095 16.7845L18.7045 19.4035C18.4855 19.6025 22 17 22 12C22 11.3295 21.931 10.675 21.8055 10.0415Z" fill="#1976D2" />
                                        </svg>
                                        Sign in with Google
                                    </a>
                                    <!-- <a>
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1566_6316)">
                                                <path d="M17.4845 -9.8604e-05C16.1232 0.0917763 14.6663 0.901776 13.7645 1.9949C12.9751 2.95678 12.3132 4.36865 12.5645 5.8349C12.3395 5.76553 12.1351 5.75803 11.8895 5.6699C11.2201 5.43178 10.4551 5.1749 9.50445 5.1749C7.61633 5.1749 5.6832 6.29803 4.46445 8.1749C2.6907 10.9012 3.04695 15.6993 5.73945 19.7999C6.21383 20.5199 6.76695 21.3055 7.44945 21.9299C8.13195 22.5543 8.95695 23.0305 9.92445 23.0399C10.7513 23.0493 11.327 22.7737 11.8445 22.5449C12.362 22.3162 12.8438 22.1137 13.7495 22.1099C13.7551 22.1099 13.7588 22.1099 13.7645 22.1099C14.6663 22.1024 15.1332 22.3012 15.6395 22.5299C16.1457 22.7587 16.7157 23.0474 17.5445 23.0399C18.5307 23.0324 19.3688 22.4924 20.0645 21.8249C20.7601 21.1574 21.332 20.338 21.8045 19.6199C22.4813 18.5887 22.7532 18.0262 23.2745 16.8749C23.3288 16.7549 23.3307 16.6162 23.2782 16.4943C23.2276 16.3724 23.1282 16.2768 23.0045 16.2299C21.2982 15.5849 20.3251 14.0755 20.1845 12.4799C20.0438 10.8843 20.7188 9.24178 22.4195 8.3099C22.5451 8.2424 22.6332 8.12428 22.6632 7.98553C22.6913 7.84678 22.6576 7.70053 22.5695 7.5899C21.3488 6.07303 19.6313 5.1749 17.9495 5.1749C16.877 5.1749 16.0895 5.42803 15.4445 5.6699C15.3376 5.71115 15.2588 5.7074 15.1595 5.7449C15.8138 5.3999 16.3913 4.92178 16.8245 4.3649C17.612 3.35428 18.2195 1.91615 17.9945 0.404901C17.957 0.157401 17.7338 -0.0188486 17.4845 -9.8604e-05ZM16.9745 1.1399C16.9426 2.10928 16.6107 3.05803 16.0595 3.7649C15.482 4.5074 14.5107 5.02115 13.5695 5.1749C13.5863 4.24303 13.9538 3.2774 14.5145 2.5949C15.1032 1.8824 16.0782 1.36865 16.9745 1.1399ZM9.50445 6.1349C9.92445 6.1349 10.8995 6.33553 11.5595 6.5699C12.2195 6.80428 12.9151 7.0799 13.7345 7.0799C14.5351 7.0799 15.1688 6.8024 15.7895 6.5699C16.4101 6.3374 17.0288 6.1349 17.9495 6.1349C19.1513 6.1349 20.4507 6.75928 21.4745 7.8449C19.8357 9.00178 19.0688 10.8055 19.2245 12.5549C19.3801 14.323 20.4451 16.0012 22.1945 16.8749C22.1919 16.8804 22.1894 16.8858 22.187 16.8912C21.8124 17.7071 21.5626 18.2511 21.0095 19.0949C20.5501 19.7943 20.0045 20.5593 19.4045 21.1349C18.8045 21.7105 18.1688 22.0743 17.5295 22.0799C16.9126 22.0855 16.562 21.9018 16.0295 21.6599C15.497 21.418 14.8088 21.1405 13.7495 21.1499C12.692 21.1555 11.9945 21.4218 11.4545 21.6599C10.9145 21.898 10.5601 22.0855 9.93945 22.0799C9.2832 22.0743 8.67383 21.7555 8.09445 21.2249C7.51508 20.6943 6.99195 19.9705 6.53445 19.2749C4.01445 15.4349 3.81195 10.9237 5.25945 8.6999C6.3207 7.06678 9.08445 6.1349 9.50445 6.1349Z" fill="black" />
                                                <path d="M9.50445 6.1349C9.92445 6.1349 10.8995 6.33553 11.5595 6.5699C12.2195 6.80428 12.9151 7.0799 13.7345 7.0799C14.5351 7.0799 15.1688 6.8024 15.7895 6.5699C16.4101 6.3374 17.0288 6.1349 17.9495 6.1349C19.1513 6.1349 20.4507 6.75928 21.4745 7.8449C19.8357 9.00178 19.0688 10.8055 19.2245 12.5549C19.3801 14.323 20.4451 16.0012 22.1945 16.8749L22.187 16.8912C21.8124 17.7071 21.5626 18.2511 21.0095 19.0949C20.5501 19.7943 20.0045 20.5593 19.4045 21.1349C18.8045 21.7105 18.1688 22.0743 17.5295 22.0799C16.9126 22.0855 16.562 21.9018 16.0295 21.6599C15.497 21.418 14.8088 21.1405 13.7495 21.1499C12.692 21.1555 11.9945 21.4218 11.4545 21.6599C10.9145 21.898 10.5601 22.0855 9.93945 22.0799C9.2832 22.0743 8.67383 21.7555 8.09445 21.2249C7.51508 20.6943 6.99195 19.9705 6.53445 19.2749C4.01445 15.4349 3.81195 10.9237 5.25945 8.6999C6.3207 7.06678 9.08445 6.1349 9.50445 6.1349Z" fill="black" />
                                                <path d="M16.9745 1.1399C16.9426 2.10928 16.6107 3.05803 16.0595 3.7649C15.482 4.5074 14.5107 5.02115 13.5695 5.1749C13.5863 4.24303 13.9538 3.2774 14.5145 2.5949C15.1032 1.8824 16.0782 1.36865 16.9745 1.1399Z" fill="black" />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1566_6316">
                                                    <rect width="24" height="24" fill="white" />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                        Sign in with Apple
                                    </a> -->


                                </div>
                                <p>Have an account? <a href="#" id="log_in_modal_open_btn">Sign In</a></p>
                            </div>
                            <div class="modal-body" id="log_in_modal_wrapper">
                                <form style="position:relative">

                                    <div class="mb-3">
                                        <label class="form-label" for="email">Email address</label>
                                        <input type="email" class="form-control" name="login_modal_email_field" id="login_modal_email_field" placeholder="Enter your email" autocomplete="off">

                                    </div>
                                    <div class="mb-3"  style="position: relative;">
                                        <label class="form-label" for="Password">Password</label>
                                        <input type="Password" class="form-control" name="login_modal_password_field" id="login_modal_password_field" placeholder="Password" autocomplete="off">
                                        <i class="fa fa-eye  toggle-password" toggle="#login_modal_password_field"></i>
                                    </div>

                                    <div class="mb-3"  style="text-align: center;">
                                        <a href="forget-password.php" style="color: #fd0d0d;" target="_blank" class="forget_password">Forgot Password</a>
                                    </div>

                                    <button type="submit" class=" btn_submit_form" id="donnee_login_modal_button">Login</button>
                                   <p class="text-danger" id="error_message_login_up_form"></p>
                                </form>
                                <div class="drag_upload_photo_divider_for_sign_up_login_form">
                                    <span class="line"></span> or <span class="line"></span>
                                </div>
                                
                                <div class="other_sign_up_options_wrapper">
                                    <a href="<?= $login_button ?>" target="_blank">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M21.8055 10.0415H21V10H12V14H17.6515C16.827 16.3285 14.6115 18 12 18C8.6865 18 6 15.3135 6 12C6 8.6865 8.6865 6 12 6C13.5295 6 14.921 6.577 15.9805 7.5195L18.809 4.691C17.023 3.0265 14.634 2 12 2C6.4775 2 2 6.4775 2 12C2 17.5225 6.4775 22 12 22C17.5225 22 22 17.5225 22 12C22 11.3295 21.931 10.675 21.8055 10.0415Z" fill="#FFC107" />
                                            <path d="M3.15234 7.3455L6.43784 9.755C7.32684 7.554 9.47984 6 11.9993 6C13.5288 6 14.9203 6.577 15.9798 7.5195L18.8083 4.691C17.0223 3.0265 14.6333 2 11.9993 2C8.15834 2 4.82734 4.1685 3.15234 7.3455Z" fill="#FF3D00" />
                                            <path d="M12.0002 22C14.5832 22 16.9302 21.0115 18.7047 19.404L15.6097 16.785C14.6057 17.5455 13.3577 18 12.0002 18C9.39916 18 7.19066 16.3415 6.35866 14.027L3.09766 16.5395C4.75266 19.778 8.11366 22 12.0002 22Z" fill="#4CAF50" />
                                            <path d="M21.8055 10.0415H21V10H12V14H17.6515C17.2555 15.1185 16.536 16.083 15.608 16.7855L15.6095 16.7845L18.7045 19.4035C18.4855 19.6025 22 17 22 12C22 11.3295 21.931 10.675 21.8055 10.0415Z" fill="#1976D2" />
                                        </svg>
                                        Log in with Google
                                    </a>
                                    <!-- <a>
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1566_6316)">
                                                <path d="M17.4845 -9.8604e-05C16.1232 0.0917763 14.6663 0.901776 13.7645 1.9949C12.9751 2.95678 12.3132 4.36865 12.5645 5.8349C12.3395 5.76553 12.1351 5.75803 11.8895 5.6699C11.2201 5.43178 10.4551 5.1749 9.50445 5.1749C7.61633 5.1749 5.6832 6.29803 4.46445 8.1749C2.6907 10.9012 3.04695 15.6993 5.73945 19.7999C6.21383 20.5199 6.76695 21.3055 7.44945 21.9299C8.13195 22.5543 8.95695 23.0305 9.92445 23.0399C10.7513 23.0493 11.327 22.7737 11.8445 22.5449C12.362 22.3162 12.8438 22.1137 13.7495 22.1099C13.7551 22.1099 13.7588 22.1099 13.7645 22.1099C14.6663 22.1024 15.1332 22.3012 15.6395 22.5299C16.1457 22.7587 16.7157 23.0474 17.5445 23.0399C18.5307 23.0324 19.3688 22.4924 20.0645 21.8249C20.7601 21.1574 21.332 20.338 21.8045 19.6199C22.4813 18.5887 22.7532 18.0262 23.2745 16.8749C23.3288 16.7549 23.3307 16.6162 23.2782 16.4943C23.2276 16.3724 23.1282 16.2768 23.0045 16.2299C21.2982 15.5849 20.3251 14.0755 20.1845 12.4799C20.0438 10.8843 20.7188 9.24178 22.4195 8.3099C22.5451 8.2424 22.6332 8.12428 22.6632 7.98553C22.6913 7.84678 22.6576 7.70053 22.5695 7.5899C21.3488 6.07303 19.6313 5.1749 17.9495 5.1749C16.877 5.1749 16.0895 5.42803 15.4445 5.6699C15.3376 5.71115 15.2588 5.7074 15.1595 5.7449C15.8138 5.3999 16.3913 4.92178 16.8245 4.3649C17.612 3.35428 18.2195 1.91615 17.9945 0.404901C17.957 0.157401 17.7338 -0.0188486 17.4845 -9.8604e-05ZM16.9745 1.1399C16.9426 2.10928 16.6107 3.05803 16.0595 3.7649C15.482 4.5074 14.5107 5.02115 13.5695 5.1749C13.5863 4.24303 13.9538 3.2774 14.5145 2.5949C15.1032 1.8824 16.0782 1.36865 16.9745 1.1399ZM9.50445 6.1349C9.92445 6.1349 10.8995 6.33553 11.5595 6.5699C12.2195 6.80428 12.9151 7.0799 13.7345 7.0799C14.5351 7.0799 15.1688 6.8024 15.7895 6.5699C16.4101 6.3374 17.0288 6.1349 17.9495 6.1349C19.1513 6.1349 20.4507 6.75928 21.4745 7.8449C19.8357 9.00178 19.0688 10.8055 19.2245 12.5549C19.3801 14.323 20.4451 16.0012 22.1945 16.8749C22.1919 16.8804 22.1894 16.8858 22.187 16.8912C21.8124 17.7071 21.5626 18.2511 21.0095 19.0949C20.5501 19.7943 20.0045 20.5593 19.4045 21.1349C18.8045 21.7105 18.1688 22.0743 17.5295 22.0799C16.9126 22.0855 16.562 21.9018 16.0295 21.6599C15.497 21.418 14.8088 21.1405 13.7495 21.1499C12.692 21.1555 11.9945 21.4218 11.4545 21.6599C10.9145 21.898 10.5601 22.0855 9.93945 22.0799C9.2832 22.0743 8.67383 21.7555 8.09445 21.2249C7.51508 20.6943 6.99195 19.9705 6.53445 19.2749C4.01445 15.4349 3.81195 10.9237 5.25945 8.6999C6.3207 7.06678 9.08445 6.1349 9.50445 6.1349Z" fill="black" />
                                                <path d="M9.50445 6.1349C9.92445 6.1349 10.8995 6.33553 11.5595 6.5699C12.2195 6.80428 12.9151 7.0799 13.7345 7.0799C14.5351 7.0799 15.1688 6.8024 15.7895 6.5699C16.4101 6.3374 17.0288 6.1349 17.9495 6.1349C19.1513 6.1349 20.4507 6.75928 21.4745 7.8449C19.8357 9.00178 19.0688 10.8055 19.2245 12.5549C19.3801 14.323 20.4451 16.0012 22.1945 16.8749L22.187 16.8912C21.8124 17.7071 21.5626 18.2511 21.0095 19.0949C20.5501 19.7943 20.0045 20.5593 19.4045 21.1349C18.8045 21.7105 18.1688 22.0743 17.5295 22.0799C16.9126 22.0855 16.562 21.9018 16.0295 21.6599C15.497 21.418 14.8088 21.1405 13.7495 21.1499C12.692 21.1555 11.9945 21.4218 11.4545 21.6599C10.9145 21.898 10.5601 22.0855 9.93945 22.0799C9.2832 22.0743 8.67383 21.7555 8.09445 21.2249C7.51508 20.6943 6.99195 19.9705 6.53445 19.2749C4.01445 15.4349 3.81195 10.9237 5.25945 8.6999C6.3207 7.06678 9.08445 6.1349 9.50445 6.1349Z" fill="black" />
                                                <path d="M16.9745 1.1399C16.9426 2.10928 16.6107 3.05803 16.0595 3.7649C15.482 4.5074 14.5107 5.02115 13.5695 5.1749C13.5863 4.24303 13.9538 3.2774 14.5145 2.5949C15.1032 1.8824 16.0782 1.36865 16.9745 1.1399Z" fill="black" />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1566_6316">
                                                    <rect width="24" height="24" fill="white" />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                        Log in with Apple
                                    </a> -->


                                </div>
                                <p>Don't have account? <a href="#" id="sign_in_modal_open_btn">Sign Up</a></p>
                            </div>

                            <div class="modal-body" id="sign_up_verification_number_modal">
                                <p class="text-start mt-0 p-0">To keep your account secure, we will send a unique code to your phone number to verify your identity.</p>
                                <form style="position:relative">

                                    <div class="mb-3">

                                    <input type="tel" class="form-control w-100" style="display:none;" id="phone" placeholder="Enter your phone" autocomplete="off">
                                    <input type="text"  hidden class="form-control w-100" id="email_address" value="<?php echo $_SESSION['user']['email'] ?>">
                                    <input type="email" id='emaillll'  class="form-control w-100" readonly="" name="email" value="<?php echo $_SESSION['user']['email'] ?>">
                                    </div>

                                    <div class="mb-3 form-check p-0">

                                        <div id="emailHelp" class="form-text mb-3">How should we send the code?</div>
                                               <input type="radio" name='v_type' value="email" checked id="exampleCheck3">
                                        <label class="form-check-label" for="exampleCheck3">Email Address</label>
                                        <input type="radio" name='v_type' value="Text massage" id="exampleCheck1">
                                        <label class="form-check-label" for="exampleCheck1">Text massage</label>

                                        <input type="radio" name='v_type' value="Voice call" id="exampleCheck12">
                                        <label class="form-check-label" for="exampleCheck12">Voice call</label>
                                        <div id="emailHelp" class="form-text mt-3">By continuing, you agree to the EverGrace Terms of Service and acknowledge the Privacy Notice.</div>
                                    </div>

                                    <button type="submit" class=" btn_submit_form" id="sign_up_verification_number_send_code_btn">Send code</button>

                                </form>
                            </div>

                            <div class="modal-body" id="sign_up_verification_number_receive_modal">
                                
                                <p class="text-start mt-0 p-0">Your safety is our top priority. Please enter the code we sent to your phone number <span id="maskedPhone_num">+165***49302</span>.</p>
                                <form style="position:relative">

                                    <div class="mb-3">

                                        <fieldset>
                                            <!--<span>Not the right number? Change Number</span>-->
                                            <div class="number_verification_field_wrapper">
                                                <input type="number" pattern="[0-9]*" value="" inputtype="numeric"  autocomplete="one-time-code" id="otc-1" required>

                                                <!-- Autocomplete not to put on other input -->
                                                <input type="number" pattern="[0-9]*" min="0" max="9" maxlength="1"  value="" inputtype="numeric" id="otc-2" class="input_type-number" required>
                                                <input type="number" pattern="[0-9]*" min="0" max="9" maxlength="1"  value="" inputtype="numeric" id="otc-3"  class="input_type-number"  required>
                                                <input type="number" pattern="[0-9]*" min="0" max="9" maxlength="1"  value="" inputtype="numeric" id="otc-4"  class="input_type-number" required>
                                                <input type="number" pattern="[0-9]*" min="0" max="9" maxlength="1"  value="" inputtype="numeric" id="otc-5" class="input_type-number" required>
                                                <input type="number" pattern="[0-9]*" min="0" max="9" maxlength="1"  value="" inputtype="numeric" id="otc-6" class="input_type-number" required>
                                                <div class="danger_text-fillout">Please fill out........</div>
                                            </div>
                                        </fieldset>

                                    </div>

                                    <div class="mb-3 form-check p-0">

                                        <!--<div id="emailHelp" class="form-text mb-3">This code will expire in 10 minutes.</div>-->

                                        <div class="resend_or_delivery_method_change">
                                            <a href="#" id="resend_code">Resend code</a> Or <a href="#" id="cahnge_delivery_method">Change delivery method</a>
                                        </div>
                                    </div>

                                    <button type="submit" class=" btn_submit_form" id="sign_up_verification_code_verify_btn">Verify</button>

                                </form>

                            </div>
                        </div>
                    </div>
                </div>    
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
                    
                    $('#Sign_Up_modal').on('show.bs.modal', function () {
                        $('.circle').css('z-index', '-1');
                    });
                    
                    $('#Sign_Up_modal').on('hidden.bs.modal', function () {
                        $('.circle').css('z-index', '9999');
                    });

                    const viewMoreBtn2 = document.getElementById('viewMoreAvatars2');
                    const viewLessBtn2 = document.getElementById('viewLessAvatars2');
                    const extraAvatars2 = document.querySelectorAll('.extra-avatar-2');

                    viewMoreBtn2?.addEventListener('click', function () {
                        extraAvatars2.forEach(el => el.classList.remove('d-none'));
                        viewMoreBtn2.classList.add('d-none');
                        viewLessBtn2.classList.remove('d-none');
                    });

                    viewLessBtn2?.addEventListener('click', function () {
                        extraAvatars2.forEach(el => el.classList.add('d-none'));
                        viewLessBtn2.classList.add('d-none');
                        viewMoreBtn2.classList.remove('d-none');

                        document.getElementById('signUpAvatarGrid').scrollTop = 0;
                    });

                </script>
                <script>
                    
                    document.addEventListener('DOMContentLoaded', function() {
                        // // Select the phone input element
                        // const input = document.querySelector("#phone");
                    
                        // // Check if the phone input element exists
                        // if (input !== null) {
                        //     window.intlTelInput(input, {
                        //         loadUtils: () => import("https://cdn.jsdelivr.net/npm/intl-tel-input@25.2.1/build/js/utils.js"),
                        //     });
                        // } else {
                        //     console.log("Phone input element not found.");
                        // }
                    
                    
                    });
                    $(document).ready(function() {
                        
                        $('#sign_up_modal_wrapper').show();
                        $('#log_in_modal_wrapper').hide();
                        $('#sign_up_verification_number_modal').hide();
                        $('#sign_up_verification_number_receive_modal').hide();
                        //   $('.show_modal_for_sign_up_login').on('click', function(e) {
                        //     e.preventDefault();
                        //     var Total_bill_amount = $('#Total_bill_amount').val();
                        //     var target_amount = $('#target_amount').val();
                        //     if (!Total_bill_amount) {
                        //         $('#Total_bill_amount_wrapper').css('border', '1px solid red');
                        //     } else {
                        //         if (!target_amount) {
                        //             $('#target_amount_wrapper').css('border', '1px solid red')
                        //         } else {
                        //               <?php 
                                    
                        //             if(!isset($_SESSION['user'])){
                        //                 ?>
                                        
                        //                  $('#Sign_Up_modal').modal('show');
                        //                  $('.modal-backdrop').show();
                        //                 <?php
                        //             }else{
                        //                 ?>
                        //                 $('#Step_3_section').hide();
                        //                 $('#Step_4_section').show();
                        //                 <?php
                        //             }
                        //             ?>
                                   
                        //         }
            
            
                        //     }
            
                        // })
                        $('#log_in_modal_open_btn').on('click', function(e) {
                            e.preventDefault();
                        $('#sign_up_modal_wrapper').hide();
                        $('#log_in_modal_wrapper').show();
                    })
                    $('#sign_in_modal_open_btn').on('click', function(e) {
                        e.preventDefault();
                        $('#sign_up_modal_wrapper').show();
                        $('#log_in_modal_wrapper').hide();
                    })
                    const signUpAvatarGrid = document.getElementById('signUpAvatarGrid');
                    if (signUpAvatarGrid) {
                        signUpAvatarGrid.addEventListener('click', function(e){
                            const cell = e.target.closest('.avatar-cell');
                            if (!cell) return;
                            signUpAvatarGrid.querySelectorAll('.avatar-cell.selected').forEach(el => el.classList.remove('selected'));
                            cell.classList.add('selected');
                            const hidden = document.getElementById('sign_up_avatar_id');
                            if (hidden) hidden.value = cell.dataset.id || '';
                        });
                    }
                    $('#sign_up_btn_1234').click(function(e) {
                        e.preventDefault(); // Prevent form submission
        
                        // Remove previous red borders
                        $('.form-control').css('border', '1px solid #ccc');
        
                        let isValid = true;
        
                        // Check if the "Name" field is empty
                        if ($('#Name').val() === '') {
                            $('#Name').css('border', '2px solid red');
                            isValid = false;
                        }else{
                            isValid = true;
                        }
        
                        // Check if the "Last Name" field is empty
                        if ($('#lname').val() === '') {
                            $('#lname').css('border', '2px solid red');
                            isValid = false;
                        }else{
                            isValid = true;
                        }
        
                        // Check if the "Email" field is empty
                        if ($('#email').val() === '') {
                            $('#email').css('border', '2px solid red');
                            isValid = false;
                        }else{
                            isValid = true;
                        }
        
                        // Check if the "Password" field is empty
                        if ($('#Password').val() === '') {
                            $('#Password').css('border', '2px solid red');
                            isValid = false;
                        }else{
                            isValid = true;
                        }
        
                        // Check if the checkbox is checked
                        if (!$('#exampleCheck1').is(':checked')) {
                            alert('Please agree to the terms and policy.');
                            isValid = false;
                        }else{
                            isValid = true;
                        }
                      
                        // If form is valid, show modal and hide signup form
                        if (isValid) {
                            // $('#Fundraiser_loader_wrapper').show();
                            var type = "signup_donee_modal"; 
                            var fname = $('#Name').val();
                            var lname = $('#lname').val();
                            var email = $('#email').val();
                            var password = $('#Password').val();
                            var avatar_id = $('#sign_up_avatar_id').val();
                            $.ajax({
                                url:"inc/functions.php",
                                method:"POST",
                                data:{
                                    type:type,
                                    fname:fname,
                                    lname:lname,
                                    email:email,
                                    password:password,
                                    avatar_id:avatar_id
                                },
                                success:function(response){
                                      
                                                $('#emaillll').val(email);
                                                $('#email_address').val(email);
                                                     var maskedemail = email.replace(/^(.)(.*)(@.*)$/, function(match, p1, p2, p3) {
                                                    return p1 + '****' + '@***' + p3.slice(p3.lastIndexOf('.'));
                                                });
                                                
                                                $('#maskedPhone_num').html(maskedemail);
                                                $('')
                                    if(response=='2'){
                                        $('#exampleModalLabel').html('Phone verification');
                                        $('#sign_up_verification_number_modal').show();
                                        $('#sign_up_modal_wrapper').hide();
                                           
                                    }
                                    if(response=='1'){
                                        $('#error_message_sign_up_form').html('Email is already registered. Please login.');
                                           $('#error_message_sign_up_form').show();
                                    }
                                   
                                }
                            })
                            
                      
                        } else {
                            // alert('Please fill out all fields.');
                        }
                    });
            
                    let iti; // Keep a reference to the intlTelInput instance
                    
                    $("input[name='v_type']").on('change', function (e) {
                        e.preventDefault();
                    
                        let selectedValue = $("input[name='v_type']:checked").val();
                    
                        if (selectedValue !== 'email') {
                            $('#phone').show();
                            $('#emaillll').hide();
                    
                            const input = document.querySelector("#phone");
                    
                            // Initialize only if not already initialized
                            if (input && !input.classList.contains("iti__initialized")) {
                                iti = window.intlTelInput(input, {
                                    utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@25.2.1/build/js/utils.js"
                                });
                            }
                        } else {
                            $('#phone').hide();
                            $('#emaillll').show();
                    
                            // Destroy intlTelInput instance if exists
                            if (iti) {
                                iti.destroy();
                                iti = null;
                            }
                        }
                    
                        // alert(selectedValue);
                    });

                    $('#sign_up_verification_number_send_code_btn').click(function(e) {
                        e.preventDefault(); // Prevent form submission
                       $('#Fundraiser_loader_wrapper').show();
                        // Remove previous red borders  `
                        $('.form-control').css('border', '1px solid #ccc');

                        let isValid = true;
                        checkedtype=$("input[name='v_type']:checked").val();
                        if(checkedtype=='email'){
                  
                       
                        }else{
                            // Validate phone number using intl-tel-input
                        if (!$("#phone").val()) {
                            $('#phone').css('border', '2px solid red');
                            isValid = false;
                        }
                        }
                        

                        // Validate if a radio button is selected
                        if (!$("input[name='v_type']:checked").length) {
                            alert('Please select a verification method (Text message or Voice call).');
                            isValid = false;
                        }

                        // If form is valid, show verification modal and hide the current modal
                        if (isValid) {
                            if(checkedtype!='email'){
                                    var country_code = $('.iti__selected-country').attr('title'); // Get the country code
                                    var phone = $("#phone").val(); // Get the phone number
                                    
                                    // Remove any spaces from the phone number
                                    var cleanPhone = phone.replace(/\s+/g, '');
                                    
                                    // Combine country code with cleaned phone number
                                    var newphone = country_code + cleanPhone; 
                                    
                                    // Mask the middle numbers, keeping the first 3 and last 2 digits intact
                                    var maskedPhone = newphone.replace(/(\d{3})\d+(\d{2})$/, '$1*******$2');
    
    
    
                                    $('#maskedPhone_num').html(maskedPhone);
                                    $('#resend_code').attr('data-verifytype','sms');
                                      $('#resend_code').attr('data-phone',phone);
                                          $('#resend_code').attr('data-country',country_code);
                                    var v_type=$("input[name='v_type']:checked").val();
                                    var type="send_otp_code";
                                    var country_code=$('.iti__selected-country').attr('title');
                                    
                                    $.ajax({
                                        url:"inc/functions.php",
                                        method:"post",
                                        data:{phone:phone,v_type:v_type,type:type,country_code:country_code},
                                        success:function(data){
                                            console.log(data.status);
                                            if(data=='1'){
                                                   $('#exampleModalLabel').html('Verify this device');
                                                    $('#sign_up_verification_number_modal').hide();
                                                    $('#sign_up_verification_number_receive_modal').show();
                                                     $('#Fundraiser_loader_wrapper').hide();
                                            } else if ($.trim(data).startsWith('error|')) {
                                                $('#Fundraiser_loader_wrapper').hide();
                                                alert($.trim(data).replace('error|', ''));
                                            }
                                          
                                        }
                                    })
                            }else{
                              var v_type=$("input[name='v_type']:checked").val();
                                    var type="send_otp_code";
                                     var email = $('#email_address').val();

                                    // Masking: first letter + ****@***.com
                                    var maskedemail = email.replace(/^(.)(.*)(@.*)$/, function(match, p1, p2, p3) {
                                        return p1 + '****' + '@***' + p3.slice(p3.lastIndexOf('.'));
                                    });
                                        $('#resend_code').attr('data-verifytype','email');
                                      $('#resend_code').attr('data-email',email);
                                    $('#maskedPhone_num').html(maskedemail);
                                     $('#maskedPhone_num').attr('data-verifytype','email');
                                    $.ajax({
                                        url:"inc/functions.php",
                                        method:"post",
                                        data:{v_type:v_type,type:type,email:email},
                                        success:function(data){
                                         
                                            if(data=='1'){
                                                   $('#exampleModalLabel').html('Verify this device');
                                                    $('#sign_up_verification_number_modal').hide();
                                                    $('#sign_up_verification_number_receive_modal').show();
                                                     $('#Fundraiser_loader_wrapper').hide();
                                            }
                                          
                                        }
                                    })
                            }
                          
                            
                            
                        } else {
                            // alert('Please fill out all fields correctly.');
                        }
                    });

                    $(document).ready(function() {
                        $('#error_message_login_up_form').hide();
                        $('#sign_up_verification_code_verify_btn').click(function(e) {
                            e.preventDefault(); // Prevent form submission

                            // Remove previous borders (reset all fields)
                            // $('input[type="number"]').css('border', '1px solid #ccc');

                            let isValid = true;

                            // Check each field by ID
                            if ($('#otc-1').val() === '') {
                                $('#otc-1').css('border', '2px solid red');
                                isValid = false;
                            }

                            if ($('#otc-2').val() === '') {
                                $('otc-2').css('border', '2px solid red');
                                isValid = false;
                            }

                            if ($('#otc-3').val() === '') {
                                $('#otc-3').css('border', '2px solid red');
                                isValid = false;
                            }

                            if ($('#otc-4').val() === '') {
                                $('#otc-4').css('border', '2px solid red');
                                isValid = false;
                            }

                            if ($('#otc-5').val() === '') {
                                $('#otc-5').css('border', '2px solid red');
                                isValid = false;
                            }

                            if ($('#otc-6').val() === '') {
                                $('#otc-6').css('border', '2px solid red');
                                isValid = false;
                            }

                            // If any field is empty, stop further validation
                            if (!isValid) {
                                return;
                            }

                            // Combine the values of all fields into a 6-digit code
                            let code = $('#otc-1').val() + $('#otc-2').val() + $('#otc-3').val() + $('#otc-4').val() + $('#otc-5').val() + $('#otc-6').val();
                              var type="verify_verification_code";
                               var country_code=$('.iti__selected-country').attr('title');
                              var phone=$("#phone").val();
                            $.ajax({
                                url:"inc/functions.php",
                                method:"post",
                                data:{code:code,type:type,phone:phone,country_code:country_code},
                                success:function(data){
                                console.log(data);
                                    if(data==code){
                                                // If the code matches, change the borders to green for each field
                                                $('#otc-1').css('border', '2px solid green');
                                                $('#otc-2').css('border', '2px solid green');
                                                $('#otc-3').css('border', '2px solid green');
                                                $('#otc-4').css('border', '2px solid green');
                                                $('#otc-5').css('border', '2px solid green');
                                                $('#otc-6').css('border', '2px solid green');
            
                                                // Hide the current modal
                                                $('#Sign_Up_modal').modal('hide');
            
                                                var state = $('#State').val();
                                                var Zipcode = $('#Zipcode').val();
                                                var selectedCategory = $('input[name="category"]:checked').val();
                                                var selectedItemsArray = [];
                                                var selectedItems = $('input[name="' + selectedCategory + '[]"]:checked');

                                                selectedItems.each(function (i, e) {
                                                    selectedItemsArray.push($(e).val());
                                                });
                                                localStorage.setItem('selectedItems', JSON.stringify(selectedItemsArray));
                                                localStorage.setItem('selectedCategory', selectedCategory);
                                                localStorage.setItem('State', state);
                                                localStorage.setItem('Zipcode', Zipcode);

                                                // Show the next modal after 1 second
                                                // setTimeout(function() {
                                                    $('#sign_up_verification_number_receive_modal').hide();
                                                    $('#sign_up_modal_wrapper').show();
                                                // }, 1000);

                                                $('#Step_3_section').hide();
                                                $('#Step_4_section').show();
                                                
                                                var checkCategoryList = localStorage.getItem('selectedItems');
                                                if(checkCategoryList && checkCategoryList.length > 0){
                                                    localStorage.setItem('needToApplyCategories', 'true');
                                                }
                                                
                                                location.reload();

                                                // Remove the backdrop (this is optional depending on your modal implementation)
                                                $('.modal-backdrop').removeClass('show');
                                                $('.modal-backdrop').hide();
                                                
                                                <?php
                                                //   if (isset($_GET['type'])) {
                                                //         echo "
                                                //             const query = localStorage.getItem('Query');
                                                //             if(query) {
                                                //                 window.location = query;
                                                //             }
                                                //        ";
                                                //     } else {
                                                //         echo "
                                                //            window.location='?status=true&msg=You are successfully logged in';
                                                //         ";
                                                //     }
                                                    ?>
                                                // window.location="";
                                    }else{
                                                $('#otc-1').css('border', '2px solid red');
                                                $('#otc-2').css('border', '2px solid red');
                                                $('#otc-3').css('border', '2px solid red');
                                                $('#otc-4').css('border', '2px solid red');
                                                $('#otc-5').css('border', '2px solid red');
                                                $('#otc-6').css('border', '2px solid red');
                                    }
                                  
                                }
                            })
                           
                        });
                        
                        $(window).on('load', function () {
                            $('#Fundraiser_loader_wrapper').fadeOut();
                        });

                        $(window).on('beforeunload', function () {
                            $('#Fundraiser_loader_wrapper').show();
                        });
                        
                        $('#donnee_login_modal_button').on('click',function(e){ 
                            e.preventDefault();
                            $('#Fundraiser_loader_wrapper').show();
                            var type = "popup_login_form";
                             var login_modal_email_field = $('#login_modal_email_field').val();
                              var login_modal_password_field = $('#login_modal_password_field').val();
                                $.ajax({
                                  url:"inc/functions.php",
                                  method:"POST",
                                  data:{
                                      email:login_modal_email_field,
                                      Pass:login_modal_password_field,
                                      type:type
                                  },
                                  success:function(response){
                                    email = login_modal_email_field;
                                    $('#emaillll').val(email);
                                       $('#email_address').val(email);
                                    // Masking: first letter + ****@***.com
                                    var maskedemail = email.replace(/^(.)(.*)(@.*)$/, function(match, p1, p2, p3) {
                                        return p1 + '****' + '@***' + p3.slice(p3.lastIndexOf('.'));
                                    });
                                    
                                    var state = $('#State').val();
                                    var Zipcode = $('#Zipcode').val();
                                    var selectedCategory = $('input[name="category"]:checked').val();
                                    var selectedItemsArray = [];
                                    var selectedItems = $('input[name="' + selectedCategory + '[]"]:checked');

                                    selectedItems.each(function (i, e) {
                                        selectedItemsArray.push($(e).val());
                                    });
                                    localStorage.setItem('selectedItems', JSON.stringify(selectedItemsArray));
                                    localStorage.setItem('selectedCategory', selectedCategory);
                                    localStorage.setItem('State', state);
                                    localStorage.setItem('Zipcode', Zipcode);
                                    
                                    $('#maskedPhone_num').html(maskedemail);
                                    if(response=='2'){
                                        
                                        $('#Sign_Up_modal').modal('hide');
                                        $('.modal-backdrop').hide();   
                                        $('#sign_up_modal_wrapper').hide();
                                        $('#log_in_modal_wrapper').hide();
                                        $('#sign_up_verification_number_modal').hide();
                                        $('#sign_up_verification_number_receive_modal').hide();
                                        $('#Step_3_section').hide();
                                        $('#Step_4_section').show();
                                        
                                        var checkCategoryList = localStorage.getItem('selectedItems');
                                        if(checkCategoryList && checkCategoryList.length > 0){
                                            localStorage.setItem('needToApplyCategories', 'true');
                                        }
                                        
                                        location.reload();
                                    }
                                    if(response=='1'){
                                        $('#Fundraiser_loader_wrapper').hide();
                                        $('#sign_up_modal_wrapper').hide();
                                        $('#log_in_modal_wrapper').hide();
                                        $('#sign_up_verification_number_modal').show();
                                        $('#sign_up_verification_number_receive_modal').hide();
                                    }
                                    if(response=="0"){
                                        $('#Fundraiser_loader_wrapper').hide();
                                        $('#error_message_login_up_form').html('Email Or Password Incorrect');
                                        $('#error_message_login_up_form').show();
                                    }
                                }
                                  
                              })
                        });
                        
                        $('#resend_code').on('click',function(e){
                            e.preventDefault();
                             $('#Fundraiser_loader_wrapper').show();
                            var type = $(this).data('verifytype');
                   
                            if(type=='email'){
                                 var v_type="email";
                                    var type="send_otp_code";
                                     var email =  $(this).data('email');

                                    // Masking: first letter + ****@***.com
                                    var maskedemail = email.replace(/^(.)(.*)(@.*)$/, function(match, p1, p2, p3) {
                                        return p1 + '****' + '@***' + p3.slice(p3.lastIndexOf('.'));
                                    });
                                        $('#resend_code').attr('data-verifytype','email');
                                      $('#resend_code').attr('data-email',email);
                                    $('#maskedPhone_num').html(maskedemail);
                                     $('#maskedPhone_num').attr('data-verifytype','email');
                                    $.ajax({
                                        url:"inc/functions.php",
                                        method:"post",
                                        data:{v_type:v_type,type:type,email:email},
                                        success:function(data){
                         
                                            if(data=='1'){
                                                $('#Fundraiser_loader_wrapper').css('display','none');
                                                   $('#exampleModalLabel').html('Verify this device');
                                                    $('#sign_up_verification_number_modal').hide();
                                                    $('#sign_up_verification_number_receive_modal').show();
                                                     
                                            }else{
                                                alert(data);
                                            }
                                          
                                        }
                                    })
                            }
                        });
                        $('#cahnge_delivery_method').on('click',function(e){
                            e.preventDefault();
                            $('#sign_up_verification_number_receive_modal').hide();
                             $('#sign_up_verification_number_modal').show();
                        })
                    });


                    })
                    
                </script>
                <script>


                    window.setTimeout(function() {
                        $(".alert").fadeTo(500, 0).slideUp(500, function(){
                            $(this).remove(); 
                        });
                    }, 4000);

    let in1 = document.getElementById('otc-1'),
    ins = document.querySelectorAll('#sign_up_verification_number_receive_modal input[type="number"]'),
	 splitNumber = function(e) {
		let data = e.data || e.target.value; // Chrome doesn't get the e.data, it's always empty, fallback to value then.
		if ( ! data ) return; // Shouldn't happen, just in case.
		if ( data.length === 1 ) return; // Here is a normal behavior, not a paste action.
		
		popuNext(e.target, data);
		//for (i = 0; i < data.length; i++ ) { ins[i].value = data[i]; }
	},
	popuNext = function(el, data) {
		el.value = data[0]; // Apply first item to first input
		data = data.substring(1); // remove the first char.
		if ( el.nextElementSibling && data.length ) {
			// Do the same with the next element and next data
			popuNext(el.nextElementSibling, data);
		}
	};

ins.forEach(function(input) {
	/**
	 * Control on keyup to catch what the user intent to do.
	 * I could have check for numeric key only here, but I didn't.
	 */
	input.addEventListener('keyup', function(e){
		// Break if Shift, Tab, CMD, Option, Control.
		if (e.keyCode === 16 || e.keyCode == 9 || e.keyCode == 224 || e.keyCode == 18 || e.keyCode == 17) {
			 return;
		}
		
		// On Backspace or left arrow, go to the previous field.
		if ( (e.keyCode === 8 || e.keyCode === 37) && this.previousElementSibling && this.previousElementSibling.tagName === "INPUT" ) {
			this.previousElementSibling.select();
		} else if (e.keyCode !== 8 && this.nextElementSibling) {
			this.nextElementSibling.select();
		}
		
		// If the target is populated to quickly, value length can be > 1
		if ( e.target.value.length > 1 ) {
			splitNumber(e);
		}
	});
	
	/**
	 * Better control on Focus
	 * - don't allow focus on other field if the first one is empty
	 * - don't allow focus on field if the previous one if empty (debatable)
	 * - get the focus on the first empty field
	 */
	input.addEventListener('focus', function(e) {
		// If the focus element is the first one, do nothing
		if ( this === in1 ) return;
		
		// If value of input 1 is empty, focus it.
		if ( in1.value == '' ) {
			in1.focus();
		}
		
		// If value of a previous input is empty, focus it.
		// To remove if you don't wanna force user respecting the fields order.
		if ( this.previousElementSibling.value == '' ) {
			this.previousElementSibling.focus();
		}
	});
});

/**
 * Handle copy/paste of a big number.
 * It catches the value pasted on the first field and spread it into the inputs.
 */
in1.addEventListener('input', splitNumber);


$(document).ready(function() {
    $('#dropdownMenuButton1111').click(function(e) {
        e.preventDefault();
        $('[aria-labelledby="dropdownMenuButton1111"]').toggle();
    });
});
 </script>
