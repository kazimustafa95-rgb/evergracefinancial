<?php session_start(); ?>
<html>

<head>
    <?php $admin_page="0"; include('inc/links.php'); ?>
         <?php
    // DB connection
    // include 'db.php'; // Make sure this is included
    
    $page = 'Tips For Donors';
    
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
    
            <style> 
    
    
                .tips-card,
                .trust-card,
                .tips-card *,
                .trust-card * {
                    font-family: var(--font-family) !important;
                }
                    
                    
                    
                    .helpful-tips-section {
                    background: #fff4ea;
                }
                
                .section-title {
                    font-size: 41px;
                    font-weight: 700;
                    color: #2f4f4f;
                    font-family: var(--font4);
                }
                
                .section-subtitle {
                    max-width: 720px;
                    margin: 10px auto 0;
                    color: #353535;
                    font-size: 16px;
                    width: 600px;
                    font-family: var(--font-family);
                    font-size: 21.027px;
                }
                
                @media (max-width: 768px) {
                    .section-subtitle {
                        max-width: 100%;
                        font-size: 16px;
                    }
                }
                
                .spaces{
                    width:90%;
                }
                
                /* TIPS CARD */
                .tips-card {
                    background: #ffffff;
                    border-radius: 20px;
                    padding: 28px;
                
                    /* ✅ Soft border line */
                    border: 1px solid rgba(0,0,0,0.06);
                
                    /* ✅ Very light premium shadow */
                    box-shadow:
                        0 8px 24px rgba(0,0,0,0.04),
                        inset 0 0 0 1px rgba(255,255,255,0.7);
                }
                
                /* Heading inside card */
                .tips-card h4,
                .trust-card h4 {
                    color: #2f4f4f;
                    margin-bottom: 0px;
                    font-size: 32px;
                    font-weight: 500;
                }
                
                .tip-item,
                .faq-item {
                    margin-bottom: 14px;
                }
                
                .tip-item strong,
                .faq-item strong {
                    display: block;
                    font-size: 16px;
                    color: #000;
                }
                
                .tip-item p,
                .faq-item p {
                    font-size: 14px;
                    color: #555;
                    margin: 4px 0 0;
                }
                
                .example-text {
                    font-size: 14px;
                    color: #444;
                    margin-top: 10px;
                }
                
                .feel-good-box {
                    background: #f4f1eb;
                    border-radius: 18px;
                    padding: 24px;
                }
                
                .feel-good-box h5 {
                    font-size: 30px;
                    margin-bottom: 10px;
                    color: #2f4f4f;
                }
                
                .background_section {
                    background: #fff1e6;
                    border-radius: 30px;
                }
                
                /* TRUST CARD */
                .trust-card {
                    background: #fef8f5;
                    border-radius: 20px;
                    padding: 28px;
                    border: 1px solid #ffe3e399;
                    box-shadow: inset 0 0 0 1px #eeeeee99;
                    margin-top: 20px;
                    padding: 28px 28px 10px 28px;
                }
                
                .card-main-title {
                    font-size: 22px;
                    font-weight: 700;
                    color: #2f4f4f;
                    margin-bottom: 20px;
                     text-align: center; 
                }
                
                .icon-text {
                    display: flex;
                    gap: 14px;
                    margin-bottom: 18px;
                    /*justify-content: space-evenly;*/
                    align-items: center;
                }
                .icon-text-2 {
                    display: flex;
                    gap: 0px;
                    margin-bottom: 18px;
                    /* justify-content: space-evenly; */
                    align-items: center;
                }
                
                .icon-text .icon {
                    font-size: 45px;
                    /*background: #fff;*/
                    border-radius: 12px;
                    /*padding: 10px;*/
                    line-height: 1;
                    /*box-shadow: 0 4px 12px rgba(0,0,0,0.08);*/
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
                
                .feel-good-box.mt-4.text-center.spacess p {
                    width: 65%;
                    text-align: center;
                    margin: 0 auto;
                    padding-bottom: 15px;
                    font-size: 20px;
                }
                .browse-btn {
                    font-weight: 600;
                    border-radius: 20px;
                }
                
                /* WHERE YOUR DONATION GOES CARD */
                .where-card {
                    background: #fef8f5;
                    padding: 26px;
                }
                
                .where-header {
                    display: flex;
                    align-items: center;
                    gap: 20px;
                    margin-bottom: 16px;
                }
                
                .where-icon {
                    font-size: 36px;
                    background: #ffffff;
                    padding: 12px;
                    border-radius: 14px;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
                }
                
                .where-card h4 {
                    font-size: 26px;
                    font-weight: 500;
                    color: #2f4f4f;
                    margin: 0;
                }
                
                .where-text {
                    font-size: 22px;
                    font-weight: 500;
                    color: #2f4f4f;
                    margin-bottom: 8px;
                }
                
                .where-subtext {
                    font-size: 20px;
                    color: #555;
                    margin-bottom: 16px;
                }
                
                .where-example {
                    background: #f4f1eb;
                    padding: 14px 16px;
                    border-radius: 14px;
                }
                
                .where-example strong {
                    font-size: 18px;
                    color: #2f4f4f;
                }
                
                .where-example p {
                    margin: 6px 0 0;
                    font-size: 20px;
                    color: #555;
                }
                
                .updown {
                    line-height: 11px;
                }
                
                .updown p {
                    font-size: 22px;
                    font-weight: 400;
                    color: #2f4f4f;
                    margin-bottom: 8px;
                    line-height: 30px;
                }
                .spacesss p{
                    margin-left: 30px;
                }
                .img_Verified img{
                    width: 80px;
                    height:80px;
                }
                .img_Verified-2 img {
                    width: 100px;
                    height: 80px;
                }
                .styling h4{
                    font-size: 28px;
                    font-weight: 500 !important;
                    color: #2f4f4f;
                    margin: 0;
                }
                .spacing{
                    padding-bottom: 10px;
                }
                
                 @media (max-width: 768px) {
                    .trust-card {
                        background: #fef8f5;
                        border-radius: 20px;
                        padding: 28px;
                        border: 1px solid #ffe3e399;
                        box-shadow: inset 0 0 0 1px #eeeeee99;
                        margin-top: 20px;
                        padding: 10px 10px 10px 10px;
                    }
                    .icon-text p {
                        font-size: 17px;
                        color: #555;
                        margin: 4px 0 0;
                    }
                    .icon-text strong {
                        font-size: 20px;
                        font-weight: 500;
                        color: #2f4f4f;
                    }
                    .updown p {
                        font-size: 17px;
                        font-weight: 400;
                        color: #2f4f4f;
                        margin-bottom: 8px;
                        line-height: 30px;
                    }
                    .where-card h4 {
                        font-size: 20px;
                        font-weight: 500;
                        color: #2f4f4f;
                        margin: 0;
                    }
                    .img_Verified img {
                        width: 70px;
                        height: 70px;
                    }
                    .feel-good-box h5{
                        font-size: 20px;
                        margin-bottom: 10px;
                        color: #2f4f4f;
                    }
                    .feel-good-box.mt-4.text-center.spacess p {
                        width: 100%;
                        text-align: center;
                        margin: 0 auto;
                        padding-bottom: 15px;
                        font-size: 17px;
                    }
                }
            </style>
    
    
</head>

        <body style="background: #FDF3E7;">
            <?php include('inc/header.php'); ?>
        <?php /*
        $query = "SELECT * FROM tips_for_donors LIMIT 1";
        $result = mysqli_query($conn, $query);
        $tips = mysqli_fetch_assoc($result);
       */ ?>

<!--    <section class="helpful-tips-section background_section py-5">-->

<!--        <div class="container-xl">-->

        <!-- Heading -->
<!--            <div class="row mb-4 text-center">-->
<!--                <div class="col-12">-->
<!--                    <h2 class="section-title">Helpful Tips for Donors</h2>-->
<!--                    <p class="section-subtitle">-->
<!--                        Give confidently — every EverGrace fundraiser is verified and paid directly to the provider.-->
<!--                    </p>-->
<!--                </div>-->
<!--            </div>-->
<!--        <div class="tips-card trust-card">-->
<!--            <div class="row g-4">-->
                <!-- LEFT COLUMN -->
<!--                <h4 class="card-main-title">Why Donors Trust EverGrace</h4>-->
<!--                <div class="col-lg-6 col-md-12">-->
<!--                    <div class="tips-card trust-card">-->
<!--                        <div class="row">-->
<!--                            <div class="col-md-9">-->
                            
<!--                                <div class="icon-text">-->
<!--                                    <span class="icon img_Verified">-->
<!--                                        <img src="assets/images/Gemini_Generated_Image_dwpksidwpksidwpk-removebg-preview.png" -->
<!--                                             alt="Verified Icon" -->
<!--                                             width="24" height="24">-->
<!--                                    </span>-->
<!--                                    <div>-->
<!--                                        <strong>Verified bills only</strong>-->
<!--                                        <p>Every fundraiser is reviewed before it goes live.</p>-->
<!--                                    </div>-->
<!--                                </div>-->

<!--                                <div class="icon-text">-->
<!--                                    <span class="icon img_Verified">-->
<!--                                        <img src="assets/images/Gemini_Generated_Image_i2yao5i2yao5i2ya-removebg-preview.png" -->
<!--                                             alt="Hand Icon" -->
<!--                                             width="24" height="24">-->
<!--                                    </span>-->
<!--                                    <div>-->
<!--                                        <strong>Clear categories</strong>-->
<!--                                        <p>Medical, living expenses, memorials, and schooling.</p>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            </div>-->
                            <!-- RIGHT -->
<!--                        </div>-->
<!--                    </div>-->

<!--                        <div class="tips-card trust-card">-->
<!--                            <h4 class="card-main-title spacing">How to choose a fundraiser</h4>-->
<!--                            <div class="col-md-12 spaces">-->
<!--                                <div class="icon-text">-->
<!--                                    <span class="icon img_Verified">-->
<!--                                            <img src="assets/images/Gemini_Generated_Image_vhu0kwvhu0kwvhu0-removebg-preview.png" -->
<!--                                                 alt="Search Icon" -->
<!--                                                 width="24" height="24">-->
<!--                                        </span>-->
<!--                                    <div>-->
<!--                                        <strong>Read the bill details</strong>-->
<!--                                        <p>See exactly what the donation will pay.</p>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="icon-text">-->
<!--                                    <span class="icon img_Verified">-->
<!--                                            <img src="assets/images/Gemini_Generated_Image_dgjswhdgjswhdgjs-removebg-preview.png" -->
<!--                                                 alt="Book Icon" -->
<!--                                                 width="24" height="24">-->
<!--                                        </span>-->
<!--                                    <div>-->
<!--                                        <strong>Look for verification</strong>-->
<!--                                        <p>All posted bills are reviewed by our team.</p>-->
<!--                                    </div>-->
<!--                                </div>-->
    
<!--                                <div class="icon-text">-->
<!--                                    <span class="icon img_Verified">-->
<!--                                            <img src="assets/images/b9a7cccb-7a30-45f4-b064-7434389f2435-removebg-preview.png" -->
<!--                                                 alt="Book Icon" -->
<!--                                                 width="24" height="24">-->
<!--                                        </span>-->
<!--                                    <div>-->
<!--                                        <strong>Give where it matters most</strong>-->
<!--                                        <p>Some fundraisers list multiple bills — choose your impact.</p>-->
<!--                                    </div>-->
<!--                                </div>-->
    
<!--                                <div class="icon-text">-->
<!--                                    <span class="icon img_Verified">-->
<!--                                            <img src="assets/images/Gemini_Generated_Image_fcnf38fcnf38fcnf-removebg-preview.png" -->
<!--                                                 alt="Book Icon" -->
<!--                                                 width="24" height="24">-->
<!--                                        </span>-->
<!--                                    <div>-->
<!--                                        <strong>Filter by category</strong>-->
<!--                                        <p>Support medical, housing, memorial, or education costs.</p>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                        <div class="feel-good-box mt-4 text-center spacess">-->
<!--                            <h5>Feel Good About Giving</h5>-->
<!--                            <p>-->
<!--                                Every EverGrace donation is verified, transparent, and purposeful.-->
<!--                            </p>-->
<!--                            <a href="#" class="btn btn-warning px-4 browse-btn">Browse Verified Fundraisers</a>-->
<!--                        </div>-->
<!--                </div>-->
                <!-- RIGHT COLUMN -->
<!--                <div class="col-lg-6 col-md-12">-->
<!--                    <div class="tips-card trust-card">-->
<!--                        <div class="col-md-12">-->
<!--                            <div class="icon-text">-->
<!--                                <span class="icon img_Verified">-->
<!--                                        <img src="assets/images/Gemini_Generated_Image_7gi6eh7gi6eh7gi6-removebg-preview.png" -->
<!--                                             alt="Book Icon" -->
<!--                                             width="24" height="24">-->
<!--                                    </span>-->
<!--                                <div>-->
<!--                                    <strong>Paid directly to providers</strong>-->
<!--                                    <p>Donations <span style="font-weight: 600;">never go </span>into personal bank accounts.</p>-->
<!--                                </div>-->
<!--                            </div>-->

<!--                            <div class="icon-text">-->
<!--                                <span class="icon img_Verified">-->
<!--                                        <img src="assets/images/Gemini_Generated_Image_seftfsseftfsseft-removebg-preview.png" -->
<!--                                             alt="Book Icon" -->
<!--                                             width="24" height="24">-->
<!--                                    </span>-->
<!--                                <div>-->
<!--                                    <strong>No surprises</strong>-->
<!--                                    <p>You see what’s being paid — and how your gift helps.</p>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    <div class="tips-card trust-card where-card">-->
<!--                        <div class="where-header">-->
<!--                            <span class="icon img_Verified">-->
<!--                                        <img src="assets/images/a32790fe-e11b-4a0e-a3ad-289e3f1cde99-removebg-preview.png" -->
<!--                                             alt="Book Icon" -->
<!--                                             width="24" height="24">-->
<!--                                    </span>-->
<!--                            <div class="updown">-->
<!--                                <h4>Where Your Donation Goes</h4><br>-->
<!--                                <p>-->
<!--                                    Your donation pays a <span style="font-weight: 600;">specific, </span> documented bill.-->
<!--                                </p>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                        <p class="where-subtext">-->
<!--                            EverGrace sends funds directly to the creditor, not the individual.-->
<!--                        </p>-->

<!--                        <div class="where-example">-->
<!--                            <p><strong>Example: </strong>A $50 donation helps pay a verified hospital bill.</p>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    <div class="tips-card trust-card">-->
<!--                        <div class="col-md-12">-->

<!--                            <div class="icon-text-2">-->
<!--                                <span class="icon img_Verified-2">-->
<!--                                        <img src="assets/images/Gemini_Generated_Image_ik2414ik2414ik24-removebg-preview.png" -->
<!--                                             alt="Book Icon" -->
<!--                                             width="24" height="24">-->
<!--                                    </span>-->
                                
<!--                                <div class="styling">-->
<!--                                    <h4>Q. Common Donor Questions</h4>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                            <div class="icon-text spacesss">-->
<!--                                <div>-->
<!--                                    <strong>Q. How do I know bills are real?</strong>-->
<!--                                    <p>They’re reviewed before the fundraiser is approved.</p>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                            <div class="icon-text spacesss">-->
<!--                                <div>-->
<!--                                    <strong>Q. Does the money go to the person?</strong>-->
<!--                                    <p>No. Payments go directly to the provider.</p>-->
<!--                                </div>-->
<!--                            </div>-->

<!--                            <div class="icon-text spacesss">-->
<!--                            <div>-->
<!--                                    <strong>Q. Can I see how funds are used?</strong>-->
<!--                                    <p>Yes. Fundraiser pages show bill progress and payments.</p>-->
<!--                                </div>-->
<!--                            </div>-->

<!--                        </div>-->
<!--                    </div>-->

<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->

<!--</section>-->


<?php
$query  = "SELECT * FROM content_helpful_tips_for_donors ORDER BY id ASC LIMIT 1";
$result = mysqli_query($conn, $query);
$tips   = mysqli_fetch_assoc($result) ?: [];
?>
<section class="helpful-tips-section background_section py-5">
  <div class="container-xl">

    <!-- Heading -->
    <div class="row mb-4 text-center">
      <div class="col-12">
        <h2 class="section-title">
          <?= htmlspecialchars($tips['main_title'] ?? 'Helpful Tips for Donors') ?>
        </h2>
        <p class="section-subtitle">
          <?= htmlspecialchars($tips['main_subtitle'] ?? 'Give confidently — every EverGrace fundraiser is verified and paid directly to the provider.') ?>
        </p>
      </div>
    </div>

    <div class="tips-card trust-card">
      <div class="row g-4">

        <!-- Section heading (Why Donors Trust EverGrace) -->
        <h4 class="card-main-title">
          <?= htmlspecialchars($tips['section_heading'] ?? 'Why Donors Trust EverGrace') ?>
        </h4>

        <!-- LEFT COLUMN -->
        <div class="col-lg-6 col-md-12">

          <!-- Trust left two boxes (Box1, Box2) -->
          <div class="tips-card trust-card">
            <div class="row">
              <div class="col-md-9">

                <!-- Box 1 -->
                <div class="icon-text">
                  <span class="icon img_Verified">
                    <img
                      src="/assets/images/<?= htmlspecialchars($tips['trust_box1_icon'] ?? '') ?>"
                      alt=""
                      width="24" height="24"
                      onerror="this.style.display='none';"
                    >
                  </span>
                  <div>
                    <strong><?= htmlspecialchars($tips['trust_box1_title'] ?? '') ?></strong>
                    <p><?= htmlspecialchars($tips['trust_box1_desc'] ?? '') ?></p>
                  </div>
                </div>

                <!-- Box 2 -->
                <div class="icon-text">
                  <span class="icon img_Verified">
                    <img
                      src="/assets/images/<?= htmlspecialchars($tips['trust_box2_icon'] ?? '') ?>"
                      alt=""
                      width="24" height="24"
                      onerror="this.style.display='none';"
                    >
                  </span>
                  <div>
                    <strong><?= htmlspecialchars($tips['trust_box2_title'] ?? '') ?></strong>
                    <p><?= htmlspecialchars($tips['trust_box2_desc'] ?? '') ?></p>
                  </div>
                </div>

              </div>
            </div>
          </div>

          <!-- How to choose section -->
          <div class="tips-card trust-card">
            <h4 class="card-main-title spacing">
              <?= htmlspecialchars($tips['choose_heading'] ?? 'How to choose a fundraiser') ?>
            </h4>

            <div class="col-md-12 spaces">

              <?php for ($i=1; $i<=4; $i++): 
                $t = $tips["choose_step{$i}_title"] ?? '';
                $d = $tips["choose_step{$i}_desc"] ?? '';
                $ic = $tips["choose_step{$i}_icon"] ?? '';
                if ($t === '' && $d === '' && $ic === '') continue; // skip empty step
              ?>
                <div class="icon-text">
                  <span class="icon img_Verified">
                    <img
                      src="/assets/images/<?= htmlspecialchars($ic) ?>"
                      alt=""
                      width="24" height="24"
                      onerror="this.style.display='none';"
                    >
                  </span>
                  <div>
                    <strong><?= htmlspecialchars($t) ?></strong>
                    <p><?= htmlspecialchars($d) ?></p>
                  </div>
                </div>
              <?php endfor; ?>

            </div>
          </div>

          <!-- Feel Good CTA (bottom columns in your screenshot) -->
          <div class="feel-good-box mt-4 text-center spacess">
            <h5><?= htmlspecialchars($tips['bottom_cta_title'] ?? 'Feel Good About Giving') ?></h5>
            <p><?= htmlspecialchars($tips['bottom_cta_desc'] ?? 'Every EverGrace donation is verified, transparent, and purposeful.') ?></p>

            <?php if (!empty($tips['bottom_button_text'])): ?>
              <a href="/fundraiser.php" class="btn btn-warning px-4 browse-btn">
                <?= htmlspecialchars($tips['bottom_button_text']) ?>
              </a>
            <?php endif; ?>
          </div>

        </div>

        <!-- RIGHT COLUMN -->
        <div class="col-lg-6 col-md-12">

          <!-- Trust right two boxes (Box3, Box4) -->
          <div class="tips-card trust-card">
            <div class="col-md-12">

              <!-- Box 3 -->
              <div class="icon-text">
                <span class="icon img_Verified">
                  <img
                    src="/assets/images/<?= htmlspecialchars($tips['trust_box3_icon'] ?? '') ?>"
                    alt=""
                    width="24" height="24"
                    onerror="this.style.display='none';"
                  >
                </span>
                <div>
                  <strong><?= htmlspecialchars($tips['trust_box3_title'] ?? '') ?></strong>
                  <p><?= htmlspecialchars($tips['trust_box3_desc'] ?? '') ?></p>
                </div>
              </div>

              <!-- Box 4 -->
              <div class="icon-text">
                <span class="icon img_Verified">
                  <img
                    src="/assets/images/<?= htmlspecialchars($tips['trust_box4_icon'] ?? '') ?>"
                    alt=""
                    width="24" height="24"
                    onerror="this.style.display='none';"
                  >
                </span>
                <div>
                  <strong><?= htmlspecialchars($tips['trust_box4_title'] ?? '') ?></strong>
                  <p><?= htmlspecialchars($tips['trust_box4_desc'] ?? '') ?></p>
                </div>
              </div>

            </div>
          </div>

          <!-- Where your donation goes -->
         <div class="tips-card trust-card where-card">
    <div class="where-header">
        <span class="icon img_Verified">
            <img 
                src="assets/images/<?= htmlspecialchars($tips['donation_icon'] ?? '') ?>" 
                alt="Icon" 
                width="24" height="24"
                onerror="this.src='assets/images/default-icon.png';"
            >
        </span>
        <div class="updown">
            <h4><?= htmlspecialchars($tips['donation_heading'] ?? 'Where Your Donation Goes') ?></h4>
            <p>
                <?= nl2br(htmlspecialchars($tips['donation_desc'] ?? 'Your donation pays a specific, documented bill.')) ?>
            </p>
        </div>
    </div>

    <?php if (!empty($tips['donation_subtext'])): ?>
        <p class="where-subtext">
            <?= htmlspecialchars($tips['donation_subtext']) ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($tips['donation_example_text'])): ?>
        <div class="where-example">
            <p><strong>Example: </strong><?= htmlspecialchars($tips['donation_example_text']) ?></p>
        </div>
    <?php endif; ?>
</div>

          <!-- FAQ -->
          <div class="tips-card trust-card">
            <div class="col-md-12">

              <div class="icon-text-2">
                <span class="icon img_Verified-2">
                  <img
                    src="/assets/images/<?= htmlspecialchars($tips['faq_icon'] ?? '') ?>"
                    alt=""
                    width="24" height="24"
                    onerror="this.style.display='none';"
                  >
                </span>
                <div class="styling">
                  <h4><?= htmlspecialchars($tips['faq_heading'] ?? 'Q. Common Donor Questions') ?></h4>
                </div>
              </div>

              <?php for ($q=1; $q<=3; $q++): 
                $qq = $tips["faq{$q}_q"] ?? '';
                $aa = $tips["faq{$q}_a"] ?? '';
                if ($qq === '' && $aa === '') continue;
              ?>
                <div class="icon-text spacesss">
                  <div>
                    <strong><?= htmlspecialchars($qq) ?></strong>
                    <p><?= htmlspecialchars($aa) ?></p>
                  </div>
                </div>
              <?php endfor; ?>

            </div>
          </div>

        </div><!-- /Right column -->

      </div>
    </div>

  </div>
</section>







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