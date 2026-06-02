<?php session_start(); ?>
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
// Fetch the content from DB
$query = "SELECT * FROM nonprofit_partner_page LIMIT 1";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Decode bullet points
$bullet_points = !empty($data['bullet_points']) ? json_decode($data['bullet_points'], true) : [];
?>

<section class="Top_banner_for_inner_pages">
    <div class="container-xl">
        <div class="row">
            <div class="col-12">
                <h1><?= html_entity_decode($data['heading'] ?? 'Nonprofit Partner') ?></h1>
                <p><?= html_entity_decode($data['subheading'] ?? '') ?></p>
            </div>
        </div>
    </div>
</section>

<section class="normal_text_section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <p><?= html_entity_decode($data['content1'] ?? '') ?></p>

                <?php if (!empty($bullet_points)): ?>
                    <ol>
                        <?php foreach ($bullet_points as $point): ?>
                            <li><?= $point ?></li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>

                <p><?= html_entity_decode($data['content2'] ?? '') ?></p>

                <?php if (!empty($data['center_text'])): ?>
                    <p class="text-center pt-3 pb-5"><?= html_entity_decode($data['center_text']) ?></p>
                <?php endif; ?>

                <?php if (!empty($data['image']) && file_exists("portal/assets/images/" . $data['image'])): ?>
                    <img src="portal/assets/images/<?= $data['image'] ?>" alt="">
                <?php else: ?>
                    <img src="https://placehold.co/600x400" alt="">
                <?php endif; ?>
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