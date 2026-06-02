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
  
         .donations_top_heading_wrapper{
              background: #f5f5f5;
            border: 1px solid #f1f1f1;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-direction: column;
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
                        widTH:100%;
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
        <style>
        #update_form_wrapper {
            display: none;
            margin-top: 15px;
            padding: 10px;
            background: #f5f5f5;
            border: 1px solid #ccc;
            width:100%;
        }

        textarea {
            width: 100%;
            padding: 10px;
            resize: vertical;
        }

        button {
            margin-top: 10px;
            padding: 8px 16px;
            background: #219D80;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #1a866d;
        }

        .message {
            margin-top: 10px;
        }
        #updated_list_out_wrapper {
    margin-top: 30px;
    padding: 20px;
    background: #f9f9f9;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
}

.updates-heading {
    font-size: 20px;
    margin-bottom: 20px;
    color: #222;
    font-weight: 600;
    border-bottom: 2px solid #ddd;
    padding-bottom: 8px;
}

.update-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.update-card {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 15px 20px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    transition: box-shadow 0.2s ease;
}

.update-card:hover {
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

.update-message {
    font-size: 15px;
    color: #333;
    line-height: 1.6;
    margin: 0;
}

.update-date {
    display: block;
    margin-top: 10px;
    font-size: 13px;
    color: #777;
    font-style: italic;
}

.no-updates {
    font-size: 14px;
    color: #888;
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
    line-height: 1;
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
    padding:0px;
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
        <div class="container">
            <div class="JM_main_page_wraper">
                <div class="row">
                    <div class="col-md-4">
                        <?php $update="active"; include('user_sidebar.php'); ?>
               
                    </div>
                    <div class="col-md-8">
                        <div class="wrapper_fund_raiser">
                         
                            <div class="d-flex justify-content-between align-items-center">
                              <h2 class="verification_section_title">Update</h2>
                              <?php
                                    $user_id=$_SESSION['user']['id'];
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
                                <!-- <a href="">
                                    <svg width="49" height="49" viewBox="0 0 49 49" fill="none" xmlns="http://www.w3.org/2000/svg">
                                      <path opacity="0.5" d="M36.0628 36.0624C29.4237 42.7015 18.6603 42.7015 12.0212 36.0624C5.38208 29.4233 5.38208 18.6599 12.0212 12.0208C18.6603 5.38172 29.4237 5.38172 36.0628 12.0208C42.7019 18.6599 42.7019 29.4233 36.0628 36.0624Z" fill="white" />
                                      <path d="M23.9878 14.8155C24.4 14.7999 24.789 14.9486 25.0693 15.2289C25.3496 15.5092 25.4983 15.8982 25.4827 16.3104L25.2607 22.089L31.0393 21.867C31.2483 21.8516 31.4551 21.8783 31.6473 21.9456C31.8395 22.013 32.0131 22.1194 32.1578 22.2588C32.3025 22.3981 32.4154 22.5674 32.4897 22.7565C32.5639 22.9457 32.598 23.1508 32.59 23.3597C32.582 23.5686 32.532 23.777 32.4429 23.9724C32.3539 24.1679 32.2277 24.3463 32.0718 24.4972C31.9159 24.6481 31.7336 24.7682 31.5357 24.8505C31.3377 24.9328 31.1283 24.9756 30.9198 24.9762L25.1412 25.1983L24.9192 30.9769C24.8895 31.3802 24.7048 31.7683 24.4041 32.0594C24.1033 32.3505 23.7099 32.5218 23.3069 32.5373C22.9038 32.5528 22.5225 32.4113 22.2432 32.1424C21.964 31.8736 21.8086 31.4986 21.8099 31.0963L22.0319 25.3177L16.2533 25.5398C15.851 25.541 15.476 25.3857 15.2072 25.1064C14.9384 24.8272 14.7968 24.4458 14.8123 24.0428C14.8278 23.6397 14.9991 23.2463 15.2902 22.9456C15.5813 22.6448 15.9694 22.4602 16.3728 22.4305L22.1514 22.2084L22.3734 16.4298C22.3895 16.0176 22.5686 15.616 22.8712 15.3133C23.1739 15.0106 23.5755 14.8316 23.9878 14.8155Z" fill="black" />
                                    </svg>
                                </a> -->
                            </div>
                            <div id="donations_wrapper_if_no">
                                <div class="donations_top_heading_wrapper">
                                    <p><span class="text-success">Share fundraiser-related updates with your community,</span> and make it easy for donors to check in on your progress!</p>
                                    
                                </div>
                              <div id="updated_list_out_wrapper">
                                <h3 class="updates-heading">Recent Updates</h3>
                            
                                <?php
                                $user_id = $_SESSION['user']['id'];
                                $stmt = $conn->prepare("SELECT * FROM fund_raise_application_updates WHERE user_id = ? ORDER BY id DESC");
                                $stmt->bind_param("i", $user_id);
                                $stmt->execute();
                                $result = $stmt->get_result();
                            
                                if ($result->num_rows > 0): ?>
                                    <div class="update-list">
                                        <?php $is_first = 1; ?>
                                        <?php while ($row = $result->fetch_assoc()): ?>
                                            <?php
                                                if($is_first == 1){
                                                    $SQW = $conn->prepare("SELECT * FROM `fund_raise_applications` WHERE `id` = ? ORDER BY `id` DESC");
                                                    $SQW->bind_param('i', $row["application_id"]);
                                                    $SQW->execute();
                                                    $appl = $SQW->get_result();
                                                    $applic = $appl->fetch_assoc();
                                                    echo "<p><b>Fundraiser:</b> $applic[fundraiser_title]</p>";
                                                    $is_first = 0;
                                            ?>
                                                    <div id="">
                                                        <form method="POST">
                                                            <input type="hidden" id="statusUpdateFundraiserID" name="fundraiser_id" value="<?= $row["application_id"] ?>">
                                                            <textarea name="statusUpdate" rows="4" required placeholder="Write status update here..."></textarea>
                                                            <button type="submit" name="submit_update">Submit Update</button>
                                                        </form>
                                                    </div>
                                            <?php
                                                }
                                            ?>
                                            <div class="update-card">
                                                <p class="update-message"><?= nl2br(htmlspecialchars($row['status'])) ?></p>
                                                <span class="update-date">Posted on <?= date('F j, Y', strtotime($row['created_at'])) ?></span>
                                            </div>
                                        <?php endwhile; ?>
                                    </div>
                                <?php else: ?>
                                    <p class="no-updates">No updates posted yet.</p>
                                <?php endif; ?>
                            </div>

                            </div>
                    
                            <script>
                                // document.getElementById("btn_add_update").addEventListener("click", function() {
                                //     var form = document.getElementById("update_form_wrapper");
                                //     form.style.display = form.style.display === "none" ? "block" : "none";
                                // });
                                document.getElementById("btn_add_update").addEventListener("click", function() {
                                    var form = document.getElementById("update_form_wrapper");
                                    // Check the current display state
                                    if (form.style.display === "none" || form.style.display === "") {
                                        form.style.display = "block"; // Show the form
                                    } else {
                                        form.style.display = "none"; // Hide the form
                                    }
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php include('../inc/footer_links.php'); ?>
<?php

    if (isset($_POST['submit_update'])) {
        $message = trim($_POST['update_message']);
        $user_id = $_SESSION['user']['id'];
    
        if (!empty($message)) {
            $stmt = $conn->prepare("INSERT INTO updates (user_id, message) VALUES (?, ?)");
            $stmt->bind_param("is", $user_id, $message);
            $stmt->execute();
            $success = $stmt->affected_rows > 0;
        }
    }

?>

</body>

</html>