<?php session_start(); ?>
<html>

<head>
    <title>Terms</title>
    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <?php $admin_page="0"; include('inc/links.php'); ?>
      <style>
        .section-title {
            margin-top: 30px;
            font-weight: bold;
        }
        /*p{ font-family: var(--font-family);*/
        /*    font-weight: 500;*/
        /*    font-size: 14px;*/
        /*    line-height: 130%;*/
            /*text-align: center;*/
        /*    color: #353535;*/
            
        /*}*/
        /*li {*/
        /*    color: #353535;*/
        /*    font-family: var(--font-family);*/
        /*    font-size: 18px;*/
        /*    font-style: normal;*/
        /*    font-weight: 500;*/
        /*    line-height: 30px;*/
        /*    text-transform: capitalize;*/
        /*    text-align: left;*/
        /*    margin-top: 30px;*/
        /*}*/
        
        #start_gap_remove{margin-top:-5px !important;}
    </style>
</head>
<?php
    $tos_section = mysqli_query($conn, "SELECT * FROM terms_of_services WHERE id = 1");
    $section_data = mysqli_fetch_assoc($tos_section);
?>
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
                    <!-- <h1 class="Top_heading">EverGrace Terms of Service</h1> -->
                    <h1 class="Top_heading"><?= $section_data['heading']; ?></h1>
                    
                    <!--<p class="top_paragraph mt-3">Welcome to EverGrace! These Terms of Service ("Terms") govern your access to and use of the EverGrace website (evergrace.com), mobile applications, and related services (collectively, the "Platform" or "Services"). EverGrace is operated by EverGrace, Inc., a Delaware corporation with its principal place of business in [City, State], USA ("EverGrace," "we," "us," or "our").</p>-->
                    <!--<p class="top_paragraph mt-5">By creating an account, starting a fundraiser ("Fundraiser"), making a donation ("Donor"), or otherwise using the Services, you agree to these Terms, our Privacy Policy (available at [evergrace.com/privacy]), and any additional terms or guidelines we provide. If you are using the Services on behalf of an entity, you represent that you have the authority to bind that entity to these Terms.</p>  -->
                    <!--<p class="top_paragraph  mt-5">We reserve the right to modify these Terms at any time. We will notify you of material changes by posting the updated Terms on the Platform or via email (to the address associated with your account) at least 30 days in advance, except for changes required by law, which may be made with shorter notice. Your continued use of the Services after such changes constitutes your acceptance. If you do not agree, you must stop using the Services.</p>  -->
                </div>

                <?= $section_data['content']; ?>

                <!-- <div class="container mt-5">
                    <h2 class="section-title" id="start_gap_remove">Effective Date: September 18, 2025</h2>
                    <p>Welcome to EverGrace! These Terms of Service ("Terms") govern your access to and use of the EverGrace website (evergrace.com), mobile applications, and related services (collectively, the "Platform" or "Services"). EverGrace is operated by EverGrace, Inc., a Delaware corporation with its principal place of business in [City, State], USA ("EverGrace," "we," "us," or "our").</p>
                    <p>By creating an account, starting a fundraiser ("Fundraiser"), making a donation ("Donor"), or otherwise using the Services, you agree to these Terms, our Privacy Policy (available at [evergrace.com/privacy]), and any additional terms or guidelines we provide. If you are using the Services on behalf of an entity, you represent that you have the authority to bind that entity to these Terms.</p>
                    <p>We reserve the right to modify these Terms at any time. We will notify you of material changes by posting the updated Terms on the Platform or via email (to the address associated with your account) at least 30 days in advance, except for changes required by law, which may be made with shorter notice. Your continued use of the Services after such changes constitutes your acceptance. If you do not agree, you must stop using the Services.</p>
                    
                    

                    <h2 class="section-title">1. Definitions</h2>
                    <ul>
                        <li><strong>Account:</strong> A unique user profile on the Platform for Organizers, Donors, or Beneficiaries.</li>
                        <li><strong>Beneficiary:</strong> The individual or entity designated to receive funds from a Fundraiser.</li>
                        <li><strong>Donor:</strong> A person or entity that contributes funds to a Fundraiser.</li>
                        <li><strong>Fundraiser:</strong> A verified campaign on the Platform to raise funds for specific, verified bills (e.g., mortgages, utility bills, medical expenses, schooling costs, or memorial expenses).</li>
                        <li><strong>Organizer:</strong> The person who creates and manages a Fundraiser.</li>
                        <li><strong>User Content:</strong> Any content you upload, post, or transmit via the Services, including bill details, descriptions, images, or videos.</li>
                        <li><strong>Verified Bill:</strong> A bill confirmed by our verification team through direct contact with the creditor, ensuring accuracy of the debtor's identity, bill amount, and details.</li>
                    </ul>

                    <h2 class="section-title">2. Eligibility and Account Registration</h2>
                    <p>To use the Services, you must:</p>
                    <ul>
                        <li>Be at least 18 years old (or the age of majority in your jurisdiction).</li>
                        <li>Have the legal capacity to enter into these Terms.</li>
                        <li>Provide accurate, complete, and current information during registration, including your name, email, phone number, and payment details (if applicable).</li>
                        <li>Not be prohibited from using the Services under applicable law (e.g., due to sanctions or restrictions).</li>
                    </ul>
                    <p>Minors under 18 may be designated as Beneficiaries only with the explicit consent of a legal guardian, and funds must be transferred to a trust or custodial account (e.g., UTMA/UGMA) for the minor's benefit.</p>
                    <p>You are responsible for maintaining the confidentiality of your Account credentials and for all activities under your Account. Notify us immediately at support@evergrace.com of any unauthorized access. We reserve the right to suspend or terminate Accounts for security reasons or violations of these Terms.</p>

                    <h2 class="section-title">3. Fundraisers and Verification Process</h2>
                    <h3>3.1 Creating a Fundraiser</h3>
                    <p>Organizers may create Fundraisers solely for Verified Bills related to living expenses (e.g., mortgages, car loans/leases, utility bills), memorials, schooling, or medical expenses. You must provide all required documentation (e.g., bill statements, creditor details) for verification.</p>
                    <h2 class="section-title">3.2 Verification Process</h2>
                    <ul>
                        <li><strong>Our Role:</strong> EverGrace is a facilitation platform, not a financial institution, charity, or advisor. We do not endorse Fundraisers or guarantee their success. All Fundraisers undergo mandatory verification by our team before going live.</li>
                        <li><strong>Verification Steps:</strong> Upon submission, our team will contact the creditor to confirm the bill's details, including the debtor's identity, amount owed, and due date. We may require additional proof from you. Verification typically takes 3-7 business days.</li>
                        <li><strong>Right to Reject or Reverse:</strong> We reserve the absolute right to reject any Fundraiser submission for any reason, including but not limited to incomplete information, suspected fraud, ineligibility, or violation of these Terms or applicable law. We may also reverse a prior approval, remove a live Fundraiser, or pause transfers at any time if new information arises or if required by law. You agree to cooperate fully with our verification process.</li>
                        <li><strong>Obligations:</strong> As an Organizer, you represent and warrant that all information provided is accurate, truthful, and not misleading. You authorize us to contact creditors and share limited details (e.g., your name, bill reference) as needed for verification. Funds raised are intended solely for the Verified Bill; misuse may result in Fundraiser removal, fund return to Donors, or legal action.</li>
                        
                    </ul>
                    <h2 class="section-title">3.3 Medical Fundraisers and HIPAA Compliance</h2>
                    
                    <p>For Fundraisers involving medical bills:</p>
                    <ul>
                        <li><strong>HIPAA Compliance:</strong> EverGrace complies with the Health Insurance Portability and Accountability Act (HIPAA) and other applicable privacy laws. We act as a business associate only to the extent necessary for verification and limit disclosures to protected health information (PHI) required for that purpose.</li>
                        <li><strong>Your Consent:</strong> By selecting a medical Fundraiser, you expressly consent to our review and verification of your medical bill details, including sharing PHI with the medical creditor for confirmation. Before verification begins, you will be required to review a specific HIPAA Authorization form (integrated into the submission process) and electronically sign it, acknowledging:
                    </li><ul>
                        <li>The nature of PHI to be disclosed (e.g., bill amount, diagnosis codes if relevant to billing).</li>
                        <li>Our right to contact the creditor and discuss details.</li>
                        <li>That this authorization is voluntary and revocable (though revocation may prevent Fundraiser approval).</li>
                        <li>No re-disclosure of PHI by us beyond verification needs.</li>
                        
                    </ul>
                        <li>You understand that signing this authorization grants us permission under HIPAA to handle your PHI securely. We will not use or disclose PHI for marketing or other non-verification purposes. See our Privacy Policy for data handling details.</li>
                        <P>Fundraisers for unverified or non-compliant medical bills will be rejected.</p>
                    </ul>

                    <h2 class="section-title">4. Donations</h2>
                    <p>
                        Donors may contribute to live Fundraisers using approved payment methods (e.g., credit card, ACH). Donations are final and non-refundable, except:
                    </p>
                    <ul>
                        <li> Under our EverGrace Assurance Program (similar to a giving guarantee), where we may refund Donors if fraud is verified post-donation.</li>
                        <li>As required by law or if the Fundraiser is removed for cause before funds are transferred.</li>
                    </ul>    
                    <p>
                        Recurring donations authorize ongoing charges until canceled by you or the Fundraiser ends. We use third-party processors (e.g., Stripe, PayPal) for all transactions; you agree to their terms.
                    </p>
                    <p>
                        Report suspected issues via the "Report" feature on the Fundraiser page. We investigate promptly but are not liable for Donor losses beyond the Assurance Program.
                    </p>
                    
                    <h2 class="section-title">5. Fees</h2>
                    <p>
                        EverGrace charges no platform fee for creating or maintaining Fundraisers. A transaction fee (currently 2.9% + $0.30 per donation, subject to change) is deducted by our payment processors. Organizers receive net funds after fees and taxes (if applicable). We do not withhold taxes; consult a tax advisor for deductibility.
                    </p>
                    <h2 class="section-title">6. User Content</h2>
                    <p>
                        You retain ownership of User Content but grant EverGrace a worldwide, non-exclusive, royalty-free, perpetual license to use, reproduce, modify, distribute, and display it for operating the Services (e.g., promoting Fundraisers, verification). This includes sublicensing to partners for processing.
                    </p>
                    <p>
                    You represent that your User Content does not infringe third-party rights and complies with these Terms. We may moderate, remove, or refuse User Content at our discretion.
                    </p>
                    
                    <h2 class="section-title">7. Prohibited Activities</h2>
                    <p>You agree not to:</p>
                    <ul>
                        <li> Use the Services for illegal purposes, fraud, scams, or unverified bills.</li>
                        <li> Harass, defame, or violate others' rights.</li>
                        <li> Upload viruses, spam, or interfere with the Platform.</li>
                        <li>Impersonate others or misrepresent Fundraiser details.</li>
                        <li> Attempt to bypass verification or fees.</li>
                        <li> For medical Fundraisers, withhold required HIPAA consents.</li>
                    
                    </ul>

                    <p>Violations may result in Account suspension, Fundraiser removal, or legal action. We comply with all applicable laws, including anti-money laundering and export controls.</p>


                    <h2 class="section-title">8. Termination and Suspension</h2>
                    <p>You may close your Account at any time. We may suspend or terminate access for violations, security, or legal reasons, with or without notice. Upon termination, outstanding Fundraisers may be paused, and funds returned to Donors.</p>
                    
                    <h2 class="section-title">9. Disclaimers and Limitations of Liability</h2>
                    <ul>
                        <li><strong>AS-IS BASIS:</strong> The Services are provided "as is" without warranties of any kind, express or implied, including merchantability or fitness for purpose.</li>
                        <li><strong>Limitation of Liability:</strong> To the fullest extent permitted by law, EverGrace, its affiliates, and partners shall not be liable for indirect, incidental, consequential, or punitive damages (e.g., lost profits, data loss) arising from your use of the Services. Our total liability shall not exceed the fees paid by you in the 12 months prior.</li>
                        
                    </ul>
                    <p>
                        We are not responsible for: Fundraiser success, creditor disputes, Donor decisions, or third-party processor errors. For medical verifications, we disclaim liability for creditor inaccuracies beyond reasonable verification efforts.
                    </p>
                    
                    <h2 class="section-title">10. Indemnification</h2>
                    <p>You agree to indemnify and hold EverGrace harmless from claims arising from your User Content, Fundraisers, violations of these Terms, or HIPAA non-compliance.</p>
                    
                    <h2 class="section-title">11. Dispute Resolution and Arbitration</h2>
                    <ul>
                        <li><strong>Informal Resolution:</strong> Contact us at support@evergrace.com to resolve issues.</li>
                        <li><strong>Arbitration:</strong>  For U.S. users, disputes shall be resolved by binding arbitration under the American Arbitration Association rules in [City, State], waiving class actions and jury trials. You may opt out within 30 days by emailing legal@evergrace.com with your name, address, Account email, and opt-out statement.</li>
                        <li><strong>Class Action Waiver:</strong> Disputes must be individual; no class or representative actions.</li>
                        <li><strong>Small Claims Exception:</strong> Claims under $10,000 may be brought in small claims court.</li>
                        
                    </ul>
                    
                    <h2 class="section-title">12. Governing Law</h2>
                    <p>
                        These Terms are governed by California law, without regard to conflict principles. Exclusive jurisdiction is in the state or federal courts of San Mateo County, California, except for arbitration.
                    </p>
                    <p>
                        For international users, local laws may apply where more protective, but you consent to U.S. jurisdiction for enforcement.
                    </p>
                    
                    
                    <h2 class="section-title">13. General Provisions</h2>
                    <ul>
                        <li><strong>Entire Agreement:</strong> These Terms, Privacy Policy, and HIPAA Authorizations constitute the full agreement.</li>
                        <li><strong>Severability:</strong>   Invalid provisions do not affect the rest.</li>
                        <li><strong>No Waiver:</strong> Our failure to enforce does not waive rights.</li>
                        <li><strong>Assignment:</strong> We may assign these Terms; you may not without consent.</li>
                        <li><strong>Force Majeure:</strong> We are not liable for delays due to events beyond control.</li>
                        <li><strong>Contact:</strong> Questions? Email legal@evergrace.com.</li>
                        
                    </ul>
                    <p>
                        By using EverGrace, you acknowledge reading, understanding, and agreeing to these Terms. For medical Fundraisers, your signed HIPAA Authorization is incorporated herein.

                    </p>
                    
                    
                </div> -->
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