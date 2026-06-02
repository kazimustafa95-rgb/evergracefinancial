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
            $slug = 'footer';

            $stmt = $conn->prepare('SELECT items_json FROM nav_menus WHERE slug=? LIMIT 1');
            $stmt->bind_param('s', $slug);
            $stmt->execute();
            $stmt->bind_result($json);
            $found = $stmt->fetch();
            $stmt->close();

            $preloaded = $found ? $json : '{"columns":[],"social":{"items":[]}}';
        ?>
        <style>
          #footer-builder { font:14px/1.4 system-ui,-apple-system,Segoe UI,Roboto,Arial; max-width:1000px; }
          .fb-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px}
          .fb-toolbar .btn{margin-right:6px}
          .fb-cap{color:#666;font-size:12px}
          .btn{padding:6px 10px;border:1px solid #bbb;background:#f8f8f8;cursor:pointer;border-radius:4px}
          .btn-primary{background:#1e88e5;color:#fff;border-color:#1976d2}
          .btn-ghost{background:transparent;border:none;color:#1e88e5;cursor:pointer;padding:0 4px}
          .btn:disabled{opacity:.5;cursor:not-allowed}
          .fb-error{color:#c62828;font-weight:600;margin-right:auto}
          .fb-label{display:block;margin:6px 0;color:#444;font-weight:600}
          .fb-json{width:100%;font-family:ui-monospace,Menlo,Consolas,monospace}

          /* grid/cards */
          #footer-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
          .fb-card{border:1px solid #e2e2e2;border-radius:6px;background:#fff}
          .fb-card-hd{display:flex;align-items:center;gap:8px;background:#fafafa;border-bottom:1px solid #eee;padding:8px}
          .fb-type{font-size:12px;padding:2px 6px;border-radius:999px;background:#eee}
          .fb-fields{display:flex;flex-wrap:wrap;gap:8px;padding:8px}
          .fb-fields input[type="text"]{min-width:220px;padding:6px;border:1px solid #cfcfcf;border-radius:4px}
          .fb-controls{margin-left:auto;display:flex;gap:8px}
          .fb-links{padding:8px;background:#fcfcfc;border-top:1px dashed #eee}
          .fb-links h4{margin:0 0 6px;font-size:13px;color:#444}
          .fb-link-row{display:flex;gap:8px;align-items:center;margin-bottom:6px}
          .fb-link-row input{padding:6px;border:1px solid #cfcfcf;border-radius:4px;min-width:180px}

          /* Social list inside card */
          .fb-social-list .fb-link-row input.icon{min-width:180px}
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
                                        <h4 class="header-title mt-0 mb-3">Update Footer Menu</h4>
                                        <?php if (isset($_GET['saved'])): ?>
                                        <div style="background:#e8f5e9;padding:8px;border:1px solid #c8e6c9;border-radius:4px;color:#256029">
                                            Saved.
                                        </div>
                                        <?php endif; ?>

                                        <form id="footer-builder" action="" method="post">
                                            <input type="hidden" name="slug" value="footer">

                                            <div class="fb-head">
                                              <div class="fb-toolbar">
                                                <button type="button" class="btn" id="add-col">+ Add Column</button>
                                                <button type="button" class="btn" id="ensure-social">+ Social Column</button>
                                                <span class="fb-cap">Max: 3 columns + 1 social column</span>
                                              </div>
                                            </div>

                                            <div id="footer-grid"></div>

                                            <div class="fb-actions">
                                              <span id="fb-error" class="fb-error" aria-live="assertive"></span>
                                              <button type="submit" name="update" class="btn btn-primary">Save</button>
                                            </div>

                                            <input type="hidden" name="menu_json" id="footer_json">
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

<script>window.PRELOADED_FOOTER = <?php echo $preloaded; ?>;</script>

<script>
(function($){
  // Model shape:
  // { columns:[ {title:'', links:[{label,url}, ...]}, ... up to 3 ],
  //   social:{ items:[{icon:'fa-brands fa-x-twitter', url:'/'} ...] } }
  var model = window.PRELOADED_FOOTER && window.PRELOADED_FOOTER.columns ? window.PRELOADED_FOOTER : {
    columns: [],
    social: { items: [] }
  };

  var MAX_COLS = 3;

  function hasSocial(){ return model.social && Array.isArray(model.social.items); }
  function ensureSocial(){ if (!hasSocial()) model.social = { items: [] }; }

  function render(){
    var $wrap = $('#footer-grid').empty();
    $('#fb-error').text('');

    // Toolbar button states
    // $('#add-col').prop('disabled', model.columns.length >= MAX_COLS);
    $('#ensure-social').prop('disabled', hasSocial());

    // Render content columns
    model.columns.forEach(function(col, idx){
      var $card = $('<div class="fb-card" data-idx="'+idx+'"></div>');
      var $hd = $('<div class="fb-card-hd"></div>');
      $hd.append('<span class="fb-type">COLUMN</span>');
      var $fields = $('<div class="fb-fields"></div>');
      $fields.append(
        $('<input type="text" class="col-title" placeholder="Column Title (not a link)">').val(col.title||'')
      );
      var $ctrl = $('<div class="fb-controls"></div>')
        .append('<button type="button" class="btn-ghost up" title="Up">▲</button>')
        .append('<button type="button" class="btn-ghost down" title="Down">▼</button>')
        .append('<button type="button" class="btn-ghost del" title="Remove">Remove</button>');
      $hd.append($fields, $ctrl);
      $card.append($hd);

      // Links block
      var $links = $('<div class="fb-links"><h4>Links</h4></div>');
      var $list = $('<div class="fb-link-list"></div>');
      (col.links||[]).forEach(function(link, lidx){
        var $row = $('<div class="fb-link-row" data-lidx="'+lidx+'"></div>');
        $row.append(
          $('<input type="text" class="link-label" placeholder="Label">').val(link.label||''),
          $('<input type="text" class="link-url" placeholder="URL (e.g. /privacy)">').val(link.url||''),
          $('<button type="button" class="btn-ghost link-up">▲</button>'),
          $('<button type="button" class="btn-ghost link-down">▼</button>'),
          $('<button type="button" class="btn-ghost link-del">Remove</button>')
        );
        $list.append($row);
      });
      var $addLink = $('<button type="button" class="btn">+ Add Link</button>').on('click', function(){
        col.links = col.links || [];
        col.links.push({label:'', url:''});
        render();
      });
      $links.append($list, $addLink);
      $card.append($links);

      $wrap.append($card);
    });

    // Render social column (single)
    if (hasSocial()) {
      var $card = $('<div class="fb-card" data-social="1"></div>');
      var $hd = $('<div class="fb-card-hd"></div>');
      $hd.append('<span class="fb-type">SOCIAL</span>');
      var $fields = $('<div class="fb-fields"></div>');
      $fields.append(
        $('<input type="text" disabled placeholder="Fixed: Social Column">')
      );
      var $ctrl = $('<div class="fb-controls"></div>')
        .append('<button type="button" class="btn-ghost social-del" title="Remove">Remove</button>');
      $hd.append($fields, $ctrl);
      $card.append($hd);

      var $links = $('<div class="fb-links fb-social-list"><h4>Icons</h4></div>');
      var $list = $('<div class="fb-link-list"></div>');
      (model.social.items||[]).forEach(function(it, sidx){
        var $row = $('<div class="fb-link-row" data-sidx="'+sidx+'"></div>');
        $row.append(
          $('<input type="text" class="icon" placeholder="Icon class (e.g. fa-brands fa-facebook)">').val(it.icon||''),
          $('<input type="text" class="social-url" placeholder="URL (e.g. https://facebook.com/you)">').val(it.url||''),
          $('<button type="button" class="btn-ghost social-up">▲</button>'),
          $('<button type="button" class="btn-ghost social-down">▼</button>'),
          $('<button type="button" class="btn-ghost social-del-item">Remove</button>')
        );
        $list.append($row);
      });
      var $add = $('<button type="button" class="btn">+ Add Social Icon</button>').on('click', function(){
        model.social.items.push({icon:'', url:''});
        render();
      });
      $links.append($list, $add);
      $card.append($links);
      $wrap.append($card);
    }

    syncFromUI();
    updateJSON();
  }

  function syncFromUI(){
    // Columns
    $('#footer-grid .fb-card').each(function(){
      if ($(this).attr('data-social') === '1') {
        // Social sync
        var items = [];
        $(this).find('.fb-link-row').each(function(){
          items.push({
            icon: $(this).find('.icon').val().trim(),
            url:  $(this).find('.social-url').val().trim()
          });
        });
        model.social.items = items;
      } else {
        var idx = +$(this).attr('data-idx'), col = model.columns[idx];
        col.title = $(this).find('.col-title').val().trim();
        col.links = [];
        $(this).find('.fb-link-row').each(function(){
          col.links.push({
            label: $(this).find('.link-label').val().trim(),
            url:   $(this).find('.link-url').val().trim()
          });
        });
      }
    });
  }

  function updateJSON(){
    var json = JSON.stringify(model, null, 2);
    $('#footer_json').val(json);
  }

  function validate(){
    // Enforce: ≤3 columns, ≤1 social (optional but recommended)
    // if (model.columns.length > MAX_COLS) return 'Max 3 content columns.';
    // if (!model.social || !Array.isArray(model.social.items)) return 'Social column missing. Click “+ Social Column”.';
    // Titles required for content columns
    for (var i=0;i<model.columns.length;i++){
      if (!model.columns[i].title) return 'Each column needs a title.';
      var links = model.columns[i].links || [];
      for (var k=0;k<links.length;k++){
        if (!links[k].label || !links[k].url) return 'Each link needs label and URL.';
      }
    }
    // Social items: allow empty list, but validate filled rows
    var s = model.social.items || [];
    for (var j=0;j<s.length;j++){
      if (!s[j].icon || !s[j].url) return 'Each social item needs icon class and URL.';
    }
    return null;
  }

  // Toolbar actions
  $('#add-col').on('click', function(){
    // if (model.columns.length >= MAX_COLS) { $('#fb-error').text('Max 3 content columns.'); return; }
    model.columns.push({ title:'', links:[] });
    render();
  });
  $('#ensure-social').on('click', function(){
    if (hasSocial()) { $('#fb-error').text('Social column already exists.'); return; }
    ensureSocial(); render();
  });

  // Column controls
  $('#footer-grid').on('click', '.del', function(){
    var idx = +$(this).closest('.fb-card').attr('data-idx');
    model.columns.splice(idx,1); render();
  });
  $('#footer-grid').on('click', '.up', function(){
    var idx = +$(this).closest('.fb-card').attr('data-idx');
    if (!idx) return; var t=model.columns[idx-1]; model.columns[idx-1]=model.columns[idx]; model.columns[idx]=t; render();
  });
  $('#footer-grid').on('click', '.down', function(){
    var idx = +$(this).closest('.fb-card').attr('data-idx');
    if (idx>=model.columns.length-1) return; var t=model.columns[idx+1]; model.columns[idx+1]=model.columns[idx]; model.columns[idx]=t; render();
  });

  // Column links controls
  $('#footer-grid').on('click', '.link-del', function(){
    var $c = $(this).closest('.fb-card'); var idx = +$c.attr('data-idx');
    var lidx = +$(this).closest('.fb-link-row').attr('data-lidx');
    model.columns[idx].links.splice(lidx,1); render();
  });
  $('#footer-grid').on('click', '.link-up', function(){
    var $c = $(this).closest('.fb-card'); var idx = +$c.attr('data-idx');
    var lidx = +$(this).closest('.fb-link-row').attr('data-lidx'); if (!lidx) return;
    var arr = model.columns[idx].links; var t=arr[lidx-1]; arr[lidx-1]=arr[lidx]; arr[lidx]=t; render();
  });
  $('#footer-grid').on('click', '.link-down', function(){
    var $c = $(this).closest('.fb-card'); var idx = +$c.attr('data-idx');
    var lidx = +$(this).closest('.fb-link-row').attr('data-lidx'); var arr = model.columns[idx].links;
    if (lidx>=arr.length-1) return; var t=arr[lidx+1]; arr[lidx+1]=arr[lidx]; arr[lidx]=t; render();
  });

  // Social controls
  $('#footer-grid').on('click', '.social-del', function(){
    model.social = null; render();
  });
  $('#footer-grid').on('click', '.social-del-item', function(){
    var sidx = +$(this).closest('.fb-link-row').attr('data-sidx');
    model.social.items.splice(sidx,1); render();
  });
  $('#footer-grid').on('click', '.social-up', function(){
    var sidx = +$(this).closest('.fb-link-row').attr('data-sidx'); if (!sidx) return;
    var arr = model.social.items; var t=arr[sidx-1]; arr[sidx-1]=arr[sidx]; arr[sidx]=t; render();
  });
  $('#footer-grid').on('click', '.social-down', function(){
    var arr = model.social.items; var sidx = +$(this).closest('.fb-link-row').attr('data-sidx');
    if (sidx>=arr.length-1) return; var t=arr[sidx+1]; arr[sidx+1]=arr[sidx]; arr[sidx]=t; render();
  });

  // Live sync
  $('#footer-grid').on('input', 'input', function(){ syncFromUI(); updateJSON(); });

  // Submit validation
  $('#footer-builder').on('submit', function(e){
    syncFromUI(); updateJSON();
    var err = validate();
    if (err){ e.preventDefault(); $('#fb-error').text(err); }
  });

  // Initial render
  render();
})(jQuery);
</script>
<?php
if(isset($_POST['update'])){
    function bad($m,$c=400){ http_response_code($c); exit($m); }

    $slug = 'footer';
    $json = isset($_POST['menu_json']) ? trim($_POST['menu_json']) : '';
    if ($json==='') bad('Empty payload');

    $data = json_decode($json, true);
    if (!is_array($data)) bad('Invalid JSON');

    $cols = isset($data['columns']) && is_array($data['columns']) ? $data['columns'] : [];
    $social = isset($data['social']) && isset($data['social']['items']) && is_array($data['social']['items']) ? $data['social'] : null;

    // Validate
    // if (count($cols) > 3) bad('Max 3 content columns.');
    foreach ($cols as $c) {
      if (!isset($c['title'])) bad('Column needs a title');
      if (isset($c['links']) && is_array($c['links'])) {
        foreach ($c['links'] as $lnk) {
          if (!isset($lnk['label'],$lnk['url'])) bad('Each link needs label and URL');
        }
      }
    }
    // if (!$social) bad('Social column required (add at least an empty social column).');
    foreach ($social['items'] as $it) {
      if (!isset($it['icon'],$it['url'])) bad('Each social item needs icon and URL');
    }

    // Optional: simple counters for reporting
    $linkCount = 0;
    foreach ($cols as $c){ $linkCount += isset($c['links']) && is_array($c['links']) ? count($c['links']) : 0; }
    $hasSearch = 0; // not used here, keep schema happy

    $sql = "INSERT INTO nav_menus (slug,title,items_json,link_count,has_search)
            VALUES (?, 'Footer', ?, ?, ?)
            ON DUPLICATE KEY UPDATE items_json=VALUES(items_json),
                                    link_count=VALUES(link_count),
                                    has_search=VALUES(has_search)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssii', $slug, $json, $linkCount, $hasSearch);
    if (!$stmt->execute()) bad('DB write failed',500);
    $stmt->close();

    echo "<script> window.location='?saved=true'; </script>";
    exit;
}?>
    </body>
</html>