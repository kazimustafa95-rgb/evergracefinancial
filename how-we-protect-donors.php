<html>

<head>

    <?php $admin_page="0"; include('inc/links.php'); ?>
         <?php
    // DB connection
    // include 'db.php'; // Make sure this is included
    
    $page = 'Protecting Donors';
    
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
    
    <!-- Font Awesome Free CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-something" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Optional H1 Heading Later in Body -->
    <!-- Optional JSON-LD -->
    <?php if (!empty($seo['json_ld'])): ?>
        <script type="application/ld+json">
            <?= $seo['json_ld'] ?>
        </script>
    <?php endif; ?>
    
    
    
             <style>

                /* Global Styles */
                :root {
                    --primary-teal: #5f8f84;
                    --dark-text: #2f4f4f;
                    --light-bg: #fffaf5;
                    --border-color: rgba(0, 0, 0, 0.06);
                }
                
                .helpful-tips-section {
                    background: #FDF3E7;
                    /* Updated Font Family as requested */
                    font-family: var(--font-family) !important;
                }
                
                .tips-card {
                    background: #ffffff;
                    border-radius: 20px;
                    padding: 28px;
                
                    /* ✅ Soft border line */
                    border: 1px solid rgba(0, 0, 0, 0.06);
                
                    /* ✅ Very light premium shadow */
                    box-shadow:
                        0 8px 24px rgba(0, 0, 0, 0.04),
                        inset 0 0 0 1px rgba(255, 255, 255, 0.7);
                }
                
                .tips-card h4,
                .trust-card h4 {
                    color: #2f4f4f;
                    margin-bottom: 0px;
                    font-size: 32px;
                    font-weight: 500;
                }
                
                .trust-card {
                    background: #fff8f1;
                    border-radius: 20px;
                    padding: 28px;
                    border: 1px solid #f2e6e3;
                    box-shadow: inset 0 0 0 1px #eeeeee99;
                    margin-top: 20px;
                    padding: 28px 28px 10px 28px;
                }
                
                .helpful-tips-section *,
                .helpful-tips-section h2,
                .helpful-tips-section h4,
                .helpful-tips-section h5,
                .helpful-tips-section p,
                .helpful-tips-section strong {
                    font-family: var(--font-family) !important;
                }
                
                .section-title {
                    color: var(--dark-text);
                    margin-bottom: 15px;
                    font-size: 41px;
                    font-weight: 500;
                    color: #2f4f4f;
                    font-family: var(--font4) !important;
                }
                
                .section-subtitle {
                    font-size: 22px;
                    color: #353535;
                    max-width: 650px;
                    margin: 0 auto 50px;
                    line-height: 1.6;
                    font-family: var(--font-family) !important;
                }
                
                /* Review Process Card */
                .review-wrapper {
                    max-width: 100%;
                    margin: 0 auto;
                    background: #fff;
                    padding: 45px;
                    border-radius: 25px;
                    box-shadow: 0 12px 45px rgba(0, 0, 0, 0.04);
                }
                
                .review-title {
                    font-size: 26px;
                    color: var(--dark-text);
                    margin-bottom: 45px;
                    text-align: center;
                    font-weight: 600;
                }
                
                /* Timeline Styling */
                .review-left {
                    position: relative;
                    /* Padding ko kam kiya taaki container circle ke kareeb rahe */
                    padding-left: 0px;
                    margin-bottom: 30px;
                    margin-left: 0px;
                    /* Thoda side se margin taaki circle cut na ho */
                }
                
                /* Dotted line strictly center aligned behind numbers */
                .review-left::before {
                    content: "";
                    position: absolute;
                    left: 64px;
                    top: 40px;
                    bottom: 50px;
                    width: 2px;
                    border-left: 2px dashed #cfd8d3;
                    z-index: 1;
                }
                
                .review-step {
                    display: flex;
                    align-items: flex-start;
                    gap: 15px;
                    margin-bottom: 40px;
                    position: relative;
                    z-index: 2;
                    /* Content line ke upar rahega */
                }
                .review-step-2 {
                  display: flex;
                  align-items: flex-start; /* Text aur icon ko top se barabar rakhega */
                  gap: 15px;
                  margin-bottom: 40px;
                  position: relative;
                  z-index: 2;
              }
              
              /* Icon Container */
              .step-icon-container {
                 flex-shrink: 0; /* Icon ko chota hone se rokega */                  
                 width: 70px;    /* Icon ke mutabiq width */
                  height: 70px;   /* Icon ke mutabiq height */
                  display: flex;
                  align-items: center;
                  justify-content: center;
              }
              
              .step-icon-container img {
                  max-width: 100%;
                  height: auto;
                  object-fit: contain;
              }
              .step-content{
                  font-size: 24px;
                  color: var(--dark-text);
                  display: block;
                  margin-bottom: 6px;
                 font-weight: 500;
              }
              .step-content strong {
                   display: block;
                    font-size: 24px;
                    color: var(--dark-text);
                    font-weight: 600;
                }
              .step-content p {
                 font-size: 20px;
                 color: #555;
                 margin: 0;
                 line-height: 1.5;
             }
                
                .review-step span {
                    /*width: 60px;*/
                    /*height: 60px;*/
                    /*background: var(--primary-teal);*/
                    /*color: #fff;*/
                    /*border-radius: 50%;*/
                    /*display: flex;*/
                    /*align-items: center;*/
                    /*justify-content: center;*/
                    /*font-weight: 700;*/
                    /*font-size: 18px;*/
                    /*flex-shrink: 0;*/
                    /*border: 4px solid #fff;*/
                    /*box-shadow: 0 4px 12px rgba(95, 143, 132, 0.25);*/
                    /*z-index: 3;*/
                }
                
                .review-step strong {
                    font-size: 24px;
                    color: var(--dark-text);
                    display: block;
                    margin-bottom: 6px;
                    font-weight: 500;
                }
                
                .review-step p {
                    font-size: 20px;
                    color: #555;
                    margin: 0;
                    line-height: 1.5;
                }
                
                .review-step small {
                    color: #555;
                    font-size: 20px;
                    display: block;
                    margin-top: 6px;
                }
                
                /* Bottom Grid */
                .review-bottom-grid {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 0px;
                }
                
                .rounding {
                    margin-right: -15px;
                }
                
                .side-card {
                    background: #fff8f1;
                    border-radius: 20px;
                    padding: 22px 0px 22px 22px;
                    border: 1px solid var(--border-color);
                }
                
                .side-card h5 {
                    color: #2f4f4f;
                    margin-bottom: 0px;
                    font-size: 32px;
                    font-weight: 500;
                }
                
                /* Checkmark List */
                .custom-list {
                    list-style: none;
                    padding: 0;
                    margin-bottom: 35px;
                }
                
                .custom-list li {
                    font-size: 20px;
                    margin-bottom: 15px;
                    color: #444;
                    display: flex;
                    align-items: center;
                    gap: 7px;
                    font-weight: 500;
                }
                
                .custom-list li i {
                    color: var(--primary-teal);
                    font-size: 19px;
                }
                
                /* Verification Items */
                .verify-item {
                    display: flex;
                    gap: 18px;
                    margin-top: 20px;
                    /*background: #fff;*/
                    padding: 18px;
                    border-radius: 18px;
                    /*border: 1px solid rgba(0,0,0,0.03);*/
                }
                
                .verify-item .icon {
                    font-size: 26px;
                    background: var(--light-bg);
                    width: 50px;
                    height: 50px;
                    border-radius: 12px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    flex-shrink: 0;
                }
                
                .trust-footer {
                    background: #f1ede4;
                    padding: 20px;
                    border-radius: 16px;
                    border-left: 5px solid var(--primary-teal);
                }
                
                .height-alignment {
                    margin-top: -270px;
                    z-index: 10;
                    margin-right: -12px;
                }
                
                .weidth-spacer {
                    width: 42%;
                }
                
                .icon-text {
                    display: flex;
                    gap: 0px;
                    margin-bottom: 18px;
                    /*justify-content: space-evenly;*/
                    align-items: center;
                }
                
                .icon-text .icon {
                    font-size: 45px;
                    /*background: #fff;*/
                    border-radius: 12px;
                    padding: 10px;
                    line-height: 1;
                    /*box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);*/
                }
                
                .icon-text strong {
                    font-size: 24px;
                    font-weight: 500;
                    color: #2f4f4f;
                }
                
                .icon-text p {
                    font-size: 20px;
                    color: #555;
                    margin: 4px 0 0;
                }
                
                .side-card strong {
                    font-size: 23px;
                    font-weight: 500;
                }
                
                
                span.icon.img_Verified-2{
                    width: 30px;
                    height: 20px;
                }
                span.icon.img_Verified-3{
                    width: 35px;
                    height: 25px;
                }
                .img_Verified img{
                    width: 80px;
                    height:80px;
                }
                
                
                /* Mobile and Laptop responsive fixes */
                @media (min-width: 851px) and (max-width: 1200px) {
                    .height-alignment {
                        margin-top: -150px;
                        /* Laptop screens par overlap adjust karne ke liye */
                    }
                }
                
                @media (max-width: 850px) {
                
                    /* Mobile par padding aur margin fix */
                    .trust-card {
                        padding: 20px 5px 10px 5px !important;
                    }
                
                    .height-alignment {
                        margin-top: -20px !important;
                        /* Mobile par overlap khatam karne ke liye */
                        margin-right: 0 !important;
                        z-index: 10;
                    }
                
                    .review-bottom-grid {
                        display: flex;
                        flex-direction: column;
                        /* Cards ek ke niche ek ayenge */
                    }
                
                    .rounding {
                        margin-right: 0 !important;
                        margin-bottom: 20px;
                    }
                
                    .weidth-spacer {
                        width: 100% !important;
                        /* Text screen se bahar nahi jayega */
                    }
                
                    .review-left {
                        margin-left: 10px;
                        /* Mobile par side space maintain karne ke liye */
                    }
                
                    .review-left::before {
                        left: 29px;
                        /* Dotted line ko chote circles ke sath align kiya */
                    }
                
                    .review-step span {
                        width: 45px;
                        /* Mobile par circle size thoda chota */
                        height: 45px;
                        font-size: 16px;
                    }
                }
                
                /* Mobile Responsive */
                @media (max-width: 850px) {
                        .review-bottom-grid {
                            grid-template-columns: 1fr;
                        }
                    
                        .review-wrapper {
                            padding: 25px;
                        }
                    
                        /*.review-left { padding-left: 45px; }*/
                        .review-left::before {
                            left: 40px;
                        }
                    
                        .review-step span {
                            width: 36px;
                            height: 36px;
                            font-size: 15px;
                        }
                        .review-step-2 {
                            gap: 5px;
                        }
                        .review-step {
                            gap: 5px;
                        }
                        .icon-text .icon {
                             padding: 1px; 
                        }
                        .icon-text p {
                            font-size: 17px;
                            color: #555;
                            margin: 4px 0 0;
                        }
                        .side-card strong {
                            font-size: 20px;
                            font-weight: 500;
                        }
                    }
                
                </style>
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
</head>

<body style="background: #FDF3E7;">
    <?php include('inc/header.php'); ?>
    <?php
    $query = "SELECT * FROM content_how_we_protect_doners LIMIT 1";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    ?>



    <section class="Top_banner_for_inner_pages">
        <div class="container-xl">
            <div class="row">
                <div class="col-12">
                    <h1>
                        <span><?= $row['yellow_heading'] ?? "How EverGrace Protects Donors"?></span>
                    </h1>
                    <p><?= $row['white_heading'] ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class="helpful-tips-section py-5">
        <div class="container-xl">
            <div class="tips-card trust-card">
                <h4 class="review-title"><?= $row['main_content'] ?></h4>

                <div class="review-left">
                    <div class="tips-card trust-card">
                        <div class="review-step-2">
                            <div class="step-icon-container step-1">
                                <img
                                    src="assets/images/Gemini_Generated_Image_7dx0z07dx0z07dx0-removebg-preview.png"
                                    alt="Verified Icon"
                                    width="24" height="24">
                            </div>
                            <div class="step-content">
                                <strong><?= $row['step1_title'] ?></strong>
                                <p><?= $row['step1_desc'] ?></p>
                            </div>
                        </div>

                        <div class="review-step">
                            <div class="step-icon-container step-1">
                                <img
                                    src="assets/images/Gemini_Generated_Image_64bxb864bxb864bx-removebg-preview.png"
                                    alt="Verified Icon"
                                    width="24" height="24">
                            </div>
                            <div class="step-content">
                                <strong><?= $row['step2_title'] ?></strong>
                                <p><?= $row['step2_desc'] ?></p>
                            </div>
                        </div>

                        <div class="review-step">
                            <div class="step-icon-container step-1">
                                <img
                                    src="assets/images/Gemini_Generated_Image_5hbpra5hbpra5hbp-removebg-preview.png"
                                    alt="Verified Icon"
                                    width="24" height="24">
                            </div>
                            <div class="step-content">
                                <strong><?= $row['step3_title'] ?></strong>
                                <?= $row['step3_desc'] ?>
                            </div>
                        </div>

                        <div class="review-step weidth-spacer">
                            <div class="step-icon-container step-1">
                                <img
                                    src="assets/images/Gemini_Generated_Image_5f97sw5f97sw5f97-removebg-preview.png"
                                    alt="Verified Icon"
                                    width="24" height="24">
                            </div>
                            <div class="step-content">
                                <strong><?= $row['step4_title'] ?></strong>
                                <?= $row['step4_desc'] ?>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="review-bottom-grid">
                    <div class="side-card rounding">
                        <h5 style="text-align: center; margin-bottom: 15px;"><?= $row['bills_title'] ?></h5>
                        <div
                            style="display: flex; justify-content: center; align-items: center;">
                            <p
                                style="font-size: 20px; color: #666; text-align: center; width: 70%; margin: 0;"><?= $row['bills_desc'] ?></p>
                        </div>
                        <ul class="custom-list">
                            <li><span class="icon img_Verified-3">
                                    <img
                                        src="assets/images/Untitled_design-removebg-preview.png"
                                        alt="Verified Icon"
                                        width="24" height="24">
                                </span> Medical</li>
                            <li><span class="icon img_Verified-3">
                                    <img
                                        src="assets/images/Untitled_design-removebg-preview.png"
                                        alt="Verified Icon"
                                        width="24" height="24">
                                </span> Living Expenses</li>
                            <li><span class="icon img_Verified-3">
                                    <img
                                        src="assets/images/Untitled_design-removebg-preview.png"
                                        alt="Verified Icon"
                                        width="24" height="24">
                                </span> Memorial</li>
                            <li><span class="icon img_Verified-3">
                                    <img
                                        src="assets/images/Untitled_design-removebg-preview.png"
                                        alt="Verified Icon"
                                        width="24" height="24">
                                </span> Schooling</li>
                        </ul>

                        <div class=" side-card">
                            <strong><?= $row['trust_title'] ?></strong>
                            <p
                                style="font-size: 20px; padding-left:0px;padding-top:10px; margin:0; text-align: left"><?= $row['trust_desc'] ?></p>
                        </div>
                    </div>

                    <div class="side-card height-alignment"
                        style="background: #fff8f1; border: 1px solid #eee;">
                        <h5 style="text-align: center; margin-bottom: 15px;"><?= $row['verify_title'] ?></h5>
                        <?= $row['verify_subtitle'] ?>

                        <div class="icon-text">
                            <span class="icon img_Verified">
                                <img
                                    src="assets/images/Gemini_Generated_Image_l9m4stl9m4stl9m4-removebg-preview.png"
                                    alt="Verified Icon"
                                    width="24" height="24">
                            </span>
                            <div>
                                <strong><?= $row['verify_verified_title'] ?></strong>
                                <p><?= $row['verify_verified_desc'] ?></p>
                            </div>
                        </div>
                        <div class="icon-text">
                            <span class="icon img_Verified">
                                <img
                                    src="assets/images/Gemini_Generated_Image_w1xjfsw1xjfsw1xj-removebg-preview.png"
                                    alt="Verified Icon"
                                    width="24" height="24">
                            </span>
                            <div>
                                <strong><?= $row['verify_new_title'] ?></strong>
                                <p><?= $row['verify_new_desc'] ?></p>
                            </div>
                        </div>
                        <div class="icon-text">
                            <span class="icon img_Verified">
                                <img
                                    src="assets/images/Gemini_Generated_Image_blzviablzviablzv-removebg-preview.png"
                                    alt="Verified Icon"
                                    width="24" height="24">
                            </span>
                            <div>
                                <strong><?= $row['verify_rejected_title'] ?></strong>
                                <p><?= $row['verify_rejected_desc'] ?></p>
                            </div>
                        </div>

                        <div
                            style="margin-top: 30px; border-top: 1px solid #eee; pt-4;">
                            <h5
                                style="font-size: 32px; margin-bottom: 15px; margin-top: 15px;"><?= $row['why_title'] ?></h5>
                            <ul class="icon-text-list"
                                style="list-style: none; padding: 0;">
                                <?= $row['why_list'] ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <?php include('inc/footer_top.php'); ?>
    <?php include('inc/footer.php'); ?>
    <?php include('inc/footer_links.php'); ?>
    <?php


    if (isset($_SESSION['user']) && $_SESSION['user']['IsVerify'] == 'No') {
    ?>
        <script>
            $(document).ready(function() {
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