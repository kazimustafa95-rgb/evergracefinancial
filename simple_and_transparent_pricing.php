<html>

<head>

    <?php $admin_page="0"; include('inc/links.php'); ?>
         <?php
    // DB connection
    // include 'db.php'; // Make sure this is included
    
    $page = 'Pricing';
    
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
    
    <!-- Font Awesome Free CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-something" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Optional H1 Heading Later in Body -->
    <!-- Optional JSON-LD -->
    <?php if (!empty($seo['json_ld'])): ?>
        <script type="application/ld+json">
            <?= $seo['json_ld'] ?>
        </script>
    <?php endif; ?>
    
    
    
             <style>

                /* Global Styles */
                :root {
                    --primary-teal: #5f8f84;
                    --dark-text: #2f4f4f;
                    --light-bg: #fffaf5;
                    --border-color: rgba(0, 0, 0, 0.06);
                }
                
                .helpful-tips-section {
                    background: #FDF3E7;
                    /* Updated Font Family as requested */
                    font-family: var(--font-family) !important;
                }
                
                .round {
                    background: #ffffff;
                    border-radius: 20px;
                    padding: 28px;
                
                    /* ✅ Soft border line */
                    border: 1px solid rgba(0, 0, 0, 0.06);
                
                    /* ✅ Very light premium shadow */
                    box-shadow:
                        0 8px 24px rgba(0, 0, 0, 0.04),
                        inset 0 0 0 1px rgba(255, 255, 255, 0.7);
                }
                
                .round h4,
                .round_2 h4{
                    color: #2f4f4f;
                    margin-bottom: 0px;
                    font-size: 32px;
                    font-weight: 500;
                }
                
                .round_2{
                     background: #fff8f1;
                    border-radius: 20px;
                    padding: 28px;
                    border: 1px solid #ffe3e399;
                    box-shadow: inset 0 0 0 1px #eeeeee99;
                    margin-top: 20px;
                    padding: 28px 28px 10px 28px;
                }
                
                
                .tips-card {
                    background: #ffffff;
                    border-radius: 20px;
                    padding: 28px;
                
                    /* ✅ Soft border line */
                    border: 1px solid rgba(0, 0, 0, 0.06);
                
                    /* ✅ Very light premium shadow */
                    box-shadow:
                        0 8px 24px rgba(0, 0, 0, 0.04),
                        inset 0 0 0 1px rgba(255, 255, 255, 0.7);
                }
                
                .tips-card h4,
                .trust-card h4 {
                    color: #2f4f4f;
                    margin-bottom: 0px;
                    font-size: 32px;
                    font-weight: 500;
                }
                
                .trust-card {
                    background: #fff8f1;
                    border-radius: 20px;
                    padding: 28px;
                    border: 1px solid #ffe3e399;
                    box-shadow: inset 0 0 0 1px #eeeeee99;
                    margin-top: 20px;
                    padding: 28px 28px 10px 28px;
                }
                
                .helpful-tips-section *,
                .helpful-tips-section h2,
                .helpful-tips-section h4,
                .helpful-tips-section h5,
                .helpful-tips-section p,
                .helpful-tips-section strong {
                    font-family: var(--font-family) !important;
                }
                
                .section-title {
                    color: var(--dark-text);
                    margin-bottom: 15px;
                    font-size: 41px;
                    font-weight: 500;
                    color: #2f4f4f;
                    font-family: var(--font4) !important;
                }
                
                .section-subtitle {
                    font-size: 22px;
                    color: #353535;
                    max-width: 820px;
                    /*margin: 0 auto 50px;*/
                    margin-bottom: 50px;
                    line-height: 1.6;
                    font-family: var(--font-family) !important;
                }
                .section-subtitle-2 {
                    font-size: 22px;
                    color: #353535;
                    max-width: 820px;
                    /*margin: 0 auto 50px;*/
                    margin-bottom: 10px;
                    line-height: 1.6;
                    font-family: var(--font-family) !important;
                }
                
                /* Review Process Card */
                .review-wrapper {
                    max-width: 100%;
                    margin: 0 auto;
                    background: #fff;
                    padding: 45px;
                    border-radius: 25px;
                    box-shadow: 0 12px 45px rgba(0, 0, 0, 0.04);
                }
                
                .review-title {
                    font-size: 26px;
                    color: var(--dark-text);
                    margin-bottom: 45px;
                    text-align: center;
                    font-weight: 600;
                }
                
                /* Timeline Styling */
                .review-left {
                    position: relative;
                    padding-left: 0px;
                    margin-bottom: 50px;
                    margin-left: 20px;
                    
                }
                
                /* Dotted line strictly center aligned behind numbers */
                .review-left::before {
                    content: "";
                    position: absolute;
                    left: 87px;
                    top: 220px;
                    bottom: 155px;
                    width: 2px;
                    border-left: 2px dashed #cfd8d3;
                    z-index: 1;
                }
                
                .review-step {
                    display: flex;
                    align-items: flex-start;
                    gap: 25px;
                    margin-bottom: 40px;
                    position: relative;
                    z-index: 2;
                    
                }
                .review-step-2 {
                    display: flex;
                    align-items: flex-start;
                    margin-bottom: 40px;
                    position: relative;
                    z-index: 2;
                    flex-direction: column;
                }
                
                .review-step strong {
                    font-size: 24px;
                    color: var(--dark-text);
                    display: block;
                    margin-bottom: 6px;
                    font-weight: 500;
                }
                
                .review-step p {
                    font-size: 20px;
                    color: #555;
                    margin: 0;
                    line-height: 1.5;
                }
                
                .review-step small {
                    color: #555;
                    font-size: 20px;
                    display: block;
                    margin-top: 6px;
                }
                
                .review-bottom-grid {
                  display: block;              
                  position: relative;
                }
                
                /* ✅ Correct left-right layout */
                .review-bottom-grid_2 .fee-layout {
                  display: flex;
                  gap: 32px;
                  align-items: flex-start;
                }
                
                /* Left card */
                .review-bottom-grid_2 .fee-badge-container {
                  flex: 0 0 320px;
                }
                
                /* Right checklist */
                .review-bottom-grid_2 .pricing-checklist {
                  flex: 1;
                }
                .pricing-checklist{
                    padding-top:50px;
                }
                /* ✅ Mobile */
                @media (max-width: 768px) {
                  .review-bottom-grid_2 .fee-layout {
                    flex-direction: column;
                  }
                
                  .review-bottom-grid_2 .fee-badge-container {
                    width: 100%;
                  }
                }             

                .review-bottom-grid .side-card:first-child {
                  width: 100%;
                  padding: 40px 32px 0px 28px; /* right space for image */
                  background: #e6f2f2;
                  border-radius: 30px 0px 0px 0px;
                  position: relative;
                }
                
                .review-bottom-grid-3 .side-card:first-child {
                  width: 100%;
                  padding: 40px 32px 0px 28px; /* right space for image */
                  background: #e6f2f2;
                  border-radius: 30px 30px 30px 30px;
                  position: relative;
                  margin-top: 20px;
                }
                .rounding {
                    /*margin-right: -15px;*/
                }
                
                .side-card {
                    background: #fff8f1;
                    border-radius: 20px;
                    padding: 22px 0px 22px 22px;
                    border: 1px solid var(--border-color);
                }
                .side-card_2 {
                     display: flex;
                    justify-content: center;
                    background: #fff8f1;
                    border-radius: 0px 0px 30px 40px;
                    padding: 22px 0px 22px 22px;
                    border-left: 1px solid var(--border-color);
                    border-bottom: 1px solid var(--border-color);
                    border-right: 1px solid var(--border-color);
                }
                .side-card_2 .review-step {
                      width: 100%;
                      display: flex;
                      justify-content: center;
                    }
                
                .side-card h5 {
                    color: #2f4f4f;
                    margin-bottom: 0px;
                    font-size: 32px;
                    font-weight: 500;
                }
                
                /* Checkmark List */
                .custom-list {
                    list-style: none;
                    padding: 0;
                    margin-bottom: 25px;
                }
                
                .custom-list li {
                    font-size: 24px;
                    margin-bottom: 14px;
                    color: #444;
                    display: flex;
                    align-items: center;
                    gap: 12px;
                    font-weight: 500;
                }
                
                .custom-list li i {
                    color: var(--primary-teal);
                    font-size: 19px;
                }
                
                /* Verification Items */
                .verify-item {
                    display: flex;
                    gap: 18px;
                    margin-top: 20px;
                    /*background: #fff;*/
                    padding: 18px;
                    border-radius: 18px;
                }
                
                .verify-item .icon {
                    font-size: 26px;
                    background: var(--light-bg);
                    width: 50px;
                    height: 50px;
                    border-radius: 12px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    flex-shrink: 0;
                }
                
                .trust-footer {
                    background: #f1ede4;
                    padding: 20px;
                    border-radius: 16px;
                    border-left: 5px solid var(--primary-teal);
                }
                
                .height-alignment {
                    margin-top: 0px;
                    z-index: 10;
                }
                
                .weidth-spacer {
                    width: 42%;
                }
                
                .weidth-spacer_2{
                    width: 100%;
                }
                
                .icon-text {
                    display: flex;
                    gap: 14px;
                    align-items: center;
                }
                
                .icon-text .icon {
                    font-size: 45px;
                    background: #fff;
                    border-radius: 12px;
                    padding: 10px;
                    line-height: 1;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                }
                
                .icon-text strong {
                    font-size: 24px;
                    font-weight: 500;
                    color: #2f4f4f;
                }
                
                .icon-text p {
                    font-size: 20px;
                    color: #555;
                    margin: 4px 0 0;
                }
                
                .side-card strong {
                    font-size: 23px;
                    font-weight: 500;
                }
                
                .text-center {
                text-align: left !important;
                }
                .text-center-2 {
                text-align: center !important;
                }
                .check_list_container{
                    background-color:#f9ead9;
                    border-radius: 10px;
                    border: solid 1px #eadadc;
                }
                .check_list_top_heading_2{
                    position: relative;
                }
                .check_list_top_heading_2 img{
                    width: 350px;
                }
               .review-bottom-grid .side-card.height-alignment {
                    position: absolute;
                    right: 283px;
                    top: -187px;
                    width: 260px;
                    background: transparent;
                    border: none;
                }
                .review-bottom-grid .side-card.height-alignment img {
                  width: 520px;
                  height: auto;
                  display: block;
                } 
                .check_list_top_heading{
                    position: relative;
                }
                .check_list_top_heading img{
                    width: 600px;
                }
                .check_list_top_heading h2{
                    position: absolute;
                    top:33%;
                    left:10%;
                    color:#fff;
                }
                .info-box {
                    width: 600px;
                }   
                .info-box p {
                    font-size: 24px;
                }
                .info-box-2 {
                    width: 500px;
                }   
                .info-box-2 p {
                    font-size: 24px;
                }
                .pricing-container {
                  max-width: 1100px;
                  margin: 60px auto;
                  padding: 0 20px;
                  font-family: 'Inter', sans-serif;
                }
                
                .pricing-header h1 {
                  font-size: 2.5rem;
                  color: var(--text-dark);
                  margin-bottom: 10px;
                }
                
                .pricing-sub {
                  font-size: 1.2rem;
                  color: var(--text-dark);
                }
                
                .pricing-description {
                  color: var(--text-muted);
                  margin-bottom: 30px;
                }
                
                /* Main Card Layout */
                .pricing-card {
                  background: var(--card-bg);
                  border-radius: 30px;
                  display: flex;
                  position: relative;
                  overflow: visible; /* Allows image to pop out */
                  padding: 50px;
                  margin-top: 50px;
                }
                
                .pricing-text-content {
                  flex: 0 0 65%;
                  z-index: 2;
                }
                
                /* Circular Image Mask (Key Feature) */
                .pricing-image-wrap {
                  position: absolute;
                  right: -20px;
                  top: -50px;
                  width: 45%;
                  height: 120%;
                  display: flex;
                  align-items: center;
                }
                
                .circular-mask {
                  width: 100%;
                  aspect-ratio: 1/1;
                  border-radius: 50%;
                  overflow: hidden;
                  border: 10px solid var(--white);
                  box-shadow: 0 20px 40px rgba(0,0,0,0.1);
                }
                
                .circular-mask img {
                  width: 100%;
                  height: 100%;
                  object-fit: cover;
                }
                
                /* Fee Box Styling */
                .fee-badge-container {
                  width: 350px;
                  background: #fff;
                  border-radius: 18px;
                  border: 1px solid #e9ddd2;
                  text-align: center;
                  overflow: hidden;
                  font-family: inherit;
                }
                
                /* HEADER */
                .fee-header {
                background: #3C6E71; /* green */
                  color: #ffffff;
                  font-size: 20px;
                  font-weight: 600;
                  letter-spacing: 0.5px;
                  padding: 8px 0;
                }
                
                /* BODY */
                .fee-body {
                      padding: 5px 10px 0px;
                }
                
                .fee-main {
                  display: flex;
                  justify-content: center;
                  align-items: baseline;
                  gap: 6px;
                }
                
                .fee-percent {
                  font-size: 70px;
                    font-weight: 500;
                    color: #2f4f4f;
                }
                
                .fee-plus {
                     font-size: 44px;
                    font-weight: 500;
                    color: #2f4f4f;
                    letter-spacing: -1.5px;
                    line-height: 32px;
                    position: relative;
                    top: -20px;
                }
                span.per-donation {
                    font-size: 14px;
                }
                
                .fee-label {
                  font-size: 14px;
                  color: #6b7c80;
                  margin-top: 6px;
                }
                
                /* FOOTER */
                .fee-footer {
                  font-size: 13px;
                  color: #6b7c80;
                  padding: 10px 0 14px;
                }
                
                /* Checklist Styling */
                .pricing-checklist ul {
                  list-style: none;
                  padding: 0;
                }
                
                .pricing-checklist li {
                  margin-bottom: 8px;
                  font-size: 14px;
                  color: var(--text-dark);
                }
                
                .tick {
                  color: var(--accent-teal);
                  margin-right: 10px;
                  font-weight: bold;
                }
                
                /* Responsive Fix */
                @media (max-width: 992px) {
                  .pricing-card {
                    flex-direction: column;
                    padding: 30px;
                }
                  .pricing-image-wrap {
                    position: relative;
                    width: 100%;
                    right: 0;
                    top: 0;
                    margin-top: 30px;
                  }
                }
            
                .pricing-card-wrapper {
                    display: flex; 
                    align-items: flex-start;
                    gap: 40px; 
                    padding: 20px;
                    background: #fff;
                }
                
                .fee-header {
                    background: #5d8a89; /* Teal color matching the image */
                    color: white;
                    padding: 8px;
                    font-size: 0.8rem;
                    font-weight: bold;
                    letter-spacing: 1px;
                }
                .fee-main {
                    display: flex;
                    justify-content: center;
                    align-items: baseline;
                    gap: 5px;
                }
                .per-donation-text {
                    font-size: 0.7rem;
                    color: #94a3b8;
                    font-weight: 400;
                }
                .fee-footer {
                    padding: 10px;
                    font-size: 26px;
                    color: #94a3b8;
                    border-top: 1px solid #f1f5f9;
                }
                /* Checklist Styling */
                .pricing-checklist {
                    flex: 1; 
                }
                .flat-fee-note {
                    font-size: 24px;
                    color: #1e293b;
                    margin-bottom: 20px;
                }
                .checklist-items {
                    list-style: none;
                    padding: 0;
                }
                .checklist-items li {
                    display: flex;
                    align-items: center;
                    margin-bottom: 12px;
                    font-size: 22px;
                    color: #334155;
                    font-weight: 400;
                }
                .tick {
                    color: #5d8a89;
                    margin-right: 12px;
                    font-weight: bold;
                }
                /* Responsive for Mobile */
                @media (max-width: 768px) {
                .pricing-card-wrapper {
                    flex-direction: column;
                    align-items: center;
                    }
                }
                            
                .pricing-card-wrapper {
                    display: flex;
                    align-items: flex-start;
                    gap: 40px;
                    padding: 20px 20px 20px 50px;
                    border-radius: 0px 0px 30px 30px;
                    
                }
                
                /* New Left Column to stack items vertically */
                .pricing-left-column {
                    display: flex;
                    flex-direction: column;
                    gap: 20px; 
                    flex: 0 0 320px; 
                    position: relative;
                }
                
                
                .pricing-left-column::after {
                    content: "";
                    position: absolute;
                    right: 60px;
                    top: 0px;
                    width: 1px;
                    height: 55%;
                    background-color: #e2e8f0; 
                }

                
                .info-box {
                    background-color: #e6f2f2; 
                    padding: 20px;
                    border-radius: 15px;
                    color: #475569;
                    font-size: 0.95rem;
                    line-height: 1.5;
                }
                .pricing-checklist {
                    flex: 1;
                    padding-top: 50px; 
                }
                
                /* Checklist and other styles remain the same as previous */
                .support-container {
                  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                  max-width: 600px; 
                }
                
                .support-header {
                  display: flex;
                  align-items: center;
                  gap: 12px;
                  margin-bottom: 10px;
                }
                
                .heart-circle {
                  width: 40px;
                  height: 40px;
                  background: white; 
                  border-radius: 50%;
                  display: flex;
                  align-items: center;
                  justify-content: center;
                  font-size: 20px;
                  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
                }
                
                .support-title {
                  font-size: 28px;
                  color: #1e293b;
                  margin: 0;
                  font-weight: 600;
                }
                
                /* Neeche wala Box styling */
                .support-card {
                  display: flex;
                  justify-content: space-between;
                  align-items: center;
                  background-color: #eaf6f6;
                  border-radius: 12px;
                  padding: 15px 20px;
                  margin-left: 52px; 
                }
                
                .support-text .main-text {
                  margin: 0;
                  font-size: 0.95rem;
                  color: #334155;
                  font-weight: 500;
                }
                
                .support-text .sub-text {
                  margin: 4px 0 0 0;
                  font-size: 0.85rem;
                  color: #64748b;
                }
                
                /* Toggle Styling */
                .switch {
                  position: relative;
                  display: inline-block;
                  width: 50px;
                  height: 26px;
                }
                
                .switch input { opacity: 0; width: 0; height: 0; }
                
                .slider {
                  position: absolute;
                  cursor: pointer;
                  top: 0; left: 0; right: 0; bottom: 0;
                  background-color: #94a3b8;
                  transition: .4s;
                  border-radius: 34px;
                }
                
                .slider:before {
                  position: absolute;
                  content: "";
                  height: 20px;
                  width: 20px;
                  left: 3px;
                  bottom: 3px;
                  background-color: white;
                  transition: .4s;
                  border-radius: 50%;
                }
                
                input:checked + .slider { background-color: #5d8a89; }
                input:checked + .slider:before { transform: translateX(24px); }
                
                /* Mobile View */
                @media (max-width: 600px) {
                  .support-card {
                    margin-left: 0; 
                    flex-direction: row;
                  }
                }
                
                .support-header {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                    margin-bottom: 12px;
                }
                
                .heart-circle {
                    width: 38px;
                    height: 38px;
                    background: white;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 18px;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                    flex-shrink: 0;
                }
                
                .support-title {
                    font-size: 1.25rem;
                    color: #1e293b;
                    margin: 0;
                    font-weight: 600;
                }
                
                /* Blue Box Content: Downward direction */
                .support-card-main {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                   /* Light blue color from image */
                    border-radius: 12px;
                        padding: 16px 20px 16px 50px;
                    margin-left: 0; /* Aligning with the whole container */
                }
                
                .support-content-left {
                    display: flex;
                    flex-direction: column; /* Directions text downwards */
                    gap: 4px;
                }
                
                .main-text {
                    margin: 0;
                    font-size: 24px;
                    font-weight: 400;
                    color: #000000;
                }
                
                .sub-text {
                    margin: 0;
                    font-size: 24px;
                    font-weight: 400;
                    color: #000000;
                }
                
                /* Toggle Switch Styling */
                .switch {
                    position: relative;
                    display: inline-block;
                    width: 48px;
                    height: 24px;
                }
                
                .switch input { opacity: 0; width: 0; height: 0; }
                
                .slider {
                    position: absolute;
                    cursor: pointer;
                    top: 0; left: 0; right: 0; bottom: 0;
                    background-color: #cbd5e1;
                    transition: .4s;
                    border-radius: 34px;
                }
                
                .slider:before {
                    position: absolute;
                    content: "";
                    height: 18px;
                    width: 18px;
                    left: 3px;
                    bottom: 3px;
                    background-color: white;
                    transition: .4s;
                    border-radius: 50%;
                }
                
                input:checked + .slider {
                    background-color: #5d8a89; /* Greenish teal from image */
                }
                
                input:checked + .slider:before {
                    transform: translateX(24px);
                }
                .info-box-4 {
                    margin: 10px auto 0;
                    color: #353535;
                    width: 100%;
                    font-family: var(--font-family);
                    font-size: 40px;
                    text-align: center;
                    font-weight: 500;
                }   
                span.other-payment-text-2 {
                    color: #1e293b;
                    font-size: 24px;
                    font-weight: 700;
                    letter-spacing: 0.2px;
                    line-height: 1.2;
                }     
                  /* Main Section Title */
                .security-main-title {
                    font-size: 1.8rem;
                    color: #1e293b;
                    font-weight: 600;
                    margin-bottom: 30px;
                }
                /* Individual Card Styling */
                .security-card {
                    background-color: #eaf6f6; /* Image wala light blue color */
                    border-radius: 12px;
                    padding: 12px 15px;
                    height: 100%;
                    transition: transform 0.2s;
                }
                .security-card:hover {
                    transform: translateY(-3px);
                }
                /* Icon Container */
                .security-icon-wrapper {
                    width: 45px;
                    height: 45px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin-right: 12px;
                    flex-shrink: 0;
                }
                
                /* Text Container inside Card */
                .security-text {
                    display: flex;
                    flex-direction: column;
                    line-height: 1.2;
                }
                
                .security-text strong {
                    font-size: 0.95rem;
                    color: #334155;
                    text-transform: uppercase;
                    font-weight: 700;
                }
                
                .security-text span {
                    font-size: 0.85rem;
                    color: #64748b;
                }
                
                .section-subtitle-2 strong {
                    font-size: 25px;
                }
                
                /* Mobile responsiveness adjustment */
                @media (max-width: 768px) {
                    .security-card {
                        margin-bottom: 10px;
                    }
                }
                .security-card {
                    background-color: #eaf6f6;
                    border-radius: 12px;
                    padding: 15px;
                    height: 100%;
                    min-height: 80px; 
                }
                
                .icon-text {
                    text-align: left; 
                }
                
                .icon {
                    font-size: 28px;
                    display: flex;
                    align-items: center;
                }
                
                .security-card strong {
                    /*font-size: 0.9rem;*/
                    line-height: 1.2;
                }
                
                .security-card p {
                    /*font-size: 0.8rem;*/
                    color: #64748b;
                    line-height: 1.2;
                }
                .payment-methods-wrapper {
                    gap: 15px; 
                    padding: 10px 20px;
                    border-radius: 50px; 
                    display: inline-flex; 
                    justify-content: center;
                }
                
                .payment-logo {
                  height: 45px; 
                  width: auto;
                  object-fit: contain;
                  opacity: 0.8; 
                  transition: opacity 0.3s ease;
                }
                
                .payment-logo:hover {
                  opacity: 1; 
                }
                
                .payment-logo.stripe {
                  height: 45px;
                }
                
                .plus-icon {
                  color: #cbd5e1; 
                  font-size: 18px;
                  font-weight: 300;
                  margin-top: -2px; 
                }
                .other-payment-group {
                  display: flex;
                  flex-direction: column; 
                  justify-content: center;
                }
                
                .other-payment-text {
                  color: #1e293b;
                  font-size: 14px;
                  font-weight: 500; 
                  letter-spacing: 0.2px;
                  line-height: 1.2;
                }
                
                .extra-words {
                  color: #94a3b8; 
                  font-size: 11px;
                  font-weight: 400;
                  text-transform: uppercase;
                  letter-spacing: 0.5px;
                }
                
                /* Common Container (Alignment Fix) */
                .payment-methods-wrapper {
                  display: flex;
                  align-items: center;
                  gap: 20px;
                  padding: 12px 25px;
                  border-radius: 12px;
                }
                .image-1{
                    width: 70px;
                }
                /* Mobile Friendly */
                @media (max-width: 576px) {
                  .payment-methods-wrapper {
                    justify-content: center;
                    width: 100%;
                    border-radius: 15px;
                  }
                }
                
                /* Mobile and Laptop responsive fixes */
                @media (min-width: 851px) and (max-width: 1200px) {
                    .height-alignment {
                        margin-top: -150px;
                    }
                    .check_list_top_heading img{
                    width: 500px;
                }
                .check_list_top_heading h2{
                    position: absolute;
                    top:40%;
                    left:20%;
                    color:#fff;
                    font-size: 22px !important;
                }
                }
                
                @media (max-width: 850px) {
                
                    /* Mobile par padding aur margin fix */
                    .trust-card {
                        padding: 20px 5px 10px 5px !important;
                    }
                
                    .height-alignment {
                        margin-top: -20px !important;
                        margin-right: 0 !important;
                        z-index: 10;
                    }
                
                    .review-bottom-grid {
                        display: flex;
                        flex-direction: column;
                        
                    }
                
                    .rounding {
                        margin-right: 0 !important;
                        margin-bottom: 20px;
                    }
                
                    .weidth-spacer {
                        width: 100% !important;
                        
                    }
                
                    .review-left {
                        margin-left: 10px;
                        
                    }
                
                    .review-left::before {
                        left: 29px;
                        
                    }
                
                    .review-step span {
                        width: 45px;
                        height: 45px;
                        font-size: 16px;
                    }
                    .check_list_top_heading img{
                    width: 400px;
                    }
                    .check_list_top_heading h2{
                    position: absolute;
                    top:33%;
                    left:10%;
                    color:#fff;
                    font-size: 15px !important;
                     }
                }
                
                /* Mobile Responsive */
                @media (max-width: 850px) {
                        .review-bottom-grid {
                            grid-template-columns: 1fr;
                        }
                    
                        .review-wrapper {
                            padding: 25px;
                        }
                    
                        /*.review-left { padding-left: 45px; }*/
                        .review-left::before {
                            left: 50px;
                            top: 160px;
                            bottom: 225px;
                        }
                    
                        .review-step span {
                            width: 36px;
                            height: 36px;
                            font-size: 15px;
                        }
                        .review-step p {
                            max-width: 300px;
                            font-size: 20px;
                            color: #555;
                            margin: 0;
                            line-height: 1.5;
                        }
                        .fee-badge-container {
                             width: 320px;
                        }
                        .section-title {
                               font-size: 30px;

                        }
                    }
                
                
                @media (max-width: 1200px) {
                  .review-bottom-grid .side-card:first-child {
                    padding-right: 260px;
                  }
                
                  .review-bottom-grid .side-card.height-alignment {
                    right: 20px;
                    top: -40px;
                    width: 220px;
                  }
                }
                
                
                @media (max-width: 850px) {
                
                  .review-bottom-grid {
                    display: flex;
                    flex-direction: column;
                  }
                
                  .review-bottom-grid .side-card.height-alignment {
                    position: static;        
                    width: 100%;
                    margin-top: 20px;
                    text-align: center;
                  }
                
                  .review-bottom-grid .side-card.height-alignment img {
                    width: 280px;
                    margin: 0 auto;
                  }
                
                  .review-bottom-grid .side-card:first-child {
                    padding: 25px;
                  }
                }
                                
                @media (max-width: 850px) {
                  .review-step-text p {
                    font-size: 18px;
                    line-height: 1.5;
                    }
                }
                           
                @media (max-width: 992px) {
                    .pricing-left-column {
                        max-width: 100%; 
                        flex: 0 0 100%;
                        padding-bottom: 20px;
                        border-bottom: 1px solid #e2e8f0; 
                    }
                
                    .pricing-left-column::after {
                        display: none; 
                    }
                    .pricing-card-wrapper {
                        display: flex;
                        align-items: flex-start;
                        gap: 40px;
                        padding: 20px 20px 20px 50px;
                        border-radius: 0px 0px 30px 30px;
                        }
                    .review-bottom-grid-3 .side-card:first-child {
                        padding: 20px 20px 0px 20px;
                        }
                    .support-card-main {
                        display: block; /* ya unset */
                        }
                    .review-step-2 {
                     margin-bottom: 1px; 
                        }
                }
                
                /* Mobile Screens */
                @media (max-width: 576px) {
                    .pricing-left-column {
                        gap: 15px;
                        padding-right: 0;
                        text-align: center; /* Mobile par text center behtar lagta hai */
                    }
                    
                    
                    .pricing-left-column .security-card, 
                    .pricing-left-column .info-box {
                        justify-content: center;
                    }
                            .pricing-card-wrapper {
                 
                        padding: 20px 20px 20px 20px;
                          
                }
                .info-box-2 {
                    width: 300px;
                }
                }
                @media (max-width: 1200px) {
                    .review-bottom-grid .side-card.height-alignment {
                        right: 102px;
                        top: 126px;
                        width: 220px;
                    }
                    .review-bottom-grid .side-card.height-alignment img {
                    width: 300px;
                    height: auto;
                    display: block;
                }
                }
                .inline-icon{
                    width: 150px;
                    height: 59px;
                    display: inline-block;
                    vertical-align: middle;
                    margin-right: 13px;
                    margin-top: -6px;
                    margin-left: 2px;
                }
                       
                                
                </style>
    
    
        </head>

        <body style="background: #FDF3E7;">
            <?php include('inc/header.php'); ?>
            <?php /*
            $query = "SELECT * FROM how_we_protect_doners LIMIT 1";
            $result = mysqli_query($conn, $query);
            $tips = mysqli_fetch_assoc($result);
            */ ?>
            <?php
function allow_bold_only($html) {
    $html = (string)$html;

    // only allow <b> and <strong>, everything else removed
    $safe = strip_tags($html, '<b><strong>');

    // normalize b -> strong (optional)
    $safe = str_ireplace(['<b>', '</b>'], ['<strong>', '</strong>'], $safe);

    return $safe;
}
?>
    <section class="Top_banner_for_inner_pages">
        <div class="container-xl">
            <div class="row">
                <div class="col-12">
                    <h1>
                        <span class="text-white"><?= htmlspecialchars($tips['white_heading'] ?? 'Pricing') ?> </span>
                        <?= htmlspecialchars($tips['yellow_heading'] ?? '') ?>
                    </h1>
                    <p><?= htmlspecialchars($tips['main_content'] ?? '') ?></p>
                </div>
            </div>
        </div>
    </section>
    <!--            <section class="Top_banner_for_inner_pages">-->
    <!--                <div class="container-xl">-->
    <!--                    <div class="row">-->
    <!--                        <div class="col-12">-->
    <!--                            <h1>-->
    <!--                                <span class="text-white"><?= htmlspecialchars($tips['white_heading'] ?? 'Tips for') ?> </span>-->
    <!--                                <?= htmlspecialchars($tips['yellow_heading'] ?? 'Donors') ?>-->
    <!--                            </h1>-->
    <!--                            <p><?= htmlspecialchars($tips['main_content'] ?? '') ?></p>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </section>-->

    <!--        <section class="helpful-tips-section py-5">-->
    <!--             <div class="container-xl">-->

    <!--                    <div class="text-center">-->
    <!--                        <h2 class="section-title">Simple and Transparent Pricing</h2>-->
    <!--                            <p class="section-subtitle-2">EverGrace charges <strong>3% + $0.50</strong> per donation.</p>-->
    <!--                            <p class="section-subtitle">-->
    <!--                              This covers <strong>secure payment processing</strong> plus our bill and creditor verification process.-->
    <!--                            </p>-->
    <!--                    </div>-->

    <!--        <div class="">-->
    <!--                <div class="review-bottom-grid">-->
    <!--                    <div class="side-card rounding">-->
    <!--                        <div class="review-step review-step-text">-->
    <!--                            <div class="info-box">-->
    <!--                                <p>-->
    <!--                                  EverGrace ensures that funds are secured and sent directly to creditors.Our flat platform fee covers our bill verification process, ensuring payments go to verified bills only.-->
    <!--                                </p>-->
    <!--                            </div>-->
    <!--                        </div>-->
    <!--                    </div>-->

    <!--                    <div class="side-card height-alignment" >-->
    <!--                        <div class="check_list_top_heading_2">-->
    <!--                            <img src="assets/images/simple_and_transparent_pricing_banner.png">-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                </div>-->
                    
    <!--            <div class="pricing-card-wrapper">-->
    <!--                <div class="pricing-left-column">-->
            
    <!--                    <div class="fee-badge-container">-->
    <!--                        <div class="fee-header">PLATFORM FEE</div>-->
    <!--                        <div class="fee-body">-->
    <!--                            <div class="fee-main">-->
    <!--                                <span class="fee-percent">3%</span>-->
    <!--                                <span class="fee-plus">-->
    <!--                                    + $0.50<br>-->
    <!--                                    <span class="per-donation-text">Per Donation</span>-->
    <!--                                </span>-->
    <!--                            </div>-->
    <!--                        </div>-->
    <!--                        <div class="fee-footer">Per Donation</div>-->
    <!--                    </div>-->
    
    <!--                    <div class="info-box-2">-->
    <!--                        <p>-->
    <!--                            Payments process is typically around 2.9% + $0.30per donation EverGrace charges 3% + $0.50 to keep payments secure and fund oil.-->
                               
    <!--                        </p>-->
    <!--                    </div>-->
    <!--                 </div>-->
    
    <!--                <div class="pricing-checklist">-->
                            <!--    <p class="flat-fee-note">A <strong>flat 5% fee</strong> is applied to each donation.</p>-->
    <!--                    <ul class="checklist-items">-->
    <!--                        <li><span class="tick">✔</span> Payment processing is typically around</li>-->
    <!--                        <li><span class="tick">✔</span> <strong>2.9% + $0.30</strong> per donation.</li>-->
    <!--                        <li><span class="tick">✔</span> <strong>Specialist review</strong> of fundraiser details.</li>-->
    <!--                        <li><span class="tick">✔</span> Bill verification before a fundraiser goes <strong>live</strong></li>-->
    <!--                        <li><span class="tick">✔</span> <strong>Direct payments</strong> to verified creditors</li>-->
    <!--                        <li><span class="tick">✔</span> Secure payment processing + fraud prevention</li>-->
    <!--                    </ul>-->
    <!--                </div>-->
    <!--            </div>-->
            
            
    <!--            <div class="review-bottom-grid-3">-->
    <!--                <div class="side-card rounding">-->
    <!--                    <div class="review-step-2 review-step-text">-->
                            
    <!--                        <div class="support-header">-->
    <!--                            <div class="heart-circle">❤️</div>-->
    <!--                            <h3 class="support-title">Support EverGrace (Optional)</h3>-->
    <!--                        </div>-->
                
    <!--                        <div class="support-card-main">-->
    <!--                            <div class="support-content-left">-->
    <!--                                <p class="main-text">-->
    <!--                                    EverGrace is built to reduce fraud and protect donors.-->
    <!--                                </p>-->
    <!--                                <p class="sub-text">-->
    <!--                                    Tips help support specialists who verify bills and platform security.-->
    <!--                                </p>-->
    <!--                            </div>-->
                                
    <!--                            <div class="support-content-right">-->
    <!--                                <label class="switch">-->
    <!--                                    <input type="checkbox" checked>-->
                                        
    <!--                                </label>-->
    <!--                            </div>-->
    <!--                        </div>-->
                
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->

    <!--        <div class="container my-5">-->
    <!--            <div class="info-box-4">-->
    <!--            <p>-->
    <!--               Security Features & Trust Partners-->
                   
    <!--            </p>-->
    <!--        </div>-->
    
    <!--        <div class="row g-3 justify-content-center">-->
    <!--            <div class="col-md-3">-->
    <!--                <div class="security-card d-flex align-items-center justify-content-center">-->
    <!--                    <div class="icon-text d-flex align-items-center">-->
    <!--                        <div class="image-1">-->
    <!--                         <img src="assets/images/SSL (1).png">-->
    <!--                         </div>-->
    <!--                        <div>-->
    <!--                            <strong class="d-block">SSL/TLS</strong>-->
    <!--                            <p class="mb-0">Encryption</p>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
            
    <!--            <div class="col-md-3">-->
    <!--                <div class="security-card d-flex align-items-center justify-content-center">-->
    <!--                    <div class="icon-text d-flex align-items-center">-->
    <!--                        <div class="image-1">-->
    <!--                         <img src="assets/images/PCI.png">-->
    <!--                         </div>-->
    <!--                        <div>-->
    <!--                            <strong class="d-block">PCI DSS</strong>-->
    <!--                            <p class="mb-0">Compliance</p>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
            
    <!--            <div class="col-md-3">-->
    <!--                <div class="security-card d-flex align-items-center justify-content-center">-->
    <!--                    <div class="icon-text d-flex align-items-center">-->
    <!--                        <div class="image-1">-->
    <!--                         <img src="assets/images/Regular.png">-->
    <!--                         </div>-->
    <!--                        <div>-->
    <!--                            <strong class="d-block">Regular</strong>-->
    <!--                            <p class="mb-0">Security Audits</p>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
            
    <!--            <div class="col-md-3">-->
    <!--                <div class="security-card d-flex align-items-center justify-content-center">-->
    <!--                    <div class="icon-text d-flex align-items-center">-->
    <!--                        <div class="image-1">-->
    <!--                         <img src="assets/images/Verified.png">-->
    <!--                         </div>-->
    <!--                        <div>-->
    <!--                            <strong class="d-block">Verified</strong>-->
    <!--                            <p class="mb-0">Payments</p>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    
    
    <!--    </div>-->
    <!--            <div class="container my-4">-->
    <!--              <div class="payment-methods-wrapper d-flex align-items-center flex-wrap">-->
                    
    <!--                    <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" -->
    <!--                         alt="PayPal" -->
    <!--                         class="payment-logo paypal">-->
    <!--                    <span class="plus-icon">+</span>-->
    <!--                    <img src="https://upload.wikimedia.org/wikipedia/commons/b/ba/Stripe_Logo%2C_revised_2016.svg" -->
    <!--                         alt="Stripe" -->
    <!--                         class="payment-logo stripe">-->
    <!--                    <span class="plus-icon">+</span>-->
    <!--                    <span class="other-payment-text-2">Braintree </span>-->
    <!--                    <div class="other-payment-group">-->
                         
    <!--                      <span class="other-payment-text"> & Other</span>-->
    <!--                      <span class="extra-words">Payment Gateways</span>-->
    <!--                    </div>-->
                
    <!--              </div>-->
    <!--            </div>-->
    <!--                        <div class="footer_cta_section_btn_wrapper text-center-2 mb-5 mt-5">-->
    <!--                             <a href="#">Begin Your Fundraiser</a>-->
    <!--                        </div>    -->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    <?php
// Fetch the single row (id=1) from your table
$tips = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM content_pricing_page WHERE id=1 LIMIT 1"));
?>
    
    

<section class="helpful-tips-section py-5">
    <div class="container-xl">
        <div class="text-center">
            <h2 class="section-title"><?= htmlspecialchars($tips['pricing_title'] ?? 'Simple and Transparent Pricing') ?></h2>
            <!--<p class="section-subtitle-2"><?= htmlspecialchars($tips['pricing_subtitle_line1'] ?? 'EverGrace charges 3% + $0.50 per donation.') ?></p>-->
            <p class="section-subtitle-2">
  <?= allow_bold_only($tips['pricing_subtitle_line1'] ?? 'EverGrace charges 3% + $0.50 per donation.') ?>
</p>
            <p class="section-subtitle"><?= htmlspecialchars($tips['pricing_subtitle_line2'] ?? 'This covers secure payment processing plus our bill and creditor verification process.') ?></p>
        </div>

        <!--<div class="review-bottom-grid">-->
        <!--    <div class="side-card rounding">-->
        <!--        <div class="review-step review-step-text">-->
        <!--            <div class="info-box">-->
        <!--                <p><?= htmlspecialchars($tips['card_info_box_text'] ?? 'EverGrace ensures that funds are secured and sent directly to creditors...') ?></p>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->

        <!--    <div class="side-card height-alignment">-->
        <!--        <div class="check_list_top_heading_2">-->
        <!--            <img src="<?= htmlspecialchars($tips['mascot_image_path'] ?? 'assets/images/simple_and_transparent_pricing_banner.png') ?>" alt="Mascot">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->
        <div class="review-bottom-grid">
    <div class="side-card rounding">
        <div class="review-step review-step-text">
            <div class="info-box">
                <p><?= htmlspecialchars($tips['hero_blue_box_text'] ?? 'Default text agar database khali ho...') ?></p>
            </div>
        </div>
    </div>

    <div class="side-card height-alignment">
        <div class="check_list_top_heading_2">
            <img src="<?= htmlspecialchars($tips['mascot_image_path'] ?? 'assets/images/default_mascot.png') ?>" alt="Mascot">
        </div>
    </div>
</div>

        <div class="pricing-card-wrapper">
            <div class="pricing-left-column">
                <div class="fee-badge-container">
                    <div class="fee-header"><?= htmlspecialchars($tips['card_fee_label'] ?? 'PLATFORM FEE') ?></div>
                    <div class="fee-body">
                        <div class="fee-main">
                            <span class="fee-percent"><?= htmlspecialchars($tips['card_percent'] ?? '3%') ?></span>
                            <span class="fee-plus">
                                <?= htmlspecialchars($tips['card_flat_fee'] ?? '+ $0.50') ?><br>
                                <span class="per-donation-text"><?= htmlspecialchars($tips['card_footer_label'] ?? 'Per Donation') ?></span>
                            </span>
                        </div>
                    </div>
                    <div class="fee-footer"><?= htmlspecialchars($tips['card_footer_label'] ?? 'Per Donation') ?></div>
                </div>

                <div class="info-box-2">
                    <p><?= htmlspecialchars($tips['card_info_box_text'] ?? '') ?></p>
                </div>
            </div>

            <div class="pricing-checklist">
                <ul class="checklist-items">
                    <?php for($i=1; $i<=6; $i++): ?>
                        <?php if(!empty($tips["tick_$i"])): ?>
                            <li><span class="tick">✔</span> <?= htmlspecialchars($tips["tick_$i"]) ?></li>
                        <?php endif; ?>
                    <?php endfor; ?>
                </ul>
            </div>
        </div>

        <!-- Support Section -->
        <div class="review-bottom-grid-3">
            <div class="side-card rounding">
                <div class="review-step-2 review-step-text">
                    <div class="support-header">
                        <div class="heart-circle">❤️</div>
                        <h3 class="support-title"><?= htmlspecialchars($tips['support_heading'] ?? 'Support EverGrace (Optional)') ?></h3>
                    </div>

                    <div class="support-card-main">
                   <div class="support-content-left">
    <?php
        $main = $tips['support_desc_main'] ?? '';
        
        // Step 1: Pehle image tag ko ek variable mein rakhein
        $img = '<img src="../assets/images/Gemini_Generated_Image_qr9gldqr9gldqr9g-removebg-preview.png" class="inline-icon" alt="">';
        
        // Step 2: "donors" word ko find karein aur uske foran baad image laga dein
        // Hum yahan trim() use kar rahe hain taake koi extra hidden space ya character na rahe
        $main = trim($main);
        $finalText = preg_replace('/\bdonors\b/i', 'donors ' . $img, $main);
    ?>
    
    <p class="main-text"><?= $finalText ?></p>
    
    <p class="sub-text"><?= htmlspecialchars($tips['support_desc_sub'] ?? '') ?></p>
</div>
                        <div class="support-content-right">
                            <label class="switch">
                                <input type="checkbox" checked>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Security Section -->
        <div class="container my-5">
            <div class="info-box-4">
                <p><?= htmlspecialchars($tips['sec_title'] ?? 'Security Features & Trust Partners') ?></p>
            </div>

            <div class="row g-3 justify-content-center">
                <?php for($j=1; $j<=4; $j++): ?>
                    <div class="col-md-3">
                        <div class="security-card d-flex align-items-center justify-content-center">
                            <div class="icon-text d-flex align-items-center">
                                <div class="image-1">
                                    <img src="<?= htmlspecialchars($tips["sec{$j}_icon"] ?? 'assets/images/default.png') ?>" alt="<?= htmlspecialchars($tips["sec{$j}_name"] ?? '') ?>">
                                </div>
                                <div>
                                    <strong class="d-block"><?= htmlspecialchars($tips["sec{$j}_name"] ?? '') ?></strong>
                                    <p class="mb-0"><?= htmlspecialchars($tips["sec{$j}_desc"] ?? '') ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- Payment Logos -->
        <div class="container my-4">
            <div class="payment-methods-wrapper d-flex align-items-center flex-wrap">
                <?php if(!empty($tips['paypal_logo_url'])): ?>
                    <img src="<?= htmlspecialchars($tips['paypal_logo_url']) ?>" alt="PayPal" class="payment-logo paypal">
                    <span class="plus-icon">+</span>
                <?php endif; ?>

                <?php if(!empty($tips['stripe_logo_url'])): ?>
                    <img src="<?= htmlspecialchars($tips['stripe_logo_url']) ?>" alt="Stripe" class="payment-logo stripe">
                    <span class="plus-icon">+</span>
                <?php endif; ?>

                <?php if(!empty($tips['braintree_text'])): ?>
                    <span class="other-payment-text-2"><?= htmlspecialchars($tips['braintree_text']) ?></span>
                    <!--<span class="plus-icon">+</span>-->
                <?php endif; ?>

                <?php if(!empty($tips['other_gateways_text'])): ?>
                    <!--<div class="other-payment-group">-->
                    <!--    <span class="other-payment-text"><?= htmlspecialchars($tips['other_gateways_text']) ?></span>-->
                    <!--</div>-->
                    <div class="other-payment-group">
                         
                          <span class="other-payment-text"> & Other</span>
                          <span class="extra-words">Payment Gateways</span>
                        </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Footer CTA -->
        <!-- <div class="footer_cta_section_btn_wrapper text-center-2 mb-5 mt-5">
            <a href="<?= htmlspecialchars($tips['cta_url'] ?? '#') ?>"><?= htmlspecialchars($tips['cta_text'] ?? 'Begin Your Fundraiser') ?></a>
        </div> -->
    </div>
</section>


    <?php include('inc/footer_top.php'); ?>
    <?php include('inc/footer.php'); ?>
    <?php include('inc/footer_links.php'); ?>
    <?php


    if (isset($_SESSION['user']) && $_SESSION['user']['IsVerify'] == 'No') {
    ?>
        <script>
            $(document).ready(function() {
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
    }

    ?>
</body>

</html>