<?php session_start(); ?>
<!DOCTYPE html >
<html>

<head>

    <?php $admin_page="0"; include('inc/links.php'); ?>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.1/themes/base/jquery-ui.min.css" integrity="sha512-TFee0335YRJoyiqz8hA8KV3P0tXa5CpRBSoM0Wnkn7JoJx1kaq1yXL/rb8YFpWXkMOjRcv5txv+C6UluttluCQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
     <!-- Swiper.js — powers the How It Works mobile slider only. Init script is mobile-gated. -->
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
     <?php
    // DB connection
    // include 'db.php'; // Make sure this is included
    
    $page = 'home';
    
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
   /* ORIGINAL banner sizing — restored after a couple of overcomplicated rounds.
      Width 100%, height 100% lets the image keep its natural aspect ratio at
      every desktop / laptop size, exactly like the site looked before any banner
      work. Mobile-only crop is in the @media (max-width: 768px) block below. */
   .home_banner_section img,
   .home_banner_section {
        width: 100%;
        height: 100%;
    }
    
    #search_results_data .nav-link{
        background: none;
        color:#000;
        font-weight: 500;
        font-size: 16px;
        padding: 8px 16px;
        text-align: left;
        font-family: var(--font-family);
        display: flex;
        gap: 10px;
        align-self: stretch;
    }
    #search_results_data .nav-link:hover{
       background: #F5F4FB;
       font-weight: bold;
    }

    #search_results_data .active{
        color:#3C6E71;
    }
    #search_results_data input[type='checkbox']{
        display: none;
    }
      
    #search_results_data .bill-option{
        font-size: 12px;
    }

    label.bill-option:has(input:checked) {
        background-color: #3C6E71;
        color:#fff;
    }

    #area_Medical_dropdown{
        width: 270px;
    }

    #area_Medical_dropdown .nav{
        min-width: 200px;
        width: 250px;
        max-width: 270px;
    }
    @media(max-width:600px){
        #search_results_data .nav-link {
            font-size: 14px;
        }
    }
    @media (max-width: 1000px) {
        .fund_raisers_grid_item {
            margin: 0px 0px 30px;
            padding: 20px;
            box-shadow: 0 10px 7px rgba(0, 0, 0, 0.2);
        }
    }
    
    /* Banner: STATIC mobile-only crop. Source image is 7680×2184 (aspect 3.52).
       Detailed pixel analysis of the banner (with PIL grid overlay) confirms:
       * Donor's Paradise sign sits at 0%–7% of image width
       * LEFT palm tree at 7%–12%
       * Character in hammock at 12%–35%
       * RIGHT palm tree at 35%–50% (this is what I'd been missing)
       * Bubble dots at 50%–55%
       * Main thought bubble at 55%+
       Box 400×220 + object-position 0% center shows image-x 0% to 51.7% —
       sign + left palm + character + RIGHT palm tree fully visible + tiny dots
       at the right edge. Main bubble hidden.
       Also forces ZERO padding on the banner section so there's no cream-colored
       box around the image. */
    @media (max-width: 768px) {

        .home_banner_section {
            width: 100%;
            height: 230px;
            overflow: hidden;
            padding: 0 !important;
            margin: 0 !important;
        }
        .home_banner_section .container-fluid {
            padding: 0 !important;
            margin: 0 !important;
        }
        .home_banner_section img {
            width: 100%;
            height: 230px;
            object-fit: cover;
            object-position: 0% center;
            display: block;
        }

        /* Mobile typography tightening — make the hero title and the supporting
           paragraph feel proportional to the 300px banner above. Previous values
           let the title balloon and felt out of scale. */
        .top_heading_section {
            padding-top: 22px !important;
            padding-bottom: 12px !important;
        }
        /* Generic .Top_heading kept at the smaller proportional size for the
           Fundraisers / How It Works section headings on the homepage. */
        .Top_heading,
        .top_heading_section h1 {
            font-size: 24px !important;
            line-height: 1.2 !important;
            font-weight: 700 !important;
            margin: 0 0 12px 0 !important;
            letter-spacing: -0.2px;
        }
        /* HERO title only — the first .top_heading_section directly after the
           banner. Round 15: Mark wants this bigger so "Next Generation"
           and "Crowdfunding" wrap onto two lines.
           Round 22: line-height bumped from 1.15 to 1.28 for a touch more
           breathing room between the two wrapped lines. */
        .home_banner_section + .top_heading_section .Top_heading {
            font-size: 32px !important;
            line-height: 1.28 !important;
            font-weight: 800 !important;
            letter-spacing: -0.4px;
        }
        .top_paragraph,
        .top_heading_section p {
            font-size: 15px !important;
            line-height: 1.55 !important;
            margin-bottom: 8px !important;
        }

        .grid_image_wrapper img {
            height: 270px;
            border-top-left-radius: 40px;
            border-top-right-radius: 40px;
        }
    
        .mobile-space {
            display: block;
            height: 10px; /* jitni space chahiye */
        }

    }

    .faq-section .accordion-button h5{
            font-size: 22px;
    }

    .lifestyle_dropdown_wrapper {
        position: relative;
    }

    .fund_raise_filter {
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
        cursor: pointer;
        background: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .mega_dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        margin-top: 5px;
        background: white;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 1000;
        min-width: 500px;
    }

    .mega_menu_container {
        display: flex;
        min-height: 300px;
    }

    /* Left Side - Categories */
    .mega_menu_left {
        width: 180px;
        background: #f8f9fa;
        border-right: 1px solid #e0e0e0;
        padding: 10px 0;
    }

    .mega_category_item {
        padding: 12px 20px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.2s;
    }

    .mega_category_item:hover,
    .mega_category_item.active {
        background: white;
        color: #007bff;
    }

    .mega_category_item i {
        font-size: 12px;
        opacity: 0.5;
    }

    /* Right Side - Subcategories */
    .mega_menu_right {
        flex: 1;
        padding: 15px;
        max-height: 400px;
        overflow-y: auto;
    }

    .mega_subcategory_wrapper {
        display: none;
    }

    .mega_subcategory_wrapper.active {
        display: block;
    }

    .mega_item {
        padding: 10px 15px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 5px;
        margin-bottom: 5px;
        transition: all 0.2s;
    }

    .mega_item:hover {
        background: #f0f0f0;
    }

    .mega_item.has-children {
        position: relative;
    }

    .mega_item i {
        font-size: 12px;
        color: #999;
    }

    .mega_children {
        margin-left: 20px;
        padding-left: 10px;
        border-left: 2px solid #e0e0e0;
    }

    .fund_raisers_grid_item_tags_wrapper {
        display: flex !important;
        flex-wrap: wrap !important;
        justify-content: center !important;
        align-items: center !important;
        gap: 6px 8px !important;
        padding: 0 !important;
        margin: 0 !important;
        list-style: none !important;
    }

    .fund_raisers_grid_item_tags_wrapper li {
        width: auto !important;
        min-width: unset !important;
        max-width: max-content !important;

        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;

        gap: 3px !important;
        padding: 4px 10px !important;

        margin: 0 0 8px 0 !important;
        line-height: 1 !important;
        text-align: center !important;
        white-space: nowrap !important;
    }

    .fund_raisers_grid_item_tags_wrapper li svg {
        width: 13px !important;
        height: 13px !important;
        display: block !important;
        flex: 0 0 auto !important;

        margin: 0 !important;
        padding: 0 !important;
    }

    .fund_raisers_grid_item_tags_wrapper li span {
        display: inline-block !important;
        width: auto !important;
        min-width: unset !important;

        margin: 0 !important;
        padding: 0 !important;

        line-height: 1 !important;
        text-align: center !important;
    }

</style>
<body>
    <?php include('inc/header.php'); ?>
        <?php 
                   

                $SQLL = "UPDATE fund_raise_applications 
                         SET status = '5' 
                         WHERE status = '2' 
                         AND createDate <= DATE_SUB(NOW(), INTERVAL 91 DAY)";
                
                if (mysqli_query($conn, $SQLL)) {
                    // echo "Records updated successfully.";
                } else {
                    // echo "Error updating records: " . mysqli_error($conn);
                }

            $Q="SELECT * FROM home_page_content order by id desc limit 1";
            $re=mysqli_query($conn,$Q);
            $row=mysqli_fetch_assoc($re);
            
 
        ?>
    <section class="home_banner_section">
        <div class="container-fluid p-0 m-0">
            <img src="assets/images/banner.png" alt="" srcset="portal/<?php echo $row['banner_image'] ?>" title="">
        </div>
    </section>
    <section class="top_heading_section">
        <div class="container-xl">
            <div class="row">
                <div class="col-xxl-12">
                    <h1 class="Top_heading ms-left-text"><?php
                        // Strip the trailing "Platform" word from the cms heading per Mark's request
                        echo trim(preg_replace('/\s*Platform\s*$/i', '', $row['heading'] ?? ''));
                    ?></h1>
                    <p class="top_paragraph ms-left-text">
                     <?php
                        // Hardcoded per Mark — one continuous paragraph (Round 18 change:
                        // dropped the explicit <br> so both sentences flow as a single
                        // paragraph and wrap naturally based on viewport width).
                        echo 'Rest easy knowing every donation goes to fundraisers tied to real bills that we pay off directly.';
                     ?>
                    </p>

                </div>
            </div>
        </div>
    </section>
    <section class="Crowd_funding_three_grid_section">
        <div class="container-xl">
            <div class="row">
                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="grid-item-wrapper">
                        <!-- srcset removed Round 19: the CMS-uploaded version of secure.png
                             has a white background baked in. Force the LOCAL transparent
                             PNG so the icon blends into the white V/S/T pill cleanly.
                             Round 25: filename changed from verified.png -> utility-bill.png
                             to bypass aggressive iPhone/Pixel caching of the prior broken
                             state. Cache-buster (?v=3) added as a belt-and-suspenders. -->
                        <img src="./assets/images/utility-bill.png?v=3" alt="Verified bill">
                        <h3><?php echo $row['block1_heading'] ?></h3>
                        <p>Our fundraisers are tied to real, verifiable bills.</p>
                    </div>
                </div>
                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="grid-item-wrapper">
                        <img src="./assets/images/secure.png?v=3" alt="Secure">
                        <h3><?php echo $row['block2_heading'] ?></h3>
                        <p>We authenticate every bill before the fundraiser goes live.</p>
                    </div>
                </div>
                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="grid-item-wrapper">
                        <img src="./assets/images/transparent.png?v=3" alt="Transparent">
                        <h3><?php echo $row['block3_heading'] ?></h3>
                        <p>EverGrace pays off those bills directly on the fundraiser&rsquo;s behalf.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        // Mobile-only tap-to-reveal for the Verified / Secure / Transparent trio.
        // Adds .eg-trio-open to the tapped card so the hidden <p> shows beneath.
        // CSS in mobile-pass.css handles the visual states.
        (function () {
            var cards = document.querySelectorAll('.Crowd_funding_three_grid_section .grid-item-wrapper');
            cards.forEach(function (card) {
                card.addEventListener('click', function (e) {
                    var isOpen = card.classList.contains('eg-trio-open');
                    cards.forEach(function (c) { c.classList.remove('eg-trio-open'); });
                    if (!isOpen) card.classList.add('eg-trio-open');
                });
            });
        })();
    </script>
    <section class="top_heading_section fundraisers_spacing">
        <div class="container-xl">
            <div class="row">
                <div class="col-xxl-12">
                    <h1 class="Top_heading">
                        <span class="eg-fundraisers-title-text"><?php echo $row['additional_heading'] ?></span><button type="button" class="eg-subtitle-toggle" aria-label="Show description" aria-expanded="false"><span class="eg-caret">&#9662;</span></button>
                    </h1>
                    <p class="top_paragraph eg-fundraisers-subtitle">Customize the fundraisers that appear first.</p>
                </div>
            </div>
        </div>
    </section>
    <script>
        // Mobile-only caret toggles the "Customize the fundraisers..." subtitle.
        // CSS in mobile-pass.css hides .eg-fundraisers-subtitle by default on
        // mobile and reveals it when .eg-subtitle-open is on the section.
        (function () {
            var btn = document.querySelector('.eg-subtitle-toggle');
            var section = document.querySelector('.top_heading_section.fundraisers_spacing');
            if (!btn || !section) return;
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                var isOpen = section.classList.toggle('eg-subtitle-open');
                btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        })();
    </script>

    <section class="fund_raisers_section fundraiser_bg">
        <div class="container-xl">
            <form action="">
                <div class="row justify-content-center">
                    <div class="col-xxl-10">
                        <div class="search_filters">
                            <a href="fundraiser.php" class="reset_filters" id="reset_filters">Reset Priorities</a>
                            <!-- <select name="Area" class="fund_raise_filter" id="Area">-->
                            <!--    <option value="" selected disabled>Area</option>-->
                            <!--</select>-->
                            <div>
                                <div class="fund_raise_filter d-flex gap-3" id="Select_area_dropdown">
                                    <span>Area</span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </div>
                                <div id="area_dropdown" class="Area_drop_down" style="display:none">
                                    <form action="" method="post">
                                        <div class="search_area_field_wrapper">
                                            <button type="submit">
                                                <i class="fa-solid fa-magnifying-glass"></i>
                                            </button>
                                            <input type="text" name="search_area" id="search_area" placeholder="write state here..">
                                        </div>
                                    </form>
                                    <div id="Searc_results" class="search_results_wrapper">
                                        <div class="search_main_heading">
                                            Near you
                                        </div>
                                        <div id="search_results_data" style="max-height:300px;overflow-y:scroll">
                                            <?php
                                            
                                                $Qss = "SELECT * FROM states  order by id desc";
                                                $rssqq=mysqli_query($conn,$Qss);
                                                while($locations=mysqli_fetch_assoc($rssqq)){
                                                    ?>
                                                      
                                                            <div class="search_result_item location_item" data-state='<?php echo $locations['state'] ?>'>
                                                                    <i class="fa-solid fa-location-dot"></i> <?php echo $locations['state'] ?>
                                                            </div>
                                                    
                                                    <?php 
                                                }
                                            ?>
                                      
                                      
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="fund_raise_filter d-flex gap-3" id="Select_bill_type_dropdown">
                                    <span>Bill Type</span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </div>
                                <div id="area_bill_type_dropdown" class="Area_drop_down" style="display:none">

                                    <div id="Searc_bill_type_results" class="search_results_wrapper">

                                        <div id="search_results_data">
                                            <div class="search_result_item bill_type_item" data-bill_type="Medical">
                                                Medical
                                            </div>
                                            <div class="search_result_item bill_type_item" data-bill_type="Utilties (other)">
                                                Living Expenses
                                            </div>
                                            <div class="search_result_item bill_type_item" data-bill_type="Memorial Costs">
                                                 Memorial
                                            </div>
                                            
                                            <div class="search_result_item bill_type_item" data-bill_type="School">
                                                 School
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div>
                                <div class="fund_raise_filter d-flex gap-3 justify-content-between" id="Select_Medical_dropdown">
                                    <span>Organizations</span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </div>
                                <div id="area_Medical_dropdown" class="Area_drop_down" style="display:none">                                   
                               
                                    <div id="Searc_Medical_results" class="search_results_wrapper">
                                       
                                        <div id="search_results_data">
                                                <?php
                                                $Q_cat = $conn->prepare("SELECT * FROM organizations WHERE status = 1 ORDER BY org_name ASC");
                                                $Q_cat->execute();
                                                $result = $Q_cat->get_result();
                                            
                                                $tabButtons = '';
                                                $tabContent = '';
                                                $first = true;
                                            
                                                while ($get_cat = $result->fetch_assoc()) {
                                                    $id = 'tab-' . $get_cat['id'];
                                                    $activeClass = $first ? 'active' : '';
                                                    $showClass = $first ? 'show active' : '';
                                            
                                                    // Tab Button
                                                    $tabButtons .= '<button class="nav-link ' . $activeClass . '" id="' . $id . '-tab" data-bs-toggle="pill" data-bs-target="#' . $id . '" type="button" role="tab" aria-controls="' . $id . '" aria-selected="' . ($first ? 'true' : 'false') . '">' . htmlspecialchars($get_cat['org_name']) . '</button>';
                                            
                                                   
                                            
                                            
                                                    $first = false;
                                                }
                                                ?>
                                                <div class="d-flex align-items-start">
                                                    <div class="nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                                        <?= $tabButtons ?>
                                                    </div>
                                                    <div class="tab-content" id="v-pills-tabContent">
                                                        <?= $tabContent ?>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="fund_raise_filter d-flex gap-3 justify-content-between" id="Select_Demographic_dropdown">
                                    <span>Demographic</span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </div>
                                <div id="area_Demographic_dropdown" class="Area_drop_down" style="display:none">                                   
                              
                                    <div id="Search_Demographic_results" class="search_results_wrapper">
                                       
                                        <div id="search_results_data">
                                              <?php
                                            $result = $conn->query("SELECT * FROM Demographic WHERE LOWER(TRIM(name)) NOT IN ('sign in', 'sign up', 'skip', 'No Preference') ORDER BY id ASC");
                                            while ($rows = $result->fetch_assoc()){
                                                ?>
                                                     <div class="search_result_item Demographic_item"  data-Demographic="<?= htmlspecialchars($rows['name']) ?>">
                                                <?= htmlspecialchars($rows['name']) ?>
                                            </div>
                                                
                                                <?php
                                            }
                                            ?>
                                    
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- <div>
                                <div class="fund_raise_filter d-flex gap-3" id="Select_Religion_dropdown">
                                    <span>Religion</span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </div>
                            
                                <div id="religion_dropdown" class="Area_drop_down" style="display:none">
                                    <div id="Search_Religion_results" class="search_results_wrapper">
                                        <div id="search_results_data_religion" style="max-height:300px;overflow-y:auto">
                                            <?php
                                            // Recursive function for parent → child → sub-child
                                            function renderReligion($conn, $parent_id = null) {
                                                if (is_null($parent_id)) {
                                                    $sql = "SELECT * FROM Religion WHERE parent_id IS NULL ORDER BY id ASC";
                                                } else {
                                                    $parent_id = (int)$parent_id;
                                                    $sql = "SELECT * FROM Religion WHERE parent_id = $parent_id ORDER BY id ASC";
                                                }
                            
                                                $result = $conn->query($sql);
                            
                                                if ($result && $result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        $id   = (int)$row['id'];
                                                        $name = htmlspecialchars($row['name']);
                            
                                                        // check if this religion has children
                                                        $childCheck = $conn->query("SELECT COUNT(*) AS cnt FROM Religion WHERE parent_id = $id");
                                                        $hasChildren = 0;
                                                        if ($childCheck) {
                                                            $childRow = $childCheck->fetch_assoc();
                                                            $hasChildren = (int)$childRow['cnt'];
                                                        }
                            
                                                        ?>
                                                        <div class="search_result_item Religion_item <?php echo $hasChildren ? 'has-children' : ''; ?>"
                                                             data-religion="<?php echo $name; ?>"
                                                             data-id="<?php echo $id; ?>">
                            
                                                            <span class="religion_label">
                                                                <?php echo $name; ?>
                                                                <?php if ($hasChildren): ?>
                                                                    <i class="fa-solid fa-chevron-right small_chevron"></i>
                                                                <?php endif; ?>
                                                            </span>
                            
                                                            <?php if ($hasChildren): ?>
                                                                <div class="religion_children"
                                                                     id="religion_children_<?php echo $id; ?>"
                                                                     style="display:none; margin-left:15px;">
                                                                    <?php renderReligion($conn, $id); ?>
                                                                </div>
                                                            <?php endif; ?>
                            
                                                        </div>
                                                        <?php
                                                    }
                                                }
                                            }
                            
                                            renderReligion($conn);
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="fund_raise_filter d-flex gap-3" id="Select_University_dropdown">
                                    <span>University</span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </div>
                            
                                <div id="university_dropdown" class="Area_drop_down" style="display:none">
                                    <div id="Search_University_results" class="search_results_wrapper">
                                        <div id="search_results_data_university" style="max-height:300px;overflow-y:auto">
                                            <?php
                                            // Recursive function for nested University hierarchy
                                            function renderUniversity($conn, $parent_id = null) {
                                                if (is_null($parent_id)) {
                                                    $sql = "SELECT * FROM University WHERE parent_id IS NULL ORDER BY id ASC";
                                                } else {
                                                    $parent_id = (int)$parent_id;
                                                    $sql = "SELECT * FROM University WHERE parent_id = $parent_id ORDER BY id ASC";
                                                }
                            
                                                $result = $conn->query($sql);
                            
                                                if ($result && $result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        $id   = (int)$row['id'];
                                                        $name = htmlspecialchars($row['name']);
                            
                                                        // check if university has children
                                                        $childCheck = $conn->query("SELECT COUNT(*) AS cnt FROM University WHERE parent_id = $id");
                                                        $hasChildren = 0;
                                                        if ($childCheck) {
                                                            $childRow = $childCheck->fetch_assoc();
                                                            $hasChildren = (int)$childRow['cnt'];
                                                        }
                                                        ?>
                                                        <div class="search_result_item university_item <?php echo $hasChildren ? 'has-children' : ''; ?>"
                                                            data-university="<?php echo $name; ?>"
                                                            data-id="<?php echo $id; ?>">
                            
                                                            <span class="university_label">
                                                                <?php echo $name; ?>
                                                                <?php if ($hasChildren): ?>
                                                                    <i class="fa-solid fa-chevron-right small_chevron"></i>
                                                                <?php endif; ?>
                                                            </span>
                            
                                                            <?php if ($hasChildren): ?>
                                                                <div class="university_children"
                                                                    id="university_children_<?php echo $id; ?>"
                                                                    style="display:none; margin-left:15px;">
                                                                    <?php renderUniversity($conn, $id); ?>
                                                                </div>
                                                            <?php endif; ?>
                            
                                                        </div>
                                                        <?php
                                                    }
                                                }
                                            }
                            
                                            renderUniversity($conn);
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="fund_raise_filter d-flex gap-3" id="Select_Interests_dropdown">
                                    <span>Interests</span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </div>
                                <div id="area_Interests_dropdown" class="Area_drop_down" style="display:none">

                                    <div id="Searc_Medical_results" class="search_results_wrapper">

                                        <div id="search_results_data">
                                                 <?php
                                                $result = $conn->query("SELECT * FROM Interest ORDER BY id DESC");
                                                while ($rows = $result->fetch_assoc()):
                                                ?>
                                                         <div class="search_result_item interest_item" data-interest_item="<?= htmlspecialchars($rows['name']) ?>">
                                                <?= htmlspecialchars($rows['name']) ?>
                                            </div>
                                                <?php endwhile; ?>
                                        </div>
                                    </div>
                                </div>
                            </div> -->

                            <div class="lifestyle_dropdown_wrapper">
                                <div class="fund_raise_filter d-flex gap-3" id="Select_Lifestyle_dropdown">
                                    <span>Lifestyle</span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </div>

                                <div id="lifestyle_mega_dropdown" class="mega_dropdown" style="display:none">
                                    <div class="mega_menu_container">
                                        <!-- Left Side: Categories -->
                                        <div class="mega_menu_left">
                                            <div class="mega_category_item active" data-category="religion">
                                                <span>Religion</span>
                                                <i class="fa-solid fa-chevron-right"></i>
                                            </div>
                                            <div class="mega_category_item" data-category="university">
                                                <span>University</span>
                                                <i class="fa-solid fa-chevron-right"></i>
                                            </div>
                                            <div class="mega_category_item" data-category="hobbies">
                                                <span>Hobbies</span>
                                                <i class="fa-solid fa-chevron-right"></i>
                                            </div>
                                        </div>

                                        <!-- Right Side: Subcategories -->
                                        <div class="mega_menu_right">
                                            <!-- Religion Items -->
                                            <div class="mega_subcategory_wrapper active" id="religion_subcategories">
                                                <?php
                                                function renderReligionMega($conn, $parent_id = null) {
                                                    if (is_null($parent_id)) {
                                                        $sql = "SELECT * FROM Religion WHERE parent_id IS NULL ORDER BY id ASC";
                                                    } else {
                                                        $parent_id = (int)$parent_id;
                                                        $sql = "SELECT * FROM Religion WHERE parent_id = $parent_id ORDER BY id ASC";
                                                    }
                                                    
                                                    $result = $conn->query($sql);
                                                    
                                                    if ($result && $result->num_rows > 0) {
                                                        while ($row = $result->fetch_assoc()) {
                                                            $id = (int)$row['id'];
                                                            $name = htmlspecialchars($row['name']);
                                                            
                                                            $childCheck = $conn->query("SELECT COUNT(*) AS cnt FROM Religion WHERE parent_id = $id");
                                                            $hasChildren = 0;
                                                            if ($childCheck) {
                                                                $childRow = $childCheck->fetch_assoc();
                                                                $hasChildren = (int)$childRow['cnt'];
                                                            }
                                                            ?>
                                                            <div class="mega_item <?php echo $hasChildren ? 'has-children' : ''; ?>" 
                                                                data-type="religion"
                                                                data-value="<?php echo $name; ?>"
                                                                data-id="<?php echo $id; ?>">
                                                                <span><?php echo $name; ?></span>
                                                                <?php if ($hasChildren): ?>
                                                                    <i class="fa-solid fa-chevron-right"></i>
                                                                <?php endif; ?>
                                                            </div>
                                                            
                                                            <?php if ($hasChildren): ?>
                                                                <div class="mega_children" style="display:none;">
                                                                    <?php renderReligionMega($conn, $id); ?>
                                                                </div>
                                                            <?php endif; ?>
                                                            <?php
                                                        }
                                                    }
                                                }
                                                renderReligionMega($conn);
                                                ?>
                                            </div>

                                            <!-- University Items -->
                                            <div class="mega_subcategory_wrapper" id="university_subcategories" style="display:none">
                                                <?php
                                                function renderUniversityMega($conn, $parent_id = null) {
                                                    if (is_null($parent_id)) {
                                                        $sql = "SELECT * FROM University WHERE parent_id IS NULL ORDER BY id ASC";
                                                    } else {
                                                        $parent_id = (int)$parent_id;
                                                        $sql = "SELECT * FROM University WHERE parent_id = $parent_id ORDER BY id ASC";
                                                    }
                                                    
                                                    $result = $conn->query($sql);
                                                    
                                                    if ($result && $result->num_rows > 0) {
                                                        while ($row = $result->fetch_assoc()) {
                                                            $id = (int)$row['id'];
                                                            $name = htmlspecialchars($row['name']);
                                                            
                                                            $childCheck = $conn->query("SELECT COUNT(*) AS cnt FROM University WHERE parent_id = $id");
                                                            $hasChildren = 0;
                                                            if ($childCheck) {
                                                                $childRow = $childCheck->fetch_assoc();
                                                                $hasChildren = (int)$childRow['cnt'];
                                                            }
                                                            ?>
                                                            <div class="mega_item <?php echo $hasChildren ? 'has-children' : ''; ?>" 
                                                                data-type="university"
                                                                data-value="<?php echo $name; ?>"
                                                                data-id="<?php echo $id; ?>">
                                                                <span><?php echo $name; ?></span>
                                                                <?php if ($hasChildren): ?>
                                                                    <i class="fa-solid fa-chevron-right"></i>
                                                                <?php endif; ?>
                                                            </div>
                                                            
                                                            <?php if ($hasChildren): ?>
                                                                <div class="mega_children" style="display:none;">
                                                                    <?php renderUniversityMega($conn, $id); ?>
                                                                </div>
                                                            <?php endif; ?>
                                                            <?php
                                                        }
                                                    }
                                                }
                                                renderUniversityMega($conn);
                                                ?>
                                            </div>

                                            <!-- Hobbies/Interests Items -->
                                            <div class="mega_subcategory_wrapper" id="hobbies_subcategories" style="display:none">
                                                <?php
                                                $result = $conn->query("SELECT * FROM Interest ORDER BY id DESC");
                                                while ($rows = $result->fetch_assoc()):
                                                ?>
                                                <div class="mega_item" data-type="interest" data-value="<?= htmlspecialchars($rows['name']) ?>">
                                                    <span><?= htmlspecialchars($rows['name']) ?></span>
                                                </div>
                                                <?php endwhile; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </form>
            <div class="fund_raisers_grid ">
                <div class="row">
                    <?php 
                    $Q="SELECT * FROM fund_raise_applications where status='2'order by id desc limit 3";
                    $re=mysqli_query($conn,$Q);
                    while($row=mysqli_fetch_assoc($re)){
                        ?>
                        
                         <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 mt-4">
                        <div class="fund_raisers_grid_item">
                            <h4 class="fund_raisers_grid_item_heading">
                                <?php
                                
                                $SQsL="SELECT * FROM donee_information where application_id='".$row['id']."'";
                                $ress=mysqli_query($conn,$SQsL);
                                $rowsn=mysqli_fetch_assoc($ress);
                                echo $rowsn['fname'] ?? '';
                                
                                ?>
                                
                                </h4>
                            <div class="grid_image_wrapper">
                                        <a href="Fundraisers-Profile-Page.php?id=<?php echo $row['id']; ?>">  <?php
                                        if($row['cover_photo']){
                                            ?>
                                                  <img src="<?php echo $row['cover_photo']; ?>" alt="" srcset="<?php echo $row['cover_photo']; ?>">
                                            <?php
                                        }else{
                                            ?>
                                                  <img src="./assets/images/dummy_girl.png" alt="" srcset="./assets/images/dummy_girl.png">
                                            <?php
                                        }
                                        ?></a>
                                <div class="location_bedge">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <?php echo $row['state'] ?>
                                </div>
                                <svg width="52" height="41" viewBox="0 0 52 41" fill="none" xmlns="http://www.w3.org/2000/svg" class="verified_tag">
                                  <path d="M40 15.6003L30.4208 27.2384C27.518 27.8131 21.2771 28.6177 19.5354 27.2384C17.3583 25.5142 16.052 24.2211 13.4395 21.2038C10.827 18.1865 12.5687 16.4624 12.5687 14.3072C12.5687 12.152 20.8416 14.3072 22.5833 14.3072C24.325 14.3072 29.55 9.99676 30.4208 9.13468C31.1175 8.44501 35.3555 10.5715 37.3875 11.7209L40 15.6003Z" fill="#219D80" />
                                  <path d="M17.9636 41L13.4727 34.7524L4.96364 33.1905L5.79091 25.9667L0 20.5L5.79091 15.0333L4.96364 7.80952L13.4727 6.24762L17.9636 0L26 2.83095L34.0364 0L38.5273 6.24762L47.0364 7.80952L46.2091 15.0333L52 20.5L46.2091 25.9667L47.0364 33.1905L38.5273 34.7524L34.0364 41L26 38.169L17.9636 41ZM23.5182 27.431L36.8727 16.4L33.5636 13.569L23.5182 21.8667L18.4364 17.7667L15.1273 20.5L23.5182 27.431Z" fill="#FFCC4A" />
                                </svg>
                            </div>
                            <div class="fund_raisers_grid_item_details_wrapper">
                               <a style="text-decoration:none;" href="Fundraisers-Profile-Page.php?id=<?php echo $row['id']; ?>">
                                   <h1 class="fund_raisers_grid_item_title">
                                    <?php echo $row['fundraiser_title']; ?>
                                </h1>
                               </a> 
                                <div class="fund_raisers_grid_item_medical_icons_wrapper" style="display:none;">
                                    <span class="fund_raisers_grid_item_medical_icons_title"><?php echo $row['what_best_desc']; ?>:</span>
                                    <span class="fund_raisers_grid_item_medical_icon">
                                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.66 2.66602H22.34C23.8853 2.66602 24.6573 2.66602 25.2813 2.88335C25.8694 3.09231 26.4015 3.43383 26.8364 3.88146C27.2714 4.32909 27.5974 4.87081 27.7893 5.46468C28 6.10735 28 6.90202 28 8.49268V27.1647C28 28.3087 26.6867 28.9167 25.856 28.1567C25.623 27.9413 25.3173 27.8218 25 27.8218C24.6827 27.8218 24.377 27.9413 24.144 28.1567L23.5 28.746C23.0917 29.1236 22.5561 29.3333 22 29.3333C21.4439 29.3333 20.9083 29.1236 20.5 28.746C20.0917 28.3685 19.5561 28.1588 19 28.1588C18.4439 28.1588 17.9083 28.3685 17.5 28.746C17.0917 29.1236 16.5561 29.3333 16 29.3333C15.4439 29.3333 14.9083 29.1236 14.5 28.746C14.0917 28.3685 13.5561 28.1588 13 28.1588C12.4439 28.1588 11.9083 28.3685 11.5 28.746C11.0917 29.1236 10.5561 29.3333 10 29.3333C9.44391 29.3333 8.90828 29.1236 8.5 28.746L7.856 28.1567C7.62295 27.9413 7.3173 27.8218 7 27.8218C6.6827 27.8218 6.37705 27.9413 6.144 28.1567C5.31333 28.9167 4 28.3087 4 27.1647V8.49268C4 6.90202 4 6.10602 4.21067 5.46602C4.61067 4.24868 5.53733 3.29402 6.71867 2.88335C7.34267 2.66602 8.11467 2.66602 9.66 2.66602ZM9.33333 8.99935C9.06812 8.99935 8.81376 9.10471 8.62623 9.29224C8.43869 9.47978 8.33333 9.73413 8.33333 9.99935C8.33333 10.2646 8.43869 10.5189 8.62623 10.7065C8.81376 10.894 9.06812 10.9993 9.33333 10.9993H10C10.2652 10.9993 10.5196 10.894 10.7071 10.7065C10.8946 10.5189 11 10.2646 11 9.99935C11 9.73413 10.8946 9.47978 10.7071 9.29224C10.5196 9.10471 10.2652 8.99935 10 8.99935H9.33333ZM14 8.99935C13.7348 8.99935 13.4804 9.10471 13.2929 9.29224C13.1054 9.47978 13 9.73413 13 9.99935C13 10.2646 13.1054 10.5189 13.2929 10.7065C13.4804 10.894 13.7348 10.9993 14 10.9993H22.6667C22.9319 10.9993 23.1862 10.894 23.3738 10.7065C23.5613 10.5189 23.6667 10.2646 23.6667 9.99935C23.6667 9.73413 23.5613 9.47978 23.3738 9.29224C23.1862 9.10471 22.9319 8.99935 22.6667 8.99935H14ZM9.33333 13.666C9.06812 13.666 8.81376 13.7714 8.62623 13.9589C8.43869 14.1464 8.33333 14.4008 8.33333 14.666C8.33333 14.9312 8.43869 15.1856 8.62623 15.3731C8.81376 15.5607 9.06812 15.666 9.33333 15.666H10C10.2652 15.666 10.5196 15.5607 10.7071 15.3731C10.8946 15.1856 11 14.9312 11 14.666C11 14.4008 10.8946 14.1464 10.7071 13.9589C10.5196 13.7714 10.2652 13.666 10 13.666H9.33333ZM14 13.666C13.7348 13.666 13.4804 13.7714 13.2929 13.9589C13.1054 14.1464 13 14.4008 13 14.666C13 14.9312 13.1054 15.1856 13.2929 15.3731C13.4804 15.5607 13.7348 15.666 14 15.666H22.6667C22.9319 15.666 23.1862 15.5607 23.3738 15.3731C23.5613 15.1856 23.6667 14.9312 23.6667 14.666C23.6667 14.4008 23.5613 14.1464 23.3738 13.9589C23.1862 13.7714 22.9319 13.666 22.6667 13.666H14ZM9.33333 18.3327C9.06812 18.3327 8.81376 18.438 8.62623 18.6256C8.43869 18.8131 8.33333 19.0675 8.33333 19.3327C8.33333 19.5979 8.43869 19.8523 8.62623 20.0398C8.81376 20.2273 9.06812 20.3327 9.33333 20.3327H10C10.2652 20.3327 10.5196 20.2273 10.7071 20.0398C10.8946 19.8523 11 19.5979 11 19.3327C11 19.0675 10.8946 18.8131 10.7071 18.6256C10.5196 18.438 10.2652 18.3327 10 18.3327H9.33333ZM14 18.3327C13.7348 18.3327 13.4804 18.438 13.2929 18.6256C13.1054 18.8131 13 19.0675 13 19.3327C13 19.5979 13.1054 19.8523 13.2929 20.0398C13.4804 20.2273 13.7348 20.3327 14 20.3327H22.6667C22.9319 20.3327 23.1862 20.2273 23.3738 20.0398C23.5613 19.8523 23.6667 19.5979 23.6667 19.3327C23.6667 19.0675 23.5613 18.8131 23.3738 18.6256C23.1862 18.438 22.9319 18.3327 22.6667 18.3327H14Z" fill="black" />
                                            <path d="M13.333 5.58941C13.3923 5.59168 13.4698 5.59395 13.5655 5.59622C13.6613 5.59849 13.757 5.59963 13.8527 5.59963C13.9622 5.59963 14.0682 5.59849 14.1707 5.59622C14.2733 5.59395 14.3463 5.59282 14.3896 5.59282C14.6722 5.59282 14.8831 5.64277 15.0222 5.74267C15.1635 5.84257 15.2342 5.97085 15.2342 6.12751C15.2342 6.20698 15.2102 6.28758 15.1624 6.36932C15.1145 6.45106 15.0404 6.52371 14.9401 6.58728C14.8398 6.65086 14.7099 6.6974 14.5503 6.72692V6.73373C14.7646 6.74962 14.9344 6.78822 15.0598 6.84952C15.1851 6.91083 15.2752 6.98462 15.3299 7.07089C15.3846 7.15717 15.412 7.24686 15.412 7.33994C15.412 7.48298 15.3744 7.60332 15.2991 7.70095C15.2239 7.79858 15.1156 7.8735 14.9743 7.92573C14.833 7.97568 14.6643 8.00065 14.4682 8.00065C14.4135 8.00065 14.3349 7.99952 14.2323 7.99725C14.1297 7.9927 14.0055 7.99043 13.8596 7.99043C13.7593 7.99043 13.6613 7.99157 13.5655 7.99384C13.4698 7.99384 13.3923 7.99611 13.333 8.00065V7.93254C13.406 7.928 13.4607 7.91891 13.4971 7.90529C13.5336 7.89167 13.5575 7.86442 13.5689 7.82355C13.5826 7.78269 13.5895 7.72138 13.5895 7.63965V5.95042C13.5895 5.86641 13.5826 5.80511 13.5689 5.76651C13.5575 5.72564 13.5325 5.69839 13.4937 5.68477C13.4572 5.66888 13.4037 5.6598 13.333 5.65753V5.58941ZM14.3451 5.65753C14.2562 5.65753 14.1981 5.67683 14.1707 5.71542C14.1457 5.75402 14.1331 5.83235 14.1331 5.95042V7.63965C14.1331 7.71911 14.1388 7.77928 14.1502 7.82015C14.1639 7.86102 14.1867 7.88826 14.2186 7.90189C14.2528 7.91551 14.303 7.92232 14.3691 7.92232C14.5332 7.92232 14.6529 7.87123 14.7281 7.76906C14.8056 7.66462 14.8444 7.51704 14.8444 7.32632C14.8444 7.1515 14.7999 7.0164 14.711 6.92104C14.6244 6.82568 14.4796 6.778 14.2767 6.778H13.9861C13.9861 6.778 13.9861 6.76892 13.9861 6.75076C13.9861 6.73032 13.9861 6.72011 13.9861 6.72011H14.2802C14.3873 6.72011 14.4694 6.69513 14.5264 6.64518C14.5833 6.59296 14.6232 6.52485 14.646 6.44084C14.6688 6.35456 14.6802 6.26261 14.6802 6.16498C14.6802 5.99696 14.654 5.87095 14.6016 5.78694C14.5492 5.70067 14.4637 5.65753 14.3451 5.65753Z" fill="white" />
                                            <path d="M16.034 5.36123C16.1298 5.36123 16.205 5.38507 16.2597 5.43275C16.3167 5.47816 16.3452 5.54173 16.3452 5.62347C16.3452 5.70521 16.3167 5.76991 16.2597 5.81759C16.205 5.863 16.1298 5.88571 16.034 5.88571C15.9383 5.88571 15.8619 5.863 15.8049 5.81759C15.7502 5.76991 15.7229 5.70521 15.7229 5.62347C15.7229 5.54173 15.7502 5.47816 15.8049 5.43275C15.8619 5.38507 15.9383 5.36123 16.034 5.36123ZM16.3007 6.20244V7.68392C16.3007 7.77928 16.3167 7.84399 16.3486 7.87805C16.3828 7.9121 16.4398 7.92913 16.5196 7.92913V8.00065C16.4785 7.99838 16.4147 7.99611 16.3281 7.99384C16.2415 7.9893 16.1537 7.98703 16.0648 7.98703C15.9759 7.98703 15.8858 7.9893 15.7947 7.99384C15.7035 7.99611 15.6351 7.99838 15.5895 8.00065V7.92913C15.6693 7.92913 15.7251 7.9121 15.757 7.87805C15.7912 7.84399 15.8083 7.77928 15.8083 7.68392V6.61112C15.8083 6.50895 15.7924 6.43403 15.7605 6.38635C15.7308 6.3364 15.6738 6.31142 15.5895 6.31142V6.2399C15.6624 6.24671 15.7331 6.25012 15.8015 6.25012C15.8972 6.25012 15.9861 6.24671 16.0682 6.2399C16.1526 6.23082 16.2301 6.21833 16.3007 6.20244Z" fill="white" />
                                            <path d="M17.3656 5.33398V7.68392C17.3656 7.77928 17.3816 7.84399 17.4135 7.87805C17.4477 7.9121 17.5047 7.92913 17.5844 7.92913V8.00065C17.5411 7.99838 17.4762 7.99611 17.3895 7.99384C17.3029 7.9893 17.2152 7.98703 17.1263 7.98703C17.0373 7.98703 16.9473 7.9893 16.8561 7.99384C16.7672 7.99611 16.7 7.99838 16.6544 8.00065V7.92913C16.7342 7.92913 16.79 7.9121 16.8219 7.87805C16.8561 7.84399 16.8732 7.77928 16.8732 7.68392V5.74267C16.8732 5.6405 16.8573 5.56557 16.8254 5.51789C16.7957 5.46794 16.7387 5.44297 16.6544 5.44297V5.37145C16.7273 5.37826 16.798 5.38166 16.8664 5.38166C16.9598 5.38166 17.0487 5.37826 17.1331 5.37145C17.2174 5.36237 17.2949 5.34988 17.3656 5.33398Z" fill="white" />
                                            <path d="M18.4475 5.33398V7.68392C18.4475 7.77928 18.4635 7.84399 18.4954 7.87805C18.5296 7.9121 18.5866 7.92913 18.6663 7.92913V8.00065C18.623 7.99838 18.5581 7.99611 18.4714 7.99384C18.3848 7.9893 18.2971 7.98703 18.2082 7.98703C18.1192 7.98703 18.0292 7.9893 17.938 7.99384C17.8491 7.99611 17.7819 7.99838 17.7363 8.00065V7.92913C17.8161 7.92913 17.8719 7.9121 17.9038 7.87805C17.938 7.84399 17.9551 7.77928 17.9551 7.68392V5.74267C17.9551 5.6405 17.9392 5.56557 17.9072 5.51789C17.8776 5.46794 17.8206 5.44297 17.7363 5.44297V5.37145C17.8092 5.37826 17.8799 5.38166 17.9483 5.38166C18.0417 5.38166 18.1306 5.37826 18.215 5.37145C18.2993 5.36237 18.3768 5.34988 18.4475 5.33398Z" fill="white" />
                                        </svg>
                                    </span>
                                    <span class="fund_raisers_grid_item_medical_icon">
                                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path opacity="0.3" fill-rule="evenodd" clip-rule="evenodd" d="M9.66 2.66602H22.34C23.8853 2.66602 24.6573 2.66602 25.2813 2.88335C25.8694 3.09231 26.4015 3.43383 26.8364 3.88146C27.2714 4.32909 27.5974 4.87081 27.7893 5.46468C28 6.10735 28 6.90202 28 8.49268V27.1647C28 28.3087 26.6867 28.9167 25.856 28.1567C25.623 27.9413 25.3173 27.8218 25 27.8218C24.6827 27.8218 24.377 27.9413 24.144 28.1567L23.5 28.746C23.0917 29.1236 22.5561 29.3333 22 29.3333C21.4439 29.3333 20.9083 29.1236 20.5 28.746C20.0917 28.3685 19.5561 28.1588 19 28.1588C18.4439 28.1588 17.9083 28.3685 17.5 28.746C17.0917 29.1236 16.5561 29.3333 16 29.3333C15.4439 29.3333 14.9083 29.1236 14.5 28.746C14.0917 28.3685 13.5561 28.1588 13 28.1588C12.4439 28.1588 11.9083 28.3685 11.5 28.746C11.0917 29.1236 10.5561 29.3333 10 29.3333C9.44391 29.3333 8.90828 29.1236 8.5 28.746L7.856 28.1567C7.62295 27.9413 7.3173 27.8218 7 27.8218C6.6827 27.8218 6.37705 27.9413 6.144 28.1567C5.31333 28.9167 4 28.3087 4 27.1647V8.49268C4 6.90202 4 6.10602 4.21067 5.46602C4.61067 4.24868 5.53733 3.29402 6.71867 2.88335C7.34267 2.66602 8.11467 2.66602 9.66 2.66602ZM9.33333 8.99935C9.06812 8.99935 8.81376 9.10471 8.62623 9.29224C8.43869 9.47978 8.33333 9.73413 8.33333 9.99935C8.33333 10.2646 8.43869 10.5189 8.62623 10.7065C8.81376 10.894 9.06812 10.9993 9.33333 10.9993H10C10.2652 10.9993 10.5196 10.894 10.7071 10.7065C10.8946 10.5189 11 10.2646 11 9.99935C11 9.73413 10.8946 9.47978 10.7071 9.29224C10.5196 9.10471 10.2652 8.99935 10 8.99935H9.33333ZM14 8.99935C13.7348 8.99935 13.4804 9.10471 13.2929 9.29224C13.1054 9.47978 13 9.73413 13 9.99935C13 10.2646 13.1054 10.5189 13.2929 10.7065C13.4804 10.894 13.7348 10.9993 14 10.9993H22.6667C22.9319 10.9993 23.1862 10.894 23.3738 10.7065C23.5613 10.5189 23.6667 10.2646 23.6667 9.99935C23.6667 9.73413 23.5613 9.47978 23.3738 9.29224C23.1862 9.10471 22.9319 8.99935 22.6667 8.99935H14ZM9.33333 13.666C9.06812 13.666 8.81376 13.7714 8.62623 13.9589C8.43869 14.1464 8.33333 14.4008 8.33333 14.666C8.33333 14.9312 8.43869 15.1856 8.62623 15.3731C8.81376 15.5607 9.06812 15.666 9.33333 15.666H10C10.2652 15.666 10.5196 15.5607 10.7071 15.3731C10.8946 15.1856 11 14.9312 11 14.666C11 14.4008 10.8946 14.1464 10.7071 13.9589C10.5196 13.7714 10.2652 13.666 10 13.666H9.33333ZM14 13.666C13.7348 13.666 13.4804 13.7714 13.2929 13.9589C13.1054 14.1464 13 14.4008 13 14.666C13 14.9312 13.1054 15.1856 13.2929 15.3731C13.4804 15.5607 13.7348 15.666 14 15.666H22.6667C22.9319 15.666 23.1862 15.5607 23.3738 15.3731C23.5613 15.1856 23.6667 14.9312 23.6667 14.666C23.6667 14.4008 23.5613 14.1464 23.3738 13.9589C23.1862 13.7714 22.9319 13.666 22.6667 13.666H14ZM9.33333 18.3327C9.06812 18.3327 8.81376 18.438 8.62623 18.6256C8.43869 18.8131 8.33333 19.0675 8.33333 19.3327C8.33333 19.5979 8.43869 19.8523 8.62623 20.0398C8.81376 20.2273 9.06812 20.3327 9.33333 20.3327H10C10.2652 20.3327 10.5196 20.2273 10.7071 20.0398C10.8946 19.8523 11 19.5979 11 19.3327C11 19.0675 10.8946 18.8131 10.7071 18.6256C10.5196 18.438 10.2652 18.3327 10 18.3327H9.33333ZM14 18.3327C13.7348 18.3327 13.4804 18.438 13.2929 18.6256C13.1054 18.8131 13 19.0675 13 19.3327C13 19.5979 13.1054 19.8523 13.2929 20.0398C13.4804 20.2273 13.7348 20.3327 14 20.3327H22.6667C22.9319 20.3327 23.1862 20.2273 23.3738 20.0398C23.5613 19.8523 23.6667 19.5979 23.6667 19.3327C23.6667 19.0675 23.5613 18.8131 23.3738 18.6256C23.1862 18.438 22.9319 18.3327 22.6667 18.3327H14Z" fill="black" />
                                            <g opacity="0.3">
                                                <path d="M13.333 5.58941C13.3923 5.59168 13.4698 5.59395 13.5655 5.59622C13.6613 5.59849 13.757 5.59963 13.8527 5.59963C13.9622 5.59963 14.0682 5.59849 14.1707 5.59622C14.2733 5.59395 14.3463 5.59282 14.3896 5.59282C14.6722 5.59282 14.8831 5.64277 15.0222 5.74267C15.1635 5.84257 15.2342 5.97085 15.2342 6.12751C15.2342 6.20698 15.2102 6.28758 15.1624 6.36932C15.1145 6.45106 15.0404 6.52371 14.9401 6.58728C14.8398 6.65086 14.7099 6.6974 14.5503 6.72692V6.73373C14.7646 6.74962 14.9344 6.78822 15.0598 6.84952C15.1851 6.91083 15.2752 6.98462 15.3299 7.07089C15.3846 7.15717 15.412 7.24686 15.412 7.33994C15.412 7.48298 15.3744 7.60332 15.2991 7.70095C15.2239 7.79858 15.1156 7.8735 14.9743 7.92573C14.833 7.97568 14.6643 8.00065 14.4682 8.00065C14.4135 8.00065 14.3349 7.99952 14.2323 7.99725C14.1297 7.9927 14.0055 7.99043 13.8596 7.99043C13.7593 7.99043 13.6613 7.99157 13.5655 7.99384C13.4698 7.99384 13.3923 7.99611 13.333 8.00065V7.93254C13.406 7.928 13.4607 7.91891 13.4971 7.90529C13.5336 7.89167 13.5575 7.86442 13.5689 7.82355C13.5826 7.78269 13.5895 7.72138 13.5895 7.63965V5.95042C13.5895 5.86641 13.5826 5.80511 13.5689 5.76651C13.5575 5.72564 13.5325 5.69839 13.4937 5.68477C13.4572 5.66888 13.4037 5.6598 13.333 5.65753V5.58941ZM14.3451 5.65753C14.2562 5.65753 14.1981 5.67683 14.1707 5.71542C14.1457 5.75402 14.1331 5.83235 14.1331 5.95042V7.63965C14.1331 7.71911 14.1388 7.77928 14.1502 7.82015C14.1639 7.86102 14.1867 7.88826 14.2186 7.90189C14.2528 7.91551 14.303 7.92232 14.3691 7.92232C14.5332 7.92232 14.6529 7.87123 14.7281 7.76906C14.8056 7.66462 14.8444 7.51704 14.8444 7.32632C14.8444 7.1515 14.7999 7.0164 14.711 6.92104C14.6244 6.82568 14.4796 6.778 14.2767 6.778H13.9861C13.9861 6.778 13.9861 6.76892 13.9861 6.75076C13.9861 6.73032 13.9861 6.72011 13.9861 6.72011H14.2802C14.3873 6.72011 14.4694 6.69513 14.5264 6.64518C14.5833 6.59296 14.6232 6.52485 14.646 6.44084C14.6688 6.35456 14.6802 6.26261 14.6802 6.16498C14.6802 5.99696 14.654 5.87095 14.6016 5.78694C14.5492 5.70067 14.4637 5.65753 14.3451 5.65753Z" fill="white" />
                                                <path d="M16.034 5.36123C16.1298 5.36123 16.205 5.38507 16.2597 5.43275C16.3167 5.47816 16.3452 5.54173 16.3452 5.62347C16.3452 5.70521 16.3167 5.76991 16.2597 5.81759C16.205 5.863 16.1298 5.88571 16.034 5.88571C15.9383 5.88571 15.8619 5.863 15.8049 5.81759C15.7502 5.76991 15.7229 5.70521 15.7229 5.62347C15.7229 5.54173 15.7502 5.47816 15.8049 5.43275C15.8619 5.38507 15.9383 5.36123 16.034 5.36123ZM16.3007 6.20244V7.68392C16.3007 7.77928 16.3167 7.84399 16.3486 7.87805C16.3828 7.9121 16.4398 7.92913 16.5196 7.92913V8.00065C16.4785 7.99838 16.4147 7.99611 16.3281 7.99384C16.2415 7.9893 16.1537 7.98703 16.0648 7.98703C15.9759 7.98703 15.8858 7.9893 15.7947 7.99384C15.7035 7.99611 15.6351 7.99838 15.5895 8.00065V7.92913C15.6693 7.92913 15.7251 7.9121 15.757 7.87805C15.7912 7.84399 15.8083 7.77928 15.8083 7.68392V6.61112C15.8083 6.50895 15.7924 6.43403 15.7605 6.38635C15.7308 6.3364 15.6738 6.31142 15.5895 6.31142V6.2399C15.6624 6.24671 15.7331 6.25012 15.8015 6.25012C15.8972 6.25012 15.9861 6.24671 16.0682 6.2399C16.1526 6.23082 16.2301 6.21833 16.3007 6.20244Z" fill="white" />
                                                <path d="M17.3656 5.33398V7.68392C17.3656 7.77928 17.3816 7.84399 17.4135 7.87805C17.4477 7.9121 17.5047 7.92913 17.5844 7.92913V8.00065C17.5411 7.99838 17.4762 7.99611 17.3895 7.99384C17.3029 7.9893 17.2152 7.98703 17.1263 7.98703C17.0373 7.98703 16.9473 7.9893 16.8561 7.99384C16.7672 7.99611 16.7 7.99838 16.6544 8.00065V7.92913C16.7342 7.92913 16.79 7.9121 16.8219 7.87805C16.8561 7.84399 16.8732 7.77928 16.8732 7.68392V5.74267C16.8732 5.6405 16.8573 5.56557 16.8254 5.51789C16.7957 5.46794 16.7387 5.44297 16.6544 5.44297V5.37145C16.7273 5.37826 16.798 5.38166 16.8664 5.38166C16.9598 5.38166 17.0487 5.37826 17.1331 5.37145C17.2174 5.36237 17.2949 5.34988 17.3656 5.33398Z" fill="white" />
                                                <path d="M18.4475 5.33398V7.68392C18.4475 7.77928 18.4635 7.84399 18.4954 7.87805C18.5296 7.9121 18.5866 7.92913 18.6663 7.92913V8.00065C18.623 7.99838 18.5581 7.99611 18.4714 7.99384C18.3848 7.9893 18.2971 7.98703 18.2082 7.98703C18.1192 7.98703 18.0292 7.9893 17.938 7.99384C17.8491 7.99611 17.7819 7.99838 17.7363 8.00065V7.92913C17.8161 7.92913 17.8719 7.9121 17.9038 7.87805C17.938 7.84399 17.9551 7.77928 17.9551 7.68392V5.74267C17.9551 5.6405 17.9392 5.56557 17.9072 5.51789C17.8776 5.46794 17.8206 5.44297 17.7363 5.44297V5.37145C17.8092 5.37826 17.8799 5.38166 17.9483 5.38166C18.0417 5.38166 18.1306 5.37826 18.215 5.37145C18.2993 5.36237 18.3768 5.34988 18.4475 5.33398Z" fill="white" />
                                            </g>
                                        </svg>
                                    </span>
                                </div>
                                <div class="fund_raisers_grid_item_prograssbar_wrapper  mt-2">
                                    <?php 
                                        // $Q_pay="SELECT SUM(`donated_amount`) as `total_donation` FROM `donations` WHERE `fundraiser_id`='".$row['id']."'";
                                        // $pay_run=mysqli_query($conn,$Q_pay);
                                        // $row_pay=mysqli_fetch_assoc($pay_run);
                                        //     $row_pay['total_donation'] ?? 0;
                                        //     $prograss=0;
                                        //     $remaining=$row['target_amount'];
                                        //     if($row_pay['total_donation']>=$row['target_amount']){
                                        //         $prograss=100;
                                        //     }else{
                                        //       $remaining = ($row['target_amount']-$row_pay['total_donation']);
                                        //       $prograss = floor((($row_pay['total_donation']/$row['target_amount'])*100));
                                        //     }
                                        
                                       
                                        $fundraiser_id = (int) $row['id'];
                                        
                                        $q = "SELECT COALESCE(SUM(donated_amount), 0) AS total_donation
                                              FROM donations
                                              WHERE fundraiser_id = $fundraiser_id";
                                        
                                        $pay_run = mysqli_query($conn, $q);
                                        $row_pay = mysqli_fetch_assoc($pay_run);
                                        
                                        $total_donation = (float) ($row_pay['total_donation'] ?? 0);
                                        $target_amount  = (float) ($row['target_amount'] ?? 0);
                                        
                                        $progress  = 0;
                                        $remaining = $target_amount;
                                        
                                        if ($target_amount > 0) {
                                            if ($total_donation >= $target_amount) {
                                                $progress  = 100;
                                                $remaining = 0;
                                            } else {
                                                $remaining = $target_amount - $total_donation;
                                                $progress  = (int) floor(($total_donation / $target_amount) * 100);
                                            }
                                        }
                                         
                                        ?>
                                    
                                    <div class="progress fund_raisers_grid_item_prograssbar_outer">
                                        <div class="progress-bar fund_raisers_grid_item_prograssbar_inner " role="progressbar" style="width: <?php echo $prograss; ?>%" aria-valuenow="<?php echo $prograss; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-6">
                                            <span class="fund_raisers_grid_item_goal">Goal: $<?php echo number_format($row['target_amount']); ?></span>
                                        </div>
                                        <div class="col-6 text-end">
                                              <?php if($prograss==100){
                                                 ?>
                                                 <span class="fund_raisers_grid_item_remaining">Completed</span>
                                                 
                                                 <?php
                                                 }else{
                                                 ?>
                                                 <span class="fund_raisers_grid_item_remaining">Remaining: $<?php echo number_format($remaining); ?></span>
                                                 <?php
                                                 } ?>
                                        </div>
                                    </div>
                                </div>
                                <ul class="fund_raisers_grid_item_tags_wrapper">
                                    <li>
                                        <svg width="13" height="15" viewBox="0 0 13 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3.80014 1.24979L2.39183 5.29989C1.93188 6.62222 1.76367 8.02846 1.89877 9.42197C2.03387 10.8155 2.46906 12.1632 3.17446 13.3726L3.52137 13.9673L2.33195 14.6611L1.98503 14.0664C1.17943 12.6852 0.682433 11.146 0.528206 9.55457C0.373978 7.9631 0.566175 6.35711 1.09159 4.84698L2.4999 0.796875L3.80014 1.24979ZM9.61924 1.24979L11.0282 5.29989C11.4881 6.62227 11.6562 8.02853 11.521 9.42204C11.3857 10.8155 10.9504 12.1633 10.2449 13.3726L9.89801 13.9673L11.0874 14.6611L11.4343 14.0664C12.2401 12.6853 12.7372 11.1461 12.8915 9.55465C13.0459 7.96318 12.8538 6.35716 12.3285 4.84698L10.9195 0.796875L9.61924 1.24979ZM7.39801 14.0636V10.5628L9.60547 8.35537L8.63218 7.38207L6.70969 9.30456L4.7872 7.38207L3.81391 8.35537L6.02137 10.5628V14.0636H7.39801Z" fill="white" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M6.45748 1.67383C5.32174 1.67383 4.73942 3.03533 5.5248 3.8565L5.99561 4.34866L4.61621 5.79138L5.36235 6.50518L6.71009 5.0948L8.05783 6.5038L8.80398 5.7907L7.42457 4.34797L7.89539 3.85582C8.68008 3.03465 8.09913 1.67383 6.96271 1.67383H6.45748ZM7.14924 3.14271L6.71009 3.60182L6.27094 3.14271C6.23608 3.10621 6.21268 3.06028 6.20365 3.01062C6.19462 2.96096 6.20035 2.90974 6.22012 2.8633C6.2399 2.81686 6.27286 2.77723 6.31493 2.74933C6.35699 2.72143 6.40631 2.70647 6.45679 2.70631H6.96271C7.18986 2.70631 7.30687 2.97889 7.14924 3.14271Z" fill="white" />
                                        </svg>
                                        <span>Cancer</span>
                                    </li>
                                    <li>
                                        <svg width="15" height="10" viewBox="0 0 15 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.17285 7.62296V8.99961C3.17285 9.18216 3.24537 9.35724 3.37446 9.48633C3.50354 9.61541 3.67862 9.68793 3.86118 9.68793H14.186C14.3686 9.68793 14.5437 9.61541 14.6728 9.48633C14.8018 9.35724 14.8744 9.18216 14.8744 8.99961V3.49301C14.8744 3.31046 14.8018 3.13538 14.6728 3.00629C14.5437 2.87721 14.3686 2.80469 14.186 2.80469H13.3291V4.06742C13.4235 4.20798 13.5511 4.32316 13.7005 4.4028C13.85 4.48245 14.0167 4.52411 14.186 4.52412V7.96712C13.9132 7.96867 13.6521 8.07813 13.4597 8.27159C13.2674 8.46505 13.1594 8.72678 13.1594 8.99961H4.89194C4.8885 8.72828 4.7784 8.46922 4.58544 8.27845C4.39248 8.08768 4.13218 7.98054 3.86083 7.9802V7.62296H3.17285Z" fill="white" />
                                            <path d="M8.16638 3.49188C8.16638 3.85699 8.02134 4.20715 7.76317 4.46532C7.505 4.72349 7.15484 4.86853 6.78973 4.86853C6.42462 4.86853 6.07447 4.72349 5.8163 4.46532C5.55813 4.20715 5.41309 3.85699 5.41309 3.49188C5.41309 3.12677 5.55813 2.77662 5.8163 2.51845C6.07447 2.26027 6.42462 2.11523 6.78973 2.11523C7.15484 2.11523 7.505 2.26027 7.76317 2.51845C8.02134 2.77662 8.16638 3.12677 8.16638 3.49188Z" fill="white" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M1.62778 0.0507812C1.44522 0.0507812 1.27014 0.123301 1.14106 0.252387C1.01197 0.381473 0.939453 0.556551 0.939453 0.739106V6.2457C0.939453 6.42826 1.01197 6.60333 1.14106 6.73242C1.27014 6.8615 1.44522 6.93402 1.62778 6.93402H11.9526C12.1352 6.93402 12.3103 6.8615 12.4394 6.73242C12.5684 6.60333 12.641 6.42826 12.641 6.2457V0.739106C12.641 0.556551 12.5684 0.381473 12.4394 0.252387C12.3103 0.123301 12.1352 0.0507812 11.9526 0.0507812H1.62778ZM2.65958 0.739106H10.9205C10.9209 1.01264 11.0298 1.27485 11.2233 1.46817C11.4168 1.66149 11.6791 1.77012 11.9526 1.77022V5.21321C11.6798 5.21476 11.4187 5.32422 11.2263 5.51768C11.034 5.71114 10.926 5.97288 10.926 6.2457H2.65889C2.65545 5.97438 2.54534 5.71532 2.35238 5.52454C2.15942 5.33377 1.89912 5.22663 1.62778 5.22629V1.77159C1.90149 1.77141 2.16393 1.66255 2.35741 1.46894C2.55089 1.27533 2.65958 1.01282 2.65958 0.739106Z" fill="white" />
                                        </svg>
                                        <span>Utilities</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7019 5.80408C10.7019 6.5343 10.4118 7.23461 9.89548 7.75095C9.37914 8.2673 8.67883 8.55737 7.94861 8.55737C7.21839 8.55737 6.51808 8.2673 6.00173 7.75095C5.48539 7.23461 5.19531 6.5343 5.19531 5.80408C5.19531 5.07386 5.48539 4.37355 6.00173 3.8572C6.51808 3.34086 7.21839 3.05078 7.94861 3.05078C8.67883 3.05078 9.37914 3.34086 9.89548 3.8572C10.4118 4.37355 10.7019 5.07386 10.7019 5.80408ZM9.32526 5.80408C9.32526 6.16919 9.18022 6.51934 8.92205 6.77752C8.66387 7.03569 8.31372 7.18073 7.94861 7.18073C7.5835 7.18073 7.23334 7.03569 6.97517 6.77752C6.717 6.51934 6.57196 6.16919 6.57196 5.80408C6.57196 5.43897 6.717 5.08881 6.97517 4.83064C7.23334 4.57247 7.5835 4.42743 7.94861 4.42743C8.31372 4.42743 8.66387 4.57247 8.92205 4.83064C9.18022 5.08881 9.32526 5.43897 9.32526 5.80408Z" fill="white" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M7.94852 0.296875C3.76695 0.296875 0.376953 3.68687 0.376953 7.86844C0.376953 12.05 3.76695 15.44 7.94852 15.44C12.1301 15.44 15.5201 12.05 15.5201 7.86844C15.5201 3.68687 12.1301 0.296875 7.94852 0.296875ZM1.7536 7.86844C1.7536 9.30704 2.24438 10.6314 3.06692 11.6831C3.64473 10.9247 4.38999 10.31 5.24453 9.88711C6.09908 9.4642 7.03979 9.24447 7.99326 9.24509C8.93446 9.24399 9.86348 9.45785 10.7095 9.87035C11.5555 10.2828 12.2961 10.8831 12.8749 11.6253C13.4713 10.8431 13.8728 9.93012 14.0463 8.96191C14.2198 7.99369 14.1603 6.99808 13.8726 6.05745C13.5849 5.11682 13.0774 4.25821 12.392 3.55267C11.7066 2.84713 10.8631 2.31495 9.93116 2.00014C8.99926 1.68533 8.00579 1.59696 7.03295 1.74234C6.06012 1.88771 5.13588 2.26265 4.33672 2.83614C3.53756 3.40963 2.88645 4.16517 2.43727 5.04025C1.98808 5.91534 1.75373 6.8848 1.7536 7.86844ZM7.94852 14.0634C6.52638 14.0657 5.14714 13.5764 4.04434 12.6785C4.48818 12.0429 5.07903 11.5239 5.76658 11.1658C6.45414 10.8077 7.21804 10.6211 7.99326 10.6217C8.7588 10.6211 9.51345 10.8031 10.1945 11.1527C10.8756 11.5022 11.4634 12.0093 11.9091 12.6316C10.7978 13.5588 9.39582 14.0656 7.94852 14.0634Z" fill="white" />
                                        </svg>
                                        <span>Job</span>
                                    </li>
                                    <?php if($row['religion'] != "" && $row['religion'] != " "){ ?>
                                        <li class="mb-2">
                                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.92446 2.10156H9.98943V6.23151H13.7752V8.29648H9.98943V15.868H7.92446V8.29648H4.13867V6.23151H7.92446V2.10156Z" fill="white" />
                                            </svg>
                                            <span><?php echo $row['religion'] ?></span>
                                        </li>
                                    <?php } ?>
                                    <?php if (!empty($row['university']) && trim(str_replace(['[', ']', '"'], '', $row['university'])) !== ''): ?>
                                        <li class="mb-2">
                                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <g clip-path="url(#clip0_1133_823)">
                                                    <path d="M8.82239 1.82617L0.5625 5.68079L2.76514 6.67198V8.54422C2.10435 8.76448 1.66382 9.42527 1.66382 10.0861C1.66382 10.7469 2.10435 11.4076 2.76514 11.6279V11.738L1.77395 14.0508C1.44356 15.042 1.66382 16.1433 3.3158 16.1433C4.96778 16.1433 5.18804 15.042 4.85764 14.0508L3.86646 11.738C4.52725 11.4076 4.96778 10.857 4.96778 10.0861C4.96778 9.31514 4.52725 8.76448 3.86646 8.54422V7.22264L8.82239 9.53541L17.0823 5.68079L8.82239 1.82617ZM13.6682 8.98475L8.71226 11.1874L6.0691 9.97593V10.0861C6.0691 10.857 5.7387 11.5178 5.18804 12.0684L5.84883 13.6103V13.7204C5.95896 14.1609 6.0691 14.6015 5.95896 15.042C6.72989 15.3724 7.61094 15.5927 8.71226 15.5927C12.3466 15.5927 13.6682 13.39 13.6682 12.2887V8.98475Z" fill="white" />
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_1133_823">
                                                        <rect width="16.5198" height="16.5198" fill="white" transform="translate(0.5625 0.724609)" />
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                            
                                            <span><?php echo str_replace(['[', ']', '"'], '', $row['university']); ?></span>

                                        </li>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($row['interest']) && trim(str_replace(['[', ']', '"'], '', $row['interest'])) !== ''): ?>
                                        <li class="mb-2">
                                            <svg width="17" height="18" viewBox="0 0 17 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M14.5818 12.2294C14.581 12.2624 14.5777 12.2953 14.5722 12.3278C14.5867 12.4025 14.5845 12.4795 14.5658 12.5533C14.547 12.6271 14.5122 12.6958 14.4638 12.7546C14.4154 12.8133 14.3546 12.8606 14.2857 12.8931C14.2169 12.9256 14.1417 12.9424 14.0656 12.9425H4.42902C4.31603 12.9425 4.20415 12.9647 4.09976 13.008C3.99537 13.0512 3.90052 13.1146 3.82063 13.1945C3.74073 13.2744 3.67735 13.3692 3.63411 13.4736C3.59087 13.578 3.56862 13.6899 3.56862 13.8029C3.56862 13.9159 3.59087 14.0277 3.63411 14.1321C3.67735 14.2365 3.74073 14.3314 3.82063 14.4113C3.90052 14.4912 3.99537 14.5545 4.09976 14.5978C4.20415 14.641 4.31603 14.6633 4.42902 14.6633H14.0656C14.2025 14.6633 14.3338 14.7177 14.4306 14.8145C14.5274 14.9113 14.5818 15.0426 14.5818 15.1795C14.5818 15.3164 14.5274 15.4477 14.4306 15.5446C14.3338 15.6414 14.2025 15.6958 14.0656 15.6958H4.42902C3.927 15.6958 3.44553 15.4963 3.09055 15.1413C2.73556 14.7864 2.53613 14.3049 2.53613 13.8029V4.16633C2.53613 3.6643 2.73556 3.18284 3.09055 2.82785C3.44553 2.47287 3.927 2.27344 4.42902 2.27344H13.6526C14.1661 2.27344 14.5818 2.68919 14.5818 3.20268V12.2294ZM6.494 5.02674C6.35708 5.02674 6.22577 5.08112 6.12896 5.17794C6.03214 5.27475 5.97775 5.40606 5.97775 5.54298C5.97775 5.67989 6.03214 5.8112 6.12896 5.90802C6.22577 6.00483 6.35708 6.05922 6.494 6.05922H10.6239C10.7609 6.05922 10.8922 6.00483 10.989 5.90802C11.0858 5.8112 11.1402 5.67989 11.1402 5.54298C11.1402 5.40606 11.0858 5.27475 10.989 5.17794C10.8922 5.08112 10.7609 5.02674 10.6239 5.02674H6.494Z" fill="white" />
                                            </svg>
                                            <span><?php echo str_replace(['[', ']', '"'], '', $row['interest']); ?></span>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                                <div class="fund_raisers_grid_item_donate_btn_wrapper">
                                    <a href="Fundraisers-Profile-Page.php?id=<?php echo $row['id']; ?>" class="fund_raisers_grid_item_donate_btn">View</a>
                                </div>

                            </div>
                        </div>
                    </div>
                        <?php
                    }
                    ?>
                    
                  
                </div>
            </div>
        </div>
    </section>
    <?php 
                     // Check if data exists
                    $Q = "SELECT * FROM how_it_works LIMIT 1";
                    $check = mysqli_query($conn, $Q);
                     $row=mysqli_fetch_assoc($check);
                     ?> 
    <section class="top_heading_section">
        <div class="container-xl">
            <div class="row">
                <div class="col-xxl-12">
                    <!-- Heading hardcoded to "How It Works" (was pulling $row['main_heading']
                         from how_it_works DB table which had "How it works" stored. Brand
                         spec is title-case: How It Works.) -->
                    <h1 class="Top_heading">How It Works</h1>
                    <p class="top_paragraph"><?php echo $row['main_content'] ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works slider wrapper. On mobile (≤768px) Swiper turns this into a one-card-at-a-time swipeable carousel. On desktop (>768px) Section 15 in mobile-pass.css forces it back to plain stacked blocks so layout is identical to before. -->
    <div class="hiw-slider swiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
    <section class="how_it_works_steps_section mt-0">
        <div class="step_right_side_image flex-column-reverc ">
            <div class="col-md-3 step_left_content">
                <h1>Step 1 - Upload</h1>
                <p>Fundraiser uploads overdue or currently due bill information (medical, living, memorial, or school).</p>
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
            </div>
            <div class="swiper-slide">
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
                <h1>Step 2 - Verify</h1>
                <p>Our team verifies the legitimacy of the bill with the creditor directly (hospital, bank, utility, etc).</p>
            </div>
            <div class="col-md-3">
               <img src="portal/<?php echo $row['image_two'] ?>" alt="">
            </div>

        </div>
    </section>
            </div>
            <div class="swiper-slide">
    <section class="how_it_works_steps_section mt-0">
        <div class="step_right_side_image">
            <div  class="col-md-3 step_left_content">
                <h1>Step 3 - Fundraise</h1>
                <p>After we authenticate each bill, the fundraiser goes live on EverGrace.</p>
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
            </div>
            <div class="swiper-slide">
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
                <h1>Step 4 - Pay</h1>
                <p>Once the campaign is completed, we release the funds directly to the creditor on the fundraiser's behalf. This ensures the funds go directly to the specified need. The funds are held in escrow until that time.</p>
            </div>
            <div  class="col-md-3">
               <img src="portal/<?php echo $row['image_four'] ?>" alt="">
            </div>

        </div>
    </section>
            </div>
            <div class="swiper-slide">
    <section class="how_it_works_steps_section mt-0">
        <div class="step_right_side_image">
            <div  class="col-md-3 step_left_content">
                <h1>Step 5 - Support</h1>
                <p>Once a fundraiser's bills are paid, we follow up to evaluate our services and offer encouragement and support.</p>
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
            </div>
        </div>
        <div class="swiper-pagination"></div>
    </div>
    <!-- /How It Works slider wrapper -->
<?php
// Database connection assumed via $conn

// Get main FAQ section heading/content
$faq_section = mysqli_query($conn, "SELECT * FROM faq_section WHERE id = 1");
$section_data = mysqli_fetch_assoc($faq_section);

// Get all FAQs
$faq_items = mysqli_query($conn, "SELECT * FROM faqs ORDER BY id ASC");
?>

<!-- Top FAQ Section (Heading + Paragraph) -->
<section class="top_heading_section faq_spacing" style="background:#C1D0D1;">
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

</body>
  <!-- Swiper.js bundle + How It Works slider init. Mobile-only — desktop short-circuits before Swiper touches anything. -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script>
    (function () {
      if (window.matchMedia('(min-width: 769px)').matches) return; /* desktop: do nothing */
      if (typeof Swiper === 'undefined') return; /* CDN failed: leave fallback vertical layout */
      new Swiper('.hiw-slider', {
        slidesPerView: 1,
        spaceBetween: 16,
        pagination: { el: '.hiw-slider .swiper-pagination', clickable: true },
        grabCursor: true
      });
    })();
  </script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.1/jquery-ui.min.js" integrity="sha512-MSOo1aY+3pXCOCdGAYoBZ6YGI0aragoQsg1mKKBHXCYPIWxamwOE7Drh+N5CPgGI5SA9IEKJiPjdfqWFWmZtRA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        // $(document).ready(function () {
        //     // Religion dropdown open/close on click of main title
        //     $("#Select_Religion_dropdown").on("click", function () {
        //         $("#religion_dropdown").toggle();
        //     });

        //     // Hover to open/close child religions
        //     $(document).on("mouseenter", ".Religion_item.has-children", function () {
        //         $(this).children(".religion_children").stop(true, true).slideDown(200);
        //         $(this).find(".small_chevron").addClass("rotate");
        //     });

        //     $(document).on("mouseleave", ".Religion_item.has-children", function () {
        //         $(this).children(".religion_children").stop(true, true).slideUp(200);
        //         $(this).find(".small_chevron").removeClass("rotate");
        //     });

        //     // When user clicks a leaf item (no children)
        //     $(document).on("click", ".Religion_item:not(.has-children) .religion_label", function (e) {
        //         e.stopPropagation();
        //         var value = $(this).closest(".Religion_item").data("religion");
        //         $("#Select_Religion_dropdown span").text(value);
        //         $("#religion_dropdown").hide();
        //         console.log("Selected religion:", value);
        //     });
        // });

        // $(document).ready(function () {
        //     // University dropdown open/close
        //     $("#Select_University_dropdown").on("click", function () {
        //         $("#university_dropdown").toggle();
        //     });

        //     // Hover to show/hide sub-universities
        //     $(document).on("mouseenter", ".university_item.has-children", function () {
        //         $(this).children(".university_children").stop(true, true).slideDown(200);
        //         $(this).find(".small_chevron").addClass("rotate");
        //     });

        //     $(document).on("mouseleave", ".university_item.has-children", function () {
        //         $(this).children(".university_children").stop(true, true).slideUp(200);
        //         $(this).find(".small_chevron").removeClass("rotate");
        //     });

        //     // When user clicks a leaf (no children)
        //     $(document).on("click", ".university_item:not(.has-children) .university_label", function (e) {
        //         e.stopPropagation();
        //         var value = $(this).closest(".university_item").data("university");
        //         $("#Select_University_dropdown span").text(value);
        //         $("#university_dropdown").hide();
        //         console.log("Selected university:", value);
        //     });
        // });

        // $('.Religion_item').click(function(e){
        //     var religion = $(this).data('religion');
        //                 localStorage.setItem('religion', religion);
        //         window.location = 'fundraiser.php?religion=' + religion;
            
        // });

        // $('.university_item').click(function(e){
        //     var university = $(this).data('university');
        //     localStorage.setItem('university', university);
        //         window.location = 'fundraiser.php?university=' + university;
        // });

        // $('.interest_item').click(function(e){
        //     var interest_item = $(this).data('interest_item');
        //             localStorage.setItem('interest', interest_item);
        //         window.location = 'fundraiser.php?interest=' + interest_item;
        // });

        // $(document).ready(function () {
        //     // Toggle main dropdown
        //     $("#Select_Lifestyle_dropdown").on("click", function (e) {
        //         e.stopPropagation();
        //         $("#lifestyle_mega_dropdown").toggle();
        //     });

        //     // Close dropdown when clicking outside
        //     $(document).on("click", function (e) {
        //         if (!$(e.target).closest('.lifestyle_dropdown_wrapper').length) {
        //             $("#lifestyle_mega_dropdown").hide();
        //         }
        //     });

        //     // Switch between categories (Religion, University, Hobbies)
        //     $(".mega_category_item").on("click", function () {
        //         var category = $(this).data('category');
                
        //         // Update active category
        //         $(".mega_category_item").removeClass('active');
        //         $(this).addClass('active');
                
        //         // Show corresponding subcategories
        //         $(".mega_subcategory_wrapper").removeClass('active').hide();
        //         $("#" + category + "_subcategories").addClass('active').show();
        //     });

        //     // Handle hover for items with children
        //     $(document).on("mouseenter", ".mega_item.has-children", function () {
        //         $(this).next(".mega_children").stop(true, true).slideDown(200);
        //     });

        //     $(document).on("mouseleave", ".mega_item.has-children", function () {
        //         $(this).next(".mega_children").stop(true, true).slideUp(200);
        //     });

        //     // Click on leaf items (no children) - Redirect
        //     $(document).on("click", ".mega_item:not(.has-children)", function (e) {
        //         e.stopPropagation();
                
        //         var type = $(this).data('type');
        //         var value = $(this).data('value');
                
        //         // Store in localStorage
        //         localStorage.setItem(type, value);
                
        //         // Update dropdown text
        //         $("#Select_Lifestyle_dropdown span").text(value);
                
        //         // Redirect to fundraiser page
        //         window.location = 'fundraiser.php?' + type + '=' + encodeURIComponent(value);
        //     });
        // });

        $(document).ready(function () {
            // Toggle main dropdown
            $("#Select_Lifestyle_dropdown").on("click", function (e) {
                e.stopPropagation();
                $("#lifestyle_mega_dropdown").toggle();
            });
            
            // Lifestyle toggle fix
            $("#Select_Lifestyle_dropdown").on("click", function (e) {
                e.stopPropagation();
            
                $(".Area_drop_down").not("#lifestyle_dropdown").hide();
            
                $("#lifestyle_dropdown").toggle();
            });
            
            
            // Close dropdown when clicking outside
            $(document).on("click", function (e) {
                if (!$(e.target).closest('.lifestyle_dropdown_wrapper').length) {
                    $("#lifestyle_mega_dropdown").hide();
                }
            });

            // Switch between categories (Religion, University, Hobbies)
            $(".mega_category_item").on("click", function () {
                var category = $(this).data('category');
                
                // Update active category
                $(".mega_category_item").removeClass('active');
                $(this).addClass('active');
                
                // Show corresponding subcategories
                $(".mega_subcategory_wrapper").removeClass('active').hide();
                $("#" + category + "_subcategories").addClass('active').show();
            });

            // Handle HOVER for items with children - IMPROVED
            var hoverTimer;
            
            $(document).on("mouseenter", ".mega_item.has-children", function () {
                var $item = $(this);
                clearTimeout(hoverTimer);
                
                // Close other open children at same level
                $item.siblings('.mega_item').next('.mega_children').slideUp(200);
                
                // Open this item's children
                $item.next(".mega_children").stop(true, true).slideDown(200);
            });

            $(document).on("mouseleave", ".mega_item.has-children", function () {
                var $children = $(this).next(".mega_children");
                
                // Delay closing to allow moving mouse to children
                hoverTimer = setTimeout(function() {
                    if (!$children.is(':hover')) {
                        $children.stop(true, true).slideUp(200);
                    }
                }, 300);
            });

            // Keep children open when hovering over them
            $(document).on("mouseenter", ".mega_children", function () {
                clearTimeout(hoverTimer);
            });

            $(document).on("mouseleave", ".mega_children", function () {
                var $this = $(this);
                hoverTimer = setTimeout(function() {
                    $this.stop(true, true).slideUp(200);
                }, 300);
            });

            // Click on leaf items (no children) - Redirect
            $(document).on("click", ".mega_item:not(.has-children)", function (e) {
                e.stopPropagation();
                
                var type = $(this).data('type');
                var value = $(this).data('value');
                
                // Store in localStorage
                localStorage.setItem(type, value);
                
                // Update dropdown text
                $("#Select_Lifestyle_dropdown span").text(value);
                
                // Redirect to fundraiser page
                window.location = 'fundraiser.php?' + type + '=' + encodeURIComponent(value);
            });
        });

    </script>
    
    
    <style>
        
        .religion_children {
            display: none;
            position: absolute;
            background: #ffffff;
            left: 210px;
            top: 0;
            width: 100%;
            border-radius: 8px;
            border: 1px solid #00000026;
        }
        
        .Religion_item.has-children > .religion_label:hover {
            background-color: #f0f0f0;
        }
        
        .small_chevron {
            transition: transform 0.2s;
        }
        
        .small_chevron.rotate {
            transform: rotate(90deg);
        }
        
        .university_item {
    padding: 4px 8px;
}

.university_label {
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 4px 6px;
    border-radius: 4px;
    transition: background-color 0.2s;
}

.university_label:hover {
    background-color: #f5f5f5;
}

.small_chevron {
    transition: transform 0.2s;
    font-size: 10px;
    margin-left: auto;
}

.small_chevron.rotate {
    transform: rotate(90deg);
}

.university_children {
    display: none;
    position: absolute;
            background: #ffffff;
            left: 210px;
            top: 0;
            width: 100%;
            border-radius: 8px;
            border: 1px solid #00000026;
}


    </style>
    
    <script>

        
   $(document).on('click', '.medical-check', function () {
        if ($(this).is(':checked')) {
            var Medical = $(this).val();
            localStorage.setItem('medical', Medical);
            window.location = 'fundraiser.php?medical=' + Medical;
        } 
    });

        $(document).ready(function(){
            $( "#minDate" ).datepicker();
$( "#maxDate" ).datepicker();
              var type='live_states_search';
                $.ajax({
                    url:"inc/functions.php",
                    method:"post",
                    data:{
                        type:type,
                    },
                    success:function(data){
                        if(data==0){
                            $('#Searc_results').hide();
                        }else{
                              $('#search_results_data').html(data);
                                $('#Searc_results').show();
                        }
                     
                    }
                });
            // $('#Searc_results').hide();
            $('#search_area').on('keyup',function(e){
                e.preventDefault();
                
                var val=$(this).val();
                if(val==""){
                      $('#Searc_results').hide();
                }
                var type='live_states_search';
                $.ajax({
                    url:"inc/functions.php",
                    method:"post",
                    data:{
                        type:type,
                        val:val,
                    },
                    success:function(data){
                        if(data==0){
                            $('#Searc_results').hide();
                        }else{
                              $('#search_results_data').html(data);
                                $('#Searc_results').show();
                        }
                     
                    }
                });
                
            });
            $(document).on('click', '.location_item', function(e){
                e.preventDefault();
    
                // Get the value of the 'data-state' attribute
                var state = $(this).data('state');
                localStorage.setItem('state', state);
                // Redirect the user to the new URL with the state parameter
                window.location = 'fundraiser.php?state='+state;
            });
            $('.bill_type_item').on('click', function(e){
                e.preventDefault();  // Prevent the default action (like following a link)
            
                // Get the value of the 'data-bill_type' attribute from the clicked element
                var bill_type = $(this).data('bill_type');
                    localStorage.setItem('bill_type', bill_type);
                
                // Redirect the user to the 'fundraiser.php' page with the 'bill_type' parameter
                window.location = 'fundraiser.php?bill_type=' + bill_type;
            });
            
            $('.Demographic_item').click(function(e){
                var Demographic = $(this).data('demographic');
                          localStorage.setItem('Demographic', Demographic);
                    window.location = 'fundraiser.php?Demographic=' + Demographic;
              
            });
            
            $('.Medical_item').click(function(e){
            var Medical = $(this).data('medical');
                    localStorage.setItem('medical', Medical);
                window.location = 'fundraiser.php?medical=' + Medical;
            });
        });
    </script>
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
</html>