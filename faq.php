<?php session_start(); ?>
<html>

<head>

    <?php $admin_page="0"; include('inc/links.php'); ?>
         <?php
    // DB connection
    // include 'db.php'; // Make sure this is included
    
    $page = 'faq';
    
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

<body style="background: #FDF3E7;" class="faqBody">
    <?php include('inc/header.php'); ?>
<?php
// Assumes $conn is already defined

// Get banner heading & paragraph (faq_section table)
$faq_section = mysqli_query($conn, "SELECT * FROM faq_section WHERE id = 1");
$section_data = mysqli_fetch_assoc($faq_section);

// Get all FAQs (faqs table)
$faq_items = mysqli_query($conn, "SELECT * FROM faqs ORDER BY id ASC");
?>

<!-- Top Banner Section -->
<section class="Top_banner_for_inner_pages">
    <div class="container-xl">
        <div class="row">
            <div class="col-12">
                <h1><?php echo $section_data['heading'] ?? 'Frequently Asked Questions'; ?></h1>
                <p style="color:#fff;" class="top_paragraph_banner_sub_heading">
                    <?php echo $section_data['content'] ?? 'Every fundraiser begins and ends with transparency.'; ?>
                </p>
            </div>
        </div>
    </div>
</section>

    <?php

        // Get main FAQ section heading/content
        $faq_section = mysqli_query($conn, "SELECT * FROM faq_section WHERE id = 1");
        $section_data = mysqli_fetch_assoc($faq_section);

        // Get all FAQs
        $faq_items = mysqli_query($conn, "SELECT * FROM faqs ORDER BY id ASC"); 
    ?>

    <!-- Top FAQ Section (Heading + Paragraph) -->
    <section class="top_heading_section eg-faq-heading-section" style="background:#C1D0D1;">
        <div class="container-xl">
            <div class="row">
                <div class="col-xxl-12">
                    <h1 class="Top_heading"><?php echo $section_data['heading'] ?? 'Frequently Asked Questions'; ?></h1>
                    <p class="top_paragraph">
                        <?php echo nl2br($section_data['content'] ?? ''); ?>
                    </p>
                </div>
            </div>
        </div>
    </section>
    <style>
        /* FAQ heading specifically — Mark: too big, make proportional to body text on
           both desktop and mobile. */
        .eg-faq-heading-section .Top_heading {
            font-size: 36px !important;
            line-height: 1.2;
        }
        @media (max-width: 768px) {
            .eg-faq-heading-section .Top_heading {
                font-size: 24px !important;
            }
            .eg-faq-heading-section .top_paragraph {
                font-size: 15px !important;
            }
        }
    </style>

    <!-- FAQ Accordion Section -->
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

                <div class="text-center mt-4">
                    <!--<a class="find_more_btn" href="faq.php">Find more on our FAQ page</a>-->
                </div>
            </div>
        </div>
    </section>

    <!-- <section class="top_heading_section" style="background:#FDF3E7;display:none">
        <div class="container-xl">
            <div class="row">
                <div class="col-xxl-12">
                    <h1 class="Top_heading">Frequently asked questions</h1>
                    <p class="top_paragraph">Et pulvinar nec interdum integer id urna molestie porta nullam. A, donec ornare sed turpis<br> pulvinar purus maecenas quam a. Erat porttitor pharetra sed in mauris elementum sollicitudin.</p>
                </div>
            </div>
        </div>
    </section> -->

    <!-- <section class="faq-section pt-5 pb-5" style="background:#FDF3E7;">
        <div class="container">
            <div class="w-lg-50 mx-auto">
                <div class="accordion" id="accordionExample">

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#coll1" aria-expanded="false
                            " aria-controls="coll1">
                                <h5>Is donating to a fundraiser on EverGrace tax-deductible?</h5>
                            </button>
                        </h2>
                        <div id="coll1" class="accordion-collapse collapse " aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                            Donations made to a personal EverGrace fundraiser as opposed to a charity fundraiser (like our EverGraceMissions.org fundraisers) are considered personal gifts and are not generally considered tax-deductible. Therefore, EverGrace will not provide you with a donation receipt, but we do advise that you consult about your donation with a tax professional
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#coll2" aria-expanded="false" aria-controls="coll2">
                                <h5>Are all of the fundraising campaigns on the platform verified?</h5>
                            </button>
                        </h2>
                        <div id="coll2" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Yes, they are. Before any campaign is released on the platform, it goes through a rigorous verification process. We at EverGrace...
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#coll3" aria-expanded="false" aria-controls="coll3">
                                <h5>How does EverGrace verify each donee and their fundraising campaigns?</h5>
                            </button>
                        </h2>
                        <div id="coll3" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                See the How it Works section.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#coll4" aria-expanded="false" aria-controls="coll4">
                                <h5>Why are all of the fundraisers for specific bills</h5>
                            </button>
                        </h2>
                        <div id="coll4" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                            Can anyone fundraise for anything outside of a current or past due bill?
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#coll5" aria-expanded="false" aria-controls="coll5">
                                <h5>Do any of the funds that are released after the completion of a fundraising campaign go into someone’s personal bank account?</h5>
                            </button>
                        </h2>
                        <div id="coll5" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                No, in order to ensure that every donated dollar goes towards the intended need, we directly pay off each bill with the organization to whom it is due.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#coll5" aria-expanded="false" aria-controls="coll5">
                                <h5>Is there a limit for how many times a donee can fundraise for a bill type?</h5>
                            </button>
                        </h2>
                        <div id="coll5" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                            Yes, each donee can fundraise up to three times per year per bill type. Each time a campaign is run for a specific bill type, their profile will publicly show how many campaigns have been organized for that bill type. After one year, their history of fundraisers will reset.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#coll6" aria-expanded="false" aria-controls="coll5">
                                <h5>Can I donate anonymously?</h5>
                            </button>
                        </h2>
                        <div id="coll6" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                            Yes. You can select the option to be anonymous when you click on the “Donate” button and fill out your donation information.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#coll7" aria-expanded="false" aria-controls="coll5">
                                <h5>Are there fees for using the platform? </h5>
                            </button>
                        </h2>
                        <div id="coll7" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                            There are no fees for using the platform as a donee, but for donors, there will be the following, optional fees to help cover our operational expenses:
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section> -->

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