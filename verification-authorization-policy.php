<?php session_start(); ?>
<html>

<head>
    <title>Verification Authorization Policy</title>
    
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
                    <h1 class="Top_heading">Verification Authorization Policy</h1>
                </div>


<div class="container mt-5 legal-content">
    <!--<h1>Terms and Conditions</h1>-->
    <h2 class="section-title" id="start_gap_remove">Last Updated: [January 19, 2026]</h2>
    <p>This policy explains the authorizations required to verify bills and creditors on EverGrace.</p>
    
    

    <h3 class="section-title">General Authorization</h3>
    <p>By submitting a fundraiser, you authorize EverGrace to:</p>

    <ul>
        <li>Review submitted bills and supporting documents</li>
        <li>Contact listed creditors to confirm billing details</li>
        <li>Verify account ownership and balances</li>
        <li>Request additional information if needed</li>
    </ul>

    <p>
        Failure to provide authorization may result in fundraiser rejection.
    </p>
    
    <h3 class="section-title">Medical Bill Authorization</h3>
    <p>For medical-related fundraisers:</p>
    <ul>
        <li>You must provide explicit consent to verify billing</li>
        <li>A signed HIPAA authorization may be required</li>
        <li>EverGrace will only verify billing information, not medical diagnoses or treatment records</li>
    </ul>

    <p>Medical verification is limited to what is necessary to confirm the bill.</p>
    
    <h3 class="section-title">Non-Medical Bills</h3>
    <p>
        For non-medical bills (utilities, housing, schooling, memorial expenses):</p>
      <p> This may include: </p>

    <ul>
        <li>You authorize EverGrace to confirm bill authenticity</li>
        <li>You authorize verification that the bill relates to you or the named beneficiary</li>
    </ul>

    
    <h3 class="section-title">Revocation of Authorization</h3>
    <p>If authorization is revoked:</p>

    <ul>
        <li>Fundraisers may be paused or declined</li>
        <li>Funds may not be disbursed</li>
        <li>EverGrace may cancel the fundraiser entirely</li>
    </ul>
 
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