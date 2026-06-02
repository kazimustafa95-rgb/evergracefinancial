<?php session_start(); ?>
<html>

<head>
    <title>Third-Party & Verification Disclosure</title>
    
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
                    <h1 class="Top_heading">Third-Party & Verification Disclosure</h1>
                </div>


<div class="container mt-5 legal-content">
    <!--<h1>Terms and Conditions</h1>-->
    <h2 class="section-title" id="start_gap_remove">Last Updated: [January 19. 2026]</h2>
    <p>This disclosure explains how EverGrace Financial (“EverGrace”) interacts with third parties to verify fundraisers, confirm bills, and process payments.</p>   
    
    

    <h3 class="section-title">Purpose of Verification</h3>
    <p>EverGrace operates a verification-first fundraising platform. Unlike general crowdfunding platforms, EverGrace reviews fundraisers, verifies bills, and confirms creditors before allowing fundraising or disbursing funds.</p>
    <p>Verification exists to:</p>
    
    <ul>
        <li>Protect donors</li>
        <li>Reduce fraud</li>
        <li>Ensure donations are applied to legitimate bills</li>
    </ul>
    
    <h3 class="section-title">Third Parties We May Contact</h3>
    <p>To verify information provided by fundraisers, EverGrace may contact or interact with:</p>
    <ul>
        <li>Medical providers and healthcare billing offices</li>
        <li>Utility companies and service providers</li>
        <li>Educational institutions</li>
        <li>Funeral homes or memorial service providers</li>
        <li>Landlords or property managers</li>  
        <li>Other bill issuers or creditors</li>  
    </ul>

    <p>These contacts are limited to confirming billing details and do not include broader personal or medical records.</p>
    
    
    <h3 class="section-title">Third-Party Service Providers</h3>
    <p>
        EverGrace relies on trusted third-party service providers to operate the platform, including:</p>

    <ul>
        <li>Payment processors (e.g., Stripe, PayPal, or similar PCI-compliant providers)</li>
        <li>Cloud hosting and data storage providers</li>
        <li>Security and fraud-prevention vendors</li>
        <li>Analytics and communication tools</li>
    </ul>

    <p>
        These providers are contractually required to safeguard data and use it only for authorized purposes.
    </p>
    
    <h3 class="section-title">What We Do Not Do</h3>

    <ul>
        <li>We do not sell personal data</li>
        <li>We do not share information for advertising purposes</li>
        <li>We do not allow unrestricted access to bill documents</li>
    </ul>
    
    <h3 class="section-title">Consent</h3>
    <p>By submitting a fundraiser or donating through EverGrace, you acknowledge and consent to the verification activities described in this disclosure.</p>
    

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