<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Inbox (Specialist) | Evergrace</title>
  <?php include('inc/links.php'); ?>
  <?php
    if (empty($_SESSION['user']['id'])) { echo "<script>window.location='signin.php';</script>"; exit; }
    $userId = (int)$_SESSION['user']['id'];
    // Require staff
    $isStaff = userHasRole($userId,'Specialist',$conn) || userHasRole($userId,'Manager',$conn) || userHasRole($userId,'Executive',$conn) || userHasRole($userId,'admin',$conn);
    if (!$isStaff) { echo "<script>window.location='index.php';</script>"; exit; }
  ?>
  <style>
    .eg-admin{display:grid;grid-template-columns:360px 1fr;gap:16px}
    .eg-panel{border:1px solid #e5e7eb;border-radius:8px;background:#fff;min-height:70vh;display:flex;flex-direction:column}
    .eg-head{padding:10px 12px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;justify-content:space-between;flex-direction: column;}
    .eg-filters{display:flex;gap:8px;flex-wrap:wrap}
    .eg-list{overflow:auto;flex:1}
    .eg-item{padding:10px 12px;border-bottom:1px solid #f8fafc;cursor:pointer}
    .eg-item.active{background:#f8fafc}
    .eg-title{font-weight:600}
    .eg-meta{font-size:12px;color:#64748b}
    .eg-badge{background:#ef4444;color:#fff;border-radius:999px;padding:0 6px;font-size:11px;margin-left:6px}
    .eg-cv-head{padding:10px 12px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;gap:12px}
    .eg-cv-body{flex:1;overflow:auto;padding:16px;background:#fafafa}
    .eg-post{margin-bottom:12px;max-width:760px}
    .eg-post .from{font-size:12px;color:#475569;margin-bottom:3px}
    .eg-post .bubble{background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:10px}
    .eg-post.specialist .bubble{background:#eef2ff;border-color:#c7d2fe}
    .eg-post.system .bubble{background:#f1f5f9;border-color:#e2e8f0}
    .eg-composer{border-top:1px solid #f1f5f9;padding:10px 12px;display:flex;gap:8px}
    .eg-composer textarea{flex:1;min-height:60px;resize:vertical}
    .eg-btn{border:1px solid #cbd5e1;background:#f8fafc;padding:6px 10px;border-radius:6px;cursor:pointer}
    .eg-btn-primary{background:#2563eb;color:#fff;border-color:#1d4ed8}
    .eg-btn:disabled{opacity:.6;cursor:not-allowed}
    .eg-empty{padding:24px;text-align:center;color:#64748b}
    .eg-tag{font-size:11px;background:#e2e8f0;border-radius:999px;padding:2px 6px;margin-left:6px}
    .eg-toolbar{display:flex;align-items:center;gap:8px}
    .eg-form-inline{display:flex;gap:6px;flex-wrap:wrap}
    .eg-form-inline .form-control{height:32px;padding:4px 8px}
  </style>
</head>
<body>

<!-- Top Bar Start -->
<?php include('inc/topbar.php'); ?>
<!-- Top Bar End -->

<div class="page-wrapper-img">
  <div class="page-wrapper-img-inner">
    <div class="sidebar-user media">
      <?php if($_SESSION['user']['image']){ ?>
        <img src="assets/images/users/<?php echo $_SESSION['user']['image'] ?>" class="rounded-circle img-thumbnail mb-1" alt="user">
      <?php } else { ?>
        <img src="assets/images/users/user-4.jpg" class="rounded-circle img-thumbnail mb-1" alt="user">
      <?php } ?>
      <span class="online-icon"><i class="mdi mdi-record text-success"></i></span>
      <div class="media-body">
        <h5 class="text-light"><?php echo $_SESSION['user']['fname']." ".$_SESSION['user']['lname']; ?></h5>
        <ul class="list-unstyled list-inline mb-0 mt-2">
          <li class="list-inline-item"><a data-toggle="tooltip" title="Profile" href="edit-user.php?id=<?php echo $_SESSION['user']['id'] ?>"><i class="mdi mdi-account text-light"></i></a></li>
          <li class="list-inline-item"><a data-toggle="tooltip" title="Logout" href="logout.php"><i class="mdi mdi-power text-danger"></i></a></li>
        </ul>
      </div>
    </div>
    <div class="row"><div class="col-sm-12"><div class="page-title-box">
      <h4 class="page-title mb-2"><i class="mdi mdi-forum-outline mr-2"></i>Inbox (Specialist)</h4>
      <div class=""><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Inbox</li>
      </ol></div>
    </div></div></div>
  </div>
</div>

<div class="page-wrapper">
  <div class="page-wrapper-inner">
    <?php include('inc/left_sidebar.php'); ?>
    <div class="page-content">
      <div class="container-fluid">

        <div class="eg-admin">
          <!-- Left: Threads + Filters -->
          <div class="eg-panel">
            <div class="eg-head">
              <div class="eg-filters eg-form-inline">
                <input type="text" id="f_q" class="form-control" placeholder="Search user/name/email…">
                <select id="f_status" class="form-control">
                  <option value="">All Status</option>
                  <option value="open">Open</option>
                  <option value="awaiting_user">Awaiting User</option>
                  <option value="awaiting_specialist">Awaiting Specialist</option>
                  <option value="closed">Resolved</option>
                </select>
                <select id="f_topic" class="form-control">
                  <option value="">All Topics</option>
                  <option value="general_inquiry">General Inquiry</option>
                  <option value="category_challenge">Category Challenge</option>
                  <option value="system">System</option>
                  <option value="direct">Direct</option>
                </select>
                <select id="f_category" class="form-control">
                  <option value="">Any Category</option>
                  <option value="medical">Medical</option>
                  <option value="living">Living</option>
                  <option value="memorial">Memorial</option>
                  <option value="school">School</option>
                </select>
              </div>
              <div class="eg-toolbar">
                <button type="button" class="eg-btn" data-toggle="modal" data-target="#newDirectModal">New Direct Message</button>
              </div>
            </div>
            <div class="eg-list" id="tList" style="max-height: 500px;">
              <div class="eg-empty">No threads. Adjust filters or create a Direct thread.</div>
            </div>
          </div>

          <!-- Right: Conversation -->
          <div class="eg-panel">
            <div class="eg-cv-head">
              <div id="cvTitle">Select a thread</div>
              <div class="eg-form-inline">
                <select id="threadStatus" class="form-control" disabled>
                  <option value="open">Open</option>
                  <option value="awaiting_user">Awaiting User</option>
                  <option value="awaiting_specialist">Awaiting Specialist</option>
                  <option value="closed">Resolved</option>
                </select>
              </div>
            </div>
            <div class="eg-cv-body" id="cvBody">
              <div class="eg-empty">Pick a thread from the left to view the conversation.</div>
            </div>
            <div class="eg-composer">
              <textarea id="composer" placeholder="Write a reply…" disabled></textarea>
              <button id="send" class="eg-btn eg-btn-primary" disabled>Send</button>
            </div>
          </div>
        </div>

      </div>
      <?php include('inc/footer.php'); ?>
    </div>
  </div>
</div>

<!-- New Direct Modal (Bootstrap 4) -->
<div class="modal fade" id="newDirectModal" tabindex="-1" role="dialog" aria-labelledby="newDirectTitle" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form class="modal-content" id="newDirectForm">
      <div class="modal-header">
        <h5 class="modal-title" id="newDirectTitle">New Direct Thread</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
        <?php
            // Preload dropdown options: all active Users with role "User"
            $usersForSelect = [];
            $sql = "
            SELECT u.id, u.fname, u.lname, u.email
            FROM Users u
            JOIN roles r ON r.id = u.role_id
            WHERE r.role_name = 'User'
            -- Optional: only active users if you track status
            -- AND u.status = 1
            ORDER BY u.fname, u.lname
            LIMIT 500
            ";
            if ($res = $conn->query($sql)) {
            while ($row = $res->fetch_assoc()) {
                $usersForSelect[] = $row;
            }
            $res->close();
            }
        ?>

      <div class="modal-body">
        <div class="form-group">
          <label for="nd_user_id">Select User</label>
          <select id="nd_user_id" class="form-control" required>
            <option value="">— Select a user —</option>
            <?php foreach ($usersForSelect as $u): 
                  $label = trim(($u['fname'] ?? '').' '.($u['lname'] ?? ''));
                  $email = $u['email'] ?? '';
                  $text  = $label !== '' ? $label : ('User #'.$u['id']);
                  $display = $email ? ($text.' — '.$email) : $text;
            ?>
              <option value="<?php echo (int)$u['id']; ?>">
                <?php echo htmlspecialchars($display, ENT_QUOTES, 'UTF-8'); ?>
              </option>
            <?php endforeach; ?>
          </select>
          <small class="text-muted">Showing up to 500 users with role “User”.</small>
        </div>

        <div class="form-group mt-2">
          <label for="nd_body">First message</label>
          <textarea class="form-control" id="nd_body" rows="3" placeholder="Message to the user…" required></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
        <button class="btn btn-primary" type="submit">Create</button>
      </div>
    </form>
  </div>
</div>



<?php include('inc/footer_links.php'); ?>
<script>
(function(){
  let cur = null; let poll=null;
  const $list = $('#tList'), $title=$('#cvTitle'), $body=$('#cvBody');
  const $status = $('#threadStatus'), $txt=$('#composer'), $send=$('#send');

  const f = () => ({
    q: $('#f_q').val().trim(),
    status: $('#f_status').val(),
    topic: $('#f_topic').val(),
    category: $('#f_category').val()
  });

  function esc(s){ return $('<div/>').text(String(s||'')).html(); }
  function tLabel(t){
    if (t==='general_inquiry') return 'General Inquiry';
    if (t==='category_challenge') return 'Category Challenge';
    if (t==='system') return 'System';
    if (t==='direct') return 'Direct';
    return t;
  }

  function loadThreads(){
    const params = Object.assign({ type:'inbox_admin_list_threads' }, f());
    $.get('/inc/functions.php', params, function(r){
      if (!r || r.status!=='success'){ return; }
      const rows = r.data || [];
      if (!rows.length){
        $list.html('<div class="eg-empty">No threads match filters.</div>');
        return;
      }
      const html = rows.map(x=>{
        const badge = x.unread_count>0 ? `<span class="eg-badge">${x.unread_count}</span>` : '';
        const user = `${esc(x.user_name||'')} (${esc(x.user_email||'')})`;
        const topic = tLabel(x.topic);
        const cat = x.category ? ` • ${x.category}` : '';
        const title = `${esc(topic+cat)} — ${user}`;
        const snip = esc(x.last_snippet||'');
        return `<div class="eg-item" data-id="${x.id}">
          <div class="eg-title">${title} ${badge}</div>
          <div class="eg-meta">${esc(x.updated_ago||'')}</div>
          <div class="eg-meta">${snip}</div>
        </div>`;
      }).join('');
      $list.html(html);
      $list.find('.eg-item').on('click', function(){ openThread(parseInt(this.getAttribute('data-id'),10)); });
      if (cur){ $list.find(`.eg-item[data-id="${cur}"]`).addClass('active'); }
    },'json');
  }

  function renderPosts(posts){
    if (!posts.length){ $body.html('<div class="eg-empty">No posts yet.</div>'); return; }
    const html = posts.map(p=>{
      const who = p.sender_type==='user' ? 'User' : (p.sender_type==='specialist' ? 'Specialist' : 'System');
      const klass = p.sender_type==='specialist' ? 'specialist' : (p.sender_type==='system' ? 'system' : '');
      return `<div class="eg-post ${klass}">
        <div class="from">${esc(who)} • ${esc(p.created_at_readable)}</div>
        <div class="bubble">${p.body_html}</div>
      </div>`;
    }).join('');
    $body.html(html);
    $body.scrollTop($body[0].scrollHeight);
  }

  function openThread(id){
    cur = id;
    $list.find('.eg-item').removeClass('active');
    $list.find(`.eg-item[data-id="${id}"]`).addClass('active');

    $.get('/inc/functions.php', { type:'inbox_admin_get', thread_id:id }, function(r){
      if (!r || r.status!=='success') return;
      const t = r.thread; renderPosts(r.posts||[]);
      const right = `User #${t.user_id} — ${esc(t.user_name||'')} (${esc(t.user_email||'')})` +
                    (t.category ? ` <span class="eg-tag">${esc(t.category)}</span>` : '') +
                    ` <span class="eg-tag">${esc(t.topic)}</span>`;
      $title.html(right);
      $status.val(t.status).prop('disabled', false);
      $txt.prop('disabled', !r.can_post); $send.prop('disabled', !r.can_post);
      if (poll) clearInterval(poll);
      poll = setInterval(()=>refresh(id), 10000);
    }, 'json');
  }

  function refresh(id){
    $.get('/inc/functions.php', { type:'inbox_admin_get', thread_id:id }, function(r){
      if (!r || r.status!=='success') return;
      renderPosts(r.posts||[]); loadThreads();
    }, 'json');
  }

  // Filters
  $('#f_q,#f_status,#f_topic,#f_category').on('input change', function(){ loadThreads(); });

  // Change status
  $status.on('change', function(){
    if (!cur) return;
    const v = $(this).val();
    $.post('/inc/functions.php', { type:'inbox_admin_set_status', thread_id:cur, status:v }, function(r){
      if (r && r.status==='success'){ loadThreads(); }
    }, 'json');
  });

  // Send
  function send(){
    const body = $txt.val().trim(); if (!body || !cur) return;
    $send.prop('disabled', true);
    $.post('/inc/functions.php', { type:'inbox_admin_post', thread_id:cur, body }, function(r){
      $send.prop('disabled', false);
      if (r && r.status==='success'){ $txt.val(''); refresh(cur); }
    }, 'json');
  }
  $send.on('click', send);
  $txt.on('keydown', function(e){ if (e.key==='Enter' && (e.ctrlKey||e.metaKey)) send(); });

  // New Direct
  $('#newDirectForm').on('submit', function(e){
    e.preventDefault();
    const uid = parseInt($('#nd_user_id').val(),10);
    const body = $('#nd_body').val().trim();
    if (!uid || !body) return;
    $.post('/inc/functions.php', { type:'inbox_admin_new_direct', user_id:uid, body }, function(r){
      if (r && r.status==='success'){
        $('#newDirectModal').modal('hide');
        $('#nd_user_id').val(''); $('#nd_body').val('');
        loadThreads(); openThread(r.thread_id);
      }
    }, 'json');
  });

  // init
  loadThreads();
})();
</script>
<!-- after footer links -->
<script>
$(function(){
  if ($.fn.select2) {
    $('#nd_user_id').select2({ width: '100%' });
  }
});
</script>

</body>
</html>
