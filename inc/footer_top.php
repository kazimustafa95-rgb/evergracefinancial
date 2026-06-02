
<section class="footer_cta_section">
        <div class="row">
            <div class="col-xxl-12">
                <div class="footer_cta_section_content">
      <?php 
                     // Check if data exists
                    $Q = "SELECT * FROM cta_sections LIMIT 1";
                    $check = mysqli_query($conn, $Q);
                     $row=mysqli_fetch_assoc($check);
                     ?>  
                    <h1><?php echo $row['heading']; ?></h1>
                    <p class="top_paragraph"><?php echo html_entity_decode($row['content']); ?></p>
                    <div class="footer_cta_section_btn_wrapper">
                        <a href="doner.php">Donate</a>
                        <a href="fundraiser.php">Fundraise</a>
                    </div>
                </div>

            </div>
        </div>
    </section>