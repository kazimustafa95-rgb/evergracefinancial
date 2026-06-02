<?php session_start(); ?>
<html>

<head>
    <title>My Donations</title>
    <?php $admin_page="1";$pge=0; include('../inc/links.php'); ?>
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
        .funcdraiser_item{
            display: flex;
            flex-direction: column;
            gap:20px;
        }
        @media(max-width:600px){
            .JM_main_page_wraper{
                padding:20px;
            }
            .wrapper_fund_raiser{
                padding:30px;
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
    </style>
    <style>
      /* Custom Styles */
      #JM_review_impact_section {
        background-color: #FFFBF7;
        border: 2px dashed #ddd;
        border-radius: 12px;
        padding: 40px 30px;
      }
    
      #JM_review_impact_section h3 {
        font-size: 24px;
        font-weight: 600;
      }
    
      .impact-stats h1 {
     font-weight: 700;
    font-size: 116px;
    line-height: 100%;
    text-align: center;
    color: #000;
      }
    
      .impact-stats p {
        font-weight: 700;
    font-size: 24px;
    line-height: 214%;
    color: #252525;
      }
    
      .mini-boxes .box {
        border-right: 1px solid #ccc;
        border-radius: 0px;
        padding: 10px;
       font-weight: 700;
    font-size: 15px;
    line-height: 234%;
    color: #252525;
      }
    
      .mini-boxes .box strong {
        display: block;
      font-weight: 700;
    font-size: 16px;
    line-height: 322%;
    color: #252525;
      }
    
      .green-card {
        background-color: #daf5e4;
        border-radius: 10px;
        padding: 20px;
      }
    
      .green-card h5 {
        font-weight: 600;
        margin-bottom: 8px;
      }
    
      .green-card p {
        margin-bottom: 8px;
        font-size: 14px;
      }
    
      .green-card a {
        font-weight: 600;
        color: #000;
        text-decoration: underline;
      }
    
      .table-title {
     font-weight: 700;
    font-size: 24px;
    line-height: 198%;
    color: #252525;
        margin-top: 30px;
        margin-bottom: 30px;
    
      }
    
      .table-subtitle {
        font-size: 16px;
        color: #333;
      }
    
      .fundraisers-table th,
      .fundraisers-table td {
        vertical-align: middle;
        font-size: 14px;
      }
    
      .view-by-year {
        font-size: 13px;
        color: #666;
        text-decoration: underline;
      }
    
      .table thead {
        background-color: #f5f5f5;
      }
      .JM___top_section_wrapper{
          border: 7.48px dashed #ededed;
    border-radius: 45px;
    /*background: rgba(217, 217, 217, 0.2);*/
    background: #FDF3E7;
    padding:30px 120px;
      }
      .mini-boxes{
          padding: 30px;
          background:#FFFBF7;
          border-radius: 20px;
      }
      .table_top_header_wrapper{
          margin-top:20px;
          display: flex;
          align-items: center;
          justify-content: space-between;
      }
      .fundraisers-table th,.fundraisers-table td{
          padding:20px 10px;
      }
      @media(max-width:600px){
           .JM___top_section_wrapper{
               padding:0px;
           }
           .impact-stats h1 {
        font-size: 60px;
           }
           .impact-stats p {
            font-size: 20px;
           }
           .mini-boxes {
         padding: 0px; 
    
        flex-direction: column;
        margin: 0px 10px;
        }
        .mini-boxes .box{
            border-right:0px;
            border-bottom:1px solid #000;
        }
        .table_top_header_wrapper{
            flex-direction: column;
        }
      }
      table.dataTable>thead>tr>th{
        background: #fdf3e7;
      }

      .year-menu-wrapper {
  position: relative;
  display: inline-block;
}

.three-dots {
  cursor: pointer;
  font-size: 18px;
  line-height: 1;
  padding: 4px 6px;
  user-select: none;
}

.year-menu {
  display: none;
  position: absolute;
  right: 0;
  top: 100%;
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 6px;
  list-style: none;
  margin: 4px 0 0;
  padding: 4px 0;
  min-width: 80px;
  z-index: 10;
}

.year-menu li {
  padding: 4px 10px;
  font-size: 13px;
  cursor: pointer;
  white-space: nowrap;
}

.year-menu li:hover {
  background-color: #f4f4f4;
}


    </style>
</head>

<body style="background: #FDF3E7;">

    <?php include('../inc/header.php'); ?>
<div class="container my-5">
  <div id="JM_review_impact_section" class="JM_main_page_wraper">

    <!-- Header -->
    <h1 class="text-center mb-4">Review Your Impact</h1>
    <div class="JM___top_section_wrapper">
         <!-- Impact Stats -->
            <div class="row text-center impact-stats mb-3">
              <div class="col-md-6">
                <h1>
                    <?php
                    $user_id=$_SESSION['user']['id'];
                    $Q=$conn->prepare("SELECT SUM(donated_amount) as donated_amount FROM donations where user_id = ?");
                    $Q->bind_param('i',$user_id);
                    $Q->execute();
                    $res=$Q->get_result();
                    $donated_amount=$res->fetch_Assoc();
                    ?>
                    $<?php echo number_format($donated_amount['donated_amount'] ?? 0); ?>
                </h1>
                <p>Funds donated (total)</p>
              </div>
              <div class="col-md-6">
                 <?php  
                    $user_id = $_SESSION['user']['id'];
                    
                    $Q = $conn->prepare("SELECT DISTINCT fundraiser_id FROM donations WHERE user_id = ?");
                    $Q->bind_param('i', $user_id);
                    $Q->execute();
                    $res = $Q->get_result();
                    
                    // Count number of unique fundraiser records
                    $fundraiser_count = $res->num_rows;
                    
                  
                ?>
                <h1><?php   echo number_format($fundraiser_count); ?></h1>
                <p>Fundraisers Supported (total)</p>
              </div>
            </div>
        
            <?php
    $user_id = $_SESSION['user']['id'];

    // Aggregate per year: Donations, Fundraisers, Tips
    $yearStats = [];
    $stmtYear = $conn->prepare("
        SELECT 
            YEAR(createDate) AS year,
            SUM(COALESCE(donated_amount,0)) AS total_donated,
            COUNT(DISTINCT fundraiser_id) AS total_fundraisers,
            SUM(COALESCE(tip,0)) AS total_tip
        FROM donations
        WHERE user_id = ?
        GROUP BY YEAR(createDate)
        ORDER BY year DESC
    ");
    $stmtYear->bind_param('i', $user_id);
    $stmtYear->execute();
    $resYear = $stmtYear->get_result();
    while ($row = $resYear->fetch_assoc()) {
        $y = (int)$row['year'];
        $yearStats[$y] = [
            'donations'   => (float)($row['total_donated'] ?? 0),
            'fundraisers' => (int)($row['total_fundraisers'] ?? 0),
            'tips'        => (float)($row['total_tip'] ?? 0),
        ];
    }

    if (empty($yearStats)) {
        $currentYear = (int)date('Y');
        $yearStats[$currentYear] = [
            'donations'   => 0,
            'fundraisers' => 0,
            'tips'        => 0,
        ];
    }

    $years = array_keys($yearStats);
    rsort($years); // newest first
    $defaultYear = $years[0];
?>

<div class="row text-center mini-boxes mb-4">
  <!-- Donations box -->
  <div class="col">
    <div class="box" data-metric="donations">
      <div class="d-flex justify-content-end">
        <div class="year-menu-wrapper">
          <span class="three-dots">&#8226;&#8226;&#8226;</span>
          <ul class="year-menu">
            <?php foreach ($years as $year): ?>
              <li data-year="<?php echo $year; ?>"><?php echo $year; ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
      <div class="d-flex justify-content-center">
        <strong class="metric-value">$0.00</strong>
      </div>
      <span class="metric-label">
        <span class="year-label"><?php echo $defaultYear; ?></span> Donations
      </span>
    </div>
  </div>

  <!-- Fundraisers box -->
  <div class="col">
    <div class="box" data-metric="fundraisers">
      <div class="d-flex justify-content-end">
        <div class="year-menu-wrapper">
          <span class="three-dots">&#8226;&#8226;&#8226;</span>
          <ul class="year-menu">
            <?php foreach ($years as $year): ?>
              <li data-year="<?php echo $year; ?>"><?php echo $year; ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
      <div class="d-flex justify-content-center">
        <strong class="metric-value">0</strong>
      </div>
      <span class="metric-label">
        <span class="year-label"><?php echo $defaultYear; ?></span> Fundraisers
      </span>
    </div>
  </div>

  <!-- Tips box -->
  <div class="col">
    <div class="box border-0" data-metric="tips">
      <div class="d-flex justify-content-end">
        <div class="year-menu-wrapper">
          <span class="three-dots">&#8226;&#8226;&#8226;</span>
          <ul class="year-menu">
            <?php foreach ($years as $year): ?>
              <li data-year="<?php echo $year; ?>"><?php echo $year; ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
      <div class="d-flex justify-content-center">
        <strong class="metric-value">$0.00</strong>
      </div>
      <span class="metric-label">
        <span class="year-label"><?php echo $defaultYear; ?></span> Tips
      </span>
    </div>
  </div>
</div>


        
            <!-- Profile Card -->
            <!--<div class="green-card mb-4">-->
            <!--  <h5>Lorem ipsum dolor sit amet consectetur.</h5>-->
            <!--  <p>Lorem ipsum dolor sit amet consectetur. Felis laoreet blandit feugiat lobortis pretium tellus velit.</p>-->
            <!--  <a href="#">Share Profile ↗</a>-->
            <!--</div>-->
    </div>
   

    <!-- Table Titles -->
    <div class="d-flex justify-content-between align-items-center mb-2 table_top_header_wrapper">
       <p class="table-subtitle mb-0">
           <!--2025 (current year)-->
           </p>
        <h5 class="table-title">Fundraisers you support</h5>
      <a href="#" class="text-decoration-underline text-dark">
          <!--View ALL-->
          </a>
    </div>

    <!-- Table -->
    <div class="table-responsive">
      <table class="table table-hover fundraisers-table" id="fundraiserTable">
        <thead>
          <tr>
            <th>Date</th>
            <th>Status</th>
            <th>Fundraiser Title</th>
            <th>Donation</th>
          </tr>
        </thead>
        <tbody>
      <?php
        $SQL = $conn->prepare("SELECT DISTINCT fundraiser_id as f_id FROM donations WHERE user_id = ?");
        $SQL->bind_param('i', $user_id);
        $SQL->execute();
        $RESS = $SQL->get_result();
        
        while ($fundraiser = $RESS->fetch_assoc()) {
            $fid = $fundraiser['f_id'];
        
            // Get fundraiser details
            $QQL = $conn->prepare("SELECT * FROM fund_raise_applications WHERE id = ?");
            $QQL->bind_param('i', $fid);
            $QQL->execute();
            $RRSS = $QQL->get_result();
        
            while ($fundraisers = $RRSS->fetch_assoc()) {
                
                // Sum of all donations by current user for this fundraiser
                $sumQ = $conn->prepare("SELECT SUM(donated_amount) AS total_donated FROM donations WHERE user_id = ? AND fundraiser_id = ?");
                $sumQ->bind_param('ii', $user_id, $fid);
                $sumQ->execute();
                $sumRes = $sumQ->get_result();
                $donationData = $sumRes->fetch_assoc();
                $total_donated = number_format($donationData['total_donated'] ?? 0, 2);
                ?>
                
                <tr>
                  <td><?php echo date('d/m/y', strtotime($fundraisers['createDate'])); ?></td>
                    <td>
                    <?php
                        if ($total_donated >= $fundraisers['target_amount']) {
                            echo "Fundraiser Completed!";
                        } else {
                            echo "Fundraiser In Progress!";
                        }
                    ?>

                   
                    </td>
                  <td><?php echo $fundraisers['fundraiser_title'] . ' #' . $fundraisers['id']; ?></td>
                  <td>$<?php echo $total_donated; ?></td>
                </tr>
        
                <?php
            }
        }
        ?>


        </tbody>
      </table>
      <!--<a href="#" class="view-by-year">View by year</a>-->
    </div>
  </div>
</div>
    <?php include('../inc/footer_links.php'); ?>
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<!-- jQuery (required for DataTables) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
  const yearStats = <?php echo json_encode($yearStats); ?>;

  function formatCurrency(num) {
    num = Number(num) || 0;
    return '$' + num.toLocaleString(undefined, {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });
  }

  function formatInteger(num) {
    num = Number(num) || 0;
    return num.toLocaleString();
  }

  function updateBox(metric, year) {
    const $box = $('.box[data-metric="' + metric + '"]');
    if (!$box.length || !yearStats) return;

    const stat = yearStats[year] || { donations: 0, fundraisers: 0, tips: 0 };
    const $value = $box.find('.metric-value');
    const $yearLabels = $box.find('.year-label');

    if (metric === 'donations') {
      $value.text(formatCurrency(stat.donations));
    } else if (metric === 'fundraisers') {
      $value.text(formatInteger(stat.fundraisers));
    } else if (metric === 'tips') {
      $value.text(formatCurrency(stat.tips));
    }

    $yearLabels.text(year);
    $box.attr('data-year', year);
  }

  $(document).ready(function() {
    const defaultYear = '<?php echo $defaultYear; ?>';

    // Initialize all three boxes
    ['donations', 'fundraisers', 'tips'].forEach(function(metric) {
      updateBox(metric, defaultYear);
    });

    // 3-dots toggle
    $('.year-menu-wrapper .three-dots').on('click', function(e) {
      e.stopPropagation();
      const $menu = $(this).siblings('.year-menu');
      $('.year-menu').not($menu).hide();
      $menu.toggle();
    });

    // Year selection
    $('.year-menu li').on('click', function(e) {
      e.stopPropagation();
      const year = $(this).data('year');
      const $box = $(this).closest('.box');
      const metric = $box.data('metric');
      updateBox(metric, year);
      $(this).parent('.year-menu').hide();
    });

    // Click outside closes menus
    $(document).on('click', function() {
      $('.year-menu').hide();
    });

    // DataTable init
    $('#fundraiserTable').DataTable({
      "order": [[0, "desc"]],
      "pageLength": 5,
      "lengthMenu": [5, 10, 25, 50],
      "language": {
        "search": "Filter records:",
        "lengthMenu": "Show _MENU_ entries per page",
        "info": "Showing _START_ to _END_ of _TOTAL_ fundraisers"
      }
    });
  });
</script>


</body>

</html>