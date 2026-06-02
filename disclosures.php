<?php session_start(); ?>
<html>

<head>
    <title>Ever Grace</title>
    <?php $admin_page="0"; include('inc/links.php'); ?>
</head>

<body style="background: #FDF3E7;">
    <?php include('inc/header.php'); ?>
      <section class="Top_banner_for_inner_pages">
            <div class="container-xl">
                <div class="row">
                    <div class="col-12">
                        <h1>Disclosures</h1>
                        <p class="font_18">Your security is our top priority. Here's how we ensure your peace of mind.</p>
                    </div>
                </div>
            </div>
      </section>
      <section class="top_heading_section how_we_can_keep_donation">
        <div class="container-xl">
            <div class="row">
                <div class="col-xxl-12">
                    <!-- <h1 class="Top_heading">Disclosures</h1> -->
                    
                    <p class="top_paragraph mt-3">Lorem ipsum dolor sit amet consectetur. Tortor phasellus semper arcu fermentum nullam maecenas. Donec tellus odio egestas at hendrerit nec id condimentum diam. Lacus mauris tempus pulvinar non. Ut amet nibh netus faucibus in in.Social Impact Funds Powered by Social Impact Funds Powered byLorem ipsum dolor sit amet consectetur. Tortor phasellus semper arcu fermentum nullam maecenas. Donec tellus odio egestas at hendrerit nec id condimentum diam. Lacus mauris tempus pulvinar non. Ut amet nibh netus faucibus in in.Social Impact Funds Powered by Social Impact Funds Powered by</p>
                    <p class="top_paragraph mt-5">Lorem ipsum dolor sit amet consectetur. Tortor phasellus semper arcu fermentum nullam maecenas. Donec tellus odio egestas at hendrerit nec id condimentum diam. Lacus mauris tempus pulvinar non. Ut amet nibh netus faucibus in in.Social Impact Funds Powered by Social Impact Funds Powered byLorem ipsum dolor sit amet consectetur. Tortor phasellus semper arcu fermentum nullam maecenas. Donec tellus odio egestas at hendrerit nec id condimentum diam. Lacus mauris tempus pulvinar non. Ut amet nibh netus faucibus in in.Social Impact Funds Powered by Social Impact Funds Powered by</p>  
                    <p class="top_paragraph  mt-5">Lorem ipsum dolor sit amet consectetur. Tortor phasellus semper arcu fermentum nullam maecenas. Donec tellus odio egestas at hendrerit nec id condimentum diam. Lacus mauris tempus pulvinar non. Ut amet nibh netus faucibus in in.Social Impact Funds Powered by Social Impact Funds Powered byLorem ipsum dolor sit amet consectetur. Tortor phasellus semper arcu fermentum nullam maecenas. Donec tellus odio egestas at hendrerit nec id condimentum diam. Lacus mauris tempus pulvinar non. Ut amet nibh netus faucibus in in.Social Impact Funds Powered by Social Impact Funds Powered byLorem ipsum dolor sit amet consectetur. Tortor phasellus semper arcu fermentum nullam maecenas. Donec tellus odio egestas at hendrerit nec id condimentum diam. Lacus mauris tempus pulvinar non. Ut amet nibh netus faucibus in in.Social Impact Funds Powered by Social Impact Funds Powered byLorem ipsum dolor sit amet consectetur. Tortor phasellus semper arcu fermentum nullam maecenas. Donec tellus odio egestas at hendrerit nec id condimentum diam. Lacus mauris tempus pulvinar non. Ut amet nibh netus faucibus in in.Social Impact Funds Powered by Social Impact Funds Powered by</p>  
                </div>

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