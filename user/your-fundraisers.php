<?php session_start(); ?>
<html>

<head>
    <title>Ever Grace</title>
    <?php $admin_page="1";$pge=0; include('../inc/links.php'); ?>
    <style>
        .JM_main_page_wraper{
            border-radius: 40px;
            padding: 56px 48px 48px 0px;
            border-radius: 40px;
            padding: 56px 48px 48px 0px;
            width:100%;
            background: #fff;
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
        background-color: #fff;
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
    background: rgba(217, 217, 217, 0.2);
    padding:30px 120px;
      }
      .mini-boxes{
          padding: 30px;
          background:#fff;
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
    </style>
</head>

<body style="background: #FDF3E7;">

    <?php include('../inc/header.php'); ?>
<div class="container my-5">
  <div id="JM_review_impact_section" class="JM_main_page_wraper">

    <!-- Table Titles -->
    <div class="d-flex justify-content-between align-items-center mb-2 table_top_header_wrapper">
       <p class="table-subtitle mb-0">
           <!--2025 (current year)-->
           </p>
        <h5 class="table-title">Your Fundraisers</h5>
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
            <th>Fundraiser Title</th>
            <th>Fundraising For</th>
            <th>Target</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
      <?php
            $user_id = $_SESSION['user']['id'];
            // Get fundraiser details
            $QQL = $conn->prepare("SELECT * FROM fund_raise_applications WHERE user_id = ? and status != 4 ORDER BY id DESC");
            $QQL->bind_param('i', $user_id);
            $QQL->execute();
            $RRSS = $QQL->get_result();
            while ($fundraisers = $RRSS->fetch_assoc()) {
                // Sum of all donations by current user for this fundraiser
                $sumQ = $conn->prepare("SELECT SUM(donated_amount) AS total_donated FROM donations WHERE user_id = ? AND fundraiser_id = ?");
                $sumQ->bind_param('ii', $user_id, $fundraisers['id']);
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
                  <td>$<?php echo number_format($fundraisers['target_amount']); ?></td>
                  <td>
                      <?php
                        if($fundraisers['status']=='0'){
                            ?>
                            <span class="badge badge-danger bg-danger">Incomplete</span>
                            <?php
                        }
                      ?>
                      <?php
                        if($fundraisers['status']=='1'){
                            ?>
                            <span class="badge badge-primary bg-primary">Under Review</span>
                            <?php
                        }
                      ?>
                        <?php
                        if($fundraisers['status']=='3'){
                            ?>
                            <span class="badge badge-warning bg-warning">Rejected</span>
                            <?php
                        }
                      ?>
                            <?php
                        if($fundraisers['status']=='2'){
                            ?>
                            <span class="badge badge-success bg-success">Approved</span>
                            <?php
                        }
                      ?>
                </td>
                    <td>
                       <?php
                        if($fundraisers['status']=='0'){
                            ?>
                                <a href="../donee.php?fundraiser=<?php echo $fundraisers['id']; ?>"  data-bs-toggle="tooltip" data-bs-placement="top" title="Fundraiser is incomplete click to complete!"><i class="fa fa-arrow-right bg-danger p-2 rounded text-white"></i></a>
                            <?php
                        }else{
                            ?>
                                <a href="verification.php?fundraier=<?php echo $fundraisers['id'] ?>"  data-bs-toggle="tooltip" data-bs-placement="top" title="Click to view verification status!"><i class="fa fa-eye bg-primary p-2 rounded text-white"></i></a>
                            
                            <?php
                        }
                      ?>
            
                    </td>
                </tr>
        
                <?php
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
      $(document).ready(function() {
        $('#fundraiserTable').DataTable({
          // "order": [[0, "desc"]],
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