<?php session_start(); ?>
<html>

<head>
    <title>Ever Grace</title>
    <?php $admin_page="1"; $pge=0;include('../inc/links.php'); ?>
    <style>
        .JM_main_page_wraper{
            border-radius: 40px;
            padding: 56px 48px 48px 0px;
            border-radius: 40px;
            padding: 56px 48px 48px 0px;
           width:100%;
     
            background: #FFFBF7;
        }
        .side_bar{
            list-style: none;
            display: flex;
            flex-direction: column;
            gap:24px;
            
        }
        .side_bar_item{
            font-weight: 700;
            font-size: 29px;
            line-height: 69%;
            text-align: center;
            color: #050505;
            display: flex;
            gap:10px;
            align-items: center;
            text-decoration: none;
        }
        .top_section_wrapepr {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .top_section_wrapepr a{
            font-weight: 700;
            font-size: 16px;
            line-height: 100%;
            text-align: center;
            color: #252525;
            border: 1px solid #c0bdb8;
            border-radius: 12px;
            padding: 19px 17px 20px 17px;
            width: 110px;
            height: 56px;
            min-height: 56px;
            text-decoration: none;
        }
        .top_section_wrapepr p{
            font-weight: 700;
            font-size: 15px;
            line-height: 155%;
            color: #252525;
            margin:0px;
        }
        .horizontal_line{
            background: #f4f2ec;
            width: 100%;
            height: 1px;
        }
        .wrapper_fund_raiser{
            display: flex;
            flex-direction: column;
            gap:35px;
        }
        .choose_your_donation_amount_for_text{
  
            font-style: italic;
            font-weight: 400;
            font-size: 24px;
            line-height: 146%;
            color: #252525;
        }
        .goal_price{
            font-weight: 700;
            font-size: 36px;
            line-height: 77%;
            color: #252525;
        }
        .extra_gaol_details{
            font-weight: 700;
            font-size: 16px;
            line-height: 150%;
            color: #6f6f6f;
        }
        .share_btn_fundraier{
            font-weight: 800;
            font-size: 21px;
            text-align: center;
            color: #fff;
            background: #284b63;
            border-radius: 53px;
            padding: 12px 71px;
            border:1px solid #284b63;

        }
        .share_btn_fundraier:hover{
            background: #fff;
            color:#284b63;
            border:2px solid #284b63;
        }
        .fundraiser_goal_wrapper{
            border: 1px solid #c0bdb8;
            border-radius: 12px;
            padding: 9px 13px;
            
        }
        .action_btn_wrapper{
            display: flex;
            gap:20px;
        }
        .action_btn_wrapper a{
             font-weight: 700;
            font-size: 16px;
            line-height: 100%;
            text-align: center;
            color: #252525;
            border: 1px solid #c0bdb8;
            border-radius: 12px;
            padding: 19px 17px 20px 17px;
  
            min-height: 56px;
            text-decoration: none;
            
        }
        .fundraiser_status_content_wrapper h2{
            font-weight: 700;
            font-size: 15px;
            line-height: 156%;
            color: #252525;
        }
        .fundraiser_status_content_wrapper P{
            font-weight: 400;
            font-size: 14px;
            line-height: 150%;
            margin:0px;
            color: #000;
        }
        .fundraiser_status_wrapper{
            display: flex;
            gap:20px;
            align-items:center;
            background: #fdf3e8;
            border: 1px solid #fdf3e8;
            border-radius: 12px;
            padding: 9px 13px;
        }
        @media(max-width:600px){
            .JM_main_page_wraper{
                padding:20px;
            }
            .wrapper_fund_raiser{
                padding:0px;
                border-top:1px solid #f4f2ec;
            }
            .choose_your_donation_amount_for_text {
                font-size: 16px;
            }
            .extra_gaol_details {
                font-size:14px;
            }
            .share_btn_fundraier {
                font-size: 16px;
      
                margin: 0 auto;
            }
            .fundraiser_status_wrapper{
                flex-direction: column;    
            }
            .fundraiser_status_content_wrapper{
                text-align: center;
            }
        }
        
        .donations_top_heading_wrapper{
            background: #f5f5f5;
            border: 1px solid #f1f1f1;
            border-radius: 12px;
            padding: 20px;
            /* display: flex; */
            align-items: center;
            justify-content: space-between;
            box-shadow: rgba(0, 0, 0, 0.1) 0px 4px 12px;
        }
           .donations_top_heading_wrapper h1{
                font-family: var(--font-family);
                font-weight: 700;
                font-size: 43px;
                line-height: 81%;
                color: #252525;
           }
           .droptoggle::after {
               display: none !important;
           }
           .donation_item{
               display: flex;
               align-items: center;
                  justify-content: space-between;
                  
           }
            .donation_item .donation_items_first_part img{
                width:50px;
                height: 50px;
                object-fit: contain;
                border-radius: 50px;
            }
            .donation_items_first_part{
                display: flex;
                gap:20px;
                
            }
              .donation_items_first_part .donation_data h1{
                font-weight: 700;
                font-size: 15px;
                line-height: 159%;
                color: #252525;
                margin: 0px;
              }
                .donation_items_first_part .donation_data p{
            
                    font-weight: 500;
                    font-size: 14px;
                    line-height: 150%;
                    color: #252525;
                       margin: 0px;
                }
                 .donation_items_first_part .donation_data h6{
                    font-weight: 500;
                    font-size: 16px;
                    line-height: 150%;
                    color: #252525;
                       margin: 0px;
                }
                     
                #donations_wrapper_so_far{
                    display: flex;
                    flex-direction: column;
                    gap:40px;
                }
                #donations_wrapper_if_no .donations_top_heading_wrapper img{
                                         width: 166px;
                        height: 182px;
                        object-fit: contain;
                }
                   #donations_wrapper_if_no .donations_top_heading_wrapper P{
                        font-family: var(--font-family);
                        font-weight: 700;
                        font-size: 22px;
                        line-height: 132%;
                        color: #252525;
                        widTH:70%;
                    }
                    #donations_wrapper_if_no .donations_top_heading_wrapper a{
                        font-weight: 700;
                        font-size: 22px;
                        line-height: 95%;
                        color: #252525;
                    }
                    @media(max-width:759px){
                        .donations_top_heading_wrapper {

                            flex-direction: column;
                        }
                        #donations_wrapper_if_no .donations_top_heading_wrapper P{
                            width:100%;
                        }
                    }

        /* ============================================================
           Redesigned donations page — clean card-per-fundraiser layout
           Replaces the confused mix of font sizes / negative margins.
           ============================================================ */
        .donations_top_heading_wrapper h1 {
            font-family: var(--font-family);
            font-weight: 700;
            font-size: 32px;
            line-height: 1.2;
            color: #252525;
            margin: 0 0 24px 0;
        }
        .fundraiser_donations_card {
            background: #fff;
            border: 1px solid #ece6dc;
            border-radius: 18px;
            padding: 24px 28px;
            margin-bottom: 28px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        }
        .fdc_header { margin-bottom: 18px; }
        .fdc_title {
            font-family: var(--font-family);
            font-weight: 700;
            font-size: 22px;
            line-height: 1.3;
            color: #252525;
            margin: 0;
        }
        .fdc_stats {
            display: flex;
            flex-wrap: wrap;
            gap: 26px;
            padding: 14px 0 18px;
            border-bottom: 1px solid #f1ece2;
            margin-bottom: 18px;
        }
        .fdc_stat { display: flex; flex-direction: column; gap: 4px; }
        .fdc_stat_label {
            font-size: 12px;
            font-weight: 600;
            color: #8a8a8a;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .fdc_stat_value {
            font-size: 20px;
            font-weight: 700;
            color: #252525;
        }
        .fdc_stat_value_small { font-size: 15px; font-weight: 600; }
        .fdc_progress_outer {
            background: #f4f0e7;
            border-radius: 999px;
            height: 8px;
            overflow: hidden;
            margin-bottom: 22px;
        }
        .fdc_progress_inner {
            background: #5f8f84;
            height: 100%;
            border-radius: 999px;
            transition: width 0.4s ease;
        }
        .fdc_section_heading {
            font-family: var(--font-family);
            font-weight: 700;
            font-size: 16px;
            color: #252525;
            margin: 0 0 12px 0;
            letter-spacing: 0.2px;
        }
        .fdc_no_donations {
            color: #8a8a8a;
            font-size: 14px;
            padding: 12px 0;
            font-style: italic;
        }
        .fdc_donor_list { display: flex; flex-direction: column; gap: 0; }
        .fdc_donor_row {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid #f4f0e7;
        }
        .fdc_donor_row:last-child { border-bottom: none; }
        .fdc_donor_avatar {
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            line-height: 40px;
            border-radius: 50%;
            background: #f4f0e7;
            color: #5f8f84;
            text-align: center;
            font-weight: 700;
            font-size: 15px;
        }
        .fdc_donor_info { flex-grow: 1; min-width: 0; }
        .fdc_donor_name {
            font-weight: 700;
            font-size: 15px;
            color: #252525;
            margin-bottom: 2px;
        }
        .fdc_donor_meta {
            font-size: 14px;
            color: #555;
        }
        .fdc_donor_meta strong { color: #252525; font-weight: 700; }
        .fdc_dot { color: #c0bdb8; margin: 0 2px; }
        .fdc_donor_note {
            font-size: 13px;
            color: #6f6f6f;
            margin-top: 4px;
            font-style: italic;
        }
        @media (max-width: 768px) {
            .fundraiser_donations_card { padding: 18px 16px; }
            .fdc_title { font-size: 18px; }
            .fdc_stats { gap: 16px; }
            .fdc_stat_value { font-size: 17px; }
        }
    </style>
</head>

<body style="background: #FDF3E7;">
    <?php include('../inc/header.php'); ?>
        <div class="container">
            <div class="JM_main_page_wraper">
                <div class="row">
                    <div class="col-md-4">
                        <?php $donation="active"; include('user_sidebar.php'); ?>
                    </div>
                    <div class="col-md-8">
                        <div class="wrapper_fund_raiser">
                           <?php
                           
                                $user_id = $_SESSION['user']['id'];
                                $QWE = $conn->prepare("SELECT * FROM fund_raise_applications WHERE user_id = ?");
                                $QWE->bind_param('i', $user_id);
                                $QWE->execute();
                                $result = $QWE->get_result();
                                $fundraisers = $result->fetch_all(MYSQLI_ASSOC);
                                $totalFundraisers = count($fundraisers);
                                
                                $shown_heading = false;

                                foreach ($fundraisers as $fundraiser) {
                                    $fund_raiser_id = $fundraiser['id'];

                                    if (!$shown_heading) {
                                        echo '<div class="donations_top_heading_wrapper">
                                                  <div>
                                                      <h1>Donations</h1>
                                                  </div>
                                              </div>';
                                        $shown_heading = true;
                                    }

                                    // Aggregate totals — SUM the donated_amount column. (Pre-existing typo
                                    // SUM(ammount) referred to a column that doesn't exist, so SUM returned
                                    // NULL and "Raised" displayed as $0.00 even when donations existed.)
                                    $agg = $conn->prepare("SELECT SUM(donated_amount) AS raised, COUNT(*) AS total_record FROM donations WHERE fundraiser_id = ?");
                                    $agg->bind_param('i', $fund_raiser_id);
                                    $agg->execute();
                                    $aggRes = $agg->get_result()->fetch_assoc();
                                    $raisedTotal = (float)($aggRes['raised'] ?? 0);
                                    $donationCount = (int)($aggRes['total_record'] ?? 0);

                                    $SQW = $conn->prepare("SELECT * FROM `donations` WHERE `fundraiser_id` = ? ORDER BY `id` DESC");
                                    $SQW->bind_param('i', $fund_raiser_id);
                                    $SQW->execute();
                                    $donations = $SQW->get_result();

                                    $donations_list = [];
                                    while ($donation = $donations->fetch_assoc()) {
                                        $donations_list[] = $donation;
                                    }

                                    $category   = $fundraiser['selected_category'] ?? '';
                                    $goalAmount = $fundraiser['target_amount'] ?? 0;
                                    $percent    = $goalAmount > 0 ? min(100, round(($raisedTotal / $goalAmount) * 100)) : 0;
                                    ?>
                                    <div class="fundraiser_donations_card">
                                        <div class="fdc_header">
                                            <h3 class="fdc_title"><?= htmlspecialchars($fundraiser['fundraiser_title']) ?></h3>
                                        </div>
                                        <div class="fdc_stats">
                                            <div class="fdc_stat">
                                                <span class="fdc_stat_label">Goal</span>
                                                <span class="fdc_stat_value">$<?= number_format($goalAmount, 2) ?></span>
                                            </div>
                                            <div class="fdc_stat">
                                                <span class="fdc_stat_label">Raised</span>
                                                <span class="fdc_stat_value">$<?= number_format($raisedTotal, 2) ?></span>
                                            </div>
                                            <div class="fdc_stat">
                                                <span class="fdc_stat_label">Donations</span>
                                                <span class="fdc_stat_value"><?= $donationCount ?></span>
                                            </div>
                                            <?php if ($category): ?>
                                            <div class="fdc_stat">
                                                <span class="fdc_stat_label">Category</span>
                                                <span class="fdc_stat_value fdc_stat_value_small"><?= htmlspecialchars($category) ?></span>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="fdc_progress_outer">
                                            <div class="fdc_progress_inner" style="width: <?= $percent ?>%;"></div>
                                        </div>

                                        <h4 class="fdc_section_heading">Donors</h4>

                                        <?php if (empty($donations_list)): ?>
                                            <div class="fdc_no_donations">No donations yet for this fundraiser.</div>
                                        <?php else: ?>
                                            <div class="fdc_donor_list">
                                                <?php foreach ($donations_list as $donation):
                                                    $displayName = ($donation['dont_display_name'] === 'Yes' || $donation['name'] === '') ? 'Anonymous' : $donation['name'];
                                                    $initial = strtoupper(substr($displayName, 0, 1) ?: 'A');
                                                    $date = new DateTime($donation['createDate']);
                                                    $now  = new DateTime();
                                                    $diff = $now->diff($date);
                                                    if ($diff->y > 0)      { $timeAgo = $diff->y . " year"   . ($diff->y > 1 ? "s" : "") . " ago"; }
                                                    elseif ($diff->m > 0)  { $timeAgo = $diff->m . " month"  . ($diff->m > 1 ? "s" : "") . " ago"; }
                                                    elseif ($diff->d > 0)  { $timeAgo = $diff->d . " day"    . ($diff->d > 1 ? "s" : "") . " ago"; }
                                                    elseif ($diff->h > 0)  { $timeAgo = $diff->h . " hour"   . ($diff->h > 1 ? "s" : "") . " ago"; }
                                                    elseif ($diff->i > 0)  { $timeAgo = $diff->i . " minute" . ($diff->i > 1 ? "s" : "") . " ago"; }
                                                    else                   { $timeAgo = "just now"; }
                                                ?>
                                                <div class="fdc_donor_row">
                                                    <div class="fdc_donor_avatar"><?= htmlspecialchars($initial) ?></div>
                                                    <div class="fdc_donor_info">
                                                        <div class="fdc_donor_name"><?= htmlspecialchars($displayName) ?></div>
                                                        <div class="fdc_donor_meta">
                                                            <strong>$<?= number_format((float)$donation['donated_amount'], 2) ?></strong>
                                                            <span class="fdc_dot">&middot;</span>
                                                            <?= htmlspecialchars($timeAgo) ?>
                                                        </div>
                                                        <?php if (!empty($donation['remarks'])): ?>
                                                            <div class="fdc_donor_note">&ldquo;<?= htmlspecialchars($donation['remarks']) ?>&rdquo;</div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php
                                }
                            ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php include('../inc/footer_links.php'); ?>

</body>

</html>
