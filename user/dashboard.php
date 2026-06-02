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
            background: ##FFFBF7;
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
        .container {
            max-height: 90vh; /* Adjust height as needed */
            overflow-y: auto; /* Enable vertical scrolling */
            background: #FFFBF7; /* Optional: Set background to white */
            padding: 20px; /* Optional: Add padding */
            border-radius: 8px; /* Optional: Add rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Optional: Add shadow for better visibility */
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
        /* Modal Background */
        .modal {
          display: none;
          position: fixed;
          z-index: 999;
          left: 0;
          top: 0;
          width: 100%;
          height: 100%;
          background: rgba(0,0,0,0.5);
          justify-content: center;
          align-items: center;
        }
    
        /* Modal Box */
        .modal-content {
          background: white;
          padding: 30px;
          border-radius: 12px;
          box-shadow: 0 4px 10px rgba(0,0,0,0.2);
          text-align: center;
          position: relative;
          max-width: 400px;
          width: 90%;
        }
    
        .modal input {
          width: 100%;
          padding: 10px;
          margin-bottom: 15px;
          border: 1px solid #ccc;
          border-radius: 6px;
          font-size: 16px;
        }
    
        .copy-btn {
          background: #4CAF50;
          color: white;
          padding: 10px 20px;
          border: none;
          border-radius: 6px;
          cursor: pointer;
          font-size: 16px;
        }
    
        .copy-btn:hover {
          background: #45a049;
        }
    
        #copied-msg {
          color: green;
          font-weight: bold;
          display: none;
          margin-top: 10px;
        }
    
        .close {
          position: absolute;
          top: 10px;
          right: 15px;
          font-size: 20px;
          cursor: pointer;
          color: #aaa;
        }
    
        .close:hover {
          color: black;
        }
  </style>
</head>

<body style="background: #FDF3E7;">

    <?php include('../inc/header.php'); ?>
        <div class="container">
            <div class="JM_main_page_wraper">
                <div class="row">
                    <div class="col-md-4">
                        <?php $dashbiard="active"; include('user_sidebar.php'); ?>
               
                    </div>
                    <div class="col-md-8">
                        <div class="wrapper_fund_raiser">
                            <?php 
                                $user_id=$_SESSION['user']['id'];
                                $SQL2=$conn->prepare('SELECT * FROM fund_raise_applications where user_id= ?');
                                $SQL2->bind_param('i',$user_id);
                                $SQL2->execute();
                                $result2 = $SQL2->get_result();
                            ?>
                            <div class="top_section_wrapepr">
                                <?php
                                    if($result2->num_rows > 0){
                                ?>
                                        <p>Hi, <?= $_SESSION['user']['fname'] . ' ' . $_SESSION['user']['lname'] ?>! Please review your fundraiser summary below.</p>
                                <?php }else{
                                ?>
                                    <div>
                                        <p>You have not created a fundraiser <a href="/donee.php">Click here to begin</a></p>
                                        <img src="/assets/images/example.png" class="mt-5">
                                    </div>
                                        
                                <?php }
                                ?>
                                
                                <!--<a href="">View</a>-->
                            </div>
                            <?php
                                if(isset($_POST["statusUpdate"]) && isset($_POST["fundraiser_id"])){
                                    $application_id = $_POST["fundraiser_id"];
                                    $status = $_POST["statusUpdate"];
                                    $insertQuery = "INSERT INTO `fund_raise_application_updates`
                                        (`user_id`, `application_id`, `status`)
                                        VALUES ('$user_id', '$application_id', '$status')";
                                    
                                    if (mysqli_query($conn, $insertQuery)) {
                                        echo '<div class="alert alert-success">Status update added!</div>';
                                    } else {
                                        echo '<div class="alert alert-danger">Error occured, please try again after few seconds!</div>';
                                    }
                                }
                            ?>
                            <?php
                            
                            $SQL=$conn->prepare('SELECT * FROM fund_raise_applications where user_id= ?');
                            $SQL->bind_param('i',$user_id);
                            $SQL->execute();
                            $result = $SQL->get_result();
                            while($application=$result->fetch_assoc()){
                                $fundraiser_id=$application['id'];
                                // Fetch raised amount
                                $SQQL = $conn->prepare("SELECT SUM(ammount) as raised, count(ammount) as total_record FROM donations WHERE fundraiser_id = ?");
                                $SQQL->bind_param('i', $fundraiser_id);
                                $SQQL->execute();
                                $resultQ = $SQQL->get_result();
                                $raiseds = $resultQ->fetch_assoc();
                                $raised = $raiseds['raised'] ?? 0;
                                $title = htmlspecialchars($application['fundraiser_title'] ?? 'Untitled Fundraiser');
                                $goal = htmlspecialchars($application['target_amount'] ?? 100);
                                $percent = min(100, round(($raised / max(1, $goal)) * 100));
                                $status = $application['status'] == '0' ? 'Incomplete' : 'Active';
                                ?>
                                  <div class="funcdraiser_item">
                                       <div class="horizontal_line"></div>
                                        <div calss="fundaraiser_title">
                                            <p class="choose_your_donation_amount_for_text"><b><?php echo $application['fundraiser_title']; ?></b></p>
                                        </div> 
                                        <div class="fundraiser_goal_wrapper">
                                            <div class="row align-item-center">
                                                <div class="col-md-5" style="display: flex;flex-direction: column;justify-content: center;">
                                                    <h1 class="goal_price">$<span><?php echo number_format($application['target_amount'] ?? 0); ?></span> Goal</h1>
                                                    <H3 class="extra_gaol_details">$<?php echo number_format($raised ?? 0); ?> Raised <?php echo number_format($raiseds['total_record']);  ?> donations</H3>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="progress-holder">
                                                        <div class="semi-circle" id="semi-circle<?php echo $application['id']; ?>"></div>
                                                        <div class="left-block" id="left-block<?php echo $application['id']; ?>"></div>
                                                        <div class="right-block" id="right-block<?php echo $application['id']; ?>"></div>
                                                        <div class="mask" id="mask<?php echo $application['id']; ?>"><span><?php echo $percent; ?>%</span></div>
                                                    </div>
                                                    <input type="number" min="0" max="100" class="track" data-fundraiser_id="<?php echo $application['id']; ?>" value="<?php echo $percent; ?>" hidden/>
                                                    <style>
                                                        .progress-holder{
                                                            position:relative;
                                                            width:100px;
                                                            height:100px;
                                                            border-radius:50%;
                                                            background:#000;
                                                            overflow:hidden;
                                                        }
                                                        .semi-circle{
                                                            width: 100%;
                                                            height: 100%;
                                                            background: #219D80;
                                                            border-radius: 50%;
                                                            position:absolute;
                                                            top:0px;
                                                            left:0px;
                                                        }
                                                        .left-block{
                                                            width: 50%;
                                                            height: 100%;
                                                            position: absolute;
                                                            top: 0px;
                                                            left: 0px;
                                                            background: #F4F2EC;
                                                            border-top-left-radius: 50%;
                                                            border-bottom-left-radius: 50%;
                                                        }
                                                        .right-block{
                                                            width: 50%;
                                                            height: 100%;
                                                            position: absolute;
                                                            top: 0px;
                                                            left: 50%;
                                                            background: #F4F2EC;
                                                            border-top-right-radius:50%;
                                                            border-bottom-right-radius:50%;
                                                            transform-origin: left center;
                                                        }
                                                        .mask{
                                                            width: 80%;
                                                            height: 80%;
                                                            position: absolute;
                                                            left: 10%;
                                                            top: 10%;
                                                            background: #FFFBF7;
                                                            border-radius: 50%;
                                                            text-align:center;
                                                           }
                                                        
                                                        .mask span{
                                                            color: #000;
                                                            font-size: 20px;
                                                            font-family: Arial;
                                                            position: absolute;
                                                            width: 100%;
                                                            text-align: center;
                                                            top: calc(50% - 16px);
                                                            left: calc(0px);
                                                        }
                                                        
                                                    </style>
                                                </div>
                                                <div class="col-md-5 text-end" style="display: flex;flex-direction: column;justify-content: center;    align-items: flex-end;">
                                                    <?php if($application['status']==2){
                                                         ?>
                                                            <a href="#" class="share_btn_fundraier share_link" data-fundraiser_id="<?php echo $application['id']; ?>">Share</a>
                                                         <?php
                                                     }else{
                                                          ?>
                                                            <a  data-bs-toggle="tooltip" data-bs-placement="top" title="You can share fundraiser once approved!" style="cursor:no-drop;opacity:0.6"  class="share_btn_fundraier">Share</a>
                                                         <?php
                                                     }
                                                     ?>
                                                </div>
                                            </div>
                                            <style>
                                                .progress-holder{
                                                  position:relative;
                                                  width:100px;
                                                  height:100px;
                                                  border-radius:50%;
                                                  background:#000;
                                                  overflow:hidden;
                                                }
                                                .semi-circle{
                                                    width: 100%;
                                                    height: 100%;
                                                    background: #219D80;
                                                    border-radius: 50%;
                                                    position:absolute;
                                                    top:0px;
                                                    left:0px;
                                                }
                                                .left-block{
                                                    width: 50%;
                                                    height: 100%;
                                                    position: absolute;
                                                    top: 0px;
                                                    left: 0px;
                                                    background: #F4F2EC;
                                                    border-top-left-radius: 50%;
                                                    border-bottom-left-radius: 50%;
                                                }
                                                .right-block{
                                                    width: 50%;
                                                    height: 100%;
                                                    position: absolute;
                                                    top: 0px;
                                                    left: 50%;
                                                    background: #F4F2EC;
                                                    border-top-right-radius:50%;
                                                    border-bottom-right-radius:50%;
                                                    transform-origin: left center;
                                                }
                                                .mask{
                                                    width: 80%;
                                                    height: 80%;
                                                    position: absolute;
                                                    left: 10%;
                                                    top: 10%;
                                                    background: #FFFBF7;
                                                    border-radius: 50%;
                                                    text-align:center;
                                                   }
                                                
                                                .mask span{
                                                color: #000;
                                                    font-size: 20px;
                                                    font-family: Arial;
                                                    position: absolute;
                                                    width: 100%;
                                                    text-align: center;
                                                    top: calc(50% - 16px);
                                                    left: calc(0px);
                                                }
                                                @media(max-width:600px){
                                                    .progress-holder{
                                                        margiN:10px auto;
                                                    }
                                                }
                                            </style>
                                        </div>
                                        <div class="action_btn_wrapper">

                                                        <!-- 1st: View Verification -->
                                                        <?php if($application['status']==0){ ?>
                                                            <a style="cursor:no-drop;opacity:0.6" data-bs-toggle="tooltip" data-bs-placement="top" title="Sorry in order to apply for Verification! Please complete your fundraiser">Verification Status</a>
                                                        <?php } else { ?>
                                                            <a href="verification.php?fundraier=<?php echo $application['id']; ?>">Verification Status</a>
                                                        <?php } ?>
                                                    
                                                        <!-- 2nd: Edit -->
                                                        <?php if($application['status']!=1 && $application['status']!=2){ ?>
                                                            <a href="../donee.php?fundraiser=<?php echo $application['id']; ?>">Edit Fundraiser</a>
                                                        <?php } else { ?>
                                                            <a style="cursor:no-drop;opacity:0.6" data-bs-toggle="tooltip" data-bs-placement="top" title="This fundraier cannot be updated!">Edit Fundraiser</a>
                                                        <?php } ?>
                                                    
                                                        <!-- 3rd: Copy Unique link -->
                                                        <?php if($application['status']==2){ ?>
                                                            <a href="#" class="share_link" data-fundraiser_id="<?php echo $application['id']; ?>">Copy Link</a>
                                                            <a href="#" class="add-status-update" data-fundraiser_id="<?php echo $application['id']; ?>">Update Status</a>
                                                            <a href="https://evergracefinancial.com/Fundraisers-Profile-Page.php?id=<?php echo $application['id']; ?>" target="_blank" class="">View Fundraiser</a>
                                                        <?php } else { ?>
                                                            <a style="cursor:no-drop;opacity:0.6" data-bs-toggle="tooltip" data-bs-placement="top" title="Once fundraier is approved you can copy unique link!">Copy Link</a>
                                                            <a style="cursor:no-drop;opacity:0.6" data-bs-toggle="tooltip" data-bs-placement="top" title="Once fundraier is approved you can add status updates!">Update Status</a>
                                                        <?php } ?>

                                                        <?php if($application['status']==3){ ?>
                                                            <a href="?delete_id=<?php echo $application['id']; ?>" onclick="return confirm('Are you sure you want to delete this fundraiser?');">Delete Fundraiser</a>
                                                        <?php } ?>

                                                        <?php
                                                            if(isset($_GET['delete_id'])){

                                                                $delete_id = intval($_GET['delete_id']);

                                                                $stmt = $conn->prepare("DELETE FROM fund_raise_applications WHERE id = ?");
                                                                $stmt->bind_param("i", $delete_id);

                                                                if($stmt->execute()){
                                                                    echo "<script>alert('Fundraiser deleted successfully'); window.location='dashboard.php';</script>";
                                                                    exit;
                                                                } else {
                                                                    echo "<script>alert('Error deleting record');</script>";
                                                                }
                                                            }
                                                        ?>
                                                    
                                        </div>
                                                    
                                        <div class="fundraiser_status_wrapper">
                                            
                                                <svg width="40" height="41" viewBox="0 0 40 41" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect y="0.729492" width="40" height="40" rx="20" fill="#DCE1F6"/>
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M28.711 13.1896C28.994 13.4376 29.181 13.7776 29.24 14.1496C29.6857 16.8473 29.6247 19.6044 29.06 22.2796C28.28 25.6196 26.15 29.8696 20.43 31.1596L20.03 31.2496L19.64 31.1696C13.91 29.8696 11.78 25.6196 11 22.2796C10.4154 19.6081 10.334 16.851 10.76 14.1496C10.8176 13.7894 10.995 13.4592 11.2636 13.2123C11.5322 12.9655 11.8762 12.8166 12.24 12.7896C14.7427 12.711 17.1711 11.9201 19.24 10.5096C19.4376 10.3276 19.6964 10.2266 19.965 10.2266C20.2336 10.2266 20.4924 10.3276 20.69 10.5096C22.7577 11.9226 25.1868 12.7138 27.69 12.7896C28.066 12.7996 28.428 12.9396 28.711 13.1896ZM20.07 29.6996C24.05 28.7996 26.57 26.1896 27.57 21.9396C28.0992 19.4563 28.1637 16.8964 27.76 14.3896C27.7575 14.3622 27.7448 14.3367 27.7245 14.3182C27.7041 14.2997 27.6775 14.2895 27.65 14.2896C24.9211 14.2043 22.2708 13.3555 20 11.8396C17.7288 13.3545 15.0788 14.2032 12.35 14.2896C12.3225 14.2895 12.2959 14.2997 12.2756 14.3182C12.2552 14.3367 12.2425 14.3622 12.24 14.3896C11.8364 16.8964 11.9008 19.4563 12.43 21.9396C13.43 26.1896 15.93 28.7996 19.93 29.6996H20.07ZM20 20.0196C20.1777 20.0196 20.3481 19.949 20.4738 19.8234C20.5994 19.6977 20.67 19.5273 20.67 19.3496V17.9296C20.67 17.7519 20.5994 17.5815 20.4738 17.4559C20.3481 17.3302 20.1777 17.2596 20 17.2596C19.8223 17.2596 19.6519 17.3302 19.5263 17.4559C19.4006 17.5815 19.33 17.7519 19.33 17.9296V19.3496C19.33 19.5273 19.4006 19.6977 19.5263 19.8234C19.6519 19.949 19.8223 20.0196 20 20.0196ZM17 21.0196C17.0623 20.9582 17.1118 20.885 17.1455 20.8044C17.1793 20.7237 17.1967 20.6371 17.1967 20.5496C17.1967 20.4622 17.1793 20.3756 17.1455 20.2949C17.1118 20.2142 17.0623 20.141 17 20.0796L16 19.0796C15.8756 18.9622 15.7111 18.8968 15.54 18.8968C15.369 18.8968 15.2044 18.9622 15.08 19.0796C14.959 19.2062 14.8914 19.3745 14.8914 19.5496C14.8914 19.7247 14.959 19.8931 15.08 20.0196L16.08 21.0196C16.2032 21.1394 16.3682 21.2063 16.54 21.2063C16.7118 21.2063 16.8768 21.1394 17 21.0196ZM17.98 21.5366C18.5948 21.1852 19.2919 21.0034 20 21.0096C20.7072 21.0084 21.4025 21.1923 22.0165 21.5432C22.6306 21.8941 23.142 22.3997 23.5 23.0096H16.5C16.8542 22.3962 17.365 21.8879 17.98 21.5366ZM24 19.0696L23 20.0696C22.8826 20.194 22.8171 20.3586 22.8171 20.5296C22.8171 20.7007 22.8826 20.8653 23 20.9896C23.0615 21.0518 23.1347 21.1011 23.2154 21.1348C23.296 21.1685 23.3826 21.1858 23.47 21.1858C23.5574 21.1858 23.644 21.1685 23.7247 21.1348C23.8053 21.1011 23.8785 21.0518 23.94 20.9896L24.94 19.9896C25.061 19.8631 25.1286 19.6947 25.1286 19.5196C25.1286 19.3445 25.061 19.1762 24.94 19.0496C24.8109 18.9313 24.6411 18.8673 24.466 18.871C24.2909 18.8747 24.124 18.9459 24 19.0696Z" fill="#252525"/>
                                                </svg>
                                                <div class="fundraiser_status_content_wrapper">
                                                    <h2>Fundraisers Status:</h2>
                                                    <p>
                                                        <?php if($application['status']==0){
                                                            ?>
                                                            <span style="color: #f00;">Incomplete Fundraiser</span>, This means that you have not completed your fundraier application yet!<br> <a href="../donee.php?fundraiser=<?php echo $application['id']; ?>">click here</a> to complete.
                                                            <?php
                                                        } ?>
                                                       <?php if($application['status']==1){
                                                            ?>
                                                            <span style="color: green;">Under Review</span>, This means that your fundraiser is being reviewed and will be assigned to a specialist for further verification.
                                                            <?php
                                                        } ?>
                                                        <?php if($application['status']==3){
                                                            ?>
                                                            <span class="text-warning">Info Needed</span>, This means that your fundraiser is rejected due to some info is missing and is required.
                                                            <?php
                                                        } ?>
                                                         <?php if($application['status']==2){
                                                            ?>
                                                            <span  class="text-primary">Approved</span>, This means that your fundraiser is approved and is visible on site for donation.
                                                            <?php
                                                        } ?>
                                                       </p>
                                                </div>
                                        </div>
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
    <!-- Modal -->
    <div class="modal" id="shareModal">
      <div class="modal-content">
        <span class="close" id="closeModal">&times;</span>
        <h2>Share This Link</h2>
        <input type="text" id="shareInput" value="https://example.com/your-link" readonly>
        <button class="copy-btn" id="copyBtn">Copy</button>
        <div id="copied-msg">Link copied!</div>
      </div>
    </div>
    <div class="modal" id="statusModal">
      <div class="modal-content">
        <span class="close" id="closeStatusModal">&times;</span>
        <h2>Add Status Updates</h2>
        <form action="" method="POST">
            <input type="hidden" id="statusUpdateFundraiserID" name="fundraiser_id">
            <textarea class="mb-3 w-100" name="statusUpdate" id="statusUpdate" placeholder="Write status update here..." rows="5" required></textarea>
            <button type="submit" class="copy-btn" id="updateStatusBtn">Update</button>
        </form>
      </div>
    </div>
    <script>
      $(document).ready(function () {
        // Open modal
        $('.share_link').on('click', function () {
            var fundraiser_id = $(this).data('fundraiser_id');
            $('#shareInput').val('https://evergracefinancial.com/Fundraisers-Profile-Page.php?id='+fundraiser_id);
          $('#shareModal').css('display', 'flex');
        });
        // Open modal
        $('.add-status-update').on('click', function () {
            var fundraiser_id = $(this).data('fundraiser_id');
            $("#statusUpdateFundraiserID").val(fundraiser_id);
            $('#statusModal').css('display', 'flex');
        });
    
        // Close modal
        $('#closeModal').on('click', function () {
          $('#shareModal').css('display', 'none');
        });
        // Close modal
        $('#closeStatusModal').on('click', function () {
          $('#statusModal').css('display', 'none');
        });
    
        // Copy link
        $('#copyBtn').on('click', function () {
          const $input = $('#shareInput');
          $input.select();
          document.execCommand('copy');
    
          $('#copied-msg').fadeIn();
    
          setTimeout(function () {
            $('#copied-msg').fadeOut();
          }, 3000);
        });
    
        // Close on outside click
        $(window).on('click', function (e) {
          if ($(e.target).is('#shareModal')) {
            $('#shareModal').css('display', 'none');
          }
        });
      });
    </script>
    <script>
        $('.track').on('click',function(e){
            e.preventDefault();
            var v = $(this).val();
            var fundraiser_id = $(this).data('fundraiser_id');
                  $('#mask'+fundraiser_id+' span').html(v+'%');
                   var perct = v*3.6;
                   if(v >= 50){
                     $('#right-block'+fundraiser_id).css('background','#219D80'); 
                     perct = perct - 180;
                   }else{
                       $('#right-block'+fundraiser_id).css('background','#F4F2EC'); 
                   }
                   $('#right-block'+fundraiser_id).css('transform','rotate('+perct+'deg)'); 
        })
        function setPercentage(v){
        
          $('#mask span').html(v+'%');
           var perct = v*3.6;
           if(v >= 50){
             $('#right-block').css('background','#219D80'); 
             perct = perct - 180;
           }else{
               $('#right-block').css('background','#F4F2EC'); 
           }
           $('#right-block').css('transform','rotate('+perct+'deg)'); 
           
        }
        
        
        setPercentage(0);
    </script>

</body>

</html>