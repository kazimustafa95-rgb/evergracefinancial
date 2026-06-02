<html>

<head>

    <?php $admin_page="0"; include('inc/links.php'); ?>
         <?php
    // DB connection
    // include 'db.php'; // Make sure this is included
    
    $page = 'EverGraceMission.org (nonprofit)';
    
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
                    font-family: var(--font-family) !important;
                }
                
                .tips-card {
                    background: #ffffff;
                    border-radius: 20px;
                    padding: 28px;
                    border: 1px solid rgba(0, 0, 0, 0.06);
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
                    border: 1px solid #ffe3e399;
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
                .section-subtitle-4 {
                    font-size: 22px;
                    color: #353535;
                    max-width: 775px;
                    margin: 0 auto 50px;
                    line-height: 1.6;
                    font-family: var(--font-family) !important;
                }
                .ever-highlight {
                    color: #50c878;
                }
                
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
                
                .review-left {
                    position: relative;
                    padding-left: 0px;
                }
                
                .review-left::before {
                    content: "";
                    position: absolute;
                    left: 56px;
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
                }
                
                .review-step span {
                    width: 60px;
                    height: 60px;
                    background: var(--primary-teal);
                    color: #fff;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-weight: 700;
                    font-size: 18px;
                    flex-shrink: 0;
                    box-shadow: 0 4px 12px rgba(95, 143, 132, 0.25);
                    z-index: 3;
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
                
                .review-bottom-grid {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 0px;
                }
                
                .round {
                    background: #ffffff;
                    border-radius: 20px;
                    padding: 28px;
                    border: 1px solid rgba(0, 0, 0, 0.06);
                    box-shadow:
                        0 8px 24px rgba(0, 0, 0, 0.04),
                        inset 0 0 0 1px rgba(255, 255, 255, 0.7);
                }
                
                .round h4,
                .round_2 h4{
                    color: #2f4f4f;
                    margin-bottom: 0px;
                    font-size: 32px;
                    font-weight: 500;
                }
                
                .round_2{
                     background: #fff8f1;
                    border-radius: 20px;
                    padding: 28px;
                    border: 1px solid #ffe3e399;
                    box-shadow: inset 0 0 0 1px #eeeeee99;
                    margin-top: 20px;
                    padding: 20px 20px 20px 20px;
                    margin: 8px;
                }

                .side-card {
                    background: #fff8f1;
                    border-radius: 20px;
                    padding: 0px 10px 0px 10px;
                    /*border: 1px solid var(--border-color);*/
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
                    margin-bottom: 25px;
                }
                
                .custom-list li {
                    font-size: 24px;
                    margin-bottom: 14px;
                    color: #444;
                    display: flex;
                    align-items: center;
                    gap: 12px;
                    font-weight: 500;
                }
                
                .custom-list li i {
                    color: var(--primary-teal);
                    font-size: 19px;
                }
                
                .verify-item {
                    display: flex;
                    gap: 18px;
                    margin-top: 20px;
                    padding: 18px;
                    border-radius: 18px;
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
                    z-index: 10;
                    margin-right: 0px;
                }
                
                .weidth-spacer {
                    width: 42%;
                }
                
                .icon-text {
                    display: flex;
                    gap: 14px;
                    margin-bottom: 18px;
                    align-items: center;
                }
                
                .icon-text .icon {
                    font-size: 45px;
                    background: #fff;
                    border-radius: 12px;
                    padding: 10px;
                    line-height: 1;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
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
                
                .check_list_top_heading_2{
                    position: relative;
                }
                .check_list_top_heading_2 img{
                    width: 100px;
                }
                .check_list_top_heading_3 img{
                    width: 100%;
                }
                
                .section-subtitle-3 {
                    font-size: 22px;
                    color: #353535;
                    width: 90%;
                    margin: 0px auto 1px;
                    line-height: 1.6;
                    font-family: var(--font-family) !important;
                    text-align: center;
                    padding: 20px 20px 20px 20px;
                }
                
                .step-icon-container {
                 flex-shrink: 0; /* Icon ko chota hone se rokega */                  
                 width: 55px;    /* Icon ke mutabiq width */
                  height: 40px;   /* Icon ke mutabiq height */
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
                
                
                @media (min-width: 851px) and (max-width: 1200px) {
                    .height-alignment {
                    }
                }
                
                @media (max-width: 850px) {
                
                    .trust-card {
                        padding: 20px 5px 10px 5px !important;
                    }
                
                    .height-alignment {
                        margin-right: 0 !important;
                        z-index: 10;
                    }
                
                    .review-bottom-grid {
                        display: flex;
                        flex-direction: column;
                    }
                
                    .rounding {
                        margin-right: 0 !important;
                        margin-bottom: 0px;
                    }
                
                    .weidth-spacer {
                        width: 100% !important;
                    }
                
                    .review-left {
                        margin-left: 10px;
                    }
                
                    .review-left::before {
                        left: 29px;
                    }
                
                    .review-step span {
                        width: 45px;
                        height: 45px;
                        font-size: 16px;
                    }
                    .section-subtitle-3 {
                        width: 100%;
                        padding: 10px 10px 10px 10px;
                    }
                    .review-bottom-grid {
                        grid-template-columns: 1fr;
                    }
                    
                    .review-wrapper {
                        padding: 25px;
                    }
                    .review-left::before {
                        left: 45px;
                    }
                
                    .review-step span {
                        width: 36px;
                        height: 36px;
                        font-size: 15px;
                    }
                    .round_2 {
                        padding: 20px 10px 20px 10px;
                    }
                }
                
                
                </style>
    
    
    
</head>

<body style="background: #FDF3E7;">
    <?php include('inc/header.php'); ?>
    <section class="Top_banner_for_inner_pages">
        <div class="container-xl">
            <div class="row">
                <div class="col-12">
                    <h1>
                        <span class="text-white"><?= htmlspecialchars($tips['white_heading'] ?? 'EverGraceMission.Org') ?> </span>
                        <?= htmlspecialchars($tips['yellow_heading'] ?? '') ?>
                    </h1>
                    <p><?= htmlspecialchars($tips['main_content'] ?? '') ?></p>
                </div>
            </div>
        </div>
    </section>

        <?php
            // Database se data nikalna
            $query = "SELECT * FROM content_nonprofit_partner LIMIT 1";
            $result = mysqli_query($conn, $query);
            $front_data = mysqli_fetch_assoc($result);
        
            // Default Images agar database khali ho
            $main_img = !empty($front_data['main_illustration']) ? $front_data['main_illustration'] : 'center_our_nonprofit_partner.png';
            $check_img = !empty($front_data['checklist_image']) ? $front_data['checklist_image'] : 'Clipboard_our_nonprofit_partner.png';
            ?>
        
        <section class="helpful-tips-section py-5">
         <div class="container-xl">
            <div class="text-center">
                <h2 class="section-title"><?= htmlspecialchars($front_data['main_title'] ?? 'Our Nonprofit Partner') ?></h2>
                <?php
                    $npHeading = $front_data['website_url'] ?? 'EverGraceMissions.Org';
                    $npHeadingEsc = htmlspecialchars($npHeading, ENT_QUOTES, 'UTF-8');
                    $npHeadingStyled = preg_replace('/E(ver)/i', 'E<span class="ever-highlight">$1</span>', $npHeadingEsc, 1);
                ?>
                <p class="section-subtitle"><?= $npHeadingStyled; ?></p>
                <p class="section-subtitle-4"><?= nl2br(htmlspecialchars($front_data['main_description'] ?? '')) ?></p>
            </div>

            <div class="review-bottom-grid">
                <div class="rounding">
                    <div class="round round_2">
                        <div class="review-step">
                            <div class="check_list_top_heading_2">
                                <img src="assets/images/<?= $front_data['checklist_image'] ?? 'Clipboard_our_nonprofit_partner.png' ?>">
                            </div>
                            <div>
                                <strong><?= htmlspecialchars($front_data['box1_title'] ?? '') ?></strong>
                                <p><?= htmlspecialchars($front_data['box1_desc'] ?? '') ?></p>
                            </div>
                        </div>
                    </div>
                </div>
    
                <div class="height-alignment">
                    <div class="review-left">
                        <div class="round round_2">
                            <div class="review-step">
                                <div class="step-icon-container step-1">
                                    <img src="assets/images/Gemini_Generated_Image_pdad6vpdad6vpdad-removebg-preview.png" width="24" height="24">
                                </div>
                                <div>
                                    <strong><?= htmlspecialchars($front_data['box2_title'] ?? '') ?></strong>
                                    <p><?= htmlspecialchars($front_data['box2_desc'] ?? '') ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="review-bottom-grid">
                <div class="rounding">
                    <div class="review-left">
                        <div class="round round_2">
                            <div class="review-step">
                                <div class="step-icon-container step-1">
                                    <img src="assets/images/Gemini_Generated_Image_vuwr56vuwr56vuwr-removebg-preview.png" width="24" height="24">
                                </div>
                                <div>
                                    <strong><?= htmlspecialchars($front_data['box3_title'] ?? '') ?></strong>
                                    <p><?= htmlspecialchars($front_data['box3_desc'] ?? '') ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
    
                <div class="height-alignment">
                    <div class="review-left">
                        <div class="round round_2">
                            <div class="review-step">
                                <div class="step-icon-container step-1">
                                    <img src="assets/images/Gemini_Generated_Image_k7h03hk7h03hk7h0-removebg-preview.png" width="24" height="24">
                                </div>
                                <div>
                                    <strong><?= htmlspecialchars($front_data['box4_title'] ?? '') ?></strong>
                                    <p><?= htmlspecialchars($front_data['box4_desc'] ?? '') ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container text-center my-5">
                <p class="section-subtitle-3 mb-4"><?= nl2br(htmlspecialchars($front_data['bottom_text'] ?? '')) ?></p>
                <div class="my-4">
                    <img src="assets/images/<?= $front_data['main_illustration'] ?? 'center_our_nonprofit_partner.png' ?>" class="img-fluid mx-auto d-block">
                </div>
                <p class="section-subtitle-3 mb-5"><?= nl2br(htmlspecialchars($front_data['bottom_desc'] ?? '')) ?></p>
                <div class="footer_cta_section_btn_wrapper">
                    <a href="/our_nonprofit_partner" class="btn btn-primary btn-lg">Learn More at EverGraceMissions.Org</a>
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
