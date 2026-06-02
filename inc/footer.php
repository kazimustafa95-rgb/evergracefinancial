<?php
// $conn is your existing mysqli connection (utf8mb4 set)

$slug = 'footer';

// Fetch JSON
$stmt = $conn->prepare('SELECT items_json FROM nav_menus WHERE slug=? LIMIT 1');
$stmt->bind_param('s', $slug);
$stmt->execute();
$stmt->bind_result($items_json);
$found = $stmt->fetch();
$stmt->close();

$data = $found ? json_decode($items_json, true) : ['columns'=>[], 'social'=>['items'=>[]]];
$columns = isset($data['columns']) && is_array($data['columns']) ? $data['columns'] : [];
$social  = (isset($data['social']['items']) && is_array($data['social']['items'])) ? $data['social']['items'] : [];
if (!function_exists('h')) {
    function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
}
?>
<footer id="Main_footer_one">
    <div class="container-xl">
        <div class="top-section">
            <div class="row">
                <div class="col-xxl-2 col-xl-2 col-lg-2 col-sm-2">
                    <div class="footer_logo_wrapper">
                        <img src="assets/images/logo.svg" alt="" class="footer-main-logo">
                    </div>
                </div>
                <?php foreach ($columns as $footerKey => $col): ?>
                    <?php $colWidth = ($footerKey == 2 ? "3" : "2") ?>
                    <div class="col-xxl-<?= $colWidth ?> col-xl-<?= $colWidth ?> col-lg-<?= $colWidth ?>  col-sm-<?= $colWidth ?>">
                        <h3 class="footer_small_headers"><?= h($col['title'] ?? '') ?></h3>
                        <?php if (!empty($col['links']) && is_array($col['links'])): ?>
                            <ul class="footer_menu_items">
                                <?php foreach ($col['links'] as $lnk): ?>
                                    <li><a href="<?= h($lnk['url'] ?? '#') ?>"><?= h($lnk['label'] ?? '') ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <div class="col-xxl-2 col-xl-2 col-lg-2  col-sm-2">
                    <ul class="footer_social_links">
                        <?php foreach ($social as $s): ?>
                            <li><a href="<?= h($s['url'] ?? '#') ?>"><i class="<?= h($s['icon'] ?? '') ?>"></i></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="bottom-section">
            <div class="row">
                <div class="col-xxl-6">
                    <p class="copy_right_text">© Copyright <?php echo date('Y'); ?>. EverGrace</p>
                </div>
                <div class="col-xxl-6">
                    <ul class="footer_bottom_menu_items">
                        <li><a href="terms.php">Terms</a></li>
                        <li><a href="privacy_notice.php">Privacy Notice</a></li>
                        <li><a href="">Legal</a></li>
                        <li><a href="">Website Help</a></li>
                        <li><a href="cookie-policy.php">Cookies Policy</a></li>
                    </ul>
                </div>
            </div>
        </div>
   
    </div>
    </footer>
    <!-- Modal -->


    <!-- Add this at the very end, before closing body -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.footer_menu_items li a').each(function() {
        if ($(this).text().trim() === "Company Login") {
            $(this).parent('li').css({
                'border-top': '1px solid #e3af73',
                'padding-top': '5px',
                'margin-top': '5px'
            });
        }
    });
});
</script>

