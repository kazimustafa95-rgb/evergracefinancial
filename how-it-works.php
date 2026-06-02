<?php session_start(); ?>
<html>

<head>

    <?php $admin_page="0"; include('inc/links.php'); ?>
         <?php
    // DB connection
    // include 'db.php'; // Make sure this is included
    
    $page = 'How It Works';
    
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
</head>
<style>
    .accordion-button::after {
        display: none;
    }


    .accordion-button {
        padding-right: 1.75rem;
    }

    .accordion-button:not(.collapsed) {

        box-shadow: none;
    }
</style>
<body class="howItWorks" style="background: #FDF3E7;">
    <?php include('inc/header.php'); ?>
     <?php 
                     // Check if data exists
                    $Q = "SELECT * FROM how_it_works LIMIT 1";
                    $check = mysqli_query($conn, $Q);
                     $row=mysqli_fetch_assoc($check);
                     ?> 
    <section class="Top_banner_for_inner_pages styling_heading">
        <div class="container-xl">
            <div class="row">
                <div class="col-12">
                    <h1><?php echo $row['main_heading'] ?></h1>
                    <p><?php echo $row['main_content'] ?></p>
                </div>
            </div>
        </div>
    </section>
    <!--<section class="top_heading_section">-->
    <!--    <div class="container-xl">-->
    <!--        <div class="row">-->
    <!--            <div class="col-xxl-12">-->
    <!--                <h1 class="Top_heading">How it works</h1>-->
    <!--                <p class="top_paragraph">Mobile banking differs from mobile payments, which involves the use of a mobile<br> device</p>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    <section class="how_it_works_steps_section mt-5">
        <div class="step_right_side_image flex-column-reverc ">
            <div class="col-md-3 step_left_content">
                <h1><?php echo $row['heading_one'] ?></h1>
                <p><?php echo $row['content_one'] ?></p>
            </div>
               <div class="col-md-3 p-0 ">
                <img src="portal/<?php echo $row['image_one'] ?>" alt="">
            </div>
            <div class="col-md-3 right_side_image d-smm-none">
                <svg width="172" height="234" viewBox="0 0 172 234" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M155.714 16V0L171.286 0V16L155.714 16ZM124.571 16V0L140.143 0V16L124.571 16ZM93.4286 16V0L109 0V16L93.4286 16ZM62.2857 16V0L77.8571 0V16L62.2857 16ZM31.1429 16L31.1429 0L46.7143 0V16L31.1429 16ZM0 16L0 0L15.5714 0L15.5714 16L0 16Z" fill="#284B63" />
                  <path d="M155 218L171 218L171 233.571L155 233.571L155 218ZM155 186.857L171 186.857L171 202.429L155 202.429L155 186.857ZM155 155.714L171 155.714L171 171.286L155 171.286L155 155.714ZM155 124.571L171 124.571L171 140.143L155 140.143L155 124.571ZM155 93.4286L171 93.4286L171 109L155 109L155 93.4286ZM155 62.2857L171 62.2857L171 77.8572L155 77.8572L155 62.2857ZM155 31.1429L171 31.1429L171 46.7143L155 46.7143L155 31.1429ZM155 -6.99382e-07L171 0L171 15.5714L155 15.5714L155 -6.99382e-07Z" fill="#284B63" />
                </svg>
            </div>
            <div class="col-md-3">
                
            </div>
        </div>
    </section>
    <section class="how_it_works_steps_section mt-0">
        
        <div class="step_right_side_image flex-column-reverce">
            <div class="col-md-3">
                
            </div>
            <div class="col-md-3 left_side_image d-smm-none">
                <svg width="172" height="234" viewBox="0 0 172 234" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15.5715 16L15.5715 -1.3613e-05L4.57764e-05 -1.49743e-05L4.43776e-05 16L15.5715 16ZM46.7143 16L46.7143 -1.08904e-05L31.1429 -1.22517e-05L31.1429 16L46.7143 16ZM77.8572 16L77.8572 -8.16778e-06L62.2858 -9.52908e-06L62.2858 16L77.8572 16ZM109 16L109 -5.44519e-06L93.4286 -6.80649e-06L93.4286 16L109 16ZM140.143 16L140.143 -2.72259e-06L124.571 -4.08389e-06L124.571 16L140.143 16ZM171.286 16L171.286 0L155.714 -1.3613e-06L155.714 16L171.286 16Z" fill="#284B63" />
                  <path d="M16.2857 218L0.285757 218L0.285756 233.571L16.2857 233.571L16.2857 218ZM16.2857 186.857L0.285758 186.857L0.285758 202.429L16.2857 202.429L16.2857 186.857ZM16.2857 155.714L0.28576 155.714L0.285759 171.286L16.2857 171.286L16.2857 155.714ZM16.2857 124.571L0.285761 124.571L0.28576 140.143L16.2857 140.143L16.2857 124.571ZM16.2857 93.4286L0.285763 93.4286L0.285762 109L16.2857 109L16.2857 93.4286ZM16.2857 62.2857L0.285764 62.2857L0.285763 77.8572L16.2857 77.8572L16.2857 62.2857ZM16.2858 31.1429L0.285765 31.1429L0.285765 46.7143L16.2858 46.7143L16.2858 31.1429ZM16.2858 6.99382e-07L0.285767 0L0.285766 15.5714L16.2858 15.5714L16.2858 6.99382e-07Z" fill="#284B63" />
                </svg>
            </div>
              <div class="col-md-3 step_left_content">
                <h1><?php echo $row['heading_two'] ?></h1>
                <p><?php echo $row['content_two'] ?></p>
            </div>
            <div class="col-md-3">
               <img src="portal/<?php echo $row['image_two'] ?>" alt="">
            </div>
          
        </div>
    </section>
    <section class="how_it_works_steps_section mt-0">
        <div class="step_right_side_image">
            <div  class="col-md-3 step_left_content">
                <h1><?php echo $row['heading_three'] ?></h1>
                <p><?php echo $row['content_three'] ?></p>
            </div>
            <div  class="col-md-3">
                <img src="portal/<?php echo $row['image_three'] ?>" alt="">
            </div>
              <div class="col-md-3 right_side_image d-smm-none">
                <svg width="172" height="234" viewBox="0 0 172 234" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M155.714 16V0L171.286 0V16L155.714 16ZM124.571 16V0L140.143 0V16L124.571 16ZM93.4286 16V0L109 0V16L93.4286 16ZM62.2857 16V0L77.8571 0V16L62.2857 16ZM31.1429 16L31.1429 0L46.7143 0V16L31.1429 16ZM0 16L0 0L15.5714 0L15.5714 16L0 16Z" fill="#284B63" />
                  <path d="M155 218L171 218L171 233.571L155 233.571L155 218ZM155 186.857L171 186.857L171 202.429L155 202.429L155 186.857ZM155 155.714L171 155.714L171 171.286L155 171.286L155 155.714ZM155 124.571L171 124.571L171 140.143L155 140.143L155 124.571ZM155 93.4286L171 93.4286L171 109L155 109L155 93.4286ZM155 62.2857L171 62.2857L171 77.8572L155 77.8572L155 62.2857ZM155 31.1429L171 31.1429L171 46.7143L155 46.7143L155 31.1429ZM155 -6.99382e-07L171 0L171 15.5714L155 15.5714L155 -6.99382e-07Z" fill="#284B63" />
                </svg>
            </div>
            <div  class="col-md-3">
                
            </div>
        </div>
    </section>
    <section class="how_it_works_steps_section mt-0">
        <div class="step_right_side_image flex-column-reverce">
            <div  class="col-md-3">
            
            </div>
     <div class="col-md-3 left_side_image d-smm-none">
                <svg width="172" height="234" viewBox="0 0 172 234" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15.5715 16L15.5715 -1.3613e-05L4.57764e-05 -1.49743e-05L4.43776e-05 16L15.5715 16ZM46.7143 16L46.7143 -1.08904e-05L31.1429 -1.22517e-05L31.1429 16L46.7143 16ZM77.8572 16L77.8572 -8.16778e-06L62.2858 -9.52908e-06L62.2858 16L77.8572 16ZM109 16L109 -5.44519e-06L93.4286 -6.80649e-06L93.4286 16L109 16ZM140.143 16L140.143 -2.72259e-06L124.571 -4.08389e-06L124.571 16L140.143 16ZM171.286 16L171.286 0L155.714 -1.3613e-06L155.714 16L171.286 16Z" fill="#284B63" />
                  <path d="M16.2857 218L0.285757 218L0.285756 233.571L16.2857 233.571L16.2857 218ZM16.2857 186.857L0.285758 186.857L0.285758 202.429L16.2857 202.429L16.2857 186.857ZM16.2857 155.714L0.28576 155.714L0.285759 171.286L16.2857 171.286L16.2857 155.714ZM16.2857 124.571L0.285761 124.571L0.28576 140.143L16.2857 140.143L16.2857 124.571ZM16.2857 93.4286L0.285763 93.4286L0.285762 109L16.2857 109L16.2857 93.4286ZM16.2857 62.2857L0.285764 62.2857L0.285763 77.8572L16.2857 77.8572L16.2857 62.2857ZM16.2858 31.1429L0.285765 31.1429L0.285765 46.7143L16.2858 46.7143L16.2858 31.1429ZM16.2858 6.99382e-07L0.285767 0L0.285766 15.5714L16.2858 15.5714L16.2858 6.99382e-07Z" fill="#284B63" />
                </svg>
            </div>
                <div class="step_left_content col-md-3">
                <h1><?php echo $row['heading_four'] ?></h1>
                <p><?php echo $row['content_four'] ?></p>
            </div>
            <div  class="col-md-3">
               <img src="portal/<?php echo $row['image_four'] ?>" alt="">
            </div>
        
        </div>
    </section>
    <section class="how_it_works_steps_section mt-0">
        <div class="step_right_side_image">
            <div  class="col-md-3 step_left_content">
                <h1><?php echo $row['heading_five'] ?></h1>
                <p><?php echo $row['content_five'] ?></p>
            </div>
            <div  class="col-md-3">
                <img src="portal/<?php echo $row['image_five'] ?>" alt="">
            </div>
            <div  class="col-md-3 last_step_image d-smm-none">
             <img src="assets/images/last.png" alt="">
            </div>
             <div  class="col-md-3">
             
            </div>
        </div>
        <div class="last_View_more_link_wrapper">
            <!--<a href="how-it-works.php">View more...</a>-->
        </div>
    </section>
    <?php
// Database connection assumed via $conn

// Get main FAQ section heading/content
$faq_section = mysqli_query($conn, "SELECT * FROM faq_section WHERE id = 1");
$section_data = mysqli_fetch_assoc($faq_section);

// Get all FAQs
$faq_items = mysqli_query($conn, "SELECT * FROM faqs ORDER BY id ASC");
?>
    <section class="top_heading_section" style="background:#C1D0D1;">
        <div class="container-xl">
            <div class="row">
                <div class="col-xxl-12">
                    <h1 class="Top_heading"><?php echo $section_data['heading'] ?? 'Frequently Asked Questions'; ?></h1>
                    <p class="top_paragraph"> <?php echo nl2br($section_data['content'] ?? ''); ?></p>
                </div>
            </div>
        </div>
    </section>
    <section class="faq-section pt-3">
        <div class="container">

            <div class="w-lg-50 mx-auto">
                        <div class="accordion accordion-flush" id="accordionExample">

                <?php
                $counter = 1;
                while ($faq = mysqli_fetch_assoc($faq_items)) {
                    $collapseId = "coll" . $counter;
                    $headingId = "heading" . $counter;
                    ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="<?php echo $headingId; ?>">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#<?php echo $collapseId; ?>" aria-expanded="false"
                                    aria-controls="<?php echo $collapseId; ?>">
                                <h5><?php echo $faq['question']; ?></h5>
                            </button>
                        </h2>
                        <div id="<?php echo $collapseId; ?>" class="accordion-collapse collapse"
                             aria-labelledby="<?php echo $headingId; ?>" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <?php echo nl2br($faq['answer']); ?>
                            </div>
                        </div>
                    </div>
                    <?php $counter++; } ?>

            </div>

            </div>


        </div>
        <div class="text-center mt-4">
            <!--<a class="find_more_btn" href="#">Find more on our FAQ page</a>-->
        </div>
        </div>

        </div>
    </section>

    <?php include('inc/footer_top.php'); ?>
    <?php include('inc/footer.php'); ?>
    <?php include('inc/footer_links.php'); ?>
     <div class="floating_donate_wrapper">
                    <div class="floating_donate_inner_wrapper" id="open_and_show_wrapper">
                        <a href="doner.php" class="floating_donate_btn">Donate</a>
                        <a href="donee.php"  class="floating_donate_btn">Fundraise</a>
                        <a href="fundraiser.php"  class="floating_donate_btn">View Fundraisers</a>
                        <!--<div class="floating_search_field_wrapper">-->

                        <!--    <input type="search" name="flaoting_search" placeholder="View Fundraisers..." value="" id="flaoting_search">-->
                        <!--    <button>-->
                        <!--        <i class="fa-solid fa-magnifying-glass"></i>-->
                        <!--    </button>-->
                        <!--</div>-->
                        
                        
                        <!--<div class="floating_search_field_wrapper">-->
                        <!--<a href="fundraisers.php" class="floating_donate_btn">-->
                        <!--View Fundraisers-->
                        <!-- </a>-->
                        <!--</div>-->
                    </div>
                    <div class="floating_donate_buttons_wrapper">
                        <a class="open_button " id="close_button">
                            <svg width="32" height="34" viewBox="0 0 32 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.55875 1.73916C2.21868 1.02738 3.11325 0.627576 4.04596 0.627576C4.97867 0.627576 5.87324 1.02738 6.53317 1.73916L15.7781 11.7229L25.023 1.73916C25.3452 1.36573 25.7338 1.06621 26.1655 0.858463C26.5973 0.650721 27.0633 0.539015 27.5359 0.53001C28.0085 0.521006 28.4779 0.614888 28.9162 0.806053C29.3544 0.997218 29.7526 1.28175 30.0868 1.64268C30.421 2.00361 30.6845 2.43353 30.8615 2.90681C31.0385 3.38009 31.1254 3.88703 31.1171 4.39737C31.1088 4.90772 31.0053 5.41103 30.813 5.87727C30.6206 6.34352 30.3432 6.76314 29.9974 7.11111L20.7525 17.0948L29.9974 27.0785C30.6191 27.7991 30.9576 28.752 30.9415 29.7367C30.9254 30.7214 30.556 31.6609 29.9112 32.3573C29.2663 33.0537 28.3963 33.4526 27.4845 33.47C26.5727 33.4874 25.6902 33.1219 25.023 32.4505L15.7781 22.4668L6.53317 32.4505C5.86596 33.1219 4.98349 33.4874 4.07167 33.47C3.15984 33.4526 2.28986 33.0537 1.645 32.3573C1.00014 31.6609 0.630751 30.7214 0.614663 29.7367C0.598575 28.752 0.937042 27.7991 1.55875 27.0785L10.8037 17.0948L1.55875 7.11111C0.899637 6.39844 0.529419 5.43238 0.529419 4.42514C0.529419 3.41789 0.899637 2.45184 1.55875 1.73916Z" fill="black" />
                            </svg>
                        </a>
                        <a class="open_button" id="open_button">
                            <svg width="38" height="38" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M37.7999 18.1887C37.6648 17.7405 37.4241 17.3313 37.098 16.9955C36.8494 16.7267 36.5298 16.5336 36.1762 16.4386C36.3493 16.7124 36.5061 17.0282 36.623 17.3651C36.7556 17.7098 36.836 18.074 36.864 18.4577C36.9031 18.7873 36.9031 19.1202 36.864 19.4497C36.7912 19.2054 36.679 18.9747 36.5318 18.7666C36.2415 18.3755 35.8545 18.0667 35.4088 17.8705C34.9145 17.649 34.3559 17.6178 33.8399 17.7827C33.324 17.9476 32.8871 18.2971 32.6129 18.7642C32.496 18.9561 32.4024 19.1635 32.3322 19.3866C29.5667 14.7822 24.5904 11.7337 18.9004 11.7337C18.6103 11.7337 18.3225 11.7415 18.0371 11.7571C16.2718 11.7599 14.5153 12.0063 12.8174 12.4894C12.6723 11.474 11.3387 9.4151 5.20893 9.4151L7.08063 15.2876C5.9034 16.2387 4.91397 17.4011 4.16312 18.7151L0.529686 18.7736C0.529686 18.7736 0.131951 28.1321 2.86931 28.1321H4.13271C4.99409 29.589 6.14463 30.8542 7.51346 31.8497L7.54855 37.4906H10.0753C13.1403 37.4906 14.5674 37.4906 14.5674 35.7359V34.8234C16.9275 35.2583 19.3478 35.252 21.7056 34.8047L21.5863 35.7359C21.5863 37.4906 23.0369 37.4906 26.1252 37.4906H28.6052V31.8989C30.7975 30.3764 32.3759 28.1228 33.0575 25.5421C33.1908 25.4789 33.3242 25.486 33.4599 25.486C33.5956 25.486 33.7289 25.479 33.8623 25.4626C34.4495 25.355 34.9853 25.1257 35.4509 24.8005C36.0802 24.3553 36.5617 23.7319 36.8336 23.0106C36.8991 22.7923 36.9483 22.5646 36.981 22.3275L36.9834 22.3041C37.5004 21.6911 37.8537 20.9237 37.9637 20.0791C38.0572 19.4336 37.9995 18.7753 37.7952 18.1559L37.7999 18.1887ZM8.74176 18.1887C9.20714 18.1887 9.65346 18.3736 9.98253 18.7026C10.3116 19.0317 10.4965 19.478 10.4965 19.9434C10.4965 20.4088 10.3116 20.8551 9.98253 21.1842C9.65346 21.5132 9.20714 21.6981 8.74176 21.6981C8.27638 21.6981 7.83006 21.5132 7.50099 21.1842C7.17192 20.8551 6.98705 20.4088 6.98705 19.9434C6.98705 19.478 7.17192 19.0317 7.50099 18.7026C7.83006 18.3736 8.27638 18.1887 8.74176 18.1887ZM14.2867 16.434C14.0225 16.5197 13.7364 16.5086 13.4797 16.4027C13.2229 16.2969 13.0122 16.1031 12.8852 15.8561C12.8454 15.7333 12.8321 15.6035 12.8462 15.4752C12.8603 15.347 12.9014 15.2231 12.9668 15.1119C13.0323 15.0007 13.1206 14.9046 13.2259 14.83C13.3312 14.7555 13.4511 14.7041 13.5778 14.6793C15.1165 14.3097 16.6958 14.1367 18.2781 14.1645L18.5144 14.1622C20.0897 14.1653 21.6097 14.3462 23.0743 14.705C23.3691 14.7611 23.6873 15.1308 23.6873 15.5753C23.6866 15.6698 23.6716 15.7637 23.6428 15.8537C23.5613 16.0058 23.4459 16.137 23.3055 16.2372C23.1651 16.3374 23.0036 16.4039 22.8333 16.4316H22.4753C21.1683 16.1169 19.8283 15.9598 18.484 15.9637H18.2757C16.8603 15.9637 15.4846 16.1345 14.1673 16.4574L14.2867 16.434ZM34.6414 23.2891C34.3243 23.5162 33.9633 23.6748 33.5815 23.7546L33.2844 23.757V22.7276C33.6704 23.02 34.1594 23.1955 34.6882 23.1955H34.7373L34.6414 23.2891ZM34.8286 21.6981C34.6111 21.7286 34.3895 21.6887 34.1963 21.5843C34.0031 21.4799 33.8484 21.3165 33.7547 21.1179C33.6461 20.914 33.5895 20.6865 33.5899 20.4555C33.5903 20.2245 33.6477 19.9972 33.757 19.7937C33.8676 19.6389 34.0314 19.5303 34.2171 19.4889C34.4027 19.4474 34.5971 19.476 34.763 19.5691C34.975 19.6504 35.1574 19.7942 35.286 19.9813C35.4147 20.1684 35.4836 20.3901 35.4837 20.6172C35.5285 20.9417 35.5277 21.2732 35.4813 21.5975C35.2639 21.6386 35.0427 21.6559 34.8215 21.649L34.8286 21.6981ZM19.2467 7.07548H16.907V6.67774H17.492V4.12755H16.907L18.1938 2.84076H18.6618V6.67774H19.2467V7.07548Z" fill="#284B63" />
                                <path d="M18.077 1.81133C18.538 1.81148 18.9945 1.90244 19.4204 2.079C19.8462 2.25557 20.2332 2.51429 20.559 2.84039C20.8849 3.16648 21.1434 3.55358 21.3197 3.97956C21.496 4.40555 21.5866 4.86208 21.5865 5.3231C21.5863 5.78412 21.4953 6.24059 21.3188 6.66646C21.1422 7.09233 20.8835 7.47925 20.5574 7.80513C20.2313 8.13101 19.8442 8.38947 19.4182 8.56575C18.9922 8.74204 18.5357 8.83269 18.0747 8.83253C17.1436 8.83222 16.2508 8.46206 15.5926 7.80348C14.9345 7.14489 14.5649 6.25183 14.5652 5.32076C14.5656 4.38969 14.9357 3.49688 15.5943 2.83873C16.2529 2.18059 17.1459 1.81102 18.077 1.81133ZM18.077 0.0566101C16.6809 0.0566101 15.3419 0.611225 14.3547 1.59844C13.3675 2.58566 12.8129 3.92462 12.8129 5.32076C12.8129 6.7169 13.3675 8.05586 14.3547 9.04308C15.3419 10.0303 16.6809 10.5849 18.077 10.5849C19.4732 10.5849 20.8121 10.0303 21.7993 9.04308C22.7866 8.05586 23.3412 6.7169 23.3412 5.32076C23.3412 3.92462 22.7866 2.58566 21.7993 1.59844C20.8121 0.611225 19.4732 0.0566101 18.077 0.0566101Z" fill="black" />
                            </svg>
                        </a>

                    </div>

    </div>
    
    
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