<?php session_start(); ?>
<html>
<head>
    <title>Message</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $admin_page="1"; include('../inc/links.php'); ?>
  
</head>

<body style="background: #FDF3E7;">
    <?php include('../inc/header.php'); ?>
    <?php 
    $user_id=$_SESSION['user']['id'];
        $Q=$conn->prepare("SELECT * FROM Users where id = ?");
        $Q->bind_param('i',$user_id);
        $Q->execute();
        $result=$Q->get_result();
        $user=$result->fetch_assoc();
   
    ?>
        <div class="container ">
            <?php
// Ensure user is logged in before rendering this section
if (empty($_SESSION['user']['id'])) {
    header('Location: ../signin.php'); exit;
}
?>

<!-- BEGIN: Inbox Content (place between header/footer) -->
<style>
  .eg-inbox{display:grid;grid-template-columns:320px 1fr;gap:16px}
  .eg-threads{border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;background:#fff;display:flex;flex-direction:column;min-height:70vh}
  .eg-head{padding:10px 12px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between}
  .eg-list{overflow:auto;flex:1;max-height: 80vh;}
  .eg-item{padding:10px 12px;border-bottom:1px solid #f8fafc;cursor:pointer}
  .eg-item.active{background:#f8fafc}
  .eg-title{font-weight:600}
  .eg-meta{font-size:12px;color:#64748b}
  .eg-badge{background:#ef4444;color:#fff;border-radius:999px;padding:0 6px;font-size:11px;margin-left:6px}

  .eg-main{border:1px solid #e5e7eb;border-radius:8px;background:#fff;display:flex;flex-direction:column;min-height:70vh}
  .eg-cv-head{padding:10px 12px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between}
  .eg-cv-body{flex:1;overflow:auto;padding:16px;background:#fafafa}
  .eg-post{margin-bottom:12px;max-width:720px}
  .eg-post .eg-from{font-size:12px;color:#475569;margin-bottom:3px}
  .eg-post .eg-bubble{background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:10px}
  .eg-post.user .eg-bubble{background:#ecfeff;border-color:#a5f3fc}
  .eg-composer{border-top:1px solid #f1f5f9;padding:10px 12px;display:flex;gap:8px}
  .eg-composer textarea{flex:1;resize:vertical;min-height:60px;}
  .eg-btn{border:1px solid #cbd5e1;background:#f8fafc;padding:6px 10px;border-radius:6px;cursor:pointer}
  .eg-btn-primary{background:#2563eb;color:#fff;border-color:#1d4ed8}
  .eg-btn:disabled{opacity:.6;cursor:not-allowed}
  .eg-empty{padding:24px;text-align:center;color:#64748b}
  .eg-tag{font-size:11px;background:#e2e8f0;border-radius:999px;padding:2px 6px;margin-left:6px}
  .eg-cat button{margin-right:6px}
</style>

<div class="container-fluid">
  <h4 class="header-title mt-0 mb-3">Inbox</h4>

  <div class="eg-inbox">
    <!-- Threads -->
    <div class="eg-threads">
      <div class="eg-head">
        <div><strong>Your Threads</strong></div>
        <div class="dropdown">
          <button class="eg-btn eg-btn-sm dropdown-toggle" data-bs-toggle="dropdown">New</button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="#" id="egNewGeneral">General Inquiry</a></li>
            <li><hr class="dropdown-divider"></li>
            <li class="px-3 pt-1 text-muted" style="font-size:12px;">Challenge Category:</li>
            <li class="px-2 pb-2 eg-cat">
              <button class="eg-btn eg-btn-sm" data-cat="medical">Medical</button>
              <button class="eg-btn eg-btn-sm" data-cat="living">Living</button>
              <button class="eg-btn eg-btn-sm" data-cat="memorial">Memorial</button>
              <button class="eg-btn eg-btn-sm" data-cat="school">School</button>
            </li>
          </ul>
        </div>
      </div>
      <div class="eg-list" id="egThreadList">
        <div class="eg-empty">No threads yet. Start a <a href="#" id="egNewGeneralInline">General Inquiry</a>.</div>
      </div>
    </div>

    <!-- Conversation -->
    <div class="eg-main">
      <div class="eg-cv-head">
        <div id="egCvTitle">Select a thread</div>
        <div id="egCvMeta" class="text-muted" style="font-size:12px;"></div>
      </div>
      <div class="eg-cv-body" id="egCvBody">
        <div class="eg-empty">Pick a thread from the left to view the conversation.</div>
      </div>
      <div class="eg-composer">
        <textarea id="egComposer" placeholder="Write a message..." disabled></textarea>
        <button id="egSend" class="eg-btn eg-btn-primary" disabled>Send</button>
      </div>
    </div>
  </div>
</div>

<!-- END: Inbox Content -->

        </div>
           
    </div>
<!-- Popper.js (required for Bootstrap tooltips, dropdowns, etc.) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <?php include('../inc/footer_links.php'); ?>

<script>
(function(){
  let currentThreadId = null;
  let poll = null;
  const $list = $('#egThreadList');
  const $body = $('#egCvBody');
  const $title = $('#egCvTitle');
  const $meta = $('#egCvMeta');
  const $txt = $('#egComposer');
  const $send = $('#egSend');

  function esc(s){ return $('<div/>').text(String(s||'')).html(); }
  function topicLabel(t){
    if (t==='general_inquiry') return 'General Inquiry';
    if (t==='category_challenge') return 'Category Challenge';
    if (t==='system') return 'System';
    if (t==='direct') return 'Specialist';
    return t;
  }

  function loadThreads(){
    $.get('../inc/functions.php', { type:'inbox_list_threads' }, function(r){
      if (!r || r.status!=='success') return;
      const rows = r.data || [];
      if (!rows.length){
        $list.html('<div class="eg-empty">No threads yet. Start a <a href="#" id="egNewGeneralInline2">General Inquiry</a>.</div>');
        $('#egNewGeneralInline2,#egNewGeneralInline').off('click').on('click', newGeneral);
        return;
      }
      const html = rows.map(t => {
        const unread = t.unread_count>0 ? `<span class="eg-badge">${t.unread_count}</span>` : '';
        const cat = t.category ? ' • '+t.category.charAt(0).toUpperCase()+t.category.slice(1) : '';
        const title = esc(topicLabel(t.topic) + cat);
        const snippet = esc(t.last_snippet || '');
        return `
          <div class="eg-item" data-id="${t.id}">
            <div class="eg-title">${title} ${unread}</div>
            <div class="eg-meta">${esc(t.updated_ago || '')}</div>
            <div class="eg-meta">${snippet}</div>
          </div>`;
      }).join('');
      $list.html(html);
      $list.find('.eg-item').on('click', function(){
        openThread(parseInt(this.getAttribute('data-id'),10));
      });
      if (currentThreadId){
        $list.find(`.eg-item[data-id="${currentThreadId}"]`).addClass('active');
      }
    }, 'json');
  }

  function renderPosts(posts){
    if (!posts.length){
      $body.html('<div class="eg-empty">No posts yet.</div>');
      return;
    }
    const html = posts.map(p => {
      const who = p.sender_type==='user' ? 'You' : (p.sender_type==='specialist' ? 'Specialist' : 'System');
      const klass = p.sender_type==='user' ? 'user' : '';
      return `
        <div class="eg-post ${klass}">
          <div class="eg-from">${esc(who)} • ${esc(p.created_at_readable)}</div>
          <div class="eg-bubble">${p.body_html}</div>
        </div>`;
    }).join('');
    $body.html(html);
    $body.scrollTop($body[0].scrollHeight);
  }

  function openThread(id){
    currentThreadId = id;
    $list.find('.eg-item').removeClass('active');
    $list.find(`.eg-item[data-id="${id}"]`).addClass('active');

    $.get('../inc/functions.php', { type:'inbox_get', thread_id:id }, function(r){
      if (!r || r.status!=='success') return;
      const t = r.thread;
      renderPosts(r.posts || []);
      $title.html( esc(topicLabel(t.topic)) + (t.category ? `<span class="eg-tag">${esc(t.category)}</span>` : '') );
      $meta.text(t.status_label || '');
      const can = r.can_post === true;
      $txt.prop('disabled', !can);
      $send.prop('disabled', !can);
      if (poll) clearInterval(poll);
      poll = setInterval(() => refresh(id), 10000);
    }, 'json');
  }

  function refresh(id){
    $.get('../inc/functions.php', { type:'inbox_get', thread_id:id }, function(r){
      if (!r || r.status!=='success') return;
      renderPosts(r.posts || []);
      loadThreads(); // refresh unread/snippets
    }, 'json');
  }

  function send(){
    const body = $txt.val().trim();
    if (!body || !currentThreadId) return;
    $send.prop('disabled', true);
    $.post('../inc/functions.php', { type:'inbox_post', thread_id: currentThreadId, body }, function(r){
      $send.prop('disabled', false);
      if (!r || r.status!=='success') return;
      $txt.val('');
      refresh(currentThreadId);
    }, 'json');
  }

  function newGeneral(e){ if (e) e.preventDefault();
    const text = prompt('Describe your question or issue:'); if (!text) return;
    $.post('../inc/functions.php', { type:'inbox_create_general', body: text }, function(r){
      if (r && r.status==='success'){ loadThreads(); openThread(r.thread_id); }
    }, 'json');
  }

  function newCategory(cat){
    const text = prompt('Explain why your category eligibility should be reconsidered ('+cat+'):'); if (!text) return;
    $.post('../inc/functions.php', { type:'inbox_create_category_challenge', category: cat, body: text }, function(r){
      if (r && r.status==='success'){ loadThreads(); openThread(r.thread_id); }
    }, 'json');
  }

  // events
//   $('#egNewGeneral,#egNewGeneralInline').on('click', newGeneral);
$(document).on('click', '#egNewGeneral, #egNewGeneralInline, #egNewGeneralInline2', function (e) {
  e.preventDefault();
  newGeneral(e);
});
  $('.eg-cat button').on('click', function(){ newCategory(this.getAttribute('data-cat')); });
  $send.on('click', send);
  $txt.on('keydown', function(e){ if (e.key==='Enter' && (e.ctrlKey || e.metaKey)) send(); });

  // init
  loadThreads();
})();
</script>
</body>

</html>