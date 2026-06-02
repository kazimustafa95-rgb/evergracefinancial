<?php session_start(); ?>
<html>

<head>
    <title>Donate</title>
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
    .Save_your_preferences_item{
        border-radius: 60.834px;
        border: 3.114px solid #FFF;
        margin: 0px 30px;
    }
    input[name="Demographic"]:checked + label {
        border: 2px solid #2F88FF;
    }
    /* Optional: Style the label to show border on hover */
    label:hover {
        cursor: pointer;
    }
    .sign_in_button{
        border: 3.94px solid #facc15;
        border-radius: 66px;
        display: inline-block;
        font-family: var(--font-family);
        font-weight: 600;
        font-size: 23px;
        color: #3c6e71;
        text-decoration: none;
        padding: 5px 15px 5px 17px;
        margin-left:5px;
    }
    .sign_in_button:hover{
        color: #facc15;
        background: #3c6e71;
        border: 3.94px solid #3c6e71;
    }
    .main_bil_priority_image{
            max-width: unset;
    }
    .Save_your_preferences_item .after_image_bil{
        max-width: 100px;
        margin: auto;
    }
    
    .select_bil_type_priority_item_after_select h4 {
        color: #000 !important;
    }
    
    .select_bil_type_priority_item_wrapper {
        border: 2px solid #d1d1d1 !important;
    }
    
    .select_bil_type_priority_item_after_select .other_detaails_wrapper h4 {
        color: #000 !important;
        font-weight: 400 !important;
    }

    .option-icon {
        font-size: 3rem;
    }

    .option-label {
        font-size: 2rem;
        font-weight: 700;
    }

    .option-sub {
        position: absolute;
        bottom: 5px;
    }

    input[name="Demographic"]:checked ~ label {
        background-color: #f3f3f3;
    }
    
    input[name="bil_type_priority"]:checked ~ label {
        background-color: #f3f3f3;
    }


</style>
<body style="background: #FDF3E7;">
    <?php include('inc/header.php'); ?>
    <!--<section class="doner_page_top_section">-->
    <!--    <div class="container">-->
    <!--        <div class="row">-->
    <!--            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-3 mb-3">-->
    <!--                <a href="" class="doner_page_top_section_back_btn" id="back_btn" data-stage='1'>-->
    <!--                    <i class="fa-solid fa-chevron-left"></i>-->
    <!--                    Back-->
    <!--                </a>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->

    <!--</section>-->
    <section class="top_heading_section "  id="bill_type_priority">
        <?php
            // $conn is your existing mysqli connection (utf8mb4 set)
            $slug = 'bill_priority';

            $stmt = $conn->prepare('SELECT items_json FROM nav_menus WHERE slug=? LIMIT 1');
            $stmt->bind_param('s', $slug);
            $stmt->execute();
            $stmt->bind_result($json);
            $found = $stmt->fetch();
            $stmt->close();

            $data = $found ? json_decode($json, true) : null;
            if (!$data) { $data = ['heading'=>'', 'subheading'=>'', 'groups'=>[]]; }
            
            if (!function_exists('h')) {
                function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
            }

            $groups = is_array($data['groups'] ?? null) ? $data['groups'] : [];
        ?>
        <div class="container-xl">
            <div class="row">
                <div class="col-xxl-12 text-center">
                    <?php if (!empty($data['heading'])): ?>
                        <h1 class="Top_heading"><?= h($data['heading']) ?></h1>
                    <?php endif; ?>
                    <div class="container">
                        <div class="row">
                            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-3 mb-3">
                            </div>
                            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-9 mb-3">
                                <?php
                                    if(!isset($_SESSION['user'])){
                                        ?>
                                        <!--<p class="doner_page_top_section_already_have_text">Already have an account?<a href="signin.php" class="sign_in_button">Sign in</a></p>-->
                                        <?php
                                    }
                                ?>
                            </div>
                        </div>
                    </div>
                        
                    <?php if (!empty($data['subheading'])): ?>
                        <p class="top_paragraph"><?= h($data['subheading']) ?></p>
                    <?php endif; ?>
                    <span class="top_heading_section_red_alert_text mt-2">Please Select*</span>
                </div>
            </div>
            <div class="select_bil_type_priority">
                <div class="row">
                    <?php $ng = []; foreach ($groups as $bpKey => $g): ?>
                        <?php
                            $key   = $g['key'] ?? '';
                            $title = $g['title'] ?? '';
                            $imgs  = $g['images'] ?? [];
                            $items = is_array($g['items'] ?? null) ? $g['items'] : [];
                            $ng[$key] = $g;
                        ?>
                    <?php endforeach; ?>
                    <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 mb-3">
                        <input hidden type="checkbox" name="bil_type_priority" id="medical" value="medical">
                        <label  class="select_bil_type_priority_item_wrapper height-180" for="medical" style="border: 1px solid #FF2F2F;">
                            <div class="select_bil_type_priority_item_before_select" id="medical_before">
                                <img src="<?= $ng["medical"]["images"]["before"] ?>" alt="" class="main_bil_priority_image" srcset="<?= $ng["medical"]["images"]["before"] ?>">
                                <h4><?= $ng["medical"]["title"] ?></h4>

                            </div>
                            <div class="select_bil_type_priority_item_after_select bill_after_medical" id="medical_after">
                                <img src="<?= $ng["medical"]["images"]["before"] ?>" alt="" class="main_bil_priority_image" srcset="<?= $ng["medical"]["images"]["before"] ?>">
                                <div class="after_image_bil">
                                    <img src="" alt="" class="bil_number_image" id="bil_image_medical" style="display: none;" srcset="">
                                    <!-- <img src="<?= $ng["medical"]["images"]["after"] ?>" alt="" class="bil_number_image" id="bil_image_medical" srcset="<?= $ng["medical"]["images"]["after"] ?>"> -->
                                    <!-- <img src="assets/images/one.png" alt="" class="bil_number_image" id="bil_image_medical" srcset="assets/images/one.png"> -->
                                </div>

                                <h4><?= $ng["medical"]["title"] ?></h4>
                                <?php if ($ng["medical"]["items"]): ?>
                                    <div class="other_detaails_wrapper">
                                        <?php foreach ($ng["medical"]["items"] as $it): ?>
                                            <h4><?= h($it) ?></h4>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                            </div>
                            
                            
                            
                        </label>
                    </div>
                    <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 mb-3">
                        <input hidden type="checkbox" name="bil_type_priority" id="Living_Expenses" value="Living Expenses">
                        <label class="select_bil_type_priority_item_wrapper height-180" for="Living_Expenses" style="border: 1px solid #22B14C;">
                            <div class="select_bil_type_priority_item_before_select " id="Living_Expenses_before">
                                <img src="<?= $ng["living"]["images"]["before"] ?>" alt="" class="main_bil_priority_image" srcset="<?= $ng["living"]["images"]["before"] ?>">
                                <h4><?= $ng["living"]["title"] ?></h4>

                            </div>
                            <div class="select_bil_type_priority_item_after_select" id="Living_Expenses_after">
                                <div class="after_image_bil">
                                    <img src="<?= $ng["living"]["images"]["before"] ?>" alt="" class="main_bil_priority_image" srcset="<?= $ng["living"]["images"]["before"] ?>">
                                    <img src="" class="bil_number_image" id="bil_image_Living_Expenses" style="display: none;" alt="" srcset="">
                                    <!-- <img src="<?= $ng["living"]["images"]["after"] ?>" class="bil_number_image" id="bil_image_Living_Expenses" alt="" srcset="<?= $ng["living"]["images"]["after"] ?>"> -->
                                    <!--<img src="assets/images/two.png" alt="" class="bil_number_image" id="bil_image_Living_Expenses" srcset="assets/images/two.png">-->
                                </div>

                                <h4><?= $ng["living"]["title"] ?></h4>
                                <?php if ($ng["living"]["items"]): ?>
                                    <div class="other_detaails_wrapper">
                                        <?php foreach ($ng["living"]["items"] as $it): ?>
                                            <h4><?= h($it) ?></h4>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                            </div>
                        </label>
                    </div>
                    <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 mb-3">
                        <input hidden type="checkbox" name="bil_type_priority" id="Memorial" value="Memorial">
                        <label class="select_bil_type_priority_item_wrapper height-180" for="Memorial" style="border: 1px solid #000;">
                            <div class="select_bil_type_priority_item_before_select " id="Memorial_before">
                                <div class="after_image_bil">
                                    <img src="<?= $ng["memorial"]["images"]["before"] ?>" alt="" class="main_bil_priority_image" srcset="<?= $ng["memorial"]["images"]["before"] ?>">
                                </div>

                                <h4><?= $ng["memorial"]["title"] ?></h4>

                            </div>
                            <div class="select_bil_type_priority_item_after_select" id="Memorial_after">
                                <div class="after_image_bil">
                                    <img src="<?= $ng["memorial"]["images"]["before"] ?>" alt="" class="main_bil_priority_image" srcset="<?= $ng["memorial"]["images"]["before"] ?>">
                                    <img src="" alt="" class="bil_number_image" style="display: none;" id="bil_image_memorial" srcset="">

                                    <img src="" alt="" class="bil_number_image" id="bil_image_Memorial" style="display: none;" srcset="">
                                    <!--<img src="assets/images/three.png" alt="" class="bil_number_image" id="bil_image_Memorial" srcset="assets/images/three.png">-->

                                </div>
                                <h4><?= $ng["memorial"]["title"] ?></h4>
                                <?php if ($ng["memorial"]["items"]): ?>
                                    <div class="other_detaails_wrapper">
                                        <?php foreach ($ng["memorial"]["items"] as $it): ?>
                                            <h4><?= h($it) ?></h4>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </label>
                    </div>
                    
                    <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 mb-3">
                        <input hidden type="checkbox" name="bil_type_priority" id="schooling" value="Schooling">
                        <label class="select_bil_type_priority_item_wrapper height-180" for="schooling" style="border: 1px solid #000;">
                            <div class="select_bil_type_priority_item_before_select " id="schooling_before">
                                <div class="after_image_bil">
                                    <img src="<?= $ng["schooling"]["images"]["before"] ?>" alt="" class="main_bil_priority_image" srcset="<?= $ng["schooling"]["images"]["before"] ?>">
                                </div>

                                <h4><?= $ng["schooling"]["title"] ?></h4>

                            </div>
                            <div class="select_bil_type_priority_item_after_select" id="schooling_after" style="display: none;">
                                <div class="after_image_bil">
                                    <img src="<?= $ng["schooling"]["images"]["before"] ?>" alt="" class="main_bil_priority_image" srcset="<?= $ng["schooling"]["images"]["before"] ?>">
                                    <img src="" alt="" class="bil_number_image" id="bil_image_schooling" style="display: none;" srcset="">
                                    <!-- <img src="<?= $ng["schooling"]["images"]["after"] ?>" alt="" class="bil_number_image" id="bil_image_schooling" srcset="<?= $ng["schooling"]["images"]["after"] ?>">
                                    <img src="assets/images/three.png" alt="" class="bil_number_image" id="bil_image_schooling" srcset="assets/images/three.png"> -->
                                </div>
                                <h4><?= $ng["schooling"]["title"] ?></h4>
                                <?php if ($ng["schooling"]["items"]): ?>
                                    <div class="other_detaails_wrapper">
                                        <?php foreach ($ng["schooling"]["items"] as $it): ?>
                                            <h4><?= h($it) ?></h4>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </label>
                    </div>
                    <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 mb-3 m-auto">
                        <input hidden type="checkbox" name="bil_type_priority" id="No_preference" value="No preference">
                        <label class="select_bil_type_priority_item_wrapper  height-180" for="No_preference" >
                            <div class="select_bil_type_priority_item_before_select" >
                                <div class="after_image_bil">
                                    <img src="<?= $ng["none"]["images"]["single"] ?>" alt="" class="main_bil_priority_image" srcset="<?= $ng["none"]["images"]["single"] ?>">
                                </div>

                                <h4><?= $ng["none"]["title"] ?></h4>

                            </div>
                       
                        </label>
                    </div>
                        
                </div>
                <!--<div class="row">-->
                <!--    <div class="col-xxl-12 text-center">-->
                <!--        <a href="#" class="next_bill_type_priority" id="next_bill_type_priority">Next</a>-->
                <!--    </div>-->
                <!--</div>-->
                <div class="row">
                    <div class="col-6 mb-3 text-start">
                        <a href="" class="next_bill_type_priority" id="preference_back_btn" data-stage="1">
                            <i class="fa-solid fa-chevron-left"></i> Back
                        </a>
                    </div>
                    <div class="col-xxl-12 text-center">
                        <a href="#" class="next_bill_type_priority" id="next_bill_type_priority">Next</a>
                    </div>
                    <!--<div class="col-6 mb-3 text-end">-->
                    <!--    <a href="#" class="next_bill_type_priority" id="next_Demographic">Next</a>-->
                    <!--</div>-->
                </div>
                
                <div class="row jm_margin_top_30">
                    <div class="col-xxl-12 text-center">
                        <p class="top_paragraph jm_margin_top_30 ">Note: EverGrace verifies that all fundraisers only include real, verifiable bills</p>
                        <span class="top_heading_section_red_alert_text mt-2" style="text-decoration:underline">Need Help?</span>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="top_heading_section" id="bill_type_demographic">
        <div class="container-xl">
            <div class="row">
                <div class="col-xxl-12 text-center">
                    <h1 class="Top_heading">Demographics</h1>
                    <div class="container">
                        <div class="row">
                            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-3 mb-3">
                            </div>
                            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-9 mb-3">
                                <?php
                                    if(!isset($_SESSION['user'])){
                                        ?>
                                        <p class="doner_page_top_section_already_have_text">Already have an account?<a href="signin.php" class="sign_in_button">Sign in</a></p>
                                        <?php
                                    }
                                ?>
                            </div>
                        </div>
                    </div>

                    <p class="top_paragraph">Which fundraiser demographic would you like to see first?</p>
                    <span class="top_heading_section_red_alert_text mt-2">Please Select*</span>
                </div>
            </div>
            <div class="select_bil_type_priority">
                <div class="Demographic_wrapper Demographic_wrapper_2">
                     <?php /*
                     $noPrefDemographic = [
                        "title" => "No preference",
                        "image" => "assets/images/Container.png"
                     ];
                $result = $conn->query("SELECT * FROM Demographic ORDER BY id asc");
                while ($row = $result->fetch_assoc()){
                    ?>
                    <?php if($row["id"] == 15){
                        $noPrefDemographic = [
                            "title" => $row['name'],
                            "image" => $row['image']
                        ];
                        continue;
                    } */?>
                    <?php
        $noPrefDemographic = [
            "title" => "No preference",
            "image" => "assets/images/Container.png"
        ];

        // Space ka khayal rakhein: <?php ke baad space zaroori hai
        $result = $conn->query("SELECT * FROM Demographic ORDER BY id asc");
        
        while ($row = $result->fetch_assoc()) {
            
            // 1. First Responders (ID 10) ko remove karne ke liye
            if ($row["id"] == 10 || $row["id"] == 16 || $row["id"] == 17 || $row["id"] == 18) { 
                continue; 
            }

            if ($row["id"] == 15) {
                $noPrefDemographic = [
                    "title" => $row['name'],
                    "image" => $row['image']
                ];
                continue;
            } 
            ?>                    
                 
                    
                    
                    
                    
                    <div class="Demographic_item   mb-3">
                        <input hidden type="radio" name="Demographic" id="<?php echo str_replace(' ','_',$row['name']) ?>" value="<?php echo $row['name'] ?>">
                        <label class="select_bil_type_priority_item_wrapper width-223 height-180" for="<?php echo str_replace(' ','_',$row['name']) ?>" >
                            <div class="select_bil_type_priority_item_before_select" >
                                <div class="after_image_bil">

                                    <img src="portal/assets/images/<?= $row['image'] ?>" alt="" class="main_bil_priority_image_2" srcset="portal/assets/images/<?= $row['image'] ?>">
                                </div>

                                 <h4><?php echo $row['name'] ?></h4> 
                               
                            </div>
                       
                        </label>
                    </div>
                    <?php
                }
                ?>
               
                    <!--<div class="Demographic_item mb-3" style="width: auto; margin:0px auto;">-->
                    <div class="Demographic_item mb-3">
                        <input hidden type="radio" name="Demographic" id="No_preference_two" value="No preference two">
                        <label class="select_bil_type_priority_item_wrapper width-223 height-180" for="No_preference_two" >
                            <div class="select_bil_type_priority_item_before_select" >
                                <div class="after_image_bil">

                                    <img src="portal/assets/images/<?= $noPrefDemographic["image"] ?>" alt="" class="main_bil_priority_image" srcset="portal/assets/images/<?= $noPrefDemographic["image"] ?>">
                                </div>

                                <h4>No preference</h4>

                            </div>
                       
                        </label>
                    </div>

                </div>
                <!--<div class="row">-->
                    
                <!--    <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-3 mb-3 text-center">-->
                <!--        <a href="" class="" id="back_btn" data-stage='1'>-->
                <!--            <i class="fa-solid fa-chevron-left"></i>-->
                <!--            Back-->
                <!--        </a>-->
                <!--    </div>-->
                    
                <!--    <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-3 mb-3 text-center">-->
                <!--        <a href="#" class="next_bill_type_priority"  id="next_Demographic">Next</a><br>-->
                      
                <!--    </div>-->
                <!--</div>-->
                
                <div class="row">
                    <div class="col-6 mb-3 text-start">
                        <a href="" class="next_bill_type_priority" id="preference_back_btn" data-stage="1">
                            <i class="fa-solid fa-chevron-left"></i> Back
                        </a>
                    </div>
                
                    <div class="col-6 mb-3 text-end">
                        <a href="#" class="next_bill_type_priority" id="next_Demographic">Next</a>
                    </div>
                </div>
                
                <!--<div class="row">-->
                <!--    <div class="col-xxl-12 text-center">-->
                <!--        <a href="#" class="next_bill_type_priority"  id="skip_Demographic">Skip</a>-->
                <!--    </div>-->
                <!--</div>-->
                <div class="row jm_margin_top_30">
                    <div class="col-xxl-12 text-center">
                        <p class="top_paragraph jm_margin_top_30 ">Note: EverGrace verifies that all fundraisers only include real, verifiable bills</p>
                        <span class="top_heading_section_red_alert_text mt-2" style="text-decoration:underline">Need Help?</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="top_heading_section" id="bill_type_preferences">
        <div class="container-xl">
            <div class="row">
                <div class="col-xxl-12 text-center">
                    <h1 class="Top_heading">Save your preferences?</h1>
                    <div class="container">
                        <div class="row">
                            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-3 mb-3">
                            </div>
                            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-9 mb-3">
                                <?php
                                    if(!isset($_SESSION['user'])){
                                        ?>
                                        <p class="doner_page_top_section_already_have_text">Already have an account?<a href="signin.php" class="sign_in_button">Sign in</a></p>
                                        <?php
                                    }
                                ?>
                            </div>
                        </div>
                    </div>
                    <!-- <p class="top_paragraph jm_margin_top_30 ">Who do you want to see first?</p> -->
            
                </div>
            </div>
            <div class="select_bil_type_priority">
                <div class="Save_your_preferences_wrapper">
                    <!-- <div class="Save_your_preferences_item first_prefer">
                        <input hidden type="checkbox" name="bil_type_priority" id="No_preference" value="No preference">
                        <a onclick="window.location='signin.php?type=' + localStorage.getItem('Query')" class="Save_your_preferences_item_wrapper" for="No_preference">
                            <div class="select_bil_type_priority_item_before_select" >
                                <div class="after_image_bil">
                                    <svg xmlns="http://www.w3.org/2000/svg"  class="main_bil_priority_image"  width="85" height="85" viewBox="0 0 85 85" fill="none">
                                        <path d="M71.7353 47.8493C72.4469 47.8493 73.0627 48.1093 73.5828 48.6294C74.1028 49.1494 74.3628 49.7652 74.3628 50.4769C74.3628 51.1885 74.1028 51.8043 73.5828 52.3243C73.0627 52.8444 72.4469 53.1044 71.7353 53.1044C71.0237 53.1044 70.4079 52.8444 69.8878 52.3243C69.3678 51.8043 69.1078 51.1885 69.1078 50.4769C69.1078 49.7652 69.3678 49.1494 69.8878 48.6294C70.4079 48.1093 71.0237 47.8493 71.7353 47.8493ZM46.9794 47.0693C44.8172 45.5913 42.4907 44.4828 40.0001 43.7438C37.5095 43.0048 34.9504 42.6216 32.3229 42.5943C29.9144 42.5943 27.5879 42.909 25.3436 43.5385C23.0993 44.168 21.0055 45.0439 19.0623 46.1661C17.119 47.2882 15.3537 48.6567 13.7662 50.2716C12.1788 51.8864 10.8103 53.6655 9.66076 55.6088C8.51123 57.552 7.62172 59.6459 6.99221 61.8902C6.36271 64.1346 6.04796 66.461 6.04796 68.8696H0.792969C0.792969 65.6673 1.27194 62.5334 2.22"></path>
                                    </svg>
                                </div>
                            </div>  
                        </a>
                    </div> -->

                    <div class="d-flex gap-5">
                    
                        <?php  
                            $result = $conn->query("SELECT * FROM (SELECT * FROM Demographic ORDER BY id DESC LIMIT 3) as sub ORDER BY id ASC");

                            while ($row = $result->fetch_assoc()) { 

                                // Dynamic link set kar rahe hain
                                $link = "#";
                                $width = "90px";
                                $height = "90px";
                                if ($row['name'] == 'Sign In') {
                                    $link = "signin.php";

                                } elseif ($row['name'] == 'Sign Up') {
                                    $link = "signup.php";
                                } elseif ($row['name'] == 'Skip') {
                                    $link = "donee.php";
                                    $width = "75px";
                                    $height = "75px";
                                }
                                $imgPath = "portal/assets/images/" . $row['image'];
                        ?>

                                <a href="<?= $link ?>" 
                                    class="select_bil_type_priority_item_wrapper width-223 height-180 text-decoration-none text-dark" 
                                    id="opt-<?= strtolower(str_replace(' ', '-', $row['name'])) ?>" 
                                    type="button">

                                    <div class="option-icon">
                                        <img src="<?= $imgPath ?>" alt="<?= $row['name'] ?>" style="width:<?= $width ?>; height:<?= $height ?>;">
                                    </div>
                                    <div class="option-label"><?= $row['name'] ?></div>

                                    <?php if ($row['name'] == 'Skip') { ?>
                                        <div class="option-sub">See Fundraisers</div>
                                    <?php } ?>

                                </a>
                        <?php } ?>

                        <!-- Sign In -->
                        <!-- <a href="signin.php" class="select_bil_type_priority_item_wrapper width-223 height-180 text-decoration-none text-dark" id="opt-sign-in" type="button">
                            <div class="option-icon">👤🔑</div>
                            <div class="option-label">Sign In</div>
                        </a> -->

                        <!-- Sign Up -->
                        <!-- <a href="signup.php" class="select_bil_type_priority_item_wrapper width-223 height-180 text-decoration-none text-dark" id="opt-sign-up" type="button">
                            <div class="option-icon">🏠</div>
                            <div class="option-label">Sign Up</div>
                        </a> -->

                        <!-- Skip -->
                        <!-- <a href="donee.php" class="select_bil_type_priority_item_wrapper width-223 height-180 text-decoration-none text-dark cursor-pointer" id="opt-skip" type="button">
                            <div class="option-icon">➡️</div>
                            <div class="option-label">Skip</div>
                            <div class="option-sub">See Fundraisers</div>
                        </a> -->
                    </div>

                </div>
          
                <div class="row jm_margin_top_30">
                    <div class="col-xxl-12 text-center">
                        <p class="top_paragraph jm_margin_top_30 ">Note: EverGrace verifies that all fundraisers only include real, verifiable bills</p>
                        <span class="top_heading_section_red_alert_text mt-2" style="text-decoration:underline">Need Help?</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php include('inc/footer_links.php'); ?>
    <script>



    $(document).ready(function() {
            
        var stages = $('#back_btn').attr('data-stage');
        if(stages=='1'){
                $('#back_btn').hide();
        }
        
        var stages = $('#preference_back_btn').attr('data-stage');
        if(stages=='1'){
                $('#preference_back_btn').hide();
        }
        
                      
        $('#back_btn').on('click',function(e){
            e.preventDefault();
            var stage=$(this).data('stage');
            if(stage=='2'){
                $('#back_btn').attr('data-stage','1');
                $('#bill_type_priority').show();
                $('#bill_type_demographic').hide();
                $('#bill_type_preferences').hide();
                $(this).hide();
            }
        });
        
        $('#preference_back_btn').on('click',function(e){
            e.preventDefault();
            var stage=$(this).data('stage');
            if(stage=='2'){
                $('#preference_back_btn').attr('data-stage','1');
                $('#bill_type_priority').show();
                $('#bill_type_demographic').hide();
                $('#bill_type_preferences').hide();
                $(this).hide();
            }
        });
        
        $('#bill_type_priority').show();
        $('#bill_type_demographic').hide();
        $('#bill_type_preferences').hide();
        var medical_number = "0";
        var Living_Expenses_number = "0";
        var Memorial_number ="0";
        var schooling_number = "0";
        var selectionOrder = [];
        const ORDER = ['medical', 'Living_Expenses', 'Memorial', 'schooling'];
        const IMG = ['assets/images/one.png','assets/images/two.png','assets/images/three.png','assets/images/four.png'];

        function toggleCard(id, checked){
        $('#' + id + '_before').toggle(!checked);
        $('#' + id + '_after').toggle(checked);
        }

        function setBadge(id, idx){
        const img = IMG[Math.min(idx, 3)]; // 3+ uses "three"
        const target = (id === 'Living_Expenses') ? 'bil_image_Living_Expenses'
                                                    : 'bil_image_' + id;
        updateImage(target, img);
        }

        function recompute(){
            const currentlyChecked = ORDER.filter(id => $('#' + id).is(':checked'));

            // preserve existing order; append any newly checked to the end
            selectionOrder = selectionOrder
                .filter(id => currentlyChecked.includes(id))
                .concat(currentlyChecked.filter(id => !selectionOrder.includes(id)));

            // show/hide cards
            ORDER.forEach(id => toggleCard(id, $('#' + id).is(':checked')));

            // assign badges 1/2/3 by order of selection
            selectionOrder.forEach((id, idx) => setBadge(id, idx));
        }
        
        function invertSelection() {
            ORDER.forEach(id => {
                const $el = $('#' + id);
                $el.prop('checked', !$el.is(':checked'));
            });
        }

        $('#next_bill_type_priority').click(function(e){
            e.preventDefault();
            
            var medical = $('#medical').is(':checked');
            var Living_Expenses = $('#Living_Expenses').is(':checked');
            var Memorial = $('#Memorial').is(':checked');

            if(medical==true){
                medical_number = $('#bil_image_medical').attr('src');
            
                // Check for the presence of the words "one", "two", or "three"
                if (medical_number.includes("one")) {
                    medical_number = "one";
                } else if (medical_number.includes("two")) {
                    medical_number = "two";
                } else if (medical_number.includes("three")) {
                    medical_number = "three";
                }
            }

            if(Living_Expenses==true){
                Living_Expenses_number = $('#bil_image_Living_Expenses').attr('src');
            
                // Check for the presence of the words "one", "two", or "three"
                if (Living_Expenses_number.includes("one")) {
                    Living_Expenses_number = "one";
                } else if (Living_Expenses_number.includes("two")) {
                    Living_Expenses_number = "two";
                } else if (Living_Expenses_number.includes("three")) {
                    Living_Expenses_number = "three";
                }
            }
            
            if(Memorial==true){
                Memorial_number = $('#bil_image_Memorial').attr('src');

                // Check for the presence of the words "one", "two", or "three"
                if (Memorial_number.includes("one")) {
                    Memorial_number = "one";
                } else if (Memorial_number.includes("two")) {
                    Memorial_number = "two";
                } else if (Memorial_number.includes("three")) {
                    Memorial_number = "three";
                }
            }
            
            var schooling = $('#schooling').is(':checked');
            if (schooling==true){
                schooling_number = $('#bil_image_schooling').attr('src');
                if (schooling_number.includes("one"))   { schooling_number = "one"; }
                else if (schooling_number.includes("two"))   { schooling_number = "two"; }
                else if (schooling_number.includes("three")) { schooling_number = "three"; }
            }
            $('#preference_back_btn').attr('data-stage','2');
            $('#bill_type_priority').hide();
            $('#bill_type_demographic').show();
            $('#bill_type_preferences').hide();
            $('#back_btn').show();
        })
        
        $('#No_preference').on('click',function(e){
            e.preventDefault();
            $('#preference_back_btn').attr('data-stage','2');
            $('#bill_type_priority').hide();
            $('#bill_type_demographic').show();
            $('#bill_type_preferences').hide();
            $('#preference_back_btn').show();
            
            ORDER.forEach(id => {
                const $el = $('#' + id);
                
                $el.prop('checked', false);

                $('#' + id + '_before').show();

                $('#' + id + '_after').hide();

                $('label[for="'+id+'"]').css('border', '1px solid #FF2F2F');
            });

            selectionOrder = [];
        });

        $('#No_preference_two').on('click',function(e){
            e.preventDefault();

            $('#bill_type_demographic').hide();
            $('#bill_type_preferences').show();
            
            
            // var query="fundraiser.php?type=donor_search&";
            // if(Memorial_number!='0'){
            //    query+="Memorial_number="+Memorial_number+"&";
            // }
            
            // if(Living_Expenses_number!='0'){
            //    query+="Living_Expenses_number="+Living_Expenses_number+"&";
            // }
            
            // if(medical_number!='0'){
            //    query+="medical_number="+medical_number+"&";
            // }
            
            // if(schooling_number!='0'){
            //    query+="schooling_number="+schooling_number+"&";
            // }
            // window.location=query;
        });

        $('#opt-skip').on('click',function(e){
            e.preventDefault();

            var query="fundraiser.php?type=donor_search&";
            if(Memorial_number!='0'){
               query+="Memorial_number="+Memorial_number+"&";
            }
            
            if(Living_Expenses_number!='0'){
               query+="Living_Expenses_number="+Living_Expenses_number+"&";
            }
            
            if(medical_number!='0'){
               query+="medical_number="+medical_number+"&";
            }
            
            if(schooling_number!='0'){
               query+="schooling_number="+schooling_number+"&";
            }
            window.location=query;
        })

        $('#skip_Demographic').on('click',function(e){
            e.preventDefault();
            var query="fundraiser.php?type=donor_search&";
            if(Memorial_number!='0'){
                query+="Memorial_number="+Memorial_number+"&";
            }
            
            if(Living_Expenses_number!='0'){
                query+="Living_Expenses_number="+Living_Expenses_number+"&";
            }
            
                if(medical_number!='0'){
                query+="medical_number="+medical_number+"&";
            }
            if(schooling_number!='0'){
                query+="schooling_number="+schooling_number+"&";
            }
            window.location=query;
        })

        $('#Skip_login_sign_up').on('click',function(e){
            e.preventDefault();
            var query="fundraiser.php?type=donor_search&";
            if(Memorial_number!='0'){
                query+="Memorial_number="+Memorial_number+"&";
                localStorage.setItem('Memorial_number',Memorial_number);
            }
            
            if(Living_Expenses_number!='0'){
                query+="Living_Expenses_number="+Living_Expenses_number+"&";
                localStorage.setItem('Living_Expenses_number',Living_Expenses_number);
            }
            
                if(medical_number!='0'){
                query+="medical_number="+medical_number+"&";
                    localStorage.setItem('medical_number',medical_number);
                    localStorage.setItem('bill_type','Medical');
            }
            if(schooling_number!='0'){
                query+="schooling_number="+schooling_number+"&";
                localStorage.setItem('schooling_number', schooling_number);
            }
            
            var Demographic = $('input[name="Demographic"]:checked').val();
            if (Demographic !== undefined) {
                query += "Demographic=" + encodeURIComponent(Demographic) + "&";
                    localStorage.setItem('Demographic',Demographic);
            }
            localStorage.setItem('Query',query);
            // var query="fundraiser.php?type=donor_search&";
            // if(Memorial_number!='0'){
            //     query+="Memorial_number="+Memorial_number+"&";
            // }
            
            // if(Living_Expenses_number!='0'){
            //     query+="Living_Expenses_number="+Living_Expenses_number+"&";
            // }
            
            //   if(medical_number!='0'){
            //     query+="medical_number="+medical_number+"&";
            // }
            
            //  var medical = $('#medical').is(':checked');
            //  if(medical){
            //       var medical_val = $('#medical').val();
            //       query+="medical_val="+medical_val+"&";
            //  }
            //  var Single_Parents = $('#Single_Parents').is(':checked');
            //  if(Single_Parents){
            //       var Single_Parents_val = $('#Single_Parents').val();
            //         query+="Single_Parents_val="+Single_Parents_val+"&";
            //  }
            //   var Families = $('#Families').is(':checked');
            //  if(Families){
            //       var Families_val = $('#Families').val();
            //         query+="Families_val="+Families_val+"&";
            //  }
            //  var Seniors = $('#Seniors').is(':checked');
            //  if(Seniors){
            //       var Seniors_val = $('#Seniors').val();
            //         query+="Seniors_val="+Seniors_val+"&";
            //  }
            //   var Veterans_Military_Families = $('#Veterans_Military_Families').is(':checked');
            //  if(Veterans_Military_Families){
            //       var Veterans_Military_Families_val = $('#Veterans_Military_Families').val();
            //         query+="Veterans_Military_Families_val="+Veterans_Military_Families_val+"&";
            //  }
                
            //   var First_Responders = $('#First_Responders').is(':checked');
            //  if(First_Responders){
            //       var First_Responders_val = $('#First_Responders').val();
            //         query+="First_Responders_val="+First_Responders_val+"&";
            //  }
                
            //     var Disabled_Individuals = $('#Disabled_Individuals').is(':checked');
            //  if(Disabled_Individuals){
            //       var Disabled_Individuals_val = $('#Disabled_Individuals').val();
            //         query+="Disabled_Individuals_val="+Disabled_Individuals_val+"&";
            //  }
                
            //      var Widows_Widowers = $('#Widows_Widowers').is(':checked');
            //  if(Widows_Widowers){
            //       var Widows_Widowers_val = $('#Widows_Widowers').val();
            //         query+="Widows_Widowers_val="+Widows_Widowers_val+"&";
            //  }
                
            //         var Minorities = $('#Minorities').is(':checked');
            //  if(Minorities){
            //       var Minorities_val = $('#Minorities').val();
            //         query+="Minorities_val="+Minorities_val+"&";
            //  }
                
            //           var Natural_Disaster_Victims = $('#Natural_Disaster_Victims').is(':checked');
            //  if(Natural_Disaster_Victims){
            //       var Natural_Disaster_Victims_val = $('#Natural_Disaster_Victims').val();
            //         query+="Natural_Disaster_Victims_val="+Natural_Disaster_Victims_val+"&";
            //  }
        
            
            <?php
            if(isset($_SESSION['user'])){
                ?>
                    window.location=query;
                <?php
            }else{
                ?>

                        window.location=query;

            
                <?php
            }
            
            ?>
    
        })
        $('#next_Demographic').click(function(e){
                e.preventDefault();
                $('#back_btn').show();
                var query="fundraiser.php?type=donor_search&";
                if(Memorial_number!='0'){
                    query+="Memorial_number="+Memorial_number+"&";
                    localStorage.setItem('Memorial_number',Memorial_number);
                }
                
                if(Living_Expenses_number!='0'){
                    query+="Living_Expenses_number="+Living_Expenses_number+"&";
                    localStorage.setItem('Living_Expenses_number',Living_Expenses_number);
                }
                
                  if(medical_number!='0'){

                    query+="medical_number="+medical_number+"&";
                      localStorage.setItem('medical_number',medical_number);
                               localStorage.setItem('bill_type','Medical');
                }
              
              var Demographic = $('input[name="Demographic"]:checked').val();
                if (Demographic !== undefined) {
                    query += "Demographic=" + encodeURIComponent(Demographic) + "&";
                     localStorage.setItem('Demographic',Demographic);
                }
                localStorage.setItem('Query',query);
                //  var Single_Parents = $('#Single_Parents').is(':checked');
                //  if(Single_Parents){
                //       var Single_Parents_val = $('#Single_Parents').val();
                //         query+="Single_Parents_val="+Single_Parents_val+"&";
                //  }
                //   var Families = $('#Families').is(':checked');
                //  if(Families){
                //       var Families_val = $('#Families').val();
                //         query+="Families_val="+Families_val+"&";
                //  }
                //  var Seniors = $('#Seniors').is(':checked');
                //  if(Seniors){
                //       var Seniors_val = $('#Seniors').val();
                //         query+="Seniors_val="+Seniors_val+"&";
                //  }
                //   var Veterans_Military_Families = $('#Veterans_Military_Families').is(':checked');
                //  if(Veterans_Military_Families){
                //       var Veterans_Military_Families_val = $('#Veterans_Military_Families').val();
                //         query+="Veterans_Military_Families_val="+Veterans_Military_Families_val+"&";
                //  }
                 
                //   var First_Responders = $('#First_Responders').is(':checked');
                //  if(First_Responders){
                //       var First_Responders_val = $('#First_Responders').val();
                //         query+="First_Responders_val="+First_Responders_val+"&";
                //  }
                 
                //     var Disabled_Individuals = $('#Disabled_Individuals').is(':checked');
                //  if(Disabled_Individuals){
                //       var Disabled_Individuals_val = $('#Disabled_Individuals').val();
                //         query+="Disabled_Individuals_val="+Disabled_Individuals_val+"&";
                //  }
                 
                //      var Widows_Widowers = $('#Widows_Widowers').is(':checked');
                //  if(Widows_Widowers){
                //       var Widows_Widowers_val = $('#Widows_Widowers').val();
                //         query+="Widows_Widowers_val="+Widows_Widowers_val+"&";
                //  }
                 
                //         var Minorities = $('#Minorities').is(':checked');
                //  if(Minorities){
                //       var Minorities_val = $('#Minorities').val();
                //         query+="Minorities_val="+Minorities_val+"&";
                //  }
                 
                //           var Natural_Disaster_Victims = $('#Natural_Disaster_Victims').is(':checked');
                //  if(Natural_Disaster_Victims){
                //       var Natural_Disaster_Victims_val = $('#Natural_Disaster_Victims').val();
                //         query+="Natural_Disaster_Victims_val="+Natural_Disaster_Victims_val+"&";
                //  }
         
               
                       <?php
                       if(isset($_SESSION['user'])){
                           ?>
           
                                  window.location=query;
     
                        
                           <?php
                       }else{
                           ?>
                                $('#bill_type_priority').hide();
                                $('#bill_type_demographic').hide();
                                $('#bill_type_preferences').show();
                           <?php
                       }
                       
                       ?>
        
      
        })
    $('#medical_after').hide();
    $('#Living_Expenses_after').hide();
    $('#Memorial_after').hide();
    recompute();

    // Function to update image
    function updateImage(block, imagePath) {
        // $('#' + block).attr('src', imagePath);
        // $('#' + block).attr('srcset', imagePath);
    }

    // Handling checkbox change
    $('input[name="bil_type_priority"]').change(function(e) {
        e.preventDefault(); 
        recompute();
        // // Variables for selected state
        // var medical = $('#medical').is(':checked');
        // var Living_Expenses = $('#Living_Expenses').is(':checked');
        // var Memorial = $('#Memorial').is(':checked');
        // var schooling = $('#schooling').is(':checked');

        // // Medical Block Logic
        // if ($(this).val() == 'medical') {
        //     // Show or hide medical sections based on checkbox
        //     if ($(this).is(':checked')) {
        //         $('#medical_before').hide();
        //         $('#medical_after').show();
        //     } else {
        //         $('#medical_before').show();
        //         $('#medical_after').hide();
        //     }

        //     // Image change based on conditions
        //     if (medical && !Living_Expenses && !Memorial) {
        //         updateImage('bil_image_medical', 'assets/images/one.png');
        //     } else if (medical && Living_Expenses && !Memorial) {
        //         updateImage('bil_image_medical', 'assets/images/two.png');
        //     } else if (medical && !Living_Expenses && Memorial) {
        //         updateImage('bil_image_medical', 'assets/images/two.png');
        //     } else if (medical && Living_Expenses && Memorial) {
        //         updateImage('bil_image_medical', 'assets/images/three.png');
        //     }
        // }

        // // Living Expenses Block Logic
        // if ($(this).val() == 'Living Expenses') {
        //     // Show or hide living expenses sections based on checkbox
        //     if ($(this).is(':checked')) {
        //         $('#Living_Expenses_before').hide();
        //         $('#Living_Expenses_after').show();
        //     } else {
        //         $('#Living_Expenses_before').show();
        //         $('#Living_Expenses_after').hide();
        //     }

        //     // Image change based on conditions
        //     if (!medical && Living_Expenses && !Memorial) {
        //         updateImage('bil_image_Living_Expenses', 'assets/images/one.png');
        //     } else if (medical && Living_Expenses && !Memorial) {
        //         updateImage('bil_image_Living_Expenses', 'assets/images/two.png');
        //     } else if (!medical && Living_Expenses && Memorial) {
        //         updateImage('bil_image_Living_Expenses', 'assets/images/two.png');
        //     } else if (medical && Living_Expenses && Memorial) {
        //         updateImage('bil_image_Living_Expenses', 'assets/images/three.png');
        //     }
        // }

        // // Memorial Block Logic
        // if ($(this).val() == 'Memorial') {
        //     // Show or hide memorial sections based on checkbox
        //     if ($(this).is(':checked')) {
        //         $('#Memorial_before').hide();
        //         $('#Memorial_after').show();
        //     } else {
        //         $('#Memorial_before').show();
        //         $('#Memorial_after').hide();
        //     }

        //     // Image change based on conditions
        //     if (!medical && !Living_Expenses && Memorial) {
        //         updateImage('bil_image_Memorial', 'assets/images/one.png');
        //     } else if (medical && !Living_Expenses && !Memorial) {
        //         updateImage('bil_image_Memorial', 'assets/images/two.png');
        //     } else if (!medical && Living_Expenses && Memorial) {
        //         updateImage('bil_image_Memorial', 'assets/images/two.png');
        //     } else if (medical && Living_Expenses && Memorial) {
        //         updateImage('bil_image_Memorial', 'assets/images/three.png');
        //     }
        // }

        // // Schooling Block Logic
        // if ($(this).val() == 'Schooling') {
        //     if ($(this).is(':checked')) {
        //         $('#schooling_before').hide();
        //         $('#schooling_after').show();
        //     } else {
        //         $('#schooling_before').show();
        //         $('#schooling_after').hide();
        //     }
        //     // Minimal numbering: based on how many total are selected
        //     var totalSelected = (medical?1:0) + (Living_Expenses?1:0) + (Memorial?1:0) + (schooling?1:0);
        //     if (schooling) {
        //         if (totalSelected === 1)       { updateImage('bil_image_schooling', 'assets/images/one.png'); }
        //         else if (totalSelected === 2)  { updateImage('bil_image_schooling', 'assets/images/two.png'); }
        //         else                           { updateImage('bil_image_schooling', 'assets/images/three.png'); }
        //     }
        // }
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
</body>

</html>