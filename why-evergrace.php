<?php session_start(); ?>
<html>

<head>
    <!--<title>Ever Grace</title>-->
    <?php $admin_page="0"; include('inc/links.php'); ?>
         <?php
    // DB connection
    // include 'db.php'; // Make sure this is included
    
    $page = 'Why EverGrace';
    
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

<body style="background: #FDF3E7;">
    <?php include('inc/header.php'); ?>
     <?php
$query = "SELECT * FROM why_evergrace LIMIT 1";
$result = mysqli_query($conn, $query);
$tips = mysqli_fetch_assoc($result);
?>
<section class="Top_banner_for_inner_pages">
    <div class="container-xl">
        <div class="row">
            <div class="col-12">
                <h1>
                    <span class="text-white"><?= htmlspecialchars($tips['white_heading'] ?? 'Tips for') ?> </span>
                    <?= htmlspecialchars($tips['yellow_heading'] ?? 'Donors') ?>
                </h1>
                <p><?= htmlspecialchars($tips['main_content'] ?? '') ?></p>
            </div>
        </div>
    </div>
</section>

<section class="top_heading_section how_we_can_keep_donation">
    <div class="container-xl">
        <div class="row">
            <div class="col-xxl-12">
                <p class="top_paragraph">
                    <?= nl2br(htmlspecialchars($tips['section_content'] ?? '')) ?>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="cartoon_boy_section">
    <div class="container-xl">
        <div class="row align-items-center">
            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-12">
                <div class="cartoon_boy_content_wrapper">
                    <h5><?= htmlspecialchars($tips['left_column_heading'] ?? '') ?></h5>
                    <p><?= nl2br(htmlspecialchars($tips['left_column_content'] ?? '')) ?></p>
                </div>
            </div>
            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-12">
                <div class="cartoon_image_wrapper">
                    <?php if (!empty($tips['right_column_image']) && file_exists('portal/assets/images/' . $tips['right_column_image'])): ?>
                        <img src="portal/assets/images/<?= $tips['right_column_image'] ?>" alt="">
                    <?php else: ?>
                        <img src="https://placehold.co/600x400" alt=""> <!-- fallback image -->
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
      <?php include('inc/footer_top.php'); ?>
      <?php include('inc/footer.php'); ?>
    <?php include('inc/footer_links.php'); ?>        <?php

    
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