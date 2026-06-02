<html>

    <head>

        <?php $admin_page="0"; include('inc/links.php'); ?>
        <?php
            // DB connection
            // include 'db.php'; // Make sure this is included
            
            $page = 'Pricing';
            
            $stmt = $conn->prepare("SELECT * FROM seo_content WHERE page_name = ?");
            $stmt->bind_param("s", $page);
            $stmt->execute();
            $result = $stmt->get_result();
            $seo = $result->fetch_assoc();
        
        ?>

        <title><?= htmlspecialchars($seo['meta_title'] ?? 'CheckList Fundraiser') ?></title>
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

        <?php if (!empty($seo['json_ld'])): ?>
            <script type="application/ld+json">
                <?= $seo['json_ld'] ?>
            </script>
        <?php endif; ?>
    </head>

<body style="background: #FDF3E7;">
    <?php include('inc/header.php'); ?>
    <?php
        $query = "SELECT * FROM how_we_protect_doners LIMIT 1";
        $result = mysqli_query($conn, $query);
        $tips = mysqli_fetch_assoc($result);
    ?>



    <section class="Top_banner_for_inner_pages">
        <div class="container-xl">
            <div class="row">
                <div class="col-12">
                    <h1>
                        <span class="text-white">Pricing </span>
                    </h1>
                    <p>Make sure you have everything ready before you begin. Use this checklist to ensure your fundraiser meets EverGrace`s standards and requirements.</p>
                </div>
            </div>
        </div>
    </section>

     
</head>
<body>
    <!-- Main Content -->
    <?php include('Landingpage/index.html'); ?>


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