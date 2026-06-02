<?php session_start(); ?>
<html>

<head>
    <title>EverGrace Privacy Notice</title>
    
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
                    <h1 class="Top_heading">EverGrace Privacy Notice</h1>
                </div>


<div class="container mt-5 legal-content">
    <!--<h1>Terms and Conditions</h1>-->
    <h2 class="section-title" id="start_gap_remove">Last Updated: [January 19, 2026]</h2>
    <p>EverGrace Financial (“EverGrace,” “we,” “our,” or “us”) values your privacy and is committed to protecting your personal information. This Privacy Notice explains how we collect, use, store, and share information when you use our website, services, and fundraising platform (collectively, the “Services”).</p>
    <p>By accessing or using EverGrace, you agree to the practices described in this Privacy Notice.</p>
    
    
    

    <h3 class="section-title">1. Information We Collect</h3>
    <p>We collect information necessary to operate our platform, verify fundraisers, protect donors, and comply with legal requirements.</p>
    
    <h3 class="section-title">A. Information You Provide Directly</h3>
    <p>Depending on how you use EverGrace, we may collect:</p>
    
    <ul>
        <li>Name, email address, phone number</li>
        <li>Mailing or billing address</li>
        <li>Fundraiser details and written story</li>
        <li>Uploaded documents (such as bills or invoices)</li>
        <li>Creditor or bill issuer information</li>
        <li>Payment-related information (processed securely by third parties)</li>
        <li>Optional demographic, organizational, or affiliation details</li>
    </ul>

    
    <h3 class="section-title">B. Sensitive Information</h3>
    <p>To verify fundraisers and protect donors, we may collect limited sensitive information, including:</p>
    <ul>
        <li>Medical billing documents (with explicit consent)</li>
        <li>Account numbers or bill reference numbers</li>
        <li>Dates of birth (when required for verification)</li>
        <li>Authorization forms (including HIPAA authorizations where applicable)</li>
        <li>We collect sensitive information only when necessary to verify a bill or creditor.</li>
    </ul>

    <h3 class="section-title">C. Automatically Collected Information</h3>
    <p>When you visit our site, we may automatically collect:</p>
    <ul>
        <li>IP address</li>
        <li>Browser type and device information</li>
        <li>Pages visited and interaction data</li>
        <li>Cookies and similar technologies (see Section 9)</li>
    </ul>
    
    
    <h3 class="section-title">2. How We Use Your Information</h3>
    <p>
        Medical fundraisers require explicit consent from the individual whose bill is being verified.</p>
      <p> This may include:
    </p>

    <ul>
        <li>A signed HIPAA authorization</li>
        <li>Consent to contact the healthcare provider’s billing department</li>
        <li>Consent to confirm that the bill relates to the named individual</li>
    </ul>

    <p>
        Without consent, medical fundraisers cannot be approved.
    </p>
    
    <h3 class="section-title">Safeguards for Medical Information</h3>
    <p>EverGrace applies additional protections to medical-related information, including:</p>

    <ul>
        <li>Restricted internal access</li>
        <li>Secure storage and transmission</li>
        <li>Limited use strictly for verification purposes</li>
        <li>Retention only as long as necessary</li>
    </ul>
    
    <h3 class="section-title">Your Rights</h3>
    <p>Individuals may request:</p>
    <ul>
        <li>Information about how their medical billing data is used</li>
        <li>Correction of inaccurate information</li>
        <li>Deletion of information when legally permissible</li>
    </ul>

    <p>
        Requests can be submitted to:
        <br>
        <strong>Email:</strong> <a href="mailto:privacy@evergracefinancial.com">privacy@evergracefinancial.com</a>
    </p>

    <h3 class="section-title">Transparency Commitment</h3>
    <p>
        EverGrace believes donor protection and patient dignity go hand in hand.
        Our verification process exists to ensure funds are used responsibly — without compromising personal privacy.
    </p>
    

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