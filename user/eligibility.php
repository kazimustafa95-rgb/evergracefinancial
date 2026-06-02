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
            display: flex;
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
    </style>
</head>

<body style="background: #FDF3E7;">
    <?php include('../inc/header.php'); ?>
        <div class="container">
            <div class="JM_main_page_wraper">
                <div class="row">
                    <div class="col-md-4">
                        <?php $eligibility="active"; include('user_sidebar.php'); ?>
                    </div>
                    <div class="col-md-8">
                        <div class="wrapper_fund_raiser">
                         <h2 class="verification_section_title">Eligibility</h2>
                        <?php
// ---- helpers (no-ops if already defined) ----
if (!function_exists('ensureStatusTable')) {
  function ensureStatusTable($conn){
    $conn->query("
      CREATE TABLE IF NOT EXISTS user_category_status(
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        category ENUM('medical','living','memorial','school') NOT NULL,
        until_date DATE NULL,
        in_progress TINYINT(1) NOT NULL DEFAULT 0,
        updated_by INT NULL,
        updated_at DATETIME NULL,
        note VARCHAR(255) NULL,
        UNIQUE KEY uniq_user_cat (user_id,category)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
  }
}
if (!function_exists('upsertBlankRowsForUser')) {
  function upsertBlankRowsForUser($uid, $conn){
    foreach (['medical','living','memorial','school'] as $c) {
      $cEsc = mysqli_real_escape_string($conn, $c);
      $conn->query("INSERT IGNORE INTO user_category_status(user_id,category,in_progress,until_date,updated_at)
                    VALUES (".(int)$uid.",'$cEsc',0,NULL,NOW())");
    }
  }
}
if (!function_exists('eligibilityForRow')) {
  function eligibilityForRow($row){
    $today = new DateTime('today');
    if ((int)$row['in_progress'] === 1) return ['In Progress','N/A',null];
    if (!empty($row['until_date'])) {
      $ud = DateTime::createFromFormat('Y-m-d',$row['until_date']);
      if ($ud && $ud > $today) {
        $diff = (int)$today->diff($ud)->format('%a');
        return ['Restricted',(string)$diff,$diff];
      }
    }
    return ['Eligible','0',0];
  }
}
if (!function_exists('badgeFor')) {
  function badgeFor($label){
    if ($label==='Eligible')   return '<span class="badge badge-eligible">Eligible</span>';
    if ($label==='Restricted') return '<span class="badge badge-restricted">Restricted</span>';
    return '<span class="badge badge-progress">In&nbsp;Progress</span>';
  }
}

// ---- bootstrap data for this user ----
$uid = (int)($_SESSION['user']['id'] ?? 0);
ensureStatusTable($conn);
upsertBlankRowsForUser($uid, $conn);

// ---- query rows in fixed order ----
$res = $conn->query("
  SELECT * FROM user_category_status
  WHERE user_id = {$uid}
  ORDER BY FIELD(category,'medical','living','memorial','school')
");
$mapNames = ['medical'=>'Medical','living'=>'Living Expenses','memorial'=>'Memorial','school'=>'School'];
?>

<!-- Eligibility (read-only) -->
<div class="card mt-3" style=" background: #fffbf7; border: 2px solid #fdf3e7;">
  <div class="card-body">
    <h4 class="header-title mb-3">Fundraiser Status</h4>
    <div class="table-responsive">
      <table class="table table-hover table-sticky mb-0">
        <thead class="thead-light">
          <tr style="border: 2px solid #fdf3e7;">
            <th style=" background: #fffbf7; ">Bill Type</th>
            <th style=" background: #fffbf7; ">Eligibility</th>
            <th style=" background: #fffbf7; ">Countdown (days)</th>
            <th style=" background: #fffbf7; ">Challenge Status</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $res->fetch_assoc()):
            [$label,$countdown,$_] = eligibilityForRow($row);
            $cat = $row['category'];
          ?>
            <tr style="border: 2px solid #fdf3e7;">
              <td><?= htmlspecialchars($mapNames[$cat]) ?></td>
              <td class="eligibility-cell"><?= badgeFor($label) ?></td>
              <td class="countdown-cell"><?= htmlspecialchars($countdown) ?></td>
              <td><a href="#" class="eg-cat button" data-cat="<?= $cat ?>">Select</a></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <div class="mt-5">
        <h3>Do you beleive the eligibility status is incorrect?</h3>
        <ul>
            <li>(1st) Tap "select" to get the challenge request started.</li>
            <li>(2nd) Type the reason why you beleive the eligibility is in error.</li>
            <li>(3rd) We'll check your request and send an email update within 24-48 hours.</li>
        </ul>
        <div class="text-center" style=" color: red !important; ">
            <p><b>* Reminder:</b> one fundraiser is allowed each year per category (medical, living, memorial or school).</p>
            <p>Your 365 days <u>Countdown</u> begins once the last fundraiser is successfully completed.</p>
        </div>
        
    </div>
      
  </div>
</div>

<style>
.badge-eligible{ background:#e6fbf3; color:#0ea66a; }
.badge-restricted{ background:#fff4e5; color:#b86800; }
.badge-progress{ background:#e8f0ff; color:#2f57d1; }
.table-sticky th{ position:sticky; top:0; background:#f8f9fa; z-index:1; }
</style>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php include('../inc/footer_links.php'); ?>

</body>
<script>
    (function(){
        function newCategory(cat){
            const text = prompt('Explain why your category eligibility should be reconsidered ('+cat+'):'); if (!text) return;
            $.post('../inc/functions.php', { type:'inbox_create_category_challenge', category: cat, body: text }, function(r){
            if (r && r.status==='success'){ alert('Request submitted successfully.') }
            }, 'json');
        }
        $('.eg-cat.button').on('click', function(e){ e.preventDefault(); newCategory(this.getAttribute('data-cat')); });
    })();
</script>
</html>