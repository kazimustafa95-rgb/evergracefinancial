<html>

<head>

    <?php $admin_page="0"; include('inc/links.php'); ?>
         <?php
    // DB connection
    // include 'db.php'; // Make sure this is included
    
    $page = 'Bills We Cover';
    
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
    <?php
        // Fetch CMS content
        $billsData = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM content_bills_we_cover LIMIT 1"));

        // Card defaults (used when CMS fields are empty)
        $defaultCards = [
            1 => [
                'title' => 'Medical',
                'desc'  => "General Medical\nCancer Treatment\nMental Health\nChildren's Medical\nChronic Conditions\nInjury Recovery\nVeterinary\nAnd More",
                'img'   => 'assets/images/medical_before_20250926_202328_1b9704fd.png'
            ],
            2 => [
                'title' => 'Living Expenses',
                'desc'  => "Mortgage or Rent\nVehicle Loans\nUtility Bills (Electric, Water, Gas)\nAnd other Essential",
                'img'   => 'assets/images/living_before_20260127_211032_1c4e6c84.png'
            ],
            3 => [
                'title' => 'Memorial',
                'desc'  => "Family or Loved One\nFuneral Costs\nBurial or Cremation\nPet Memorials",
                'img'   => 'assets/images/memorial_before_20250926_202328_c7f9aeff.png'
            ],
            4 => [
                'title' => 'School',
                'desc'  => "Tuition Fees\nStudent Loans\nBooks & Supplies\nExams & Licensing",
                'img'   => 'assets/images/schooling_before_20251013_184523_f015c568.png'
            ],
        ];

        // Normalize card content from DB with fallbacks
        $billCards = [];
        for ($i = 1; $i <= 4; $i++) {
            $titleFromDb = trim($billsData["box{$i}_title"] ?? '');
            $descFromDb  = trim($billsData["box{$i}_desc"] ?? '');
            $imgFromDb   = trim($billsData["box{$i}_img"] ?? '');

            $imgPath = $imgFromDb ? 'assets/images/' . $imgFromDb : '';
            if ($imgPath && !file_exists($imgPath)) {
                // Fallback to default if uploaded image missing on disk
                $imgPath = '';
            }

            $billCards[] = [
                'title' => $titleFromDb !== '' ? $titleFromDb : $defaultCards[$i]['title'],
                'desc'  => $descFromDb  !== '' ? $descFromDb  : $defaultCards[$i]['desc'],
                'img'   => $imgPath      !== '' ? $imgPath     : $defaultCards[$i]['img'],
            ];
        }

        $ctaUrl = !empty($billsData['website_url']) ? $billsData['website_url'] : '#';
        $mainIllustration = (!empty($billsData['main_illustration']) && file_exists('assets/images/' . $billsData['main_illustration']))
            ? 'assets/images/' . $billsData['main_illustration']
            : '';
        $checklistImg = (!empty($billsData['checklist_image']) && file_exists('assets/images/' . $billsData['checklist_image']))
            ? 'assets/images/' . $billsData['checklist_image']
            : '';
    ?>
    
    
    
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
                    max-width: 790px;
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
                    margin-bottom: 50px;
                    margin-left: 20px;
                    /* Thoda side se margin taaki circle cut na ho */
                }
                
                /* Dotted line strictly center aligned behind numbers */
                .review-left::before {
                    content: "";
                    position: absolute;
                    left: 60px;
                    top: 40px;
                    bottom: 50px;
                    width: 2px;
                    border-left: 2px dashed #cfd8d3;
                    z-index: 1;
                }
                
                .review-step {
                    display: flex;
                    align-items: flex-start;
                    gap: 25px;
                    margin-bottom: 40px;
                    position: relative;
                    z-index: 2;
                    /* Content line ke upar rahega */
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
                    /* Border zaroori hai taaki line number ke beech mein nazar na aaye */
                    border: 4px solid #fff;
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
                    gap: 14px;
                    margin-bottom: 18px;
                    /*justify-content: space-evenly;*/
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
                
                
                
                
                
                
                
                
                
   .bills-cover-section {
    background: #fff6ee;
}

.bill-card {
    background: #fff1e6;
    border-radius: 18px;
    padding: 28px 22px 32px;
    height: 100%;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.06);
}

.bill-image-wrap {
    background: #fff1e6;
    border-radius: 16px;
    padding: 1px;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.bill-image-wrap img {
    max-width: 100%;
    height: 200px;
    object-fit: contain;
}

.bill-card h5 {
    font-weight: 700;
    margin-bottom: 16px;
    font-size: 24px;
    color: var(--dark-text);
    font-family: var(--font-family) !important;
}

.bill-card ul {
    list-style: none;
    padding: 0;
    margin: 0;
    text-align: left;
}

.bill-card ul li {
    font-size: 20px;
    color: #555;
    margin-bottom: 13px;
    padding-left: 30px;
    position: relative;
    font-family: var(--font-family) !important;
}

.bill-card ul li::before {
    content: "\2713";
    position: absolute;
    left: 0;
    color: #3aa17e;
    font-weight: 700;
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
                            left: 19px;
                        }
                    
                        .review-step span {
                            width: 36px;
                            height: 36px;
                            font-size: 15px;
                        }
                    }
                
                </style>
    
</head>

<body style="background: #FDF3E7;">
    <?php include('inc/header.php'); ?>
    <?php
    $query = "SELECT * FROM how_we_protect_doners LIMIT 1";
    $result = mysqli_query($conn, $query);
    $tips = mysqli_fetch_assoc($result);
    ?>



    <!--<section class="Top_banner_for_inner_pages">-->
    <!--    <div class="container-xl">-->
    <!--        <div class="row">-->
    <!--            <div class="col-12">-->
    <!--                <h1>-->
    <!--                    <span class="text-white"><?= htmlspecialchars($tips['white_heading'] ?? 'Tips for') ?> </span>-->
    <!--                    <?= htmlspecialchars($tips['yellow_heading'] ?? 'Donors') ?>-->
    <!--                </h1>-->
    <!--                <p><?= htmlspecialchars($tips['main_content'] ?? '') ?></p>-->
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

        <style>
            .footer_cta_section_btn_wrapper a {
                border-radius: 50px;
                padding: 12px 68px;
                background: #facc15;
                font-family: var(--font-family);
                font-weight: 600;
                font-size: 20px;
                text-align: center;
                color: #3c6e71;
                text-decoration: none;
                margin: 0px 10px;
            }
        </style>

    <?php
        function eg_render_bullets($desc) {
            $items = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $desc ?? '')));
            if (!$items) return '<li>Details coming soon.</li>';
            $html = '';
            foreach ($items as $item) {
                $html .= '<li>'.htmlspecialchars($item).'</li>';
            }
            return $html;
        }
    ?>
    <section class="bills-cover-section py-5">
    <div class="container-xl">

        <div class="text-center mb-5">
            <h2 class="section-title"><?= htmlspecialchars($billsData['main_title'] ?? 'Bills We Cover'); ?></h2>
            <p class="section-subtitle">
                <?= nl2br(htmlspecialchars($billsData['main_description'] ?? '')); ?>
            </p>
        </div>

        <div class="row g-4 mb-5">
            <?php foreach ($billCards as $card): ?>
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="bill-card">
                        <div class="bill-image-wrap">
                            <img src="<?= htmlspecialchars($card['img']); ?>" alt="<?= htmlspecialchars($card['title']); ?>">
                        </div>
                        <h5><?= htmlspecialchars($card['title']); ?></h5>
                        <ul>
                            <?= eg_render_bullets($card['desc']); ?>
                        </ul>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mb-5">
            <p class="section-subtitle">
                <?= nl2br(htmlspecialchars($billsData['bottom_text'] ?? "Don't see your bill? Read more about acceptable bills to make sure EverGrace is the right fit for your fundraiser.")); ?>
            </p>
            <?php if (!empty($billsData['bottom_desc'])): ?>
                <p class="section-subtitle" style="font-size: 18px;">
                    <?= nl2br(htmlspecialchars($billsData['bottom_desc'])); ?>
                </p>
            <?php endif; ?>
        </div>

        <?php if (!empty($checklistImg)): ?>
            <div class="d-flex justify-content-center mb-3">
                <img src="<?= htmlspecialchars($checklistImg); ?>" alt="Checklist icon" style="max-height:80px;" loading="lazy">
            </div>
        <?php endif; ?>

        <?php if (!empty($mainIllustration)): ?>
            <div class="text-center mb-4">
                <img src="<?= htmlspecialchars($mainIllustration); ?>" alt="Bills illustration" class="img-fluid" style="max-height:340px;" loading="lazy">
            </div>
        <?php endif; ?>

        <div class="footer_cta_section_btn_wrapper text-center mb-5">
            <?php
                // Fall back to donee.php (the create-fundraiser wizard) if the CTA URL
                // from the cms is empty or set to '#'.
                $effectiveCta = (!empty($ctaUrl) && $ctaUrl !== '#') ? $ctaUrl : 'donee.php';
                $isExternal   = (strpos($effectiveCta, 'http') === 0);
            ?>
            <a href="<?= htmlspecialchars($effectiveCta); ?>" <?= $isExternal ? 'target="_blank" rel="noopener"' : ''; ?>>Begin Your Fundraiser</a>
        </div>

    </div>
</section>


    <?php // Get Started Today (green) section intentionally omitted on Bills We Cover —
          // Mark wants only the sand-colored "Begin Your Fundraiser" CTA above to remain.
    ?>
    <?php // include('inc/footer_top.php'); ?>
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
