<?php session_start(); ?>
<html>

<head>
    <title>Payment Processing & Financial Disclosures</title>
    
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
                    <h1 class="Top_heading">Payment Processing & Financial Disclosures</h1>
                </div>


        <div class="container mt-5 legal-content">
    <!--<h1>Terms and Conditions</h1>-->
    <h2 class="section-title" id="start_gap_remove">Last Updated: [January 19, 2026]</h2>
    <p>This document explains how payments are processed and how funds are handled on EverGrace.</p>
    
    

    <h3 class="section-title">Payment Processing</h3>
    <p>Donations are processed through third-party, PCI-compliant payment processors. EverGrace does not store full payment card details.</p>
    
    
    <h3 class="section-title">Funds in Custody</h3>

    <ul>
        <li>Donations are collected by EverGrace</li>
        <li>Funds may be temporarily held and segregated for specific fundraisers</li>
        <li>Funds are disbursed only after verification and approval</li>
    </ul>

    <p>
        EverGrace is not a bank or escrow provider.
    </p>
    
    <h3 class="section-title">Disbursement of Funds</h3>
    <p>Approved funds are:</p>
    <ul>
        <li>Paid directly to verified creditors when possible</li>
        <li>Applied only toward approved bills</li>
        <li>Not distributed as unrestricted cash to organizers or beneficiaries</li>
    </ul>
    
    
    <h3 class="section-title">Fees</h3>
    <p>EverGrace may charge:</p>
    <ul>
        <li>A percentage-based platform fee</li>
        <li>A fixed per-transaction fee</li>
    </ul>
    
    <P>Fees support:</P>

    <ul>
        <li>Specialist verification</li>
        <li>Platform security</li>
        <li>Payment processing costs</li>
    </ul>

    <p>
        Optional contributions may be offered to support EverGrace’s operations.
    </p>
    
    <h3 class="section-title">Refunds & Adjustments</h3>
    <p>EverGrace may:</p>

    <ul>
        <li>Refund donations if a fundraiser is canceled</li>
        <li>Hold funds during investigation</li>
        <li>Reallocate funds where legally required</li>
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