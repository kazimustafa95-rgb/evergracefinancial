<html>

<head>

    <?php $admin_page="0"; include('inc/links.php'); ?>
         <?php
    // DB connection
    // include 'db.php'; // Make sure this is included
    
    $page = 'Fundraising checklist';
    
    $stmt = $conn->prepare("SELECT * FROM seo_content WHERE page_name = ?");
    $stmt->bind_param("s", $page);
    $stmt->execute();
    $result = $stmt->get_result();
    $seo = $result->fetch_assoc();
    
    ?>

        <!--<title><?= htmlspecialchars($seo['meta_title'] ?? 'Default Site Title') ?></title>-->
        <title>Checklist for Your Fundraiser</title>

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
                
                .round {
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
                    padding: 28px 28px 10px 28px;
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
                    max-width: 820px;
                    margin: 0 auto 50px;
                    line-height: 1.6;
                    font-family: var(--font-family) !important;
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
                    margin-bottom: 50px;
                    margin-left: 20px;
                }
                
                .review-left::before {
                    content: "";
                    position: absolute;
                    left: 97px;
                    top: 220px;
                    bottom: 155px;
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
                  display: block;         
                  position: relative;
                }
                
                .review-bottom-grid .side-card:first-child {
                  width: 100%;
                  padding: 40px 320px 0px 28px; 
                  background: #fff8f1;
                  border-radius: 16px;
                  position: relative;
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
                    margin-top: 0px;
                    z-index: 10;
                }
                
                .weidth-spacer {
                    width: 42%;
                }
                
                .weidth-spacer_2{
                    width: 100%;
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
                    font-size: 24px;
                    font-weight: 500;
                }
                .check_list_container{
                    background-color:#f9ead9;
                    border-radius: 10px;
                    border: solid 1px #eadadc;
                }
                .check_list_top_heading_2{
                    position: relative;
                }
                .check_list_top_heading_2 img{
                    width: 350px;
                }
               .review-bottom-grid .side-card.height-alignment {
                  position: absolute;
                  right: 90px;
                  top: -60px;                  /* 👈 image upar nikal aayegi */
                  width: 260px;
                  background: transparent;
                  border: none;
                }
                .review-bottom-grid .side-card.height-alignment img {
                  width: 380px;
                  height: auto;
                  display: block;
                } 
                .check_list_top_heading{
                    position: relative;
                }
                .check_list_top_heading img{
                    width: 600px;
                }
                .check_list_top_heading h2{
                    position: absolute;
                    top:33%;
                    left:10%;
                    color:#fff;
                }
                
              .step-icon-container {
                 flex-shrink: 0;              
                 width: 75px;   
                  height: 70px;   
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
                
                /* Mobile and Laptop responsive fixes */
                @media (min-width: 851px) and (max-width: 1200px) {
                    .height-alignment {
                        margin-top: -150px;
                        /* Laptop screens par overlap adjust karne ke liye */
                    }
                    .check_list_top_heading img{
                    width: 500px;
                }
                .check_list_top_heading h2{
                    position: absolute;
                    top:40%;
                    left:10%;
                    color:#fff;
                    font-size: 22px !important;
                }
                .review-left {
                     margin-left: 0px; 
                }
                }
                
                @media (max-width: 850px) {
                    
                    .trust-card {
                        padding: 20px 5px 10px 5px !important;
                    }
                
                    .height-alignment {
                        margin-top: -20px !important;
                        margin-right: 0 !important;
                        z-index: 10;
                    }
                
                    .review-bottom-grid {
                        display: flex;
                        flex-direction: column;
                    }
                
                    .rounding {
                        margin-right: 0 !important;
                        margin-bottom: 20px;
                    }
                
                    .weidth-spacer {
                        width: 100% !important;
                    }
                
                    .review-left {
                        margin-left: 0px;
                    }
                
                    .review-left::before {
                        left: 29px;
                    }
                
                    .review-step span {
                        width: 45px;
                        height: 45px;
                        font-size: 16px;
                    }
                    .check_list_top_heading img{
                        width: 382px;
                    }
                    .check_list_top_heading h2{
                        position: absolute;
                        top:38%;
                        left:19%;
                        color:#fff;
                        font-size: 18px !important;
                     }
                    .review-step small {
                        color: #555;
                        font-size: 17px;
                        display: block;
                        margin-top: 6px;
                    }
                    .review-bottom-grid {
                            grid-template-columns: 1fr;
                        }
                    
                        .review-wrapper {
                            padding: 25px;
                        }
                    
                        .review-left::before {
                            left: 44px;
                            top: 515px;
                            bottom: 225px;
                        }
                    
                        .review-step span {
                            width: 36px;
                            height: 36px;
                            font-size: 15px;
                        }
                        .review-step p {
                            max-width: 270px;
                            font-size: 17px;
                            color: #555;
                            margin: 0;
                            line-height: 1.5;
                        }
                        .round_2 {
                             margin-top: 1px; 
                        }
                        .review-bottom-grid {
                            display: flex;
                            flex-direction: column;
                          }
                        
                          .review-bottom-grid .side-card.height-alignment {
                            position: static;        /* ✅ sab se important */
                            width: 100%;
                            margin-top: 20px !important;
                            text-align: center;
                          }
                        
                          .review-bottom-grid .side-card.height-alignment img {
                            width: 280px;
                            margin: 0 auto;
                          }
                        
                          .review-bottom-grid .side-card:first-child {
                            padding-top: 10px;
                            padding-left: 5px;
                            padding-right: 5px;
                          }
                          .review-step-text p {
                            font-size: 17px;
                            line-height: 1.5;
                            }
                        .review-step {
                            display: flex;
                            align-items: flex-start;
                            gap: 3px;
                            margin-bottom: 40px;
                            position: relative;
                            z-index: 2;
                            }
                        .round_2{
                            padding: 10px 5px 0px 5px;
                            margin-bottom: 20px;
                        }
                        .step-icon-container {
                            width: 65px;
                            height: 70px;
                        }
                }

                
                @media (max-width: 1200px) {
                          .review-bottom-grid .side-card:first-child {
                            padding-right: 260px;
                          }
                        
                          .review-bottom-grid .side-card.height-alignment {
                            right: 87px;
                            top: 70px;
                            width: 220px;
                          }
                        }
                        
                        
                    @media (max-width: 991px) {
                        .review-bottom-grid {
                            display: flex;
                            flex-direction: column-reverse; 
                            gap: 20px;
                        }
                    
                        .side-card.height-alignment {
                            width: 100%;
                            margin-bottom: 0px; 
                        }
                    
                        .check_list_top_heading_2 img {
                            width: 100%; 
                            height: auto;
                        }
                    }           
                
                </style>
    
            </head>

            <body style="background: #FDF3E7;">
                <?php include('inc/header.php'); ?>
                <?php
                    // Naya table connect kiya gaya hai
                    $query = "SELECT * FROM content_fundraiser_checklist LIMIT 1";
                    $result = mysqli_query($conn, $query);
                    $data = mysqli_fetch_assoc($result);
                    ?>



    <!--<section class="Top_banner_for_inner_pages">-->
    <!--    <div class="container-xl">-->
    <!--        <div class="row">-->
                <!--<div class="col-12">-->
                <!--    <h1>-->
                <!--        <span class="text-white"><?= htmlspecialchars($tips['white_heading'] ?? 'Tips for') ?> </span>-->
                <!--        <?= htmlspecialchars($tips['yellow_heading'] ?? 'Donors') ?>-->
                <!--    </h1>-->
                <!--    <p><?= htmlspecialchars($tips['main_content'] ?? '') ?></p>-->
                <!--</div>-->
           
    <!--            <div class="col-12">-->
    <!--                <h1>-->
    <!--                    <span class="text-white">Checklist</span>-->
    <!--                     Fundraiser-->
    <!--                </h1>-->
    <!--                <p>-->
    <!--                    <?= htmlspecialchars($tips['main_content'] ?? '') ?>-->
    <!--                </p>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->

    <!--<section class="top_heading_section how_we_can_keep_donation">-->
    <!--    <div class="container-xl">-->
    <!--        <div class="row">-->
    <!--            <div class="col-xxl-12">-->
    <!--                <p class="top_paragraph">-->
    <!--                    <?= nl2br(htmlspecialchars($tips['section_content'] ?? '')) ?>-->
    <!--                </p>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->

    <!--<section class="cartoon_boy_section">-->
    <!--    <div class="container-xl">-->
    <!--        <div class="row align-items-center">-->
    <!--            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-12">-->
    <!--                <div class="cartoon_boy_content_wrapper">-->
    <!--                    <h5><?= htmlspecialchars($tips['left_column_heading'] ?? '') ?></h5>-->
    <!--                    <p><?= nl2br(htmlspecialchars($tips['left_column_content'] ?? '')) ?></p>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-12">-->
    <!--                <div class="cartoon_image_wrapper">-->
    <!--                    <?php if (!empty($tips['right_column_image']) && file_exists('portal/assets/images/' . $tips['right_column_image'])): ?>-->
    <!--                        <img src="portal/assets/images/<?= $tips['right_column_image'] ?>" alt="">-->
    <!--                    <?php else: ?>-->
    <!--                        <img src="https://placehold.co/600x400" alt=""> <!-- fallback image -->-->
    <!--                    <?php endif; ?>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->



    <!--<section class="helpful-tips-section py-5">-->
    <!--    <div class="container-xl">-->

    <!--                    <div class="text-center">-->
    <!--                        <h2 class="section-title">Checklist for Your Fundraiser</h2>-->
    <!--                        <p class="section-subtitle">-->
    <!--                            Make sure you have everything ready before you begin. Use this Checklist to ensure your fundraiser meets EverGrace standard and requirements.-->
    <!--                        </p>-->
    <!--                    </div>-->
    <!--        <div class="tips-card trust-card">-->

    <!--            <div class="review-left">-->
                    
    <!--                <div class="tips-card trust-card">-->

    <!--                    <div class="check_list_top_heading">-->
    <!--                        <img src="assets/images/check_list_background.png">-->
    <!--                        <h2>Checklist for Your Fundraiser</h2>-->
    <!--                    </div>-->
                        
    <!--                    <div class="review-bottom-grid">-->
                        
    <!--                        <div class="side-card rounding">-->
    <!--                            <div class="review-step review-step-text">-->
    <!--                                <div class="step-icon-container step-1">-->
    <!--                                        <img src="assets/images/Gemini_Generated_Image_z3jbfvz3jbfvz3jb__1_-removebg-preview.png" -->
    <!--                                             alt="Verified Icon" -->
    <!--                                             width="24" height="24">-->
    <!--                                    </div>-->
    <!--                                <div>-->
    <!--                                    <strong>Checked Bill Eligibility</strong>-->
    <!--                                    <p>Confirm your bill qualifies- EverGrace covers medical,living expenses, memorial and school</p>-->
    <!--                                    <p>Remember you can only launch one Fundraiser per category(medical,living,memorial,school) each year.</p>-->
    <!--                                </div>-->
    <!--                            </div>-->
    <!--                        </div>-->
                        
    <!--                        <div class="side-card height-alignment" style="background: #fff8f1; ">-->
    <!--                            <div class="check_list_top_heading_2">-->
    <!--                                <img src="assets/images/Background_image_for_checklist_fundraiser_2.png">-->
    <!--                            </div>-->
    <!--                        </div>-->
                        
    <!--                    </div>-->
 
    <!--                        <div class=" round round_2">-->
    <!--                            <div class="review-step">-->
    <!--                                <div class="step-icon-container step-1">-->
    <!--                                    <img src="assets/images/Gemini_Generated_Image_z3jbfvz3jbfvz3jb__1_-removebg-preview.png" -->
    <!--                                         alt="Verified Icon" -->
    <!--                                         width="24" height="24">-->
    <!--                                </div>-->
                                    
    <!--                                <div>-->
    <!--                                    <strong>Gather Bills Details</strong>-->
    <!--                                    <p>Know the total amount of each bill.</p>-->
    <!--                                    <p>Have a clear photo or scan of every bill  you plan to cover.</p>-->
    <!--                                </div>-->
    <!--                            </div>-->
    <!--                        </div>-->

    <!--                    <div class=" round round_2">-->
    <!--                        <div class="review-step">-->
    <!--                                <div class="step-icon-container step-1">-->
    <!--                                    <img src="assets/images/Gemini_Generated_Image_z3jbfvz3jbfvz3jb__1_-removebg-preview.png" -->
    <!--                                         alt="Verified Icon" -->
    <!--                                         width="24" height="24">-->
    <!--                                </div>-->
    <!--                                <div>-->
    <!--                                    <strong>prepare your story</strong>-->
    <!--                                    <p>Think about how to share your reason for the Fundraiser.</p>-->
    <!--                                    <small>Come up with a title: consider Demographic.</small>-->
    <!--                                </div>-->
    <!--                        </div>-->
    <!--                    </div>-->
                        
    <!--                    <div class=" round round_2">-->
    <!--                        <div class="review-step">-->
    <!--                            <div class="step-icon-container step-1">-->
    <!--                                    <img src="assets/images/Gemini_Generated_Image_z3jbfvz3jbfvz3jb__1_-removebg-preview.png" -->
    <!--                                         alt="Verified Icon" -->
    <!--                                         width="24" height="24">-->
    <!--                                </div>-->
    <!--                            <div>-->
    <!--                                <strong>Know your Creator</strong>-->
    <!--                                <p>Have the provider and account information ready including the specific type of bill and who it's for</p>-->
    <!--                            </div>-->
    <!--                        </div>-->
    <!--                    </div>-->
                        
    <!--                    <div class=" round round_2">-->
    <!--                        <div class="review-step weidth-spacer_2">-->
    <!--                            <div class="step-icon-container step-1">-->
    <!--                                    <img src="assets/images/Gemini_Generated_Image_z3jbfvz3jbfvz3jb__1_-removebg-preview.png" -->
    <!--                                         alt="Verified Icon" -->
    <!--                                         width="24" height="24">-->
    <!--                                </div>-->
    <!--                            <div>-->
    <!--                                <strong>Document Each bill</strong>-->
    <!--                                <p>Get ready to upload an image or PDF of every single bill</p>-->
    <!--                                <p>Provide a clear picture for each bill your requested to fund</p>-->
    <!--                            </div>-->
    <!--                        </div>-->
    <!--                    </div>-->
                        
    <!--                    <div class=" round round_2">-->
    <!--                        <div class="review-step weidth-spacer_2">-->
    <!--                           <div class="step-icon-container step-1">-->
    <!--                                    <img src="assets/images/Gemini_Generated_Image_z3jbfvz3jbfvz3jb__1_-removebg-preview.png" -->
    <!--                                         alt="Verified Icon" -->
    <!--                                         width="24" height="24">-->
    <!--                                </div>-->
    <!--                            <div>-->
    <!--                                <strong>Consent To Verification</strong>-->
    <!--                                <p>test</p>-->
                                   
    <!--                            </div>-->
    <!--                        </div>-->
    <!--                    </div>-->
                                
    <!--                        <div class="footer_cta_section_btn_wrapper text-center mb-5 mt-5">-->
    <!--                             <a href="#">Begin Your Fundraiser</a>-->
    <!--                        </div>    -->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    <section class="helpful-tips-section py-4">
    <div class="container-xl">
        <div class="text-center">
            <h2 class="section-title"><?= htmlspecialchars($data['main_title'] ?? 'Checklist for Your Fundraiser') ?></h2>
            <p class="section-subtitle">
                <?= nl2br(htmlspecialchars($data['main_subtitle'] ?? '')) ?>
            </p>
        </div>

        <div class="tips-card trust-card">
            <div class="review-left">
                <div class="tips-card trust-card">
                    <div class="check_list_top_heading">
                        <img src="assets/images/check_list_background.png">
                        <h2><?= htmlspecialchars($data['main_title'] ?? '') ?></h2>
                    </div>
                    
                    <div class="review-bottom-grid">
                        <div class="side-card rounding">
                            <div class="review-step review-step-text">
                                <div class="step-icon-container step-1">
                                    <img src="assets/images/Gemini_Generated_Image_z3jbfvz3jbfvz3jb__1_-removebg-preview.png" 
                                         alt="Verified Icon" width="24" height="24">
                                </div>
                                <div>
                                    <strong><?= htmlspecialchars($data['step1_title'] ?? '') ?></strong>
                                    <p><?= nl2br(htmlspecialchars($data['step1_desc'] ?? '')) ?></p>
                                </div>
                            </div>
                        </div>
                    
                        <div class="side-card height-alignment" style="background: #fff8f1;">
                            <div class="check_list_top_heading_2">
                                <?php if(!empty($data['main_illustration'])): ?>
                                    <img src="assets/images/<?= $data['main_illustration'] ?>">
                                <?php else: ?>
                                    <img src="assets/images/Background_image_for_checklist_fundraiser_2.png">
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <?php for($i=2; $i<=6; $i++): 
                        $title = $data["step{$i}_title"] ?? '';
                        $desc = $data["step{$i}_desc"] ?? '';
                        if(!empty($title)):
                    ?>
                    <div class="round round_2">
                        <div class="review-step <?= ($i >= 5) ? 'weidth-spacer_2' : '' ?>">
                            <div class="step-icon-container step-1">
                                <img src="assets/images/Gemini_Generated_Image_z3jbfvz3jbfvz3jb__1_-removebg-preview.png" 
                                     alt="Verified Icon" width="24" height="24">
                            </div>
                            <div>
                                <strong><?= htmlspecialchars($title) ?></strong>
                                <p><?= nl2br(htmlspecialchars($desc)) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php 
                        endif;
                    endfor; 
                    ?>
                        
                    <!-- <div class="footer_cta_section_btn_wrapper text-center mb-5 mt-5">
                         <a href="#"><?= htmlspecialchars($data['btn_text'] ?? 'Begin Your Fundraiser') ?></a>
                    </div>     -->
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
