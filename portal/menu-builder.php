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
        <?php
            $slug = isset($_GET['slug']) ? preg_replace('/[^a-z0-9_\-]/i','',$_GET['slug']) : 'main';

            $stmt = $conn->prepare('SELECT items_json FROM nav_menus WHERE slug=? LIMIT 1');
            $stmt->bind_param('s', $slug);
            $stmt->execute();
            $stmt->bind_result($items_json);
            $found = $stmt->fetch();
            $stmt->close();

            $preloaded = $found ? $items_json : '{"items": []}';

            // Load profile dropdown labels from nav_menus.slug='profile_menu_labels'
            $defaultProfileLabels = [
                'profile'         => 'Profile',
                'your_fundraiser' => 'Your Fundraiser',
                'your_donation'   => 'Your Donation',
                'setting'         => 'Setting',
                'logout'          => 'Logout',
            ];

            $stmt2 = $conn->prepare('SELECT items_json FROM nav_menus WHERE slug=? LIMIT 1');
            $slugProfile = 'profile_menu_labels';
            $stmt2->bind_param('s', $slugProfile);
            $stmt2->execute();
            $stmt2->bind_result($profile_items_json);
            $found2 = $stmt2->fetch();
            $stmt2->close();

            $profileLabels = $defaultProfileLabels;
            if ($found2) {
                $decoded = json_decode($profile_items_json, true);
                if (is_array($decoded)) {
                    // Merge DB over defaults so we never miss a key
                    $profileLabels = array_merge($defaultProfileLabels, $decoded);
                }
            }
        ?>
        <style>
            /* ===== Minimal styling for clarity ===== */
            #menu-builder { font: 14px/1.4 system-ui, -apple-system, Segoe UI, Roboto, Arial; max-width: 900px; }
            .mb-head { display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; }
            .mb-toolbar .btn { margin-right:6px; }
            .mb-cap { color:#666; font-size:12px; }
            .btn { padding:6px 10px; border:1px solid #bbb; background:#f8f8f8; cursor:pointer; border-radius:4px; }
            .btn-primary { background:#1e88e5; color:#fff; border-color:#1976d2; }
            .btn-ghost { background:transparent; border:none; color:#1e88e5; cursor:pointer; padding:0 4px; }
            .btn:disabled { opacity:.5; cursor:not-allowed; }
            .mb-list { list-style:none; padding:0; margin:0 0 12px; }
            .mb-item { border:1px solid #e2e2e2; margin-bottom:8px; border-radius:6px; background:#fff; }
            .mb-item-hd { display:flex; gap:8px; align-items:center; background:#fafafa; border-bottom:1px solid #eee; padding:8px; }
            .mb-type-tag { font-size:12px; padding:2px 6px; border-radius:999px; background:#eee; }
            .mb-fields { display:flex; flex-wrap:wrap; gap:8px; padding:8px; }
            .mb-fields input[type="text"] { min-width:200px; padding:6px; border:1px solid #cfcfcf; border-radius:4px; }
            .mb-controls { margin-left:auto; display:flex; gap:8px; }
            .mb-sub { padding:8px; background:#fcfcfc; border-top:1px dashed #eee; }
            .mb-sub h4 { margin:0 0 6px; font-size:13px; color:#444; }
            .mb-sub-list { list-style:none; padding:0; margin:0; }
            .mb-sub-item { display:flex; gap:8px; align-items:center; margin-bottom:6px; }
            .mb-sub-item input { padding:6px; border:1px solid #cfcfcf; border-radius:4px; min-width:180px; }
            .mb-actions { display:flex; gap:8px; align-items:center; margin:12px 0; }
            .mb-error { color:#c62828; font-weight:600; }
            .mb-json { width:100%; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; }
            .mb-label { display:block; margin:6px 0; color:#444; font-weight:600; }
            .mb-drag { cursor:move; opacity:.9; }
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Menu Builder</a></li>
                                </ol>
                            </div>                                      
                        </div>
                    </div>
                </div>
                <!-- end page title end breadcrumb -->
            </div>
        </div>
        
        <div class="page-wrapper">
            <div class="page-wrapper-inner">

                <!-- Left Sidenav -->
                <?php include('inc/left_sidebar.php'); ?>
                <!-- end left-sidenav-->

                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body new-user order-list">
                                        <h4 class="header-title mt-0 mb-3">Update Main Menu</h4>
                                        <?php if (isset($_GET['saved'])): ?>
                                        <div style="background:#e8f5e9;padding:8px;border:1px solid #c8e6c9;border-radius:4px;color:#256029">
                                            Saved.
                                        </div>
                                        <?php endif; ?>

                                        <form id="menu-builder" action="" method="post">
                                        <input type="hidden" name="slug" value="<?php echo htmlspecialchars($slug, ENT_QUOTES); ?>">
                                        <div class="mb-head">
                                            <div class="mb-toolbar">
                                            <button type="button" class="btn" id="add-link">+ Add Link</button>
                                            <button type="button" class="btn" id="add-dropdown">+ Add Dropdown</button>
                                            <button type="button" class="btn" id="add-search">+ Add Search</button>
                                            <span class="mb-cap">Max: 4 links + 1 search</span>
                                            </div>
                                        </div>

                                        <ul id="top-level-list" class="mb-list" aria-live="polite"></ul>

                                        <div class="mb-actions">
                                            <button type="submit" name="update" class="btn btn-primary">Save</button>
                                            <span id="mb-error" class="mb-error" aria-live="assertive"></span>
                                        </div>
                                        <input type="hidden" name="menu_json" id="menu_json">
                                        </form>
                                        <hr style="margin:20px 0;">

                                        <h4 class="header-title mt-0 mb-3">Profile Menu Labels</h4>
                                        <form method="post" action="">
                                          <div class="row">
                                            <div class="col-md-4">
                                              <input type="text" class="form-control" name="pm_profile" value="<?php echo htmlspecialchars($profileLabels['profile'], ENT_QUOTES); ?>">
                                            </div>
                                            <div class="col-md-4">
                                              <input type="text" class="form-control" name="pm_your_fundraiser" value="<?php echo htmlspecialchars($profileLabels['your_fundraiser'], ENT_QUOTES); ?>">
                                            </div>
                                            <div class="col-md-4">
                                              <input type="text" class="form-control" name="pm_your_donation" value="<?php echo htmlspecialchars($profileLabels['your_donation'], ENT_QUOTES); ?>">
                                            </div>
                                          </div>
                                          <div class="row" style="margin-top:12px;">
                                            <div class="col-md-4">
                                              <input type="text" class="form-control" name="pm_messages" value="<?php echo htmlspecialchars($profileLabels['messages'], ENT_QUOTES); ?>">
                                            </div>
                                            <div class="col-md-4">
                                              <input type="text" class="form-control" name="pm_setting" value="<?php echo htmlspecialchars($profileLabels['setting'], ENT_QUOTES); ?>">
                                            </div>
                                          </div>
                                          <div class="mb-actions" style="margin-top:16px;">
                                            <button type="submit" name="save_profile_labels" class="btn btn-primary">Save Profile Labels</button>
                                          </div>
                                        </form>

                                    </div><!--end card-body-->
                                </div><!--end card-->
                            </div><!--end col-->
                        </div><!--end row-->

           
                    </div><!-- container -->

                    <?php include('inc/footer.php') ?>
                </div>
                <!-- end page content -->
            </div>
        </div>
        <!-- end page-wrapper -->
      <?php include('inc/footer_links.php');?>

<script>
// Provide preloaded model from DB
window.PRELOADED_MENU = <?php echo $preloaded; ?>;
</script>

<script>
/* ===== Same jQuery code from your previous admin UI, with two small tweaks ===== */
(function($){
  var model = window.PRELOADED_MENU && window.PRELOADED_MENU.items ? window.PRELOADED_MENU : { items: [] };

  var MAX_TOPLEVEL = 5;
  function countLinks(){ return model.items.filter(i => i.type !== 'search').length; }
  function hasSearch(){ return model.items.some(i => i.type === 'search'); }

  function render(){
    var $list = $('#top-level-list').empty();
    $('#mb-error').text('');
    $('#add-search').prop('disabled', hasSearch());
    var atMax = model.items.length >= MAX_TOPLEVEL;
    $('#add-link, #add-dropdown').prop('disabled', atMax);
    if (atMax && !hasSearch()) $('#add-search').prop('disabled', false);

    model.items.forEach(function(item, idx){
      var $li = $('<li class="mb-item" />').attr('data-idx', idx);
      var $hd = $('<div class="mb-item-hd" />');
      $hd.append($('<span class="mb-type-tag" />').text(item.type.toUpperCase()));

      var $fields = $('<div class="mb-fields" />');
      if (item.type === 'link') {
        $fields.append(
          $('<input type="text" class="fld-label" placeholder="Label">').val(item.label||''),
          $('<input type="text" class="fld-url" placeholder="URL (e.g. /about)">').val(item.url||'')
        );
      } else if (item.type === 'dropdown') {
        $fields.append(
          $('<input type="text" class="fld-label" placeholder="Dropdown Label">').val(item.label||'')
        );
      } else if (item.type === 'search') {
        $fields.append(
          $('<input type="text" class="fld-label" placeholder="(Optional) Placeholder text">').val(item.label||'')
        );
      }
      var $ctrl = $('<div class="mb-controls" />')
        .append('<button type="button" class="btn-ghost up">▲</button>')
        .append('<button type="button" class="btn-ghost down">▼</button>')
        .append('<button type="button" class="btn-ghost del">Remove</button>');
      $hd.append($fields, $ctrl);
      $li.append($hd);

      if (item.type === 'dropdown') {
        var $sub = $('<div class="mb-sub" />').append('<h4>Submenu Items</h4>');
        var $subList = $('<ul class="mb-sub-list" />');
        (item.children||[]).forEach(function(ch, cidx){
          var $row = $('<li class="mb-sub-item" />').attr('data-cidx', cidx);
          $row
            .append($('<input type="text" class="sub-label" placeholder="Label">').val(ch.label||''))
            .append($('<input type="text" class="sub-url" placeholder="URL">').val(ch.url||''))
            .append('<button type="button" class="btn-ghost sub-up">▲</button>')
            .append('<button type="button" class="btn-ghost sub-down">▼</button>')
            .append('<button type="button" class="btn-ghost sub-del">Remove</button>');
          $subList.append($row);
        });
        var $addChild = $('<button type="button" class="btn">+ Add Submenu Item</button>').on('click', function(){
          item.children = item.children || [];
          item.children.push({label:'', url:''});
          render();
        });
        $sub.append($subList, $addChild);
        $li.append($sub);
      }

      $list.append($li);
    });

    updateModelFromUI();
    updateJSON();
  }

  function validateModel(model){
    var items = model.items || [];
    var linkCount = 0, searchCount = 0;

    if (items.length > 5) return 'Max 5 top-level items (4 links + 1 search).';

    for (var i=0;i<items.length;i++){
        var it = items[i];
        if (!it || !it.type) return 'Item missing type.';
        if (it.type === 'link') {
        linkCount++;
        if (!it.label || !it.url) return 'Each link needs label and URL.';
        } else if (it.type === 'dropdown') {
        linkCount++;
        if (!it.label) return 'Dropdown needs a label.';
        var kids = Array.isArray(it.children) ? it.children : [];
        for (var k=0;k<kids.length;k++){
            if (!kids[k].label || !kids[k].url) return 'Each submenu needs label and URL.';
            if (kids[k].children) return 'Only one submenu level allowed.';
        }
        } else if (it.type === 'search') {
        searchCount++;
        } else {
        return 'Invalid item type: ' + it.type;
        }
    }
    if (linkCount > 4) return 'Max 4 links total.';
    if (searchCount > 1) return 'Max One Search item.';
    return null; // ok
  }

  function updateModelFromUI(){
    $('#top-level-list .mb-item').each(function(){
      var idx = +$(this).attr('data-idx'), item = model.items[idx];
      if (item.type === 'link') {
        item.label = $(this).find('.fld-label').val().trim();
        item.url   = $(this).find('.fld-url').val().trim();
      } else if (item.type === 'dropdown') {
        item.label = $(this).find('.fld-label').val().trim();
        item.children = [];
        $(this).find('.mb-sub-item').each(function(){
          item.children.push({
            label: $(this).find('.sub-label').val().trim(),
            url:   $(this).find('.sub-url').val().trim()
          });
        });
      } else if (item.type === 'search') {
        item.label = $(this).find('.fld-label').val().trim();
      }
    });
  }

  function updateJSON(){
    var json = JSON.stringify(model, null, 2);
    $('#menu_json').val(json);
  }

  function error(msg){ $('#mb-error').text(msg); }

  // Add item handlers
  $('#add-link').on('click', function(){
    if (model.items.length >= MAX_TOPLEVEL) return error('Max 5 top-level items.');
    if (model.items.filter(i=>i.type!=='search').length >= 4) return error('Max 4 links.');
    model.items.push({type:'link', label:'', url:''}); render();
  });
  $('#add-dropdown').on('click', function(){
    if (model.items.length >= MAX_TOPLEVEL) return error('Max 5 top-level items.');
    if (model.items.filter(i=>i.type!=='search').length >= 4) return error('Max 4 links.');
    model.items.push({type:'dropdown', label:'', children:[]}); render();
  });
  $('#add-search').on('click', function(){
    if (model.items.length >= MAX_TOPLEVEL) return error('Max 5 top-level items.');
    if (model.items.some(i=>i.type==='search')) return error('Search already present.');
    model.items.push({type:'search', label:''}); render();
  });

  // Reorder/remove
  $('#top-level-list').on('click', '.del', function(){
    var idx = +$(this).closest('.mb-item').attr('data-idx'); model.items.splice(idx,1); render();
  });
  $('#top-level-list').on('click', '.up', function(){
    var idx = +$(this).closest('.mb-item').attr('data-idx'); if(!idx) return;
    var t = model.items[idx-1]; model.items[idx-1]=model.items[idx]; model.items[idx]=t; render();
  });
  $('#top-level-list').on('click', '.down', function(){
    var idx = +$(this).closest('.mb-item').attr('data-idx'); if (idx>=model.items.length-1) return;
    var t = model.items[idx+1]; model.items[idx+1]=model.items[idx]; model.items[idx]=t; render();
  });

  // Submenu reorder/remove
  $('#top-level-list').on('click', '.sub-del', function(){
    var i = +$(this).closest('.mb-item').attr('data-idx');
    var c = +$(this).closest('.mb-sub-item').attr('data-cidx');
    model.items[i].children.splice(c,1); render();
  });
  $('#top-level-list').on('click', '.sub-up', function(){
    var i = +$(this).closest('.mb-item').attr('data-idx');
    var c = +$(this).closest('.mb-sub-item').attr('data-cidx'); if (!c) return;
    var kids = model.items[i].children; var t = kids[c-1]; kids[c-1]=kids[c]; kids[c]=t; render();
  });
  $('#top-level-list').on('click', '.sub-down', function(){
    var i = +$(this).closest('.mb-item').attr('data-idx');
    var c = +$(this).closest('.mb-sub-item').attr('data-cidx'); var kids = model.items[i].children;
    if (c>=kids.length-1) return; var t = kids[c+1]; kids[c+1]=kids[c]; kids[c]=t; render();
  });

  $('#top-level-list').on('input', 'input', function(){ updateModelFromUI(); updateJSON(); });

  $('#menu-builder').on('submit', function(e){
    updateModelFromUI();   // sync from inputs
    updateJSON();          // refresh hidden field
    var err = validateModel(model);
    if (err){
        e.preventDefault();
        $('#mb-error').text(err);
    }
  });

  // Initial
  render();
})(jQuery);
</script>
<?php
if(isset($_POST['update'])){
    function bad($msg, $code=400){ http_response_code($code); exit($msg); }

    $slug = isset($_POST['slug']) ? preg_replace('/[^a-z0-9_\-]/i','',$_POST['slug']) : 'main';
    $json = isset($_POST['menu_json']) ? trim($_POST['menu_json']) : '';
    if ($json === '') bad('Empty payload');

    $data = json_decode($json, true);
    if (!is_array($data) || !isset($data['items']) || !is_array($data['items'])) bad('Invalid JSON');

    $items = $data['items'];
    // ---- Validate rules
    $linkCount = 0; $searchCount = 0;
    foreach ($items as $it) {
    if (!isset($it['type'])) bad('Item missing type');
    $t = $it['type'];
    if (!in_array($t, ['link','dropdown','search'], true)) bad('Invalid item type: '.$t);

    if ($t === 'link') {
        $linkCount++;
        if (!array_key_exists('label',$it) || !array_key_exists('url',$it)) bad('Link requires label and url');
    }
    if ($t === 'dropdown') {
        $linkCount++;
        if (!array_key_exists('label',$it)) bad('Dropdown requires label');
        if (isset($it['children']) && is_array($it['children'])) {
        foreach ($it['children'] as $child) {
            if (!isset($child['label'], $child['url'])) bad('Dropdown child requires label and url');
            if (isset($child['children'])) bad('Only one level of submenu allowed');
        }
        }
    }
    if ($t === 'search') $searchCount++;
    }

    if (count($items) > 5) bad('Max 5 top-level items (4 links + 1 search)');
    if ($linkCount > 4)           bad('Max 4 links total');
    // if ($searchCount !== 1)       bad('Exactly one search item required');
    if ($searchCount > 1)       bad('Max One search item');

    // ---- Upsert
    // Try insert; if exists, update
    $sql = "INSERT INTO nav_menus (slug,title,items_json,link_count,has_search)
            VALUES (?,?,?, ?, 1)
            ON DUPLICATE KEY UPDATE items_json=VALUES(items_json),
                                    link_count=VALUES(link_count),
                                    has_search=VALUES(has_search)";
    $stmt = $conn->prepare($sql);
    $title = 'Main';
    $stmt->bind_param('sssi', $slug, $title, $json, $linkCount);
    $stmt->execute();
    $stmt->close();

    echo "<script> window.location='?saved=true'; </script>";
    exit;
}
if (isset($_POST['save_profile_labels'])) {
    // Build payload
    $payload = [
        'profile'         => trim($_POST['pm_profile'] ?? '')         ?: 'Profile',
        'your_fundraiser' => trim($_POST['pm_your_fundraiser'] ?? '') ?: 'Your Fundraiser',
        'your_donation'   => trim($_POST['pm_your_donation'] ?? '')   ?: 'Your Donation',
        'setting'         => trim($_POST['pm_setting'] ?? '')         ?: 'Setting',
        'messages'         => trim($_POST['pm_messages'] ?? '')         ?: 'Messages'
    ];
    $json = json_encode($payload, JSON_UNESCAPED_UNICODE);

    // Upsert into nav_menus with slug='profile_menu_labels'
    $sql = "INSERT INTO nav_menus (slug, title, items_json, link_count, has_search)
            VALUES (?, ?, ?, 0, 0)
            ON DUPLICATE KEY UPDATE items_json=VALUES(items_json)";
    $stmt = $conn->prepare($sql);
    $slugProfile = 'profile_menu_labels';
    $titleProfile = 'Profile Menu Labels';
    $stmt->bind_param('sss', $slugProfile, $titleProfile, $json);
    $stmt->execute();
    $stmt->close();

    echo "<script> window.location='?saved=true'; </script>";
    exit;
}
?>
    </body>
</html>