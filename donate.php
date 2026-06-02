<?php session_start(); ?>
<?php 
// Include the configuration file  
require_once 'config.php'; 
?>
<html>

<head>

    <?php $admin_page="0"; include('inc/links.php'); ?>
      <script src="https://www.paypal.com/sdk/js?client-id=<?php echo PAYPAL_SANDBOX?PAYPAL_SANDBOX_CLIENT_ID:PAYPAL_PROD_CLIENT_ID; ?>&currency=<?php echo $currency; ?>"></script>
     <?php
    // DB connection
    // include 'db.php'; // Make sure this is included
    
    $page = 'Donate Now';
    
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
    .bg_color_how_it_work {
        background-color: white;
    }

    .donate_page {
        padding: 40px 0px;
        background: #f6d7b050;
    }

    .donate_page_bg {
        border-radius: 40px;
        background: #FFF;
        box-shadow: 0px 5.753px 18.411px -3.452px rgba(0, 0, 0, 0.20);
        padding: 56px 48px 48px 48px;
        width: 655px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        padding: 56px 48xp 48px 48px;
    }

    .donate_page_img {
        border-radius: 8px;
    }

    .Choose_donate {

        color: #252525;
        font-family: var(--font-family);
        font-size: 15.625px;
        font-style: italic;
        font-weight: 400;
        line-height: 24px;
        /* 153.6% */
    }

    .Choose_donate_p {
        color: #252525;
        font-family: var(--font-family);
        font-size: 15.625px;
        font-style: normal;
        font-weight: 700;
        line-height: 24px;
    }


    .only_for_profit {
        color: #252525;
        font-family: var(--third-family);
        font-size: 15.625px;
        font-style: normal;
        font-weight: 400;
        line-height: 24px;
        /* 153.6% */
        text-align: right;
    }


    .donate_price {
        padding: 19.5px 22.89px 20.5px 22.89px;
        border-radius: 12px;
        border: 1px solid #C0BDB8;
        color: #252525;
        text-align: center;
        font-family: var(--font-family);
        font-size: 16px;
        font-style: normal;
        font-weight: 700;
        line-height: 16px;
        min-width: 89px;
    }

    .total_price {
        color: #252525;
        font-family: var(--font-family);
        font-size: 40px;
        font-style: normal;
        font-weight: 700;
        line-height: 60px;
        /* 150% */
    }

    .total_donate_price {
        padding-top: 10px;
        ;
    }

    .total_priceof {
        border-radius: 12px;
        border: 1px solid #C0BDB8;
        /* background: #FFF; */
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
    }

    .usd_total {
        color: #252525;
        text-align: center;
        font-family: var(--font-family);
        font-size: 16.563px;
        font-style: normal;
        font-weight: 700;
        line-height: 21px;
        /* 154.839% */
        text-transform: uppercase;
    }

    .tips_price {
        padding-top: 16px;
    }

    .tips_price1 {
        color: #252525;
        font-family: var(--font-family);
        font-size: 15.5px;
        font-style: normal;
        font-weight: 700;
        line-height: 24px;
    }

    .tips_price2 {
        color: #6F6F6F;
        font-family: var(--font-family);
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: 21px;
        /* 150% */
    }

    .enter_custom_tips {
        color: #252525;
        text-align: center;


        font-family: var(--third-family);
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: 21px;
        text-decoration-line: underline;
        text-align: left;

    }

    .payment_method_para {
        color: #252525;
        font-family: var(--third-family);
        font-size: 15.625px;
        font-style: normal;
        font-weight: 700;
        line-height: 24px;
        border-top: 1px solid #F4F2EC;
        padding-top: 36px;
    }

    .payment_method {
        /* border-top: 1px solid #F4F2EC; */
        padding-top: 10px;

    }

    .payment_method12 {

        padding: 10px;
        flex-direction: column;
        align-items: flex-start;
        align-self: stretch;
        border: 1px solid #E5E1D7;
        border-radius: 10px;
        height: 40px;
        
    }

    .payment_names {
        color: #252525;
        font-family: var(--font-family);
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: 24px;
        /* 150% */
    }

    .payment_form .form-check {
        border-bottom: 1px solid #ccc;
        padding: 10px 37px 16px 40px;
        width: 100%;
        display: flex;
        align-items: center;
    }

    .form-check-input {
        margin-right: 15px;
        /* Space between radio button and label */
    }

    .form-check-label i {
        margin-right: 10px;
        /* Space between icon and text */
    }

    .form-check-label span {
        margin-left: 5px;
        /* Optional: Space between text and icon */
    }

    .payment_form .form-check:last-child {
        border-bottom: none;
    }

    .payment_paypal {
        border-bottom: 1px solid #E5E1D7;
     
    }

    .form-check-input:checked {
        background-color: #008044;
        border-color: #008044;
    }

    .dont_display {
        color: #252525;
        font-family: var(--font-family);
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: 24px;
        /* 150% */
        padding-top: 32px;
        padding-bottom: 32px;
        border-bottom: 1px solid #E5E1D7;
        display: flex
;
    align-items: center;
    flex-direction: row-reverse;
    justify-content: flex-end;
    }

    .Your_total_donation {
        padding-top: 24px;
    }

    .Your_donation {
        color: #252525;
        font-family: var(--font-family);
        font-size: 15.375px;
        font-style: normal;
        font-weight: 700;
        line-height: 24px;
        /* 156.098% */
    }

    .Your_donation_para1 {
        color: #6F6F6F;
        font-family: var(--font-family);
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: 24px;
        /* 150% */
    }

    .your_donate_form {
        border-radius: 12px;

        display: flex;
        justify-content: space-between;
        align-items: center;

    }

    .Your_donation_para2 {
        color: #6F6F6F;
        font-family: var(--font-family);
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: 24px;
        /* 150% */
    }

    .GoFundMe_tip {
        color: #252525;
        font-family: var(--font-family);
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: 24px;
        /* 150% */
    }

    .GoFundMe_tip_price {
        color: #252525;
        text-align: right;

        font-family: var(--third-family);
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: 24px;
        /* 150% */
    }

    .Your_donation_price {
        color: #6F6F6F;
        text-align: right;

        font-family: var(--third-family);
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: 24px;
        /* 150% */
    }

    .for_border {
        border-bottom: 1px solid #E5E1D7;
        margin-bottom: 17px;
    }

    .payment_btn {
        display: flex;
        justify-content: center;
        background: #FFC439;
        border-radius: 4px;
        padding: 13px 22.36px 13px 22.36px;
        margin-top: 32px;
        margin-bottom: 32px;
        color:#333;
        font-size:20px;
        font-weight: bold;
        text-decoration: none;
    }

    .last_para1 {
        color: #6F6F6F;
        font-family: var(--font-family);
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: 21px;
        /* 150% */
    }
.last_para2{
    color:  #6F6F6F;
    font-family: var(--font-family);
font-size:  14px;
font-style: normal;
font-weight: 400;
line-height: 21px; /* 150% */
margin-top: -11px;
}
    .Terms_of_Service {
        color: #000;
        font-family: var(--font-family);
        font-size: 14px;
        font-style: normal;
        font-weight: 700;
        line-height: 21px;
        text-decoration-line: underline;
    }

    .protects_your_donation {
        color: #252525;


        font-family: Arial;
        font-size: 15.375px;
        font-style: normal;
        font-weight: 700;
        line-height: 24px;
        /* 156.098% */
    }

    .last_para3 {
        color: #6F6F6F;


        font-family: var(--third-family);
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: 21px;
        /* 150% */
        padding-left: 42px;
    }

    .last_para4 {
        color: #252525;
        font-family: var(--third-family);
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: 21px;
        /* 150% */
        text-decoration-line: underline;
        padding-left: 42px;
        margin-top: -17px;

    }
.donate_price:hover {
    background: #7b787814;
}
span.suggeted {
    color: #252525;
    text-align: center;
    font-family: var(  --third-family);
    font-size: 9.531px;
    font-style: normal;
    font-weight: 700;
    line-height: 10px;
    border-radius: 9999px;
    background: #FCF2E6;
    text-transform: uppercase;
    position: absolute;
    padding: 3px;
    bottom: 0px;
    left: 5px;
}
.suggested_icon {
            color: red; 
        }
    @media(max-width:600px) {
        .donate_page_bg {

            width: 100%;
            padding: 20px;
        }

        .total_price {
            font-size: 25px;
        }
        .donate_price {
            min-width:40px;
            margin-bottom:5px;
            padding:8px;
           
        }
        .dont_display {
            flex-direction: row-reverse;
        }
        .last_para2{
   
margin-top: -6px;
}
.suggeted{
    display: none;
}
    }
</style>

<body>
    <?php include('inc/header.php'); ?>
    <?php
    $Q="SELECT * FROM `fund_raise_applications` where `id`='".$_GET['id']."'";
    $rs=mysqli_query($conn,$Q);
    $rows=mysqli_fetch_assoc($rs);
    // print_r($rows);
    ?>
    <section class="donate_page" style="position:relative;">
        <div class="container-xl donate_page_bg">
            <div class="row ">
                <div class="col-xxl-3">
           <?php
                            if($rows['cover_photo']){
                                ?>
                                    <div class="carousel-item active">
                                          <img src="<?php echo $rows['cover_photo']; ?>" class="d-block donate_page_img " alt="...">
                                    </div>
                                <?php
                            }else{
                                    ?>
                                    <div class="carousel-item active">
                                          <img src="./assets/images/dummy_girl.png" class="d-block donate_page_img " alt="...">
                                    </div>
                                <?php
                            }
                            
                            ?>
                  
                </div>

                <div class="col-xxl-9 d-flex align-items-center ">
                    <div class="donationpara">
                        <p class="Choose_donate">Choose your donation amount for</p>
                        <p class="Choose_donate_p"><?php echo  $rows['fundraiser_title']; ?></p>
                    </div>
                </div>
                <style>
                    .note_cutom_JM___{
                        position: absolute;
                        top:0px;
                        left:0px;
                        width:100%;
                        height: 100%;
                        backdrop-filter: blur(5px);
                        background: rgba(255,255,255,0.6);
                        z-index: 9;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: red;
                   
                    }
                </style>
                <div class="container-xl " >
                    <div class="row ">
                        <div class="col-xxl-12 pt-3" >
                            <?php
                            
                            if($rows['status']=='6'){
                                ?>
                                
                                    <div class="note_cutom_JM___">
                                       <span>Fundraiser has been completed and is not available for donation.  <a href="fundraiser.php" >View More Fundraisers</a></span> 
                                       
                                        </div>
                                <?php
                            }else{
                            
                                            $Q_pay="SELECT SUM(`donated_amount`) as `total_donation` FROM `donations` WHERE `fundraiser_id`='".$_GET['id']."'";
                                            $pay_run=mysqli_query($conn,$Q_pay);
                                            $row_pay=mysqli_fetch_assoc($pay_run);
                                                $row_pay['total_donation'];
                                                $prograss=0;
                                                $remaining=$rows['target_amount'];
                                                if($row_pay['total_donation']>=$rows['target_amount']){
                                                    $prograss=100;
                                                }else{
                                                  $remaining = ($rows['target_amount']-$row_pay['total_donation']);
                                                  $prograss = floor((($row_pay['total_donation']/$rows['target_amount'])*100));
                                                }
                                            
                                if($prograss==100){
                                    ?>
                                        <div class="note_cutom_JM___">
                                            <span>Fundraiser has been completed and is not available for donation.  <a href="fundraiser.php" >View More Fundraisers</a></span> 
                                        </div>
                                    <?php
                                }
                            }
                            ?>
                        

                            <form id="donation-form">
                                <input type="radio" id="dollar_price1" hidden name="dollar_price" value="5" checked>
                                <label for="dollar_price1" class="donate_price">$5 </label>
                                <input type="radio" id="dollar_price2" hidden name="dollar_price" value="10">
                                <label for="dollar_price2" class="donate_price"  >$10 </label>
                                <input type="radio" id="dollar_price3" hidden name="dollar_price" value="25">
                                <label for="dollar_price3" class="donate_price">$25</label>
                                <input type="radio" id="dollar_price4" hidden name="dollar_price" value="50">
                                <label for="dollar_price4" class="donate_price">$50</label>
                                <input type="radio" id="dollar_price5" hidden name="dollar_price" value="100">
                                <label for="dollar_price5" class="donate_price" style="position:relative;">$100 <span class="suggeted"><i class="fa-solid fa-heart suggested_icon"></i>Suggested</span></label>
                                <input type="radio" id="dollar_price6" hidden name="dollar_price" value="500">
                                <label for="dollar_price6" class="donate_price">$500</label>
                    

                      

                        </div>
                    </div>
                </div>


                <!-- total_price -->
                <div class="container-xl">
                    <div class="row ">
                        <div class="col-xxl-12">
                            <div class="total_donate_price">

                                <div class="total_priceof ">

                                    <div class="usd_total">$</div>

                                    <div>
                                        <label for="Show_donation_price_field" id="Show_donation_price" class="total_price">5.00</label>
                                        <input type="text" id="Show_donation_price_field" hidden name="total_price" value="5">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="container-xl">
                    <div class="row ">
                        <div class="col-xxl-12">
                            <div class="tips_price">
                                <p class="tips_price1">Tip EverGrace services</p>
                                <p class="tips_price2">EverGrace has a 0% platform fee for organizers and relies primarily on the generosity of donors like you to operate our service.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container-xl">
                    <div class="row ">
                        <div class="col-xxl-12">
                            <div class="total_donate_price">
                                <div class="col-xxl-12">
                                    <!--<p class="enter_custom_tips" id="enter_custom_tip">Enter custom tip</p>-->
                                </div>
                                <div class="total_priceof ">

                                    <div class="usd_total">$</div>

                                    <div>
                                        <label for="tip_ammount_field" class="total_price d-none" id="tip_ammount_label">5.00</label>
                                        <input type="number" id="tip_ammount_field"  class="total_price" name="tips_price" step="0.001" min="0" value="0.00" style="text-align:right;border:none;width:200px">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <style>
                    #name_for_payment:focus, #tip_ammount_field:focus{
                        border: none !important;
                          box-shadow: none !important;
                          outline: none !important;
                    }
                    input[name="dollar_price"]:checked + label{
                        border-color: #1FB624;
                    }
                    .payment_error_modal{
                        display: flex;
                        flex-direction: column;
                        align-items:center;
                        justify-content: center;
                        gap:20px;
                    }
                        .payment_error_modal i{
                            color:red;
                            font-size:80px;
                        }
                </style>
                <div class="container-xl">
                    <div class="row ">
                        <div class="col-xxl-12">
                            <div class="payment_method">
                                <p class="payment_method_para">Payment</p>
                            </div> 
                       
                            <div class="col-xxl-12 payment_method12 p-0" style="height:auto;">
                                <div class="payment_form p-3" id="payment-method-form">

                                        <div class="form-check payment_paypal d-flex align-items-center">
                                            <input class="form-check-input  m-0" type="radio" name="paymentMethod" checked id="paypal" value="paypal">
                                            <label class="form-check-label d-flex align-items-center" for="paypal">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M19.6384 12.4517H23.9051C26.1951 12.4517 27.0584 13.5933 26.9251 15.2733C26.7051 18.0417 25.0051 19.5733 22.7484 19.5733H21.6101C21.3018 19.5733 21.0934 19.7733 21.0101 20.3217L20.5201 23.495C20.4884 23.7017 20.3784 23.8217 20.2134 23.8367H17.5384C17.2851 23.8367 17.1968 23.6467 17.2618 23.2367L18.8951 13.0533C18.9618 12.6467 19.1884 12.4517 19.6384 12.4517Z" fill="#009DE2" />
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M16.9713 8.94844H21.2413C22.4446 8.94844 23.8713 8.98678 24.8246 9.81511C25.463 10.3684 25.798 11.2501 25.7196 12.1968C25.458 15.4068 23.508 17.2051 20.8913 17.2051H18.7863C18.4263 17.2051 18.1896 17.4384 18.088 18.0718L17.5013 21.7534C17.463 21.9918 17.358 22.1318 17.1646 22.1501H14.5346C14.243 22.1501 14.138 21.9301 14.2146 21.4534L16.1096 9.64678C16.1846 9.17344 16.448 8.94844 16.9713 8.94844Z" fill="#113984" />
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M18.1504 17.7L18.8954 13.055C18.9621 12.6467 19.1887 12.4517 19.6387 12.4517H23.9054C24.6121 12.4517 25.1821 12.56 25.6304 12.76C25.2004 15.6167 23.3237 17.205 20.8654 17.205H18.7587C18.4821 17.205 18.2754 17.345 18.1504 17.7017V17.7Z" fill="#172C70" />
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M9.8796 25.1885H11.5963C12.1713 25.1885 12.6046 25.3385 12.8479 25.6268C13.0713 25.8868 13.1446 26.2601 13.0679 26.7351C12.8963 27.8185 12.2446 28.3685 11.1129 28.3685H10.5696C10.4529 28.3685 10.3529 28.4518 10.3329 28.5685L10.1463 29.7568C10.1375 29.8132 10.1088 29.8646 10.0654 29.9016C10.0219 29.9386 9.96666 29.9588 9.9096 29.9585H9.0896C9.06895 29.9585 9.04854 29.954 9.02977 29.9454C9.01101 29.9368 8.99433 29.9242 8.98087 29.9085C8.96742 29.8928 8.95751 29.8745 8.95183 29.8546C8.94614 29.8347 8.94481 29.8139 8.94794 29.7935L9.64294 25.3885C9.65207 25.3324 9.68094 25.2814 9.72433 25.2448C9.76773 25.2081 9.82279 25.1881 9.8796 25.1885ZM10.7746 27.4135C11.2296 27.4135 11.7013 27.4135 11.7946 26.7968C11.8279 26.5801 11.8013 26.4235 11.7113 26.3185C11.5613 26.1401 11.2679 26.1401 10.9579 26.1401H10.8379C10.804 26.1405 10.7712 26.153 10.7456 26.1753C10.72 26.1976 10.7031 26.2282 10.6979 26.2618L10.5146 27.4118L10.7746 27.4135ZM15.9079 26.7768H16.7313C16.8179 26.7768 16.8863 26.8551 16.8713 26.9435L16.4263 29.7568C16.4175 29.8129 16.3891 29.864 16.346 29.901C16.3029 29.938 16.248 29.9584 16.1913 29.9585H15.4496C15.4289 29.9583 15.4085 29.9536 15.3898 29.9448C15.3711 29.9359 15.3546 29.9232 15.3413 29.9073C15.328 29.8915 15.3183 29.873 15.3128 29.853C15.3073 29.8331 15.3062 29.8122 15.3096 29.7918L15.3463 29.5635C15.3463 29.5635 14.9396 30.0351 14.2079 30.0351C13.7813 30.0351 13.4229 29.9118 13.1713 29.6168C12.8979 29.2951 12.7879 28.8335 12.8646 28.3535C13.0163 27.3868 13.7929 26.7001 14.7013 26.7001C15.0979 26.7001 15.4946 26.7851 15.6729 27.0435L15.7296 27.1268L15.7663 26.8968C15.7718 26.8633 15.7891 26.8328 15.815 26.8108C15.841 26.7888 15.8739 26.7768 15.9079 26.7768ZM14.6579 29.1635C14.8818 29.1682 15.0997 29.0908 15.2704 28.9458C15.4411 28.8009 15.5529 28.5985 15.5846 28.3768C15.6049 28.2755 15.6029 28.171 15.5787 28.0706C15.5545 27.9701 15.5088 27.8761 15.4446 27.7951C15.3754 27.7198 15.2903 27.6606 15.1955 27.622C15.1007 27.5834 14.9985 27.5663 14.8963 27.5718C14.6727 27.5692 14.4558 27.6482 14.2862 27.7939C14.1165 27.9396 14.0058 28.1421 13.9746 28.3635C13.9529 28.4633 13.9533 28.5666 13.9757 28.6662C13.9982 28.7658 14.0422 28.8593 14.1046 28.9401C14.2263 29.0868 14.4179 29.1635 14.6563 29.1635H14.6579Z" fill="#283B82" />
                                                    <path d="M21.1115 26.7769H20.2849C20.2458 26.7769 20.2072 26.7864 20.1727 26.8047C20.1381 26.823 20.1085 26.8495 20.0865 26.8819L18.9465 28.5602L18.4632 26.9469C18.4483 26.8979 18.418 26.8549 18.377 26.8243C18.3359 26.7938 18.2861 26.7771 18.2349 26.7769H17.4232C17.3232 26.7769 17.2565 26.8735 17.2865 26.9669L18.1965 29.6369L17.3415 30.8452C17.2749 30.9402 17.3415 31.0719 17.4582 31.0719H18.2832C18.3218 31.0721 18.3598 31.063 18.3941 31.0452C18.4283 31.0275 18.4578 31.0018 18.4799 30.9702L21.2299 27.0019C21.2448 26.9803 21.2535 26.9551 21.2551 26.9289C21.2567 26.9028 21.2511 26.8767 21.2389 26.8535C21.2267 26.8303 21.2084 26.8109 21.1859 26.7974C21.1635 26.7838 21.1377 26.7768 21.1115 26.7769Z" fill="#283B82" />
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M22.1299 25.1885H23.8466C24.4216 25.1885 24.8549 25.3385 25.0999 25.6268C25.3216 25.8868 25.3949 26.2601 25.3182 26.7351C25.1466 27.8185 24.4949 28.3685 23.3632 28.3685H22.8199C22.7032 28.3685 22.6032 28.4518 22.5832 28.5685L22.3866 29.8185C22.3802 29.8576 22.3601 29.8932 22.3299 29.9189C22.2996 29.9446 22.2612 29.9586 22.2216 29.9585H21.3416C21.3209 29.9585 21.3005 29.954 21.2817 29.9454C21.263 29.9368 21.2463 29.9242 21.2328 29.9085C21.2194 29.8928 21.2095 29.8745 21.2038 29.8546C21.1981 29.8347 21.1968 29.8139 21.1999 29.7935L21.8949 25.3885C21.904 25.3327 21.9326 25.2819 21.9757 25.2453C22.0187 25.2087 22.0734 25.1885 22.1299 25.1885ZM23.0249 27.4135C23.4816 27.4135 23.9516 27.4135 24.0466 26.7968C24.0799 26.5801 24.0532 26.4235 23.9632 26.3185C23.8116 26.1401 23.5182 26.1401 23.2082 26.1401H23.0899C23.0556 26.1401 23.0225 26.1524 22.9965 26.1747C22.9705 26.1971 22.9534 26.2279 22.9482 26.2618L22.7666 27.4118L23.0249 27.4135ZM28.1582 26.7768H28.9816C29.0699 26.7768 29.1366 26.8551 29.1232 26.9435L28.6782 29.7568C28.6695 29.8129 28.641 29.864 28.5979 29.901C28.5549 29.938 28.5 29.9584 28.4432 29.9585H27.7016C27.6807 29.9585 27.6602 29.954 27.6413 29.9453C27.6224 29.9366 27.6056 29.9238 27.5921 29.908C27.5786 29.8921 27.5687 29.8735 27.5632 29.8534C27.5576 29.8334 27.5565 29.8123 27.5599 29.7918L27.5966 29.5635C27.5966 29.5635 27.1916 30.0351 26.4582 30.0351C26.0316 30.0351 25.6749 29.9118 25.4232 29.6168C25.1499 29.2951 25.0382 28.8335 25.1166 28.3535C25.2666 27.3868 26.0432 26.7001 26.9532 26.7001C27.3482 26.7001 27.7466 26.7851 27.9232 27.0435L27.9816 27.1268L28.0182 26.8968C28.0237 26.8635 28.0408 26.8333 28.0664 26.8113C28.092 26.7894 28.1245 26.7771 28.1582 26.7768ZM26.9066 29.1635C27.1307 29.1686 27.349 29.0914 27.5201 28.9464C27.6911 28.8014 27.8031 28.5988 27.8349 28.3768C27.8554 28.2755 27.8535 28.171 27.8293 28.0705C27.8051 27.97 27.7592 27.876 27.6949 27.7951C27.6256 27.7197 27.5406 27.6606 27.4458 27.622C27.351 27.5834 27.2488 27.5662 27.1466 27.5718C26.9231 27.5696 26.7064 27.6486 26.5368 27.7943C26.3673 27.9399 26.2564 28.1422 26.2249 28.3635C26.2032 28.4633 26.2036 28.5666 26.226 28.6662C26.2485 28.7658 26.2925 28.8593 26.3549 28.9401C26.4766 29.0868 26.6682 29.1635 26.9066 29.1635Z" fill="#469BDB" />
                                                    <path d="M29.9495 25.3082L29.2462 29.7932C29.2312 29.8799 29.2995 29.9599 29.3862 29.9599H30.0945C30.2129 29.9599 30.3129 29.8732 30.3312 29.7565L31.0262 25.3532C31.0296 25.3326 31.0285 25.3116 31.0229 25.2916C31.0174 25.2715 31.0075 25.2529 30.994 25.237C30.9805 25.2212 30.9637 25.2084 30.9448 25.1997C30.9259 25.191 30.9054 25.1865 30.8845 25.1865H30.0912C30.0572 25.1869 30.0245 25.1994 29.9989 25.2217C29.9732 25.2439 29.9563 25.2746 29.9512 25.3082" fill="#469BDB" />
                                                </svg><span class="payment_names">Paypal</span>
                                            </label>
                                        </div>

                                        <!--<div class="form-check">-->
                                        <!--    <input class="form-check-input" type="radio" name="paymentMethod" id="credit-card" value="credit-card">-->
                                        <!--    <label class="form-check-label d-flex align-items-center" for="credit-card">-->
                                        <!--        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">-->
                                        <!--            <path d="M29.342 8.94824C30.1586 10.2749 30.5253 11.6416 30.5253 13.3682C30.5253 18.8749 25.752 26.0299 21.8753 31.0516H13.0253L9.47363 10.1549L17.2236 9.42991L19.1003 24.3016C20.8536 21.4882 23.017 17.0682 23.017 14.0549C23.017 12.4049 22.732 11.2816 22.2836 10.3549L29.3403 8.94991L29.342 8.94824Z" fill="#008CFF" />-->
                                        <!--        </svg> <span class="payment_names">Venmo</span>-->
                                        <!--    </label>-->
                                        <!--</div>-->

                                        <!--<div class="form-check">-->
                                        <!--    <input class="form-check-input" type="radio" name="paymentMethod" id="Google-Pay" value="Google-Pay">-->
                                        <!--    <label class="form-check-label d-flex align-items-center" for="Google-Pay">-->
                                        <!--        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">-->
                                        <!--            <mask id="mask0_1652_5042" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="4" y="10" width="32" height="21">-->
                                        <!--                <path d="M4.20996 10H35.7883V30.21H4.20996V10Z" fill="white" />-->
                                        <!--            </mask>-->
                                        <!--            <g mask="url(#mask0_1652_5042)">-->
                                        <!--                <path fill-rule="evenodd" clip-rule="evenodd" d="M32.9469 10.0068H6.71358L6.44025 10.0118C6.24358 10.0168 6.04358 10.0285 5.84691 10.0652C5.45045 10.1273 5.0839 10.3135 4.79998 10.5971C4.51607 10.8807 4.32943 11.2471 4.26691 11.6435C4.23522 11.8397 4.2185 12.0381 4.21691 12.2368C4.2143 12.3274 4.21264 12.4179 4.21191 12.5085V27.7002C4.21191 27.7902 4.21191 27.8818 4.21525 27.9718C4.22025 28.1702 4.23191 28.3702 4.26858 28.5652C4.31533 28.8614 4.43192 29.1423 4.6087 29.3846C4.78549 29.6269 5.01739 29.8236 5.28525 29.9585C5.46358 30.0502 5.64858 30.1085 5.84691 30.1435C6.04358 30.1785 6.24358 30.1902 6.44025 30.1968C6.63909 30.2023 6.83803 30.2034 7.03691 30.2002H33.2702L33.5419 30.1968C33.7419 30.1902 33.9419 30.1802 34.1369 30.1435C34.5339 30.082 34.9011 29.8958 35.1851 29.6117C35.4692 29.3276 35.6555 28.9605 35.7169 28.5635C35.7502 28.3702 35.7619 28.1702 35.7669 27.9718C35.7702 27.8818 35.7719 27.7902 35.7719 27.7002V12.5085L35.7686 12.2368C35.7659 12.038 35.7481 11.8396 35.7152 11.6435C35.6515 11.2476 35.4645 10.8819 35.1808 10.5985C34.8971 10.3151 34.5312 10.1285 34.1352 10.0652C33.9391 10.0325 33.7407 10.0147 33.5419 10.0118C33.4514 10.0099 33.3608 10.0088 33.2702 10.0085L32.9469 10.0068Z" fill="#3C4043" />-->
                                        <!--                <path fill-rule="evenodd" clip-rule="evenodd" d="M32.9464 10.6802H33.2631C33.3514 10.6802 33.4364 10.6818 33.5248 10.6852C33.6748 10.6885 33.8514 10.6968 34.0164 10.7268C34.2104 10.7549 34.3948 10.8294 34.5538 10.944C34.7129 11.0586 34.8418 11.21 34.9298 11.3852C34.9898 11.5043 35.0314 11.6319 35.0531 11.7635C35.0814 11.9252 35.0898 12.1035 35.0931 12.2552C35.0964 12.3402 35.0981 12.4268 35.0981 12.5135V27.6968C35.0981 27.7818 35.0964 27.8685 35.0931 27.9535C35.0898 28.1052 35.0814 28.2818 35.0514 28.4468C35.0133 28.7073 34.8922 28.9486 34.706 29.1348C34.5199 29.3209 34.2786 29.4421 34.0181 29.4802C33.8498 29.5118 33.6664 29.5202 33.5264 29.5235C33.4392 29.5255 33.352 29.5267 33.2648 29.5268H6.71643C6.62977 29.5268 6.5431 29.5268 6.4581 29.5235C6.29343 29.5214 6.12912 29.5075 5.96643 29.4818C5.83416 29.4597 5.70602 29.4175 5.58643 29.3568C5.3563 29.2405 5.16942 29.0536 5.0531 28.8235C4.99306 28.7044 4.95147 28.5768 4.92977 28.4452C4.90385 28.2825 4.88992 28.1182 4.8881 27.9535C4.88612 27.8674 4.88501 27.7813 4.88477 27.6952V12.5135C4.88477 12.4268 4.88477 12.3402 4.8881 12.2552C4.89143 12.1052 4.89977 11.9268 4.92977 11.7618C4.95806 11.5681 5.03268 11.3841 5.14729 11.2254C5.2619 11.0667 5.41311 10.938 5.5881 10.8502C5.70726 10.7902 5.83482 10.7486 5.96643 10.7268C6.13143 10.6968 6.3081 10.6885 6.4581 10.6852C6.5442 10.6831 6.63031 10.682 6.71643 10.6818L32.9464 10.6802Z" fill="#FFFFFE" />-->
                                        <!--                <path d="M19.4068 20.5703V23.4486H18.5068V16.3436H20.8918C21.4668 16.3336 22.0252 16.5536 22.4335 16.9603C22.6374 17.1538 22.7998 17.3868 22.9107 17.6451C23.0217 17.9034 23.0789 18.1816 23.0789 18.4628C23.0789 18.7439 23.0217 19.0221 22.9107 19.2804C22.7998 19.5387 22.6374 19.7717 22.4335 19.9653C22.0152 20.3653 21.5002 20.5703 20.8918 20.5703H19.4068ZM19.4068 17.2169V19.6986H20.9152C21.0806 19.7036 21.2453 19.6734 21.3981 19.6099C21.551 19.5464 21.6886 19.451 21.8018 19.3303C22.0277 19.091 22.1513 18.773 22.1463 18.444C22.1413 18.115 22.0082 17.8009 21.7752 17.5686C21.5463 17.3422 21.2371 17.2158 20.9152 17.2169H19.4068ZM25.1535 18.4286C25.8185 18.4286 26.3435 18.6103 26.7285 18.9669C27.1135 19.3236 27.3035 19.8219 27.3035 20.4503V23.4486H26.4435V22.7736H26.4052C26.0302 23.3303 25.5385 23.6069 24.9185 23.6069C24.3935 23.6069 23.9468 23.4486 23.5952 23.1319C23.4237 22.9856 23.2871 22.8028 23.1954 22.5969C23.1037 22.391 23.0592 22.1672 23.0652 21.9419C23.0652 21.4369 23.2552 21.0419 23.6285 20.7403C24.0035 20.4403 24.5052 20.2919 25.1318 20.2919C25.6668 20.2919 26.1035 20.3953 26.4485 20.5869V20.3769C26.4489 20.2235 26.4164 20.0718 26.3531 19.9321C26.2899 19.7924 26.1974 19.6678 26.0818 19.5669C25.844 19.3526 25.5353 19.2339 25.2152 19.2336C24.7118 19.2336 24.3152 19.4486 24.0252 19.8786L23.2318 19.3753C23.6568 18.7469 24.2985 18.4286 25.1535 18.4286ZM23.9918 21.9586C23.9918 22.1969 24.1035 22.4169 24.2885 22.5536C24.4885 22.7119 24.7352 22.7969 24.9868 22.7919C25.175 22.7916 25.3611 22.7539 25.5345 22.6809C25.7079 22.6079 25.8651 22.5012 25.9968 22.3669C26.1376 22.2405 26.2501 22.0857 26.3271 21.9129C26.4041 21.74 26.4437 21.5528 26.4435 21.3636C26.1652 21.1369 25.7735 21.0236 25.2702 21.0303C24.9441 21.0198 24.6231 21.1132 24.3535 21.2969C24.2432 21.3687 24.1524 21.4667 24.0892 21.5821C24.0261 21.6976 23.9926 21.827 23.9918 21.9586Z" fill="#3C4043" />-->
                                        <!--                <path fill-rule="evenodd" clip-rule="evenodd" d="M32.2417 18.5869L29.2367 25.5852H28.3084L29.4251 23.1369L27.4551 18.5869H28.4317L29.8567 22.0769H29.8734L31.2634 18.5869H32.2417Z" fill="#3C4043" />-->
                                        <!--                <path fill-rule="evenodd" clip-rule="evenodd" d="M15.7704 19.9485C15.7704 19.6701 15.7488 19.3918 15.7038 19.1201H11.9121V20.6901H14.0838C14.04 20.9402 13.9463 21.1788 13.8083 21.3919C13.6703 21.6049 13.4908 21.788 13.2804 21.9301V22.9501H14.5754C15.3354 22.2418 15.7704 21.1934 15.7704 19.9485Z" fill="#4285F4" />-->
                                        <!--                <path fill-rule="evenodd" clip-rule="evenodd" d="M11.9103 23.937C12.9936 23.937 13.9103 23.5737 14.5753 22.9503L13.2786 21.9303C12.8735 22.1969 12.3968 22.3335 11.912 22.322C10.862 22.322 9.97365 21.602 9.65531 20.6387H8.32031V21.6937C8.65005 22.3651 9.16095 22.931 9.79532 23.3274C10.4297 23.7238 11.1623 23.935 11.9103 23.937Z" fill="#34A853" />-->
                                        <!--                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.65554 20.6387C9.48888 20.1354 9.48888 19.5854 9.65554 19.0754V18.0254H8.32054C8.03653 18.5939 7.88867 19.2207 7.88867 19.8562C7.88867 20.4917 8.03653 21.1185 8.32054 21.6871L9.65388 20.6387H9.65554Z" fill="#FBBC04" />-->
                                        <!--                <path fill-rule="evenodd" clip-rule="evenodd" d="M11.9103 17.392C12.487 17.3804 13.0386 17.602 13.452 18.0037L14.602 16.837C13.8767 16.1472 12.9112 15.767 11.9103 15.777C11.1617 15.7803 10.4289 15.9927 9.79453 16.3902C9.16019 16.7878 8.64958 17.3547 8.32031 18.027L9.65365 19.0804C9.97365 18.112 10.8603 17.392 11.9103 17.392Z" fill="#EA4335" />-->
                                        <!--            </g>-->
                                        <!--        </svg> <span class="payment_names">Google Pay</span>-->
                                        <!--    </label>-->

                                        <!--</div>-->
                                        <div class="form-check  d-flex align-items-center">
                                            <input class="form-check-input  m-0" type="radio" name="paymentMethod" id="Credit-or-debit" value="stripe">
                                            <label class="form-check-label d-flex align-items-center" for="Credit-or-debit">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                                                    <path d="M28.888 11.3882H11.1114C10.7099 11.388 10.3123 11.4669 9.94136 11.6204C9.57041 11.7739 9.23336 11.9991 8.94948 12.283C8.66559 12.5669 8.44045 12.9039 8.28692 13.2749C8.13338 13.6458 8.05447 14.0434 8.05469 14.4448V25.5565C8.05513 26.3669 8.37737 27.144 8.95055 27.7168C9.52374 28.2897 10.301 28.6115 11.1114 28.6115H28.888C29.2895 28.6117 29.6871 28.5328 30.058 28.3793C30.429 28.2258 30.766 28.0006 31.0499 27.7167C31.3338 27.4328 31.5589 27.0958 31.7125 26.7248C31.866 26.3539 31.9449 25.9563 31.9447 25.5548V14.4465C31.9447 14.0452 31.8656 13.6478 31.712 13.277C31.5583 12.9063 31.3332 12.5694 31.0493 12.2857C30.7655 12.002 30.4285 11.777 30.0576 11.6236C29.6868 11.4702 29.2894 11.3913 28.888 11.3915V11.3882ZM11.1114 13.0549H28.888C29.0706 13.0546 29.2515 13.0904 29.4202 13.1602C29.589 13.23 29.7423 13.3324 29.8714 13.4615C30.0005 13.5906 30.1029 13.7439 30.1727 13.9127C30.2424 14.0814 30.2782 14.2623 30.278 14.4448V15.2782H9.72135V14.4448C9.72135 14.2624 9.75732 14.0817 9.82719 13.9132C9.89707 13.7446 9.99948 13.5915 10.1286 13.4626C10.2577 13.3336 10.4109 13.2314 10.5796 13.1617C10.7482 13.092 10.9289 13.0546 11.1114 13.0549ZM30.278 18.6115H9.72135V16.9448H30.278V18.6115ZM28.888 26.9448H11.1114C10.7427 26.9448 10.3892 26.7984 10.1285 26.5377C9.8678 26.2771 9.72135 25.9235 9.72135 25.5548V20.2782H30.278V25.5565C30.278 25.739 30.2421 25.9196 30.1722 26.0882C30.1023 26.2567 29.9999 26.4099 29.8708 26.5388C29.7417 26.6677 29.5885 26.77 29.4198 26.8396C29.2512 26.9093 29.0705 26.9451 28.888 26.9448Z" fill="#333333" />
                                                </svg> <span class="payment_names">Stripe / Credit or debit</span>
                                            </label>
                                        </div>
                                    </div>
                           
                            </div>
                                 <div class="col-12 payment_method12  mb-3 mt-3 " id="stripe_name">
                                <input type="text" class="border-0 w-100" name="Name" id="name_for_payment" placeholder="Full Name" required="">
                            </div>
                                 <div class="payment_method12 mt-3" id="card-element">
                                    
                                </div>
                        </div>
                    </div>
                </div>
                <div class="container-xl">
                    <div class="row ">
                        <div class="col-xxl-12">
                            <div>


                                <div class="form-check  dont_display">
                                    <label class="form-check-label " for="dont_display">
                                        Don't display my name publicly on the fundraiser. </label>
                                    <input class="form-check-input" type="checkbox" value="No" id="dont_display">

                                </div>


                            </div>
                        </div>
                    </div>
                </div>

                <div class="container-xl">
                    <div class="row ">
                        <div class="col-xxl-12">
                            <div class="Your_total_donation">
                                <p class="Your_donation">Your donation</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container-xl">
                    <div class="row ">
                        <div class="col-xxl-12">
                            <div class="your_donate_form " id="donation-summary">

                                <p class="Your_donation_para2">Your donation</p>

                                <div>
                                    <label  class="Your_donation_price  " id="total_donation_price">$5.00</label>
                                    <input type="text"  hidden name="Show_donation_price_field" value="price">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="container-xl">
                    <div class="row ">
                        <div class="col-xxl-12 for_border">
                            <div class="your_donate_form  ">

                                <p class="Your_donation_para2 ">EverGrace tip</p>

                                <div>
                                    <label for="donation_price" class="Your_donation_price  " id="evergracetip_html">$0.00</label>
                                    <input type="number" id="evergracetip_field" hidden name="donation_price"  value="0">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="container-xl">
                    <div class="row ">
                        <div class="col-xxl-12 ">
                            <div class="your_donate_form  ">

                                <p class="GoFundMe_tip">Total due today</p>

                                <div>
                                    <label for="donation_price" class="GoFundMe_tip_price" id="overall_donation_price">$5.00</label>
                                    <input type="text" id="overall_donation_price_field" hidden  name="amount" value="5">
                                </div>

                            </div>
                    
                        </div>
                    </div>
                </div>
        <button type="submit" class="payment_btn"  id="submit" style="border:none;outline:none;box-shadow:none;display:none;">

                         Donate

                            </button>
                            <style>
                                div[data-funding-source="card"], div[data-funding-source="paylater"] {
    display: none;
}

                            </style>
                            <div class="overlay hidden">
    <!-- Loading spinner or message goes here -->
</div>
     <div id="paypal-button-container" class="mb-3 p-0"></div>
                            </form>
                <div class="container-xl">
                    <div class="row ">
                        <div class="col-xxl-12 for_border">
                            <p class="last_para1">By choosing the payment method above, you agree to the EverGrace <span class="Terms_of_Service">Terms of Service</span> and acknowledge the <span class="Terms_of_Service">Privacy Notice.</span> </p>
                            <p class="last_para2">Learn more about <span class="Terms_of_Service">pricing and fees</span>.</p>
                        </div>
                    </div>
                </div>
                <div class="container-xl">
                    <div class="row ">
                        <div class="col-xxl-12 ">

                            <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="40" height="40" rx="20" fill="#DCE1F6" />
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M28.7108 12.4601C28.9938 12.7081 29.1808 13.0481 29.2398 13.4201C29.6855 16.1178 29.6245 18.8749 29.0598 21.5501C28.2798 24.8901 26.1498 29.1401 20.4298 30.4301L20.0298 30.5201L19.6398 30.4401C13.9098 29.1401 11.7798 24.8901 10.9998 21.5501C10.4152 18.8786 10.3338 16.1215 10.7598 13.4201C10.8173 13.0599 10.9948 12.7297 11.2634 12.4829C11.5319 12.236 11.876 12.0871 12.2398 12.0601C14.7425 11.9816 17.1709 11.1906 19.2398 9.78013C19.4373 9.59811 19.6961 9.49707 19.9648 9.49707C20.2334 9.49707 20.4922 9.59811 20.6898 9.78013C22.7574 11.1931 25.1866 11.9843 27.6898 12.0601C28.0658 12.0701 28.4278 12.2101 28.7108 12.4601ZM20.0698 28.9701C24.0498 28.0701 26.5698 25.4601 27.5698 21.2101C28.099 18.7268 28.1634 16.1669 27.7598 13.6601C27.7573 13.6327 27.7446 13.6072 27.7242 13.5887C27.7039 13.5702 27.6773 13.56 27.6498 13.5601C24.9209 13.4748 22.2705 12.626 19.9998 11.1101C17.7285 12.625 15.0785 13.4738 12.3498 13.5601C12.3222 13.56 12.2957 13.5702 12.2753 13.5887C12.255 13.6072 12.2423 13.6327 12.2398 13.6601C11.8361 16.1669 11.9006 18.7268 12.4298 21.2101C13.4298 25.4601 15.9298 28.0701 19.9298 28.9701H20.0698ZM19.9998 19.2901C20.1775 19.2901 20.3479 19.2195 20.4735 19.0939C20.5992 18.9682 20.6698 18.7978 20.6698 18.6201V17.2001C20.6698 17.0224 20.5992 16.852 20.4735 16.7264C20.3479 16.6007 20.1775 16.5301 19.9998 16.5301C19.8221 16.5301 19.6517 16.6007 19.526 16.7264C19.4004 16.852 19.3298 17.0224 19.3298 17.2001V18.6201C19.3298 18.7978 19.4004 18.9682 19.526 19.0939C19.6517 19.2195 19.8221 19.2901 19.9998 19.2901ZM16.9998 20.2901C17.0621 20.2287 17.1115 20.1556 17.1453 20.0749C17.179 19.9942 17.1964 19.9076 17.1964 19.8201C17.1964 19.7327 17.179 19.6461 17.1453 19.5654C17.1115 19.4847 17.0621 19.4115 16.9998 19.3501L15.9998 18.3501C15.8754 18.2327 15.7108 18.1673 15.5398 18.1673C15.3687 18.1673 15.2041 18.2327 15.0798 18.3501C14.9587 18.4767 14.8912 18.645 14.8912 18.8201C14.8912 18.9952 14.9587 19.1636 15.0798 19.2901L16.0798 20.2901C16.203 20.4099 16.368 20.4768 16.5398 20.4768C16.7116 20.4768 16.8766 20.4099 16.9998 20.2901ZM17.9798 20.8071C18.5946 20.4558 19.2917 20.2739 19.9998 20.2801C20.707 20.2789 21.4022 20.4629 22.0163 20.8137C22.6303 21.1646 23.1418 21.6702 23.4998 22.2801H16.4998C16.854 21.6668 17.3647 21.1584 17.9798 20.8071ZM23.9998 18.3401L22.9998 19.3401C22.8823 19.4645 22.8169 19.6291 22.8169 19.8001C22.8169 19.9712 22.8823 20.1358 22.9998 20.2601C23.0612 20.3223 23.1344 20.3716 23.2151 20.4053C23.2958 20.439 23.3823 20.4563 23.4698 20.4563C23.5572 20.4563 23.6438 20.439 23.7244 20.4053C23.8051 20.3716 23.8783 20.3223 23.9398 20.2601L24.9398 19.2601C25.0608 19.1336 25.1283 18.9652 25.1283 18.7901C25.1283 18.615 25.0608 18.4467 24.9398 18.3201C24.8107 18.2018 24.6409 18.1378 24.4658 18.1415C24.2906 18.1452 24.1237 18.2164 23.9998 18.3401Z" fill="#252525" />
                            </svg>

                            <span class="protects_your_donation">EverGrace pays off each bill directly </span>
                            <p class="last_para3">We protect your donate by paying off the bill directly with the creditor and not allowing the fundraiser direct access to the funds.</p>
                        </div>
                    </div>
                </div>
    </section>

    <script>
// Initialize PayPal button
paypal.Buttons({

    // Sets up the transaction when a payment button is clicked
    createOrder: (data, actions) => {
        return actions.order.create({
            "purchase_units": [{
                "custom_id": "<?php echo htmlspecialchars($itemNumber); ?>",
                "description": "<?php echo htmlspecialchars($itemName); ?>",
                "amount": {
                    "currency_code": "<?php echo htmlspecialchars($currency); ?>",
                    "value": document.getElementById('overall_donation_price_field').value,
                    "breakdown": {
                        "item_total": {
                            "currency_code": "<?php echo htmlspecialchars($currency); ?>",
                            "value": document.getElementById('overall_donation_price_field').value
                        }
                    }
                },
                "items": [{
                    "name": "<?php echo htmlspecialchars($itemName); ?>",
                    "description": "<?php echo htmlspecialchars($itemName); ?>",
                    "unit_amount": {
                        "currency_code": "<?php echo htmlspecialchars($currency); ?>",
                        "value": document.getElementById('overall_donation_price_field').value
                    },
                    "quantity": "1",
                    "category": "DIGITAL_GOODS"
                }]
            }]
        });
    },

    // Finalize the transaction after payer approval
    onApprove: (data, actions) => {
        return actions.order.capture().then(function(orderData) {
            // Show processing overlay
            setProcessing(true);

            // Collect form data
            var postData = new URLSearchParams();
            postData.append("paypal_order_check", 1);
            postData.append("order_id", orderData.id);
            postData.append("amount", document.getElementById('overall_donation_price_field').value);
            postData.append("name_for_payment", document.getElementById('name_for_payment').value);
            postData.append("dont_display", $('#dont_display:checked').val() !== 'No' ? 'Yes' : 'No');
            postData.append("evergracetip_field", $('#evergracetip_field').val());
            postData.append("total_donation_price", $('#Show_donation_price_field').val());
            postData.append("id", <?php echo $_GET['id']; ?>);
            // Show loader
            $('#Fundraiser_loader_wrapper').show();
            
            // Send data via fetch
            fetch('plugins/paypal/paypal_checkout_validate.php', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: postData
            })

            .then((response) => response.json())
            .then((result) => {
                if (result.status == 1) {
                    // Redirect to payment status page
                  
                            $('#pay_id').val(result.pay_id);
                            // pay_data=data.paymen_details
                                $('#Fundraiser_loader_wrapper').hide();
                            $('#Feedback_modal').modal('show');
                        //     } else {
                        //     pay_data=0;
                        //         $('#Fundraiser_loader_wrapper').hide();
                        //      $('#payment_error_message').html(data.error.message);
                        //      $('#Payment_error_modal').modal('show');
                        // }
                    // window.location.href = "payment-status.php?checkout_ref_id=" + result.ref_id;
                } else {
                    // Show error message
                    const messageContainer = document.querySelector("#paymentResponse");
                    messageContainer.classList.remove("hidden");
                    messageContainer.textContent = result.msg;

                    // Hide message after a short delay
                    setTimeout(function () {
                        messageContainer.classList.add("hidden");
                        messageContainer.textContent = "";
                    }, 5000);
                }

                // Hide processing overlay
                setProcessing(false);
            })
            .catch(error => {
                console.error("Error during payment validation:", error);
                const messageContainer = document.querySelector("#paymentResponse");
                messageContainer.classList.remove("hidden");
                messageContainer.textContent = "An error occurred. Please try again.";
                setProcessing(false);
            });
        });
    },

    style: {
        // Configure PayPal button style (optional)
        layout: 'vertical', // Vertical layout
        shape: 'rect',      // Rectangular button shape
        color: 'gold'       // PayPal button color
    },

    // Explicitly set the allowed funding sources
    fundingSource: paypal.FUNDING.PAYPAL // Only show PayPal option
}).render('#paypal-button-container'); // Ensure only one button is rendered

// Function to encode form data for POST request
const encodeFormData = (data) => {
    var formData = new FormData();
    for (var key in data) {
        formData.append(key, data[key]);
    }
    return formData;
};

// Function to show or hide the processing overlay
const setProcessing = (isProcessing) => {
    const overlay = document.querySelector(".overlay");
    if (isProcessing) {
        overlay.classList.remove("hidden");
    } else {
        overlay.classList.add("hidden");
    }
}
</script>


    <?php include('inc/footer.php'); ?>
    <?php include('inc/footer_links.php'); ?>
    <div class="modal fade" data-bs-backdrop="static" id="Feedback_modal" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-body " id="success_msg_modal">
                    <div class="modal_content_wrapper">

                        <div class="doantionamount">
                            <div class="row ">
                                <div class="col-12">
                                    <h3>Payment Successful</h3>
                                    <p>Your donation has been received successfully. Please provide your feedback.</p>
                                </div>
                                <div class="col-12">
                                    <input type="hidden" name="pay_id" id="pay_id">
                                    <textarea name="feedback" id="feedback" class="form-control" placeholder="Write your feedback here...."></textarea>
                                </div>
                                 <div class="col-12">
                                    <button type="submit" name="submit" class="payment_btn mt-3 w-100" id="submit_feedback"  style="border:none;outline:none;box-shadow:none;">Submit</button>
                                </div>
                            </div>
                        </div>
               
                    </div>
                </div>

            </div>
        </div>
    </div>
        <div class="modal fade"  id="Payment_error_modal" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-body ">
                    <div class="modal_content_wrapper payment_error_modal">

                       <i class="far fa-times-circle"></i>
                       <h5 id="payment_error_message" class="text-center"></h5>
               
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>

</html>


   <script src="https://js.stripe.com/v3/"></script>
   <script>
      $('document').ready(function(){
          function updatePaymentMethodUI(){
              var val = $('input[name="paymentMethod"]:checked').val();
              if(val=='paypal'){
                  $('#submit').hide();
                  $('#card-element').hide();
                  $('#paypal-button-container').show();
                  
                  $('#stripe_name').hide();
              }
              if(val=='stripe'){
                    $('#submit').show();
                  $('#card-element').show();
                  $('#paypal-button-container').hide();
                    $('#stripe_name').show();
              }
            
          }
          $('input[name="paymentMethod"]').on('change',function(e){
              updatePaymentMethodUI();
          })
          updatePaymentMethodUI();
          $('#submit_feedback').on('click',function(e){
              e.preventDefault();
              var type="update_payment_remarks";
              var pay_id=$('#pay_id').val();
              var feedback=$('#feedback').val();
              if(feedback){
                   $.ajax({
                  url:"inc/functions.php",
                  method:"post",
                  data:{
                      type:type,
                      pay_id:pay_id,
                      feedback:feedback,
                  },
                  success:function(data){
                      if(data==1){
                          $('#success_msg_modal').html('<div class="modal_content_wrapper payment_error_modal"><i class="far fa-check-circle text-success"></i><h5 id="payment_error_message" class="text-center">Thanks For Feedback. Redirecting Please Wait..</h5></div>')
                          setTimeout(function(){
                             window.location='fundraiser.php'; 
                          },3000)
                      }else{
                           $('#success_msg_modal').html('<div class="modal_content_wrapper payment_error_modal"><i class="far fa-check-circle text-success"></i><h5 id="payment_error_message" class="text-center">Thanks For Feedback. Redirecting Please Wait..</h5></div>')
                          setTimeout(function(){
                             window.location='fundraiser.php'; 
                          },3000)
                      }
                  }
              })
              }else{
                  $('#feedback').css('border','1px solid red');
              }
             
          })
    $('#tip_ammount_field').on('keyup', function(e) {
    e.preventDefault();
    
    // Get values
    var donation = $('#Show_donation_price_field').val();
    var tip = $(this).val();
    
    // Check if tip is empty, and set it to 0 if it is
    if (tip === "") {
        tip = 0;
        $(this).val(tip);
    }
    
    // Make sure donation and tip are valid numbers
    donation = isNaN(donation) ? 0 : parseInt(donation); // Ensure donation is a number or 0
    tip = isNaN(tip) ? 0 : parseInt(tip); // Ensure tip is a number or 0


    $('#evergracetip_field').val(tip);
    $('#evergracetip_html').html('$' + tip + '.00');
    
    var total = donation + tip;

    
    $('#overall_donation_price').html('$' + total + '.00');
    $('#overall_donation_price_field').val(total);
});

     $('#enter_custom_tip').on('click',function(e){
         e.preventDefault();
         $('#tip_ammount_label').hide();
        $('#tip_ammount_field').removeAttr('hidden');
          $('#tip_ammount_field').css('text-align','right');
           $('#tip_ammount_field').focus();

     })
    $('input[name="dollar_price"]').on('change', function(e){
        e.preventDefault();
        
        // Get the value of the checked radio button
        var checkedValue = $('input[name="dollar_price"]:checked').val();
         var tip=$('#tip_ammount_field').val();
        $('#Show_donation_price').html(checkedValue+'.00');
        $('#total_donation_price').html('$'+checkedValue+'.00');
       var total= parseInt(checkedValue) + parseInt(tip);
        $('#overall_donation_price').html('$'+ total +'.00');
        $('#overall_donation_price_field').val(total);
         $('#Show_donation_price_field').val(checkedValue);
    });
});  
   </script>
   <?php 
        $pk='';
        $Q="SELECT * FROM payment_gateways WHERE gateway_name='stripe' limit 1";
        $stripe_conn = isset($db) ? $db : $conn;
        $re=mysqli_query($stripe_conn,$Q);
        if(mysqli_num_rows($re)>0){
            $stripe_details=mysqli_fetch_assoc($re);
            if($stripe_details['mode']=='test'){
                $pk=$stripe_details['t_pk'];
            }else{
                $pk=$stripe_details['public_key'] ?? $stripe_details['secret_key'] ?? $stripe_details['live_pk'] ?? $stripe_details['publishable_key'] ?? '';
                if(empty($pk) && !empty($stripe_details['secret_key']) && strpos($stripe_details['secret_key'], 'pk_') === 0){
                    $pk=$stripe_details['secret_key'];
                }
            }
        
        }
   ?>
 <script>

        var pay_data=0;
        var stripePublicKey = '<?php echo htmlspecialchars($pk, ENT_QUOTES); ?>';
        var stripe = stripePublicKey ? Stripe(stripePublicKey) : null;
        var card = null;

        if (stripe) {
            var elements = stripe.elements();
            card = elements.create('card');
            card.mount('#card-element');
        }

        var form = document.getElementById('donation-form');
        form.addEventListener('submit', function(event) {
            event.preventDefault();

            if ($('input[name="paymentMethod"]:checked').val() !== 'stripe') {
                return;
            }

            if (!stripe || !card) {
                $('#payment_error_message').html('Stripe publishable key is missing. Please check Stripe gateway settings.');
                $('#Payment_error_modal').modal('show');
                return;
            }

            $('#Fundraiser_loader_wrapper').show();
            var amount = document.getElementById('overall_donation_price_field').value;
            var name_for_payment = document.getElementById('name_for_payment').value;
             var dont_display = $('#dont_display:checked').val();
             var evergracetip_field=$('#evergracetip_field').val();
             var total_donation_price=$('#Show_donation_price_field').val();
             if(dont_display!='No'){
                 dont_display="Yes";
             }
             if(!name_for_payment){
                 $('#Fundraiser_loader_wrapper').hide();
                 $('#name_for_payment').css('border','1px solid red');
                 return;
             }
            stripe.createPaymentMethod('card', card).then(function(result) {
                if (result.error) {
                    $('#Fundraiser_loader_wrapper').hide();
                    $('#payment_error_message').html(result.error.message);
                    $('#Payment_error_modal').modal('show');
                } else {
                    // Send the payment method ID and donation amount to your backend
                    var paymentMethodId = result.paymentMethod.id;
                    
                    fetch('plugins/stripe/donate.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            amount: amount,
                            evergracetip_field:evergracetip_field,
                            total_donation_price:total_donation_price,
                            payment_method: paymentMethodId,
                            name_for_payment:name_for_payment,
                            dont_display:dont_display,
                            fundraiser_id:<?php echo $_GET['id'] ?>
                        })
                    })
                    .then(response => response.text())
                    .then(responseText => {
                        if (!responseText) {
                            throw new Error('Stripe server returned an empty response. Please check plugins/stripe/donate.php.');
                        }

                        try {
                            return JSON.parse(responseText);
                        } catch (error) {
                            throw new Error(responseText);
                        }
                    })
                    .then(data => {
                        if (data.success) {
                            $('#pay_id').val(data.pay_id)
                            pay_data=data.paymen_details
                                $('#Fundraiser_loader_wrapper').hide();
                            $('#Feedback_modal').modal('show');
                            } else {
                            pay_data=0;
                                $('#Fundraiser_loader_wrapper').hide();
                             $('#payment_error_message').html(data.error && data.error.message ? data.error.message : 'Stripe payment failed. Please try again.');
                             $('#Payment_error_modal').modal('show');
                        }
                        
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        $('#Fundraiser_loader_wrapper').hide();
                        $('#payment_error_message').text(error.message ? error.message : error);
                        $('#Payment_error_modal').modal('show');
               
                    });
                }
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
