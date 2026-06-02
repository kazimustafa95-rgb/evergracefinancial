<?php session_start();?>
<html lang="en">

<head>
    <!-- Select2 CSS/JS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

    <?php $admin_page = "0";
    include('inc/links.php'); ?>
    <link rel="stylesheet" href="assets/css/donee.css?v=<?php echo rand(00000, 99999) ?>">
    <!-- ✅ Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.css" />

    <?php
    // DB connection
    // include 'db.php'; // Make sure this is included
    
    $page = 'Start a Fundraiser';
    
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

    <!-- Cropper CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <!-- Cropper JS -->

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

    <!-- Optional H1 Heading Later in Body -->
    <!-- Optional JSON-LD -->
    <?php if (!empty($seo['json_ld'])): ?>
        <script type="application/ld+json">
                    <?= $seo['json_ld'] ?>
                </script>
    <?php endif; ?>

<style>
    #Fundraiser_loader_wrapper{
        position: fixed;
        top: 0px;
        left:0px;
        width:100%;
        height: 100%;
        z-index: 111111;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.6);
        backdrop-filter: blur(5px);
    }

    .loader {
        display: block;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        position: relative;
        animation: rotate 1s linear infinite
    }
      
    .loader::before , .loader::after {
    content: "";
    box-sizing: border-box;
    position: absolute;
    inset: 0px;
    border-radius: 50%;
    border: 5px solid #50C878;
    animation: prixClipFix 2s linear infinite ;
    }

    .loader::after{
    border-color: #3C6E71;
    animation: prixClipFix 2s linear infinite , rotate 0.5s linear infinite reverse;
    inset: 6px;
    }

    @keyframes rotate {
    0%   {transform: rotate(0deg)}
    100%   {transform: rotate(360deg)}
    }

    @keyframes prixClipFix {
        0%   {clip-path:polygon(50% 50%,0 0,0 0,0 0,0 0,0 0)}
        25%  {clip-path:polygon(50% 50%,0 0,100% 0,100% 0,100% 0,100% 0)}
        50%  {clip-path:polygon(50% 50%,0 0,100% 0,100% 100%,100% 100%,100% 100%)}
        75%  {clip-path:polygon(50% 50%,0 0,100% 0,100% 100%,0 100%,0 100%)}
        100% {clip-path:polygon(50% 50%,0 0,100% 0,100% 100%,0 100%,0 0)}
    }
      
    #header_search_wrapper{
        background: #fff;
        position: absolute;
        width:100%;
    }

    #header_search_wrapper a{
        color:#447476;
        text-decoration: none;
    }

    #header_search_wrapper p{
        color:#447476;
        padding: 5px 10px;
        margin:0px;
    }

    #header_search_wrapper p:hover{
        background:#FACC15;
        color:#000;
    }
</style>

<div id="Fundraiser_loader_wrapper">
    <span class="loader"></span>
</div>

    <style>
        .what_best_describes_wrapper {
            background: #FFF;
            padding: 20px;
            border-radius: 20px;
            position: absolute;
            width: 100%;
            z-index: 11;

        }

        .what_best_describes_wrapper .what_best_describes_item {
            padding: 5px 10px;
        }

        .what_best_describes_wrapper .what_best_describes_item:hover {
            background: #e9e9e9;
        }

        .dataaa_wrapper {
            max-height: 500px;
            overflow-y: auto;
        }

        /* Styling for the scrollbar */
        .dataaa_wrapper::-webkit-scrollbar {
            width: 8px;
            /* Thin scrollbar */
        }

        /* Styling for the scrollbar thumb (the draggable part) */
        .dataaa_wrapper::-webkit-scrollbar-thumb {
            background-color: #888;
            /* Default thumb color */
            border-radius: 10px;
            /* Optional: round the corners of the thumb */
        }

        /* Optional: Change color on hover */
        .dataaa_wrapper::-webkit-scrollbar-thumb:hover {
            background-color: #555;
            /* Darker thumb on hover */
        }

        .nex_edit_btn {
            color: #284B63;
            text-align: center;
            font-family: var(--font-family);
            font-size: 14.843px;
            font-style: normal;
            font-weight: 600;
            line-height: 24.119px;
            /* 162.5% */
            text-transform: capitalize;
            padding: 3.711px 19.481px;
            border-radius: 26.902px;
            border: 0.928px solid rgba(40, 75, 99, 0.80);
            backdrop-filter: blur(5.1021318435668945px);
            text-decoration: none;
        }

        .remove_button,
        .remove_button:focus {
            color: red;
            background: rgba(0, 0, 0, 0);
            box-shadow: none;
            border: none;
            outline: none;
        }

        .company_details_form_wrapper_outer {
            max-height: 360px;
            overflow-y: auto;
            overflow-x: hidden;
        }

        /* Scrollbar customization */
        .company_details_form_wrapper_outer::-webkit-scrollbar {
            width: 8px;
            /* Thin scrollbar */
        }

        .company_details_form_wrapper_outer::-webkit-scrollbar-thumb {
            background-color: #888;
            /* Normal color */
            border-radius: 10px;
        }

        .company_details_form_wrapper_outer::-webkit-scrollbar-thumb:hover {
            background-color: #555;
            /* Darker color on hover */
        }

        .company_details_form_wrapper_outer::-webkit-scrollbar-track {
            background: #f1f1f1;
            /* Light background */
            border-radius: 10px;
        }

        .select_boxes_wrapper {
            /* display: flex; */
        }

        .select_boxes_wrapper label {
            font-weight: bold;
        }

        .back_button {
            position: fixed;
            top: 20px;
            left: 20px;
            font-size: 20px;
            color: #333;
        }

        .custom-form-wrapper {
            position: relative;
            max-width: 100%;
        }

        .label-link {
            margin-top: 1rem;
        }

        .bills-dropdown {
            position: absolute;
            top: 80%;
            left: 0;
            right: 0;
            z-index: 999;
            background: #D8E2E3;
            border: 1px solid #fff;
            border-radius: 6px;
            padding: 15px;
            display: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border: 5px solid #fff;
        }

        .bills-dropdown input[type='checkbox'] {
            display: none;
        }

        .bills-dropdown input[type='checkbox']+checked .bill-option {
            background: red;

        }

        .bill-option {
            margin: 0.25rem 0.25rem 0 0;
            display: inline-block;
        }

        .instruction {
            margin-bottom: 0.5rem;
        }

        /* Red background when checked */
        .bill-option input[type="checkbox"]:checked+span,
        .bill-option input[type="checkbox"]:checked {
            background-color: red !important;
            color: white;
            border-color: red;
        }

        .donee_left_column {
            background: #FDF3E7;
        }

        .btn-add-bill {
            background: #fdf3e7;
            border: 2px solid;
            margin: 25px 0px;
            margin-top: 0;
            max-width: 150px;
            padding: 10px 25px;
            font-size: 14px;
        }

        .single_amount_wrapper {
            margin-bottom: 30px;
        }

        .bill-dates {
            margin: 10px;
            max-width: 810px;
        }

        .single_amount_wrapper::after {
            content: " ";
            width: 100%;
            height: 1px;
            background: #ccc;
            display: block;
            max-width: 810px;
            margin-top: 30px;
        }

        .single_amount_header {
            display:inline-flex;
            align-items:center;
            justify-content:space-between;
            gap:8px;
        }

        .donee_right_column select,
        .donee_right_column input,
        .how_much_would_like_field_wrapper,
        .youtube_video_link_wrapper,
        .ck.ck-content,
        span.select2-selection,
        textarea {
            background: #fdf3e7 !important;
        }

        label:has(input:checked) {
            font-weight: 700;
        }

        .custom-checkbox-wrapper {
            box-sizing: border-box;
            --background-color: #fff;
            --checkbox-height: 25px;
            display: flex;
            gap: 10px;
        }

        @-moz-keyframes dothabottomcheck-19 {
            0% {
                height: 0;
            }

            100% {
                height: calc(var(--checkbox-height) / 2);
            }
        }

        @-webkit-keyframes dothabottomcheck-19 {
            0% {
                height: 0;
            }

            100% {
                height: calc(var(--checkbox-height) / 2);
            }
        }

        @keyframes dothabottomcheck-19 {
            0% {
                height: 0;
            }

            100% {
                height: calc(var(--checkbox-height) / 2);
            }
        }

        @keyframes dothatopcheck-19 {
            0% {
                height: 0;
            }

            50% {
                height: 0;
            }

            100% {
                height: calc(var(--checkbox-height) * 1.2);
            }
        }

        @-webkit-keyframes dothatopcheck-19 {
            0% {
                height: 0;
            }

            50% {
                height: 0;
            }

            100% {
                height: calc(var(--checkbox-height) * 1.2);
            }
        }

        @-moz-keyframes dothatopcheck-19 {
            0% {
                height: 0;
            }

            50% {
                height: 0;
            }

            100% {
                height: calc(var(--checkbox-height) * 1.2);
            }
        }

        .custom-checkbox-wrapper input[type=checkbox] {
            display: none;
        }

        .custom-checkbox-wrapper .check-box {
            height: var(--checkbox-height);
            width: var(--checkbox-height);
            background-color: #FFFBF7;
            border: calc(var(--checkbox-height) * .1) solid #000;
            border-radius: 5px;
            position: relative;
            display: inline-block;
            -moz-box-sizing: border-box;
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
            -moz-transition: border-color ease 0.2s;
            -o-transition: border-color ease 0.2s;
            -webkit-transition: border-color ease 0.2s;
            transition: border-color ease 0.2s;
            cursor: pointer;
        }

        .custom-checkbox-wrapper .check-box::before,
        .custom-checkbox-wrapper .check-box::after {
            -moz-box-sizing: border-box;
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
            position: absolute;
            height: 0;
            width: calc(var(--checkbox-height) * .2);
            background-color: #34b93d;
            display: inline-block;
            -moz-transform-origin: left top;
            -ms-transform-origin: left top;
            -o-transform-origin: left top;
            -webkit-transform-origin: left top;
            transform-origin: left top;
            border-radius: 5px;
            content: " ";
            -webkit-transition: opacity ease 0.5;
            -moz-transition: opacity ease 0.5;
            transition: opacity ease 0.5;
        }

        .custom-checkbox-wrapper .check-box::before {
            top: calc(var(--checkbox-height) * .72);
            left: calc(var(--checkbox-height) * .41);
            box-shadow: 0 0 0 calc(var(--checkbox-height) * .05) var(--background-color);
            -moz-transform: rotate(-135deg);
            -ms-transform: rotate(-135deg);
            -o-transform: rotate(-135deg);
            -webkit-transform: rotate(-135deg);
            transform: rotate(-135deg);
        }

        .custom-checkbox-wrapper .check-box::after {
            top: calc(var(--checkbox-height) * .37);
            left: calc(var(--checkbox-height) * .05);
            -moz-transform: rotate(-45deg);
            -ms-transform: rotate(-45deg);
            -o-transform: rotate(-45deg);
            -webkit-transform: rotate(-45deg);
            transform: rotate(-45deg);
        }

        .custom-checkbox-wrapper input[type=checkbox]:checked+.check-box,
        .custom-checkbox-wrapper .check-box.checked {
            border-color: #34b93d;
        }

        .custom-checkbox-wrapper input[type=checkbox]:checked+.check-box::after,
        .custom-checkbox-wrapper .check-box.checked::after {
            height: calc(var(--checkbox-height) / 2);
            -moz-animation: dothabottomcheck-19 0.2s ease 0s forwards;
            -o-animation: dothabottomcheck-19 0.2s ease 0s forwards;
            -webkit-animation: dothabottomcheck-19 0.2s ease 0s forwards;
            animation: dothabottomcheck-19 0.2s ease 0s forwards;
        }

        .custom-checkbox-wrapper input[type=checkbox]:checked+.check-box::before,
        .custom-checkbox-wrapper .check-box.checked::before {
            height: calc(var(--checkbox-height) * 1.2);
            -moz-animation: dothatopcheck-19 0.4s ease 0s forwards;
            -o-animation: dothatopcheck-19 0.4s ease 0s forwards;
            -webkit-animation: dothatopcheck-19 0.4s ease 0s forwards;
            animation: dothatopcheck-19 0.4s ease 0s forwards;
        }

        .form-control.start,
        .form-control.end {
            border: none;
        }

        button#btnAdd {
            width: 300px;
            height: 200px;
            background: #d8e0e1;
            color: #353535;
            border: 2px dashed #ccc;
        }

        button#btnAdd:hover,
        button#btnAdd:focus {
            color: #3d6c70;
            border-color: #3d6c70;
            box-shadow: none;
        }

        button#btnAvatar {
            width: 300px;
            height: 200px;
            background: #d8e0e1;
            color: #353535;
            border: 2px dashed #ccc;
        }

        button#btnAvatar:hover,
        button#btnAvatar:focus {
            color: #3d6c70;
            border-color: #3d6c70;
            box-shadow: none;
        }

        label.not_available:active {
            pointer-events: none;
        }

        label.not_available {
            opacity: 0.4;
        }

        .checkbox-wrapper-23 {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .checkbox-wrapper-23 *,
        .checkbox-wrapper-23 *:after,
        .checkbox-wrapper-23 *:before {
            box-sizing: border-box;
        }

        .checkbox-wrapper-23 input {
            position: absolute;
            opacity: 0;
        }

        .checkbox-wrapper-23 input:checked+label svg path {
            stroke-dashoffset: 0;
        }

        .checkbox-wrapper-23 input:focus+label {
            transform: scale(1.03);
        }

        .checkbox-wrapper-23 input+label {
            display: block;
            border: 2px solid #333;
            width: var(--size);
            height: var(--size);
            border-radius: 6px;
            cursor: pointer;
            transition: all .2s ease;
        }

        .checkbox-wrapper-23 input+label:active {
            transform: scale(1.05);
            border-radius: 12px;
        }

        .checkbox-wrapper-23 input+label svg {
            pointer-events: none;
            padding: 5%;
        }

        .checkbox-wrapper-23 input+label svg path {
            fill: none;
            stroke: #333;
            stroke-width: 4px;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-dasharray: 100;
            stroke-dashoffset: 101;
            transition: all 250ms cubic-bezier(1, 0, .37, .91);
        }

        .bs-tooltip-auto[data-popper-placement^=bottom] .tooltip-arrow::before,
        .bs-tooltip-bottom .tooltip-arrow::before {
            border-bottom-color: red;
        }

        .tooltip-inner {
            max-width: 800;
            background-color: #d8e2e3;
            border: 1px solid red;
            color: red;
            border-radius: 23px;
        }

        .tooltip.show {
            opacity: 1;
        }
        
        
        @media (max-width: 767px) {
            .donee_left_column {
                width: 100%;
                padding: 15px; 
                height: auto; 
                display: block; 
            }
        }
                
        
        .disabled_option {
            opacity: 0.5;
            cursor: not-allowed;
            background: #f5f5f5;
            border-color: #ddd;
        }

        /* text grey */
        .disabled_option span,
        .disabled_option p {
            color: #999 !important;
        }

        /* icon grey */
        .disabled_option svg {
            filter: grayscale(100%);
            opacity: 0.6;
        }
        
    </style>
</head>
<?php
// Check if data exists
$Q = "SELECT * FROM fundraiser_step_form LIMIT 1";
$check = mysqli_query($conn, $Q);
$row = mysqli_fetch_assoc($check);
?>

<body>
    <?php
    if (isset($_GET['type'])) {
        ?>
        <a href="portal/index.php" class="back_button">BACK</a>
        <?php
    }
    ?>

    <input type="hidden" id="fund_raise_id"
        value="<?php if (isset($_GET['fundraiser'])) {
            echo $_GET['fundraiser'];
        } ?>">
    <section class="donee_section " id="Step_1_section">
        <div class="donee_section_wrapper">
            <div class="donee_left_column">
                <div class="donee_logo_wrapper">
                    <a href="index.php"><img src="assets/images/logo.png" alt=""></a>
                </div>
                <div class="text_content_wrapper">
                    <h3><?php echo $row['heading_one']; ?></h3>
                    <p><?php echo html_entity_decode($row['content_one']); ?></p>
                </div>
                <div class="vector_image_wrapper">
                    <?php
                    if ($row['image_one']) {
                        ?>
                        <img src="portal/<?php echo $row['image_one']; ?>" alt="">
                        <?php
                    } else {
                        ?>
                        <img src="https://placehold.co/400x400">
                        <?php
                    }
                    ?>

                </div>
            </div>
            <div class="donee_right_column">
                <div class="donee_right_column_wrapper">
                    <div class="sign_in_button_wrapper sign_in_button_wrapper_flex_css">
                        <span>1 of 10</span>
                    </div>
                    <div class="form_fields_wrapper">
                        <h1><?php echo $row['heading_one_2']; ?></h1>
                        <p><?php echo $row['content_one_2']; ?></p>
                        <div class="row">
                            <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-6 col-sm-12 col-12"
                                style="position:relative;">
                                <!-- <select name="State" id="State" class="">
                                    <option value="0">State</option>

                                    <option value="North Carolina">North Carolina</option>
                                    <option disabled>──────────────</option>

                                    <?php
                                    // Fetch all states
                                    $result = mysqli_query($conn, "SELECT * FROM states WHERE state != 'North Carolina'");
                                    while ($rows = mysqli_fetch_assoc($result)) {
                                        ?>
                                        <option value="<?php echo $rows['state']; ?>" selected><?php echo $rows['state']; ?>
                                        </option>
                                        <?php
                                    }

                                    ?>
                                </select> -->

                                <select name="State" id="State" class="">
                                    <option value="0">State</option>

                                    <option value="North Carolina">North Carolina</option>
                                    <option disabled>──────────────</option>

                                    <?php
                                    $result = mysqli_query($conn, "SELECT * FROM states WHERE state != 'North Carolina'");
                                    while ($rows = mysqli_fetch_assoc($result)) {
                                    ?>
                                        <option value="<?php echo $rows['state']; ?>">
                                            <?php echo $rows['state']; ?>
                                        </option>
                                    <?php
                                    }
                                    ?>
                                </select>


                            </div>
                            <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-6 col-sm-12 col-12">
                                <input type="text" name="Zipcode" id="Zipcode" placeholder="Zipcode"
                                    class="form-control"
                                    inputmode="numeric" pattern="\d{5}" maxlength="5"
                                    autocomplete="postal-code"
                                    oninput="this.value=this.value.replace(/\D/g,'').slice(0,5);"
                                    title="Enter a 5-digit US ZIP code">
                            </div>
                        </div>
                        <!--<span>What best describes why you're fundraising?</span>-->
                        <div class="col-xxl-8 col-xl-10 col-lg-10 col-md-10 col-sm-12 col-12 mt-3"
                            style="position:relative;">
                            <div class="custom-form-wrapper">
                                <!-- <p class="mt-2">Select one category per fundraiser (Expenses, Medical, Memorial, School)</p> -->
                                <div id="See_approved_bills_wrapper" class="bills-dropdown">
                                    <p class="instruction"><small><em>*select all that apply</em></small></p>

                                    <?php
                                    $Q_cat = $conn->prepare("SELECT * FROM living_expanses_categories ORDER BY permanent_order ASC");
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
                                        $tabButtons .= '<button class="nav-link ' . $activeClass . '" id="li' . $id . '-tab" data-bs-toggle="pill" data-bs-target="#li' . $id . '" type="button" role="tab" aria-controls="' . $id . '" aria-selected="' . ($first ? 'true' : 'false') . '">' . htmlspecialchars($get_cat['name']) . '</button>';

                                        // Fetch items for this category
                                        $QS = $conn->prepare("SELECT name FROM `living_expenses` WHERE `category_id` = ? ORDER BY name ASC");
                                        $QS->bind_param('i', $get_cat['id']);
                                        $QS->execute();
                                        $items_result = $QS->get_result();

                                        $itemCheckboxes = '';
                                        while ($rownn = $items_result->fetch_assoc()) {
                                            $itemName = htmlspecialchars($rownn['name']);
                                            $itemCheckboxes .= "<label class='bill-option btn btn-outline-secondary btn-sm me-1 mb-1'>
                                                                            <input type='checkbox' class='expense-check' value='{$itemName}'> {$itemName}
                                                                        </label>";
                                        }

                                        // Tab Content
                                        $tabContent .= "<div class='tab-pane fade {$showClass}' id='li{$id}' role='tabpanel' aria-labelledby='li{$id}-tab'>
                                                                    {$itemCheckboxes}
                                                                </div>";

                                        $first = false;
                                    }
                                    ?>
                                    <div class="d-flex align-items-start flex-column">
                                        <div class="nav flex-row nav-pills me-3 d-flex " id="v-pills-tab" role="tablist"
                                            aria-orientation="vertical">
                                            <?= $tabButtons ?>
                                        </div>
                                        <div class="tab-content" id="v-pills-tabContent">
                                            <?= $tabContent ?>
                                        </div>
                                    </div>
                                </div>
                                <div id="See_medical_wrapper" class="bills-dropdown">
                                    <p class="instruction"><small><em>*select all that apply</em></small></p>
                                    <?php
                                    $Q_cat = $conn->prepare("SELECT * FROM medical_categories ORDER BY permanent_order ASC");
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
                                        $tabButtons .= '<button class="nav-link ' . $activeClass . '" id="' . $id . '-tab" data-bs-toggle="pill" data-bs-target="#' . $id . '" type="button" role="tab" aria-controls="' . $id . '" aria-selected="' . ($first ? 'true' : 'false') . '">' . htmlspecialchars($get_cat['name']) . '</button>';

                                        // Fetch items for this category
                                        $QS = $conn->prepare("SELECT name FROM `medical_items` WHERE `category_id` = ? ORDER BY name ASC");
                                        $QS->bind_param('i', $get_cat['id']);
                                        $QS->execute();
                                        $items_result = $QS->get_result();

                                        $itemCheckboxes = '';
                                        while ($rownn = $items_result->fetch_assoc()) {
                                            $itemName = htmlspecialchars($rownn['name']);
                                            $itemCheckboxes .= "<label class='bill-option btn btn-outline-secondary btn-sm me-1 mb-1'>
                                                                        <input type='checkbox' class='medical-check' value='{$itemName}'> {$itemName}
                                                                    </label>";
                                        }

                                        // Tab Content
                                        $tabContent .= "<div class='tab-pane fade {$showClass}' id='{$id}' role='tabpanel' aria-labelledby='{$id}-tab'>
                                                                {$itemCheckboxes}
                                                            </div>";

                                        $first = false;
                                    }
                                    ?>
                                    <div class="d-flex align-items-start flex-column">
                                        <div class="nav flex-row nav-pills me-3 d-flex " id="v-pills-tab" role="tablist"
                                            aria-orientation="vertical">
                                            <?= $tabButtons ?>
                                        </div>
                                        <div class="tab-content" id="v-pills-tabContent">
                                            <?= $tabContent ?>
                                        </div>
                                    </div>
                                </div>
                                <div id="See_approved_memorial_bills_wrapper" class="bills-dropdown">
                                    <p class="instruction"><small><em>*select all that apply</em></small></p>
                                    <?php
                                    $Q_cat = $conn->prepare("SELECT * FROM memorial_categories ORDER BY permanent_order ASC");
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
                                        $tabButtons .= '<button class="nav-link ' . $activeClass . '" id="m' . $id . '-tab" data-bs-toggle="pill" data-bs-target="#m' . $id . '" type="button" role="tab" aria-controls="' . $id . '" aria-selected="' . ($first ? 'true' : 'false') . '">' . htmlspecialchars($get_cat['name']) . '</button>';

                                        // Fetch items for this category
                                        $QS = $conn->prepare("SELECT name FROM `memorial` WHERE `category_id` = ? ORDER BY name ASC");
                                        $QS->bind_param('i', $get_cat['id']);
                                        $QS->execute();
                                        $items_result = $QS->get_result();

                                        $itemCheckboxes = '';
                                        while ($rownn = $items_result->fetch_assoc()) {
                                            $itemName = htmlspecialchars($rownn['name']);
                                            $itemCheckboxes .= "<label class='bill-option btn btn-outline-secondary btn-sm me-1 mb-1'>
                                                                            <input type='checkbox' class='memorial-check' value='{$itemName}'> {$itemName}
                                                                        </label>";
                                        }

                                        // Tab Content
                                        $tabContent .= "<div class='tab-pane fade {$showClass}' id='m{$id}' role='tabpanel' aria-labelledby='m{$id}-tab'>
                                                                    {$itemCheckboxes}
                                                                </div>";

                                        $first = false;
                                    }
                                    ?>
                                    <div class="d-flex align-items-start flex-column">
                                        <div class="nav flex-row nav-pills me-3 d-flex " id="v-pills-tab" role="tablist"
                                            aria-orientation="vertical">
                                            <?= $tabButtons ?>
                                        </div>
                                        <div class="tab-content" id="v-pills-tabContent">
                                            <?= $tabContent ?>
                                        </div>
                                    </div>
                                </div>





                            </div>

                            <script>
                                // Store the currently open section ID
                                let currentlyOpen = null;

                                function toggleSection(sectionId) {
                                    const section = document.getElementById(sectionId);

                                    if (currentlyOpen === sectionId) {
                                        // If the clicked section is already open, hide it
                                        section.style.display = "none";
                                        currentlyOpen = null;
                                    } else {
                                        // Hide previously open section
                                        if (currentlyOpen) {
                                            const prevSection = document.getElementById(currentlyOpen);
                                            if (prevSection) prevSection.style.display = "none";
                                        }

                                        // Show the new section
                                        section.style.display = "block";
                                        currentlyOpen = sectionId;
                                    }
                                }

                                // Toggle function
                                function toggleSection(id) {
                                    const section = document.getElementById(id);
                                    section.style.display = (section.style.display === "none" || !section.style.display) ? "block" : "none";
                                }

                                // Close sections on outside click
                                document.addEventListener("click", function (e) {
                                    const ids = [
                                        { trigger: "living_expanses_approved_bills", target: "See_approved_bills_wrapper" },
                                        { trigger: "medical_approved_bills", target: "See_medical_wrapper" },
                                        { trigger: "Memorial_approved_bills", target: "See_approved_memorial_bills_wrapper" }
                                    ];

                                    ids.forEach(({ trigger, target }) => {
                                        const triggerEl = document.getElementById(trigger);
                                        const sectionEl = document.getElementById(target);
                                        if (
                                            sectionEl &&
                                            sectionEl.style.display === "block" &&
                                            !sectionEl.contains(e.target) &&
                                            !triggerEl.contains(e.target)
                                        ) {
                                            sectionEl.style.display = "none";
                                        }
                                    });
                                });

                                document.addEventListener("change", function (e) {
                                    if (e.target.classList.contains("expense-check")) {
                                        const checked = document.querySelectorAll(".expense-check:checked");
                                        const values = Array.from(checked).map(cb => cb.value);
                                        const prefix = "Living Expenses -> ";
                                        const result = values.length > 0 ? prefix + values.join(", ") : "";
                                        document.getElementById("search").value = result;
                                    }
                                });
                                document.addEventListener("change", function (e) {

                                    if (e.target.classList.contains("medical-check")) {
                                        const checked = document.querySelectorAll(".medical-check:checked");
                                        const values = Array.from(checked).map(cb => cb.value);
                                        const prefix = "Medical -> ";
                                        const result = values.length > 0 ? prefix + values.join(", ") : "";
                                        document.getElementById("search").value = result;
                                    }
                                });
                                document.addEventListener("change", function (e) {
                                    if (e.target.classList.contains("memorial-check")) {
                                        const checked = document.querySelectorAll(".memorial-check:checked");
                                        const values = Array.from(checked).map(cb => cb.value);
                                        const prefix = "Memorial -> ";
                                        const result = values.length > 0 ? prefix + values.join(", ") : "";
                                        document.getElementById("search").value = result;
                                    }
                                });
                            </script>

                        </div>

                        <style>
                            :root {
                                --bg: #e9f0f0;
                                /* light panel background */
                                --page: #eae0d6;
                                /* EverGrace page tint */
                                --accent: #2f5d59;
                                /* dark green accent */
                                --pill: #f7efe9;
                                /* pill background */
                                --pill-border: #1f3a39;
                                /* pill border */
                                --pill-active: #007bff;
                                /* active pill color (example) */
                                --card: #f7efe9;
                                /* card background matching the pill */
                            }

                            .wrap {
                                max-width: 1100px;
                                /*margin: 40px auto;*/
                                /*padding: 30px;*/
                                display: grid;
                                grid-template-columns: 1fr;
                                gap: 24px;
                            }

                            .category-row {
                                display: flex;
                                flex-direction: row;
                                flex-wrap: nowrap;
                                align-content: flex-start;
                                justify-content: flex-start;
                                align-items: flex-start;
                                gap: 14px;
                                margin-bottom: 18px;
                            }

                            .category-container {
                                position: relative;
                                /* Enable absolute positioning for options card */
                                margin-top: 10px;
                                border: 2px solid var(--pill-border);
                                border-radius: 12px;
                                background-color: #FDF3E7;
                            }

                            .pill {
                                cursor: pointer;
                                border-radius: 28px;
                                padding: 14px 28px;
                                border: 3px solid transparent;
                                transition: all .18s ease;
                                font-weight: 700;
                                color: var(--pill-border);
                                min-width: 150px;
                                text-align: center;
                                user-select: none;
                                margin-bottom: 0;
                                position: relative;
                            }

                            .pill.active {
                                /*background: var(--pill);*/
                                /* border-radius: 12px 12px 0 0; */
                                background: #FDF3E7;
                                border-radius: 12px;
                            }

                            .circle {
                                position: absolute;
                                top: -10px;
                                left: 50%;
                                transform: translateX(-50%);
                                width: 20px;
                                height: 20px;
                                background-color: #D8E2E3;
                                border-radius: 50%;
                                border: 2px solid black;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                cursor: pointer;
                                z-index: 9999;
                            }

                            .circle input[type="checkbox"] {
                                display: none;
                            }

                            /* Hide checkmark initially */
                            .circle .checkmark {
                                width: 14px;
                                height: 14px;
                                display: none;
                                stroke: #4FC974;
                                stroke-width: 3;
                                fill: none;
                                stroke-linecap: round;
                                stroke-linejoin: round;
                                margin-top: 1px;

                            }

                            /* Show on check */
                            .circle.checked .checkmark {
                                display: block;
                            }



                            .options-card {
                                min-width: 260px;
                                max-width: 320px;
                                /*background: var(--card);*/
                                background: #FDF3E7;
                                padding: 18px;
                                display: none;
                                /* only active one shows */
                                border-radius: 0 0 11px 11px;
                            }

                            .options-card.show {
                                display: block;
                            }

                            .options-list {
                                list-style: none;
                                padding: 0;
                                margin: 0;
                                display: flex;
                                flex-direction: column;
                                gap: 8px;
                            }

                            .options-list label {
                                display: flex;
                                gap: 10px;
                                align-items: center;
                                cursor: pointer;
                                font-weight: 600;
                                color: #153535;
                                font-size: 14px;
                            }

                            .options-list input[type="checkbox"] {
                                width: 18px;
                                height: 18px;
                            }





                            .clone-category-container {
                                position: relative;
                                /* Enable absolute positioning for options card */
                                margin-top: 10px;
                                border: 2px solid var(--pill-border);
                                border-radius: 12px;
                                background-color: #FDF3E7;
                            }

                            .clone-pill {
                                cursor: pointer;
                                border-radius: 28px;
                                padding: 14px 28px;
                                border: 3px solid transparent;
                                transition: all .18s ease;
                                font-weight: 700;
                                color: var(--pill-border);
                                min-width: 150px;
                                text-align: center;
                                user-select: none;
                                margin-bottom: 0;
                                position: relative;
                            }

                            .clone-pill.active {
                                /*background: var(--pill);*/
                                background: #FDF3E7;
                                border-radius: 12px 12px 0 0;
                            }

                            .clone-circle {
                                position: absolute;
                                top: -10px;
                                left: 50%;
                                transform: translateX(-50%);
                                width: 20px;
                                height: 20px;
                                background-color: #D8E2E3;
                                border-radius: 50%;
                                border: 2px solid black;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                cursor: pointer;
                                z-index: 9999;
                            }

                            .clone-circle input[type="checkbox"] {
                                display: none;
                            }

                            .clone-circle .checkmark {
                                width: 14px;
                                height: 14px;
                                display: none;
                                stroke: #4FC974;
                                stroke-width: 3;
                                fill: none;
                                stroke-linecap: round;
                                stroke-linejoin: round;
                                margin-top: 1px;

                            }

                            .clone-circle.checked .checkmark {
                                display: block;
                            }

                            .clone-options-card {
                                min-width: 260px;
                                max-width: 320px;
                                /*background: var(--card);*/
                                background: #FDF3E7;
                                padding: 18px;
                                display: none;
                                /* only active one shows */
                                border-radius: 0 0 11px 11px;
                            }

                            .clone-options-card.show {
                                display: block;
                            }

                            .clone-options-list {
                                list-style: none;
                                padding: 0;
                                margin: 0;
                                display: flex;
                                flex-direction: column;
                                gap: 8px;
                            }

                            .clone-options-list label {
                                display: flex;
                                gap: 10px;
                                align-items: center;
                                cursor: pointer;
                                font-weight: 600;
                                color: #153535;
                                font-size: 14px;
                            }

                            .clone-options-list input[type="checkbox"] {
                                width: 18px;
                                height: 18px;
                            }



                            .fundraising {
                                display: flex;
                                flex-direction: column;
                                /* Stack items vertically */
                                justify-content: center;
                                /* Center content vertically */
                                align-items: center;
                                /* Center content horizontally */
                                text-align: center;
                                /* Center text */
                                margin: 20px 0;
                                /* Add margin for spacing */
                            }

                            .donee_logo_wrapper_heading {
                                display: flex;
                                flex-direction: column;
                                justify-content: center;
                                align-items: center;
                                /*text-align: center; */
                                margin: 10px 0;
                            }

                            .svg_image span,
                            .svg_image p {
                                margin-left: 10px !important;
                                /* Adjust the value as needed */
                            }

                            .drag_upload_photo_container {
                                cursor: pointer;
                                /* Changes the cursor to a hand icon */
                                border: 2px dashed #ccc;
                                /* Optional: gives a dashed border to the upload area */
                                padding: 20px;
                                /* Optional: adds some padding */
                                text-align: center;
                                /* Centers the text and icon */
                            }

                            .drag_upload_photo_container:hover {
                                border-color: #888;
                                /* Change border color on hover for better visibility */
                            }

                            .select2-container--default .select2-selection--multiple {
                                width: 100%;
                            }

                            /*.custom-editor {*/
                            /*padding: 20px;*/
                            /*height: 150px;*/

                            /* Force Select2 to behave like your original select */
                            .my-select2 {
                                width: 100% !important;
                                display: block;
                            }

                            .my-select2+.select2-container {
                                width: 100% !important;
                            }

                            /* Make selection area match typical form-control look */
                            .select2-container--default .select2-selection--multiple {
                                background-color: #fff;
                                /* match input background */
                                border: 1px solid #ced4da;
                                /* match bootstrap-like border */
                                border-radius: 6px;
                                /* adjust to your rounded corners */
                                min-height: 42px;
                                /* match original height */
                                padding: 6px 8px;
                                /* space inside the box */
                                box-sizing: border-box;
                            }

                            /* placeholder text style */
                            .select2-container--default .select2-selection--multiple .select2-search__field {
                                min-width: 40px;
                            }

                            /* selected tags style */
                            .select2-container--default .select2-selection--multiple .select2-selection__choice {
                                background: #e9f2f6;
                                /* change to your tag bg */
                                border: 1px solid rgba(0, 0, 0, 0.08);
                                color: #222;
                                margin: 2px 4px 2px 0;
                                padding: 2px 6px;
                                border-radius: 4px;
                                font-size: 0.9em;
                            }

                            /* remove extra focus outline if you have custom one */
                            .select2-container--default.select2-container--focus .select2-selection--multiple {
                                box-shadow: none;
                                outline: none;
                            }

                            .select2-container--default .select2-selection--multiple .select2-search__field {
                                min-width: 500px !important;
                            }

                            .select2-container--default.select2-container--focus .select2-selection--multiple {
                                width: 100%;
                            }

                            .select2-container--default.select2-container .select2-selection--multiple {
                                width: 100%;
                            }

                            /* ✅ Make category-row wrap items on smaller screens */
                            @media (max-width: 768px) {
                                .category-row {
                                    flex-wrap: wrap;
                                    justify-content: center;
                                }

                                .category-container {
                                    width: 100%;
                                    max-width: 300px;
                                    margin: 0 auto 20px;
                                }

                                .pill {
                                    font-size: 14px;
                                    padding: 12px 20px;
                                    min-width: auto;
                                }

                                .options-card {
                                    width: 100%;
                                    min-width: auto;
                                    max-width: none;
                                    padding: 14px;
                                }
                            }

                            body {
                                overflow-x: hidden;
                            }

                            #btnUploadAll {
                                width: 0.1px;
                                overflow: hidden;
                                padding: 0;
                                height: 0.1px;
                                position: absolute;
                                z-index: -1;
                            }

                            #gallery {
                                display: grid;
                                align-content: center;
                                justify-content: center;
                                align-items: center;
                                justify-items: center;
                                grid-template-columns: repeat(4, 1fr);
                                gap: 20px;
                            }

                            #gallery .col {
                                width: 100%;
                            }

                            @media (max-width: 768px) {
                                #gallery {
                                    grid-template-columns: 1fr;
                                }
                            }
                        </style>

                        <!-- <div class="wrap">
                            <div class="category-row" role="tablist" aria-label="Fundraiser categories">
                              <div class="category-container" data-key="medical">
                                <div class="circle" tabindex="0">
                                    <input type="checkbox" name="category" value="medical" class="circle-checkbox" />
                                    <svg class="checkmark" viewBox="0 0 24 24">
                                        <path d="M20 6L9 17L4 12" />
                                    </svg>
                                </div>
                                <div class="pill" tabindex="0">Medical</div>
                                <div class="options-card d-none" role="region" aria-hidden="true">
                                <ul class="options-list">
                                    <?php
                                    $QS = $conn->prepare("SELECT name FROM `medical_categories` ORDER BY permanent_order ASC");
                                    $QS->execute();
                                    $result = $QS->get_result();
                                    $cb_id = 0;
                                    while ($rowsss = $result->fetch_assoc()) {
                                        $expense = htmlspecialchars($rowsss['name']);
                                        echo "<div class='custom-checkbox-wrapper'><input type='checkbox' name='medical[]' value='$expense' id='cbtest-$cb_id' ><label for='cbtest-$cb_id' class='check-box'></label><label for='cbtest-$cb_id'>$expense</label></div>";
                                        $cb_id++;
                                    }
                                    ?>
                                  </ul>
                                </div>
                              </div>
                        
                              <div class="category-container" data-key="living">
                                 <div class="circle" tabindex="0">
                                    <input type="checkbox" name="category" value="living" class="circle-checkbox" />
                                    <svg class="checkmark" viewBox="0 0 24 24">
                                        <path d="M20 6L9 17L4 12" />
                                    </svg>
                                </div>
                                <div class="pill" tabindex="0">Living Expenses</div>
                                <div class="options-card d-none" role="region" aria-hidden="true">
                                <ul class="options-list">
                                    <?php
                                    $QS = $conn->prepare("SELECT name FROM `living_expanses_categories` ORDER BY permanent_order ASC");
                                    $QS->execute();
                                    $result = $QS->get_result();
                                    while ($rowsss = $result->fetch_assoc()) {
                                        $expense = htmlspecialchars($rowsss['name']);
                                        echo "<div class='custom-checkbox-wrapper'><input type='checkbox' name='living[]' value='$expense' id='cbtest-$cb_id' ><label for='cbtest-$cb_id' class='check-box'></label><label for='cbtest-$cb_id'>$expense</label></div>";
                                        $cb_id++;
                                    }
                                    ?>
                                  </ul>
                                </div>
                              </div>
                        
                              <div class="category-container" data-key="memorial">
                                 <div class="circle" tabindex="0">
                                    <input type="checkbox" name="category" value="memorial" class="circle-checkbox" />
                                    <svg class="checkmark" viewBox="0 0 24 24">
                                        <path d="M20 6L9 17L4 12" />
                                    </svg>
                                </div>
                                <div class="pill" tabindex="0">Memorial</div>
                                <div class="options-card d-none" role="region" aria-hidden="true">
                                <ul class="options-list">
                                    <?php
                                    $QS = $conn->prepare("SELECT name FROM `memorial_categories` ORDER BY permanent_order ASC");
                                    $QS->execute();
                                    $result = $QS->get_result();
                                    while ($rowsss = $result->fetch_assoc()) {
                                        $expense = htmlspecialchars($rowsss['name']);
                                        echo "<div class='custom-checkbox-wrapper'><input type='checkbox' name='memorial[]' value='$expense' id='cbtest-$cb_id' ><label for='cbtest-$cb_id' class='check-box'></label><label for='cbtest-$cb_id'>$expense</label></div>";
                                        $cb_id++;
                                    }
                                    ?>
                                  </ul>
                                </div>
                              </div>
                        
                              <div class="category-container" data-key="school">
                                 <div class="circle" tabindex="0">
                                    <input type="checkbox" name="category" value="school" class="circle-checkbox" />
                                    <svg class="checkmark" viewBox="0 0 24 24">
                                        <path d="M20 6L9 17L4 12" />
                                    </svg>
                                </div>
                                <div class="pill" tabindex="0">School</div>
                                <div class="options-card d-none" role="region" aria-hidden="true">
                                <ul class="options-list">
                                    <?php
                                    $QS = $conn->prepare("SELECT name FROM `school_categories` ORDER BY permanent_order ASC");
                                    $QS->execute();
                                    $result = $QS->get_result();
                                    while ($rowsss = $result->fetch_assoc()) {
                                        $expense = htmlspecialchars($rowsss['name']);
                                        echo "<div class='custom-checkbox-wrapper'><input type='checkbox' name='school[]' value='$expense' id='cbtest-$cb_id' ><label for='cbtest-$cb_id' class='check-box'></label><label for='cbtest-$cb_id'>$expense</label></div>";
                                        $cb_id++;
                                    }
                                    ?>
                                  </ul>
                                </div>
                              </div>
                            </div>
                        </div> -->
                        
                        <div class="wrap">
                            <div class="category-row" role="tablist" aria-label="Fundraiser categories">
                              <div class="category-container" data-key="medical">
                                <!--<div class="circle" tabindex="0">-->
                                <!--  <input type="checkbox" class="circle-checkbox" />-->
                                <!--</div>-->
                                <div class="circle" tabindex="0">
                                    <input type="checkbox" name="category" value="medical" class="circle-checkbox" />
                                    <svg class="checkmark" viewBox="0 0 24 24">
                                        <path d="M20 6L9 17L4 12" />
                                    </svg>
                                </div>
                                <div class="pill" tabindex="0">Medical</div>
                                <div class="options-card" role="region" aria-hidden="true">
                                  <ul class="options-list">
                                    <?php
                                        $QS = $conn->prepare("SELECT name FROM `medical_categories` ORDER BY permanent_order ASC");
                                        $QS->execute();
                                        $result = $QS->get_result();
                                        $cb_id = 0;
                                        while($rowsss = $result->fetch_assoc()) {
                                            $expense = htmlspecialchars($rowsss['name']);
                                            echo "<div class='custom-checkbox-wrapper'><input type='checkbox' name='medical[]' value='$expense' id='cbtest-$cb_id' ><label for='cbtest-$cb_id' class='check-box'></label><label for='cbtest-$cb_id'>$expense</label></div>";
                                            $cb_id++;
                                        }
                                    ?>
                                  </ul>
                                </div>
                              </div>
                        
                              <div class="category-container" data-key="living">
                                <!--<div class="circle" tabindex="0">-->
                                <!--  <input type="checkbox" class="circle-checkbox" />-->
                                <!--</div>-->
                                 <div class="circle" tabindex="0">
                                    <input type="checkbox" name="category" value="living" class="circle-checkbox" />
                                    <svg class="checkmark" viewBox="0 0 24 24">
                                        <path d="M20 6L9 17L4 12" />
                                    </svg>
                                </div>
                                <div class="pill" tabindex="0">Living Expenses</div>
                                <div class="options-card" role="region" aria-hidden="true">
                                  <ul class="options-list">
                                    <?php
                                        $QS = $conn->prepare("SELECT name FROM `living_expanses_categories` ORDER BY permanent_order ASC");
                                        $QS->execute();
                                        $result = $QS->get_result();
                                        while($rowsss = $result->fetch_assoc()) {
                                            $expense = htmlspecialchars($rowsss['name']);
                                            echo "<div class='custom-checkbox-wrapper'><input type='checkbox' name='living[]' value='$expense' id='cbtest-$cb_id' ><label for='cbtest-$cb_id' class='check-box'></label><label for='cbtest-$cb_id'>$expense</label></div>";
                                            $cb_id++;
                                        }
                                    ?>
                                  </ul>
                                </div>
                              </div>
                        
                              <div class="category-container" data-key="memorial">
                                <!--<div class="circle" tabindex="0">-->
                                <!--  <input type="checkbox" class="circle-checkbox" />-->
                                <!--</div>-->
                                 <div class="circle" tabindex="0">
                                    <input type="checkbox" name="category" value="memorial" class="circle-checkbox" />
                                    <svg class="checkmark" viewBox="0 0 24 24">
                                        <path d="M20 6L9 17L4 12" />
                                    </svg>
                                </div>
                                <div class="pill" tabindex="0">Memorial</div>
                                <div class="options-card" role="region" aria-hidden="true">
                                  <ul class="options-list">
                                    <?php
                                        $QS = $conn->prepare("SELECT name FROM `memorial_categories` ORDER BY permanent_order ASC");
                                        $QS->execute();
                                        $result = $QS->get_result();
                                        while($rowsss = $result->fetch_assoc()) {
                                            $expense = htmlspecialchars($rowsss['name']);
                                            echo "<div class='custom-checkbox-wrapper'><input type='checkbox' name='memorial[]' value='$expense' id='cbtest-$cb_id' ><label for='cbtest-$cb_id' class='check-box'></label><label for='cbtest-$cb_id'>$expense</label></div>";
                                            $cb_id++;
                                        }
                                    ?>
                                  </ul>
                                </div>
                              </div>
                        
                              <div class="category-container" data-key="school">
                                <!--<div class="circle" tabindex="0">-->
                                <!--  <input type="checkbox" class="circle-checkbox" />-->
                                <!--</div>-->
                                 <div class="circle" tabindex="0">
                                    <input type="checkbox" name="category" value="school" class="circle-checkbox" />
                                    <svg class="checkmark" viewBox="0 0 24 24">
                                        <path d="M20 6L9 17L4 12" />
                                    </svg>
                                </div>
                                <div class="pill" tabindex="0">School</div>
                                <div class="options-card" role="region" aria-hidden="true">
                                  <ul class="options-list">
                                    <?php
                                        $QS = $conn->prepare("SELECT name FROM `school_categories` ORDER BY permanent_order ASC");
                                        $QS->execute();
                                        $result = $QS->get_result();
                                        while($rowsss = $result->fetch_assoc()) {
                                            $expense = htmlspecialchars($rowsss['name']);
                                            echo "<div class='custom-checkbox-wrapper'><input type='checkbox' name='school[]' value='$expense' id='cbtest-$cb_id' ><label for='cbtest-$cb_id' class='check-box'></label><label for='cbtest-$cb_id'>$expense</label></div>";
                                            $cb_id++;
                                        }
                                    ?>
                                  </ul>
                                </div>
                              </div>
                            </div>
                        </div>

                        <div class="checkbox-wrapper-23">
                            <input type="checkbox" id="check-23" />
                            <label for="check-23" style="--size: 30px">
                                <svg viewBox="0,0,50,50">
                                    <path d="M5 30 L 20 45 L 45 5"></path>
                                </svg>
                            </label>
                            <label for="check-23">
                                <?php echo $row['confirmation_text']; ?>
                                <span class="m-0" title="<?php echo $row['confirmation_text_info']; ?>">&#9432;</span>
                            </label>
                        </div>
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {

                                // ==== ORIGINAL ====
                                const pills = document.querySelectorAll('.category-row .pill:not(.clone-pill)');
                                const circles = document.querySelectorAll('.category-row .circle-checkbox');
                                const categoryContainers = document.querySelectorAll('.category-row .category-container:not(.clone-category-container)');

                                // ==== CLONE ====
                                const clonePills = document.querySelectorAll('.category-row .clone-pill');
                                const cloneCircles = document.querySelectorAll('.category-row .clone-circle-checkbox');
                                const cloneCategoryContainers = document.querySelectorAll('.category-row .clone-category-container');
                                
                                document.querySelectorAll('.category-row .circle').forEach(circleDiv => {
                                    circleDiv.addEventListener('click', () => {
                                        openKey(circleDiv.closest('.category-container'));
                                    });
                                });

                                function clearActive() {
                                    pills.forEach(p => {
                                        p.classList.remove('active');
                                        p.setAttribute('aria-pressed', 'false');
                                    });
                                    circles.forEach(c => {
                                        c.checked = false;
                                        if (c.parentElement) {
                                            c.parentElement.classList.remove('checked');
                                        }
                                    });
                                    categoryContainers.forEach(c => {
                                        const card = c.querySelector('.options-card');
                                        if (card) {
                                            card.classList.remove('show');
                                            card.setAttribute('aria-hidden', 'true');
                                        }
                                    });
                                }

                                function cloneClearActive() {
                                    clonePills.forEach(p => {
                                        p.classList.remove('active');
                                        p.setAttribute('aria-pressed', 'false');
                                    });
                                    cloneCircles.forEach(c => {
                                        c.checked = false;
                                        if (c.parentElement) {
                                            c.parentElement.classList.remove('checked');
                                        }
                                    });
                                    cloneCategoryContainers.forEach(c => {
                                        const card = c.querySelector('.clone-options-card');
                                        if (card) {
                                            card.classList.remove('show');
                                            card.setAttribute('aria-hidden', 'true');
                                        }
                                    });
                                }

                                function openKey(container) {
                                    if (!container) return;
                                    clearActive();

                                    const pill = container.querySelector('.pill');
                                    const card = container.querySelector('.options-card');
                                    const circle = container.querySelector('.circle-checkbox');

                                    if (pill && card && circle) {
                                        pill.classList.add('active');
                                        pill.setAttribute('aria-pressed', 'true');
                                        circle.checked = true;
                                        if (circle.parentElement) {
                                            circle.parentElement.classList.add('checked');
                                        }
                                        card.classList.add('show');
                                        card.setAttribute('aria-hidden', 'false');
                                    }
                                }

                                function cloneOpenKey(container) {
                                    if (!container) return;
                                    cloneClearActive();

                                    const pill = container.querySelector('.clone-pill');
                                    const card = container.querySelector('.clone-options-card');
                                    const circle = container.querySelector('.clone-circle-checkbox');

                                    if (pill && card && circle) {
                                        pill.classList.add('active');
                                        pill.setAttribute('aria-pressed', 'true');
                                        circle.checked = true;
                                        if (circle.parentElement) {
                                            circle.parentElement.classList.add('checked');
                                        }
                                        card.classList.add('show');
                                        card.setAttribute('aria-hidden', 'false');
                                    }
                                }

                                // ==== ORIGINAL LISTENERS ====
                                pills.forEach(p => {
                                    p.addEventListener('click', () => openKey(p.closest('.category-container')));
                                    p.addEventListener('keydown', (e) => {
                                        if (e.key === 'Enter' || e.key === ' ') {
                                            e.preventDefault();
                                            openKey(p.closest('.category-container'));
                                        }
                                    });
                                });

                                // ==== CLONE LISTENERS ====
                                clonePills.forEach(p => {
                                    p.addEventListener('click', () => cloneOpenKey(p.closest('.clone-category-container')));
                                    p.addEventListener('keydown', (e) => {
                                        if (e.key === 'Enter' || e.key === ' ') {
                                            e.preventDefault();
                                            cloneOpenKey(p.closest('.clone-category-container'));
                                        }
                                    });
                                });

                            });
                        </script>




                    </div>

                    <?php if (!isset($_SESSION['user'])) { ?>
                        <div class="last_next_button_wrapper">
                            <a href="#Step_3_section" class="step_1_next step_buttons show_modal_for_sign_up_login" data-c_step="1">Next</a>
                        </div>
                    <?php } else { ?>
                        
                        <div class="last_next_button_wrapper">
                            <a href="#Step_3_section" class="step_1_next step_buttons next" data-c_step="1">Next</a>
                        </div>
                        
                    <?php } ?>
                    
                </div>
            </div>
        </div>
    </section>
    
    <section class="donee_section" id="Step_3_section">
            <div class="donee_section_wrapper">
                <div class="donee_left_column">
                    <div class="donee_logo_wrapper">
                        <a href="index.php"><img src="assets/images/logo.png" alt=""></a>
                    </div>
    
                    <div class="text_content_wrapper">
                        <h3><?php echo $row['heading_two']; ?></h3>
                        <p><?php echo html_entity_decode($row['content_two']); ?></p>
                    </div>
                    <div class="vector_image_wrapper">
                        <?php
                        if ($row['image_two']) {
                            ?>
                            <img src="portal/<?php echo $row['image_two']; ?>" alt="">
                            <?php
                        } else {
                            ?>
                            <img src="https://placehold.co/400x400">
                            <?php
                        }
                        ?>
    
                    </div>
                </div>

                <div class="donee_right_column">
                    <div class="donee_right_column_wrapper">
                        <div class="sign_in_button_wrapper sign_in_button_wrapper_flex_css">
                            <span>2 of 10</span>
                        </div>
                        <div class="who_are_fundraisers_for_wrapper">
                            <h1 class="who_are_fundraisers_for_heading"><?php echo $row['heading_three_2']; ?></h1>
                            <div class="who_are_fundraisers_for_radio_boxes_wrapper">
                                <input type="radio" hidden name="who_are_fundraisers_for" value="Yourself"
                                    id="who_are_fundraisers_1">
                                <label id="lbl_who_are_fundraisers_1" for="who_are_fundraisers_1" data-bs-toggle="tooltip"
                                    data-bs-html="true" data-bs-placement="bottom" title="">
    
                                    <svg xmlns="http://www.w3.org/2000/svg" width="69" height="70" fill="none">
                                        <g clip-path="url(#a)">
                                            <rect width="46.991" height="54.04" x="11.902" y="8.788" fill="#50C879"
                                                rx="11.748" />
                                            <path fill="#000" fill-rule="evenodd"
                                                d="M34.608 1a33.608 33.608 0 0 1 33.609 33.608c0 18.562-15.047 33.609-33.609 33.609C16.048 68.217 1 53.17 1 34.608 1 16.048 16.047 1 34.608 1Zm3.361 36.97h-6.721c-8.32 0-15.464 5.039-18.545 12.232 4.875 6.836 12.87 11.293 21.905 11.293 9.036 0 17.031-4.457 21.906-11.293-3.08-7.193-10.224-12.233-18.545-12.233Zm-3.36-26.887c-5.569 0-10.083 4.514-10.083 10.082 0 5.569 4.514 10.083 10.082 10.083 5.569 0 10.083-4.515 10.083-10.083 0-5.568-4.514-10.082-10.083-10.082Z"
                                                clip-rule="evenodd" />
                                        </g>
                                        <defs>
                                            <clipPath id="a">
                                                <path fill="#fff" d="M0 .649h68.66v68.66H0z" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                    <div>
                                        <span>Yourself</span>
                                        <p>Funds will be secured in escrow and used directly to pay<br> off your bill.</p>
                                    </div>
    
                                </label>
    
                                <input type="radio" hidden name="who_are_fundraisers_for" value="Someone Else"
                                    id="who_are_fundraisers_2">
                                <label id="lbl_who_are_fundraisers_2" for="who_are_fundraisers_2">
    
                                    <svg xmlns="http://www.w3.org/2000/svg" width="69" height="70" fill="none">
                                        <rect width="68" height="68" y="1" fill="#000" rx="34" />
                                        <path fill="#50C879"
                                            d="M37.789 30.164s-1.532 5.177-2.17 6.652l-1.904 4.781c-.304.673-.035 1.554.603 1.923.733.42 1.796.104 2.148-.664l5.44-11.46-.438-1.5-3.679.268ZM52.366 39.54v20.862h-2.452L46.5 43.823a.208.208 0 0 0-.2-.178.208.208 0 0 0-.2.178l-3.414 16.58h-2.452V39.54h12.132Z" />
                                        <path fill="#50C879"
                                            d="M51.088 60.97h1.93c.356-.008.612-.416.508-.772-.32-1.084-1.297-1.874-2.438-1.874-1.163 0-2.152.824-2.456 1.935a.558.558 0 0 0 .525.707c0 .005 1.93.005 1.93.005Zm-9.568 0h-1.93c-.356-.008-.612-.416-.508-.772.321-1.084 1.297-1.874 2.438-1.874 1.163 0 2.153.824 2.456 1.935a.558.558 0 0 1-.525.707c0 .005-1.93.005-1.93.005ZM50 30.642l4.209-.26 2.603 5.783s1.84 2.742 2.677 3.979c.816.833 1.024 1.137 1.32 2.252.325 1.228.173 1.9.017 2.195-.152.3-.977 1.068-1.484.6-.538-.5-.5-2.266-1.003-2.144-.26.065.07.59.1 1.11.03.521-.369.612-.65.469-.144-.074-.803-1.176-.803-1.176l-.282-1.827-6.565-9.211-.139-1.77ZM35.366 37.467l-.772 1.935.625 1.197 1.696 1.333 1.593-3.359-3.142-1.106Z" />
                                        <path fill="#50C879"
                                            d="M41.683 26.637c1.05-.278 2.885-.46 4.62-.46 1.736-.005 3.554.182 4.605.46 3.275.872 4.087 2.412 5.063 5.055l-3.593 1.388v7.932H40.23V33.08l-3.631-1.388c.976-2.643 1.809-4.183 5.085-5.055Z" />
                                        <path fill="#50C879"
                                            d="M46.282 24.836h-2.17v2.3c0 1.041.886 1.883 1.97 1.883h.4c1.089 0 1.97-.842 1.97-1.883v-2.3h-2.17Zm-5.398-3.076c-1.024 0-1.857-.898-1.857-1.996 0-1.098.833-1.996 1.857-1.996h10.622c1.024 0 1.857.898 1.857 1.996 0 1.098-.833 1.996-1.857 1.996H40.884Z" />
                                        <path fill="#50C879"
                                            d="M46.217 26.042c-3.028 0-6.291-2.351-6.291-7.515 0-4.135 2.404-8.6 6.291-8.6 3.888 0 6.292 4.461 6.292 8.6 0 5.164-3.263 7.515-6.292 7.515Z" />
                                        <path fill="#50C879"
                                            d="m50.86 17.608-.074-.1c-.013-.013-.022-.03-.039-.048-.022-.022-.043-.04-.07-.065-.026-.022-.051-.048-.082-.074-.03-.026-.06-.043-.091-.065a1.1 1.1 0 0 0-.104-.065c-.04-.022-.074-.04-.117-.06a.891.891 0 0 0-.13-.057c-.048-.018-.087-.035-.14-.052-.095-.026-.195-.057-.294-.07-.105-.021-.209-.021-.317-.026a2.511 2.511 0 0 0-.317.026c-.104.013-.204.044-.295.07l-.139.052a1.16 1.16 0 0 0-.13.056 1.485 1.485 0 0 1-.117.06l-.104.066-.091.065c-.026.022-.052.048-.074.065-.022.022-.043.04-.065.06-.017.023-.035.04-.048.057-.056.07-.087.113-.087.113a.308.308 0 0 0 .07.425.304.304 0 0 0 .277.04l.057-.018s.035-.013.091-.039a.41.41 0 0 0 .048-.022c.017-.004.034-.013.056-.021a.74.74 0 0 1 .139-.048l.074-.026c.026-.005.052-.013.082-.022a.502.502 0 0 1 .044-.013c.013-.004.03-.004.043-.009.03-.004.06-.012.091-.017.06-.009.13-.022.195-.022.065-.008.135-.004.2-.008.065.004.134 0 .2.008.065.005.13.018.195.022.03.005.06.013.09.017.014.005.031.005.044.01l.044.012c.026.009.056.013.082.022.026.009.052.017.074.026.026.009.048.013.07.022.021.008.038.013.056.017.017.004.034.013.052.017.017.009.039.018.056.026.07.035.113.052.113.052a.316.316 0 0 0 .412-.169.314.314 0 0 0-.03-.29Zm-8.951.464.112-.052c.018-.009.035-.022.057-.026.017-.005.034-.009.052-.018.017-.004.035-.013.056-.017.022-.009.044-.013.07-.022.026-.008.047-.017.073-.026.026-.009.053-.013.083-.021.013-.005.026-.01.043-.014.013-.004.03-.004.044-.008.03-.005.06-.013.09-.017.062-.01.131-.022.196-.022.065-.009.135-.009.2-.009.065.004.134 0 .2.009.064.004.13.017.194.021.03.005.061.013.092.018.013.004.03.004.043.009l.043.013c.026.008.057.012.083.021l.074.026c.047.013.095.03.138.048.022.009.04.017.057.022l.047.021c.057.026.092.04.092.04l.052.017a.305.305 0 0 0 .351-.465l-.087-.112c-.013-.018-.03-.035-.047-.057a.964.964 0 0 0-.065-.06 1.125 1.125 0 0 0-.165-.13 1.1 1.1 0 0 0-.104-.066 2.934 2.934 0 0 0-.118-.06.905.905 0 0 0-.13-.057c-.047-.017-.087-.035-.139-.052-.095-.026-.195-.056-.295-.07-.104-.021-.208-.021-.316-.025a2.531 2.531 0 0 0-.317.026c-.104.013-.204.043-.295.07-.048.016-.091.034-.139.051-.043.018-.087.035-.13.056a1.521 1.521 0 0 1-.117.061l-.105.065-.09.066c-.031.026-.057.047-.083.073-.026.022-.048.044-.07.065a.313.313 0 0 0-.03.581c.091.061.209.066.3.027ZM49.392 20.363c.53 0 .96-.445.96-.994 0-.549-.43-.994-.96-.994s-.958.445-.958.994c0 .549.429.994.959.994ZM43.006 20.363c.53 0 .959-.445.959-.994 0-.549-.43-.994-.96-.994-.529 0-.958.445-.958.994 0 .549.43.994.959.994ZM44.65 22.767c.621.368 2.647.368 3.268 0 .355-.213.72.112.572.433-.147.321-1.25 1.055-2.208 1.055-.959 0-2.048-.738-2.195-1.055-.152-.32.208-.642.563-.433ZM45.533 21.213a.315.315 0 0 1 .061-.017h1.375a.315.315 0 0 1 .061.017c.126.048.195.178.135.317-.057.139-.334.525-.881.525-.547 0-.825-.386-.88-.525-.066-.135.008-.265.13-.317Z" />
                                        <path fill="#50C879"
                                            d="M46.29 8.908h-.005c-8.448.043-6.717 9.693-6.717 9.693s.95 1.67.946 1.636c-.03-1.35.508-3.736.894-4.751a1.129 1.129 0 0 1 1.262-.712c.83.148 2.148.334 3.602.334h.035c1.453 0 2.772-.186 3.6-.334.539-.1 1.073.2 1.264.712.381 1.015.924 3.401.893 4.75 0 .036.946-1.635.946-1.635s1.727-9.65-6.72-9.693Z" />
                                        <path fill="#50C879"
                                            d="M53.006 18.601s1.73-9.65-6.717-9.693h-.009c-.13 0-.26.004-.386.009-.252.013-.494.03-.729.056h-.008c-.018.004-.03.004-.048.004-7.107.898-5.545 9.624-5.545 9.624s.95 1.67.946 1.636c-.03-1.35.507-3.736.893-4.751a1.129 1.129 0 0 1 1.263-.712c.829.148 2.148.334 3.601.334h.035c1.453 0 2.773-.186 3.601-.334.538-.1 1.072.2 1.263.712.382 1.015.924 3.401.894 4.75-.005.036.946-1.635.946-1.635ZM26.93 32.108l6.14 10.201s-.665 1.137-.17 2.13c.694.5 1.007-.984 1.276-1.024.516-.078 1.336 1.979 1.883 1.979 1.046.451 1.531-.946 1.549-1.77.395-1.437-2.33-2.946-2.33-2.946-.73-1.302-2.026-4.253-2.026-4.253-.526-1.496-2.092-5.987-2.092-5.987l-4.213-.109-.017 1.78ZM16.344 39.54v20.862h2.451l3.415-16.579a.208.208 0 0 1 .2-.178c.095 0 .182.074.2.178l3.414 16.58h2.451V39.54H16.344Z" />
                                        <path fill="#50C879"
                                            d="M17.622 60.97h-1.93c-.357-.008-.613-.416-.508-.772.32-1.084 1.297-1.874 2.438-1.874 1.163 0 2.152.824 2.456 1.935a.558.558 0 0 1-.525.707c0 .005-1.93.005-1.93.005Zm9.567 0h1.931c.356-.008.612-.416.508-.772-.321-1.084-1.297-1.874-2.439-1.874-1.162 0-2.152.824-2.455 1.935a.558.558 0 0 0 .525.707c0 .005 1.93.005 1.93.005ZM18.712 30.642l-4.209-.26-2.603 5.783s-1.84 2.742-2.677 3.979c-.816.833-1.024 1.137-1.32 2.252-.325 1.228-.173 1.9-.017 2.195.156.295.977 1.068 1.484.6.538-.5.5-2.266 1.003-2.144.26.065-.07.59-.1 1.11-.03.521.369.612.65.469.144-.074.803-1.176.803-1.176l.282-1.827 6.565-9.215.139-1.766Z" />
                                        <path fill="#50C879"
                                            d="M26.991 26.637c-1.05-.278-2.885-.46-4.62-.46-1.736-.005-3.554.182-4.604.46-3.276.872-4.088 2.412-5.064 5.055l3.593 1.388v7.932h12.149V33.08l3.632-1.388c-.981-2.643-1.814-4.183-5.086-5.055Z" />
                                        <path fill="#50C879"
                                            d="M22.389 24.836h2.17v2.3c0 1.041-.882 1.883-1.975 1.883h-.395c-1.089 0-1.974-.842-1.974-1.883v-2.3h2.174Zm-5.294-3.076c-1.024 0-1.857-.898-1.857-1.996 0-1.098.833-1.996 1.857-1.996h10.622c1.024 0 1.857.898 1.857 1.996 0 1.098-.833 1.996-1.857 1.996H17.095Z" />
                                        <path fill="#50C879"
                                            d="M22.425 26.042c-3.029 0-6.296-2.351-6.296-7.515 0-4.135 2.404-8.6 6.296-8.6 3.892 0 6.296 4.461 6.296 8.6 0 5.164-3.268 7.515-6.296 7.515Z" />
                                        <path fill="#50C879"
                                            d="m27.072 17.608-.074-.1c-.013-.013-.021-.03-.039-.048-.021-.022-.043-.04-.07-.065-.025-.022-.051-.048-.082-.074-.03-.026-.06-.043-.095-.065-.035-.022-.065-.043-.104-.065-.04-.022-.074-.04-.117-.06a1.167 1.167 0 0 0-.13-.057c-.048-.018-.087-.035-.14-.052-.095-.026-.195-.057-.299-.07-.104-.021-.208-.021-.317-.026-.104.005-.212.009-.316.026-.104.013-.204.044-.3.07-.047.017-.095.034-.139.052a1.663 1.663 0 0 0-.247.117l-.104.065-.095.065c-.026.022-.052.048-.074.065-.022.022-.044.04-.065.06-.018.023-.035.04-.048.057-.056.07-.087.113-.087.113a.308.308 0 0 0 .07.425.304.304 0 0 0 .277.04l.057-.018s.035-.013.095-.039a.41.41 0 0 0 .048-.022c.017-.004.035-.013.056-.021a.736.736 0 0 1 .14-.048l.073-.026c.026-.005.052-.013.082-.022a.502.502 0 0 1 .044-.013c.013-.004.03-.004.043-.009.03-.004.06-.012.096-.017.06-.009.13-.022.195-.022.065-.008.134-.004.2-.008.065.004.134 0 .2.008.064.005.13.018.194.022.03.005.061.013.096.017.013.005.03.005.043.01l.044.012c.026.009.056.013.082.022.026.009.052.017.074.026.026.009.048.013.07.022.02.008.038.013.056.017.017.004.034.013.052.017.017.009.039.018.056.026.07.035.113.052.113.052a.316.316 0 0 0 .412-.169.301.301 0 0 0-.026-.29Zm-8.951.464.113-.052c.017-.009.034-.022.056-.026a.241.241 0 0 0 .052-.018c.018-.004.035-.013.056-.017.022-.009.044-.013.07-.022.026-.008.048-.017.074-.026.026-.009.052-.013.082-.021.013-.005.026-.01.044-.014.012-.004.03-.004.043-.008.03-.005.06-.013.095-.017.061-.01.13-.022.196-.022.065-.009.134-.009.2-.009.064.004.134 0 .199.009.065.004.13.017.195.021.03.005.06.013.096.018.012.004.03.004.043.009l.043.013c.026.008.057.012.083.021l.073.026c.048.013.1.03.14.048.021.009.038.017.056.022l.047.021c.057.026.096.04.096.04l.052.017a.305.305 0 0 0 .352-.465l-.087-.112c-.013-.018-.03-.035-.048-.057a.937.937 0 0 0-.065-.06 1.105 1.105 0 0 0-.074-.065.602.602 0 0 0-.095-.066 1.076 1.076 0 0 0-.105-.065c-.038-.021-.073-.039-.117-.06a.912.912 0 0 0-.13-.057c-.047-.017-.087-.035-.139-.052-.1-.026-.195-.056-.295-.07-.104-.021-.208-.021-.316-.025a2.532 2.532 0 0 0-.317.026c-.104.013-.204.043-.295.07a4.751 4.751 0 0 0-.14.051c-.043.018-.086.035-.13.056a1.521 1.521 0 0 1-.116.061l-.104.065-.096.066c-.03.026-.056.047-.082.073a1.005 1.005 0 0 0-.07.065.31.31 0 0 0 .265.607ZM25.596 20.363c.53 0 .959-.445.959-.994 0-.549-.43-.994-.96-.994-.529 0-.958.445-.958.994 0 .549.429.994.959.994ZM19.209 20.363c.53 0 .959-.445.959-.994 0-.549-.43-.994-.96-.994-.529 0-.958.445-.958.994 0 .549.43.994.959.994ZM20.852 22.767c.62.368 2.647.368 3.267 0 .356-.213.72.112.573.433-.147.321-1.25 1.055-2.208 1.055-.96 0-2.048-.738-2.196-1.055-.147-.32.208-.642.564-.433ZM21.745 21.213a.315.315 0 0 1 .06-.017h1.376a.315.315 0 0 1 .06.017c.127.048.196.178.135.317-.056.139-.334.525-.88.525-.551 0-.825-.386-.881-.525-.065-.135.004-.265.13-.317Z" />
                                        <path fill="#50C879"
                                            d="M22.5 8.908c-.004 0-.004 0 0 0h-.004c-8.448.043-6.717 9.693-6.717 9.693s.95 1.67.946 1.636c-.03-1.35.508-3.736.894-4.751a1.129 1.129 0 0 1 1.262-.712c.83.148 2.148.334 3.602.334h.034c1.454 0 2.773-.186 3.602-.334.538-.1 1.072.2 1.262.712.382 1.015.925 3.401.894 4.75 0 .036.946-1.635.946-1.635s1.723-9.65-6.72-9.693Z" />
                                        <path fill="#50C879"
                                            d="M29.212 18.601s1.731-9.65-6.716-9.693h-.01c-.13 0-.26.004-.385.009-.252.013-.495.03-.73.056h-.008c-.009.004-.026.004-.043.009-7.107.893-5.546 9.62-5.546 9.62s.95 1.67.946 1.635c-.03-1.35.508-3.736.894-4.751a1.129 1.129 0 0 1 1.263-.712c.829.148 2.148.334 3.601.334h.035c1.453 0 2.772-.186 3.601-.334.538-.1 1.072.2 1.263.712.382 1.015.924 3.401.894 4.75-.005.036.941-1.635.941-1.635ZM35.784 44.656a.527.527 0 0 0-.217-.047c-.017 0-.03.004-.047.008l.021-.043a.553.553 0 0 0-.238-.72.487.487 0 0 0-.222-.052c-.03 0-.06.008-.09.013a.552.552 0 0 0-.23-.699.497.497 0 0 0-.235-.06.498.498 0 0 0-.308.112.552.552 0 0 0-.287-.395.486.486 0 0 0-.23-.056c-.199 0-.377.117-.464.304l-.399.85a.566.566 0 0 0 .252.742.492.492 0 0 0 .234.056.5.5 0 0 0 .226-.06c.004.043 0 .086.013.125a.53.53 0 0 0 .251.317.482.482 0 0 0 .482-.009c.026.17.117.33.273.408.07.035.143.052.222.052.07 0 .134-.017.19-.047.035.165.13.312.283.386.069.03.138.048.216.048.204 0 .391-.126.474-.322l.078-.182a.552.552 0 0 0-.248-.729Z" />
                                        <path fill="#50C879"
                                            d="M35.88 44.622c.234-.773-.634-.96-.634-.96.122-.438-.572-.94-1.002-.69-.642-.641-1.093-.056-1.154.352 0 0 .32-.49.655-.334.226.104.221.321.152.53-.109.325-.2.655-.2.655s.243-.412.451-.677c.07-.091.291-.273.526-.143.234.126.238.416.203.52-.112.356-.403.834-.403.834s.217-.222.4-.43c.142-.165.264-.27.48-.17.235.11.222.374.153.508-.144.287-.33.63-.33.63s.338-.517.69-.226c.221.186.026.642.052.616.625-.633-.04-1.015-.04-1.015Z" />
                                    </svg>
                                    <div>
                                        <span>Someone Else</span>
                                        <p>You have been given permission to raise funds on behalf of a<br> beneficiary and
                                            can provide documentation to confirm it.</p>
                                    </div>
                                </label>
    
                                <input type="radio" hidden name="who_are_fundraisers_for" value="Third Party Organization"
                                    id="who_are_fundraisers_3">
                                <label id="lbl_who_are_fundraisers_3" for="who_are_fundraisers_3"
                                    style=" width: 1px; height: 1px; overflow: hidden; margin: 0; padding: 0; position: absolute; left: -9999px; opacity: 0; ">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="69" height="69" fill="none">
                                        <rect width="68" height="68" fill="#000" rx="34" />
                                        <path fill="#50C879"
                                            d="M33.662 5.557c-.282 0-.563.005-.848.02v-.004c-2.267.117-4.524.585-6.513 1.392-.714 1.18-.848 2.257-.39 3.834.308 1.06.932 2.322 1.9 3.826 1.174-.817 3.141-1.243 5.143-1.272 2.17-.03 4.377.393 5.635 1.283.852-1.446 1.414-2.68 1.703-3.735.5-1.82.302-3.06-.568-4.439l.057-.034c-1.634-.52-3.436-.804-5.272-.851a22.887 22.887 0 0 0-.847-.02Zm8.969 2.135c.253 1.197.21 2.475-.155 3.811-.604 2.2-1.977 4.603-4.118 7.588l-3.91 5.76-9.305 13.828-.038-.027-8.132 11.974 2.97-.14-2.05 5.798 5.513-3.183-3.606 7.925 4.386-2.76.847 4.527 6.331-13.332-.049-.023 7.864-16.493.523-1.09 5.699-11.92c2.823-5.945.975-9.996-2.77-12.243Zm-19.168.802c-3.71 2.6-5.42 6.883-2.248 12.712l5.794 10.65 5.173-7.687-4.602-5.722c-.323-.404-.55-.786-.689-1.143-1.59-2.227-2.64-4.111-3.152-5.873a7.498 7.498 0 0 1-.276-2.937ZM40.75 34.91l-5.643 11.834 8.67 15.978.587-4.379 4.59.897-3.084-5.737 7.13 3-3.955-6.951 2.865-.693L40.75 34.91Z" />
                                    </svg>
    
                                    <div>
                                        <span>Third Party Organization</span>
                                        <p>Dedicated to organizations that are working with an individual to raise funds on
                                            their behalf<br> and have received documented permission to start a fundraiser.
                                        </p>
                                    </div>
                                </label>

                                <style>
                                    .normal_texts {
                                        font-size: 19px;
                                        line-height: 1.6;
                                        color: #444;
                                        display: block;
                                    }

                                    .reminder-wrapper {
                                        margin-top: 15px;
                                        margin-bottom: 15px;
                                    }

                                    /* Tablet */
                                    @media (max-width: 768px) {
                                        .normal_texts {
                                            font-size: 12px;
                                            line-height: 1.5;
                                        }

                                        .reminder-wrapper {
                                            margin-top: 10px;
                                            margin-bottom: 10px;
                                            padding-right: 10px;
                                        }
                                    }

                                    /* Mobile */
                                    @media (max-width: 480px) {
                                        .normal_texts {
                                            font-size: 11px;
                                            line-height: 1.4;
                                        }
                                    }
                                </style>

                                <div class="row mt-3 mb-3 reminder-wrapper">
                                    <div class="col-xxl-12">
                                        <span class="normal_texts"><?php echo $row['content_three_2']; ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="last_next_button_wrapper sign_in_button_wrapper_flex_css">
                            <a href="#Step_1_section" class="step_3_next step_buttons_back back" data-c_step="3">Back</a>
                            <a href="#Step_2_section" class="back_to_step_1_from_2 step_buttons next" data-c_step="3">Next</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <section class="donee_section" id="Step_2_section">
        <div class="donee_section_wrapper">
            <div class="donee_left_column">
                <div class="donee_logo_wrapper">
                    <a href="index.php"><img src="assets/images/logo.png" alt=""></a>
                </div>
                <div class="text_content_wrapper">
                    <h3><?php echo $row['heading_three']; ?></h3>
                    <p><?php echo html_entity_decode($row['content_three']); ?></p>
                </div>
                <div class="vector_image_wrapper">
                    <?php
                    if ($row['image_three']) {
                        ?>
                        <img src="portal/<?php echo $row['image_three']; ?>" alt="">
                        <?php
                    } else {
                        ?>
                        <img src="https://placehold.co/400x400">
                        <?php
                    }
                    ?>

                </div>
            </div>
            <div class="donee_right_column">
                <div class="donee_right_column_wrapper">
                    <div class="sign_in_button_wrapper sign_in_button_wrapper_flex_css">
                        <span>3 of 10</span>

                        <?php if (!isset($_SESSION['user'])) { ?>
                            <!--<a href="#" class="sign_in_modal_open_btn_donee">sign in</a>-->
                        <?php } ?>

                    </div>
                    <div class="fundraising">
                        <h1 class="fundraising"><?php echo $row['heading_two_2']; ?></h1>
                        <p><?php echo $row['content_two_2']; ?> </p>
                    </div>

                    <div class="how_much_would_like_fields_wrapper"
                        style="display: flex;flex-direction: column;justify-content: center;">
                        <div class="how_much_would_like_field_wrapper" id="Total_bill_amount_wrapper"
                            style="display:none;">
                            <svg width="26" height="45" viewBox="0 0 26 45" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12.998 0.98468C13.9903 0.98468 14.7929 1.74333 14.7929 2.67514V7.75204H16.5988C21.5658 7.75204 25.5652 11.5315 25.5652 16.2071C25.5652 17.1417 24.7598 17.9003 23.7703 17.9003C22.7807 17.9003 21.9753 17.1417 21.9753 16.2071C21.9753 13.3924 19.5785 11.133 16.5988 11.133H8.49285C6.02724 11.133 4.02343 13.0213 4.02343 15.3385C4.02343 16.8503 4.38351 17.6255 4.79032 18.0872C5.22187 18.582 5.90905 18.9696 7.06076 19.3379L20.0815 23.406C21.4778 23.8486 22.9209 24.4945 23.9819 25.7122C25.0704 26.9601 25.5652 28.5819 25.5652 30.6104C25.5652 34.7995 21.9478 38.1969 17.5032 38.1969H14.7929V43.2738C14.7929 44.2084 13.9903 44.9643 12.998 44.9643C12.0085 44.9643 11.2031 44.2056 11.2031 43.2738V38.1969H9.39718C4.43024 38.1969 0.433594 34.4174 0.433594 29.7391C0.433594 28.8045 1.23622 28.0486 2.22851 28.0486C3.21805 28.0486 4.02343 28.8073 4.02343 29.7391C4.02343 32.5538 6.42031 34.816 9.39718 34.816H17.5059C19.9715 34.816 21.9753 32.9276 21.9753 30.6104C21.9753 29.0986 21.6125 28.3235 21.2057 27.8617C20.7769 27.3669 20.0897 26.9794 18.9352 26.611L5.9173 22.5429C4.52095 22.1004 3.07787 21.4544 2.01411 20.2367C0.928365 18.9888 0.433594 17.3671 0.433594 15.3385C0.433594 11.1467 4.05091 7.75204 8.49285 7.75204H11.2031V2.67514C11.2031 1.74058 12.0085 0.98468 12.998 0.98468Z"
                                    fill="black" />
                            </svg>
                            <input type="number" name="Total_bill_amount" placeholder="Total bill amount"
                                id="Total_bill_amount">
                            <span>USD</span>
                        </div>
                        <div class="main_amount_wrapper">
                            <h3 class="main_bill_type_text"></h3>
                        </div>
                        <div>
                            <p>* Select if you have multiple bills under the same category (Medical, Living, Memorial, or School)</p>
                            <button type="button" id="add-bill"
                               class="btn btn-add-bill step_3_next step_buttons_back back">Add Bill</button>

                            <div class="wrap" style="display: none;" id="sub_category_3rd_page">
                               <div class="category-row" role="tablist" aria-label="Fundraiser categories">
                                   <?php $clone_cb_id = 0; ?>

                                    <div class="clone-category-container" data-key="medical">
                                       <div class="clone-circle" tabindex="0">
                                             <!--no name, this is just UI; or use name="clone_category" -->
                                           <input type="checkbox" value="medical" class="clone-circle-checkbox" />
                                           <svg class="checkmark" viewBox="0 0 24 24">
                                               <path d="M20 6L9 17L4 12" />
                                           </svg>
                                       </div>
                                       <div class="clone-pill" tabindex="0">Medical</div>
                                       <div class="clone-options-card" role="region" aria-hidden="true">
                                           <ul class="clone-options-list">
                                               <?php 
                                                $QS = $conn->prepare("SELECT name FROM `medical_categories` ORDER BY permanent_order ASC");
                                                $QS->execute();
                                                $result = $QS->get_result();
                                                while ($rowsss = $result->fetch_assoc()) {
                                                    $expense = htmlspecialchars($rowsss['name']);
                                                    $id = 'cbclone-medical-' . $clone_cb_id;
                                                    echo "<div class='custom-checkbox-wrapper'>
                                                            <input type='checkbox' name='clone-medical[]' value='$expense' id='$id' class='category-checkbox'>
                                                            <label for='$id' class='check-box'></label>
                                                            <label for='$id'>$expense</label>
                                                        </div>";
                                                    $clone_cb_id++;
                                                }
                                               ?>
                                            </ul>
                                        </div>
                                   </div>

                                    <!--living -->
                                    <div class="clone-category-container" data-key="living">
                                       <div class="clone-circle" tabindex="0">
                                           <input type="checkbox" value="living" class="clone-circle-checkbox" />
                                           <svg class="checkmark" viewBox="0 0 24 24">
                                               <path d="M20 6L9 17L4 12" />
                                           </svg>
                                       </div>
                                       <div class="clone-pill" tabindex="0">Living Expenses</div>
                                       <div class="clone-options-card" role="region" aria-hidden="true">
                                           <ul class="clone-options-list">
                                        <?php
                                           $QS = $conn->prepare("SELECT name FROM `living_expanses_categories` ORDER BY permanent_order ASC");
                                                $QS->execute();
                                                $result = $QS->get_result();
                                                while ($rowsss = $result->fetch_assoc()) {
                                                    $expense = htmlspecialchars($rowsss['name']);
                                                    $id = 'cbclone-living-' . $clone_cb_id;
                                                    echo "<div class='custom-checkbox-wrapper'>
                                                        <input type='checkbox' name='clone-living[]' value='$expense' id='$id'>
                                                        <label for='$id' class='check-box'></label>
                                                        <label for='$id'>$expense</label>
                                                      </div>";
                                                    $clone_cb_id++;
                                                }
                                                ?>
                                            </ul>
                                        </div>
                                    </div>

                                    <!--memorial -->
                                    <div class="clone-category-container" data-key="memorial">
                                        <div class="clone-circle" tabindex="0">
                                            <input type="checkbox" value="memorial" class="clone-circle-checkbox" />
                                            <svg class="checkmark" viewBox="0 0 24 24">
                                                <path d="M20 6L9 17L4 12" />
                                            </svg>
                                        </div>
                                        <div class="clone-pill" tabindex="0">Memorial</div>
                                        <div class="clone-options-card" role="region" aria-hidden="true">
                                            <ul class="clone-options-list">
                                                <?php
                                                $QS = $conn->prepare("SELECT name FROM `memorial_categories` ORDER BY permanent_order ASC");
                                                $QS->execute();
                                                $result = $QS->get_result();
                                                while ($rowsss = $result->fetch_assoc()) {
                                                    $expense = htmlspecialchars($rowsss['name']);
                                                    $id = 'cbclone-memorial-' . $clone_cb_id;
                                                    echo "<div class='custom-checkbox-wrapper'>
                                                        <input type='checkbox' name='clone-memorial[]' value='$expense' id='$id'>
                                                        <label for='$id' class='check-box'></label>
                                                        <label for='$id'>$expense</label>
                                                      </div>";
                                                    $clone_cb_id++;
                                                }
                                                ?>
                                            </ul>
                                        </div>
                                    </div>

                                     <!--school -->
                                    <div class="clone-category-container" data-key="school">
                                        <div class="clone-circle" tabindex="0">
                                            <input type="checkbox" value="school" class="clone-circle-checkbox" />
                                            <svg class="checkmark" viewBox="0 0 24 24">
                                                <path d="M20 6L9 17L4 12" />
                                            </svg>
                                        </div>
                                        <div class="clone-pill" tabindex="0">School</div>
                                        <div class="clone-options-card" role="region" aria-hidden="true">
                                            <ul class="clone-options-list">
                                                <?php
                                                $QS = $conn->prepare("SELECT name FROM `school_categories` ORDER BY permanent_order ASC");
                                                $QS->execute();
                                                $result = $QS->get_result();
                                                while ($rowsss = $result->fetch_assoc()) {
                                                    $expense = htmlspecialchars($rowsss['name']);
                                                    $id = 'cbclone-school-' . $clone_cb_id;
                                                    echo "<div class='custom-checkbox-wrapper'>
                                                        <input type='checkbox' name='clone-school[]' value='$expense' id='$id'>
                                                        <label for='$id' class='check-box'></label>
                                                        <label for='$id'>$expense</label>
                                                      </div>";
                                                    $clone_cb_id++;
                                                }
                                                ?>
                                            </ul>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <script>
                            
                            $("#add-bill").on('click', function(){
                                $('#sub_category_3rd_page').show();
                            });
                            
                            function formatNumber(input) {
                                // Allow digits and dots only
                                let value = input.value.replace(/[^0-9.]/g, '');

                                // If user typed multiple dots, keep only the first
                                const parts = value.split('.');
                                if (parts.length > 2) {
                                    value = parts[0] + '.' + parts.slice(1).join('');
                                }

                                if (value) {
                                    let [intPart, decPart] = value.split('.');

                                    // Format integer part with commas
                                    if (intPart) {
                                        intPart = Number(intPart).toLocaleString();
                                    }

                                    // Rebuild full value
                                    value = decPart !== undefined ? `${intPart}.${decPart}` : intPart;
                                }

                                input.value = value;
                            }

                            $("#add-bill").on('click', function () {
                                $(".clone-circle-checkbox").prop("checked", false);
                                $(".clone-options-card input[type=checkbox]").prop("checked", false);
                                // $(".clone-options-card").attr("aria-hidden", "true").hide();
                                $('#sub_category_3rd_page').show();
                            });

                            function storeCurrentBillAmounts() {
                                let billAmounts = {};

                                $(".single_amount_wrapper").each(function () {
                                    let uniqueId = $(this).find(".target_amount").data("id");

                                    billAmounts[uniqueId] = {
                                        amount: $(this).find(".target_amount").val(),
                                        start: $(this).find(".start").val() || '',
                                        end: $(this).find(".end").val() || ''
                                    };
                                });

                                localStorage.setItem("billAmounts", JSON.stringify(billAmounts));
                            }


                            $(document).on("change", ".clone-options-card input[type=checkbox]", function () {

                                storeCurrentBillAmounts();
                                let storedItems = localStorage.getItem("selectedItems");
                                storedItems = storedItems ? JSON.parse(storedItems) : [];

                                $(".clone-options-card input[type=checkbox]:checked").each(function(){
                                    storedItems.push($(this).val()); // allow same value multiple times
                                });

                                localStorage.setItem("selectedItems", JSON.stringify(storedItems));

                                generatePriceElems();

                                let savedBillData = localStorage.getItem('billData');
                    
                                if (savedBillData) {
                                    let billData = JSON.parse(savedBillData);
                                    
                                    billData.forEach(function(bill) {
                                        $('.target_amount[data-name="' + bill.name + '"]').val(bill.amount);
                                    });
                                }

                                $('#sub_category_3rd_page').hide();
                            });

                            $(".clone-pill").on("click", function(){
                                let card = $(this).siblings(".clone-options-card");
                                $(".clone-options-card").hide().attr("aria-hidden","true");
                                card.toggle().attr("aria-hidden","false");
                            });


                        </script>
                    </div>
                    
                    <div class="last_next_button_wrapper sign_in_button_wrapper_flex_css">
                        <a href="#Step_3_section" class="step_2_next step_buttons_back back" data-c_step="2">Back</a>
                        <a href="#Step_4_section" class="back_to_step_2_from_3 step_buttons next"
                            data-c_step="2">Next</a>
                    </div>
                    
                    <!--<div class="last_next_button_wrapper sign_in_button_wrapper_flex_css">-->
                    <!--    <a href="#Step_3_section" class="step_3_next step_buttons_back back" data-c_step="2">Back</a>-->
                    <!--    <a href="#Step_4_section" class="back_to_step_3_from_2 step_buttons show_modal_for_sign_up_login" id="show_modal_for_sign_up_login">Next</a>-->
                    <!--</div>-->
                </div>
            </div>
        </div>
    </section>
    
    <section class="donee_section" id="Step_4_section">
        <div class="donee_section_wrapper">
            <div class="donee_left_column">
                <div class="donee_logo_wrapper">
                    <a href="index.php"><img src="assets/images/logo.png" alt=""></a>
                </div>
                <div class="text_content_wrapper">
                    <h3><?php echo $row['heading_four']; ?></h3>
                    <p><?php echo html_entity_decode($row['content_four']); ?></p>
                </div>
                <div class="vector_image_wrapper">
                    <?php
                    if ($row['image_four']) {
                        ?>
                        <img src="portal/<?php echo $row['image_four']; ?>" alt="">
                        <?php
                    } else {
                        ?>
                        <img src="https://placehold.co/400x400">
                        <?php
                    }
                    ?>

                </div>
            </div>
            <div class="donee_right_column">
                <div class="donee_right_column_wrapper">
                    <div class="sign_in_button_wrapper sign_in_button_wrapper_flex_css">
                        <span>4 of 10</span>
                    </div>
                    <div class="donee_logo_wrapper_heading">
                        <h1 class="donee_logo_wrapper_heading"><?php echo $row['heading_four_2']; ?></h1>
                        <p><?php echo $row['content_four_2']; ?></p>
                    </div>
                    <div class="drag_upload_photot_wrapper">

                        <style>
                            #crop_btn {
                                background-color: #0F3DDE;
                                /* Change to desired color */
                                color: white;
                                /* Button text color */
                                padding: 10px 20px;
                                /* Padding around the text */
                                border: none;
                                /* Remove default border */
                                border-radius: 20px;
                                /* Rounded corners */
                                font-size: 16px;
                                /* Adjust font size */
                                cursor: pointer;
                                /* Pointer on hover */
                                transition: background-color 0.3s;
                                /* Smooth transition for hover effect */
                            }

                            #crop_btn:hover {
                                background-color: #0b2a80;
                                /* Darker shade for hover effect */
                            }

                            .youtube_video_link_wrapper {
                                margin-bottom: 10px;

                            }

                            #gallery .col {
                                margin-top: 0 !important;
                            }

                            .donee_logo_wrapper_heading {
                                max-width: 85%;
                                width: 100%;
                                font-size: 32px;
                                line-height: 1.3;
                            }

                            /* Large Laptops (15-17 inch) */
                            @media (max-width: 1440px) {
                                .donee_logo_wrapper_heading {
                                    font-size: 30px;
                                }
                            }

                            /* Small Laptops (13-14 inch) */
                            @media (max-width: 1280px) {
                                .donee_logo_wrapper_heading {
                                    font-size: 28px;
                                }
                            }

                            /* Tablet */
                            @media (max-width: 992px) {
                                .donee_logo_wrapper_heading {
                                    font-size: 26px;
                                }
                            }

                            /* Mobile */
                            @media (max-width: 576px) {
                                .donee_logo_wrapper_heading {
                                    font-size: 20px;
                                }
                            }
                        </style>

                        <!--<div class="d-flex align-items-center gap-2 mb-3">-->
                        <!--  <button id="btnAdd" type="button" class="btn btn-primary">-->
                        <!--    <i class="bi bi-images me-1"></i>Upload photo(s)-->
                        <!--  </button>-->

                        <!--  <h2 class="mx-2">OR</h2>-->

                        <!--  <button id="btnAvatar" type="button" class="btn btn-primary">-->
                        <!--    <i class="bi bi-person-circle me-1"></i>Choose an Avatar-->
                        <!--  </button>-->
                        <!--   <button id="btnUploadAll" type="button" class="btn btn-success">-->
                        <!--    <i class="bi bi-cloud-upload me-1"></i>Upload all-->
                        <!--  </button>-->
                        <!--</div>-->

                        <div class="d-flex align-items-center gap-2 mb-3">
                            <button id="btnAdd" type="button" class="btn btn-primary">
                                <i class="bi bi-images me-1"></i>Upload photo(s)
                            </button>

                            <h2 class="mx-2 mb-0">OR</h2>

                            <!-- Avatar dropdown -->
                            <div class="dropdown">
                                <button id="btnAvatar" type="button" class="btn btn-primary dropdown-toggle"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-person-circle me-1"></i>Choose an Avatar
                                </button>
                                <?php
                                $stmt = $conn->prepare("SELECT id, file_path, name FROM user_avatars ORDER BY sort_order, id");
                                $stmt->execute();
                                $result = $stmt->get_result();
                                ?>

                                <?php if ($result->num_rows > 0): ?>
                                    <style>
                                        .avatar-grid {
                                            display: grid;
                                            grid-template-columns: repeat(auto-fill, minmax(72px, 1fr));
                                            gap: 8px;
                                        }

                                        .avatar-cell {
                                            border: 2px solid transparent;
                                            border-radius: 10px;
                                            padding: 4px;
                                            background: #fff;
                                            cursor: pointer;
                                            transition: .15s;
                                        }

                                        .avatar-cell:hover {
                                            box-shadow: 0 2px 8px rgba(0, 0, 0, .08)
                                        }

                                        .avatar-cell.selected {
                                            border-color: #0d6efd;
                                            background: #eef5ff;
                                        }

                                        .avatar-cell img {
                                            width: 100%;
                                            aspect-ratio: 1/1;
                                            object-fit: cover;
                                            border-radius: 8px;
                                        }

                                        .avatar-dropdown-menu {
                                            max-height: 260px;
                                            overflow: auto;
                                        }
                                    </style>

                                    <div class="dropdown-menu p-3 avatar-dropdown-menu" aria-labelledby="btnAvatar">
                                        <div class="avatar-grid" id="avatarGrid">
                                            <?php while ($ava = $result->fetch_assoc()):
                                                $publicUrl = '../portal/' . ltrim($ava['file_path'], '/');
                                                $publicUrlEsc = htmlspecialchars($publicUrl, ENT_QUOTES, 'UTF-8');
                                                $avatarId = (int) $ava['id'];
                                                ?>
                                                <div class="avatar-cell" data-id="<?= $avatarId ?>"
                                                    data-src="<?= $publicUrlEsc ?>">
                                                    <img src="<?= $publicUrlEsc ?>" alt="">
                                                </div>
                                            <?php endwhile; ?>
                                        </div>
                                    </div>
                                <?php endif;
                                $stmt->close(); ?>
                            </div>

                            <button id="btnUploadAll" type="button" class="btn btn-success">
                                <i class="bi bi-cloud-upload me-1"></i>Upload all
                            </button>
                        </div>

                        <input id="filePicker" type="file" accept="image/*" multiple
                            style="position:absolute;left:-9999px;width:0;height:0;opacity:0;" aria-hidden="true">

                        <div id="gallery" class="row row-cols-2 row-cols-md-4 g-3 w-100 justify-content-center mt-0">
                        </div>

                        <!-- Editor Modal -->
                        <div class="modal fade" id="editorModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">
                                            <i class="bi bi-crop"></i> Edit image
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-0">
                                        <div class="ratio ratio-16x9 bg-light">
                                            <img id="editImg" alt="" class="w-100 h-100" style="object-fit:contain;" />
                                        </div>
                                    </div>
                                    <div class="modal-footer d-flex flex-wrap gap-2">
                                        <div class="btn-group me-auto" role="group">
                                            <button class="btn btn-outline-secondary" data-act="rotate-90"><i
                                                    class="bi bi-arrow-counterclockwise"></i> 90°</button>
                                            <button class="btn btn-outline-secondary" data-act="rotate+90"><i
                                                    class="bi bi-arrow-clockwise"></i> 90°</button>
                                            <button class="btn btn-outline-secondary" data-act="zoom-in"><i
                                                    class="bi bi-zoom-in"></i></button>
                                            <button class="btn btn-outline-secondary" data-act="zoom-out"><i
                                                    class="bi bi-zoom-out"></i></button>
                                            <button class="btn btn-outline-secondary" data-act="toggle-drag">
                                                <i class="bi bi-arrows-move"></i>
                                            </button>
                                            <button class="btn btn-outline-secondary" data-act="reset"><i
                                                    class="bi bi-arrow-repeat"></i> Reset</button>
                                        </div>
                                        <button class="btn btn-secondary" data-act="cancel"
                                            data-bs-dismiss="modal">Cancel</button>
                                        <button class="btn btn-primary" data-act="save"><i class="bi bi-check2"></i>
                                            Save</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
                            rel="stylesheet">
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
                        <link rel="stylesheet"
                            href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" />
                        <style>
                            /* Cropper plays nicer when the container has height; ratio helper above handles it */
                            .card-img-top {
                                object-fit: cover;
                                height: 160px;
                            }

                            .modal-body .ratio {
                                max-height: 70vh;
                            }

                            #editorModal .modal-dialog.modal-xl.modal-dialog-centered,
                            .modal-body .ratio {
                                min-height: 80vh;
                            }

                            .ratio::before {
                                padding: 0;
                            }

                            /* .cropper-container{ position: absolute; top: 0; } */
                        </style>
                        <div class="drag_upload_photo_divider">Optional</div>
                        <div class="youtube_video_link_wrapper">
                            <svg width="34" height="34" viewBox="0 0 34 34" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M22.7648 17.1003L25.667 20.0004L31.4674 14.2001C33.006 12.6615 33.8704 10.5747 33.8704 8.39875C33.8704 6.22282 33.006 4.13601 31.4674 2.5974C30.7055 1.83555 29.8011 1.23122 28.8057 0.818917C27.8103 0.406609 26.7434 0.194397 25.666 0.194397C23.4901 0.194397 21.4033 1.05878 19.8646 2.5974L14.0643 8.39773L16.9645 11.2999L22.7648 5.49756C23.5343 4.72812 24.5778 4.29585 25.666 4.29585C26.7542 4.29585 27.7977 4.72812 28.5672 5.49756C29.3366 6.26701 29.7689 7.3106 29.7689 8.39875C29.7689 9.48691 29.3366 10.5305 28.5672 11.2999L22.7648 17.1003ZM16.9645 22.9027L19.8646 25.8028L14.0643 31.6032C12.5257 33.1418 10.4389 34.0062 8.26295 34.0062C6.08702 34.0062 4.00021 33.1418 2.46159 31.6032C0.922979 30.0645 0.0585938 27.9777 0.0585938 25.8018C0.0585938 23.6259 0.922979 21.5391 2.46159 20.0004L8.26193 14.2001L11.1641 17.1003L5.36176 22.9027C4.59259 23.6721 4.16058 24.7156 4.16077 25.8036C4.16097 26.8915 4.59334 27.9348 5.36279 28.704C6.13223 29.4732 7.17571 29.9052 8.26368 29.905C9.35164 29.9048 10.395 29.4724 11.1641 28.703L16.9645 22.9027Z"
                                    fill="#0F3DDE" />
                            </svg>
                            <input type="text" name="youtube_vide_link" id="youtube_vide_link"
                                placeholder="Add a YouTube link">
                        </div>
                    </div>

                    <div class="last_next_button_wrapper sign_in_button_wrapper_flex_css">
                        <a href="#Step_2_section" class="step_2_next step_buttons_back back" data-c_step="4">Back</a>
                        <div class="next_button_wrapper">
                            <a href="#Step_5_section" class="skip_step_four_link Skip_step_to_next d-none"
                                data-c_step="4">Skip For Now</a>
                            <a href="#Step_5_section" class="back_to_step_3_from_4 step_buttons next"
                                data-c_step="4">Next</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="donee_section" id="Step_5_section">
        <div class="donee_section_wrapper">
            <div class="donee_left_column">
                <div class="donee_logo_wrapper">
                    <a href="index.php"><img src="assets/images/logo.png" alt=""></a>
                </div>
                <div class="text_content_wrapper">
                    <h3><?php echo $row['heading_five']; ?></h3>
                    <p><?php echo html_entity_decode($row['content_five']); ?></p>
                </div>
                <div class="vector_image_wrapper">
                    <?php
                    if ($row['image_five']) {
                        ?>
                        <img src="portal/<?php echo $row['image_five']; ?>" alt="">
                        <?php
                    } else {
                        ?>
                        <img src="https://placehold.co/400x400">
                        <?php
                    }
                    ?>

                </div>
            </div>
            <div class="donee_right_column">
                <div class="donee_right_column_wrapper">
                    <div class="sign_in_button_wrapper sign_in_button_wrapper_flex_css">
                        <span>5 of 10</span>
                        <!-- <a href="#">Sign Up</a> -->
                    </div>
                    <?php if ($row['heading_five_2'] || $row['content_five_2']) { ?>
                        <div class="fundraising">
                            <?php if ($row['heading_five_2']) { ?>
                                <h1 class="fundraising"><?php echo $row['heading_five_2']; ?></h1>
                            <?php } ?>
                            <?php if ($row['content_five_2']) { ?>
                                <p><?php echo $row['content_five_2']; ?></p>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <div class="tell_your_story_wrapper">
                        <div id="editor-container">
                            <p class="text-danger" id="tell_your_story_error_message"></p>
                            <textarea id="editor" placeholder="Share your story…"></textarea>
                        </div>
                        <div class="AI_tools_wrapper">
                            <h5>Establish your story<br><br><small style="font-weight:300;">(30 words required)</small></h5>
                            <div class="AI_tool_inner_wrapper" style="display: none!important">
                                <p>Use AI to help strengthen your story</p>
                                <ul class="AI__tools__buttons__wrapper">
                                    <li>
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="19"
                                                viewBox="0 0 20 19" fill="none">
                                                <g clip-path="url(#clip0_179_30374)">
                                                    <path
                                                        d="M18.4844 9.87722C18.3557 11.4945 17.7654 13.0409 16.7837 14.3326C15.8021 15.6243 14.4702 16.607 12.9464 17.1641C11.4227 17.7211 9.77101 17.8291 8.18769 17.4751C6.60438 17.1211 5.15597 16.32 4.01453 15.167C2.87309 14.0141 2.08662 12.5577 1.74854 10.9709C1.41045 9.38408 1.53498 7.73359 2.10732 6.21548C2.67966 4.69738 3.67575 3.37548 4.97726 2.40683C6.27877 1.43818 7.83098 0.863494 9.44948 0.751053"
                                                        stroke="black" stroke-width="1.30374" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <path
                                                        d="M13.6741 10.6255C13.4387 11.2315 13.0559 11.7692 12.5604 12.1901C12.065 12.6109 11.4724 12.9017 10.8363 13.0359C10.2002 13.1702 9.5407 13.1438 8.91738 12.9592C8.29406 12.7745 7.7266 12.4374 7.26632 11.9783C6.80604 11.5192 6.46745 10.9526 6.28118 10.3298C6.09491 9.70691 6.06682 9.04746 6.19947 8.41104C6.33212 7.77461 6.62131 7.18129 7.04089 6.68472C7.46048 6.18816 7.99722 5.80401 8.60258 5.56702M10.0367 9.20444L13.296 5.9451M13.296 5.9451L15.9035 6.59697L18.511 3.98949L15.9035 3.33762L15.2516 0.730148L12.6442 3.33762L13.296 5.9451Z"
                                                        stroke="black" stroke-width="1.30374" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_179_30374">
                                                        <rect width="18.2523" height="18.2523" fill="white"
                                                            transform="translate(0.914062 0.0782928)" />
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                            <div>Spelling and grammar</div>
                                        </span>
                                    </li>
                                    <li>
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16"
                                                viewBox="0 0 17 16" fill="none">
                                                <path
                                                    d="M1.49791 9.60136C1.18489 9.0799 1.01953 8.48315 1.01953 7.87495C1.01953 7.26675 1.18489 6.67 1.49791 6.14853C1.5941 5.98798 1.72283 5.84934 1.8758 5.7415C2.02878 5.63366 2.20262 5.55902 2.38616 5.52237L3.90057 5.21913C3.99089 5.20125 4.07235 5.15294 4.13136 5.08227L5.98122 2.86119C7.03854 1.59098 7.56809 0.956767 8.0395 1.12762C8.51091 1.29847 8.5127 2.125 8.5127 3.77807V11.9736C8.5127 13.6258 8.5127 14.4514 8.04039 14.6232C7.56898 14.7931 7.03943 14.1589 5.98211 12.8896L4.12957 10.6676C4.07079 10.5971 3.98967 10.5488 3.89968 10.5308L2.38527 10.2275C2.20172 10.1909 2.02788 10.1162 1.87491 10.0084C1.72193 9.90056 1.5941 9.76191 1.49791 9.60136Z"
                                                    fill="black" />
                                                <path
                                                    d="M12.5664 4.71191C13.401 5.54649 13.8719 6.67714 13.8764 7.85742C13.8809 9.03771 13.4187 10.1719 12.5906 11.0129"
                                                    fill="black" />
                                            </svg>
                                            <div>Tone</div>
                                        </span>
                                    </li>
                                    <li>
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17"
                                                viewBox="0 0 16 17" fill="none">
                                                <path
                                                    d="M2.83499 14.0351C2.47646 14.0351 2.16965 13.9075 1.91455 13.6524C1.65945 13.3973 1.53168 13.0903 1.53125 12.7313V4.9089C1.53125 4.55037 1.65902 4.24356 1.91455 3.98846C2.17008 3.73336 2.47689 3.6056 2.83499 3.60516H13.2649C13.6234 3.60516 13.9304 3.73293 14.186 3.98846C14.4415 4.244 14.5691 4.55081 14.5686 4.9089V12.7313C14.5686 13.0899 14.4411 13.3969 14.186 13.6524C13.9309 13.908 13.6239 14.0355 13.2649 14.0351H2.83499ZM8.04994 9.47198L13.2649 6.21264V4.9089L8.04994 8.16825L2.83499 4.9089V6.21264L8.04994 9.47198Z"
                                                    fill="black" />
                                            </svg>
                                            <div>Word choice</div>
                                        </span>
                                    </li>
                                    <li>
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17"
                                                viewBox="0 0 16 17" fill="none">
                                                <path
                                                    d="M4.89908 2.97955H8.58865C8.9374 2.97955 9.22749 2.97955 9.46542 2.99911C9.71313 3.01867 9.94519 3.06299 10.1649 3.17511C10.5023 3.34699 10.7765 3.62128 10.9484 3.95866C11.0605 4.17834 11.1049 4.41041 11.1244 4.65812C11.144 4.89605 11.144 5.18613 11.144 5.53488V7.54264C11.144 7.6723 11.0925 7.79665 11.0008 7.88834C10.9091 7.98003 10.7847 8.03154 10.6551 8.03154C10.5254 8.03154 10.4011 7.98003 10.3094 7.88834C10.2177 7.79665 10.1662 7.6723 10.1662 7.54264V5.55444C10.1662 5.18157 10.1662 4.9306 10.1499 4.73764C10.1349 4.55056 10.1075 4.46125 10.0775 4.40258C9.99953 4.24911 9.87493 4.12429 9.7216 4.04601C9.66228 4.01602 9.57298 3.98865 9.38589 3.97365C9.19294 3.95801 8.94262 3.95736 8.5691 3.95736H4.91863C4.54576 3.95736 4.29479 3.95736 4.10184 3.97365C3.91475 3.98865 3.82545 4.01602 3.76678 4.04601C3.61321 4.12417 3.48837 4.24901 3.41021 4.40258C3.38022 4.46125 3.35284 4.55056 3.33785 4.73764C3.32221 4.9306 3.32155 5.18091 3.32155 5.55444V11.8124C3.32155 12.1852 3.32155 12.4362 3.33785 12.6285C3.35284 12.8163 3.38022 12.9056 3.41021 12.9642C3.48452 13.1096 3.59925 13.2289 3.74136 13.3071C3.75179 13.3097 3.77482 13.3138 3.81046 13.3195C3.88651 13.3308 3.98994 13.3412 4.12074 13.3508C4.38019 13.3703 4.71395 13.3834 5.06856 13.3919C5.77584 13.4095 6.54179 13.4095 6.90683 13.4095C7.0365 13.4095 7.16085 13.461 7.25254 13.5527C7.34422 13.6443 7.39573 13.7687 7.39573 13.8984C7.39573 14.028 7.34422 14.1524 7.25254 14.2441C7.16085 14.3357 7.0365 14.3873 6.90683 14.3873H6.90553C6.54048 14.3873 5.76476 14.3873 5.04444 14.3697C4.71235 14.3628 4.38046 14.3482 4.04904 14.326C3.92149 14.3176 3.79429 14.3046 3.6677 14.2869C3.54834 14.273 3.43182 14.2409 3.32221 14.1917C2.98527 14.02 2.71124 13.7462 2.53931 13.4095C2.42719 13.1891 2.38286 12.9571 2.36331 12.7093C2.34375 12.4714 2.34375 12.1813 2.34375 11.8326V5.53488C2.34375 5.18613 2.34375 4.89605 2.36331 4.65812C2.38286 4.41041 2.42719 4.17834 2.53931 3.95866C2.71119 3.62128 2.98548 3.34699 3.32286 3.17511C3.54254 3.06299 3.7746 3.01867 4.02231 2.99911C4.26024 2.97955 4.55033 2.97955 4.89908 2.97955Z"
                                                    fill="black" />
                                                <path
                                                    d="M9.59632 8.84636H12.372C12.6295 8.84636 12.8518 8.84636 13.0349 8.86136C13.2285 8.877 13.4208 8.9122 13.6053 9.00607C13.8817 9.14687 14.106 9.37112 14.2468 9.64751C14.3406 9.83199 14.3758 10.0243 14.3915 10.2179C14.4065 10.4004 14.4065 10.6234 14.4065 10.8808V12.3528C14.4065 12.6103 14.4065 12.8325 14.3915 13.0157C14.3814 13.2135 14.3322 13.4074 14.2468 13.5861C14.1063 13.8622 13.882 14.0868 13.606 14.2275C13.4208 14.3214 13.2279 14.3566 13.0349 14.3723C12.8524 14.3872 12.6295 14.3872 12.372 14.3872H9.59567C9.33818 14.3872 9.1159 14.3872 8.93272 14.3723C8.7349 14.3622 8.54104 14.313 8.36234 14.2275C8.08621 14.0871 7.86167 13.8627 7.7209 13.5868C7.63537 13.4079 7.58618 13.2138 7.57618 13.0157C7.56119 12.8332 7.56119 12.6103 7.56119 12.3528V10.8802C7.56119 10.6227 7.56119 10.4004 7.57618 10.2172C7.58627 10.0194 7.63546 9.82556 7.7209 9.64686C7.86156 9.37064 8.08611 9.14608 8.36234 9.00542C8.54104 8.91998 8.7349 8.87079 8.93272 8.8607C9.11525 8.84571 9.33818 8.84571 9.59567 8.84571M9.01225 9.83525C8.87927 9.84633 8.82973 9.86458 8.80561 9.87697C8.71387 9.9238 8.63927 9.9984 8.59245 10.0901C8.57941 10.1149 8.56181 10.1638 8.55073 10.2968L8.54942 10.3124H13.4176L13.4163 10.2968C13.4052 10.1638 13.3869 10.1142 13.3746 10.0901C13.3276 9.9983 13.2527 9.92369 13.1607 9.87697C13.1366 9.86393 13.0877 9.84633 12.9548 9.83525C12.7542 9.8242 12.5533 9.82029 12.3524 9.82351H9.61458C9.33297 9.82351 9.15045 9.82351 9.01225 9.83525ZM13.4287 11.6168H8.53965V12.3339C8.53965 12.6155 8.53964 12.798 8.55138 12.9362C8.56246 13.0692 8.58071 13.1187 8.5931 13.1422C8.63981 13.2342 8.71443 13.309 8.80626 13.356C8.83103 13.369 8.87992 13.3866 9.0129 13.3977C9.1511 13.4088 9.33362 13.4094 9.61523 13.4094H12.3531C12.6347 13.4094 12.8172 13.4094 12.9554 13.3977C13.0884 13.3866 13.1379 13.3684 13.1614 13.356C13.2535 13.3091 13.3283 13.2343 13.3752 13.1422C13.3882 13.1181 13.4058 13.0692 13.4169 12.9362C13.428 12.798 13.4287 12.6155 13.4287 12.3339V11.6168ZM4.46546 4.93515C4.3358 4.93515 4.21145 4.98666 4.11976 5.07835C4.02807 5.17003 3.97656 5.29439 3.97656 5.42405C3.97656 5.55372 4.02807 5.67807 4.11976 5.76976C4.21145 5.86144 4.3358 5.91295 4.46546 5.91295H7.07294C7.2026 5.91295 7.32696 5.86144 7.41865 5.76976C7.51033 5.67807 7.56184 5.55372 7.56184 5.42405C7.56184 5.29439 7.51033 5.17003 7.41865 5.07835C7.32696 4.98666 7.2026 4.93515 7.07294 4.93515H4.46546ZM3.97656 7.37966C3.97656 7.24999 4.02807 7.12564 4.11976 7.03395C4.21145 6.94227 4.3358 6.89076 4.46546 6.89076H9.02855C9.15821 6.89076 9.28257 6.94227 9.37425 7.03395C9.46594 7.12564 9.51745 7.24999 9.51745 7.37966C9.51745 7.50932 9.46594 7.63368 9.37425 7.72536C9.28257 7.81705 9.15821 7.86856 9.02855 7.86856H4.46546C4.3358 7.86856 4.21145 7.81705 4.11976 7.72536C4.02807 7.63368 3.97656 7.50932 3.97656 7.37966ZM4.46546 8.84636C4.3358 8.84636 4.21145 8.89787 4.11976 8.98956C4.02807 9.08125 3.97656 9.2056 3.97656 9.33527C3.97656 9.46493 4.02807 9.58928 4.11976 9.68097C4.21145 9.77266 4.3358 9.82417 4.46546 9.82417H6.74701C6.87667 9.82417 7.00102 9.77266 7.09271 9.68097C7.1844 9.58928 7.23591 9.46493 7.23591 9.33527C7.23591 9.2056 7.1844 9.08125 7.09271 8.98956C7.00102 8.89787 6.87667 8.84636 6.74701 8.84636H4.46546ZM3.97656 11.9427C3.97656 11.8131 4.02807 11.6887 4.11976 11.597C4.21145 11.5053 4.3358 11.4538 4.46546 11.4538H5.7692C5.89887 11.4538 6.02322 11.5053 6.11491 11.597C6.20659 11.6887 6.2581 11.8131 6.2581 11.9427C6.2581 12.0724 6.20659 12.1968 6.11491 12.2884C6.02322 12.3801 5.89887 12.4316 5.7692 12.4316H4.46546C4.3358 12.4316 4.21145 12.3801 4.11976 12.2884C4.02807 12.1968 3.97656 12.0724 3.97656 11.9427Z"
                                                    fill="black" />
                                            </svg>
                                            <div>Paragraph structure</div>
                                        </span>
                                    </li>
                                </ul>
                                <a href="#" id="updateStory">Update</a>
                            </div>

                        </div>
                    </div>

                    <div class="last_next_button_wrapper sign_in_button_wrapper_flex_css">
                        <a href="#Step_4_section" class="step_2_next step_buttons_back back" data-c_step="5">Back</a>
                        <div class="next_button_wrapper">
                            <a href="#Step_6_section" class="skip_step_four_link Skip_step_to_next d-none"
                                data-c_step="5">Skip For Now</a>
                            <a href="#Step_6_section" class="back_to_step_3_from_4 step_buttons next"
                                data-c_step="5">Next</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="donee_section" id="Step_6_section">
        <div class="donee_section_wrapper">
            <div class="donee_left_column">
                <div class="donee_logo_wrapper">
                    <a href="index.php"><img src="assets/images/logo.png" alt=""></a>
                </div>
                <div class="text_content_wrapper">
                    <h3><?php echo $row['heading_six']; ?></h3>
                    <p><?php echo html_entity_decode($row['content_six']); ?></p>
                </div>
                <div class="vector_image_wrapper">
                    <?php
                    if ($row['image_six']) {
                        ?>
                        <img src="portal/<?php echo $row['image_six']; ?>" alt="">
                        <?php
                    } else {
                        ?>
                        <img src="https://placehold.co/400x400">
                        <?php
                    }
                    ?>

                </div>
            </div>
            <div class="donee_right_column">
                <div class="donee_right_column_wrapper">
                    <div class="sign_in_button_wrapper sign_in_button_wrapper_flex_css">
                        <span>6 of 10</span>
                    </div>


                    <div class="tell_your_story_wrapper">
                        <div id="editor-container_1">
                            <label for="editor_1" style="padding: 10px;font-size: 18px;font-weight: bold;">Fundraiser
                                title <span style="color:red">*</span></label>
                            <textarea id="editor_1" name='editor_1' spellcheck="true"></textarea>
                            <style>
                                #editor_1 {
                                    width: 100%;
                                    height: 90px;
                                    padding: 20px;
                                    resize: none;
                                    box-sizing: border-box;
                                    margin-bottom: 6px
                                }
                            </style>
                            <div class="select_boxes_wrapper">
                                <div style="width:100%">
                                    <h6 style="margin-bottom: 20px">Note: <?php echo $row['content_six_2']; ?></h6>
                                    <label for="Religion"><?php echo $row['heading_six_2']; ?> <br>
                                        <span style="font-size: 12px;color: #333;">Select all that apply</span>
                                    </label>
                                    <select name="Demographic[]" class="form-control my-select2" id="Demographic"
                                        multiple>
                                        <option value="" disabled>Select Demographic</option>
                                        <?php
                                        $result = $conn->query("SELECT * FROM Demographic ORDER BY id asc");
                                        while ($rows = $result->fetch_assoc()) {
                                            ?>
                                            <option value="<?= htmlspecialchars($rows['name']) ?>">
                                                <?= htmlspecialchars($rows['name']) ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                    <script>
                                        $(document).ready(function () {
                                            $('#Demographic').select2({
                                                placeholder: 'Select Demographic',
                                                allowClear: true,
                                                width: '100%'  // ensure full width
                                            });
                                        });
                                    </script>
                                </div>
                            </div>
                            <style>
                                /* Wrapper takes full width */
                                .select2-container {
                                    width: 100% !important;
                                    font-size: 14px;
                                }

                                /* Main select box */
                                .org-select-wrapper .select2-container--default .select2-selection--single {
                                    height: 53px;
                                    border-radius: 12px;
                                    border: 0;
                                    display: flex;
                                    align-items: center;
                                    padding: 0 36px 0 12px;
                                    /* space for arrow */
                                    box-shadow: none;
                                    transition: border-color 0.15s ease, box-shadow 0.15s ease;
                                }

                                /* Text inside */
                                .org-select-wrapper .select2-container--default .select2-selection--single .select2-selection__rendered {
                                    color: #333;
                                    line-height: normal;
                                    padding-left: 0;
                                }

                                /* Placeholder color */
                                .org-select-wrapper .select2-container--default .select2-selection--single .select2-selection__placeholder {
                                    color: #999;
                                }

                                /* Arrow */
                                .org-select-wrapper .select2-container--default .select2-selection--single .select2-selection__arrow {
                                    height: 100%;
                                    right: 8px;
                                }

                                /* Focus state (like Bootstrap) */
                                .org-select-wrapper .select2-container--default.select2-container--open .select2-selection--single,
                                .org-select-wrapper .select2-container--default .select2-selection--single:focus {
                                    border-color: #80bdff;
                                    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, .25);
                                    outline: 0;
                                }

                                /* Dropdown panel */
                                .org-select-wrapper .select2-container--default .select2-dropdown {
                                    border-color: #ced4da;
                                    border-radius: 0 0 6px 6px;
                                }

                                /* Options */
                                .org-select-wrapper .select2-results__option {
                                    padding: 8px 12px;
                                    font-size: 14px;
                                }

                                /* Hover / keyboard highlight */
                                .org-select-wrapper .select2-container--default .select2-results__option--highlighted[aria-selected] {
                                    background-color: #007bff;
                                    color: #fff;
                                }

                                /* Selected option */
                                .org-select-wrapper .select2-container--default .select2-results__option[aria-selected=true] {
                                    background-color: #f1f3f5;
                                    color: #333;
                                }

                                
                            </style>
                            <div class="tags_wrapper">
                                
                                <div class="select_boxes_wrapper">
                                    <div class="org-select-wrapper">
                                        <label for="Organization">Organizations<br><span
                                                style="font-size: 12px;color: #333;">Select all that
                                                apply</span></label>
                                        <select name="Organization[]" id="Organization" multiple="multiple">
                                            <!-- <option value="" selected>Select Organizations</option> -->
                                            <?php
                                            $result = $conn->query("SELECT * FROM organizations where status=1 ORDER BY id asc");
                                            while ($rows = $result->fetch_assoc()) {
                                                ?>
                                                <option value="<?= htmlspecialchars($rows['org_name']) ?>">
                                                    <?= htmlspecialchars($rows['org_name']) ?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                    <?php
                                        $lifestyleData = [
                                            'Religion' => [],
                                            'University' => [],
                                            'Hobbies' => [],
                                            'Causes' => [],
                                        ];

                                        // function buildHierarchyFromTable(mysqli $conn, string $table, bool $includeAll = true): array
                                        // {
                                        //     $result = [];

                                        //     $parents = $conn->query("SELECT id, name FROM {$table} WHERE parent_id IS NULL ORDER BY id ASC");
                                        //     if (!$parents) {
                                        //         return $result;
                                        //     }

                                        //     while ($p = $parents->fetch_assoc()) {
                                        //         $parentId   = (int)$p['id'];
                                        //         $parentName = $p['name'];

                                        //         $children = [];

                                        //         if ($includeAll) {
                                        //             $children[] = 'All';
                                        //         }

                                        //         $kids = $conn->query("SELECT name FROM {$table} WHERE parent_id = {$parentId} ORDER BY id ASC");
                                        //         if ($kids) {
                                        //             while ($c = $kids->fetch_assoc()) {
                                        //                 $children[] = $c['name'];
                                        //             }
                                        //         }

                                        //         $result[$parentName] = $children;
                                        //     }

                                        //     return $result;
                                        // }

                                        function buildHierarchyFromTable(mysqli $conn, string $table, bool $includeAll = true): array
                                        {
                                            $result = [];

                                            $parents = $conn->query("SELECT id, name FROM {$table} WHERE parent_id IS NULL ORDER BY sort ASC, id ASC");
                                            if (!$parents) {
                                                return $result;
                                            }

                                            while ($p = $parents->fetch_assoc()) {
                                                $parentId   = (int)$p['id'];
                                                $parentName = $p['name'];

                                                $children = [];

                                                if ($includeAll) {
                                                    $children[] = 'All';
                                                }

                                                $kids = $conn->query("SELECT name FROM {$table} WHERE parent_id = {$parentId} ORDER BY sort ASC, id ASC");
                                                if ($kids) {
                                                    while ($c = $kids->fetch_assoc()) {
                                                        $children[] = $c['name'];
                                                    }
                                                }

                                                $result[$parentName] = $children;
                                            }

                                            return $result;
                                        }

    
                                        $lifestyleData['Religion']   = buildHierarchyFromTable($conn, 'Religion', true);
                                        $lifestyleData['Hobbies']    = buildHierarchyFromTable($conn, 'Interest', false);
                                        $lifestyleData['University'] = buildHierarchyFromTable($conn, 'University', true);

    
                                        // Encode for JS
                                        $jsLifestyleData = json_encode(
                                            $lifestyleData,
                                            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
                                        );
                                    ?>


                                    <style>
                                        .menu-trigger-wrapper {
                                            position: relative;
                                            display: inline-block;
                                        }

                                        .menu-trigger {
                                            background-color: #fdf3e7;
                                            cursor: text;
                                            position: relative;
                                            border: 1.45px solid rgba(0, 0, 0, 0.1);
                                            border-radius: 12px;
                                            padding: 11px 23px;
                                            /* width: 182px; */
                                            height: 53px;
                                            color: #999;
                                            font-family: var(--font-family);
                                            font-weight: 500;
                                            font-size: 15px;
                                            /* margin-right: 10px; */
                                            overflow-y: auto;
                                            overflow-x: hidden;
                                            text-align: left;
                                        }

                                        .lifestyle-menu {
                                            position: absolute;
                                            top: 100%;
                                            left: 0;
                                            margin-top: 8px;
                                            background: #fff;
                                            border: 1px solid #ddd;
                                            box-shadow: 0 4px 12px rgba(0, 0, 0, .12);
                                            display: flex;
                                            z-index: 999;
                                            padding: 0;
                                        }

                                        .lifestyle-menu.d-none {
                                            display: none;
                                        }

                                        .lifestyle-menu .menu-col {
                                            min-width: 200px;
                                            max-height: 320px;
                                            overflow-y: auto;
                                            border-right: 1px solid #eee;
                                        }

                                        .lifestyle-menu .menu-col:last-child {
                                            border-right: none;
                                        }

                                        .lifestyle-menu .menu-item {
                                            padding: 8px 12px;
                                            cursor: pointer;
                                            font-size: 14px;
                                            white-space: nowrap;
                                        }

                                        .lifestyle-menu .menu-item:hover,
                                        .lifestyle-menu .menu-item.active {
                                            background: #f3f6ff;
                                        }
                                    </style>

                                    <script>
                                        // jQuery(function ($) {

                                        //     const lifestyleData = <?php echo $jsLifestyleData ?: '{}'; ?>;
                                        //     console.log('lifestyleData:', lifestyleData); // debug – remove later

                                        //     let selectedTier2 = null;
                                        //     let selectedTier3 = null;
                                        //     let selectedTier4 = null;

                                        //     function renderTier2() {
                                        //         const $lvl1 = $('#lvl1').empty();
                                        //         const keys = Object.keys(lifestyleData || {});
                                        //         if (!keys.length) {
                                        //             $('<div class="menu-item text-muted">No lifestyle categories found</div>').appendTo($lvl1);
                                        //             return;
                                        //         }
                                        //         keys.forEach(function (name) {
                                        //             $('<div class="menu-item" data-tier2="' + name + '">' + name + '</div>').appendTo($lvl1);
                                        //         });
                                        //     }

                                        //     function renderTier3(tier2) {
                                        //         const $lvl2 = $('#lvl2').empty();
                                        //         const sub = lifestyleData[tier2] || {};
                                        //         const keys = Object.keys(sub);
                                        //         if (!keys.length) {
                                        //             $lvl2.hide();
                                        //             $('#lvl3').hide().empty();
                                        //             return;
                                        //         }

                                        //         keys.forEach(function (name) {
                                        //             $('<div class="menu-item" data-tier3="' + name + '">' + name + '</div>').appendTo($lvl2);
                                        //         });

                                        //         $lvl2.show();
                                        //         $('#lvl3').hide().empty();
                                        //     }

                                        //     function renderTier4(tier2, tier3) {
                                        //         const $lvl3 = $('#lvl3').empty();
                                        //         const sub = (lifestyleData[tier2] || {})[tier3] || [];
                                        //         if (!sub.length) {
                                        //             $lvl3.hide();
                                        //             return;
                                        //         }

                                        //         sub.forEach(function (name) {
                                        //             $('<div class="menu-item" data-tier4="' + name + '">' + name + '</div>').appendTo($lvl3);
                                        //         });

                                        //         $lvl3.show();
                                        //     }

                                        //     function updateHidden() {
                                        //         $('#lifestyle_level2').val(selectedTier2 || '');
                                        //         $('#lifestyle_level3').val(selectedTier3 || '');
                                        //         $('#lifestyle_level4').val(selectedTier4 || '');

                                        //         updateTags();
                                        //     }

                                        //     const $menu = $('#lifestyleMenu');

                                        //     $('#btnLifestyleMenu').on('click', function (e) {
                                        //         e.stopPropagation();

                                        //         if ($menu.hasClass('d-none')) {
                                        //             renderTier2();
                                        //             $('#lvl2, #lvl3').hide().empty();
                                        //             selectedTier2 = selectedTier3 = selectedTier4 = null;
                                        //             $('.menu-item').removeClass('active');
                                        //             updateHidden();
                                        //             $menu.removeClass('d-none');
                                        //         } else {
                                        //             $menu.addClass('d-none');
                                        //         }
                                        //     });

                                        //     $('#lvl1').on('click', '.menu-item', function (e) {
                                        //         e.stopPropagation();
                                        //         if (!$(this).data('tier2')) return; // ignore "no data" row

                                        //         $('#lvl1 .menu-item').removeClass('active');
                                        //         $(this).addClass('active');

                                        //         selectedTier2 = $(this).data('tier2');
                                        //         selectedTier3 = selectedTier4 = null;

                                        //         renderTier3(selectedTier2);
                                        //         updateHidden();
                                        //     });

                                        //     $('#lvl2').on('click', '.menu-item', function (e) {
                                        //         e.stopPropagation();
                                        //         if (!$(this).data('tier3')) return;

                                        //         $('#lvl2 .menu-item').removeClass('active');
                                        //         $(this).addClass('active');

                                        //         selectedTier3 = $(this).data('tier3');
                                        //         selectedTier4 = null;

                                        //         renderTier4(selectedTier2, selectedTier3);
                                        //         updateHidden();
                                        //     });

                                        //     $('#lvl3').on('click', '.menu-item', function (e) {
                                        //         e.stopPropagation();
                                        //         if (!$(this).data('tier4')) return;

                                        //         $('#lvl3 .menu-item').removeClass('active');
                                        //         $(this).addClass('active');

                                        //         selectedTier4 = $(this).data('tier4');
                                        //         updateHidden();
                                        //     });

                                        //     $(document).on('click', function (e) {
                                        //         const $t = $(e.target);
                                        //         if (!$t.closest('#lifestyleMenu').length && !$t.closest('#btnLifestyleMenu').length) {
                                        //             $menu.addClass('d-none');
                                        //         }
                                        //     });

                                        // });
                                    </script>

                                    <?php /* ?>

                                       <div>
                                           <label for="Religion">Religion<br>
                                               <span style="font-size: 12px;color: #333;">Select all that apply</span>
                                           </label>
                                           <select name="Religion" id="Religion">
                                               <option value="" selected>Religion...</option>
                                               <?php
                                               $result = $conn->query("SELECT * FROM Religion ORDER BY id asc");
                                               while ($rows = $result->fetch_assoc()){
                                               ?>
                                                   <option value="<?= htmlspecialchars($rows['name']) ?>">
                                                       <?= htmlspecialchars($rows['name']) ?>
                                                   </option>
                                               <?php } ?>
                                           </select>
                                       </div>

                                       <div>
                                           <label for="University">University<br>
                                               <span style="font-size: 12px;color: #333;">Select all that apply</span>
                                           </label>
                                           <select name="University" id="University">
                                               <option value="" selected>University...</option>
                                               <?php
                                               $result = $conn->query("SELECT * FROM University ORDER BY id asc");
                                               while ($rows = $result->fetch_assoc()){
                                               ?>
                                                   <option value="<?= htmlspecialchars($rows['name']) ?>">
                                                       <?= htmlspecialchars($rows['name']) ?>
                                                   </option>
                                               <?php } ?>
                                           </select>
                                       </div>

                                       <div>
                                           <label for="Interests">Interests<br>
                                               <span style="font-size: 12px;color: #333;">Select all that apply</span>
                                           </label>
                                           <select name="Interests[]" id="Interests" multiple="true">
                                               <?php
                                               $result = $conn->query("SELECT * FROM Interest ORDER BY id DESC");
                                               while ($rows = $result->fetch_assoc()):
                                               ?>
                                                   <option value="<?= htmlspecialchars($rows['name']) ?>">
                                                       <?= htmlspecialchars($rows['name']) ?>
                                                   </option>
                                               <?php endwhile; ?>
                                           </select>
                                       </div>

                                   <?php */  ?>
                                <div class="select_boxes_wrapper">
                                    <div class="menu-trigger-wrapper d-flex flex-column">
                                        <label for="Lifestyle">Lifestyle<br><span style="font-size: 12px;">Select all that apply</span></label>
                                        <button type="button" id="btnLifestyleMenu" class="menu-trigger">
                                            Lifestyle
                                        </button>

                                        <div id="lifestyleMenu" class="lifestyle-menu d-none">
                                            <div class="menu-col" id="lvl1"></div>
                                            <div class="menu-col" id="lvl2" style="display:none;"></div>
                                            <div class="menu-col" id="lvl3" style="display:none;"></div>
                                        </div>
                                    </div>
                                

                                    <input type="hidden" id="lifestyle_level2" name="lifestyle_level2">
                                    <input type="hidden" id="lifestyle_level3" name="lifestyle_level3">
                                    <input type="hidden" id="lifestyle_level4" name="lifestyle_level4">
                                    
                                    <script>
                                        jQuery(function ($) {

                                            function normalizeLifestyleData() {
                                                const data = {
                                                    Religion: [],
                                                    University: [],
                                                    Hobbies: []
                                                };

                                                lifestyleSelections.forEach(sel => {
                                                    if (!data[sel.tier2]) return;

                                                    let value = sel.tier4 || sel.tier3 || '';
                                                    if (value) {
                                                        data[sel.tier2].push(value);
                                                    }
                                                });

                                                // Enforce limits again (safety)
                                                data.Religion   = data.Religion.slice(0, 1);
                                                data.University = data.University.slice(0, 2);
                                                data.Hobbies    = data.Hobbies.slice(0, 3);

                                                return data;
                                            }

                                            const selectionLimits = {
                                                Religion: 1,
                                                University: 2,
                                                Hobbies: 3
                                            };
                                            const lifestyleData = <?php echo $jsLifestyleData ?: '{}'; ?>;
                                            console.log('lifestyleData:', lifestyleData);
                                        
                                            let lifestyleSelections = [];
                                        
                                            let selectedTier2 = null;
                                            let selectedTier3 = null;
                                            let selectedTier4 = null;
                                        
                                            const $menu = $('#lifestyleMenu');
                                        
                                            function renderTier2() {
                                                const $lvl1 = $('#lvl1').empty();
                                                const keys = Object.keys(lifestyleData || {});
                                        
                                                if (!keys.length) {
                                                    $('<div class="menu-item text-muted">No lifestyle categories found</div>').appendTo($lvl1);
                                                    return;
                                                }
                                        
                                                keys.forEach(name => {
                                                    $('<div class="menu-item" data-tier2="' + name + '">' + name + '</div>').appendTo($lvl1);
                                                });
                                            }
                                        
                                            function renderTier3(tier2) {
                                                const $lvl2 = $('#lvl2').empty();
                                                const sub = lifestyleData[tier2] || {};
                                                const keys = Object.keys(sub);
                                        
                                                if (!keys.length) {
                                                    $lvl2.hide();
                                                    $('#lvl3').hide().empty();
                                                    return;
                                                }
                                        
                                                keys.forEach(name => {
                                                    $('<div class="menu-item" data-tier3="' + name + '">' + name + '</div>').appendTo($lvl2);
                                                });
                                        
                                                $lvl2.show();
                                                $('#lvl3').hide().empty();
                                            }
                                        
                                            function renderTier4(tier2, tier3) {
                                                const $lvl3 = $('#lvl3').empty();

                                                let sub = (lifestyleData[tier2] || {})[tier3] || [];

                                                // Religion ke andar "All" option show nahi karna
                                                // if (tier2 === 'Religion') {
                                                //     sub = sub.filter(name => String(name).trim().toLowerCase() !== 'all');
                                                // }

                                                if (!sub.length) {
                                                    $lvl3.hide();
                                                    return;
                                                }

                                                sub.forEach(name => {
                                                    $('<div class="menu-item" data-tier4="' + name + '">' + name + '</div>').appendTo($lvl3);
                                                });

                                                $lvl3.show();
                                            }

                                            function addSelection() {
                                                if (!selectedTier2) return;

                                                const limit = selectionLimits[selectedTier2] || 999;

                                                const existing = lifestyleSelections.filter(
                                                    item => item.tier2 === selectedTier2
                                                );

                                                if (existing.length >= limit) {
                                                    alert(`You can select up to ${limit} option(s) under ${selectedTier2}.`);
                                                    return;
                                                }

                                                if (selectedTier2 === 'Religion' && String(selectedTier4).trim().toLowerCase() === 'all') {
                                                    selectedTier4 = '';
                                                }

                                                const value = selectedTier4 || selectedTier3 || '';

                                                if (existing.some(e => (e.tier4 || e.tier3) === value)) {
                                                    return;
                                                }

                                                lifestyleSelections.push({
                                                    tier2: selectedTier2,
                                                    tier3: selectedTier3 || '',
                                                    tier4: selectedTier4 || ''
                                                });

                                                updateHidden();
                                                renderSelectedTags();
                                            }


                                        
                                            function removeSelection(index) {
                                                lifestyleSelections.splice(index, 1);
                                                updateHidden();
                                                renderSelectedTags();
                                            }
                                        
                                            function renderSelectedTags() {
                                                const $wrap = $('#selectedLifestyleTags');
                                                $wrap.empty();
                                            
                                                if (lifestyleSelections.length === 0) {
                                                    $wrap.html('<span class="text-muted">No lifestyle selected</span>');
                                                    return;
                                                }
                                            
                                                lifestyleSelections.forEach((sel, index) => {
                                            
                                                    const group = $(`
                                                        <div class="tag-group"
                                                            style="margin-bottom:8px;display:flex;flex-wrap:wrap;gap:6px;">
                                                        </div>
                                                    `);
                                            
                                                    // Tier 2 (Main Category)
                                                    group.append(`
                                                        <span style="
                                                            background:#1976d2;color:#fff;
                                                            padding:6px 12px;border-radius:18px;
                                                            font-size:13px;display:flex;align-items:center;">
                                                            ${sel.tier2}
                                                            <button type="button"
                                                                class="remove-lifestyle-tag"
                                                                data-index="${index}"
                                                                style="border:none;background:none;
                                                                color:#fff;margin-left:8px;
                                                                font-size:16px;cursor:pointer;">
                                                                ×
                                                            </button>
                                                        </span>
                                                    `);
                                            
                                                    // Tier 3
                                                    if (sel.tier3) {
                                                        group.append(`
                                                            <span style="
                                                                background:#e3f2fd;
                                                                padding:6px 12px;border-radius:18px;
                                                                font-size:13px;">
                                                                ${sel.tier3}
                                                            </span>
                                                        `);
                                                    }
                                            
                                                    // Tier 4
                                                    if (sel.tier4 && sel.tier4 !== 'All') {
                                                        group.append(`
                                                            <span style="
                                                                background:#e8f5e9;
                                                                padding:6px 12px;border-radius:18px;
                                                                font-size:13px;">
                                                                ${sel.tier4}
                                                            </span>
                                                        `);
                                                    }
                                            
                                                    $wrap.append(group);
                                                });
                                            }
                                            
                                            function updateHidden() {
                                                const normalized = normalizeLifestyleData();

                                                // Hidden inputs (backend safe)
                                                $('#lifestyle_level2').val(JSON.stringify(normalized));

                                                // LocalStorage (step navigation + submit)
                                                localStorage.setItem('Religion', normalized.Religion[0] || '');
                                                localStorage.setItem('University', JSON.stringify(normalized.University));
                                                localStorage.setItem('Interests', JSON.stringify(normalized.Hobbies));

                                                // console.log('Lifestyle Stored:', normalized);
                                            }

                                            // function updateHidden() {
                                            //     $('#lifestyle_level2').val(JSON.stringify(lifestyleSelections.map(s => s.tier2)));
                                            //     $('#lifestyle_level3').val(JSON.stringify(lifestyleSelections.map(s => s.tier3)));
                                            //     $('#lifestyle_level4').val(JSON.stringify(lifestyleSelections.map(s => s.tier4)));
                                        
                                            //     if (typeof updateTags === 'function') {
                                            //         // updateTags();
                                            //     }
                                            // }
                                        
                                            $('#btnLifestyleMenu').on('click', function (e) {
                                                e.stopPropagation();
                                        
                                                if ($menu.hasClass('d-none')) {
                                                    renderTier2();
                                                    $('#lvl2, #lvl3').hide().empty();
                                                    selectedTier2 = selectedTier3 = selectedTier4 = null;
                                                    $('.menu-item').removeClass('active');
                                                    $menu.removeClass('d-none');
                                                } else {
                                                    $menu.addClass('d-none');
                                                }
                                            });
                                        
                                            $('#lvl1').on('click', '.menu-item', function (e) {
                                                e.stopPropagation();
                                        
                                                $('#lvl1 .menu-item').removeClass('active');
                                                $(this).addClass('active');
                                        
                                                selectedTier2 = $(this).data('tier2');
                                                selectedTier3 = selectedTier4 = null;
                                        
                                                renderTier3(selectedTier2);
                                            });
                                        
                                            $('#lvl2').on('click', '.menu-item', function (e) {
                                                e.stopPropagation();
                                            
                                                $('#lvl2 .menu-item').removeClass('active');
                                                $(this).addClass('active');
                                            
                                                selectedTier3 = $(this).data('tier3');
                                                selectedTier4 = '';   // reset tier4
                                            
                                                renderTier4(selectedTier2, selectedTier3);
                                            
                                                if (!$('#lvl3').children().length) {
                                                    addSelection();
                                                    $menu.addClass('d-none');
                                                }
                                            });
                                        
                                            $('#lvl3').on('click', '.menu-item', function (e) {
                                                e.stopPropagation();
                                            
                                                $('#lvl3 .menu-item').removeClass('active');
                                                $(this).addClass('active');
                                            
                                                selectedTier4 = $(this).data('tier4');
                                            
                                                addSelection();
                                                $menu.addClass('d-none');
                                            });
                                        
                                            $('#selectedLifestyleTags').on('click', '.remove-lifestyle-tag', function (e) {
                                                e.stopPropagation();
                                                removeSelection($(this).data('index'));
                                            });
                                        
                                            $(document).on('click', function (e) {
                                                if (!$(e.target).closest('#lifestyleMenu, #btnLifestyleMenu').length) {
                                                    $menu.addClass('d-none');
                                                }
                                            });
                                        
                                        });
                                    </script>
                                </div>
                                <div id="selectedLifestyleTags" class="lifestyle-tags-wrapper" style="margin-top: 10px;"></div>

                                <div class="all_tags_wrapper" id="autoHashTags"></div>
                            </div>
    
                        </div>
                        <div class="AI_tools_wrapper">

                        </div>
                    </div>



                    <div class="last_next_button_wrapper sign_in_button_wrapper_flex_css">
                        <a href="#Step_5_section" class="step_2_next step_buttons_back back" data-c_step="6">Back</a>
                        <div class="next_button_wrapper">
                            <!--<a href="#" class="skip_step_four_link">Skip For Now</a>-->
                            <a href="#Step_7_section" class="back_to_step_3_from_4 step_buttons next"
                                data-c_step="6">Next</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="donee_section" id="Step_7_section">
        <div class="donee_section_wrapper">
            <div class="donee_left_column">
                <div class="donee_logo_wrapper">
                    <a href="index.php"><img src="assets/images/logo.png" alt=""></a>
                </div>
                <div class="text_content_wrapper">
                    <h3><?php echo $row['heading_seven']; ?></h3>
                    <p><?php echo html_entity_decode($row['content_seven']); ?></p>
                </div>
                <div class="vector_image_wrapper">
                    <?php
                    if ($row['image_seven']) {
                        ?>
                        <img src="portal/<?php echo $row['image_seven']; ?>" alt="">
                        <?php
                    } else {
                        ?>
                        <img src="https://placehold.co/400x400">
                        <?php
                    }
                    ?>

                </div>
            </div>
            <div class="donee_right_column">
                <div class="donee_right_column_wrapper">
                    <div class="sign_in_button_wrapper sign_in_button_wrapper_flex_css">

                    </div>


                    <div class="review_your_fundraiser">
                        <div class="thank_you_wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70"
                                fill="none">
                                <path
                                    d="M34.6275 0C15.503 0 0 15.503 0 34.6275C0 53.752 15.503 69.255 34.6275 69.255C53.752 69.255 69.255 53.752 69.255 34.6275C69.255 15.503 53.752 0 34.6275 0Z"
                                    fill="white" />
                                <path
                                    d="M34.6275 0C15.503 0 0 15.503 0 34.6275C0 53.752 15.503 69.255 34.6275 69.255C53.752 69.255 69.255 53.752 69.255 34.6275C69.255 15.503 53.752 0 34.6275 0ZM51.67 29.4709L33.1746 47.9677C30.9281 50.2128 27.3716 50.3267 25.268 48.2231C24.9664 47.9216 24.7226 47.5854 24.5134 47.2305L16.953 39.673C14.7066 37.4266 14.5926 33.8715 16.6962 31.7678C18.8013 29.6657 22.3593 29.7782 24.6028 32.0247L29.2112 36.633L44.0188 21.8225C46.2667 19.5775 49.8218 19.4635 51.9239 21.5672C54.029 23.6679 53.9136 27.2273 51.67 29.4709Z"
                                    fill="#00B047" />
                            </svg>
                            <p class="thankyou_msg">
                                <?php echo $row['heading_seven_2']; ?><br>
                                <?php echo $row['content_seven_2']; ?>
                            </p>
                        </div>
                        <div class="dataaa_wrapper">
                            <div class="single_data_wrapper">
                                <div class="left_wrapper">
                                    <h4>Title</h4>
                                    <p id="Fundraiser_title">Testing This Platform</p>
                                </div>
                                <div class="right_wrapper text-end">
                                    <a href="#Step_6_section" data-c_step="7" class="next nex_edit_btn">Edit</a>
                                </div>
                            </div>
                            <div class="single_data_wrapper">
                                <div class="left_wrapper">
                                    <h4>Goal</h4>
                                    <p id="Fundraiser_goal">$15,000 USD</p>
                                </div>
                                <div class="right_wrapper text-end">
                                    <a href="#Step_3_section" data-c_step="7" class="next nex_edit_btn">Edit</a>
                                </div>
                            </div>
                            <div class="single_data_wrapper">
                                <div class="left_wrapper">
                                    <h4>Bill Type</h4>
                                    <p id="Fundraiser_catrgory">Medical</p>
                                </div>
                                <div class="right_wrapper text-end">
                                    <a href="#Step_1_section" data-c_step="7" class="next nex_edit_btn">Edit</a>
                                </div>
                            </div>
                            <div class="single_data_wrapper" id="Fundraiser_Demographic_wrapper">
                                <div class="left_wrapper">
                                    <h4>Demographic</h4>
                                    <p id="Fundraiser_Demographic">Medical</p>
                                </div>
                                <div class="right_wrapper text-end">
                                    <a href="#Step_6_section" data-c_step="7" class="next nex_edit_btn">Edit</a>
                                </div>
                            </div>
                            
                            <div class="single_data_wrapper" id="Fundraiser_University_wrapper">
                                <div class="left_wrapper">
                                    <h4>University</h4>
                                    <p id="Fundraiser_University">Medical</p>
                                </div>
                                <div class="right_wrapper text-end">
                                    <a href="#Step_6_section" data-c_step="7" class="next nex_edit_btn">Edit</a>
                                </div>
                            </div>
                            
                            <div class="single_data_wrapper" id="Fundraiser_Organizations_wrapper">
                                <div class="left_wrapper">
                                    <h4>Organization<span style="text-transform: lowercase;">(s)</span></h4>
                                    <p id="Fundraiser_Organization">Medical</p>
                                </div>
                                <div class="right_wrapper text-end">
                                    <a href="#Step_6_section" data-c_step="7" class="next nex_edit_btn">Edit</a>
                                </div>
                            </div>
                            
                            <div class="single_data_wrapper" id="Fundraiser_Religon_wrapper">
                                <div class="left_wrapper">
                                    <h4>Religon</h4>
                                    <p id="Fundraiser_Religon">Medical</p>
                                </div>
                                <div class="right_wrapper text-end">
                                    <a href="#Step_1_section" data-c_step="7" class="next nex_edit_btn">Edit</a>
                                </div>
                            </div>
                            

                            <div class="single_data_wrapper" id="Fundraiser_Interesets_wrapper">
                                <div class="left_wrapper">
                                    <h4>Interests</h4>
                                    <p id="Fundraiser_Interest">Medical</p>
                                </div>
                                <div class="right_wrapper text-end">
                                    <a href="#Step_6_section" data-c_step="7" class="next nex_edit_btn">Edit</a>
                                </div>
                            </div>

                            <div class="single_data_wrapper" id="Fundraiser_Hobby_wrapper">
                                <div class="left_wrapper">
                                    <h4>Interests</h4>
                                    <p id="Fundraiser_Hobby">Medical</p>
                                </div>
                                <div class="right_wrapper text-end">
                                    <a href="#Step_6_section" data-c_step="7" class="next nex_edit_btn">Edit</a>
                                </div>
                            </div>
                            <div class="single_data_wrapper">
                                <div class="left_wrapper">
                                    <h4>Story</h4>
                                    <p id="Fundraiser_story">This is a test round to see how GoFundMe works in practice.
                                        I want to figure out how much to type on here before being able</p>
                                </div>
                                <div class="right_wrapper text-end">
                                    <a href="#Step_5_section" data-c_step="7" class="next nex_edit_btn">Edit</a>
                                </div>
                            </div>
                            <div class="single_data_wrapper brder-bottom-single_data_wrapper">
                                <div class="left_wrapper">
                                    <h4>Cover Photo</h4>
                                    <img id="Fundraiser_cover" src="assets/images/5d44d61f43b21c8d_image_1.jpg"
                                        style=" max-width: 200px;">
                                </div>
                                <div class="right_wrapper text-end">
                                    <a href="#Step_5_section" data-c_step="5" class="next nex_edit_btn">Edit</a>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="last_next_button_wrapper sign_in_button_wrapper_flex_css">
                        <a href="#Step_6_section" class="step_2_next step_buttons_back back" data-c_step="7">Back</a>
                        <div class="next_button_wrapper">
                            <a href="#Step_8_section" class="back_to_step_3_from_4 step_buttons next"
                                data-c_step="7">Verify Fundraiser</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="donee_section" id="Step_8_section">
        <div class="donee_section_wrapper">
            <div class="donee_left_column">
                <div class="donee_logo_wrapper">
                    <a href="index.php"><img src="assets/images/logo.png" alt=""></a>
                </div>
                <div class="text_content_wrapper">
                    <h3><?php echo $row['heading_eight']; ?></h3>
                    <p><?php echo html_entity_decode($row['content_eight']); ?></p>
                </div>
                <div class="vector_image_wrapper">
                    <?php
                    if ($row['image_eight']) {
                        ?>
                        <img src="portal/<?php echo $row['image_eight']; ?>" alt="">
                        <?php
                    } else {
                        ?>
                        <img src="https://placehold.co/400x400">
                        <?php
                    }
                    ?>

                </div>
            </div>
            <div class="donee_right_column">
                <div class="donee_right_column_wrapper">
                    <div class="sign_in_button_wrapper sign_in_button_wrapper_flex_css">
                        <span>7 of 10</span>
                    </div>

                    <style>
                        #companies_search_data {
                            position: absolute;
                            top: 10px;
                            left: 0px;
                            max-height: 300px;
                            background: #fff;
                            width: 100%;
                            border-radius: 10px;
                        }

                        .search_bill_issued_company_item {
                            padding: 5px 10px;
                            font-size: 14px;
                            color: #000;
                            margin: 0px;
                            cursor: pointer;
                        }

                        .search_bill_issued_company_item:hover {
                            background: #e9e9e9;
                        }

                        .bill-issuer__chevron {
                            display: inline-block;
                            transition: transform .2s ease;
                        }

                        .bill-issuer__chevron.rot {
                            transform: rotate(90deg);
                        }

                        .bill-issuer__searchwrap {
                            position: relative;
                        }

                        .bill-issuer [id^="companies_search_data"] {
                            position: absolute;
                            left: 0;
                            right: 0;
                            top: 100%;
                            z-index: 9999;
                            max-height: 260px;
                            overflow: auto;
                            background: #fff;
                            /* optionally: border/background to match your theme */
                        }

                        .billinfo__fields.is-hidden {
                            display: none;
                        }

                        .billinfo__title {
                            font-weight: 600;
                        }

                        .billinfo__radios {
                            display: flex;
                            flex-direction: column;
                        }
                    </style>
                    <div class="confirm_bill_form_wrapper">
                        <?php if ($row['heading_eight_2']) { ?>
                            <div class="fundraising">
                                <h1 class="fundraising"><?php echo $row['heading_eight_2']; ?></h1>
                            </div>
                        <?php } ?>
                        <div id="bill_issuers_container"></div>
                        <div id="bill_issuer_single_template" style="display:none">
                            <div class="bill-issuer" data-key="">
                                <h3 class="bill-issuer__title mb-3"></h3>
                                <div class="row mb-5">
                                    <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                        <div class="field_wrapper search-symbol">
                                            <label for="company_name">Which company issued your bill?</label>
                                            <div class="bill-issuer__searchwrap">
                                                <input type="text" class="form-control" id="company_name_search"
                                                    placeholder="Company name search 🔍" autocomplete="off">
                                                <div style="position:relative;">
                                                    <div id="companies_search_data">

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-6 col-sm-12 col-12">
                                        <div class="field_wrapper">
                                            <select type="text" class="" id="company_name_dropdown">
                                                <option value="" selected> Select your company</option>
                                                <?php
                                                $SQL = $conn->prepare("SELECT * FROM company_verifications");
                                                $SQL->execute();
                                                $result = $SQL->get_result();

                                                if ($result->num_rows > 0) {
                                                    while ($rows = $result->fetch_assoc()) {
                                                        ?>
                                                        <option value="<?php echo $rows['id']; ?>">
                                                            <?php echo $rows['company_name']; ?> </option>
                                                        <?php
                                                    }
                                                } else {
                                                    echo "No companies found.";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="bill-issuer__manual-toggle d-flex align-items-center gap-2 mb-2"
                                    role="button" tabindex="0" aria-expanded="false">
                                    <span class="bill-issuer__chevron" aria-hidden="true">▶</span>
                                    <strong>Fill in the company details if you don’t see them listed above.</strong>
                                </div>
                                <div class="company_details_form_wrapper_outer" hidden>

                                    <div class="row company_details_block">
                                        <div class="col-xxl-6 col-xl-6 ccol-lg-6 col-md-6 col-sm-12 col-12">
                                            <div class="field_wrapper">
                                                <!--<label for="company_name">Fill in the company details if you don't find it above.</label>-->
                                                <input type="text" class="form-control" id="company_name"
                                                    placeholder="company name">
                                            </div>

                                        </div>
                                        <div class="col-xxl-6 col-xl-6 ccol-lg-6 col-md-6 col-sm-12 col-12">
                                            <div class="field_wrapper">
                                                <input type="text" class="form-control" id="company_address"
                                                    placeholder="address">
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-xl-6 ccol-lg-6 col-md-6 col-sm-12 col-12">
                                            <div class="field_wrapper">

                                                <input type="email" class="form-control" id="company_email"
                                                    placeholder="email">
                                            </div>

                                        </div>
                                        <div class="col-xxl-6 col-xl-6 ccol-lg-6 col-md-6 col-sm-12 col-12">
                                            <div class="field_wrapper">
                                                <input type="tel" class="form-control" id="company_phone"
                                                    placeholder="phone">
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-xl-6 ccol-lg-6 col-md-6 col-sm-12 col-12">
                                            <div class="field_wrapper">
                                                <input type="text" class="form-control" id="company_website"
                                                    placeholder="website">
                                            </div>
                                        </div>
                                    </div>


                                </div>
                                <hr class="my-4">
                            </div>
                        </div>
                        <div class="row mt-3 mb-3">
                            <div class="col-xxl-12">
                                <span class="danger_texts"><?php echo $row['content_eight_2']; ?></span>

                            </div>
                            <div class="col-xxl-12 mt-3">
                            </div>
                        </div>
                    </div>
                    <div class="last_next_button_wrapper sign_in_button_wrapper_flex_css">
                        <a href="#Step_7_section" class="step_2_next step_buttons_back back" data-c_step="8">Back</a>
                        <div class="next_button_wrapper">
                            <a href="#Step_9_section" class="back_to_step_3_from_4 step_buttons next"
                                id="company_form_details_submit" data-c_step="8">Next</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>



    <section class="donee_section" id="Step_9_section">
        <div class="donee_section_wrapper">
            <div class="donee_left_column">
                <div class="donee_logo_wrapper">
                    <a href="index.php"><img src="assets/images/logo.png" alt=""></a>
                </div>
                <div class="text_content_wrapper">
                    <h3><?php echo $row['heading_nine']; ?></h3>
                    <p><?php echo html_entity_decode($row['content_nine']); ?></p>
                </div>
                <div class="vector_image_wrapper">
                    <?php
                    if ($row['image_nine']) {
                        ?>
                        <img src="portal/<?php echo $row['image_nine']; ?>" alt="">
                        <?php
                    } else {
                        ?>
                        <img src="https://placehold.co/400x400">
                        <?php
                    }
                    ?>

                </div>
            </div>
            <div class="donee_right_column">
                <div class="donee_right_column_wrapper">
                    <div class="sign_in_button_wrapper sign_in_button_wrapper_flex_css">
                        <span>8 of 10</span>
                    </div>
                    <div class="fundraising">
                        <?php if ($row['heading_nine_2']) { ?>
                            <h1 class="fundraising"><?php echo $row['heading_nine_2']; ?></h1>
                        <?php } ?>
                    </div>

                    <div class="confirm_bill_form_wrapper">
                        <!-- <div class="row ">
                                <div class="col-xxl-6 col-xl-6 ccol-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="field_wrapper">
    
                                        <input type="text" class="form-control" id="fname" placeholder="First Name (on your bill)">
                                    </div>
    
                                </div>
                                <div class="col-xxl-6 col-xl-6 ccol-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="field_wrapper">
                                        <input type="text" class="form-control" id="lname" placeholder="Last Name (on your bill)">
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-6 ccol-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="field_wrapper">
    
                                        <input type="date" class="form-control" id="DOB" placeholder="DOB (on your bill)">
                                    </div>
    
                                </div>
                                <div class="col-xxl-6 col-xl-6 ccol-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="field_wrapper">
                                        <input type="tel" class="form-control" id="Account_No" placeholder="Account No (on your bill)">
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-6 ccol-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="field_wrapper">
                                        <input type="email" class="form-control" id="Email" placeholder="Email (on your bill)">
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-6 ccol-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="field_wrapper">
                                        <input type="tel" class="form-control" id="Phonee" placeholder="Phone (on your bill)">
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-6 ccol-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="field_wrapper">
                                        <input type="text" class="form-control" id="Street_address_bill" placeholder="Street Address">
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-6 ccol-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="field_wrapper">
                                        <input type="text" class="form-control" id="City_bill" placeholder="City">
                                    </div>
                                </div>
                                  <div class="col-xxl-6 col-xl-6 ccol-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="field_wrapper">
                                        <input type="text" class="form-control" id="State_bill" placeholder="State">
                                    </div>
                                </div>
                                 <div class="col-xxl-6 col-xl-6 ccol-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="field_wrapper">
                                        <input type="text" class="form-control" id="Zipcode_bill" placeholder="Zipcode">
                                    </div>
                                </div>
                            </div> -->
                        <div id="step9_billinfo_container"></div>
                        <!-- Hidden template: single Bill Info block -->
                        <div id="step9_billinfo_template" style="display:none">
                            <div class="billinfo" data-key="">
                                <!-- Heading: Bill Name - Selected Company - ($amount) -->
                                <h3 class="billinfo__title mb-3"></h3>

                                <!-- Radios only for blocks after the first -->
                                <div class="billinfo__radios d-none mb-3">
                                    <label class="me-3">
                                        <input type="radio" name="same_toggle__TBD" class="tbd" value="same" checked>
                                        Check this if info is same as above
                                    </label>
                                    <label>
                                        <input type="radio" name="same_toggle__TBD" class="tbd" value="different">
                                        Check this if bill info is different than above
                                    </label>
                                </div>

                                <!-- Fields wrapper -->
                                <div class="billinfo__fields">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Bill ID Number</label>
                                            <input id="bill_id_number" type="text" class="form-control"
                                                placeholder="Bill ID Number*">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Name of Bill Holder</label>
                                            <input id="bill_holder_fullname" type="text" class="form-control"
                                                placeholder="Full name of bill holder*">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Billing Address</label>
                                            <input id="billing_address" type="text" class="form-control"
                                                placeholder="Billing address*">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Date of Birth (Bill Holder)</label>
                                            <input id="dob_holder" type="date" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Phone Number</label>
                                            <input id="phone_number" type="text" class="form-control"
                                                placeholder="Phone number on account*">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Account Number</label>
                                            <input id="account_number" type="text" class="form-control"
                                                placeholder="Bill holder's account number*">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Email Address</label>
                                            <input id="email_address" type="email" class="form-control"
                                                placeholder="Email on account (optional)">
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">
                            </div>
                        </div>
                        <div class="row mt-3 mb-3">
                            <div class="col-xxl-12">
                                <span class="danger_texts"><?php echo $row['content_nine_2']; ?> </span>

                            </div>

                        </div>
                    </div>
                    <div class="last_next_button_wrapper sign_in_button_wrapper_flex_css">
                        <a href="#Step_8_section" class="step_2_next step_buttons_back back" data-c_step="9">Back</a>
                        <div class="next_button_wrapper">
                            <a href="#Step_10_section" class="back_to_step_3_from_4 step_buttons next"
                                data-c_step="9">Next</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="donee_section" id="Step_10_section">
        <div class="donee_section_wrapper">
            <div class="donee_left_column">
                <div class="donee_logo_wrapper">
                    <a href="index.php"><img src="assets/images/logo.png" alt=""></a>
                </div>
                <div class="text_content_wrapper">
                    <h3><?php echo $row['heading_ten']; ?></h3>
                    <p><?php echo html_entity_decode($row['content_ten']); ?></p>
                </div>
                <div class="vector_image_wrapper">
                    <?php
                    if ($row['image_ten']) {
                        ?>
                        <img src="portal/<?php echo $row['image_ten']; ?>" alt="">
                        <?php
                    } else {
                        ?>
                        <img src="https://placehold.co/400x400">
                        <?php
                    }
                    ?>

                </div>
            </div>
            <style>
                #editor-container_3 {
                    height: 300px;
                    background: #fff;
                    cursor: pointer;
                    text-align: center;
                    position: relative;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }

                #editor-container_3 p {
                    font-family: var(--font-family);
                    font-weight: 400;
                    font-size: 12px;
                    line-height: 217%;
                    text-transform: capitalize;
                    color: #353535;
                }

                #uploaded_cover_image {
                    width: 100%;
                    height: 300px;
                    object-fit: contain;
                }

                .supporting_documentation_table_wrapper {
                    max-height: 580px;
                    overflow-y: scroll;
                }

                .doc-uploader__hint {
                    background: #fff;
                    margin: 15px 0;
                    width: 50%;
                    height: 200px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    border-radius: 10px;
                    border: 2px dashed #ccc;
                    cursor: pointer;
                }
            </style>
            <div class="donee_right_column">
                <div class="donee_right_column_wrapper">
                    <div class="sign_in_button_wrapper sign_in_button_wrapper_flex_css">
                        <span>9 of 10</span>
                        <!-- <a href="#">Sign Up</a> -->
                    </div>
                    <div class="fundraising">
                        <?php if ($row['heading_ten_2']) { ?>
                            <h1 class="fundraising"><?php echo $row['heading_ten_2']; ?></h1>
                        <?php } ?>
                    </div>

                    <div class="supporting_documentation_wrapper">
                        <div id="step10_docs_container"></div>
                        <!-- Hidden template -->
                        <div id="step10_docs_template" style="display:none">
                            <div class="docblock" data-key="">
                                <h3 class="docblock__title mb-3"></h3>
                                <div class="supporting_documentation_tabs_wrapper"
                                    style=" display: block; width: 50%; ">
                                    <div class="supporting_documentation_tab supporting_documentation_tab_active"
                                        id="tab_two" style="width: auto;">
                                        Upload Bill (Below) <span class="text-danger" id="text_danger_two">*</span>
                                    </div>

                                </div>
                                <div class="doc-uploader">
                                    <!-- Click area -->
                                    <div class="doc-uploader__trigger" tabindex="0" role="button">
                                        <div class="doc-uploader__hint">
                                            <div class="doc-uploader__preview">Click to upload image/PDF</div>
                                        </div>
                                    </div>

                                    <!-- Hidden file input (per block) -->
                                    <input class="doc-uploader__file" type="file" accept=".jpg,.jpeg,.png,.pdf" hidden>

                                    <!-- Per-block hidden URL target -->
                                    <input class="doc-uploader__url" type="hidden">
                                    <!-- Optional per-block status -->
                                    <div class="doc-uploader__status" style="display:none"></div>
                                </div>
                                <hr class="my-4">
                            </div>
                        </div>
                    </div>
                    <div class="last_next_button_wrapper sign_in_button_wrapper_flex_css">
                        <a href="#Step_9_section" class="step_2_next step_buttons_back back" data-c_step="10">Back</a>
                        <div class="next_button_wrapper">
                            <a href="#Step_11_section" class="back_to_step_3_from_4 step_buttons next"
                                data-c_step="10">Next</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="donee_section" id="Step_11_section">
        <div class="donee_section_wrapper">
            <div class="donee_left_column">
                <div class="donee_logo_wrapper">
                    <a href="index.php"><img src="assets/images/logo.png" alt=""></a>
                </div>
                <div class="text_content_wrapper">
                    <h3><?php echo $row['heading_eleven']; ?></h3>
                    <p><?php echo html_entity_decode($row['content_eleven']); ?></p>
                </div>
                <div class="vector_image_wrapper">
                    <?php
                    if ($row['image_eleven']) {
                        ?>
                        <img src="portal/<?php echo $row['image_eleven']; ?>" alt="">
                        <?php
                    } else {
                        ?>
                        <img src="https://placehold.co/400x400">
                        <?php
                    }
                    ?>

                </div>
            </div>
            <div class="donee_right_column">
                <div class="donee_right_column_wrapper">
                    <div class="sign_in_button_wrapper sign_in_button_wrapper_flex_css">
                        <span>10 of 10</span>
                    </div>


                    <div class="supporting_documentation_wrapper"
                        style="max-height:100%;overflow-y:auto;height:100%;min-height:60%;">
                        <div style="display: none;">
                            <table width='100%'>
                                <tr>
                                    <th colspan="4" style="border:1px solid #e9e9e9;padding:10px;text-align:center"
                                        align='center'>Signature</th>
                                </tr>
                                <tr>
                                    <td colspan="4" style="border:1px solid #e9e9e9;padd+ng:10px;">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <style>
                                                    canvas {
                                                        border: 1px solid #000;
                                                        margin-top: 20px;
                                                    }

                                                    #saveButton,
                                                    #clearButton {
                                                        margin-top: 20px;
                                                    }

                                                    #savedImage {
                                                        display: none;
                                                        /* Hidden initially */
                                                    }

                                                    #savedImg {
                                                        margin-top: 20px;
                                                    }
                                                </style>
                                                <h3><?php echo $row['heading_eleven_2']; ?></h3>
                                                <?php if ($row['content_eleven_2']) { ?>
                                                    <p><?php echo $row['content_eleven_2']; ?></p>
                                                <?php } ?>

                                                <canvas id="drawingCanvas" width="500" height="400"></canvas>
                                                <br>
                                                <button id="saveButton" class="btn btn-outline-primary mb-3">Save
                                                    Drawing</button>
                                                <button id="clearButton" class="btn btn-outline-dark mb-3">Clear
                                                    Drawing</button>
                                            </div>
                                            <div class="col-md-6">
                                                <!-- Image preview will be shown here -->
                                                <div id="savedImage">
                                                    <input type="hidden" name="signature" id="signature" hidden>
                                                    <input type="hidden" name="signature" id="pdf_downloading_id"
                                                        hidden>
                                                    <h3>Saved Signature:</h3>
                                                    <img id="savedImg" src="" alt="Saved Image" width="500"
                                                        style="width: 500px;height: 400px;border: 1px solid;" />
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="supporting_documentation_table_wrapper">
                            <!DOCTYPE html>
                            <html lang="en">

                            <head>
                                <meta charset="UTF-8">
                                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                                <title>Fundraiser Authorization & HIPAA Consent Agreement</title>
                                <style>
                                    .section {
                                        margin-bottom: 20px;
                                    }

                                    .data-field {
                                        display: inline-block;
                                        width: 300px;
                                        border-bottom: 1px solid #000;
                                        margin-left: 10px;
                                        vertical-align: bottom;
                                    }

                                    .initials {
                                        margin: 20px 0;
                                        font-weight: bold;
                                    }

                                    .checkbox {
                                        display: inline-block;
                                        width: 20px;
                                        height: 20px;
                                        border: 1px solid #000;
                                        margin-right: 10px;
                                        vertical-align: middle;
                                    }

                                    .print-button {
                                        background-color: #4CAF50;
                                        color: white;
                                        padding: 10px 20px;
                                        border: none;
                                        border-radius: 4px;
                                        cursor: pointer;
                                        margin-top: 20px;
                                    }

                                    .print-button:hover {
                                        background-color: #45a049;
                                    }

                                    .initial-input {
                                        width: 110px;
                                        display: inline-block;
                                        border: 1px solid #ccc;
                                        padding: 2px 6px;
                                        border-radius: 4px;
                                    }

                                    .initial-missing {
                                        border-color: #e74c3c !important;
                                    }

                                    .sigpad {
                                        max-width: 520px;
                                    }

                                    #sig_preview img {
                                        max-height: 120px;
                                        border: 1px solid #ddd;
                                        max-width: 500px;
                                        border-bottom: 1px solid;
                                    }

                                    input.initial-input,
                                    #auth_full_name,
                                    #auth_email,
                                    #patientName,
                                    #patientDOB,
                                    #healthcareProvider,
                                    #auth_phone {
                                        width: 300px;
                                        background: transparent !important;
                                        border: navajowhite;
                                        border-bottom: 1px solid;
                                        border-radius: 0;
                                        padding: 2px 6px;
                                    }

                                    @media print {

                                        .print-button,
                                        #sig_open_btn {
                                            display: none;
                                        }

                                        body {
                                            font-size: 12pt;
                                            color: #000;
                                        }
                                    }
                                </style>
                            </head>

                            <body>
                                <!-- <div id="review_application_pdf_non_medical">
                                    <h1>FUNDRAISER AUTHORIZATION AGREEMENT</h1>
                                    <p id="campaignCategory"></p>
                                    <p>This Fundraiser Authorization Agreement (“Agreement”) is made by and between
                                        EverGrace Financial LLC (“EverGrace”), a limited liability company providing
                                        third-party fundraising and bill verification services, and the undersigned
                                        individual or authorized representative of the individual creating a fundraiser
                                        on the EverGrace platform (“User,” “You,” or “Your”).</p>
                                    <p>This Agreement applies to all <span class="medCampaignName"></span> hosted on the EverGrace
                                        platform.</p>

                                    <div class="section">
                                        <h2>1. PURPOSE OF AGREEMENT</h2>
                                        <p>By signing this Agreement, you:</p>
                                        <ul>
                                            <li>Affirm that you are either (a) the individual responsible for paying the
                                                bill or expense, or (b) someone authorized by that individual to create
                                                a campaign on their behalf;</li>
                                            <li>Grant EverGrace Financial LLC permission to:</li>
                                            <ul>
                                                <li>Review and verify submitted documentation (e.g., bills, invoices,
                                                    quotes, estimates, legal fees, funeral costs, disaster-related
                                                    repairs, etc.);</li>
                                                <li>Communicate with third parties as needed to validate the legitimacy
                                                    of the expense;</li>
                                                <li>Approve or reject campaigns at its sole discretion based on
                                                    accuracy, completeness, or suspicion of fraud;</li>
                                                <li>Request additional documentation or clarification at any time;</li>
                                                <li>Remove or cancel campaigns if they are found to contain inaccurate,
                                                    unverifiable, or misleading information;</li>
                                                <li>Refund donors if a campaign is canceled or found to be in violation
                                                    of platform guidelines.</li>
                                            </ul>
                                        </ul>
                                        <p class="initials">Initial here: <span class="initial-placeholder"
                                                data-initial-key="para1">Initial here</span></p>
                                    </div>

                                    <div class="section">
                                        <h2>2. DOCUMENTATION VERIFICATION & COMMUNICATION CONSENT</h2>
                                        <p>You authorize EverGrace Financial LLC to contact and communicate with:</p>
                                        <ul>
                                            <li>Vendors, service providers, landlords, legal offices, government
                                                agencies, or other third parties relevant to the billed expense.</li>
                                        </ul>
                                        <p>We may request and confirm:</p>
                                        <ul>
                                            <li>The validity of the document(s) you submit;</li>
                                            <li>Outstanding amounts, payment deadlines, or service terms;</li>
                                            <li>That you are either the responsible party or are acting with permission
                                                from the responsible party.</li>
                                        </ul>
                                        <p>You acknowledge that campaigns are not published or active until EverGrace
                                            completes its verification process. Until that time, campaigns remain in a
                                            pending status and may be edited, paused, or deleted.</p>
                                        <p class="initials">Initial here: <span class="initial-placeholder"
                                                data-initial-key="para2">Initial here</span></p>
                                    </div>

                                    <div class="section">
                                        <h2>3. NO FUND TRANSFER TO USER</h2>
                                        <p>Funds raised through EverGrace are held in escrow and will be paid directly
                                            to verified third parties (e.g., vendors, landlords, service providers,
                                            attorneys, etc.) on your behalf.</p>
                                        <p>You will not receive funds personally or into a personal account, and you
                                            waive any right to receive contributions directly.</p>
                                        <p class="initials">Initial here: <span class="initial-placeholder"
                                                data-initial-key="para3">Initial here</span></p>
                                    </div>

                                    <div class="section">
                                        <h2>4. MISREPRESENTATION & LIABILITY</h2>
                                        <p>If you submit false, misleading, or unauthorized information, or impersonate
                                            another individual without permission, you accept full legal and financial
                                            liability. You agree to indemnify and hold harmless EverGrace Financial LLC,
                                            its agents, directors, officers, and affiliates from any claims arising out
                                            of:</p>
                                        <ul>
                                            <li>Your misuse of the platform;</li>
                                            <li>Fraudulent campaigns;</li>
                                            <li>Unauthorized fundraising on behalf of another person or entity;</li>
                                            <li>Submission of falsified or altered documents.</li>
                                        </ul>
                                        <p>EverGrace reserves the right to pursue legal action if fraud is suspected or
                                            proven.</p>
                                        <p class="initials">Initial here: <span class="initial-placeholder"
                                                data-initial-key="para4">Initial here</span></p>
                                    </div>

                                    <div class="section">
                                        <h2>5. PRIVACY, PUBLICITY & SHARING</h2>
                                        <p>You may designate your campaign as private or public. If public, you consent
                                            to the distribution of your campaign via email, social media, and
                                            third-party platforms.</p>

                                        <p>You may request edits or deletion of your campaign only through the
                                            platform's approved user dashboard. EverGrace reserves the right to retain
                                            campaign information for compliance, audit, and fraud prevention purposes.
                                        </p>

                                        <p class="initials">Initial here: <span class="initial-placeholder"
                                                data-initial-key="para5">Initial here</span></p>
                                    </div>

                                    <div class="section" id="HipaaAuthSection6">
                                        <h2>6. HIPAA AUTHORIZATION TO DISCLOSE PROTECTED HEALTH INFORMATION</h2>
                                        <p>This section complies with the Health Insurance Portability and Accountability Act (HIPAA), and authorizes EverGrace Financial LLC to verify medical bills and conditions related to your campaign.</p>
                                        
                                        <h4>Authorization to Disclose Health Information under HIPAA</h4> 

                                        <p>By signing below, I authorize the use and disclosure of my protected health information as described below:</p>

                                        <ul>
                                            <li>
                                                <p>
                                                    <label style="float: left; font-weight: 600;">Patient Name:</label>
                                                    <input type="text" id="patientName" autocomplete="name"placeholder="Click here to enter...">
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <label style="float: left; font-weight: 600;">Date Of Birth:</label>
                                                    <input type="date" id="patientDOB" placeholder="Click here to enter...">
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <label style="float: left; font-weight: 600;">Name of Healthcare Provider/Hospital/Facility Authorized to Disclose Information:</label><br>
                                                    <input type="text" id="healthcareProvider" placeholder="Click here to enter...">
                                                </p>
                                            </li>
                                            <li style="font-weight: 600;">Name of Person or Entity Authorized to Receive Information:EverGrace Financial LLC</li>
                                            <li style="font-weight: 600;">Description of Information to be Disclosed: </li><p>Medical records, billing statements, diagnosis and treatment records related to the condition for which funds are being raised, including insurance claim history and balances due.</p>

                                            <li style="font-weight: 600;">Purpose of Disclosure:</li> <p>To verify the legitimacy of the fundraiser and associated bills.</p> 

                                            <li style="font-weight: 600;">Expiration Date or Event: </li><p>One (1) year from the date signed below, or upon written revocation.</p> 
                                        </ul>

                                        <h5>Patient Rights:</h5>
                                        <ul>
                                            <li>I understand that I may revoke this authorization at any time in writing.</li>
                                            <li>I understand that treatment, payment, enrollment, or eligibility for benefits is not conditioned on signing this form.</li>
                                            <li>I understand that information disclosed may be subject to redisclosure by EverGrace Financial LLC and may no longer be protected by HIPAA.</li>
                                            <li>I understand that I may request a copy of this signed Authorization.ss</li>
                                        </ul>

                                        <p class="initials">Initial here: <span class="initial-placeholder"
                                                data-initial-key="para6">Initial here</span></p>
                                    </div>

                                    <div class="section">
                                        <h2>SIGNATURE PAGE</h2>
                                        <p><label style="float: left;">User / Responsible Party Full Name:
                                            </label><input type="text" id="auth_full_name" autocomplete="name"
                                                placeholder="Click here to enter..."></p>
                                        <p><label style="float: left;">Email: </label><input type="email"
                                                id="auth_email" autocomplete="email"
                                                placeholder="Click here to enter..."></p>
                                        <p><label style=" float: left; ">Phone Number: </label><input type="tel"
                                                id="auth_phone" autocomplete="tel" placeholder="Click here to enter...">
                                        </p>
                                        <p>Signature of User or Authorized Representative: </p>
                                        <div class="mt-3" id="signature_block">
                                            <button type="button" id="sig_open_btn" class="btn btn-primary btn-sm">Add
                                                Signature here</button>
                                            <input type="hidden" id="signature_data_url">
                                            <div id="sig_preview" class="mt-2"></div>

                                            <div id="sig_pad_wrap" class="sigpad d-none mt-2">
                                                <canvas id="sig_canvas" width="500" height="180"
                                                    style="border:1px solid #000;border-radius:6px;"></canvas>
                                                <div class="mt-2">
                                                    <button type="button" id="sig_clear_btn"
                                                        class="btn btn-light btn-sm">Clear</button>
                                                    <button type="button" id="sig_save_btn"
                                                        class="btn btn-success btn-sm">Save Signature</button>
                                                    <button type="button" id="sig_cancel_btn"
                                                        class="btn btn-outline-secondary btn-sm">Cancel</button>
                                                </div>
                                            </div>
                                        </div>
                                        <p>Date: <span class="data-field"><?php echo date('m/d/Y'); ?></span></p>
                                        <div class="mt-3">
                                            <label class="me-4">
                                                <input type="checkbox" id="affirm_responsible"> I affirm that I am the
                                                individual responsible for the expense.
                                            </label>
                                            <br />
                                            <label>
                                                <input type="checkbox" id="affirm_authorized"> I affirm that I am
                                                authorized to create this fundraiser on behalf of the responsible
                                                individual.
                                            </label>
                                        </div>
                                        <p class="initials">Initial here to confirm that you have reviewed and agree to
                                            all pages of this Agreement: <span class="initial-placeholder"
                                                data-initial-key="para12">Initial here</span></p>
                                    </div>

                                </div> -->
                                
                                <?php
                                    $signature_page = mysqli_query($conn,"SELECT * FROM signature_page WHERE id=1");
                                    $signature_page_data = mysqli_fetch_assoc($signature_page);
                                    echo html_entity_decode($signature_page_data['content']);
                                ?>

                                <div id="review_application_pdf" style="display:none">
                                    <h1>Fundraiser Authorization & HIPAA Consent Agreement</h1>
                                    <p>(Medical Campaigns Only)</p>
                                    <p>This Fundraiser Authorization & HIPAA Consent Agreement (“Agreement”) is made by
                                        and between EverGrace Financial LLC (“EverGrace”), a limited liability company
                                        providing third-party fundraising and bill verification services, and the
                                        undersigned individual or authorized representative of the individual creating a
                                        fundraiser on the EverGrace platform (“User,” “You,” or “Your”).</p>
                                    <p>This Agreement applies specifically to Medical Campaigns on the EverGrace
                                        platform and includes a HIPAA Authorization form.</p>

                                    <div class="section">
                                        <h2>1. PURPOSE OF AGREEMENT</h2>
                                        <p>By signing this Agreement, you:</p>
                                        <ul>
                                            <li>Affirm that you are either (a) the individual responsible for paying the
                                                medical bills or (b) someone authorized by that individual to create a
                                                campaign on their behalf.</li>
                                            <li>Grant EverGrace Financial LLC full permission to:</li>
                                            <ul>
                                                <li>Verify your submitted bills with providers and institutions;</li>
                                                <li>Collect and disclose health information;</li>
                                                <li>Pay medical bills directly to providers using funds raised;</li>
                                                <li>Reject or remove any fundraiser based on unverifiable, inaccurate,
                                                    incomplete, or suspicious information;</li>
                                                <li>Request additional documentation at any time;</li>
                                                <li>Cancel campaigns prior to or during fundraising at our sole
                                                    discretion;</li>
                                                <li>Return funds to donors if a campaign is canceled or rejected.</li>
                                            </ul>
                                        </ul>
                                        <p class="initials">Initial here: <span class="initial-placeholder"
                                                data-initial-key="para6">Initial here</span></p>
                                    </div>

                                    <div class="section">
                                        <h2>2. DISCLOSURE & VERIFICATION CONSENT</h2>
                                        <p>You authorize EverGrace Financial LLC to contact and communicate with:</p>
                                        <ul>
                                            <li>Medical providers (including hospitals, clinics, individual
                                                practitioners);</li>
                                            <li>Billing departments;</li>
                                            <li>Insurance providers;</li>
                                            <li>Payment processors or third parties involved in the billing process.
                                            </li>
                                        </ul>
                                        <p>EverGrace will request and confirm the following:</p>
                                        <ul>
                                            <li>Your identity and relationship to the bill;</li>
                                            <li>Account numbers, invoice amounts, billing dates, and due amounts;</li>
                                            <li>Medical conditions associated with the bill (where applicable);</li>
                                            <li>Any supporting documentation necessary for validation.</li>
                                        </ul>
                                        <p>You acknowledge that campaigns are not approved until EverGrace completes
                                            this verification process and explicitly publishes your fundraiser. Until
                                            such time, campaigns remain pending and may be edited, rejected, or deleted
                                            at our discretion.</p>
                                        <p class="initials">Initial here: <span class="initial-placeholder"
                                                data-initial-key="para7">Initial here</span></p>
                                    </div>

                                    <div class="section">
                                        <h2>3. NO FUND TRANSFER TO USER</h2>
                                        <p>All funds raised via EverGrace are held in escrow and will be paid directly
                                            to verified service providers on your behalf. You will not receive funds
                                            into a personal account, and you waive any claim to direct receipt of donor
                                            contributions.</p>
                                        <p class="initials">Initial here: <span class="initial-placeholder"
                                                data-initial-key="para8">Initial here</span></p>
                                    </div>

                                    <div class="section">
                                        <h2>4. MISREPRESENTATION & LIABILITY</h2>
                                        <p>If you submit information about another person without their consent, or
                                            submit fraudulent, misleading, or inaccurate information, you accept full
                                            liability for damages, including legal and criminal consequences. You also
                                            agree to indemnify and hold harmless EverGrace Financial LLC, its employees,
                                            directors, agents, and affiliates.</p>
                                        <p>EverGrace is not liable for:</p>
                                        <ul>
                                            <li>Inaccuracies in submitted documentation;</li>
                                            <li>Delays in verification;</li>
                                            <li>Campaigns created without valid third-party authorization.</li>
                                        </ul>
                                        <p class="initials">Initial here: <span class="initial-placeholder"
                                                data-initial-key="para9">Initial here</span></p>
                                    </div>

                                    <div class="section">
                                        <h2>5. PRIVACY, PUBLICITY & SHARING</h2>
                                        <p>You control whether your campaign profile is private or public. If public,
                                            you consent to the sharing of your campaign by other users across social
                                            platforms. You may modify, request deletion, or make other account changes
                                            only through EverGrace’s approved platform processes.</p>
                                        <p class="initials">Initial here: <span class="initial-placeholder"
                                                data-initial-key="para10">Initial here</span></p>
                                    </div>

                                    <div class="section" id="HipaaAuthSection6PDF">
                                        <h2>6. HIPAA AUTHORIZATION TO DISCLOSE PROTECTED HEALTH INFORMATION</h2>
                                        <p>This section complies with the Health Insurance Portability and
                                            Accountability Act (HIPAA), and authorizes EverGrace Financial LLC to verify
                                            medical bills and conditions related to your campaign.</p>
                                        <h3>Authorization to Disclose Health Information under HIPAA</h3>
                                        <p>By signing below, I authorize the use and disclosure of my protected health
                                            information as described below:</p>
                                        <p>Patient Name: <span class="data-field" id="patient_name"></span></p>
                                        <p>Date of Birth: <span class="data-field" id="patient_dob"></span></p>
                                        <p>Name of Healthcare Provider/Hospital/Facility Authorized to Disclose
                                            Information: <span class="data-field" id="company_name_pdfff"></span></p>
                                        <p>Name of Person or Entity Authorized to Receive Information: EverGrace
                                            Financial LLC</p>
                                        <p>Description of Information to be Disclosed: Medical records, billing
                                            statements, diagnosis and treatment records related to the condition for
                                            which funds are being raised, including insurance claim history and balances
                                            due.</p>
                                        <p>Purpose of Disclosure: To verify the legitimacy of the fundraiser and
                                            associated bills.</p>
                                        <p>Expiration Date or Event: One (1) year from the date signed below, or upon
                                            written revocation.</p>
                                        <p>Patient Rights:</p>
                                        <ul>
                                            <li>I understand that I may revoke this authorization at any time in
                                                writing.</li>
                                            <li>I understand that treatment, payment, enrollment, or eligibility for
                                                benefits is not conditioned on signing this form.</li>
                                            <li>I understand that information disclosed may be subject to redisclosure
                                                by EverGrace Financial LLC and may no longer be protected by HIPAA.</li>
                                            <li>I understand that I may request a copy of this signed Authorization.
                                            </li>
                                        </ul>
                                        <p class="initials">Initial here: <span class="initial-placeholder"
                                                data-initial-key="para11">Initial here</span></p>
                                    </div>
                                    <br><br>
                                    <div class="section">
                                        <h2>SIGNATURE PAGE</h2>
                                        <p>Patient / User Full Name: <span class="data-field"
                                                id="patient_name_two"></span></p>
                                        <p>Email: <span class="data-field" id="patient_email"></span></p>
                                        <p>Phone Number: <span class="data-field" id="patient_phone"></span></p>
                                        <p>Signature of Patient or Authorized Representative: <span
                                                class="data-field"><img id="savedImg_seven" src="" alt="Saved Image"
                                                    width="500" style="width:100px;" /></span></p>
                                        <p>Date: <span class="data-field"><?php echo date('d/m/Y') ?></span></p>
                                        <p><span class="checkbox">X</span> I affirm that I am the patient.</p>
                                        <p><span class="checkbox">X</span> I affirm that I am the authorized
                                            representative of the patient and have permission to submit this fundraiser.
                                        </p>
                                        <p class="initials">Initial here to confirm that you have reviewed and agree to
                                            all pages of this Agreement: <span class="data-field"><img
                                                    id="savedImg_eight" src="" alt="Saved Image" width="500"
                                                    style="width:100px;" /></span></p>
                                    </div>
                                </div>
                            </body>

                            </html>
                            <table id="review_application" width='100%' style="display:none;">
                                <tr>
                                    <th colspan="4" style="border:1px solid #e9e9e9;padding:10px;text-align:center"
                                        align='center'>cover photo</th>

                                </tr>
                                <tr>

                                    <td colspan="4" id="cover_photo_pdf" style="border:1px solid #e9e9e9;padding:10px;">
                                    </td>
                                </tr>
                                <tr>
                                    <th colspan="2" style="border:1px solid #e9e9e9;padding:5px;"
                                        style="border:1px solid #e9e9e9;padding:10px;">Where will the funds go?</th>
                                    <td colspan="2" id="Location_for_funds_pdf"
                                        style="border:1px solid #e9e9e9;padding:10px;"></td>
                                </tr>
                                <tr>
                                    <th colspan="2" style="border:1px solid #e9e9e9;padding:10px;">What best describes
                                        why you're fundraising?</th>
                                    <td colspan="2" id="What_best_describes_why_you_are_fundraising_pdf"
                                        style="border:1px solid #e9e9e9;padding:10px;"></td>
                                </tr>
                                <tr>
                                    <th colspan="2" style="border:1px solid #e9e9e9;padding:10px;">Who are you
                                        fundraising for?</th>
                                    <td colspan="2" id="Who_are_you_fundraising_for_pdf"
                                        style="border:1px solid #e9e9e9;padding:10px;"></td>
                                </tr>
                                <tr>
                                    <th colspan="2" style="border:1px solid #e9e9e9;padding:10px;">Target Amount</th>
                                    <td colspan="2" id="Target_Amount_pdf"
                                        style="border:1px solid #e9e9e9;padding:10px;"></td>
                                </tr>


                                <tr>
                                    <th colspan="2" style="border:1px solid #e9e9e9;padding:10px;">Youtube Link</th>
                                    <td colspan="2" id="Youtube_Link_pdf"
                                        style="border:1px solid #e9e9e9;padding:10px;"></td>
                                </tr>
                                <tr>
                                    <th style="border:1px solid #e9e9e9;padding:10px;">Tell your story</th>
                                    <td colspan="3" id="Tell_your_story_pdf"
                                        style="border:1px solid #e9e9e9;padding:10px;"></td>
                                </tr>
                                <tr>
                                    <th style="border:1px solid #e9e9e9;padding:10px;">Give your fundraiser a title</th>
                                    <td colspan="3" id="Give_your_fundraiser_a_title_pdf"
                                        style="border:1px solid #e9e9e9;padding:10px;"></td>
                                </tr>
                                <tr>
                                    <th style="border:1px solid #e9e9e9;padding:10px;">Religion</th>
                                    <th style="border:1px solid #e9e9e9;padding:10px;">University</th>
                                    <th colspan="2" style="border:1px solid #e9e9e9;padding:10px;">Interest</th>

                                </tr>
                                <tr>
                                    <td style="border:1px solid #e9e9e9;padding:10px;" id="Religion_pdf"></td>
                                    <td style="border:1px solid #e9e9e9;padding:10px;" id="University_pdf"></td>
                                    <td colspan="2" style="border:1px solid #e9e9e9;padding:10px;" id="Interest_pdf">
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="4">
                                        <table style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th colspan="4"
                                                        style="text-align:center;border:1px solid #e9e9e9;padding:10px;">
                                                        Confirm Bill</th>
                                                </tr>
                                                <tr>
                                                    <th style="border:1px solid #e9e9e9;padding:10px;">Company Name</th>
                                                    <th style="border:1px solid #e9e9e9;padding:10px;">Address</th>
                                                    <th style="border:1px solid #e9e9e9;padding:10px;">Email</th>
                                                    <th style="border:1px solid #e9e9e9;padding:10px;">Phone</th>

                                                </tr>
                                            </thead>
                                            <tbody id="Confirm_Bill_data_wrapper_pdf">
                                                <tr>
                                                    <td id="confirm_bill_company_name"
                                                        style="border:1px solid #e9e9e9;padding:10px;"></td>
                                                    <td id="confirm_bill_address"
                                                        style="border:1px solid #e9e9e9;padding:10px;"></td>
                                                    <td id="confirm_bill_email"
                                                        style="border:1px solid #e9e9e9;padding:10px;"></td>
                                                    <td id="confirm_bill_phone"
                                                        style="border:1px solid #e9e9e9;padding:10px;"></td>
                                                </tr>

                                            </tbody>


                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <th colspan="4" style="text-align:center;border:1px solid #e9e9e9;padding:10px;">
                                        Donee Information</th>
                                </tr>
                                <tr>
                                    <th style="border:1px solid #e9e9e9;padding:10px;">First Name</th>
                                    <th style="border:1px solid #e9e9e9;padding:10px;">Last Name</th>
                                    <th style="border:1px solid #e9e9e9;padding:10px;">Account No</th>
                                    <th style="border:1px solid #e9e9e9;padding:10px;">Date Of Birth</th>

                                </tr>
                                <tr>
                                    <td style="border:1px solid #e9e9e9;padding:10px;" id="first_name_pdf"></td>
                                    <td style="border:1px solid #e9e9e9;padding:10px;" id="last_name_pdf"></td>
                                    <td style="border:1px solid #e9e9e9;padding:10px;" id="account_no_pdf"></td>
                                    <td style="border:1px solid #e9e9e9;padding:10px;" id="date_of_birth_pdf"></td>
                                </tr>

                                <tr>
                                    <th colspan="2" style="border:1px solid #e9e9e9;padding:10px;">Email</th>
                                    <th colspan="2" style="border:1px solid #e9e9e9;padding:10px;">Phone</th>

                                </tr>
                                <tr>
                                    <td colspan="2" style="border:1px solid #e9e9e9;padding:10px;" id="Email_pdf"></td>
                                    <td colspan="2" style="border:1px solid #e9e9e9;padding:10px;" id="Phone_pdf"></td>
                                </tr>
                                <tr>
                                    <th colspan="4" style="text-align:center;border:1px solid #e9e9e9;padding:10px;">
                                        Supporting Documentation</th>
                                </tr>
                                <tr>
                                    <td colspan="4">
                                        <table width="100%">
                                            <tr>
                                                <th style="border:1px solid #e9e9e9;padding:10px;">Bill ID Number</th>
                                                <th style="border:1px solid #e9e9e9;padding:10px;">Name of the Bill
                                                    Holder</th>
                                                <th style="border:1px solid #e9e9e9;padding:10px;">Billing Address</th>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid #e9e9e9;padding:10px;"
                                                    id="Bill_ID_Number_pdf"></td>
                                                <td style="border:1px solid #e9e9e9;padding:10px;"
                                                    id="Name_of_the_Bill_Holder_pdf"></td>
                                                <td style="border:1px solid #e9e9e9;padding:10px;"
                                                    id="Billing_Address_pdf"></td>
                                            </tr>
                                            <tr>
                                                <th style="border:1px solid #e9e9e9;padding:10px;">Amount Due</th>
                                                <th style="border:1px solid #e9e9e9;padding:10px;">Due Date</th>
                                                <th style="border:1px solid #e9e9e9;padding:10px;">Past Due Date</th>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid #e9e9e9;padding:10px;" id="Amount_Due_pdf">
                                                </td>
                                                <td style="border:1px solid #e9e9e9;padding:10px;" id="Due_Date_pdf">
                                                </td>
                                                <td style="border:1px solid #e9e9e9;padding:10px;"
                                                    id="Past_Due_Date_pdf"></td>
                                            </tr>
                                            <tr>
                                                <th style="border:1px solid #e9e9e9;padding:10px;">Account Number</th>
                                                <td colspan="3" style="border:1px solid #e9e9e9;padding:10px;"
                                                    id="Account_Information_pdf"></td>
                                            </tr>

                                            <tr>

                                                <td colspan="4" style="border:1px solid #e9e9e9;padding:10px;"
                                                    id="Upload_the_Bill_Directly_pdf"></td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>


                    </div>
                    <div class="last_next_button_wrapper sign_in_button_wrapper_flex_css">
                        <a href="#Step_10_section" class="step_2_next step_buttons_back back" data-c_step="11">Back</a>
                        <div class="next_button_wrapper">
                            <a href="#Step_12_section" class="back_to_step_3_from_4 step_buttons next"
                                data-c_step="11">Next</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>



    <section class="donee_section" id="Step_12_section">
        <div class="donee_section_wrapper">
            <div class="donee_left_column">
                <div class="donee_logo_wrapper">
                    <a href="index.php"><img src="assets/images/logo.png" alt=""></a>
                </div>
                <div class="text_content_wrapper">
                    <h3><?php echo $row['heading_tweleve']; ?></h3>
                    <p><?php echo html_entity_decode($row['content_tweleve']); ?></p>
                </div>
                <div class="vector_image_wrapper">
                    <?php
                    if ($row['image_tweleve']) {
                        ?>
                        <img src="portal/<?php echo $row['image_tweleve']; ?>" alt="">
                        <?php
                    } else {
                        ?>
                        <img src="https://placehold.co/400x400">
                        <?php
                    }
                    ?>

                </div>
            </div>
            <div class="donee_right_column">
                <div class="donee_right_column_wrapper">
                    <div class="sign_in_button_wrapper sign_in_button_wrapper_flex_css">
                    </div>


                    <div class="thanks_for_signing_up_wrapper">
                        <!-- <h4>Thanks for signing up! Here’s what happens next.</h4> -->
                        <h4><?php echo $row['heading_tweleve_2']; ?></h4>
                        <?php echo html_entity_decode($row['content_tweleve_2']); ?>
                        <!-- <ul>
                            <li>
                                <b>Review Process –</b> We’ll verify the details you’ve submitted.
                            </li>
                            <li>
                                <b>Approval & Publishing –</b> Once approved, your fundraiser will go live.
                            </li>
                            <li>
                                <b>Notifications – </b>You’ll receive an email update when the status changes.
                            </li>
                        </ul> -->
                        <p>Download your DocuSign here: <a href="#" style="color: #F00;"
                                id="review_application_btn">Click to Download</a></p>


                    </div>
                    <div class="last_next_button_wrapper sign_in_button_wrapper_flex_css">
                        <!-- <a href="#Step_11_section" class="step_2_next step_buttons_back back" data-c_step="12">Back</a> -->
                        <div class="next_button_wrapper">
                            <a href="#" class="back_to_step_3_from_4 step_buttons next" data-c_step="12">Go to your
                                profile</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
    include('inc/footer_links.php');


    ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
    <script src="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.js"></script>

    <script>

        // === CONFIG ===
        const ENDPOINT = 'inc/functions.php'; // adjust to '../inc/functions.php' if needed

        // === LocalStorage helpers ===
        function getGallery() { try { return JSON.parse(localStorage.getItem('gallery') || '[]'); } catch (e) { return []; } }
        function setGallery(arr) { localStorage.setItem('gallery', JSON.stringify(arr || [])); }

        // Ensure every item has {id, url, filename, edited, updatedAt}
        function normalizeGallery() {
            let g = getGallery();
            let changed = false;
            g = g.map(it => {
                const out = { ...it };
                if (!out.id) { out.id = (Math.random().toString(16).slice(2, 10) + Date.now().toString(16)); changed = true; }
                if (!out.url) return it;
                if (!out.filename) { out.filename = out.url.split('?')[0].split('/').pop() || ''; changed = true; }
                if (typeof out.edited !== 'boolean') { out.edited = false; changed = true; }
                if (!out.updatedAt) { out.updatedAt = Date.now(); changed = true; }
                return out;
            });
            if (changed) setGallery(g);
            return g;
        }

        // === Card template used EVERYWHERE (fresh + from LS) ===
        function renderCard(item) {
            const col = document.createElement('div');
            col.className = 'col';
            col.dataset.id = item.id || '';
            col.dataset.filename = item.filename || '';
            // _blob is only used before upload; keep null for LS-loaded items
            col._blob = null;

            col.innerHTML = `
                <div class="card h-100">
                <img class="card-img-top" src="${item.url}" alt="${item.name || ''}">
                <div class="card-body p-2 d-flex justify-content-between align-items-center">
                    <span class="file-state badge ${item.edited ? 'bg-warning' : 'bg-secondary'}">
                    ${item.edited ? 'Edited' : 'Stored'}
                    </span>
                    <div class="btn-group">
                    <button class="btn btn-sm btn-outline-primary btn-edit" type="button"><i class="bi bi-pencil-square"></i></button>
                    <button class="btn btn-sm btn-outline-danger btn-remove" type="button"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
                </div>`;
            return col;
        }

        async function fetchBlobOrNull(url) {
            try {
                const abs = url.startsWith('http') ? url : new URL(url, window.location.origin).toString();
                const res = await fetch(abs, { cache: 'no-store' });
                if (!res.ok) throw new Error(`HTTP ${res.status}`);
                return await res.blob();
            } catch (e) {
                console.warn('fetchBlobOrNull failed:', e, 'url=', url);
                return null;
            }
        }

        function renderGallery() {
            const wrap = document.getElementById('gallery');
            wrap.innerHTML = '';
            normalizeGallery().forEach(item => wrap.appendChild(renderCard(item)));
        }

        async function ensureCardBlobFromUrl(cardEl, url) {
            // load current image as blob so your openEditor can work
            const res = await fetch(url, { cache: 'no-store' });
            const blob = await res.blob();
            cardEl._blob = blob;
            return blob;
        }

        function dataURLtoBlob(dataUrl) {
            const parts = dataUrl.split(',');
            const mime = parts[0].match(/:(.*?);/)[1];
            const bin = atob(parts[1]);
            const len = bin.length;
            const u8 = new Uint8Array(len);
            for (let i = 0; i < len; i++) u8[i] = bin.charCodeAt(i);
            return new Blob([u8], { type: mime });
        }
        async function uploadPendingBlobs() {
            const $gallery = $('#gallery');
            const cards = [...$gallery.children()].filter(c => c._blob instanceof Blob);

            if (!cards.length) return;

            const fd = new FormData();
            fd.append('type', 'upload_files_to_server');
            cards.forEach((c, i) => fd.append('files[]', c._blob, `image_${i + 1}.jpg`));

            const res = await $.ajax({
                url: ENDPOINT, method: 'POST', data: fd, processData: false, contentType: false
            });
            const data = typeof res === 'string' ? JSON.parse(res) : res;
            if (!data.success || !Array.isArray(data.items)) { alert(data.message || 'Upload failed'); return; }

            // Merge LS with returned items
            const existing = normalizeGallery();
            const merged = existing.concat(
                data.items.map(it => ({
                    id: it.id,
                    url: it.url,
                    filename: it.url.split('?')[0].split('/').pop(),
                    name: it.name || '',
                    edited: false,
                    updatedAt: Date.now()
                }))
            );
            setGallery(merged);

            // Clear temp blobs and re-render to ensure buttons/badges are consistent
            cards.forEach(c => { c._blob = null; });
            renderGallery();
        }

        // Hook to your “Upload All” button and/or auto-upload on change
        $('#btnUploadAll').on('click', function () { uploadPendingBlobs().catch(console.error); });
        $('#filePicker').on('change', function () {
            // your existing addCard for previews...
            // [...this.files].forEach(addCard);
            // auto start upload
            uploadPendingBlobs().catch(console.error);
            this.value = '';
        });


        $(document).ready(function () {
            renderGallery();
        });



        const canvas = document.getElementById("drawingCanvas");
        const ctx = canvas.getContext("2d");

        let drawing = false;
        let currentImagePath = "";  // Variable to store the saved image path

        // Mouse events to draw
        canvas.addEventListener("mousedown", startDrawing);
        canvas.addEventListener("mousemove", draw);
        canvas.addEventListener("mouseup", stopDrawing);
        canvas.addEventListener("mouseout", stopDrawing);

        function startDrawing(e) {
            drawing = true;
            draw(e);  // Draw the first point when mouse is pressed
        }

        function draw(e) {
            if (!drawing) return;

            ctx.lineWidth = 5;
            ctx.lineCap = "round";
            ctx.strokeStyle = "black";

            const rect = canvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            ctx.lineTo(x, y);
            ctx.stroke();
        }

        function stopDrawing() {
            drawing = false;
            ctx.beginPath(); // Reset path to avoid lines being connected
        }

        // Save drawing to server
        document.getElementById("saveButton").addEventListener("click", function () {
            const imageData = canvas.toDataURL("image/png");

            // Send the image data to the server (PHP)
            fetch("plugins/drawing/save_drawing.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ image: imageData })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.imagePath) {
                        // Show the saved image below the canvas
                        currentImagePath = data.imageName;  // Store the path of the saved image
                        document.getElementById("signature").value = data.imagePath;
                        document.getElementById("savedImg").src = data.imagePath;
                        document.getElementById("savedImg_one").src = data.imagePath;
                        document.getElementById("savedImg_two").src = data.imagePath;
                        document.getElementById("savedImg_three").src = data.imagePath;
                        document.getElementById("savedImg_four").src = data.imagePath;
                        document.getElementById("savedImg_five").src = data.imagePath;
                        document.getElementById("savedImg_six").src = data.imagePath;
                        document.getElementById("savedImg_seven").src = data.imagePath;
                        document.getElementById("savedImg_eight").src = data.imagePath;
                        document.getElementById("savedImg_nine").src = data.imagePath;
                        document.getElementById("savedImg_ten").src = data.imagePath;
                        document.getElementById("savedImg_eleven").src = data.imagePath;
                        document.getElementById("savedImg_tweleve").src = data.imagePath;
                        document.getElementById("savedImg_thirteen").src = data.imagePath;
                        document.getElementById("savedImg_fourteen").src = data.imagePath;
                        document.getElementById("savedImg_fifteen").src = data.imagePath;
                        document.getElementById("savedImage").style.display = "block";  // Display the saved image container
                    } else {
                        alert("Error saving drawing.");
                    }
                })
                .catch(error => console.error('Error saving drawing:', error));
        });

        // Clear the canvas and delete the saved image from the server
        document.getElementById("clearButton").addEventListener("click", function () {
            // Clear the canvas
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            if (currentImagePath !== "") {
                // Send a request to the server to delete the saved image
                fetch("plugins/drawing/clear_drawing.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({ imagePath: currentImagePath })  // Send the path of the saved image to delete
                })
                    .then(response => response.json())
                    .then(data => {
                        console.log(data);
                        if (data.message) {
                            alert('Canvas cleared and saved image deleted!');
                            document.getElementById("savedImage").style.display = "none";  // Hide the saved image container
                            document.getElementById("signature").value = '';
                            currentImagePath = "";  // Reset the image path after deletion
                        }
                    })
                    .catch(error => console.error('Error clearing canvas:', error));
            }
        });
    </script>


    <script>
        $('#companies_search_data').hide();

        $(document).on('click', '.search_bill_issued_company_item', function (e) {
            e.preventDefault();
            var val = $(this).html();
            var id = $(this).data('id');
            $('#company_name_search').val(val);
            $('#company_name_dropdown').val(id)
            $('#companies_search_data').hide();
            $('#company_name').val('');
            $('#company_address').val('');
            $('#company_email').val('');
            $('#company_phone').val('');
            $('#company_website').val('');
        })

        $('#company_name_dropdown').on('change', function (e) {
            e.preventDefault();
            var val = $(this).val();
            $('#company_name').val('');
            $('#company_address').val('');
            $('#company_email').val('');
            $('#company_phone').val('');
            $('#company_website').val('');
        })

        $('#updateStory').on('click', function (e) {
            e.preventDefault();

            if (editorInstance) {
                var editorValue = editorInstance.getData().replace(/<\/?[^>]+(>|$)/g, "").trim();

                if (editorValue) {
                    $.ajax({
                        url: "ai-helper.php",
                        method: "POST",
                        dataType: "json", // Expect JSON from PHP
                        data: {
                            val: editorValue
                        },
                        success: function (response) {
                            if (response.rewritten_text) {
                                editorInstance.setData(response.rewritten_text);
                            } else if (response.error) {
                                alert("AI Error: " + response.error.message || "Unknown error");
                            } else {
                                alert("Unexpected response from server.");
                                console.log(response);
                            }
                        },
                        error: function (xhr, status, error) {
                            errorMessage = JSON.parse(xhr.responseText).error;
                            alert("Error: " + errorMessage);
                            console.error(JSON.parse(xhr.responseText).error);
                        }
                    });
                }
            }
        });

        document.getElementById('review_application_btn').addEventListener('click', function () {
            var download_id = $('#pdf_downloading_id').val();
            // Get the HTML content from the div with id 'review_application'
            var content = document.getElementById(download_id);

            // Configure the PDF settings (optional)
            var options = {
                filename: 'Evergrace_Docusign.pdf', // Specify the file name
                margin: 10, // Set margin around the content
                image: { type: 'jpeg', quality: 0.98 }, // Image quality setting
                html2canvas: { scale: 2 }, // Scale the canvas for higher resolution
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' } // PDF format and orientation
            };

            // Generate the PDF using html2pdf.js
            html2pdf()
                .from(content) // Content to be converted to PDF
                .set(options)  // Apply the options
                .save();       // Automatically download the generated PDF
        });

        function mapRecordToLocalStorage(resp) {
            if (!resp || resp.status !== 'success' || !resp.data) return;
            const d = resp.data;

            // ---- helpers ----
            const nowTs = Date.now();
            const toBasename = (u) => (u || '').split('/').pop() || '';
            const toId = (u) => {
                const base = toBasename(u);
                const ix = base.indexOf('_');
                return ix > 0 ? base.slice(0, ix) : (Math.random().toString(16).slice(2, 10) + Math.random().toString(16).slice(2, 10));
            };
            const toName = (u) => {
                const base = toBasename(u);
                const ix = base.indexOf('_');
                return ix > -1 ? base.slice(ix + 1) : base;
            };
            const toTitle = (s) => String(s || '').trim().replace(/\b\w/g, c => c.toUpperCase());

            // ---- gallery (array of objects: {id,url,filename,name,edited,updatedAt}) ----
            const galleryUrls = Array.isArray(d.gallery) ? d.gallery.slice() : [];
            if (d.cover_photo && !galleryUrls.includes(d.cover_photo)) galleryUrls.unshift(d.cover_photo);
            const galleryLs = galleryUrls
                .filter(Boolean)
                .map(u => ({
                    id: toId(u),
                    url: u,
                    filename: toBasename(u),
                    name: toName(u),
                    edited: false,
                    updatedAt: nowTs
                }));
            localStorage.setItem('gallery', JSON.stringify(galleryLs));

            // ---- selectedCategory ----
            localStorage.setItem('selectedCategory', d.selected_category || '');

            // ---- selectedItems (["Category: Item"]) from bills ----
            // example: "Utility: Electricity" | "Medical: Cancer Treatment"
            const selectedItems = (Array.isArray(d.bills) ? d.bills : []).map(b => (
                `${b.item_key}`
            ));
            localStorage.setItem('selectedItems', JSON.stringify(selectedItems));

            // ---- billAmounts ({ "Category: Item": {amount,start,end} }) ----
            const billAmounts = {};
            (Array.isArray(d.bills) ? d.bills : []).forEach(b => {
                const key = `${b.item_key}`;
                billAmounts[key] = {
                    amount: b.amount != null ? parseFloat(b.amount) : null,
                    start: b.start_date || null,
                    end: b.end_date || null
                };
            });
            localStorage.setItem('billAmounts', JSON.stringify(billAmounts));

            // ---- Organization ----
            localStorage.setItem('Organization', d.organization || '');

            // ---- State / Zipcode (prefer account_info if present) ----
            const ai = d.account_info || {};
            localStorage.setItem('State', ai.state || d.state || '');
            localStorage.setItem('Zipcode', ai.zipcode || d.zip || '');

            // ---- target_amount ----
            localStorage.setItem('target_amount', d.target_amount != null ? String(d.target_amount) : '');

            // ---- who_are_fundraisers_for ----
            localStorage.setItem('who_are_fundraisers_for', d.fundraising_for || '');

            // ---- youtube_vide_link ----
            localStorage.setItem('youtube_vide_link', d.youtube_vide_link || '');

            // ---- editorValue (story HTML) ----
            localStorage.setItem('editorValue', d.story || '');

            autoSelectCategory();
            renderGallery();
            generatePriceElems();
            autoMappedBill();

            // (Optional) If your UI immediately re-renders from localStorage, trigger it here.
            // e.g., renderFromDraft(); updateReviewStep(); etc.
        }

        function gat_application_record_data(editorInstance) {
            var record_id = $('#fund_raise_id').val(); // Get record ID from input field
            var type = "gat_application_record_data"; // Type of the request

            $.ajax({
                url: "inc/functions.php", // PHP script to send request to
                method: "post", // POST method
                data: {
                    record_id: record_id,
                    type: type
                },
                dataType: "json", // Expect a JSON response
                success: function (response) {
                    // Check if the response status is success
                    if (response.status === "success") {
                        // Process the data here
                        console.log("Record data:", response.data);
                        // You can now use the response data (response.data) as needed
                        // alert("Record found: " + JSON.stringify(response.data));

                        $('#editor_1').val(response.data.fundraiser_title);
                        $('#University').val(response.data.university);
                        $('#Religion').val(response.data.religion);
                        // $('#Interests').val(response.data.interest);
                        // $('#Demographic').val(response.data.Demographic);
                        $('#Interests').select2('val', response.data.interests);
                        $('#Demographic').select2('val', response.data.Demographic);
                        $('#Organization').val(response.data.organization);
                        $("#youtube_vide_link").val(response.data.youtube_vide_link)
                        $("#search").val(response.data.what_best_desc);
                        $('#Zipcode').val(response.data.zip);
                        $('#State').val(response.data.state);
                        $('input[value="' + response.data.fundraising_for + '"]').prop('checked', true);
                        $('input[value="' + response.data.what_best_desc + '"]').prop('checked', true);
                        $('#check-23').prop('checked', true);
                        $('#Total_bill_amount').val(response.data.total_bil_amount);
                        $('#target_amount').val(response.data.target_amount);
                        // alert(response.data.what_best_desc_type);
                        if (response.data.what_best_desc_type.includes('Medical')) {
                            $('#review_application_pdf').css('display', 'block');
                            $('#review_application_pdf_non_medical').css('display', 'none');
                            $('#pdf_downloading_id').val('review_application_pdf');
                        } else {
                            $('#review_application_pdf_non_medical').css('display', 'block');
                            $('#review_application_pdf').css('display', 'none');
                            $('#pdf_downloading_id').val('review_application_pdf_non_medical');
                        }
                        var img = $('<img />', {
                            src: response.data.cover_photo,
                            alt: 'Uploaded Image',
                            id: 'uploaded_cover_image',

                        });

                        // Clear the current contents of the container and add the new image

                        if (response.data.cover_photo) {
                            $('#click_to_upload').html('');
                            $('#click_to_upload').html('<img src="' + response.data.cover_photo + '" alt="cover photo" id="uploaded_cover_image" />')
                        }

                        // mapRecordToLocalStorage(response);
                        console.log('mapRecordToLocalStorage--response', response)
                        if (editorInstance) {
                            editorInstance.setData(response.data.story); // Get the content from CKEditor instance
                        }


                        $('#Fundraiser_story').html(response.data.story);
                        // $('#Fundraiser_location').html(response.data.state + '-' + response.data.zip);
                        $('#Fundraiser_catrgory').html(response.data.what_best_desc);
                        // $('#Fundraiser_goal').html("$" + Number(response.data.target_amount).toLocaleString());

                        let billData = localStorage.getItem('billData');

                        if (billData) {
                            let data = JSON.parse(billData);
                            let total = 0;

                            data.forEach(item => {
                                let amount = item.amount.replace(/,/g, '');
                                total += parseFloat(amount);
                            });
                            
                            // Show as proper US currency with dollar sign and cents (Mark's briefing: Review
                            // Your Fundraiser page was missing the $ sign next to the goal, plus cents like
                            // $455.55 were showing as $455).
                            $('#Fundraiser_goal').html(
                                total.toLocaleString('en-US', { style: 'currency', currency: 'USD' })
                            );
                        }
                        $('#Fundraiser_title').html(response.data.fundraiser_title);
                        $('#Fundraiser_Demographic').html(response.data.Demographic);
                        $('#Fundraiser_University').html(response.data.university);
                        $('#Fundraiser_cover').attr("src", response.data.cover_photo);
                        $('#Fundraiser_Organization').html(response.data.organization);
                        $("#Fundraiser_Interest").html(response.data.interests);
                        $('#Fundraiser_Religon_wrapper').show();
                        $('#Fundraiser_Hobby_wrapper').show();
                        if (response.data.religion) {
                            if (response.data.religion == " " || response.data.religion == "") {
                                $('#Fundraiser_Religon_wrapper').hide();
                            } else {
                                $('#Fundraiser_Religon').html(response.data.religion);
                            }

                        } else {

                            $('#Fundraiser_Religon_wrapper').hide();
                        }


                        if (response.data.interest) {
                            if (response.data.interest == " " || response.data.interest == "") {
                                $('#Fundraiser_Hobby_wrapper').hide();
                            } else {
                                $('#Fundraiser_Hobby').html(response.data.interest);
                            }

                        } else {
                            $('#Fundraiser_Hobby_wrapper').hide();
                        }


                        // for pdf download
                        $('#What_best_describes_why_you_are_fundraising_pdf').html(response.data.what_best_desc);
                        $('#Interest_pdf').html(response.data.interest || "N/A");
                        $('#University_pdf').html(response.data.university || "N/A");

                        $('#Religion_pdf').html(response.data.religion || "N/A");
                        $('#Give_your_fundraiser_a_title_pdf').html(response.data.fundraiser_title);
                        $('#Tell_your_story_pdf').html(response.data.story);
                        $('#Youtube_Link_pdf').html(response.data.youtube_vide_link);

                        if (response.data.cover_photo) {
                            $('#cover_photo_pdf').html('');
                            $('#cover_photo_pdf').append(img);
                        } else {
                            $('#cover_photo_pdf').html('');
                        }

                        let targetAmount = parseFloat(response.data.target_amount);

                        if (!isNaN(targetAmount)) {
                            let formattedAmount = '$' + targetAmount.toLocaleString('en-US', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });

                            $('#Target_Amount_pdf').html(formattedAmount);
                        } else {
                            $('#Target_Amount_pdf').html('$0.00'); // fallback if value is invalid
                        }

                        $('#Total_Bill_Amount_pdf').html(response.data.total_bil_amount);
                        $('#Who_are_you_fundraising_for_pdf').html(response.data.fundraising_for);

                        window.__billinfoPrefill = Array.isArray(response.data.billinfo) ? response.data.billinfo : [];
                        window.__docsPrefill = Array.isArray(response.data.documents) ? response.data.documents : [];
                        $(document).trigger('fund:data:ready');

                    } else {
                        // Handle the error or no data found
                        // alert("Error: " + response.message);
                    }
                },
                error: function (xhr, status, error) {
                    // Handle any errors that occur during the AJAX request
                    // alert("AJAX request failed: " + error);
                }
            });
        }

        function get_confirm_bill_data() {
            var record_id = $('#fund_raise_id').val(); // Get record ID from input field

            var type = "get_confirm_bill_data"; // Type of the request
            if (record_id) {

                $.ajax({
                    url: "inc/functions.php", // PHP script to send request to
                    method: "post", // POST method
                    data: {
                        record_id: record_id,
                        type: type
                    },
                    dataType: "json", // Expect a JSON response
                    success: function (response) {

                        // Check if the response status is success
                        if (response.status === "success") {
                            // Process the data here
                            console.log("Record dataaaaaa:", response.data);
                            console.log("Record dataaaaaa222:", response.fund);

                            if (response.fund.com_type == 'approved') {
                                $('#company_name_search').val(response.data.company_name);
                                $('#company_name_dropdown').val(response.data.id);
                            } else {
                                $('#company_name').val(response.data.company_name);
                                $('#company_address').val(response.data.address);
                                $('#company_email').val(response.data.email);
                                $('#company_phone').val(response.data.phone);
                                $('#company_website').val(response.data.website);
                            }

                            $('#company_name_pdfff').html(response.data.company_name);
                            $('#Location_for_funds_pdf').html(response.data.company_name);
                            $('#confirm_bill_company_name').html(response.data.company_name)
                            $('#confirm_bill_address').html(response.data.address)
                            $('#confirm_bill_email').html(response.data.email)
                            $('#confirm_bill_phone').html(response.data.phone)



                        } else {
                            // Handle the error or no data found
                            // alert("Error: " + response.message);
                        }
                    },
                    error: function (xhr, status, error) {
                        // Handle any errors that occur during the AJAX request
                        // alert("AJAX request failed: " + error);
                    }
                });
            } else {

            }

        }

        function get_donee_information() {
            var record_id = $('#fund_raise_id').val(); // Get record ID from input field

            var type = "donee_information"; // Type of the request
            if (record_id) {
                $.ajax({
                    url: "inc/functions.php", // PHP script to send request to
                    method: "post", // POST method
                    data: {
                        record_id: record_id,
                        type: type
                    },
                    dataType: "json", // Expect a JSON response
                    success: function (response) {
                        // Check if the response status is success
                        if (response.status === "success") {
                            // Process the data here
                            $('#fname').val(response.data.fname);
                            $('#lname').val(response.data.lname);
                            $('#patient_name').html(response.data.fname + ' ' + response.data.lname)
                            $('#patient_name_two').html(response.data.fname + ' ' + response.data.lname)
                            $('#patient_name_three').html(response.data.fname + ' ' + response.data.lname)
                            $('#DOB').val(response.data.DOB);
                            $('#patient_dob').html(response.data.DOB);
                            $('#patient_dob_two').html(response.data.DOB);
                            $('#Account_No').val(response.data.Account_No);
                            $('#Email').val(response.data.Email);
                            $('#patient_email').html(response.data.Email);
                            $('#patient_email_two').html(response.data.Email);
                            $('#Phonee').val(response.data.Phonee);
                            $('#patient_phone').html(response.data.Phonee);
                            $('#patient_phone_two').html(response.data.Phonee);
                            $('#Street_address_bill').val(response.data.street_address);
                            $('#City_bill').val(response.data.city);
                            $('#State_bill').val(response.data.state);
                            $('#Zipcode_bill').val(response.data.zipcode);

                            $('#first_name_pdf').html(response.data.fname);
                            $('#last_name_pdf').html(response.data.lname);
                            $('#date_of_birth_pdf').html(response.data.DOB);
                            $('#account_no_pdf').html(response.data.Account_No);
                            $('#Email_pdf').html(response.data.Email);
                            $('#Phone_pdf').html(response.data.Phonee);



                        } else {
                            // Handle the error or no data found
                            // alert("Error: " + response.message);
                        }
                    },
                    error: function (xhr, status, error) {
                        // Handle any errors that occur during the AJAX request
                        // alert("AJAX request failed: " + error);
                    }
                });
            }

        }

        function get_supporting_documentation() {
            var record_id = $('#fund_raise_id').val(); // Get record ID from input field

            var type = "Supporting_Documentation"; // Type of the request
            if (record_id) {
                $.ajax({
                    url: "inc/functions.php", // PHP script to send request to
                    method: "post", // POST method
                    data: {
                        record_id: record_id,
                        type: type
                    },
                    dataType: "json", // Expect a JSON response
                    success: function (response) {
                        // Check if the response status is success
                        if (response.status === "success") {
                            $('#Bill_no').val(response.data.Bill_no);
                            $('#bill_holder_name').val(response.data.bill_holder_name);
                            $('#Bill_address').val(response.data.Bill_address);
                            $('#Amount_due').val(response.data.Amount_due);
                            $('#due_date').val(response.data.due_date);
                            $('#post_due_date').val(response.data.post_due_date);
                            $('#Account_info').val(response.data.Account_info);
                            $('#Bill_ID_Number_pdf').html(response.data.Bill_no || 'N/A');
                            $('#Name_of_the_Bill_Holder_pdf').html(response.data.bill_holder_name || 'N/A');
                            $('#Billing_Address_pdf').html(response.data.Bill_address || 'N/A');
                            $('#Amount_Due_pdf').html(response.data.Amount_due || 'N/A');
                            $('#Due_Date_pdf').html(response.data.due_date || 'N/A');
                            $('#Past_Due_Date_pdf').html(response.data.post_due_date || 'N/A');
                            $('#Account_Information_pdf').html(response.data.Account_info || 'N/A');

                            // Process the data here
                            console.log("Record data:", response.data);
                            // alert("Record found 1234545: " + JSON.stringify(response.data));

                            // You can now use the response data (response.data) as needed
                            if (response.data.uploaded_file_url) {

                                // Handle image files (JPG, PNG, JPEG)
                                if (response.data.uploaded_file_url.endsWith('.jpg') || response.data.uploaded_file_url.endsWith('.jpeg') || response.data.uploaded_file_url.endsWith('.png')) {

                                    var img = $('<img />', {
                                        src: response.data.uploaded_file_url,
                                        alt: 'Uploaded Image',
                                        id: 'uploaded_image',
                                        style: 'max-width: 100%; height: auto; object-fit:contain;object-position:center;' // Optional styling
                                    });
                                    // Clear the current contents of the container and add the new image

                                    if (response.data.uploaded_file_url) {
                                        $('#editor-container_3').html('');
                                        $('#editor-container_3').html('<img src="' + response.data.uploaded_file_url + '" id="uploaded_image" alt="Uploaded Image" style="max-width: 100%; height: 250px; object-fit:contain" />');
                                        $('#Upload_the_Bill_Directly_pdf').html('');
                                        $('#Upload_the_Bill_Directly_pdf').html('<img src="' + response.data.uploaded_file_url + '" id="uploaded_image" alt="Uploaded Image" style="max-width: 100%; height: 400px; object-fit:contain;object-position:center;" />');
                                    }



                                    $('#uploaded_file_url').val(response.data.uploaded_file_url);

                                }


                            }


                        }
                    },
                    error: function (xhr, status, error) {

                        alert("AJAX request failed: " + error);
                    }
                });
            }

        }
        let editorInstance; // Declare it globally so it can be accessed later

        document.addEventListener('DOMContentLoaded', function () {

            if (typeof ClassicEditor !== 'undefined') {
                ClassicEditor
                    .create(document.querySelector('#editor'))
                    .then(editor => {
                        editorInstance = editor; // Store the editor instance
                        console.log('CKEditor initialized successfully');
                    })
                    .catch(error => {
                        console.error('There was an error initializing CKEditor:', error);
                    });
            } else {
                console.error('CKEditor script not loaded correctly.');
            }
        });

        // function updateTags() {
        //     // Get selected values from each select box

        //     var religion = $('#Religion').val();
        //     var university = $('#University').val();
        //     var interests = $('#Interests').val(); // This will be an array if multiselect is enabled
        //     var organization = $('#Organization').val();

        //     var tags = [];

        //     if (religion) {
        //         tags.push('#' + religion.toLowerCase());
        //     }

        //     if (university) {
        //         tags.push('#' + university.toLowerCase().replace(/\s+/g, '').replace(/[^a-z0-9#]/gi, ''));
        //     }

        //     // 🔁 Loop through all selected interests (if it's an array)
        //     if (Array.isArray(interests)) {
        //         interests.forEach(function(interest) {
        //             tags.push('#' + interest.toLowerCase());
        //         });
        //     } else if (interests) {
        //         // Fallback: if not array (in case of single select)
        //         tags.push('#' + interests.toLowerCase());
        //     }

        //     // if (organization) {
        //     //     tags.push('#' + organization.toLowerCase().replace(/\s+/g, '').replace(/[^a-z0-9#]/gi, ''));
        //     // }

        //     if (Array.isArray(organization)) {
        //         organization.forEach(function(o) {
        //             if(o?.length > 0) tags.push('#' + o.toLowerCase());
        //         });
        //     } else if (organization) {
        //         // Fallback: if not array (in case of single select)
        //         tags.push('#' + organization.toLowerCase());
        //     }

        //     // Update the all_tags_wrapper with the new tags
        //     var tagsHtml = '';
        //     tags.forEach(function(tag) {
        //         tagsHtml += '<span>' + tag + '</span>';
        //     });

        //     // Set the HTML of the all_tags_wrapper
        //     $('.all_tags_wrapper').html(tagsHtml);
        // }

        function updateTags() {

            // JSON strings → arrays
            var lvl2 = JSON.parse($('#lifestyle_level2').val() || '[]');
            var lvl3 = JSON.parse($('#lifestyle_level3').val() || '[]');
            var lvl4 = JSON.parse($('#lifestyle_level4').val() || '[]');
        
            var organization = $('#Organization').val();
        
            var lifestyleTags = new Set();
            var organizationTags = new Set();
        
            function cleanTag(value) {
                return value
                    .toLowerCase()
                    .replace(/\s+/g, '')
                    .replace(/[^a-z0-9]/gi, '');
            }
        
            // Lifestyle tags - lvl3
            lvl3.forEach(function (val) {
                if (val) lifestyleTags.add('#' + cleanTag(val));
            });
        
            // Lifestyle tags - lvl4
            lvl4.forEach(function (val) {
                if (val && val !== 'All') {
                    lifestyleTags.add('#' + cleanTag(val));
                }
            });
        
            // Organization tags
            console.log('organization', organization);
            
            if (organization) {
                if (Array.isArray(organization)) {
                    organization.forEach(function (o) {
                        if (o) organizationTags.add('#' + cleanTag(o));
                    });
                } else {
                    organizationTags.add('#' + cleanTag(organization));
                }
            }
        
            var html = '';
            
            // First add lifestyle tags
            // if (lifestyleTags.size > 0) {
            //     html += '<div class="lifestyle-tags-group" style="margin-bottom:10px;">';
            //     html += '<strong style="margin-right:10px;">Lifestyle:</strong>';
            //     lifestyleTags.forEach(function (tag) {
            //         html += '<span style="display:inline-block;background:#e3f2fd;padding:8px 12px;margin:5px;border-radius:20px;font-size:14px;">' + tag + '</span>';
            //     });
            //     html += '</div>';
            // }
            
            // Then add organization tags
            if (organizationTags.size > 0) {
                html += '<div class="organization-tags-group">';
                html += '<strong style="margin-right:10px;">Organization:</strong>';
                organizationTags.forEach(function (tag) {
                    html += '<span style="display:inline-block;background:#fff3e0;padding:8px 12px;margin:5px;border-radius:20px;font-size:14px;">' + tag + '</span>';
                });
                html += '</div>';
            }
        
            $('.all_tags_wrapper').html(html);
        }

        function loadFormData() {
            var storedData = localStorage.getItem('companyDetails');
            if (storedData) {
                var formData = JSON.parse(storedData); // Parse stored data

                // Loop through the formData and populate the fields
                formData.forEach(function (blockData, index) {
                    // If it's not the first block, clone a new one
                    if (index > 0) {
                        var newFormBlock = $('.company_details_block').first().clone();
                        // Reset values of cloned block
                        newFormBlock.find('input').val('');
                        // Add Remove button to the new form block
                        newFormBlock.append('<div class="col-xxl-6 col-xl-6 ccol-lg-6 col-md-6 col-sm-12 col-12"><div class="field_wrapper"><button type="button" class="remove_button">Remove</button></div></div>');
                        // Append the cloned block to the company details form wrapper
                        $('.company_details_form_wrapper_outer').append(newFormBlock);
                    }

                    // Populate the fields with stored data for each block
                    var block = $('.company_details_block').eq(index); // Target each block
                    block.find('input[placeholder="company name"]').val(blockData.company_name);
                    block.find('input[placeholder="address"]').val(blockData.address);
                    block.find('input[placeholder="email"]').val(blockData.email);
                    block.find('input[placeholder="phone"]').val(blockData.phone);
                    block.find('input[placeholder="website"]').val(blockData.website);
                });
            }
        }

        function generatePriceElems() {
            let categoryNames = {
                'medical': 'Medical',
                'living': 'Living Expenses',
                'memorial': 'Memorial',
                'school': 'School'
            };
            let selectedCategory = localStorage.getItem('selectedCategory');

            $(".main_bill_type_text").text(categoryNames[selectedCategory]);
            $(".main_amount_wrapper").find(".single_amount_wrapper").remove();
            let billAmounts = localStorage.getItem('billAmounts');
            if (billAmounts) {
                billAmounts = JSON.parse(billAmounts);
            } else {
                billAmounts = {};
            }
            JSON.parse(localStorage.getItem('selectedItems')).map(function (e, index) {

                let uniqueId = e + "_" + index; 
                // let singleAmount = billAmounts[e] ? billAmounts[e]["amount"] : '';
                // let singleAmountStart = billAmounts[e] ? billAmounts[e]["start"] : '';
                // let singleAmountEnd = billAmounts[e] ? billAmounts[e]["end"] : '';

                let singleAmount = billAmounts[uniqueId] ? billAmounts[uniqueId]["amount"] : '';
                let singleAmountStart = billAmounts[uniqueId] ? billAmounts[uniqueId]["start"] : '';
                let singleAmountEnd = billAmounts[uniqueId] ? billAmounts[uniqueId]["end"] : '';

                let single_amount_wrapper = `<div class="single_amount_wrapper">
                        <div class="single_amount_header">
                            <h4>${e}</h4>
                            <button type="button" class="remove-bill-btn" aria-label="Remove this bill" style="border:none;background:none;font-size:18px;cursor:pointer;line-height:1;">
                                &times;
                            </button>
                        </div>
                        <div class="how_much_would_like_field_wrapper" id="">
                            <svg width="26" height="45" viewBox="0 0 26 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12.998 0.98468C13.9903 0.98468 14.7929 1.74333 14.7929 2.67514V7.75204H16.5988C21.5658 7.75204 25.5652 11.5315 25.5652 16.2071C25.5652 17.1417 24.7598 17.9003 23.7703 17.9003C22.7807 17.9003 21.9753 17.1417 21.9753 16.2071C21.9753 13.3924 19.5785 11.133 16.5988 11.133H8.49285C6.02724 11.133 4.02343 13.0213 4.02343 15.3385C4.02343 16.8503 4.38351 17.6255 4.79032 18.0872C5.22187 18.582 5.90905 18.9696 7.06076 19.3379L20.0815 23.406C21.4778 23.8486 22.9209 24.4945 23.9819 25.7122C25.0704 26.9601 25.5652 28.5819 25.5652 30.6104C25.5652 34.7995 21.9478 38.1969 17.5032 38.1969H14.7929V43.2738C14.7929 44.2084 13.9903 44.9643 12.998 44.9643C12.0085 44.9643 11.2031 44.2056 11.2031 43.2738V38.1969H9.39718C4.43024 38.1969 0.433594 34.4174 0.433594 29.7391C0.433594 28.8045 1.23622 28.0486 2.22851 28.0486C3.21805 28.0486 4.02343 28.8073 4.02343 29.7391C4.02343 32.5538 6.42031 34.816 9.39718 34.816H17.5059C19.9715 34.816 21.9753 32.9276 21.9753 30.6104C21.9753 29.0986 21.6125 28.3235 21.2057 27.8617C20.7769 27.3669 20.0897 26.9794 18.9352 26.611L5.9173 22.5429C4.52095 22.1004 3.07787 21.4544 2.01411 20.2367C0.928365 18.9888 0.433594 17.3671 0.433594 15.3385C0.433594 11.1467 4.05091 7.75204 8.49285 7.75204H11.2031V2.67514C11.2031 1.74058 12.0085 0.98468 12.998 0.98468Z" fill="black"></path>
                            </svg>
                            <input type="text" class="target_amount" data-name="${e}" data-id="${uniqueId}" name="target_amount[${e}]" placeholder="What is the total bill amount?" value="${singleAmount}" oninput="formatNumber(this)">
                            <span>USD</span>
                        </div>
                        ${selectedCategory == "living" || selectedCategory == "school" ? `
                            <div class="bill-dates">
                                <h5>Tell us the dates your bill covers</h5>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3 row">
                                            <label for="start_${e}" class="col-sm-2 col-form-label">Start</label>
                                            <div class="col-sm-10">
                                                <input type="date" class="form-control start" name="start[${e}]" id="start_${e}" placeholder="Start" value="${singleAmountStart}" >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3 row">
                                            <label for="end_${e}" class="col-sm-2 col-form-label">End</label>
                                            <div class="col-sm-10">
                                                <input type="date" class="form-control end" name="end[${e}]" id="end_${e}" placeholder="End" value="${singleAmountEnd}" >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <h5>This bill represents <b class="diff">…</b>.</h5>
                            </div>
                        ` : ''}
                    </div>`;
                updateRow($(".main_amount_wrapper").append(single_amount_wrapper));
            });
        }
        
        // function generatePriceElems() {
        //     let categoryNames = {
        //         'medical': 'Medical',
        //         'living': 'Living Expenses',
        //         'memorial': 'Memorial',
        //         'school': 'School'
        //     };
        //     let selectedCategory = localStorage.getItem('selectedCategory');
        
        //     $(".main_bill_type_text").text(categoryNames[selectedCategory]);
        //     $(".main_amount_wrapper").find(".single_amount_wrapper").remove();
        //     let billAmounts = localStorage.getItem('billAmounts');
        //     if (billAmounts) {
        //         billAmounts = JSON.parse(billAmounts);
        //     } else {
        //         billAmounts = {};
        //     }
        //     JSON.parse(localStorage.getItem('selectedItems')).map(function (e) {
        //         let singleAmount = billAmounts[e] ? billAmounts[e]["amount"] : '';
        //         let singleAmountStart = billAmounts[e] ? billAmounts[e]["start"] : '';
        //         let singleAmountEnd = billAmounts[e] ? billAmounts[e]["end"] : '';
        //         let single_amount_wrapper = `<div class="single_amount_wrapper" data-bill-name="${e}">
        //                 <div class="single_amount_header">
        //                     <h4>${e}</h4>
        //                     <button type="button" class="remove-bill-btn" data-bill-name="${e}" aria-label="Remove this bill" style="border:none;background:none;font-size:18px;cursor:pointer;line-height:1;">
        //                         &times;
        //                     </button>
        //                 </div>
        //                 <div class="bill-inputs-container">
        //                     <div class="single-bill-input">
        //                         <div style="display: flex; align-items: center; gap: 70px;">
        //                             <div class="how_much_would_like_field_wrapper" style="flex: 1;">
        //                                 <svg width="26" height="45" viewBox="0 0 26 45" fill="none" xmlns="http://www.w3.org/2000/svg">
        //                                     <path d="M12.998 0.98468C13.9903 0.98468 14.7929 1.74333 14.7929 2.67514V7.75204H16.5988C21.5658 7.75204 25.5652 11.5315 25.5652 16.2071C25.5652 17.1417 24.7598 17.9003 23.7703 17.9003C22.7807 17.9003 21.9753 17.1417 21.9753 16.2071C21.9753 13.3924 19.5785 11.133 16.5988 11.133H8.49285C6.02724 11.133 4.02343 13.0213 4.02343 15.3385C4.02343 16.8503 4.38351 17.6255 4.79032 18.0872C5.22187 18.582 5.90905 18.9696 7.06076 19.3379L20.0815 23.406C21.4778 23.8486 22.9209 24.4945 23.9819 25.7122C25.0704 26.9601 25.5652 28.5819 25.5652 30.6104C25.5652 34.7995 21.9478 38.1969 17.5032 38.1969H14.7929V43.2738C14.7929 44.2084 13.9903 44.9643 12.998 44.9643C12.0085 44.9643 11.2031 44.2056 11.2031 43.2738V38.1969H9.39718C4.43024 38.1969 0.433594 34.4174 0.433594 29.7391C0.433594 28.8045 1.23622 28.0486 2.22851 28.0486C3.21805 28.0486 4.02343 28.8073 4.02343 29.7391C4.02343 32.5538 6.42031 34.816 9.39718 34.816H17.5059C19.9715 34.816 21.9753 32.9276 21.9753 30.6104C21.9753 29.0986 21.6125 28.3235 21.2057 27.8617C20.7769 27.3669 20.0897 26.9794 18.9352 26.611L5.9173 22.5429C4.52095 22.1004 3.07787 21.4544 2.01411 20.2367C0.928365 18.9888 0.433594 17.3671 0.433594 15.3385C0.433594 11.1467 4.05091 7.75204 8.49285 7.75204H11.2031V2.67514C11.2031 1.74058 12.0085 0.98468 12.998 0.98468Z" fill="black"></path>
        //                                 </svg>
        //                                 <input type="text" class="target_amount" data-name="${e}" name="target_amount[${e}][]" placeholder="What is the total bill amount?" value="${singleAmount}" oninput="formatNumber(this)">
        //                                 <span>USD</span>
        //                             </div>
                                
        //                         <button type="button" class="add-bill-input-btn" data-bill-name="${e}" style="
        //                             border: 2px solid #284B63;
        //                             background: #fdf3e7;
        //                             color: #000;
        //                             margin-right: 100px;
        //                             padding: 14px 27px;
        //                             border-radius: 8px;
        //                             cursor: pointer;
        //                             font-size: 16px;
        //                             font-weight: 500;
        //                             transition: all 0.3s ease;
        //                             white-space: nowrap;"
        //                             onmouseover="this.style.background='#284B63'; this.style.color='#fff';" 
        //                             onmouseout="this.style.background='#fdf3e7'; this.style.color='#000';">
        //                             Add Bill
        //                         </button></div>
        //                         ${selectedCategory == "living" || selectedCategory == "school" ? `
        //                             <div class="bill-dates">
        //                                 <h5>Tell us the dates your bill covers</h5>
        //                                 <div class="row">
        //                                     <div class="col-6">
        //                                         <div class="mb-3 row">
        //                                             <label for="start_${e}" class="col-sm-2 col-form-label">Start</label>
        //                                             <div class="col-sm-10">
        //                                                 <input type="date" class="form-control start" name="start[${e}][]" placeholder="Start" value="${singleAmountStart}">
        //                                             </div>
        //                                         </div>
        //                                     </div>
        //                                     <div class="col-6">
        //                                         <div class="mb-3 row">
        //                                             <label for="end_${e}" class="col-sm-2 col-form-label">End</label>
        //                                             <div class="col-sm-10">
        //                                                 <input type="date" class="form-control end" name="end[${e}][]" placeholder="End" value="${singleAmountEnd}">
        //                                             </div>
        //                                         </div>
        //                                     </div>
        //                                 </div>
        //                                 <h5>This bill represents <b class="diff">…</b>.</h5>
        //                             </div>
        //                         ` : ''}
        //                     </div>
        //                 </div>
        //             </div>`;
        //         updateRow($(".main_amount_wrapper").append(single_amount_wrapper));
        //     });
            
        //     // ADD button ka event handler
        //     attachAddButtonEvents();
        // }
        
        // ADD button ke liye event handler attach karna
        // function attachAddButtonEvents() {
        //     $(document).off('click', '.add-bill-input-btn').on('click', '.add-bill-input-btn', function() {
        //         let billName = $(this).data('bill-name');
        //         let selectedCategory = localStorage.getItem('selectedCategory');
        //         let container = $(this).closest('.bill-inputs-container');
                
        //         let newInput = `<div class="single-bill-input" style="margin-top:20px;border-top:1px solid #ddd;padding-top:20px;">
        //             <div style="display: flex; align-items: center; gap: 70px;">
        //                 <div class="how_much_would_like_field_wrapper" style="flex: 1;">
        //                     <svg width="26" height="45" viewBox="0 0 26 45" fill="none" xmlns="http://www.w3.org/2000/svg">
        //                         <path d="M12.998 0.98468C13.9903 0.98468 14.7929 1.74333 14.7929 2.67514V7.75204H16.5988C21.5658 7.75204 25.5652 11.5315 25.5652 16.2071C25.5652 17.1417 24.7598 17.9003 23.7703 17.9003C22.7807 17.9003 21.9753 17.1417 21.9753 16.2071C21.9753 13.3924 19.5785 11.133 16.5988 11.133H8.49285C6.02724 11.133 4.02343 13.0213 4.02343 15.3385C4.02343 16.8503 4.38351 17.6255 4.79032 18.0872C5.22187 18.582 5.90905 18.9696 7.06076 19.3379L20.0815 23.406C21.4778 23.8486 22.9209 24.4945 23.9819 25.7122C25.0704 26.9601 25.5652 28.5819 25.5652 30.6104C25.5652 34.7995 21.9478 38.1969 17.5032 38.1969H14.7929V43.2738C14.7929 44.2084 13.9903 44.9643 12.998 44.9643C12.0085 44.9643 11.2031 44.2056 11.2031 43.2738V38.1969H9.39718C4.43024 38.1969 0.433594 34.4174 0.433594 29.7391C0.433594 28.8045 1.23622 28.0486 2.22851 28.0486C3.21805 28.0486 4.02343 28.8073 4.02343 29.7391C4.02343 32.5538 6.42031 34.816 9.39718 34.816H17.5059C19.9715 34.816 21.9753 32.9276 21.9753 30.6104C21.9753 29.0986 21.6125 28.3235 21.2057 27.8617C20.7769 27.3669 20.0897 26.9794 18.9352 26.611L5.9173 22.5429C4.52095 22.1004 3.07787 21.4544 2.01411 20.2367C0.928365 18.9888 0.433594 17.3671 0.433594 15.3385C0.433594 11.1467 4.05091 7.75204 8.49285 7.75204H11.2031V2.67514C11.2031 1.74058 12.0085 0.98468 12.998 0.98468Z" fill="black"></path>
        //                     </svg>
        //                     <input type="text" class="target_amount" data-name="${billName}" name="target_amount[${billName}][]" placeholder="What is the total bill amount?" oninput="formatNumber(this)">
        //                     <span>USD</span>
        //                 </div>
        //                 <button type="button" class="remove-single-input-btn"  style="
        //                     border: 2px solid #284B63;
        //                     background: #ff0000;
        //                     color: #000;
        //                     margin-right: 100px;
        //                     padding: 14px 27px;
        //                     border-radius: 8px;
        //                     cursor: pointer;
        //                     font-size: 16px;
        //                     font-weight: 500;
        //                     transition: all 0.3s ease;
        //                     white-space: nowrap;"
        //                     onmouseover="this.style.background='#284B63'; this.style.color='#fff';" 
        //                     onmouseout="this.style.background='#ff0000'; this.style.color='#000';">
        //                     X
        //                 </button>
        //             </div>
        //             ${selectedCategory == "living" || selectedCategory == "school" ? `
        //                 <div class="bill-dates">
        //                     <h5>Tell us the dates your bill covers</h5>
        //                     <div class="row">
        //                         <div class="col-6">
        //                             <div class="mb-3 row">
        //                                 <label class="col-sm-2 col-form-label">Start</label>
        //                                 <div class="col-sm-10">
        //                                     <input type="date" class="form-control start" name="start[${billName}][]" placeholder="Start">
        //                                 </div>
        //                             </div>
        //                         </div>
        //                         <div class="col-6">
        //                             <div class="mb-3 row">
        //                                 <label class="col-sm-2 col-form-label">End</label>
        //                                 <div class="col-sm-10">
        //                                     <input type="date" class="form-control end" name="end[${billName}][]" placeholder="End">
        //                                 </div>
        //                             </div>
        //                         </div>
        //                     </div>
        //                     <h5>This bill represents <b class="diff">…</b>.</h5>
        //                 </div>
        //             ` : ''}
        //         </div>`;
                
        //         container.append(newInput);
        //     });
            
        //     // Remove button ke liye event handler
        //     $(document).off('click', '.remove-single-input-btn').on('click', '.remove-single-input-btn', function() {
        //         $(this).closest('.single-bill-input').remove();
        //     });
        // }

        function automatePriceElementAccordingToSelectedCategory() {
            const $allCloneContainers = $('.clone-category-container');
            const $checked = $('.circle-checkbox:checked').first();

            if (!$checked.length) {
                $allCloneContainers.hide();
                return;
            }

            const selectedKey = $checked.val();

            $allCloneContainers.each(function () {
                const $c = $(this);
                if ($c.data('key') === selectedKey) {
                    $c.show();
                    const $clonePill = $c.find('.clone-pill').first();
                    if ($clonePill.length) {
                        $clonePill.trigger('click');
                    }
                } else {
                    $c.hide();
                }
            });
        }

        function autoMappedSelectedItems() {
            const allItems = [];
            const seen = new Set();
            const $allItemsContainer = $('.target_amount');

            $allItemsContainer.each((idx, el) => {
                const name = $(el).data('name');
                if (!name) return;

                if (!seen.has(name)) {
                    seen.add(name);
                    allItems.push(name);
                }
            });

            localStorage.setItem('selectedItems', JSON.stringify(allItems));
        }

        function generatePriceElements() {
            const $activeCircle = $('.clone-circle-checkbox:checked').first();
            if (!$activeCircle.length) {
                alert('Please select a category first.');
                return;
            }

            const selectedItems = [];
            var $wrapper = $(".main_amount_wrapper");
            const $activeContainer = $activeCircle.closest('.clone-category-container');
            const selectedCategory = ($activeContainer.data('key') || '').toString();
            const groupName = 'clone-' + selectedCategory + '[]';

            $activeContainer
                .find('input[name="' + groupName + '"]:checked')
                .each(function () { selectedItems.push($(this).val()); });

            if (!selectedItems.length) {
                alert('Please select at least one item in "' + selectedCategory + '".');
                return;
            }

            selectedItems.forEach(function (e) {
                let single_amount_wrapper = `
                    <div class="single_amount_wrapper">
                        <div class="single_amount_header">
                            <h4>${e}</h4>
                            <button type="button" class="remove-bill-btn" aria-label="Remove this bill" style="border:none;background:none;font-size:18px;cursor:pointer;line-height:1;">
                                &times;
                            </button>
                        </div>

                        <div class="how_much_would_like_field_wrapper">
                            <svg width="26" height="45" viewBox="0 0 26 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12.998 0.98468C13.9903 0.98468 14.7929 1.74333 14.7929 2.67514V7.75204H16.5988C21.5658 7.75204 25.5652 11.5315 25.5652 16.2071C25.5652 17.1417 24.7598 17.9003 23.7703 17.9003C22.7807 17.9003 21.9753 17.1417 21.9753 16.2071C21.9753 13.3924 19.5785 11.133 16.5988 11.133H8.49285C6.02724 11.133 4.02343 13.0213 4.02343 15.3385C4.02343 16.8503 4.38351 17.6255 4.79032 18.0872C5.22187 18.582 5.90905 18.9696 7.06076 19.3379L20.0815 23.406C21.4778 23.8486 22.9209 24.4945 23.9819 25.7122C25.0704 26.9601 25.5652 28.5819 25.5652 30.6104C25.5652 34.7995 21.9478 38.1969 17.5032 38.1969H14.7929V43.2738C14.7929 44.2084 13.9903 44.9643 12.998 44.9643C12.0085 44.9643 11.2031 44.2056 11.2031 43.2738V38.1969H9.39718C4.43024 38.1969 0.433594 34.4174 0.433594 29.7391C0.433594 28.8045 1.23622 28.0486 2.22851 28.0486C3.21805 28.0486 4.02343 28.8073 4.02343 29.7391C4.02343 32.5538 6.42031 34.816 9.39718 34.816H17.5059C19.9715 34.816 21.9753 32.9276 21.9753 30.6104C21.9753 29.0986 21.6125 28.3235 21.2057 27.8617C20.7769 27.3669 20.0897 26.9794 18.9352 26.611L5.9173 22.5429C4.52095 22.1004 3.07787 21.4544 2.01411 20.2367C0.928365 18.9888 0.433594 17.3671 0.433594 15.3385C0.433594 11.1467 4.05091 7.75204 8.49285 7.75204H11.2031V2.67514C11.2031 1.74058 12.0085 0.98468 12.998 0.98468Z" fill="black"></path>
                            </svg>
                            <input type="text"
                                class="target_amount"
                                data-name="${e}"
                                data-id="${uniqueId}"
                                name="target_amount[${e}]"
                                placeholder="What is the total bill amount?"
                                value=""
                                oninput="formatNumber(this)">
                            <span>USD</span>
                        </div>

                        ${(selectedCategory === "living" || selectedCategory === "school") ? `
                            <div class="bill-dates">
                                <h5>Tell us the dates your bill covers</h5>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3 row">
                                            <label for="start_${e}" class="col-sm-2 col-form-label">Start</label>
                                            <div class="col-sm-10">
                                                <input type="date"
                                                    class="form-control start"
                                                    name="start[${e}]"
                                                    id="start_${e}"
                                                    placeholder="Start"
                                                    value="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3 row">
                                            <label for="end_${e}" class="col-sm-2 col-form-label">End</label>
                                            <div class="col-sm-10">
                                                <input type="date"
                                                    class="form-control end"
                                                    name="end[${e}]"
                                                    id="end_${e}"
                                                    placeholder="End"
                                                    value="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <h5>This bill represents <b class="diff">…</b>.</h5>
                            </div>
                        ` : ''}
                    </div>`;

                    $wrapper.append(single_amount_wrapper);
                    updateRow($wrapper.find('.single_amount_wrapper').last());
                });

            $('.clone-category-container')
                .find('.custom-checkbox-wrapper > input[type="checkbox"]')
                .prop('checked', false);
        }

        // $(document).on('click', '.remove-bill-btn', function () {
        //     var $wrapper = $(this).closest('.single_amount_wrapper');
        //     $wrapper.remove();
        // });

        $(document).on('click', '.remove-bill-btn', function () {

            let $wrapper = $(this).closest('.single_amount_wrapper');

            let uniqueId = $wrapper.find('.target_amount').data('id');
            let name = $wrapper.find('.target_amount').data('name');

            let billAmounts = JSON.parse(localStorage.getItem('billAmounts')) || {};
            delete billAmounts[uniqueId];
            localStorage.setItem('billAmounts', JSON.stringify(billAmounts));

            let selectedItems = JSON.parse(localStorage.getItem('selectedItems')) || [];
            let index = selectedItems.indexOf(name);
            if (index > -1) {
                selectedItems.splice(index, 1);
            }
            localStorage.setItem('selectedItems', JSON.stringify(selectedItems));

            let billData = JSON.parse(localStorage.getItem('billData')) || [];

            let billIndex = billData.findIndex(item => item.name === name);
            if (billIndex > -1) {
                billData.splice(billIndex, 1);
            }

            localStorage.setItem('billData', JSON.stringify(billData));

            $wrapper.remove();
        });

        function resetMappedBill() {
            $(".main_amount_wrapper").empty();

            localStorage.removeItem('billAmounts');
            localStorage.removeItem('target_amount');
        }

        function autoMappedBill() {
            let billMap = {};
            try {
                const raw = localStorage.getItem('billAmounts');
                if (raw) {
                    billMap = JSON.parse(raw) || {};
                }
            } catch (e) {
                console.error('Failed to parse billAmounts from localStorage', e);
            }

            const entries = Object.entries(billMap);

            if (!entries.length) {
                alert('No bill amounts found. Please add bills first.');
                return;
            }

            let selectedCategory = '';
            const $activeCircle = $('.clone-circle-checkbox:checked').first();
            if ($activeCircle.length) {
                const $activeContainer = $activeCircle.closest('.clone-category-container');
                selectedCategory = ($activeContainer.data('key') || '').toString();
            } else {
                const storedCat = localStorage.getItem('selectedCategory');
                if (storedCat) selectedCategory = storedCat;
            }

            entries.forEach(function ([nameRaw, data], idx) {
                const name = (nameRaw || '').toString();
                if (!name) return;

                const amountVal = (data && data.amount != null ? data.amount : '').toString();
                const startVal  = (data && data.start  != null ? data.start  : '');
                const endVal    = (data && data.end    != null ? data.end    : '');

                const single_amount_wrapper = `
                    <div class="single_amount_wrapper">
                        <div class="single_amount_header">
                            <h4>${name}</h4>
                            <button type="button" class="remove-bill-btn" aria-label="Remove this bill" style="border:none;background:none;font-size:18px;cursor:pointer;line-height:1;">
                                &times;
                            </button>
                        </div>
                        <div class="how_much_would_like_field_wrapper">
                            <svg width="26" height="45" viewBox="0 0 26 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12.998 0.98468C13.9903 0.98468 14.7929 1.74333 14.7929 2.67514V7.75204H16.5988C21.5658 7.75204 25.5652 11.5315 25.5652 16.2071C25.5652 17.1417 24.7598 17.9003 23.7703 17.9003C22.7807 17.9003 21.9753 17.1417 21.9753 16.2071C21.9753 13.3924 19.5785 11.133 16.5988 11.133H8.49285C6.02724 11.133 4.02343 13.0213 4.02343 15.3385C4.02343 16.8503 4.38351 17.6255 4.79032 18.0872C5.22187 18.582 5.90905 18.9696 7.06076 19.3379L20.0815 23.406C21.4778 23.8486 22.9209 24.4945 23.9819 25.7122C25.0704 26.9601 25.5652 28.5819 25.5652 30.6104C25.5652 34.7995 21.9478 38.1969 17.5032 38.1969H14.7929V43.2738C14.7929 44.2084 13.9903 44.9643 12.998 44.9643C12.0085 44.9643 11.2031 44.2056 11.2031 43.2738V38.1969H9.39718C4.43024 38.1969 0.433594 34.4174 0.433594 29.7391C0.433594 28.8045 1.23622 28.0486 2.22851 28.0486C3.21805 28.0486 4.02343 28.8073 4.02343 29.7391C4.02343 32.5538 6.42031 34.816 9.39718 34.816H17.5059C19.9715 34.816 21.9753 32.9276 21.9753 30.6104C21.9753 29.0986 21.6125 28.3235 21.2057 27.8617C20.7769 27.3669 20.0897 26.9794 18.9352 26.611L5.9173 22.5429C4.52095 22.1004 3.07787 21.4544 2.01411 20.2367C0.928365 18.9888 0.433594 17.3671 0.433594 15.3385C0.433594 11.1467 4.05091 7.75204 8.49285 7.75204H11.2031V2.67514C11.2031 1.74058 12.0085 0.98468 12.998 0.98468Z" fill="black"></path>
                            </svg>
                            <input type="text"
                                class="target_amount"
                                data-id="${uniqueId}"
                                data-name="${name}"
                                name="target_amount[${name}]"
                                placeholder="What is the total bill amount?"
                                value="${amountVal}"
                                oninput="formatNumber(this)">
                            <span>USD</span>
                        </div>

                        ${(selectedCategory === "living" || selectedCategory === "school") ? `
                            <div class="bill-dates">
                                <h5>Tell us the dates your bill covers</h5>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3 row">
                                            <label for="start_${idx}" class="col-sm-2 col-form-label">Start</label>
                                            <div class="col-sm-10">
                                                <input type="date"
                                                    class="form-control start"
                                                    name="start[${name}]"
                                                    id="start_${idx}"
                                                    placeholder="Start"
                                                    value="${startVal || ''}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3 row">
                                            <label for="end_${idx}" class="col-sm-2 col-form-label">End</label>
                                            <div class="col-sm-10">
                                                <input type="date"
                                                    class="form-control end"
                                                    name="end[${name}]"
                                                    id="end_${idx}"
                                                    placeholder="End"
                                                    value="${endVal || ''}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <h5><b>This bill represents</b> <b class="diff">…</b>.</h5>
                            </div>
                        ` : ''}
                    </div>
                `;

                $wrapper.append(single_amount_wrapper);
                updateRow($wrapper.find('.single_amount_wrapper').last());
            });

            $wrapper.off('click', '.remove-bill-btn').on('click', '.remove-bill-btn', function () {
                $(this).closest('.single_amount_wrapper').remove();
            });
        }


        function autoSelectCategory() {
            let categoryElem = $('input[value="' + localStorage.getItem('selectedCategory') + '"]');
            let categoryParentElem = categoryElem.closest(".category-container");
            categoryParentElem.find(".circle").addClass("checked");
            categoryParentElem.find(".pill").addClass("active");
            categoryParentElem.find(".options-card").addClass("show");
            categoryElem.prop('checked', true); // Check the radio button

            if (localStorage.getItem('selectedItems')) {
                JSON.parse(localStorage.getItem('selectedItems')).map(function (e) {
                    $('input[value="' + e + '"]').prop('checked', true); // Check the radio button
                });
            }
        }

        $(document).ready(function () {
            get_confirm_bill_data();
            get_donee_information();
            get_supporting_documentation();
            setTimeout(function () {
                get_supporting_documentation();
            }, 6000)
            // Retrieve data from localStorage
            var savedData = localStorage.getItem('step9Data');

            if (savedData) {
                // Parse the saved data
                var formData = JSON.parse(savedData);

                // Populate the fields with saved data
                $('#fname').val(formData.fname);
                $('#lname').val(formData.lname);
                $('#DOB').val(formData.DOB);
                $('#Account_No').val(formData.Account_No);
                $('#Email').val(formData.Email);
                $('#Phonee').val(formData.Phonee);
            }
            updateTags();
            // Function to update tags
            var record_id = $('#fund_raise_id').val();
            if (record_id) {
                gat_application_record_data(editorInstance);
                localStorage.removeItem('Interests');
                localStorage.removeItem('Religion');
                localStorage.removeItem('State');
                localStorage.removeItem('Total_bill_amount');
                localStorage.removeItem('University');
                localStorage.removeItem('Zipcode');
                localStorage.removeItem('editorValue');
                localStorage.removeItem('editor_1');
                localStorage.removeItem('target_amount');
                localStorage.removeItem('searchedValue');
                localStorage.removeItem('uploaded_cover_image');
                localStorage.removeItem('who_are_fundraisers_for');
                localStorage.removeItem('youtube_vide_link');
            }


            // Bind change event to all select boxes
            $('#Religion, #University, #Interests, #Organization').change(function () {
                updateTags(); // Call updateTags function whenever a selection changes
            });
            // editorInstance.setData(localStorage.getItem('editorValue'));
            $("#youtube_vide_link").val(localStorage.getItem('youtube_vide_link'));
            $('#tell_your_story_error_message').hide();
            $("#search").val(localStorage.getItem('searchedValue'));
            $('#Zipcode').val(localStorage.getItem('Zipcode'));
            if (localStorage.getItem('State')) {
                $("#State").val(localStorage.getItem('State'));
            } else {
                $("#State").val('0');
            }
            autoSelectCategory();
            $('input[value="' + localStorage.getItem('who_are_fundraisers_for') + '"]').prop('checked', true); // Check the radio button
            $('input[value="' + localStorage.getItem('searchedValue') + '"]').prop('checked', true); // Check the radio button

            $('#Step_1_section').show();
            $('#Step_2_section').hide();
            $('#Step_3_section').hide();
            $('#Step_4_section').hide();
            $('#Step_5_section').hide();
            $('#Step_6_section').hide();
            $('#Step_7_section').hide();
            $('#Step_8_section').hide();
            $('#Step_9_section').hide();
            $('#Step_10_section').hide();
            $('#Step_11_section').hide();
            $('#Step_12_section').hide();

            $('#tab_one_content').hide();
            $('#tab_two_content').show();
            $('#text_danger_one').show();
            $('#text_danger_two').hide();
            $('.supporting_documentation_tab').click(function () {
                var tab = $(this).attr('id');
                // Check if the clicked tab already has the 'supporting_documentation_tab_active' class
                if (!$(this).hasClass('supporting_documentation_tab_active')) {
                    // Remove the 'supporting_documentation_tab_active' class from the currently active tab
                    $('.supporting_documentation_tab_active').removeClass('supporting_documentation_tab_active');

                    // Add the 'supporting_documentation_tab_active' class to the clicked tab
                    $(this).addClass('supporting_documentation_tab_active');
                    if (tab == 'tab_two') {
                        $('#tab_two_content').show();
                        $('#tab_one_content').hide();
                        $('#text_danger_two').show();
                        $('#text_danger_one').hide();
                    }
                    if (tab == 'tab_one') {
                        $('#tab_one_content').show();
                        $('#tab_two_content').hide();
                        $('#text_danger_two').hide();
                        $('#text_danger_one').show();
                    }
                }
            });

            $('[name="best_cat"]').on('change', function (e) {
                e.preventDefault();
                if ($(this).is(':checked')) { // Check if the radio button is checked

                    $('#search').val($(this).val());
                }
            });
            if (localStorage.getItem('editorValue')) {
                editorInstance.setData(localStorage.getItem('editorValue'));
            }

            $('#editor_1').val(localStorage.getItem('editor_1'));
            $('#University').val(localStorage.getItem('University'));
            $('#Religion').val(localStorage.getItem('Religion'));
            $('#Interests').val(localStorage.getItem('Interests'));

            // remvoe the red color of warning on the checkbox
            $('#check-23').on('change', function () {
                if ($(this).is(':checked')) {
                    $(this).next().css({ borderColor: '#333' });
                } else {
                    // $(this).next().css({ borderColor: '' });
                }
            });

            function loadAndApplySelectedCategories() {
                console.log('Function called');
                
                // Get data from localStorage
                const selectedItems = localStorage.getItem('selectedItems');
                const state = localStorage.getItem('State');
                const Zipcode = localStorage.getItem('Zipcode');
                console.log('localStorage data:', selectedItems);
                
                $('#State').val(state);
                $('#Zipcode').val(Zipcode);
                
                if (!selectedItems) {
                    console.log('No data in localStorage');
                    return;
                }
                
                try {
                    // Parse the JSON data
                    const selectedArray = JSON.parse(selectedItems);
                    console.log('Parsed array:', selectedArray);
                    
                    if (!Array.isArray(selectedArray) || selectedArray.length === 0) {
                        console.log('Array is empty or not valid');
                        return;
                    }
                    
                    // Get all category containers
                    const containers = document.querySelectorAll('.clone-category-container');
                    console.log('Found containers:', containers.length);
                    
                    containers.forEach((container, containerIndex) => {
                        const categoryCheckboxes = container.querySelectorAll('.category-checkbox');
                        console.log(`Container ${containerIndex} has ${categoryCheckboxes.length} checkboxes`);
                        
                        let hasMatch = false;
                        let matchedCheckbox = null;
                        
                        // Check each checkbox in this container
                        categoryCheckboxes.forEach((checkbox, checkboxIndex) => {
                            const checkboxValue = checkbox.value;
                            console.log(`Checkbox ${checkboxIndex} value:`, checkboxValue);
                            
                            // Check if this checkbox value exists in selectedArray
                            if (selectedArray.includes(checkboxValue)) {
                                console.log('MATCH FOUND:', checkboxValue);
                                checkbox.checked = true;
                                hasMatch = true;
                                matchedCheckbox = checkbox;
                            }
                        });
                        
                        // If any checkbox was matched, disable all others in this container
                        // if (hasMatch) {
                        //     console.log('Disabling other checkboxes in this container');
                        //     categoryCheckboxes.forEach(cb => {
                        //         if (cb !== matchedCheckbox) {
                        //             cb.disabled = true;
                        //             const wrapper = cb.closest('.custom-checkbox-wrapper');
                        //             if (wrapper) {
                        //                 wrapper.style.opacity = '0.5';
                        //             }
                        //         }
                        //     });
                        // }
                    });
                    
                } catch (error) {
                    console.error('Error parsing localStorage data:', error);
                }
            }

            $('.next').on('click', function (e) {
                e.preventDefault();
                var next = $(this).attr('href');
                var c_step = $(this).attr('data-c_step');
                let fundraising_journey = $('#check-23');
                
                if (c_step == 1) {

                    if ($("#search").val() != "") {
                        // The input is checked
                        var state = $('#State').val();

                        if (state == '0') {

                            $('#State').css('border', '1px solid red');
                        } else {
                            var Zipcode = $('#Zipcode').val();
                            // Require exactly 5 numeric digits — block forward navigation otherwise.
                            if (!/^\d{5}$/.test(Zipcode)) {
                                $('#Zipcode').css('border', '1px solid red');
                                alert('Please enter a valid 5-digit ZIP code.');
                                return;
                            } else {
                                $('#Zipcode').css('border', '');
                                if (fundraising_journey.is(':checked')) {
                                    search = $("#search").val();
                                    var selectedCategory = $('input[name="category"]:checked').val();
                                    $('#Step_1_section').hide();
                                    localStorage.setItem('State', state);
                                    localStorage.setItem('Zipcode', Zipcode);
                                    localStorage.setItem('searchedValue', search);
                                    localStorage.setItem('selectedCategory', selectedCategory);
                                    $('#State').val(localStorage.getItem('State'));
                                    $('#Zipcode').val(localStorage.getItem('Zipcode'));
                                    $("#search").val(localStorage.getItem('searchedValue'));
                                    $('input[value="' + search + '"]').prop('checked', true); // Check the radio button

                                    var selectedItemsArray = [];
                                    var selectedItems = $('input[name="' + selectedCategory + '[]"]:checked');

                                    selectedItems.each(function (i, e) {
                                        selectedItemsArray.push($(e).val());
                                    });
                                    localStorage.setItem('selectedItems', JSON.stringify(selectedItemsArray));

                                    fundraising_journey.next().css({ borderColor: '#333' });

                                    var category = localStorage.getItem('selectedCategory');

                                    if(category){

                                        $.ajax({
                                            url: "inc/functions.php",
                                            method: "post",
                                            data: {
                                                type: "check_fundraiser_limit",
                                                category: category
                                            },
                                            success: function (resp) {
                                                var data = JSON.parse(resp);

                                                if(data.blocked){

                                                    $('#who_are_fundraisers_1').prop('disabled', true);

                                                    $('#lbl_who_are_fundraisers_1')
                                                        .addClass('disabled_option')
                                                        .attr('data-bs-toggle','tooltip')
                                                        .attr('data-bs-placement','bottom')
                                                        .attr('title',
                                                        "Our records indicate that you have successfully completed a fundraiser for the selected category ("+category+") within the past year.\n\nGo to (Profile → Fundraiser → Status) to check how much time you have remaining before being able to launch another fundraiser or to update your status if you think this was blocked in error."
                                                    );

                                                    new bootstrap.Tooltip(document.getElementById('lbl_who_are_fundraisers_1'));
                                                } else {
                                                    $('#who_are_fundraisers_1').prop('disabled', false);

                                                    $('#lbl_who_are_fundraisers_1').removeClass('disabled_option');

                                                    var tooltipInstance = bootstrap.Tooltip.getInstance(document.getElementById('lbl_who_are_fundraisers_1'));
                                                    if (tooltipInstance) {
                                                        tooltipInstance.dispose();
                                                    }

                                                    $('#lbl_who_are_fundraisers_1')
                                                        .removeAttr('data-bs-toggle')
                                                        .removeAttr('data-bs-placement')
                                                        .removeAttr('title');
                                                }

                                            },
                                            error: function () { alert('Network/Server error while saving bill info'); }
                                        });

                                    }

                                    generatePriceElems();
                                    automatePriceElementAccordingToSelectedCategory();
                                    resetMappedBill();
                                    $(next).show();
                                }
                                else {
                                    fundraising_journey.next().css({ borderColor: 'red' });
                                }
                            }
                        }

                    } else {
                        // The input is not checked
                        $('#search').css('border', '1px solid red');
                    }

                }
                if (c_step == 2) {

                    if ($('.target_amount').length == 0) {
                        alert("Please add at least one bill");
                        return false;
                    }

                    let emptyFound = false;
                    let billData = []; // Array to store all bill data
                    let targetAmount = 0;
                    $('.target_amount').each(function () {
                        if ($(this).val().trim() === "") {
                            emptyFound = true;
                        } else {
                            // Store each bill's data
                            let amount = parseFloat($(this).val().replace(/[$,]/g, '')) || 0;
                            targetAmount += amount;
                            billData.push({
                                name: $(this).data('name'), // Get the data-name attribute
                                amount: $(this).val().trim()
                            });
                        }
                    });
                    localStorage.setItem('targetAmount', targetAmount);
                    
                    if (emptyFound) {
                        alert("Please enter amount in all bill fields");
                        return false;
                    }

                    localStorage.setItem('billData', JSON.stringify(billData));

                    $('#Step_2_section').hide();
                    $(next).show();

                    // if ($('input[name="who_are_fundraisers_for"]:checked').length > 0) {
                    //     // The input is checked
                    //     var who_are_fundraisers_for = $('input[name="who_are_fundraisers_for"]:checked').val();
                    //     localStorage.setItem('who_are_fundraisers_for', who_are_fundraisers_for);
                    //     $('input[value="' + localStorage.getItem('who_are_fundraisers_for') + '"]').prop('checked', true); // Check the radio button
                    //     $('#Step_2_section').hide();
                    //     $(next).show();
                    // } else {
                    //     // The input is not checked
                    //     alert('please select one');
                    // }
                }
                if (c_step == 3) { 
                    loadAndApplySelectedCategories();
                    generatePriceElems();
                    let savedBillData = localStorage.getItem('billData');
                    
                    if (savedBillData) {
                        let billData = JSON.parse(savedBillData);
                        
                        billData.forEach(function(bill) {
                            $('.target_amount[data-name="' + bill.name + '"]').val(bill.amount);
                        });
                    }
                    $('#Step_3_section').hide();
                    $(next).show();
                }
                if (c_step == 4) {
                    var photo = $('#filePicker').val();
                    let uploadedGallery = localStorage.getItem('gallery');
                    if (!photo) {
                        photo = $('#uploaded_cover_image').attr('src');
                    }
                    var youtube_vide_link = $('#youtube_vide_link').val();
                    if (uploadedGallery) {
                        localStorage.setItem('youtube_vide_link', youtube_vide_link);
                        $("#youtube_vide_link").val(localStorage.getItem('youtube_vide_link'));
                        $('#Step_4_section').hide();
                        $(next).show();
                        // if (youtube_vide_link) {

                        //     localStorage.setItem('youtube_vide_link', youtube_vide_link);
                        //     $("#youtube_vide_link").val(localStorage.getItem('youtube_vide_link'));
                        //     $('#Step_4_section').hide();
                        //     $(next).show();
                        // } else {
                        //     $('#youtube_vide_link').css('border', '1px solid red');
                        // }

                    } else {
                        alert('Please Select photo!');
                    }
                }
                if (c_step == 5) {
                    if (!editorInstance) {
                        console.error('CKEditor instance is not available.');
                        return;
                    }

                    var editorValue = editorInstance.getData() || '';

                    // Strip HTML + normalize whitespace
                    var plainText = editorValue
                        .replace(/<[^>]*>/g, ' ')             // remove tags
                        .replace(/&nbsp;|&#160;/gi, ' ')      // convert nbsp
                        .replace(/\s+/g, ' ')                 // collapse spaces
                        .trim();

                    // Empty validation
                    if (!plainText.length) {
                        $('#tell_your_story_error_message')
                            .html('Please fill out the "Tell your story" field.')
                            .show();
                        setTimeout(function () {
                            $('#tell_your_story_error_message').hide();
                        }, 3000);
                        return;
                    }

                    // Word-count validation (min 30 words)
                    var words = plainText.split(' ');
                    var wordCount = words.length;

                    if (wordCount < 30) {
                        $('#tell_your_story_error_message')
                            .html('Please write at least 30 words (currently: ' + wordCount + ').')
                            .show();
                        setTimeout(function () {
                            $('#tell_your_story_error_message').hide();
                        }, 3000);
                        return;
                    }

                    // Passed validations → save and go to next step
                    localStorage.setItem('editorValue', editorValue);
                    // editorInstance.setData(editorValue); // optional

                    $('#Step_5_section').hide();
                    $('#Step_6_section').show();
                }
                if (c_step == 6) {

                    var editor_1 = $('#editor_1').val().trim();
                    var Organization = $('#Organization').val();
                    var University  = localStorage.getItem('University') || '';
                    var Religion    = localStorage.getItem('Religion') || '';
                    var Interests   = JSON.parse(localStorage.getItem('Interests') || '[]');
                    var Demographic = $('#Demographic').val();

                    // Reset previous border colors
                    $('#editor_1, #University, #Religion, #Interests').css('border', '');

                    // Check if any field is empty
                    var isValid = true;

                    if (editor_1.trim() === '') {
                        $('#editor_1').css('border', '2px solid red'); // Add red border if empty
                        isValid = false;
                    } else {
                        isValid = true;

                    }

                    // If all fields are filled, show alert
                    if (isValid) {
                        var record_id = $('#fund_raise_id').val();
                        localStorage.setItem('editor_1', editor_1);
                        localStorage.setItem('Demographic', Demographic);
                        localStorage.setItem('Organization', Organization);
                        $('#editor_1').val(localStorage.getItem('editor_1'));
                        $('#Demographic').val(localStorage.getItem('Demographic'));
                        $('#Organization').val(localStorage.getItem('Organization'));
                        var youtube_vide_link = $("#youtube_vide_link").val()
                        if (record_id) {
                            var type = "update_fund_raise_request";
                        } else {
                            var type = "create_fund_raise_request";
                        }

                        console.log('record_id ok', record_id, 'type', type);
                        

                        var fund_raise_title = editor_1;
                        var search = $("#search").val();
                        var Zipcode = $('#Zipcode').val();
                        var state = $('#State').val();
                        var who_are_fundraisers_for = $('input[name="who_are_fundraisers_for"]:checked').val();
                        // var Total_bill_amount = $('#Total_bill_amount').val();
                        // var target_amount = $('#target_amount').val();
                        var target_amount = localStorage.getItem('targetAmount');
                        var uploaded_cover_image = $('#uploaded_cover_image').attr('src');
                        var editorValue = editorInstance.getData(); // Get the content from CKEditor instance
                        var selectedCategory = localStorage.getItem("selectedCategory");
                        var selectedItems = localStorage.getItem("selectedItems");
                        var gallery = localStorage.getItem("gallery");
                        var billAmounts = localStorage.getItem("billAmounts");
                        var billData = localStorage.getItem("billData");

                        if (!record_id) {
                    
                            $.ajax({
                                url: "inc/functions.php",
                                method: "post",
                                data: {
                                    type: type,
                                    fund_raise_title: fund_raise_title,
                                    // search: search,
                                    Zipcode: Zipcode,
                                    state: state,
                                    who_are_fundraisers_for: who_are_fundraisers_for,
                                    // Total_bill_amount: Total_bill_amount,
                                    target_amount: target_amount,
                                    selectedCategory: selectedCategory,
                                    selectedItems: selectedItems,
                                    billData: billData,
                                    billAmounts: billAmounts,
                                    gallery: gallery,
                                    // uploaded_cover_image: uploaded_cover_image,
                                    editorValue: editorValue,
                                    youtube_vide_link: youtube_vide_link,
                                    University: University,
                                    Religion: Religion,
                                    Interests: Interests,
                                    Demographic: Demographic,
                                    Organization: Organization,

                                },
                                success: function (response) {

                                    $('#fund_raise_id').val(response);
                                    // gat_fundraise_record_data();
                                    gat_application_record_data(editorInstance);
                                    localStorage.removeItem('Interests');
                                    localStorage.removeItem('Religion');
                                    localStorage.removeItem('State');
                                    localStorage.removeItem('Total_bill_amount');
                                    localStorage.removeItem('University');
                                    localStorage.removeItem('Zipcode');
                                    localStorage.removeItem('editorValue');
                                    localStorage.removeItem('editor_1');
                                    localStorage.removeItem('target_amount');
                                    localStorage.removeItem('searchedValue');
                                    localStorage.removeItem('uploaded_cover_image');
                                    localStorage.removeItem('who_are_fundraisers_for');
                                    localStorage.removeItem('youtube_vide_link');
                                    localStorage.removeItem('Demographic');


                                    // alert(response);
                                    $('#Step_6_section').hide();
                                    $(next).show();
                                }
                            });

                        } else {
                            console.log($.ajax());
                            console.log('record_id ok 1', record_id, 'type', type);
                            $.ajax({
                                url: "inc/functions.php",
                                method: "post",
                                data: {
                                    type: type,
                                    fund_raise_title: fund_raise_title,
                                    // search: search,
                                    Zipcode: Zipcode,
                                    state: state,
                                    who_are_fundraisers_for: who_are_fundraisers_for,
                                    // Total_bill_amount: Total_bill_amount,
                                    // target_amount: target_amount,
                                    selectedCategory: selectedCategory,
                                    selectedItems: selectedItems,
                                    billAmounts: billAmounts,
                                    gallery: gallery,
                                    // uploaded_cover_image: uploaded_cover_image,
                                    editorValue: editorValue,
                                    youtube_vide_link: youtube_vide_link,
                                    University: University,
                                    Religion: Religion,
                                    Interests: Interests,
                                    record_id: record_id,
                                    Demographic: Demographic,
                                    Organization: Organization,
                                },
                                success: function (response) {

                                    $('#fund_raise_id').val(response);
                                    gat_application_record_data(editorInstance);
                                    localStorage.removeItem('Interests');
                                    localStorage.removeItem('Religion');
                                    localStorage.removeItem('State');
                                    localStorage.removeItem('Total_bill_amount');
                                    localStorage.removeItem('University');
                                    localStorage.removeItem('Zipcode');
                                    localStorage.removeItem('editorValue');
                                    localStorage.removeItem('editor_1');
                                    localStorage.removeItem('target_amount');
                                    localStorage.removeItem('searchedValue');
                                    localStorage.removeItem('uploaded_cover_image');
                                    localStorage.removeItem('who_are_fundraisers_for');
                                    localStorage.removeItem('youtube_vide_link');
                                    localStorage.removeItem('Demographic');
                                    // alert(response);

                                    $('#Step_6_section').hide();
                                    $(next).show();
                                }
                            });
                            
                        }

                    }

                }
                if (c_step == 7) {
                    $('#Step_7_section').hide();
                    $(next).show();
                    renderBillIssuers();
                }

                // if (c_step == 8) {
                //     var application_id = $('#fund_raise_id').val();
                //     var issuers = [];
                //     var isValid = true;

                //     $('.bill-issuer').each(function(){
                //     var $blk = $(this);

                //     // 1) Identify the bill
                //     var keyRaw   = ($blk.data('key') || '').toString().trim();                // e.g. "Cancer Treatment"
                //     var titleTxt = ($blk.find('.bill-issuer__title').text() || '').trim();    // e.g. "Cancer Treatment - $1,500"
                //     var baseName = keyRaw || (titleTxt.split(' - $')[0] || '').trim();        // fallback to title
                //     if (!baseName) {
                //         // skip anonymous/template blocks
                //         return; 
                //     }
                //     var bill_key   = baseName.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/(^-|-$)/g,'');
                //     var bill_label = titleTxt || baseName;

                //     // 2) Read selection + manual fields (scoped to manual wrapper)
                //     var selectedCompany = $blk.find('select[id*="company_name_dropdown"]').val();
                //     var $manual = $blk.find('.company_details_form_wrapper_outer');

                //     var companyName = ($manual.find('[id$="company_name"]').val() || '').trim();
                //     var address     = ($manual.find('[id$="company_address"]').val() || '').trim();
                //     var email       = ($manual.find('[id$="company_email"]').val() || '').trim();
                //     var phone       = ($manual.find('[id$="company_phone"]').val() || '').trim();
                //     var website     = ($manual.find('[id$="company_website"]').val() || '').trim();

                //     // 3) Skip empty/manual-blank blocks (prevents “Bill Issuer” ghosts)
                //     var manualBlank = !companyName && !address && !email && !phone && !website;
                //     var usingManual = (selectedCompany === '');
                //     alert('0');

                //     if (usingManual && manualBlank) {
                //         // user didn’t choose from dropdown AND didn’t fill manual → ignore this block
                //         return;
                //     }
                //     alert('1');

                //     // 4) Validate manual when required
                //     if (usingManual) {
                //         if (!companyName || !address || !email || !phone || !website) {
                //         isValid = false;
                //         alert('Please complete all manual fields for "' + baseName + '".');
                //         return false; // break .each
                //         }
                //     }
                //     alert('2');

                //     // 5) Build payload
                //     var payload = { bill_key, bill_label, selectedCompany };
                //     if (usingManual) {
                //         Object.assign(payload, { company_name:companyName, address, email, phone, website });
                //     }

                //     issuers.push(payload);
                //     });

                //     if (!isValid || issuers.length === 0) { return; }

                //     $.ajax({
                //     url: 'inc/functions.php',
                //     method: 'POST',
                //     data: {
                //         type: 'Update_bill_data',
                //         application_id: application_id,
                //         issuers: JSON.stringify(issuers)
                //     },
                //     success: function(resp){
                //         try { var r = JSON.parse(resp); } catch(e){ r = {}; }
                //         if (r.status === 'success') {
                //             var map = {};
                //             $('#bill_issuers_container .bill-issuer').each(function(){
                //                 var $blk = $(this);
                //                 var key  = ($blk.data('key') || '').toString().trim() ||
                //                         ($blk.find('.bill-issuer__title').text()||'').split(' - ')[0].trim();
                //                 if (!key) return;

                //                 // Prefer the typed search value; if empty, take selected option text (excluding 000)
                //                 var name = ($blk.find('input[id*="company_name_search"]').val() || '').trim();
                //                 if (!name) {
                //                 var $opt = $blk.find('select[id*="company_name_dropdown"] option:selected');
                //                 if ($opt.length && $opt.val() !== '') name = ($opt.text()||'').trim();
                //                 }
                //                 map[key] = name; // can be '' if manual and not filled yet
                //             });
                //             localStorage.setItem('billIssuersMap', JSON.stringify(map));

                //             get_confirm_bill_data();
                //             $('#Step_8_section').hide();
                //             $(next).show();
                //             renderStep9();
                //         } else {
                //         alert('Save failed: ' + (r.message || 'Unknown error'));
                //         }
                //     },
                //     error: function(err){
                //         console.log('err', err)

                //         // default fallback
                //         let msg = 'Network/Server error while saving bill issuers';

                //         // Try to extract backend JSON: {"status":"error","message":"Manual fields missing"}
                //         if (err && err.responseText) {
                //             try {
                //                 const res = JSON.parse(err.responseText);
                //                 if (res && res.message) {
                //                     msg = res.message;
                //                 }
                //             } catch (e) {
                //                 console.warn('Failed to parse error JSON', e);
                //             }
                //         }

                //         alert(msg); 
                //     }
                //     });



                // }

                if (c_step == 8) {
                    var application_id = $('#fund_raise_id').val();
                    var issuers = [];
                    var isValid = true;

                    // $('.bill-issuer').each(function () {
                    //     var $blk = $(this);

                    //     // 1) Identify the bill
                    //     var keyRaw = ($blk.data('key') || '').toString().trim();                // e.g. "General Medical"
                    //     var titleTxt = ($blk.find('.bill-issuer__title').text() || '').trim();    // e.g. "General Medical - $150"
                    //     var baseName = keyRaw || (titleTxt.split(' - $')[0] || '').trim();
                    //     if (!baseName) {
                    //         return; // skip anonymous/template blocks
                    //     }
                    //     var bill_key = baseName.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
                    //     var bill_label = titleTxt || baseName;

                    //     // 2) Read selection + manual fields
                    //     var $companySelect = $blk.find('select[id*="company_name_dropdown"]');

                    //     var selectedCompany = $companySelect.val() || '';
                    //     var selectedCompanyName = $companySelect.find('option:selected').text().trim() || '';
                    //     var $manual = $blk.find('.company_details_form_wrapper_outer');

                    //     // IMPORTANT: use prefix selector to match company_name__general-medical, etc
                    //     var companyName = ($manual.find('input[id^="company_name__"]').val() || '').trim();
                    //     var address = ($manual.find('input[id^="company_address__"]').val() || '').trim();
                    //     var email = ($manual.find('input[id^="company_email__"]').val() || '').trim();
                    //     var phone = ($manual.find('input[id^="company_phone__"]').val() || '').trim();
                    //     var website = ($manual.find('input[id^="company_website__"]').val() || '').trim();

                    //     var manualBlank = !companyName && !address && !email && !phone && !website;
                    //     var usingManual = (selectedCompany == '');

                    //     console.log('usingManual, manualBlank', usingManual, manualBlank)

                    //     console.log(companyName, address, email, phone, website);
                    //     // 4) Validate manual when required
                    //     if (usingManual && !manualBlank) {
                    //         if (!companyName || !address || !email || !phone || !website) {
                    //             isValid = false;
                    //             alert('Please complete all manual fields for "' + baseName + '".');
                    //             return false; // break .each
                    //         }
                    //     }

                    //     if (selectedCompany !== '' && !manualBlank) {
                    //         isValid = false;
                    //         alert('Please choose either a name from the search/dropdown or enter it manually. You cannot use both.');
                    //         return false;
                    //     }

                    //     // 5) Build payload
                    //     var payload = { bill_key, bill_label, selectedCompany, selectedCompanyName };
                    //     if (usingManual) {
                    //         Object.assign(payload, {
                    //             company_name: companyName,
                    //             selectedCompanyName: companyName,
                    //             address,
                    //             email,
                    //             phone,
                    //             website
                    //         });
                    //     }

                    //     issuers.push(payload);
                    // });

                    // if (!isValid || issuers.length === 0) {
                    //     return;
                    // }

                    $('.bill-issuer').each(function () {
                        var $blk = $(this);

                        // 1) Identify the bill
                        var keyRaw = ($blk.data('key') || '').toString().trim();
                        var titleTxt = ($blk.find('.bill-issuer__title').text() || '').trim();
                        var baseName = keyRaw || (titleTxt.split(' - $')[0] || '').trim();
                        
                        if (!baseName) {
                            return; // skip anonymous/template blocks
                        }
                        
                        var bill_key = baseName.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
                        var bill_label = titleTxt || baseName;

                        // 2) Read selection + manual fields
                        var $companySelect = $blk.find('select[id*="company_name_dropdown"]');
                        var selectedCompany = $companySelect.val() || '';
                        var selectedCompanyName = $companySelect.find('option:selected').text().trim() || '';
                        
                        var $manual = $blk.find('.company_details_form_wrapper_outer');
                        var companyName = ($manual.find('input[id^="company_name__"]').val() || '').trim();
                        var address = ($manual.find('input[id^="company_address__"]').val() || '').trim();
                        var email = ($manual.find('input[id^="company_email__"]').val() || '').trim();
                        var phoneRaw = ($manual.find('input[id^="company_phone__"]').val() || '').trim();
                        var phoneDigits = phoneRaw.replace(/[^0-9]/g, '');
                        var website = ($manual.find('input[id^="company_website__"]').val() || '').trim();

                        // 3) Check if manual fields have any data
                        var hasManualData = companyName || address || email || phoneRaw || website;
                        var allManualFieldsFilled = companyName && address && email && phoneDigits && website;

                        console.log('Bill:', baseName);
                        console.log('Selected Company:', selectedCompany);
                        console.log('Has Manual Data:', hasManualData);
                        console.log('All Manual Fields Filled:', allManualFieldsFilled);

                        // Manual fields check - ALL 5 fields required
                        var companyName = ($manual.find('input[id^="company_name__"]').val() || '').trim();
                        var address = ($manual.find('input[id^="company_address__"]').val() || '').trim();
                        var email = ($manual.find('input[id^="company_email__"]').val() || '').trim();
                        var phoneRaw = ($manual.find('input[id^="company_phone__"]').val() || '').trim();
                        var phoneDigits = phoneRaw.replace(/[^0-9]/g, '');
                        var website = ($manual.find('input[id^="company_website__"]').val() || '').trim();

                        console.log('Cancer Treatment Fields:', {
                            companyName, address, email, phone: phoneRaw, website
                        });

                        // 4) Validation Logic
                        
                        // Case 1: Both dropdown selected AND manual data entered (NOT ALLOWED)
                        if (selectedCompany !== '' && hasManualData) {
                            isValid = false;
                            alert('Bill "' + baseName + '": Please choose EITHER dropdown OR manual entry, not both.');
                            return false;
                        }

                        // Case 2: Dropdown selected (Valid - proceed)
                        if (selectedCompany !== '') {
                            var payload = {
                                bill_key: bill_key,
                                bill_label: bill_label,
                                selectedCompany: selectedCompany,
                                selectedCompanyName: selectedCompanyName
                            };
                            issuers.push(payload);
                            return; // continue to next bill
                        }

                        // Case 3: Manual entry started but incomplete (NOT ALLOWED)
                        if (hasManualData && !allManualFieldsFilled) {
                            isValid = false;
                            alert('Bill "' + baseName + '": Please complete ALL manual fields (Company Name, Address, Email, Phone, Website).');
                            return false;
                        }

                        // Case 4: Manual entry complete (Valid - proceed)
                        if (allManualFieldsFilled) {
                            var payload = {
                                bill_key: bill_key,
                                bill_label: bill_label,
                                selectedCompany: '',
                                selectedCompanyName: companyName,
                                company_name: companyName,
                                address: address,
                                email: email,
                                phone: phoneDigits,
                                website: website
                            };
                            issuers.push(payload);
                            return; // continue to next bill
                        }

                        // Case 5: Nothing selected/entered (NOT ALLOWED)
                        isValid = false;
                        alert('Bill "' + baseName + '": Please either select a company from dropdown OR enter manual details.');
                        return false;
                    });

                    if (!isValid || issuers.length === 0) {
                        return;
                    }

                    console.log('Issuers payload:', JSON.stringify(issuers, null, 2)); // debug
                    //  localStorage.setItem('billIssuersMap', JSON.stringify(map));
                    localStorage.setItem('billIssuersTitleMap', JSON.stringify(issuers));
                    $.ajax({
                        url: 'inc/functions.php',
                        method: 'POST',
                        data: {
                            type: 'Update_bill_data',
                            application_id: application_id,
                            issuers: JSON.stringify(issuers)
                        },
                        success: function (resp) {
                            let r;
                            try { r = JSON.parse(resp); } catch (e) { r = {}; }

                            if (r.status === 'success') {
                                var map = {};
                                $('#bill_issuers_container .bill-issuer').each(function () {
                                    var $blk = $(this);
                                    var key = ($blk.data('key') || '').toString().trim() ||
                                        ($blk.find('.bill-issuer__title').text() || '').split(' - ')[0].trim();
                                    if (!key) return;

                                    var name = ($blk.find('input[id*="company_name_search"]').val() || '').trim();
                                    if (name == '') {
                                        name = $('.bill-issuer')?.find('.company_details_form_wrapper_outer')?.find('input[id^="company_name__"]')?.val()?.trim();
                                    } else if (!name) {
                                        var $opt = $blk.find('select[id*="company_name_dropdown"] option:selected');
                                        if ($opt.length && $opt.val() !== '') {
                                            name = ($opt.text() || '').trim();
                                        }
                                    }

                                    map[key] = name;
                                });
                                localStorage.setItem('billIssuersMap', JSON.stringify(issuers));

                                get_confirm_bill_data();
                                $('#Step_8_section').hide();
                                $(next).show();
                                renderStep9();
                            } else {
                                alert('Save failed: ' + (r.message || 'Unknown error'));
                            }
                        },
                        error: function (err) {
                            console.log('err', err);
                            let msg = 'Network/Server error while saving bill issuers';
                            if (err && err.responseText) {
                                try {
                                    const res = JSON.parse(err.responseText);
                                    if (res && res.message) msg = res.message;
                                } catch (e) { }
                            }
                            alert(msg);
                        }
                    });
                }


                if (c_step == 9) {
                    var fname = $('#fname').val();
                    var lname = $('#lname').val();
                    var DOB = $('#DOB').val();
                    var Account_No = $('#Account_No').val();
                    var Email = $('#Email').val();
                    var Phonee = $('#Phonee').val();
                    var Street_address = $('#Street_address_bill').val();
                    var City = $('#City_bill').val();
                    var State = $('#State_bill').val();
                    var Zipcode = $('#Zipcode_bill').val();

                    $('#fname, #lname, #DOB, #Account_No, #Email, #Phonee, #Street_address_bill, #City_bill, #State_bill, #Zipcode_bill').css('border', '');

                    var billBlocks = [];
                    var firstValues = null;
                    var valid = true;

                    $('#step9_billinfo_container .billinfo').each(function (idx) {
                        var $blk = $(this);
                        var key = ($blk.data('key') || '').toString().trim();
                        var title = ($blk.find('.billinfo__title').text() || '').trim();
                        var company = ''; // we wrote this earlier in title; we’ll parse-safe below if you store separately
                        var amount = '';

                        // Try to derive company/amount from title if you didn’t store separately
                        // Format: "Bill Name - Company ($1,500)"
                        var m = title.match(/^(.*?) - (.*?) \(\$([0-9,]+)\)$/);
                        if (m) { company = m[2]; amount = m[3]; }

                        // Fields (suffix-safe)
                        var $f = $blk.find('.billinfo__fields');
                        var mode = $f.attr('data-mode') || (idx === 0 ? 'different' : 'same');

                        var vals = {};
                        if (idx === 0 || mode === 'different') {
                            vals = {
                                bill_id_number: $f.find('[id^="bill_id_number"]').val().trim(),
                                holder_fullname: $f.find('[id^="bill_holder_fullname"]').val().trim(),
                                billing_address: $f.find('[id^="billing_address"]').val().trim(),
                                dob: $f.find('[id^="dob_holder"]').val().trim(),
                                phone: $f.find('[id^="phone_number"]').val().trim(),
                                account_number: $f.find('[id^="account_number"]').val().trim(),
                                email: ($f.find('[id^="email_address"]').val() || '').trim()
                            };

                            // Validate required (email optional)
                            ['bill_id_number', 'holder_fullname', 'billing_address', 'dob', 'phone', 'account_number'].forEach(function (k) {
                                if (!vals[k]) {
                                    valid = false;
                                }
                            });

                            if (idx === 0) firstValues = Object.assign({}, vals);
                        } else {
                            // mode === 'same'
                            if (!firstValues) { valid = false; }
                            vals = Object.assign({}, firstValues);
                        }

                        if (!key) {
                            // Fallback to heading base
                            key = (title.split(' - ')[0] || '').toLowerCase().replace(/[^a-z0-9]+/g, '-');
                        }

                        billBlocks.push({
                            bill_key: key.toLowerCase().replace(/[^a-z0-9]+/g, '-'),
                            bill_label: title,
                            company: company,
                            amount: amount, // optional; server normalizes
                            mode: (idx === 0) ? 'different' : mode,
                            bill_id_number: vals.bill_id_number,
                            holder_fullname: vals.holder_fullname,
                            billing_address: vals.billing_address,
                            dob: vals.dob,
                            phone: vals.phone,
                            account_number: vals.account_number,
                            email: vals.email
                        });
                    });

                    if (!valid) {
                        alert('Please complete the required bill details.');
                        return;
                    }

                    localStorage.setItem('step9Data', JSON.stringify({
                        fname, lname, DOB, Account_No, Email, Phonee, Street_address, City, State, Zipcode
                    }));

                    var application_id = $('#fund_raise_id').val();
                    if (!application_id) { alert('Application ID missing'); return; }

                    if (!billBlocks.length) {
                        alert('No bill info blocks found.');
                        return;
                    }

                    console.log('Sending payload:', application_id, billBlocks);
                    $.ajax({
                        url: "inc/functions.php",
                        method: "post",
                        data: {
                            type: "Update_donee_info",
                            application_id: application_id,
                            billBlocks: JSON.stringify(billBlocks)
                        },
                        success: function (resp) {
                            var r = {}; try { r = JSON.parse(resp); } catch (_) { }
                            if (r.status === 'success') {
                                // var typeLegacy = "Update_donee_info";
                                // $.post("inc/functions.php", {
                                //     type: typeLegacy,
                                //     application_id: application_id,
                                //     fname, lname, DOB, Account_No, Email, Phonee,
                                //     Street_address, City, State, Zipcode
                                // }).always(function () {
                                //     get_donee_information();
                                //     gat_application_record_data();
                                //     renderStep10();
                                //     $('#Step_9_section').hide();
                                //     $(next).show();
                                // });
                                get_donee_information();
                                gat_application_record_data();
                                renderStep10();
                                $('#Step_9_section').hide();
                                $(next).show();
                            } else {
                                alert('Save failed: ' + (r.message || 'Unknown error'));
                            }
                        },
                        error: function () { alert('Network/Server error while saving bill info'); }
                    });

                }

                // When loading the next step, retrieve data from localStorage and populate fields
                $(document).ready(function () {
                    // Retrieve data from localStorage
                    var savedData = localStorage.getItem('step9Data');

                    if (savedData) {
                        // Parse the saved data
                        var formData = JSON.parse(savedData);

                        // Populate the fields with saved data
                        $('#fname').val(formData.fname);
                        $('#lname').val(formData.lname);
                        $('#DOB').val(formData.DOB);
                        $('#Account_No').val(formData.Account_No);
                        $('#Email').val(formData.Email);
                        $('#Phonee').val(formData.Phonee);
                    }
                    if (localStorage.getItem('Bill_no')) {
                        $('#Bill_no').val(localStorage.getItem('Bill_no'));
                    }
                    if (localStorage.getItem('bill_holder_name')) {
                        $('#bill_holder_name').val(localStorage.getItem('bill_holder_name'));
                    }
                    if (localStorage.getItem('Bill_address')) {
                        $('#Bill_address').val(localStorage.getItem('Bill_address'));
                    }
                    if (localStorage.getItem('Amount_due')) {
                        $('#Amount_due').val(localStorage.getItem('Amount_due'));
                    }
                    if (localStorage.getItem('due_date')) {
                        $('#due_date').val(localStorage.getItem('due_date'));
                    }
                    if (localStorage.getItem('post_due_date')) {
                        $('#post_due_date').val(localStorage.getItem('post_due_date'));
                    }
                    if (localStorage.getItem('Account_info')) {
                        $('#Account_info').val(localStorage.getItem('Account_info'));
                    }
                });


                if (c_step == 10) {

                    var application_id = $('#fund_raise_id').val();
                    var blocks = [];
                    var ok = true;

                    var medCampaignName = localStorage.getItem('selectedCategory');
                    if(medCampaignName == 'medical'){
                        $(".medCampaignName").text('Medical Campaign');
                        $('#HipaaAuthSection6').show();
                    } else {
                        $(".medCampaignName").text('(Non-Medical Campaign)');
                        $('#HipaaAuthSection6').hide();
                    }

                    $('#step10_docs_container .docblock').each(function (idx) {
                        var $blk = $(this);
                        var title = ($blk.find('.docblock__title').text() || '').trim();
                        var key = ($blk.data('key') || '').toString();
                        // var suf = key ? slugify(key) : slugify(title.split(' - ')[0] || '');
                        var baseKey = key ? slugify(key) : slugify(title.split(' - ')[0] || '');
                        var suf = baseKey + '-' + idx;

                        // var url = $blk.find('[id$="uploaded_file_url"]').val().trim();
                        var url = $blk.find('.doc-uploader__url').val().trim();
                        if (!url) {
                            // require a file for each bill (change this if optional)
                            ok = false;
                            $blk.find('.uploader').css('outline', '2px solid red');
                            return false;
                        } else {
                            $blk.find('.uploader').css('outline', '');
                        }

                        // parse company + amount from the title for storage
                        var company = '', amount = '';
                        var m = title.match(/^(.*?) - (.*?) \(\$([0-9,]+)\)$/);
                        if (m) { company = m[2]; amount = m[3]; }

                        blocks.push({
                            bill_key: suf,
                            bill_label: title,
                            company: company,
                            amount: amount,
                            uploaded_file_url: url
                        });
                    });

                    if (!ok) { alert('Please upload a document for each bill.'); return; }
                    if (!blocks.length) { alert('Nothing to save.'); return; }

                    $.ajax({
                        url: 'inc/functions.php',
                        method: 'POST',
                        data: {
                            type: 'Update_Documentation_files',
                            application_id: application_id,
                            blocks: JSON.stringify(blocks)
                        },
                        success: function (resp) {
                            var r = {}; try { r = JSON.parse(resp); } catch (_) { }
                            if (r.status === 'success') {
                                // get_supporting_documentation();
                                $('#Step_10_section').hide();
                                $(next).show();
                            } else {
                                alert('Save failed: ' + (r.message || 'Unknown error'));
                            }
                        },
                        error: function () { alert('Network/Server error while saving documents'); }
                    });

                }
                if (c_step == 11) {
                    
                    var campaignCategory = localStorage.getItem('selectedCategory');
                    if(campaignCategory == 'medical'){
                        $("#campaignCategory").text('Medical Campaign');
                        $('#HipaaAuthSection6').show();
                    } else {
                        $("#campaignCategory").text('(Non-Medical Campaign)')
                        $('#HipaaAuthSection6').hide();
                    }

                    
                    var record_id = $('#fund_raise_id').val();
                    var download_id = $('#pdf_downloading_id').val();
                    // Required: two checkboxes
                    const a1 = $('#affirm_responsible').is(':checked');
                    const a2 = $('#affirm_authorized').is(':checked');

                    // Required: initials (all VISIBLE ones must be filled)
                    // Using :visible filter so hidden HIPAA fields on non-medical campaigns
                    // (and any other hidden initial fields) are not counted as required.
                    let initials = {};
                    let filledCount = 0;
                    let okInitials = true;
                    let $visibleInitials = $('.initial-input:visible');
                    let requiredInitials = $visibleInitials.length;
                    $visibleInitials.each(function () {
                        const key = $(this).data('initial-key') || 'initial';
                        const val = ($(this).val() || '').trim();

                        if (!val) {
                            $(this).addClass('initial-missing');
                        }
                        else {
                            $(this).removeClass('initial-missing');
                            initials[key] = val;
                            filledCount++;
                        }
                    });

                    // Required: name/email/phone as textboxes
                    const fullName = ($('#auth_full_name').val() || '').trim();
                    const email = ($('#auth_email').val() || '').trim();
                    const phone = ($('#auth_phone').val() || '').trim();

                    if (!a1 || !a2) {
                        alert('Please check the required affirmations.');
                        return { ok: false };
                    }
                    // if (!okInitials) {
                    //     alert('Please enter initials where requested.');
                    //     return { ok: false };
                    // }

                    if (filledCount < requiredInitials) {
                        alert('Please enter initials where requested.');
                        return { ok: false };
                    }

                    if (!fullName || !email || !phone) {
                        alert('Please complete Full Name, Email, and Phone Number.');
                        return { ok: false };
                    }

                    // HIPAA fields are required for medical campaigns only
                    if (campaignCategory === 'medical') {
                        const patientName = ($('#patientName').val() || '').trim();
                        const patientDOB = ($('#patientDOB').val() || '').trim();
                        const provider = ($('#healthcareProvider').val() || '').trim();
                        if (!patientName || !patientDOB || !provider) {
                            alert('Please complete Patient Name, Date of Birth, and Healthcare Provider in the HIPAA section.');
                            return { ok: false };
                        }
                    }

                    // Signature optional? If required, enforce here:
                    const sig = $('#signature_data_url').val();
                    // Uncomment to enforce:
                    if (!sig) { alert('Please add your signature.'); return { ok: false }; }

                    $("#sig_open_btn").remove();
                    var content = document.getElementById(download_id);

                    var opt = {
                        margin: 10,
                        filename: 'EverGrace_Docusign.pdf',
                        image: { type: 'jpeg', quality: 0.98 },
                        html2canvas: { scale: 2 },
                        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
                    };

                    html2pdf().from(content).set(opt).outputPdf('blob').then(function (blob) {
                        let formData = new FormData();
                        formData.append('file', blob, 'EverGrace_Docusign.pdf');
                        formData.append('record_id', record_id); // 👈 send record ID
                        fetch('upload_pdf.php', {
                            method: 'POST',
                            body: formData
                        })
                            .then(res => res.text())
                            .then(response => {
                                console.log("Upload Success:", response);

                                // Download locally after upload
                                // html2pdf().from(content).set(opt).save();
                            })
                            .catch(error => {
                                console.error("Upload Failed:", error);
                            });
                    });

                    type = "complete_application_request",
                        $.ajax({
                            url: "inc/functions.php",
                            method: "post",
                            data: {
                                type: type,
                                record_id: record_id,
                            },
                            success: function (data) {
                                // alert(data);
                                if (data) {
                                    $("#sig_open_btn").show();
                                    $('#Step_11_section').hide();
                                    $(next).show();
                                }
                            }

                        })

                }
                if (c_step == 12) {
                    localStorage.clear();
                    var record_id = $('#fund_raise_id').val();
                    window.location = 'user/verification.php?fundraier=' + record_id;
                    // $('#Step_12_section').hide();
                    // $(next).show();
                }

            })
            loadFormData();
            // Function to retrieve data from localStorage and populate fields

            $('.back').on('click', function (e) {
                e.preventDefault();
                var next = $(this).attr('href');
                var c_step = $(this).attr('data-c_step');
                $(next).show();
                if (c_step == 1) {

                    $('#Step_1_section').hide();
                }
                if (c_step == 2) {
                    $('#Step_2_section').hide();
                }
                if (c_step == 3) {
                    $('#Step_3_section').hide();
                    $('#Step_2_section').hide();
                    $('#check-23').prop('checked', true);
                }
                if (c_step == 4) {
                    $('#Step_4_section').hide();
                }
                if (c_step == 5) {
                    $('#Step_5_section').hide();
                }
                if (c_step == 6) {
                    $('#Step_6_section').hide();
                }
                if (c_step == 7) {
                    $('#Step_7_section').hide();
                }
                if (c_step == 8) {
                    $('#Step_8_section').hide();
                }
                if (c_step == 9) {
                    $('#Step_9_section').hide();
                }
                if (c_step == 10) {
                    $('#Step_10_section').hide();
                }
                if (c_step == 11) {
                    $('#Step_11_section').hide();
                }
                if (c_step == 12) {
                    $('#Step_12_section').hide();
                }

            })
            // Trigger file input click when the container is clicked
            $('#click_to_upload').click(function () {
                $('#photo_uploader').click();
            });
            if (localStorage.getItem('uploaded_cover_image')) {
                var img = $('<img />', {
                    src: localStorage.getItem('uploaded_cover_image'),
                    alt: 'Uploaded Image',
                    id: 'uploaded_cover_image',

                });
                $('#click_to_upload').html('');
                $('#click_to_upload').append(img);
            }
            // When the file is selected, start the upload
            $('#photo_uploader').change(function () {
                var formData = new FormData(); // Create a FormData object to send the file data

                var fileInput = $('#photo_uploader')[0]; // Get the file input element
                var file = fileInput.files[0]; // Get the selected file

                if (file) {
                    formData.append('file', file); // Append the file to the FormData object
                    formData.append('type', 'upload_file_to_the_server'); // Append the custom 'type' field to specify the type of request

                    // Send the file using AJAX
                    $.ajax({
                        url: 'inc/functions.php', // PHP file to handle the upload
                        type: 'POST',
                        data: formData,
                        contentType: false, // Do not set content-type
                        processData: false, // Don't process the data
                        success: function (response) {
                            // alert(response);
                            // Assuming the server returns the full file path on success
                            var data = JSON.parse(response);
                            if (data.success) {

                                localStorage.setItem('uploaded_cover_image', data.file_path);
                                // Create an image element
                                var img = $('<img />', {
                                    src: localStorage.getItem('uploaded_cover_image'),
                                    alt: 'Uploaded Image',
                                    id: 'uploaded_cover_image',

                                });

                                // Clear the current contents of the container and add the new image
                                $('#click_to_upload').html('');
                                $('#click_to_upload').append(img);

                                // Display the full file path or image on success
                                $('#file_path_display').html('<p>File uploaded: ' + data.file_path + '</p>');
                            } else {
                                $('#file_path_display').html('<p>Error uploading file.</p>');
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error('File upload failed:', error);
                            $('#file_path_display').html('<p>Error uploading file.</p>');
                        }
                    });
                } else {
                    alert("Please select a file.");
                }
            });

            $('#editor-container_3').click(function () {
                $('#file_uploadder').click(); // Open the file input dialog
            });

            if (localStorage.getItem('uploaded_file_url')) {

                // Handle image files (JPG, PNG, JPEG)
                if (localStorage.getItem('uploaded_file_url').endsWith('.jpg') || localStorage.getItem('uploaded_file_url').endsWith('.jpeg') || localStorage.getItem('uploaded_file_url').endsWith('.png')) {

                    var img = $('<img />', {
                        src: localStorage.getItem('uploaded_file_url'),
                        alt: 'Uploaded Image',
                        id: 'uploaded_image',
                        style: 'max-width: 100%; height: auto;' // Optional styling
                    });
                    // Clear the current contents of the container and add the new image
                    $('#editor-container_3').html('');
                    $('#editor-container_3').append(img);

                    $('#uploaded_file_url').val(localStorage.getItem('uploaded_file_url'));
                }
                // Handle PDF files
                else if (localStorage.getItem('uploaded_file_url').endsWith('.pdf')) {

                    var iframe = $('<iframe />', {
                        src: localStorage.getItem('uploaded_file_url'),
                        width: '300px',
                        height: '200px', // Adjust height as needed
                        frameborder: '0',
                        allowfullscreen: true
                    });
                    // Clear the current contents and add the iframe to display the PDF
                    $('#editor-container_3').html('');
                    $('#editor-container_3').append(iframe);

                    $('#uploaded_file_url').val(localStorage.getItem('uploaded_file_url'));
                }
            }

            $('#file_path_display_tsest').hide();
            $('#file_uploadder').change(function () {
                var formData = new FormData(); // Create a FormData object to send the file data

                var fileInput = $('#file_uploadder')[0]; // Get the file input element
                var file = fileInput.files[0]; // Get the selected file

                if (file) {
                    formData.append('file', file); // Append the file to the FormData object
                    formData.append('type', 'Upload_verification_doc'); // Append the custom 'type' field to specify the type of request

                    // Send the file using AJAX
                    $.ajax({
                        url: 'inc/functions.php', // PHP file to handle the upload
                        type: 'POST',
                        data: formData,
                        contentType: false, // Do not set content-type
                        processData: false, // Don't process the data
                        success: function (response) {
                            // alert(response);
                            // Assuming the server returns the full file path on success
                            var data = JSON.parse(response);
                            if (data.success) {
                                // Save the file path to localStorage


                                // Handle image files (JPG, PNG, JPEG)
                                if (data.file_path.endsWith('.jpg') || data.file_path.endsWith('.jpeg') || data.file_path.endsWith('.png')) {

                                    var img = $('<img />', {
                                        src: data.file_path,
                                        alt: 'Uploaded Image',
                                        id: 'uploaded_image',
                                        style: 'max-width: 100%; width:250px; height: 250px;' // Optional styling
                                    });
                                    // Clear the current contents of the container and add the new image
                                    $('#editor-container_3').html('');
                                    $('#editor-container_3').append(img);

                                    $('#uploaded_file_url').val(data.file_path);
                                }
                                // Handle PDF files
                                else if (data.file_path.endsWith('.pdf')) {
                                    var iframe = $('<iframe />', {
                                        src: data.file_path,
                                        width: '300px',
                                        height: '200px', // Adjust height as needed
                                        frameborder: '0',
                                        allowfullscreen: true
                                    });
                                    // Clear the current contents and add the iframe to display the PDF
                                    $('#editor-container_3').html('');
                                    $('#editor-container_3').append(iframe);

                                    $('#uploaded_file_url').val(data.file_path);
                                }

                                // Display the full file path or image on success
                                $('#file_path_display_tsestng').html('<p style="color:green;">File uploaded successfully!</p>');
                                $('#file_path_display_tsestng').show();
                            } else {
                                $('#file_path_display_tsestng').html('<p>Error uploading file.</p>');
                                $('#file_path_display_tsestng').show();
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error('File upload failed:', error);
                            $('#file_path_display_tsestng').html('<p>Error uploading file.</p>');
                            $('#file_path_display_tsestng').show();
                        }
                    });
                } else {
                    alert("Please select a file.");
                }
            });

            function gat_fundraise_record_data() {
                var record_id = $('#fund_raise_id').val(); 
                var type = "gat_application_record_data"; 

                $.ajax({
                    url: "inc/functions.php", 
                    method: "post", 
                    data: {
                        record_id: record_id,
                        type: type
                    },
                    dataType: "json",
                    success: function (response) {
                        if (response.status === "success") {
                            console.log("Record data:", response.data);
                            
                            $('#editor_1').val(response.data.fundraiser_title);
                            $('#University').val(response.data.university);
                            $('#Religion').val(response.data.religion);
                            $('#Interests').select2('val', response.data.interests);
                            $('#Demographic').select2('val', response.data.Demographic);
                            $('#Organization').val(response.data.organization);
                            $("#youtube_vide_link").val(response.data.youtube_vide_link)
                            $("#search").val(response.data.what_best_desc);
                            $('#Zipcode').val(response.data.zip);
                            $('#State').val(response.data.state);
                            $('input[value="' + response.data.fundraising_for + '"]').prop('checked', true);
                            $('input[value="' + response.data.what_best_desc + '"]').prop('checked', true);
                            $('#check-23').prop('checked', true);
                            $('#Total_bill_amount').val(response.data.total_bil_amount);
                            $('#target_amount').val(response.data.target_amount);
                            if (response.data.what_best_desc_type.includes('Medical')) {
                                $('#review_application_pdf').css('display', 'block');
                                $('#review_application_pdf_non_medical').css('display', 'none');
                                $('#pdf_downloading_id').val('review_application_pdf');
                            } else {
                                $('#review_application_pdf_non_medical').css('display', 'block');
                                $('#review_application_pdf').css('display', 'none');
                                $('#pdf_downloading_id').val('review_application_pdf_non_medical');
                            }
                            var img = $('<img />', {
                                src: response.data.cover_photo,
                                alt: 'Uploaded Image',
                                id: 'uploaded_cover_image',

                            });

                            if (response.data.cover_photo) {
                                $('#click_to_upload').html('');
                                $('#click_to_upload').html('<img src="' + response.data.cover_photo + '" alt="cover photo" id="uploaded_cover_image" />')
                            }

                            $('#Fundraiser_story').html(response.data.story);
                            $('#Fundraiser_catrgory').html(response.data.what_best_desc);
                            $('#Fundraiser_goal').html(Number(response.data.target_amount).toLocaleString('en-US', { style: 'currency', currency: 'USD' }));
                            $('#Fundraiser_title').html(response.data.fundraiser_title);
                            $('#Fundraiser_Demographic').html(response.data.Demographic);
                            $('#Fundraiser_University').html(response.data.university);
                            $('#Fundraiser_Organization').html(response.data.organization);
                            $("#Fundraiser_Interest").html(response.data.interests);
                            $('#Fundraiser_cover').attr("src", response.data.cover_photo);
                            $('#Fundraiser_Religon_wrapper').show();
                            $('#Fundraiser_Hobby_wrapper').show();
                            if (response.data.religion) {
                                if (response.data.religion == " " || response.data.religion == "") {
                                    $('#Fundraiser_Religon_wrapper').hide();
                                } else {
                                    $('#Fundraiser_Religon').html(response.data.religion);
                                }

                            } else {

                                $('#Fundraiser_Religon_wrapper').hide();
                            }


                            if (response.data.interest) {
                                if (response.data.interest == " " || response.data.interest == "") {
                                    $('#Fundraiser_Hobby_wrapper').hide();
                                } else {
                                    $('#Fundraiser_Hobby').html(response.data.interest);
                                }

                            } else {
                                $('#Fundraiser_Hobby_wrapper').hide();
                            }

                            $('#What_best_describes_why_you_are_fundraising_pdf').html(response.data.what_best_desc);
                            $('#Interest_pdf').html(response.data.interest || "N/A");
                            $('#University_pdf').html(response.data.university || "N/A");

                            $('#Religion_pdf').html(response.data.religion || "N/A");
                            $('#Give_your_fundraiser_a_title_pdf').html(response.data.fundraiser_title);
                            $('#Tell_your_story_pdf').html(response.data.story);
                            $('#Youtube_Link_pdf').html(response.data.youtube_vide_link);

                            if (response.data.cover_photo) {
                                $('#cover_photo_pdf').html('');
                                $('#cover_photo_pdf').append(img);
                            } else {
                                $('#cover_photo_pdf').html('');
                            }

                            let targetAmount = parseFloat(response.data.target_amount);

                            if (!isNaN(targetAmount)) {
                                let formattedAmount = '$' + targetAmount.toLocaleString('en-US', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });

                                $('#Target_Amount_pdf').html(formattedAmount);
                            } else {
                                $('#Target_Amount_pdf').html('$0.00'); // fallback if value is invalid
                            }

                            $('#Total_Bill_Amount_pdf').html(response.data.total_bil_amount);
                            $('#Who_are_you_fundraising_for_pdf').html(response.data.fundraising_for);

                            window.__billinfoPrefill = Array.isArray(response.data.billinfo) ? response.data.billinfo : [];
                            window.__docsPrefill = Array.isArray(response.data.documents) ? response.data.documents : [];
                            $(document).trigger('fund:data:ready');

                        } else {

                        }
                    },
                    error: function (xhr, status, error) {
                    }
                });
            }

        });
    </script>

    <style>
        #sign_up_verification_number_receive_modal .otc {
            position: relative;
            width: 320px;
            margin: 0 auto;
        }

        #sign_up_verification_number_receive_modal .otc fieldset {
            border: 0;
            padding: 0;
            margin: 0;
        }

        #sign_up_verification_number_receive_modal .otc fieldset div {
            display: flex;
            align-items: center;
            justify-content: center
        }

        #sign_up_verification_number_receive_modal .otc span {
            color: #353535;
            font-family: var(--font-family);
            font-size: 12px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
        }

        #sign_up_verification_number_receive_modal input[type="number"] {
            width: 44px;
            height: 39px;

            line-height: 1;
            margin: .1em;
            padding: 8px 0 4px;
            font-size: 1.6em;
            text-align: center;
            appearance: textfield;
            -webkit-appearance: textfield;
            border: 0;
            color: #073A39;
            border-radius: 6px;
            border-radius: 10px;
            border: 1px solid #D9D9D9;
        }

        #sign_up_verification_number_receive_modal input::-webkit-outer-spin-button,
        #sign_up_verification_number_receive_modal input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* 2 groups of 3 items */
        #sign_up_verification_number_receive_modal input[type="number"]:nth-child(n+4) {
            order: 2;
        }

        #sign_up_verification_number_receive_modal .otc div::before {
            content: '';
            height: 2px;
            width: 12px;
            margin: 0 .25em;
            order: 1;
            background: #fff;
            border-radius: 2px;
            opacity: .4;
        }

        /* From: https://gist.github.com/ffoodd/000b59f431e3e64e4ce1a24d5bb36034 */
        .otc label {
            border: 0 !important;
            clip: rect(1px, 1px, 1px, 1px) !important;
            -webkit-clip-path: inset(50%) !important;
            clip-path: inset(50%) !important;
            height: 1px !important;
            margin: -1px !important;
            overflow: hidden !important;
            padding: 0 !important;
            position: absolute !important;
            width: 1px !important;
            white-space: nowrap !important;
        }

        .select2-container--default .select2-selection--multiple {
            background-color: white;
            cursor: text;
            padding-bottom: 5px;
            padding-right: 5px;
            position: relative;
            border: 1.45px solid rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            padding: 11px 23px;
            width: 182px;
            height: 53px;
            font-family: var(--font-family);
            font-weight: 500;
            font-size: 15px;
            margin-right: 10px;
            overflow-y: auto;
            overflow-x: hidden;
        }

        @media (max-width: 1366px) {
            .select2-container--default .select2-selection--multiple {
                height: 40px;
                padding: 5px;
            }
        }

        @media (max-width: 768px) {
            .select2-container--default .select2-selection--multiple {
                width: 100%;
            }
        }

        /* Select2 placeholder text color */
        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: #000;
        }
    </style>
    <!-- ✅ Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#Interests').select2({
                placeholder: "Interests...",
                allowClear: true // Optional: adds a clear (×) button
            });
            $('#Organization').select2({
                placeholder: 'Select Organizations',
                allowClear: true,
                width: '100%'
            });
        });
    </script>

    <!-- Modal -->
    <script>
        $(document).ready(function () {

            $('#sign_up_modal_wrapper').show();
            $('#log_in_modal_wrapper').hide();
            $('#sign_up_verification_number_modal').hide();
            $('#sign_up_verification_number_receive_modal').hide();
            $('#target_amount').val(localStorage.getItem('target_amount'));
            $('#Total_bill_amount').val(localStorage.getItem('Total_bill_amount'));
            $('.show_modal_for_sign_up_login').on('click', function (e) {
                e.preventDefault();
                if ($('#check-23').is(':checked')) {
                    $('#check-23').next().css({ borderColor: '#333' });
                } else {
                    $('#check-23').next().css({ borderColor: 'red' });
                    return;
                }
                autoMappedSelectedItems();

                var state = $('#State').val();
                var Zipcode = $('#Zipcode').val();
                var search = $("#search").val();
                var selectedCategory = $('input[name="category"]:checked').val();

                localStorage.setItem('State', state);
                localStorage.setItem('Zipcode', Zipcode);
                localStorage.setItem('searchedValue', search);
                localStorage.setItem('selectedCategory', selectedCategory);

                var selectedItemsArray = [];
                var selectedItems = $('input[name="' + selectedCategory + '[]"]:checked');

                selectedItems.each(function (i, e) {
                    selectedItemsArray.push($(e).val());
                });
                localStorage.setItem('selectedItems', JSON.stringify(selectedItemsArray));

                let target_amount = 0;
                let amountError = false;
                let singleAmounts = {};
                $(document).find('.target_amount').each(function(){
                    singleAmountWrapper = $(this).closest(".single_amount_wrapper");
                    singleAmountStart = singleAmountWrapper.find(".start");
                    singleAmountEnd = singleAmountWrapper.find(".end");
                    if($(this).val() == ""){
                        $(this).closest('.how_much_would_like_field_wrapper').css('border', '1px solid red');
                        amountError = true;
                    }else if(singleAmountStart.val() == ""){
                        singleAmountStart.css('border', '1px solid red');
                        amountError = true;
                    }else if(singleAmountEnd.val() == ""){
                        singleAmountEnd.css('border', '1px solid red');
                        amountError = true;
                    }else{
                        $(this).closest('.how_much_would_like_field_wrapper').css('border', 'none');
                        singleAmountStart.css('border', 'none');
                        singleAmountEnd.css('border', 'none');
                        singleAmount = parseFloat($(this).val().replaceAll(",", ""));
                        // singleAmounts.push({"amount": singleAmount, name: $(this).data('name')});
                        singleAmounts[$(this).data('name')] = {"amount" : singleAmount, "start" : singleAmountStart.val(), "end" : singleAmountEnd.val()};
                        target_amount += singleAmount;
                    }
                });

                var Total_bill_amount = $('#Total_bill_amount').val();
                // var target_amount = $('#target_amount').val();
                if (amountError) {
                    $('#target_amount_wrapper').css('border', '1px solid red')
                } else {
                    localStorage.setItem('Total_bill_amount', Total_bill_amount);
                    localStorage.setItem('target_amount', target_amount);
                    localStorage.setItem('billAmounts', JSON.stringify(singleAmounts));
                    $('#target_amount').val(localStorage.getItem('target_amount'));
                    $('#Total_bill_amount').val(localStorage.getItem('Total_bill_amount'));

                    <?php

                    if (!isset($_SESSION['user'])) {

                        ?>
                        $('#Sign_Up_modal').attr('data-bs-backdrop', 'static');
                        $('#Sign_Up_modal').attr('data-bs-keyboard', 'false');
                        $('#Sign_Up_modal').modal('show');
                        $('.modal-backdrop').show();
                        <?php
                    } else {
                        if (isset($_SESSION['user']) && $_SESSION['user']['IsVerify'] == 'Yes') {
                            ?>
                            // Fetch My fundraisers for selected category
                            // IDs to target
                            // === Disable "Yourself" based on new eligibility rules =======================
                            // IDs to target
                            const ID_MAP = {
                                'yourself': '#lbl_who_are_fundraisers_1',
                                'someone else': '#lbl_who_are_fundraisers_2',
                                'third party organization': '#lbl_who_are_fundraisers_3'
                            };

                            const key = v => String(v || '').trim().toLowerCase();

                            function clearAvailability() {
                                Object.values(ID_MAP).forEach(sel => $(sel).removeClass('not_available loading'));
                            }

                            function setYourselfAvailability(isEligible) {
                                // If NOT eligible => add not_available to "Yourself"
                                const sel = ID_MAP['yourself'];
                                if (!sel) return;
                                $(sel).toggleClass('not_available', !isEligible);
                                $('#Step_3_section').hide();
                                $('#Step_2_section').show();
                            }

                            // Call this AFTER you toggle .not_available classes in success/complete
                            function refreshAvailabilityTooltips() {
                                const selector = '[data-bs-toggle="tooltip"], [data-toggle="tooltip"]';
                                document.querySelectorAll(selector).forEach(el => {
                                    const unavailable = el.classList.contains('not_available');

                                    // Set/clear title so the user sees the right text
                                    if (unavailable) {
                                        const msg = el.getAttribute('data-disabled-title') || '<?php echo $row['explanatory_three_2']; ?>';
                                        // Prefer data-bs-title for BS5, fallback to title for BS4
                                        el.setAttribute('data-bs-title', msg);
                                        el.setAttribute('title', msg);
                                    } else {
                                        el.removeAttribute('data-bs-title');
                                        el.removeAttribute('title');
                                        el.removeAttribute('data-original-title'); // BS4 residue
                                        el.removeAttribute('data-bs-original-title'); // BS5 residue
                                    }

                                    // Bootstrap 5 path
                                    if (window.bootstrap && bootstrap.Tooltip) {
                                        const existing = bootstrap.Tooltip.getInstance(el);

                                        if (unavailable) {
                                            if (existing) {
                                                existing.setContent({ '.tooltip-inner': el.getAttribute('data-bs-title') || el.getAttribute('title') || '' });
                                                existing.enable();
                                            } else {
                                                new bootstrap.Tooltip(el, { trigger: 'hover focus' });
                                            }
                                        } else {
                                            if (existing) existing.dispose();
                                        }
                                        return; // done for BS5
                                    }

                                    // Bootstrap 4 path (jQuery)
                                    if (typeof $ !== 'undefined' && $.fn.tooltip) {
                                        const $el = $(el);
                                        try {
                                            // Ensure plugin is initialized in a known state
                                            $el.tooltip('dispose');
                                        } catch (_) { }
                                        if (unavailable) {
                                            $el.tooltip({ trigger: 'hover focus', boundary: 'window' }); // creates + enables
                                        } else {
                                            // nothing to do; disposed above and attributes cleared
                                        }
                                    }
                                });
                            }

                            let selectedBillType = localStorage.getItem("bill_type") ?? localStorage.getItem("selectedCategory");

                            // Loading state
                            Object.values(ID_MAP).forEach(sel => $(sel).addClass('loading'));

                            $.ajax({
                                url: "inc/functions.php",
                                method: "POST",
                                dataType: "json",
                                data: {
                                    type: "get_category_eligibility",
                                    item: selectedBillType // e.g. "Medical", "Living", "Memorial", "School"
                                },
                                success: function (resp) {
                                    clearAvailability();
                                    // Expected: { status:'success', data:{ eligibility:'Eligible'|'Restricted'|'In Progress', countdown:'N/A'|number } }
                                    if (!resp || resp.status !== 'success' || !resp.data) {
                                        console.warn('Eligibility API error/empty', resp);
                                        // Be safe: if we can’t tell, leave "Yourself" enabled
                                        setYourselfAvailability(true);
                                        return;
                                    }
                                    const elig = String(resp.data.eligibility || '').toLowerCase();
                                    const isEligible = (elig === 'eligible');
                                    setYourselfAvailability(isEligible);
                                    if (isEligible) {
                                        $(ID_MAP['yourself']).removeClass('not_available');
                                    } else {
                                        $(ID_MAP['yourself']).addClass('not_available')
                                            .attr('data-disabled-title', '<?php echo $row['explanatory_three_2']; ?>'); // optional custom text
                                    }
                                },
                                error: function (xhr) {
                                    console.error('AJAX failed', xhr);
                                    clearAvailability();
                                    // Fail-open: allow Yourself if API fails
                                    setYourselfAvailability(true);
                                },
                                complete: function () {
                                    Object.values(ID_MAP).forEach(sel => $(sel).removeClass('loading'));
                                    refreshAvailabilityTooltips();
                                }
                            });

                            <?php
                        } else {
                            ?>
                            $('#Sign_Up_modal').attr('data-bs-backdrop', 'static');
                            $('#Sign_Up_modal').attr('data-bs-keyboard', 'false');
                            $('#Sign_Up_modal').modal('show');
                            $('#sign_up_modal_wrapper').hide();
                            $('#log_in_modal_wrapper').hide();
                            $('#sign_up_verification_number_modal').show();
                            $('#sign_up_verification_number_receive_modal').hide();
                            $('.modal-backdrop').show();
                            <?php
                        }

                    } ?>

                }

            })
            $('#log_in_modal_open_btn').on('click', function (e) {
                e.preventDefault();
                $('#sign_up_modal_wrapper').hide();
                $('#log_in_modal_wrapper').show();
            })
            $('#sign_in_modal_open_btn').on('click', function (e) {
                e.preventDefault();
                $('#sign_up_modal_wrapper').show();
                $('#log_in_modal_wrapper').hide();
            })
            $('#error_message_sign_up_form').hide();

            $('#sign_up_verification_number_send_code_btn').click(function (e) {
                e.preventDefault(); // Prevent form submission

                // Remove previous red borders
                $('.form-control').css('border', '1px solid #ccc');

                let isValid = true;

                // Validate phone number using intl-tel-input
                if (!$("#phone").val()) {
                    $('#phone').css('border', '2px solid red');
                    isValid = false;
                }

                // Validate if a radio button is selected
                if (!$("input[name='v_type']:checked").length) {
                    alert('Please select a verification method (Text message or Voice call).');
                    isValid = false;
                }

                // If form is valid, show verification modal and hide the current modal
                if (isValid) {
                    $('#exampleModalLabel').html('Verify this device');
                    $('#sign_up_verification_number_modal').hide();
                    $('#sign_up_verification_number_receive_modal').show();
                } else {
                    // alert('Please fill out all fields correctly.');
                }
            });
            $(document).ready(function () {
                $('#sign_up_verification_code_verify_btn').click(function (e) {
                    e.preventDefault(); // Prevent form submission

                    let isValid = true;

                    // Check each field by ID
                    if ($('#one').val() === '') {
                        $('#one').css('border', '2px solid red');
                        isValid = false;
                    }

                    if ($('#two').val() === '') {
                        $('#two').css('border', '2px solid red');
                        isValid = false;
                    }

                    if ($('#three').val() === '') {
                        $('#three').css('border', '2px solid red');
                        isValid = false;
                    }

                    if ($('#four').val() === '') {
                        $('#four').css('border', '2px solid red');
                        isValid = false;
                    }

                    if ($('#five').val() === '') {
                        $('#five').css('border', '2px solid red');
                        isValid = false;
                    }

                    if ($('#six').val() === '') {
                        $('#six').css('border', '2px solid red');
                        isValid = false;
                    }

                    // If any field is empty, stop further validation
                    if (!isValid) {
                        return;
                    }

                    // Combine the values of all fields into a 6-digit code
                    let code = $('#one').val() + $('#two').val() + $('#three').val() + $('#four').val() + $('#five').val() + $('#six').val();

                    // Check if the code is equal to '123456'
                    if (code === '123456') {
                        // If the code matches, change the borders to green for each field
                        $('#one').css('border', '2px solid green');
                        $('#two').css('border', '2px solid green');
                        $('#three').css('border', '2px solid green');
                        $('#four').css('border', '2px solid green');
                        $('#five').css('border', '2px solid green');
                        $('#six').css('border', '2px solid green');

                        // Hide the current modal
                        $('#Sign_Up_modal').modal('hide');

                        // Show the next modal after 1 second
                        setTimeout(function () {
                            $('#sign_up_verification_number_receive_modal').hide();
                            $('#sign_up_modal_wrapper').show();
                        }, 1000);

                        // Remove the backdrop (this is optional depending on your modal implementation)
                        $('.modal-backdrop').removeClass('show');
                        $('.modal-backdrop').hide();
                        $('#Step_3_section').hide();
                        $('#Step_4_section').show();
                    } else {
                        // If the code does not match, show an alert (or handle as needed)
                        // alert('Invalid code. Please try again.');
                    }
                });
            });


        })

        $(document).ready(function () {
            // Keyup event for the search input
            $('#search').on('keyup', function () {
                var query = $(this).val().toLowerCase();
                var matchCount = 0;

                // If the search box is empty, hide the results wrapper and exit
                if (query.length === 0) {
                    $('#searchResultsWrapper').hide();
                    return;
                } else {
                    $('#searchResultsWrapper').show(); // Show the wrapper if there is a query
                }

                // Loop through each item in the wrapper and filter based on the query
                $('.what_best_describes_item').each(function () {
                    var text = $(this).text().toLowerCase();

                    if (text.indexOf(query) !== -1) { // If there's a match
                        $(this).show();
                        matchCount++;
                        if (matchCount === 5) {
                            return false; // Stop after 5 matches
                        }
                    } else {
                        $(this).hide(); // Hide non-matching items
                    }
                });

                // If there are no matches, hide the wrapper
                if (matchCount === 0) {
                    $('#searchResultsWrapper').hide();
                }
            });

            // Click event to add the clicked item value to the search field
            // And also check the respective radio button
            $('.what_best_describes_item').on('click', function () {
                var selectedItem = $(this).text(); // Get the clicked item's text
                $('#search').val(selectedItem); // Set it as the value of the search input field

                // Hide the results wrapper after selecting an item
                $('#searchResultsWrapper').hide();

                // Check the corresponding radio button based on the clicked item
                $('input[value="' + selectedItem + '"]').prop('checked', true); // Check the radio button
            });
            $('.sign_in_modal_open_btn_donee').on('click', function (e) {
                e.preventDefault();
                // Modal ko show karte hain
                $('#Sign_Up_modal').modal('show');

                // Ensure modal backdrop shows
                $('.modal-backdrop').show();

                // Hide other modals
                $('#sign_up_modal_wrapper').hide();
                $('#log_in_modal_wrapper').show();
                $('#sign_up_verification_number_modal').hide();
                $('#sign_up_verification_number_receive_modal').hide();
            })


            <?php
            if (isset($_GET['fundraiser'])) {
                ?>
                $('#Step_1_section').hide();
                $('#Step_2_section').hide();
                $('#Step_3_section').hide();
                $('#Step_4_section').hide();
                $('#Step_5_section').hide();
                $('#Step_6_section').hide();
                $('#Step_7_section').show();
                $('#Step_8_section').hide();
                $('#Step_9_section').hide();
                $('#Step_10_section').hide();
                $('#Step_11_section').hide();
                $('#Step_12_section').hide();
                <?php
            } ?>
        });

        $(document).ready(function(){

            const params = new URLSearchParams(window.location.search);
            const status = params.get("status");

            if(status === "true"){
                
                // Step change
                $('#Step_3_section').hide();
                $('#Step_4_section').show();

                // Category logic
                var checkCategoryList = localStorage.getItem('selectedItems');
                if(checkCategoryList && checkCategoryList.length > 0){
                    localStorage.setItem('needToApplyCategories', 'true');
                }

                // URL clean karo taake reload loop na bane
                window.history.replaceState({}, document.title, window.location.pathname);

            }

        });

    </script>

    <script>
        $(document).ready(function () {
            // Add new block on Add button click
            $('#company_details_add_block_button').click(function (e) {
                e.preventDefault(); // Prevent default action (if it's a form submit)

                // Clone the first company details block
                var newFormBlock = $('.company_details_block').first().clone();

                // Optionally, reset the values of the cloned inputs
                newFormBlock.find('input').val('');

                // Add Remove button to the new form block
                newFormBlock.append('<div class="col-xxl-6 col-xl-6 ccol-lg-6 col-md-6 col-sm-12 col-12"><div class="field_wrapper"><button type="button" class="remove_button ">Remove</button></div></div>');

                // Append the cloned block to the company details form wrapper
                $('.company_details_form_wrapper_outer').append(newFormBlock);
            });

            // Remove the specific form block when Remove button is clicked
            $(document).on('click', '.remove_button', function () {
                // Remove the parent of the clicked Remove button (which is the form block)
                $(this).closest('.company_details_block').remove();
            });
            $('.Skip_step_to_next').on('click', function (e) {
                e.preventDefault();
                var next = $(this).attr('href');
                var c_step = $(this).data('c_step');
                $(next).show();
                if (c_step == 1) {

                    $('#Step_1_section').hide();
                }
                if (c_step == 2) {
                    $('#Step_2_section').hide();
                }
                if (c_step == 3) {
                    $('#Step_3_section').hide();
                }
                if (c_step == 4) {
                    localStorage.removeItem('uploaded_cover_image');
                    localStorage.removeItem('youtube_vide_link');
                    $('#click_to_upload').html('<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 50 50" fill="none"><path d="M41.5846 6.3927C42.6835 6.3927 43.7374 6.82925 44.5145 7.60631C45.2915 8.38336 45.7281 9.43728 45.7281 10.5362V39.5408C45.7281 40.6397 45.2915 41.6936 44.5145 42.4707C43.7374 43.2477 42.6835 43.6843 41.5846 43.6843H8.43648C7.33755 43.6843 6.28363 43.2477 5.50657 42.4707C4.72952 41.6936 4.29297 40.6397 4.29297 39.5408V10.5362C4.29297 9.43728 4.72952 8.38336 5.50657 7.60631C6.28363 6.82925 7.33755 6.3927 8.43648 6.3927H41.5846ZM41.5846 10.5362H8.43648V31.4609L18.7849 21.1146C19.0254 20.874 19.3109 20.6832 19.6251 20.553C19.9394 20.4228 20.2762 20.3558 20.6163 20.3558C20.9565 20.3558 21.2933 20.4228 21.6075 20.553C21.9218 20.6832 22.2073 20.874 22.4478 21.1146L30.8694 29.5383L33.4343 26.9735C33.6748 26.733 33.9603 26.5421 34.2745 26.412C34.5888 26.2818 34.9256 26.2148 35.2657 26.2148C35.6058 26.2148 35.9427 26.2818 36.2569 26.412C36.5711 26.5421 36.8566 26.733 37.0971 26.9735L41.5846 31.463V10.5362ZM32.2617 14.6797C33.0859 14.6797 33.8763 15.0071 34.4591 15.5899C35.0419 16.1727 35.3693 16.9632 35.3693 17.7873C35.3693 18.6115 35.0419 19.402 34.4591 19.9848C33.8763 20.5676 33.0859 20.895 32.2617 20.895C31.4375 20.895 30.647 20.5676 30.0642 19.9848C29.4814 19.402 29.154 18.6115 29.154 17.7873C29.154 16.9632 29.4814 16.1727 30.0642 15.5899C30.647 15.0071 31.4375 14.6797 32.2617 14.6797Z" fill="#353535"></path></svg><p>Click upload your photo here</p>');
                    $('#photo_uploader').val('');
                    $('#youtube_vide_link').val('');
                    $('#uploaded_cover_image').attr('src', '');
                    $('#Step_4_section').hide();
                }
                if (c_step == 5) {
                    if (editorInstance) {

                        localStorage.removeItem('editorValue');
                        editorInstance.setData(''); // Get the content from CKEditor instance
                        $('#Step_5_section').hide();
                    } else {
                        $('#Step_5_section').hide();
                    }

                }
                if (c_step == 6) {
                    $('#Step_6_section').hide();
                }
                if (c_step == 7) {
                    $('#Step_7_section').hide();
                }
                if (c_step == 8) {
                    $('#Step_8_section').hide();
                }
                if (c_step == 9) {
                    $('#Step_9_section').hide();
                }
                if (c_step == 10) {
                    $('#Step_10_section').hide();
                }
                if (c_step == 11) {


                }
                if (c_step == 12) {
                    $('#Step_12_section').hide();
                }
            })
        });

        const MS_PER_DAY = 86400000;

        // normalize to noon to dodge DST edges
        function atNoon(d) { d.setHours(12, 0, 0, 0); return d; }
        function parseISO(s) { const d = new Date(s); return isNaN(d) ? null : d; }

        function updateRow($row) {
            const sVal = $row.find('.start').val();
            const eVal = $row.find('.end').val();
            const $s = $row.find('.start');
            const $e = $row.find('.end');
            const $diff = $row.find('.diff');
            
            // reset state
            $s.removeClass('err ok');
            $e.removeClass('err ok');
            $e.removeAttr('title');
            $s.removeAttr('title');
            
            if (!sVal || !eVal) {
                $diff.text('—');
                return;
            }
            
            const s = parseISO(sVal), e = parseISO(eVal);
            
            if (!s || !e) {
                $diff.text('—');
                return;
            }
            
            const ms = atNoon(new Date(e)) - atNoon(new Date(s));
            
            if (ms < 0) {
                $diff.text('Invalid');
                $e.addClass('err').attr('title', 'End date must be ≥ start date');
                return;
            }
            
            // exclusive diff (full days between)
            const totalDays = Math.floor(ms / MS_PER_DAY);
            
            // Convert days to months and days
            const months = Math.floor(totalDays / 30); // Approximate each month to 30 days
            const days = totalDays % 30;
            
            // Display as "X months and Y days"
            if (months > 0 && days > 0) {
                $diff.text(`${months} month(s) and ${days} day(s)`);
            } else if (months > 0) {
                $diff.text(`${months} month(s)`);
            } else if (days > 0) {
                $diff.text(`${days} day(s)`);
            } else {
                $diff.text('—');  // Edge case if no difference
            }
            
            // Add 'ok' classes
            $s.addClass('ok');
            $e.addClass('ok');
        }


        // live handlers
        $('.main_amount_wrapper').on('input change', 'input.start, input.end', function () {
            const $row = $(this).closest('.single_amount_wrapper');
            // Set end.min when start changes (HTML constraint + UI help)
            if ($(this).hasClass('start')) {
                const sVal = $(this).val();
                $row.find('.end').attr('min', sVal || null);
            }
            updateRow($row);
        });

    </script>
    <script>
        const billInput = document.getElementById('Total_bill_amount');

        if (billInput) {
            billInput.addEventListener('input', function () {
                let value = this.value.replace(/[^0-9.]/g, '');

                // keep only the first decimal point
                const parts = value.split('.');
                if (parts.length > 2) {
                    value = parts[0] + '.' + parts.slice(1).join('');
                }

                const hadTrailingDot = value.endsWith('.');
                let [wholePart = '', decimalPart] = value.split('.');

                if (wholePart) {
                    wholePart = Number(wholePart).toLocaleString('en-US');
                }

                if (decimalPart !== undefined) {
                    decimalPart = decimalPart.slice(0, 2); // limit to cents
                    this.value = decimalPart.length ? `${wholePart}.${decimalPart}` : `${wholePart}.`;
                } else if (hadTrailingDot) {
                    this.value = `${wholePart}.`;
                } else {
                    this.value = wholePart;
                }
            });
        }
    </script>
    <script>
        (function ($) {
            const $picker = $('#filePicker');
            const $gallery = $('#gallery');
            const $editorModal = new bootstrap.Modal(document.getElementById('editorModal'));
            const $editImg = $('#editImg');

            let cropper = null;
            let editingCard = null;

            // Remove previous click/change handlers tied to #filePicker
            $('#btnAdd').off('click');
            $('#filePicker').off('change');

            // Use a disposable input each time user clicks the button
            $('#btnAdd').on('click', function (e) {
                e.preventDefault();

                const input = document.createElement('input');
                input.type = 'file';
                input.accept = 'image/*';
                input.multiple = true;
                // keep it in DOM briefly; don't use display:none to avoid iOS quirks
                input.style.position = 'fixed';
                input.style.left = '-9999px';
                input.style.opacity = '0';

                document.body.appendChild(input);

                input.addEventListener('change', function () {
                    const picked = Array.from(input.files || []);
                    console.log('picked', picked.length, picked.map(f => f.name));

                    if (picked.length) {
                        picked.forEach(addCard);                  // your existing function
                        setTimeout(() => $('#btnUploadAll').trigger('click'), 0);
                    }

                    // cleanup
                    document.body.removeChild(input);
                }, { once: true });

                // must be inside a user gesture (this handler) → safe for iOS Safari
                input.click();
            });

            // create a Bootstrap card for each image
            function addCard(file) {
                const url = URL.createObjectURL(file);
                const col = $(`
                <div class="col">
                    <div class="card shadow-sm">
                    <img class="card-img-top" src="${url}" alt="">
                    <div class="card-body py-2">
                        <div class="d-flex justify-content-between">
                        <span class="badge bg-secondary file-state">Original</span>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-primary btn-edit"><i class="bi bi-pencil-square"></i></button">
                            <button class="btn btn-outline-danger btn-remove"><i class="bi bi-trash"></i></button>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
                `);
                // keep current blob on card element
                col[0]._blob = file;
                $gallery.append(col);

                // col.find('.btn-edit').on('click', () => openEditor(col[0]));
                col.find('.btn-remove').on('click', () => col.remove());
            }
            
            // function openEditor(cardEl, blobOrUrl){
            //   window.editingCard = cardEl;
            
            //   // pick source
            //   const useBlob = blobOrUrl instanceof Blob;
            //   const srcUrl  = useBlob ? URL.createObjectURL(blobOrUrl) : String(blobOrUrl || '');
            
            //   if (!useBlob && !srcUrl) {
            //     console.error('openEditor: no blob or url provided');
            //     alert('Could not open editor (no source).');
            //     return;
            //   }
            
            //   $editImg.attr('src', srcUrl);
            
            //   // wait modal shown so image has size
            //   $('#editorModal').one('shown.bs.modal', () => {
            //     try {
            //       if (window.cropper) cropper.destroy();
            //       cropper = new Cropper($editImg[0], {
            //         viewMode: 1,
            //         autoCropArea: 1,
            //         background: false,
            //         movable: true,
            //         zoomable: true,
            //         rotatable: true,
            //         responsive: true,
            //       });
            //     } catch (e) {
            //       console.error('Cropper init failed:', e);
            //       alert('Could not initialize editor.');
            //     }
            //   });
            
            //   // clean up on hide
            //   $('#editorModal').one('hidden.bs.modal', () => {
            //     try { if (cropper) { cropper.destroy(); cropper = null; } } catch(e){}
            //     $editImg.attr('src', '');
            //     window.editingCard = null;
            //   });
            
            //   $editorModal.show();
            // }
            
            function openEditor(cardEl, blobOrUrl){
              window.editingCard = cardEl;
            
              // pick source
              const useBlob = blobOrUrl instanceof Blob;
              const srcUrl  = useBlob ? URL.createObjectURL(blobOrUrl) : String(blobOrUrl || '');
            
              if (!useBlob && !srcUrl) {
                console.error('openEditor: no blob or url provided');
                alert('Could not open editor (no source).');
                return;
              }
            
              $editImg.attr('src', srcUrl);
            
              // wait modal shown so image has size
              $('#editorModal').one('shown.bs.modal', () => {
                try {
                  if (window.cropper) cropper.destroy();
                  cropper = new Cropper($editImg[0], {
                    viewMode: 1,
                    autoCropArea: 1,
                    background: false,
                    dragMode: 'move', 
                    movable: true,
                    zoomable: true,
                    rotatable: true,
                    scalable: true,          
                    cropBoxMovable: true,    
                    cropBoxResizable: true,  
                    responsive: true,
                    restore: false,
                    guides: true,
                    center: true,
                    highlight: true,
                    wheelZoomRatio: 0.1,
                  });
                } catch (e) {
                  console.error('Cropper init failed:', e);
                  alert('Could not initialize editor.');
                }
              });
            
              // clean up on hide
              $('#editorModal').one('hidden.bs.modal', () => {
                try { if (cropper) { cropper.destroy(); cropper = null; } } catch(e){}
                $editImg.attr('src', '');
                window.editingCard = null;
              });
            
              $editorModal.show();
            }
            
            let currentDragMode = 'move';
            let isMoveMode = true;
            // toolbar actions
            $('.modal-footer').on('click', '[data-act]', function(){
                const act = $(this).data('act');
                if (!act) return;
            
                if (act === 'cancel') return;
                
                if (!cropper) return;
                
                isMoveMode = !isMoveMode;

                  if (isMoveMode) {
                    cropper.setDragMode('move');
                
                    cropper.options.cropBoxMovable = false;
                    cropper.options.cropBoxResizable = false;
                
                    $(this).removeClass('btn-outline-secondary')
                           .addClass('btn-outline-primary')
                           .html('<i class="bi bi-arrows-move"></i> Move');
                  } else {
                    cropper.setDragMode('crop');
                
                    cropper.options.cropBoxMovable = true;
                    cropper.options.cropBoxResizable = true;
                
                    $(this).removeClass('btn-outline-primary')
                           .addClass('btn-outline-secondary')
                           .html('<i class="bi bi-crop"></i> Crop');
                  }
                
                if (act === 'toggle-drag') {
                    currentDragMode = currentDragMode === 'move' ? 'crop' : 'move';
                    cropper.setDragMode(currentDragMode);
                }
                
                if (act === 'rotate-90') cropper.rotate(-90);
                if (act === 'rotate+90') cropper.rotate(90);
                if (act === 'zoom-in')   cropper.zoom(0.1);
                if (act === 'zoom-out')  cropper.zoom(-0.1);
                if (act === 'reset')     cropper.reset();
            
                if (act === 'save') {
                  const canvas = cropper.getCroppedCanvas({}); // optionally set {width,height}
                  canvas.toBlob((blob) => {
                    if(!editingCard){
                        editingCard = window.editingCard;
                    }
                    // store edited blob back on card
                    editingCard._blob = blob;
                    // update preview
                    const img = editingCard.querySelector('img.card-img-top');
                    img.src = URL.createObjectURL(blob);
                    $(editingCard).find('.file-state').removeClass('bg-secondary').addClass('bg-info').text('Edited');
                    $editorModal.hide();
            
                    const id = editingCard?.dataset?.id;
                    const filename = editingCard?.dataset?.filename;
                    if (id && filename) {
                    const fd = new FormData();
                    fd.append('type', 'replace_image');
                    fd.append('id', id);
                    fd.append('filename', filename);
                    fd.append('file', blob, filename);
            
                    $.ajax({
                        url: 'inc/functions.php',
                        method: 'POST',
                        data: fd,
                        processData: false,
                        contentType: false
                    }).done(function(res){
                        const data = typeof res === 'string' ? JSON.parse(res) : res;
                        if (data?.success) {
                        // refresh localStorage and UI
                        const gallery = JSON.parse(localStorage.getItem('gallery') || '[]');
                        const it = gallery.find(x => x.id === id);
                        if (it) {
                            it.url = data.url;       // server returns cache-busted URL
                            it.edited = true;
                            it.updatedAt = Date.now();
                            localStorage.setItem('gallery', JSON.stringify(gallery));
                        }
                        } else {
                        alert((data && data.message) || 'Replace failed');
                        }
                    }).fail(() => alert('Replace failed'));
                    }
                  }, 'image/jpeg', 0.9);
                }
              });

            $(document).on('click', '.btn-edit', async function () {
                const card = this.closest('.col');
                const id = card.dataset.id;
                const filename = card.dataset.filename;

                // from LS first; if missing, fallback to current img src
                const gallery = getGallery();
                const item = gallery.find(x => x.id === id);
                const url = item?.url || card.querySelector('img.card-img-top')?.getAttribute('src');

                if (!url) { alert('Could not find image URL.'); return; }

                let blob = card._blob instanceof Blob ? card._blob : null;
                if (!blob) blob = await fetchBlobOrNull(url);

                // Open with blob if we have one; else open with URL (works if same-origin)
                openEditor(card, blob || url);
            });

            // REMOVE (delegated)
            $(document).on('click', '.btn-remove', function () {
                const card = this.closest('.col');
                const id = card.dataset.id;
                const filename = card.dataset.filename;

                // Remove from LS first
                const g = normalizeGallery().filter(x => x.id !== id);
                setGallery(g);

                // If uploaded, ask server to delete (non-blocking)
                if (id && filename) {
                    const fd = new FormData();
                    fd.append('type', 'delete_image');
                    fd.append('id', id);
                    fd.append('filename', filename);
                    $.ajax({ url: ENDPOINT, method: 'POST', data: fd, processData: false, contentType: false });
                }

                // Remove from UI
                card.remove();
            });

            async function addAvatarFromUrl(avatarId, src) {
                try {
                    const resp = await fetch(src);
                    if (!resp.ok) throw new Error('Failed to load avatar image');
                    const blob = await resp.blob();

                    const ext = (src.split('.').pop() || 'jpg').split('?')[0];
                    const fileName = `avatar_${avatarId}.${ext}`;

                    const file = new File([blob], fileName, { type: blob.type || 'image/jpeg' });

                    addCard(file);

                    setTimeout(() => $('#btnUploadAll').trigger('click'), 0);
                } catch (e) {
                    console.error(e);
                    alert('Could not use this avatar.');
                }
            }

            $(document).ready(function () {
                $('#image').on('change', function (e) {
                    const files = this.files;
                    if (files && files[0]) {
                        $('#preview').attr('src', URL.createObjectURL(files[0]));
                        $('#chosen_avatar_id').val('');
                        $('.avatar-cell.selected').removeClass('selected');
                    }
                });

                $('#avatarGrid').on('click', '.avatar-cell', function () {
                    const $cell = $(this);

                    $('.avatar-cell.selected').removeClass('selected');
                    $cell.addClass('selected');

                    $('#chosen_avatar_id').val($cell.data('id'));

                    const avatarId = $cell.data('id');
                    const src = $cell.data('src');
                    if (src) {
                        $('#preview').attr('src', src);
                    }

                    $('#image').val('');

                    const $cards = $('.btn-remove').closest('.col');

                    $cards.each(function () {
                        const $card = $(this);
                        const id = $card.data('id');
                        const filename = $card.data('filename');

                        const g = normalizeGallery().filter(x => String(x.id) !== String(id));
                        setGallery(g);

                        if (id && filename) {
                            const fd = new FormData();
                            fd.append('type', 'delete_image');
                            fd.append('id', id);
                            fd.append('filename', filename);

                            $.ajax({
                                url: ENDPOINT,
                                method: 'POST',
                                data: fd,
                                processData: false,
                                contentType: false
                            });
                        }

                        $card.remove();
                    });

                    addAvatarFromUrl(avatarId, src);
                });
            });
            
            $(document).ready(function () {
              $(window).on('load', function() {
                    var needToApply = localStorage.getItem('needToApplyCategories');
                    var checkCategoryList = localStorage.getItem('selectedItems');
                    
                    if(needToApply === 'true' && checkCategoryList && checkCategoryList.length > 0){
                        
                        // Remove the flag
                        localStorage.removeItem('needToApplyCategories');
                        localStorage.setItem('needToApplyCategories', 'false');
                        // Small delay to ensure DOM is ready
                        setTimeout(function() {
                            $('#Step_1_section').hide();
                            $('#Step_3_section').show();
                            
                            loadAndApplySelectedCategories();
                            
                            
                        }, 100);
                    }
                });
            });
            
        })(jQuery);

        // ===== Multi Bill Issuers for Step 7 (scoped, non-breaking) =====

        // Util: slug for ID suffixes
        function slugify(s) { return String(s || '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, ''); }
        // Util: money label from localStorage billAmounts (preserve cents)
        function formatMoney(raw) {
            if (raw === null || raw === undefined || raw === '') return '';

            let str = String(raw).replace(/[^0-9.]/g, '');

            // keep only first decimal point
            const parts = str.split('.');
            if (parts.length > 2) str = parts[0] + '.' + parts.slice(1).join('');

            let [intPart = '0', decPart] = str.split('.');
            intPart = Number(intPart || '0').toLocaleString('en-US');

            if (decPart !== undefined) {
                decPart = decPart.slice(0, 2); // cents
                return decPart.length ? `${intPart}.${decPart}` : `${intPart}.`;
            }
            return intPart;
        }

        // Clone + rename all IDs within a node by suffixing
        function renameIds($root, suffix) {
            $root.find('[id]').each(function () {
                const oldId = this.id;
                const newId = oldId + '__' + suffix;
                // for/aria-labelledby etc.
                $root.find('[for="' + oldId + '"]').attr('for', newId);
                $(this).attr('id', newId);
            });
        }

        function getQS(n) { return new URLSearchParams(location.search).get(n); }

        function deriveBillKeyFromLabel(label) {
            // If label looks like "Category: Item", use Item part; else use whole label.
            const raw = String(label || '');
            const parts = raw.split(':');
            const base = (parts.length > 1 ? parts.slice(1).join(':') : raw).trim();
            return base.toLowerCase()
                .replace(/&/g, 'and')
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }

        function indexCompanies(arr) {
            const byKey = {}, byLabelLC = {};
            (arr || []).forEach(o => {
                if (o.bill_key) byKey[String(o.bill_key).toLowerCase()] = o;
                if (o.bill_label) byLabelLC[String(o.bill_label).toLowerCase()] = o;
            });
            return { byKey, byLabelLC, raw: arr };
        }


        // Render blocks based on Step 1 selections
        // function renderBillIssuers(){
        //   const $container = $('#bill_issuers_container');
        //   const $tpl       = $('#bill_issuer_single_template .bill-issuer');
        //   if(!$tpl.length || !$container.length) return;

        //   $container.empty();

        //   // Sources: Step 1/2 already store these
        //   const selectedItems = JSON.parse(localStorage.getItem('selectedItems') || '[]'); // e.g. ["Cancer Treatment","Mental Health"]
        //   const billAmounts   = JSON.parse(localStorage.getItem('billAmounts')   || '{}'); // { "Cancer Treatment": {amount:"1500",start:"",end:""}, ... }

        //   if(!selectedItems.length){
        //     // Fallback: keep one block so users can still search/add
        //     const $blk = $tpl.clone(true);
        //     const suf  = 'single';
        //     renameIds($blk, suf);
        //     $blk.attr('data-key','').find('.bill-issuer__title').text('Bill Issuer');
        //     $container.append($blk);
        //     return;
        //   }

        //   selectedItems.forEach((label, idx) => {
        //     const suf   = slugify(label) || ('item'+idx);
        //     const $blk  = $tpl.clone(true);
        //     renameIds($blk, suf);
        //     $blk.attr('data-key', label);

        //     // Title: "<Item> - $X,XXX"
        //     const amt = billAmounts[label]?.amount || '';
        //     const pretty = amt ? (' - $' + formatMoney(amt)) : '';
        //     $blk.find('.bill-issuer__title').text(label + pretty);

        //     // Reset per-block inputs to blank so user can pick/search
        //     // (Note: we scoped by suffix so clearing won’t affect other blocks)
        //     $blk.find('[id^="company_name_search"]').val('');
        //     $blk.find('[id^="companies_search_data"]').empty().hide();
        //     $blk.find('[id^="company_name_dropdown"]').val('');
        //     $blk.find('[id^="company_name"]').val('');
        //     $blk.find('[id^="company_address"]').val('');
        //     $blk.find('[id^="company_email"]').val('');
        //     $blk.find('[id^="company_phone"]').val('');
        //     $blk.find('[id^="company_website"]').val('');

        //     $container.append($blk);
        //   });
        // }

        // Render blocks based on Step 1 selections
        function renderBillIssuers() {
            const $container = $('#bill_issuers_container');
            const $tpl = $('#bill_issuer_single_template .bill-issuer');
            if (!$tpl.length || !$container.length) return;

            $container.empty();

            const selectedItems = JSON.parse(localStorage.getItem('selectedItems') || '[]');
            // const billAmounts = JSON.parse(localStorage.getItem('billData') || '{}');
            const billData = JSON.parse(localStorage.getItem('billData') || '[]');

            if (!selectedItems.length) {
                const $blk = $tpl.clone(true);
                const suf = 'single';
                renameIds($blk, suf);
                $blk.attr('data-key', '').find('.bill-issuer__title').text('Bill Issuer');
                $container.append($blk);
                return;
            }

            selectedItems.forEach((label, idx) => {
                const suf = slugify(label) || ('item' + idx);
                const $blk = $tpl.clone(true);
                renameIds($blk, suf);
                $blk.attr('data-key', label);

                const bill = billData[idx];
                const amt = bill?.amount || '';
                const pretty = amt ? (' - $' + formatMoney(amt)) : '';

                $blk.find('.bill-issuer__title').text(label + pretty);

                // Reset per-block inputs
                $blk.find('[id^="company_name_search"]').val('');
                $blk.find('[id^="companies_search_data"]').empty().hide();
                $blk.find('[id^="company_name_dropdown"]').val('');
                $blk.find('[id^="company_name"]').val('');
                $blk.find('[id^="company_address"]').val('');
                $blk.find('[id^="company_email"]').val('');
                $blk.find('[id^="company_phone"]').val('');
                $blk.find('[id^="company_website"]').val('');

                // ======== APPLY PREFILL (NEW) ========
                if (window.__prefillCompanies) {
                    const keyCandidate = deriveBillKeyFromLabel(label);          // "General Medical" -> "general-medical"
                    const byKey = window.__prefillCompanies.byKey[keyCandidate];
                    const byLabel = window.__prefillCompanies.byLabelLC[String(label).toLowerCase()];
                    const pre = byKey || byLabel;

                    if (pre) {
                        if (pre.company_type === 'approved' && pre.company_id) {
                            // Set dropdown to the approved company id
                            $blk.find('[id^="company_name_dropdown"]')
                                .val(String(pre.company_id))
                                .trigger('change');
                            // If you have a hidden input for company_id, set it too:
                            $blk.find('[name^="company_id"]').val(String(pre.company_id));
                        } else {
                            // Manual entries: we don’t have company name in this table.
                            // Leave fields blank so user-provided manual info remains source of truth.
                            // If you store manual name elsewhere, set it here.
                        }
                        // If you track verification_id, persist it into a hidden input if present:
                        if (pre.verification_id) {
                            $blk.find('[name^="verification_id"]').val(String(pre.verification_id));
                        }
                    }
                }
                // ======== END PREFILL ========

                $container.append($blk);
            });
        }

        $(document).on('click', '.next[data-c_step="7"]', function (e) {
            // Get current fundraiser id if any
            const fundId = $('#fund_raise_id').val() || getQS('fundraiser');
            if (!fundId) {
                // No persisted record yet → just render as usual from localStorage
                window.__prefillCompanies = null;
                try { renderBillIssuers(); } catch (err) { console.error(err); }
                return;
            }

            // Fetch prefilled companies, then render
            $.post('inc/functions.php', { type: 'get_fundraiser_companies', fundraiser: fundId })
                .done(function (res) {
                    try { if (typeof res === 'string') res = JSON.parse(res); } catch (e) { }
                    if (res && res.success) {
                        window.__prefillCompanies = indexCompanies(res.companies || []);
                        // Optional: cache raw for later
                        localStorage.setItem('prefillCompanies', JSON.stringify(window.__prefillCompanies.raw));
                    } else {
                        window.__prefillCompanies = null;
                    }
                })
                .fail(function () { window.__prefillCompanies = null; })
                .always(function () {
                    try { renderBillIssuers(); } catch (err) { console.error(err); }
                });
        });

        // Scoped search: delegate within each .bill-issuer
        $(document).on('input keyup', '.bill-issuer [id^="company_name_search"]', function (e) {
            const $blk = $(this).closest('.bill-issuer');
            const val = $(this).val();
            const $res = $blk.find('[id^="companies_search_data"]');

            $.ajax({
                url: "inc/functions.php",
                method: "post",
                data: { type: "search_bill_issued_company", val: val },
                success: function (html) {
                    if (val) {
                        $res.html(html).show();
                    } else { $res.hide().empty(); }
                }
            });
        });

        // Scoped click on a returned search result item
        $(document).on('click', '.bill-issuer .search_bill_issued_company_item', function (e) {
            e.preventDefault();
            const $blk = $(this).closest('.bill-issuer');
            const name = $(this).text();
            const id = $(this).data('id');

            $blk.find('[id^="company_name_search"]').val(name);
            $blk.find('[id^="company_name_dropdown"]').val(id);
            $blk.find('[id^="company_name_dropdown"]').trigger("change");
            $blk.find('[id^="companies_search_data"]').hide().empty();
        });

        // Scoped dropdown change → fetch confirm data like original
        $(document).on('change', '.bill-issuer [id^="company_name_dropdown"]', function (e) {
            e.preventDefault();
            const $blk = $(this).closest('.bill-issuer');
            const val = $(this).val();

            $.ajax({
                url: "inc/functions.php",
                method: "post",
                data: { type: "get_confirm_bill_data", record_id: $('#fund_raise_id').val(), company_id: val },
                success: function (resp) {
                    let response = {};
                    try { response = JSON.parse(resp); } catch (_) { }
                    if (response?.status === 'success' && response?.data) {
                        // If approved choice, set search+dropdown; else fill manual fields
                        if (response.fund?.com_type === 'approved') {
                            $blk.find('[id^="company_name_search"]').val(response.data.company_name);
                            $blk.find('[id^="company_name_dropdown"]').val(response.data.id);
                        } else {
                            $blk.find('[id^="company_name"]').val(response.data.company_name);
                            $blk.find('[id^="company_address"]').val(response.data.address);
                            $blk.find('[id^="company_email"]').val(response.data.email);
                            $blk.find('[id^="company_phone"]').val(response.data.phone);
                            $blk.find('[id^="company_website"]').val(response.data.website);
                            // Auto-open manual block when we have custom data
                            const $wrap = $blk.find('.company_details_form_wrapper_outer');
                            $wrap.prop('hidden', false);
                            $blk.find('.bill-issuer__chevron').addClass('rot');
                            $blk.find('.bill-issuer__manual-toggle').attr('aria-expanded', 'true');
                        }
                    }
                }
            });
        });

        // Manual form collapsible toggle
        $(document).on('click keydown', '.bill-issuer__manual-toggle', function (e) {
            if (e.type === 'keydown' && e.key !== 'Enter' && e.key !== ' ') return;
            const $blk = $(this).closest('.bill-issuer');
            const $wrap = $blk.find('.company_details_form_wrapper_outer');
            const open = !$wrap.prop('hidden');
            $wrap.prop('hidden', open ? true : false);
            $(this).attr('aria-expanded', open ? 'false' : 'true');
            $blk.find('.bill-issuer__chevron').toggleClass('rot', !open);
        });

        // Init when Step 7 is shown.
        // If you already have step navigation events, call renderBillIssuers() there.
        // Safe default: run after DOM ready.
        $(function () {
            // Only build if Step 7 exists on page load
            if ($('#Step_8_section').length) {
                renderBillIssuers();
            }
        });

        // (function($){
        // Helpers
        function slugify(s) { return String(s || '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, ''); }
        function formatMoney(v) {
            if (!v && v !== 0) return '';
            let str = String(v).replace(/[^0-9.]/g, '');

            const parts = str.split('.');
            if (parts.length > 2) str = parts[0] + '.' + parts.slice(1).join('');

            let [intPart = '0', decPart] = str.split('.');
            intPart = Number(intPart || '0').toLocaleString('en-US');

            if (decPart !== undefined) {
                decPart = decPart.slice(0, 2);
                return decPart.length ? `${intPart}.${decPart}` : `${intPart}.`;
            }
            return intPart;
        }

        // Attempt to read bill meta from Step 7 or localStorage
        function collectBillsMeta() {
            var selected = JSON.parse(localStorage.getItem('selectedItems') || '[]'); // bill names from Step 1
            var amounts = JSON.parse(localStorage.getItem('billAmounts') || '{}');   // { BillName: {amount:"1500"} }
            var map = JSON.parse(localStorage.getItem('billIssuersMap') || '{}'); // { BillName: "Duke Energy" }
            var ret = [];

            // Optional DOM fallback if Step 7 still exists
            var $s7 = $('#bill_issuers_container');
            var hasS7 = $s7.length && $s7.find('.bill-issuer').length;

            selected.forEach(function (label, idx) {
                var key = (label || '').toString();
                var company = map[key] || '';

                // if no company in map and Step 7 present, try to read it
                if (!company && hasS7) {
                    var $blk = $s7.find('.bill-issuer').filter(function () {
                        // data-key exact match OR title starts with label (handles suffix " - $1,500")
                        var dk = ($(this).data('key') || '').toString();
                        var tt = ($(this).find('.bill-issuer__title').text() || '').trim();
                        return dk === key || tt.indexOf(key) === 0;
                    }).first();

                    if ($blk.length) {
                        company = ($blk.find('input[id*="company_name_search"]').val() || '').trim();
                        if (!company) {
                            var $opt = $blk.find('select[id*="company_name_dropdown"] option:selected');
                            if ($opt.length && $opt.val() !== '') company = ($opt.text() || '').trim();
                        }
                    }
                }

                ret.push({
                    key: key,
                    slug: key.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, ''),
                    amount: (amounts[key]?.amount || ''),
                    company: company
                });
            });

            return ret;
        }


        // Rename IDs/for within a block with suffix
        function renameIds($root, suffix) {
            $root.find('[id]').each(function () {
                var oldId = this.id;
                var newId = oldId + '__' + suffix;
                $root.find('[for="' + oldId + '"]').attr('for', newId);
                this.id = newId;
            });
            // also fix the radios name group
            $root.find('input[name^="same_toggle__TBD"]').each(function () {
                this.name = 'same_toggle__' + suffix;
            });
        }

        function slugifySimple(s) {
            return String(s || '')
                .toLowerCase()
                .replace(/&/g, 'and')
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }
        // Try to match a bill row from Step-1 meta to a billinfo row
        function matchBillinfo(b /* {key, slug} */, list) {
            if (!Array.isArray(list) || !list.length) return null;

            // b.key is often "Category: Item". Try item part and full key.
            const keyFull = String(b.key || '');
            const parts = keyFull.split(':');
            const item = (parts.length > 1 ? parts.slice(1).join(':') : keyFull).trim();

            const candKeys = [
                slugifySimple(item),           // "General Medical" -> "general-medical"
                slugifySimple(keyFull),        // "Medical: General Medical" -> "medical-general-medical"
            ];
            const candLabels = [
                item.toLowerCase(),
                keyFull.toLowerCase(),
            ];

            // 1) bill_key exact (slug)
            for (const c of candKeys) {
                const hit = list.find(x => String(x.bill_key || '').toLowerCase() === c);
                if (hit) return hit;
            }
            // 2) bill_label case-insensitive
            for (const l of candLabels) {
                const hit = list.find(x => String(x.bill_label || '').toLowerCase() === l);
                if (hit) return hit;
            }
            return null;
        }


        // Render Step 9
        function renderStep9() {
            var $wrap = $('#step9_billinfo_container');
            var $tpl = $('#step9_billinfo_template .billinfo');
            if (!$wrap.length || !$tpl.length) return;

            $wrap.empty();

            var bills = collectBillsMeta(); // [{key, slug, amount, company}]
            var billTitleMap = JSON.parse(localStorage.getItem('billIssuersTitleMap') || '[]');
            if (!bills.length) {
                // keep one empty block if nothing selected
                var $blk = $tpl.clone(true);
                renameIds($blk, 'single');
                $blk.find('.billinfo__title').text('Bill - (No selection)');
                $wrap.append($blk);
                return;
            }

            bills.forEach(function (b, idx) {
                var $blk = $tpl.clone(true);
                var suf = b.slug || ('item' + idx);
                renameIds($blk, suf);
                var radioName = 'same_toggle__' + suf;
                $blk.find('input[type="radio"]').attr('name', radioName);
                $blk.attr('data-key', b.key);
                $blk.find('.tbd').attr('id', 'is_same_' + b.key);

                // var heading = b.key;
                // if (b.company) heading += ' - ' + b.company;
                // if (b.amount) heading += ' ($' + formatMoney(b.amount) + ')';
                // $blk.find('.billinfo__title').text(heading);

                var titleData = billTitleMap[idx];

                var heading = b.key;

                if (
                    titleData &&
                    titleData.selectedCompanyName &&
                    titleData.selectedCompanyName !== 'Select your company'
                ) {
                    heading += ' - ' + titleData.selectedCompanyName.trim();
                }

                if (titleData && titleData.bill_label) {
                    var amtMatch = titleData.bill_label.match(/\$([\d,]+)/);
                    if (amtMatch) {
                        heading += ' ($' + amtMatch[1] + ')';
                    }
                }

                $blk.find('.billinfo__title').text(heading);
                
                if (idx > 0) {
                    $blk.find('.billinfo__radios').removeClass('d-none');
                    $blk.find('.billinfo__fields').addClass('is-hidden').attr('data-mode', 'same');
                } else {
                    $blk.find('.billinfo__fields').attr('data-mode', 'different');
                }

                // >>> PREFILL FROM SERVER START (inserted block) <<<
                var bi = matchBillinfo(b, window.__billinfoPrefill || []);
                if (bi) {
                    var overrideHeading = b.key;
                    if (bi.company_display) overrideHeading += ' - ' + bi.company_display;
                    if (bi.amount) overrideHeading += ' ($' + formatMoney(bi.amount) + ')';
                    $blk.find('.billinfo__title').text(overrideHeading);

                    var $radSame = $blk.find('input[type="radio"][value="same"]');
                    var $radDiff = $blk.find('input[type="radio"][value="different"]');
                    var $fields = $blk.find('.billinfo__fields');

                    if (idx > 0) {
                        $blk.find('.billinfo__radios').removeClass('d-none');
                        if (bi.mode === 'same') {
                            $radSame.prop('checked', true);
                            $fields.addClass('is-hidden').attr('data-mode', 'same');
                        } else {
                            $radDiff.prop('checked', true);
                            $fields.removeClass('is-hidden').attr('data-mode', 'different');
                        }
                    } else {
                        $fields.removeClass('is-hidden').attr('data-mode', 'different');
                    }

                    if ($fields.attr('data-mode') !== 'same') {
                        $blk.find('[id^="bill_id_number"]').val(bi.bill_id_number || '');
                        $blk.find('[id^="bill_holder_fullname"]').val(bi.holder_fullname || '');
                        $blk.find('[id^="billing_address"]').val(bi.billing_address || '');
                        $blk.find('[id^="dob_holder"]').val(bi.dob || '');
                        $blk.find('[id^="phone_number"]').val(bi.phone || '');
                        $blk.find('[id^="account_number"]').val(bi.account_number || '');
                        $blk.find('[id^="email_address"]').val(bi.email || '');
                    }
                }
                // >>> PREFILL FROM SERVER END <<<

                $wrap.append($blk);
            });

        }
        $(document).on('input', '.currency-input', function (e) {
    let cursorPosition = this.selectionStart;
    let value = $(this).val();

    // 1. Sirf numbers aur ek decimal point allow karein
    let cleanValue = value.replace(/[^0-9.]/g, '');

    // 2. Agar ek se zyada decimal points hain toh extra remove karein
    let parts = cleanValue.split('.');
    if (parts.length > 2) {
        cleanValue = parts[0] + '.' + parts.slice(1).join('');
    }

    // 3. Formatting logic
    if (cleanValue !== '') {
        let wholePart = parts[0];
        let decimalPart = parts[1];

        // Thousands mein commas add karein
        wholePart = parseInt(wholePart).toLocaleString('en-US');

        // Agar decimal maujood hai toh wapis jorein
        if (cleanValue.includes('.')) {
            $(this).val('$' + wholePart + '.' + (decimalPart !== undefined ? decimalPart.substring(0, 2) : ''));
        } else {
            $(this).val('$' + wholePart);
        }
    } else {
        $(this).val('');
    }

    // Cursor position fix (taake typing ke waqt jumps na hon)
    this.setSelectionRange(cursorPosition, cursorPosition);
});

        // Toggle radios → show/hide fields; when "same", just hide (we can copy on save)
        $(document).on('change', '.billinfo__radios input[type=radio]', function () {
            var $blk = $(this).closest('.billinfo');
            var mode = this.value; // 'same' | 'different'
            var $fields = $blk.find('.billinfo__fields');
            if (mode === 'same') {
                $fields.addClass('is-hidden').attr('data-mode', 'same');
                // Optional: clear inputs to avoid accidental mixed states
                $fields.find('input').val('');
            } else {
                $fields.removeClass('is-hidden').attr('data-mode', 'different');
            }
        });

        // })(jQuery);

        // (function($){
        function slugify(s) { return String(s || '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, ''); }
        function fmtMoney(v) { if (!v) return ''; v = String(v).replace(/[^\d]/g, ''); return v.replace(/\B(?=(\d{3})+(?!\d))/g, ','); }

        function collectBills() {
            var items = JSON.parse(localStorage.getItem('selectedItems') || '[]');     // ["Home: Mortgage", ...]
            var amounts = JSON.parse(localStorage.getItem('billAmounts') || '{}');       // { "Home: Mortgage": {amount:"1500"} }
            var names = JSON.parse(localStorage.getItem('billIssuersMap') || '{}');    // { "Home: Mortgage": "Duke Energy" }
            return items.map(function (label) {
                return {
                    key: label,
                    slug: slugify(label),
                    company: names[label] || '',
                    amount: amounts[label]?.amount || ''
                };
            });
        }

        function renameIds($root, suf) {
            $root.find('[id]').each(function () {
                var oldId = this.id, nu = oldId + '__' + suf;
                $root.find('[for="' + oldId + '"]').attr('for', nu);
                this.id = nu;
            });
        }

        function slugifySimple(s) {
            return String(s || '')
                .toLowerCase()
                .replace(/&/g, 'and')
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }

        // Try to match a doc row to a bill block
        function matchDocForBill(b /* {key, slug} */, docs) {
            if (!Array.isArray(docs) || !docs.length) return null;

            // b.key is often "Category: Item". Prefer Item part.
            const keyFull = String(b.key || '');
            const parts = keyFull.split(':');
            const item = (parts.length > 1 ? parts.slice(1).join(':') : keyFull).trim();

            const candBillKeys = [slugifySimple(item), slugifySimple(keyFull)];
            const candBillLabel = [item.toLowerCase(), keyFull.toLowerCase()];

            // 1) bill_key match
            for (const k of candBillKeys) {
                const hit = docs.find(d => String(d.bill_key || '').toLowerCase() === k);
                if (hit) return hit;
            }
            // 2) bill_label match
            for (const l of candBillLabel) {
                const hit = docs.find(d => String(d.bill_label || '').toLowerCase() === l);
                if (hit) return hit;
            }
            return null;
        }

        function isPdf(url) { return /\.pdf(\?|$)/i.test(String(url || '')); }



        function renderStep10() {
            var $wrap = $('#step10_docs_container');
            var $tpl = $('#step10_docs_template .docblock');
            if (!$wrap.length || !$tpl.length) return;

            $wrap.empty();
            var bills = collectBills();
            var billTitleMap = JSON.parse(localStorage.getItem('billIssuersTitleMap') || '[]');
            if (!bills.length) {
                var $b = $tpl.clone(true); renameIds($b, 'single');
                $b.find('.docblock__title').text('Bill - (No selection)');
                $wrap.append($b);
                return;
            }
            bills.forEach(function (b, i) {
                var $b = $tpl.clone(true); renameIds($b, b.slug || ('item' + i));
                $b.attr('data-key', b.key);

                var titleData = billTitleMap[i];

                var heading = b.key;

                if (titleData && titleData.selectedCompanyName && titleData.selectedCompanyName !== 'Select your company') {
                    heading += ' - ' + titleData.selectedCompanyName.trim();
                }

                if (titleData && titleData.bill_label) {
                    var amtMatch = titleData.bill_label.match(/\$([\d,]+)/);
                    if (amtMatch) {
                        heading += ' ($' + amtMatch[1] + ')';
                    }
                }
                $b.find('.docblock__title').text(heading);
                
                // var title = b.key + (b.company ? (' - ' + b.company) : '') + (b.amount ? (' ($' + fmtMoney(b.amount) + ')') : '');
                // $b.find('.docblock__title').text(title);

                // -------- PREFILL FROM SERVER DOCUMENTS (NEW) --------
                var doc = matchDocForBill(b, window.__docsPrefill || []);
                if (doc && doc.url) {
                    // set hidden url
                    $b.find('.doc-uploader__url').val(doc.url);

                    // show preview
                    var $hint = $b.find('.doc-uploader__preview');
                    if (isPdf(doc.url)) {
                        $hint.html('<a href="' + doc.url + '" target="_blank" rel="noopener">View PDF</a>');
                    } else {
                        $hint.html('<img src="' + doc.url + '" alt="Document" style="max-width:100%;height:auto;">');
                    }

                    // optional: status text visible
                    $b.find('.doc-uploader__status')
                        .text((doc.bill_label || 'Document') + ' • attached')
                        .show();
                }
                // -------- END PREFILL --------

                $wrap.append($b);
            });
        }



        $(function () {
            // if($('#Step_10_section').length){ renderStep10(); }
            // $(document).on('step10:rendered step:changed', renderStep10);
        });
        // })(jQuery);

        // Open file dialog when clicking the trigger (supports keyboard)
        $(document).on('click keydown', '.doc-uploader__trigger', function (e) {
            if (e.type === 'keydown' && !['Enter', ' '].includes(e.key)) return;
            const $uploader = $(this).closest('.doc-uploader');
            $uploader.find('.doc-uploader__file').trigger('click');
        });

        // Handle file selection per block
        $(document).on('change', '.doc-uploader__file', function () {
            const $fileInput = $(this);
            const $uploader = $fileInput.closest('.doc-uploader');
            const $preview = $uploader.find('.doc-uploader__preview');
            const $status = $uploader.find('.doc-uploader__status');
            const $urlField = $uploader.find('.doc-uploader__url');

            const file = this.files && this.files[0];
            if (!file) { return; }

            // UI: reset
            $status.hide().text('');
            $preview.empty();

            const formData = new FormData();
            formData.append('file', file);
            formData.append('type', 'Upload_verification_doc'); // existing backend

            $.ajax({
                url: 'inc/functions.php',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function (resp) {
                    let data = {};
                    try { data = JSON.parse(resp); } catch (e) { }
                    if (data && data.success && data.file_path) {
                        // Set hidden url
                        $urlField.val(data.file_path);

                        // Preview
                        const path = data.file_path.toLowerCase();
                        if (/\.(jpg|jpeg|png)$/.test(path)) {
                            $('<img>', {
                                src: data.file_path,
                                alt: 'Uploaded Image',
                                style: 'max-width:100%;max-height:170px;'
                            }).appendTo($preview);
                        } else if (path.endsWith('.pdf')) {
                            $('<iframe>', {
                                src: data.file_path,
                                width: '100%',
                                height: '170px',
                                frameborder: '0',
                                allowfullscreen: true
                            }).appendTo($preview);
                        }

                        $status.css('color', 'green').text('File uploaded successfully!').show();
                    } else {
                        $status.css('color', 'red').text('Error uploading file.').show();
                    }
                },
                error: function (_, __, err) {
                    console.error('File upload failed:', err);
                    $status.css('color', 'red').text('Error uploading file.').show();
                }
            });
        });

        (function ($) {

            // --- A) Convert "Initial here" to inputs (idempotent) ---
            function enhanceInitials() {
                // If you used explicit placeholders:
                $('.initial-placeholder').each(function () {
                    const key = $(this).data('initial-key') || ('initial-' + ($('.initial-input').length + 1));
                    const $inp = $('<input>', {
                        type: 'text',
                        class: 'initial-input',
                        maxlength: 6,
                        'data-initial-key': key,
                        placeholder: 'Click here to input your initials...'
                    });

                    // Wrap both label + input in a container and replace the placeholder
                    $(this).replaceWith($inp);
                });

            }

            // --- B) Signature pad (vanilla canvas) ---
            let drawing = false, ctx = null, last = { x: 0, y: 0 }, hasInk = false;
            function openSig() {
                $('#sig_pad_wrap').removeClass('d-none');
                $('#sig_preview').empty();
                $('#signature_data_url').val('');
                const c = document.getElementById('sig_canvas');
                ctx = c.getContext('2d');
                ctx.lineWidth = 2;
                ctx.lineCap = 'round';
                ctx.strokeStyle = '#111';
                hasInk = false;

                const pos = (e) => {
                    const rect = c.getBoundingClientRect();
                    const x = (e.touches ? e.touches[0].clientX : e.clientX) - rect.left;
                    const y = (e.touches ? e.touches[0].clientY : e.clientY) - rect.top;
                    return { x, y };
                };

                const start = (e) => { drawing = true; last = pos(e); e.preventDefault(); };
                const move = (e) => {
                    if (!drawing) return;
                    const p = pos(e);
                    ctx.beginPath();
                    ctx.moveTo(last.x, last.y);
                    ctx.lineTo(p.x, p.y);
                    ctx.stroke();
                    last = p; hasInk = true; e.preventDefault();
                };
                const end = () => { drawing = false; };

                c.onmousedown = start; c.onmousemove = move; window.onmouseup = end;
                c.ontouchstart = start; c.ontouchmove = move; c.ontouchend = end;
            }

            function clearSig() {
                const c = document.getElementById('sig_canvas');
                if (!c) return;
                const w = c.width, h = c.height;
                ctx.clearRect(0, 0, w, h);
                hasInk = false;
            }

            function saveSig() {
                const c = document.getElementById('sig_canvas');
                if (!hasInk) { alert('Please draw your signature.'); return; }
                const dataUrl = c.toDataURL('image/png');
                $('#signature_data_url').val(dataUrl);
                $('#sig_pad_wrap').addClass('d-none');
                // show preview
                $('#sig_preview').html('<img src="' + dataUrl + '" alt="Signature">');
                $("#sig_open_btn").text("Update Signature").removeClass("btn-primary").addClass("btn-warning");
            }

            function cancelSig() {
                $('#sig_pad_wrap').addClass('d-none');
                $("#sig_open_btn").text("Add Signature here").removeClass("btn-warning").addClass("btn-primary");
            }

            // Buttons
            $(document).on('click', '#sig_open_btn', openSig);
            $(document).on('click', '#sig_clear_btn', clearSig);
            $(document).on('click', '#sig_save_btn', saveSig);
            $(document).on('click', '#sig_cancel_btn', cancelSig);

            // --- C) Auto-populate today's date in the signature page ---
            function populateSignatureDate() {
                const today = new Date();
                const mm = String(today.getMonth() + 1).padStart(2, '0');
                const dd = String(today.getDate()).padStart(2, '0');
                const yyyy = today.getFullYear();
                const dateStr = mm + '/' + dd + '/' + yyyy;

                // Find <p> tags whose direct text starts with "Date:" and populate any empty .data-field inside
                $('p').each(function () {
                    const $p = $(this);
                    const directText = $p.clone().children().remove().end().text().trim();
                    if (directText.toLowerCase().startsWith('date:')) {
                        const $df = $p.find('.data-field').first();
                        if ($df.length && !$df.text().trim()) {
                            $df.text(dateStr);
                        }
                    }
                });
            }

            $(function () { enhanceInitials(); populateSignatureDate(); });

        })(jQuery);
    </script>

</body>

</html>
