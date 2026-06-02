<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Dashboard | Evergrace</title>
        <?php include('inc/links.php'); ?>
                           <?php
             
                if (userHasPermission($userId, 'Manage CMS', $conn)){
                  
                }else{
                    echo "<script> window.location='index.php'; </script>";
                }
                ?>
        <style>
            .page_content_wrapper img{
                width:600px;
                height: 400px;
                object-fit: contain;
                object-position:  center center;
            }
        </style>
        <style>
            /* body{font:14px/1.4 system-ui,-apple-system,Segoe UI,Roboto,Arial;max-width:1000px;margin:20px auto;padding:0 12px}
            .row{display:flex;gap:10px;align-items:center;margin:8px 0} */
            .row label{width:140px;color:#444}
            .row input[type=text]{flex:1;padding:6px;border:1px solid #cfcfcf;border-radius:4px}
            .grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:12px}
            .card{border:1px solid #e2e2e2;border-radius:6px;background:#fff}
            .card-hd{display:flex;justify-content:space-between;align-items:center;background:#fafafa;border-bottom:1px solid #eee;padding:8px}
            .title{font-weight:600}
            .fields{padding:8px;display:grid;grid-template-columns:1fr 1fr;gap:10px}
            .fields .cell{display:flex;flex-direction:column;gap:6px}
            .items{padding:8px;border-top:1px dashed #eee;background:#fcfcfc}
            .items h4{margin:0 0 6px;font-size:13px;color:#444}
            .item-row{display:flex;gap:8px;align-items:center;margin-bottom:6px}
            .item-row input{flex:1;padding:6px;border:1px solid #cfcfcf;border-radius:4px}
            .btn{padding:6px 10px;border:1px solid #bbb;background:#f8f8f8;border-radius:4px;cursor:pointer}
            .btn-primary{background:#1e88e5;color:#fff;border-color:#1976d2}
            .btn-ghost{background:transparent;border:none;color:#1e88e5;cursor:pointer;padding:0 4px}
            .error{color:#c62828;font-weight:600;margin-right:auto}
            .thumb{width:100%;max-width:220px;aspect-ratio:4/3;object-fit:cover;border:1px solid #ddd;border-radius:4px;background:#f8f8f8}
            .hint{font-size:12px;color:#666}
            .json{width:100%;font-family:ui-monospace,Menlo,Consolas,monospace}
        </style>
    </head>

    <body>

        <!-- Top Bar Start -->
        <?php include('inc/topbar.php'); ?>
        <!-- Top Bar End -->
        <div class="page-wrapper-img">
            <div class="page-wrapper-img-inner">
                <div class="sidebar-user media">                    
                                    <?php 
                        if($_SESSION['user']['image']){
                            ?>
                                <img src="assets/images/users/<?php echo $_SESSION['user']['image'] ?>" alt="user" class="rounded-circle img-thumbnail mb-1">
                            <?php
                        }else{
                            ?>
                                <img src="assets/images/users/user-4.jpg" alt="user" class="rounded-circle img-thumbnail mb-1">
                            <?php
                        }
                    ?>    
                    <span class="online-icon"><i class="mdi mdi-record text-success"></i></span>
                    <div class="media-body">
                        <h5 class="text-light"><?php echo $_SESSION['user']['fname']." ".$_SESSION['user']['lname']; ?> </h5>
                        <ul class="list-unstyled list-inline mb-0 mt-2">
                            <li class="list-inline-item">
                                <a  data-toggle="tooltip" title="Profile" href="edit-user.php?id=<?php echo $_SESSION['user']['id'] ?>" class=""><i class="mdi mdi-account text-light"></i></a>
                            </li>

                            <li class="list-inline-item">
                                <a data-toggle="tooltip" title="Logout" href="logout.php" class=""><i class="mdi mdi-power text-danger"></i></a>
                            </li>
                        </ul>
                    </div>                    
                </div>
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            
                            <h4 class="page-title mb-2"><i class="mdi mdi-monitor mr-2"></i>Dashboard</h4>  
                            <div class="">
                                <ol class="breadcrumb">
   
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>

                                </ol>
                            </div>                                      
                        </div>
                    </div>
                </div>
                <!-- end page title end breadcrumb -->
            </div>
        </div>
        
        <div class="page-wrapper page_content_wrapper">
            <div class="page-wrapper-inner">

                <!-- Left Sidenav -->
                <?php include('inc/left_sidebar.php'); ?>
                <!-- end left-sidenav-->
                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                         <div class="row justify-content-center align-items-center">
                            <!-- FAQ List Table -->
                            <div class="col-12 mt-4">
                                <?php

                                    $slug = 'bill_priority';
                                    $stmt = $conn->prepare('SELECT items_json FROM nav_menus WHERE slug=? LIMIT 1');
                                    $stmt->bind_param('s', $slug);
                                    $stmt->execute();
                                    $stmt->bind_result($json);
                                    $found = $stmt->fetch();
                                    $stmt->close();

                                    $default = [
                                    'heading' => 'Bill-type Priority',
                                    'subheading' => '',
                                    'groups' => [
                                        ['key'=>'medical',  'title'=>'Medical',         'items'=>['Cancer','Accidents','Prescriptions'], 'images'=>['before'=>'../assets/images/medical.png','after'=>'../assets/images/game-icons_medical-drip_after.png']],
                                        ['key'=>'living',   'title'=>'Living Expenses', 'items'=>['Home','Car','Utilities'],             'images'=>['before'=>'../assets/images/living_expenses.png','after'=>'../assets/images/game-icons_medical-dripliving_after.png']],
                                        ['key'=>'memorial', 'title'=>'Memorial',        'items'=>['Funeral','Burial Plot','Casket'],     'images'=>['before'=>'../assets/images/memorial.png','after'=>'../assets/images/game-icons_medical-drip_memorial_after.png']],
                                        ['key'=>'schooling', 'title'=>'Schooling',        'items'=>['College','Private','Academy'],     'images'=>['before'=>'../assets/images/schooling.png','after'=>'../assets/images/schooling.png']],
                                        ['key'=>'none',     'title'=>'No preference',   /* NO items here */                               'images'=>['single'=>'../assets/images/no_preference.png']]
                                    ]
                                    ];
                                    $data = $found ? json_decode($json, true) : $default;
                                    if (!$data) $data = $default;
                                    $groups = $data['groups'] ?? [];
                                    function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
                                ?>
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">Update Bill-Type</h4> 
                                        <form id="bill-form" action="" method="post" enctype="multipart/form-data">
                                            <input type="hidden" name="slug" value="bill_priority">

                                            <div class="row">
                                                <label>Heading</label>
                                                <input type="text" id="heading" name="heading" value="<?= h($data['heading'] ?? '') ?>">
                                            </div>

                                            <div class="row">
                                                <label>Subheading</label>
                                                <input type="text" id="subheading" name="subheading" value="<?= h($data['subheading'] ?? '') ?>">
                                            </div>

                                            <div class="grid">
                                                <?php foreach ($groups as $g): ?>
                                                <div class="card" data-key="<?= h($g['key']) ?>">
                                                    <div class="card-hd">
                                                    <span class="title"><?= h($g['title'] ?? '') ?> (<?= h($g['key']) ?>)</span>
                                                    <!-- optional reset handled client-side -->
                                                    <button type="button" class="btn-ghost reset">Reset items</button>
                                                    </div>

                                                    <div class="fields">
                                                    <div class="cell">
                                                        <label>Group Title</label>
                                                        <input type="text" name="groups[<?= h($g['key']) ?>][title]" value="<?= h($g['title'] ?? '') ?>">
                                                    </div>

                                                    <?php if ($g['key'] === 'none'): ?>
                                                        <div class="cell">
                                                        <label>Image</label>
                                                        <?php $single = $g['images']['single'] ?? ''; ?>
                                                        <?php if ($single): ?>
                                                            <img class="thumb" src="<?= h($single) ?>" alt="">
                                                            <span class="hint"><?= h(basename($single)) ?></span>
                                                        <?php endif; ?>
                                                        <input type="file" name="image[none][single]" accept="image/*">
                                                        <span class="hint">Recommended JPG/PNG; new upload will replace existing.</span>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="cell">
                                                        <label>Before Image</label>
                                                        <?php $before = $g['images']['before'] ?? ''; ?>
                                                        <?php if ($before): ?>
                                                            <img class="thumb" src="<?= h($before) ?>" alt="">
                                                            <span class="hint"><?= h(basename($before)) ?></span>
                                                        <?php endif; ?>
                                                        <input type="file" name="image[<?= h($g['key']) ?>][before]" accept="image/*">
                                                        </div>
                                                        <div class="cell">
                                                        <label>After Image</label>
                                                        <?php $after = $g['images']['after'] ?? ''; ?>
                                                        <?php if ($after): ?>
                                                            <img class="thumb" src="<?= h($after) ?>" alt="">
                                                            <span class="hint"><?= h(basename($after)) ?></span>
                                                        <?php endif; ?>
                                                        <input type="file" name="image[<?= h($g['key']) ?>][after]" accept="image/*">
                                                        </div>
                                                    <?php endif; ?>
                                                    </div>

                                                    <?php if ($g['key'] !== 'none'): ?>
                                                    <div class="items">
                                                        <h4>Items</h4>
                                                        <div class="item-list">
                                                        <?php foreach (($g['items'] ?? []) as $idx => $label): ?>
                                                            <div class="item-row" data-idx="<?= $idx ?>">
                                                            <input type="text" name="items[<?= h($g['key']) ?>][]" value="<?= h($label) ?>" placeholder="e.g., Cancer">
                                                            <button type="button" class="btn-ghost up">▲</button>
                                                            <button type="button" class="btn-ghost down">▼</button>
                                                            <button type="button" class="btn-ghost del">Remove</button>
                                                            </div>
                                                        <?php endforeach; ?>
                                                        </div>
                                                        <button type="button" class="btn add-item">+ Add Item</button>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>

                                            <div class="row" style="margin-top:12px">
                                                <span class="error" id="err"></span>
                                                <button type="submit" class="btn btn-primary" name="submit">Save</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div><!-- end row -->
                    </div><!-- container -->
                    <?php include('inc/footer.php') ?>
                </div>
                <!-- end page content -->
            </div>
        </div>
        <!-- end page-wrapper -->

        <?php include('inc/footer_links.php'); ?>
        <script>
            window.PRELOADED_BILL = <?php echo $preloaded; ?>;
        </script>
        <script>
            (function($){
            // Reordering + add/remove for items (not for 'none')
            $('.card').each(function(){
                var $card = $(this);
                if ($card.data('key') === 'none') return;

                $card.on('click', '.add-item', function(){
                var key = $card.data('key');
                var $list = $card.find('.item-list');
                var $row = $('<div class="item-row"><input type="text" name="items['+key+'][]" placeholder="Add item"><button type="button" class="btn-ghost up">▲</button><button type="button" class="btn-ghost down">▼</button><button type="button" class="btn-ghost del">Remove</button></div>');
                $list.append($row);
                });

                $card.on('click', '.del', function(){
                $(this).closest('.item-row').remove();
                });

                $card.on('click', '.up', function(){
                var $row = $(this).closest('.item-row');
                var $prev = $row.prev('.item-row');
                if ($prev.length) $row.insertBefore($prev);
                });

                $card.on('click', '.down', function(){
                var $row = $(this).closest('.item-row');
                var $next = $row.next('.item-row');
                if ($next.length) $row.insertAfter($next);
                });

                $card.on('click', '.reset', function(){
                var key = $card.data('key');
                var defaults = {
                    medical:  ["Cancer","Accidents","Prescriptions"],
                    living:   ["Home","Car","Utilities"],
                    memorial: ["Funeral","Burial Plot","Casket"],
                    schooling: ["College","Private","Academy"]
                }[key] || [];
                var $list = $card.find('.item-list').empty();
                defaults.forEach(function(label){
                    $list.append('<div class="item-row"><input type="text" name="items['+key+'][]" value="'+$('<div>').text(label).html()+'"><button type="button" class="btn-ghost up">▲</button><button type="button" class="btn-ghost down">▼</button><button type="button" class="btn-ghost del">Remove</button></div>');
                });
                });
            });

            // light client-side requireds
            $('#bill-form').on('submit', function(e){
                var heading = $('#heading').val().trim();
                var sub = $('#subheading').val().trim();
                if (!heading) { e.preventDefault(); $('#err').text('Heading is required.'); return; }
                if (!sub)     { e.preventDefault(); $('#err').text('Subheading is required.'); return; }
                $('#err').text('');
            });
            })(jQuery);
        </script>
    </body>
</html>
<?php
    if(isset($_POST['submit'])){
        function bad($m,$c=400){ http_response_code($c); exit($m); }

        $slug = 'bill_priority';

        // Fetch existing JSON so we can keep old image paths when no new upload
        $stmt = $conn->prepare('SELECT items_json FROM nav_menus WHERE slug=? LIMIT 1');
        $stmt->bind_param('s', $slug);
        $stmt->execute();
        $stmt->bind_result($existing_json);
        $has_existing = $stmt->fetch();
        $stmt->close();

        $existing = $has_existing ? json_decode($existing_json, true) : null;

        // Text fields
        $heading = trim($_POST['heading'] ?? '');
        $sub     = trim($_POST['subheading'] ?? '');
        $groupsIn = $_POST['groups'] ?? [];     // titles keyed by group key
        $itemsIn  = $_POST['items']  ?? [];     // arrays of item labels per group key

        if ($heading === '' || $sub === '') bad('Heading/Subheading required');

        // Prepare model skeleton with required groups
        $keys = ['medical','living','memorial','schooling','none'];
        $model = [
        'heading' => $heading,
        'subheading' => $sub,
        'groups' => []
        ];

        // Upload dir
        $uploadDir = __DIR__ . '/../assets/images';
        if (!is_dir($uploadDir)) { @mkdir($uploadDir, 0755, true); }

        function save_image($fileInfo, $prefix, $uploadDir) {
        if (!isset($fileInfo) || !is_array($fileInfo) || $fileInfo['error'] !== UPLOAD_ERR_OK) return null;
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $fileInfo['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, ['image/jpeg','image/png','image/gif','image/webp'], true)) return null;

        $ext = [
            'image/jpeg'=>'.jpg','image/png'=>'.png','image/gif'=>'.gif','image/webp'=>'.webp'
        ][$mime] ?? '.bin';

        $name = $prefix . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . $ext;
        $dest = rtrim($uploadDir,'/').'/'.$name;
        if (!move_uploaded_file($fileInfo['tmp_name'], $dest)) return null;

        // Public URL path (adjust to your setup)
        $publicBase = '/assets/images';
        return $publicBase . '/' . $name;
        }

        // Build each group
        foreach ($keys as $k) {
        $title = trim($groupsIn[$k]['title'] ?? ucfirst($k));
        $images = $existingPath = null;

        // Existing image paths (to preserve if no new upload)
        if ($existing && isset($existing['groups']) && is_array($existing['groups'])) {
            foreach ($existing['groups'] as $eg) {
            if (($eg['key'] ?? '') === $k) { $existingPath = $eg['images'] ?? null; break; }
            }
        }

        if ($k === 'none') {
            // one image: single
            $new = save_image($_FILES['image']['name']['none']['single'] ?? null ? [
            'name'     => $_FILES['image']['name']['none']['single'],
            'type'     => $_FILES['image']['type']['none']['single'],
            'tmp_name' => $_FILES['image']['tmp_name']['none']['single'],
            'error'    => $_FILES['image']['error']['none']['single'],
            'size'     => $_FILES['image']['size']['none']['single'],
            ] : null, "none_single", $uploadDir);

            $images = ['single' => $new ?: ($existingPath['single'] ?? '')];

            // no items for 'none'
            $group = ['key'=>$k, 'title'=>$title, 'images'=>$images];
        } else {
            // before
            $newBefore = save_image($_FILES['image']['name'][$k]['before'] ?? null ? [
            'name'     => $_FILES['image']['name'][$k]['before'],
            'type'     => $_FILES['image']['type'][$k]['before'],
            'tmp_name' => $_FILES['image']['tmp_name'][$k]['before'],
            'error'    => $_FILES['image']['error'][$k]['before'],
            'size'     => $_FILES['image']['size'][$k]['before'],
            ] : null, "{$k}_before", $uploadDir);

            // after
            $newAfter = save_image($_FILES['image']['name'][$k]['after'] ?? null ? [
            'name'     => $_FILES['image']['name'][$k]['after'],
            'type'     => $_FILES['image']['type'][$k]['after'],
            'tmp_name' => $_FILES['image']['tmp_name'][$k]['after'],
            'error'    => $_FILES['image']['error'][$k]['after'],
            'size'     => $_FILES['image']['size'][$k]['after'],
            ] : null, "{$k}_after", $uploadDir);

            $images = [
            'before' => $newBefore ?: ($existingPath['before'] ?? ''),
            'after'  => $newAfter  ?: ($existingPath['after']  ?? '')
            ];

            // sanitize items: remove empties, keep order from POST
            $rawItems = $itemsIn[$k] ?? [];
            $clean = [];
            if (is_array($rawItems)) {
            foreach ($rawItems as $val) {
                $t = trim((string)$val);
                if ($t !== '') $clean[] = $t;
            }
            }
            $group = ['key'=>$k, 'title'=>$title, 'items'=>$clean, 'images'=>$images];
        }

        $model['groups'][] = $group;
        }

        // minimal server-side requireds
        if ($model['heading'] === '') bad('Heading required');
        if ($model['subheading'] === '') bad('Subheading required');
        foreach ($model['groups'] as $g) {
        if ($g['key'] === 'none') {
            if (empty($g['images']['single'])) bad('No preference image required.');
        } else {
            if (empty($g['images']['before']) || empty($g['images']['after'])) bad($g['title'].': before/after required.');
        }
        }

        // store
        $jsonOut = json_encode($model, JSON_UNESCAPED_SLASHES);
        $linkCount = 0;
        foreach ($model['groups'] as $g) { if (!empty($g['items']) && is_array($g['items'])) $linkCount += count($g['items']); }
        $hasSearch = 0;

        $sql = "INSERT INTO nav_menus (slug,title,items_json,link_count,has_search)
                VALUES (?, 'Bill Priority', ?, ?, ?)
                ON DUPLICATE KEY UPDATE items_json=VALUES(items_json),
                                        link_count=VALUES(link_count),
                                        has_search=VALUES(has_search)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssii', $slug, $jsonOut, $linkCount, $hasSearch);
        $stmt->execute();
        $stmt->close();
        // echo "DONE";
        echo "<script> window.location=''; </script>";
    }
?>