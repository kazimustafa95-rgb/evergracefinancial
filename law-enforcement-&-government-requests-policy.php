<?php session_start(); ?>
<html>

<head>
    <title>Law Enforcement & Government Requests Policy</title>
    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <?php $admin_page="0"; include('inc/links.php'); ?>
      <style>
            .section-title {
            margin-top: 30px;
            font-weight: 600;
            font-family: var(--font-family);
        }
        
            .legal-content p {
            margin-top: 0;
            margin-bottom: 1rem;
            font-family: var(--font-family);
            color: #353535;
        }
        
            .legal-content li {
            margin-bottom: 0.5rem;
            font-family: var(--font-family);
            color: #353535;
        }
        
            .legal-content li strong {
            font-weight: 600;
        }
        
        #start_gap_remove{margin-top:-5px !important;}
    </style>
</head>

<body style="background: #FDF3E7;">
    <?php include('inc/header.php'); ?>
      <section class="Top_banner_for_inner_pages styling_head">
            <div class="container-xl">
                <div class="row">
                    <div class="col-12">
                        <!-- <h1>Terms</h1> -->
                        <p>Your security is our top priority. Here's how we ensure your peace of mind.</p>
                    </div>
                </div>
            </div>
      </section>
      <section class="top_heading_section how_we_can_keep_donation">
        <div class="container-xl">
            <div class="row">
                <div class="col-xxl-12">
                    <h1 class="Top_heading">Law Enforcement & Government Requests Policy</h1>
                </div>


<div class="container mt-5 legal-content">
    <!--<h1>Terms and Conditions</h1>-->
    <h2 class="section-title" id="start_gap_remove">Last Updated: [January 19, 2026]</h2>
    <p>This policy explains how EverGrace responds to lawful requests for information.</p>
    

    <h3 class="section-title">Our Approach</h3>
    <p>EverGrace respects user privacy while complying with applicable laws.</p>
    <p>We may disclose information in response to:</p>

    <ul>
        <li>Subpoenas</li>
        <li>Court orders</li>
        <li>Regulatory requests</li>
        <li>Other legally valid demands</li>
    </ul>

    <h3 class="section-title">Evaluation Process</h3>
    
    <p>Requests are:</p>
    <ul>
        <li>Reviewed for validity</li>
        <li>Narrowly interpreted</li>
        <li>Responded to only as required</li>
    </ul>

    <p>Where permitted, EverGrace may notify affected users.</p>
    
    <h3 class="section-title">Emergency Requests</h3>
    
    <p>In cases involving imminent harm or legal obligation, EverGrace may disclose limited information without prior notice.</p>
    
    
    
    

            </div>
        </div>
    </section>

      <?php include('inc/footer_top.php'); ?>
      <?php include('inc/footer.php'); ?>
    <?php include('inc/footer_links.php'); ?>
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