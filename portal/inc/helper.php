<?php

// --- Minimal safe sanitizer (if your own isn't loaded) ---
if (!function_exists('sanitizeHtml')) {
  function sanitizeHtml($s) {
    // Keep plain text; if you allow basic tags, swap to a whitelist.
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
  }
}

/**
 * System post into user's inbox.
 * Creates (or reuses) a single 'system' thread per (category OR fundraiser_id).
 * Returns thread_id on success; throws Exception on failure.
 *
 * $context:
 *   - Category eligibility events:
 *       ['category'=>'medical','text'=>'Eligibility set to Restricted (365 days)','meta'=>['countdown_days'=>365]]
 *   - Fundraiser events (donations/comments/status):
 *       ['fundraiser_id'=>123,'text'=>'Donation received: $50','meta'=>['donation_id'=>456,'amount'=>50]]
 */
function inbox_system_post(mysqli $conn, int $user_id, array $context) {
  mysqli_report(MYSQLI_REPORT_OFF); // we’ll handle errors ourselves

  // Normalize context
  $topic = 'system';
  $hasFundraiser = isset($context['fundraiser_id']) && (int)$context['fundraiser_id'] > 0;
  $hasCategory   = isset($context['category']) && $context['category'] !== '';

  if (!$hasFundraiser && !$hasCategory) {
    throw new Exception('inbox_system_post: context must include fundraiser_id or category');
  }

  $text = isset($context['text']) ? (string)$context['text'] : '';
  $text = sanitizeHtml($text);
  if ($text === '') {
    throw new Exception('inbox_system_post: empty text');
  }

  // JSON meta (NULL if empty)
  $metaArr = isset($context['meta']) && is_array($context['meta']) ? $context['meta'] : null;
  $metaJson = $metaArr ? json_encode($metaArr, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;

  // 1) Find existing thread for same user/topic AND same key (fundraiser or category)
  if ($hasFundraiser) {
    $fid = (int)$context['fundraiser_id'];
    $sql = "SELECT id FROM inbox_threads WHERE user_id=? AND topic=? AND fundraiser_id=? LIMIT 1";
    $stmt = $conn->prepare($sql);
    if (!$stmt) throw new Exception("Prepare 1 failed: ".$conn->error);
    $stmt->bind_param('isi', $user_id, $topic, $fid);
  } else {
    $cat = $context['category'];
    $sql = "SELECT id FROM inbox_threads WHERE user_id=? AND topic=? AND category=? LIMIT 1";
    $stmt = $conn->prepare($sql);
    if (!$stmt) throw new Exception("Prepare 2 failed: ".$conn->error);
    $stmt->bind_param('iss', $user_id, $topic, $cat);
  }
  if (!$stmt->execute()) {
    $e = $stmt->error; $stmt->close();
    throw new Exception("Execute thread lookup failed: ".$e);
  }
  $res = $stmt->get_result();
  $row = $res ? $res->fetch_assoc() : null;
  $stmt->close();

  if ($row) {
    $tid = (int)$row['id'];
  } else {
    // 2) Create thread
    if ($hasFundraiser) {
      $fid = (int)$context['fundraiser_id'];
      $sql = "INSERT INTO inbox_threads(user_id, topic, fundraiser_id, status, updated_at)
              VALUES (?, ?, ?, 'open', NOW())";
      $stmt = $conn->prepare($sql);
      if (!$stmt) throw new Exception("Prepare 3 failed: ".$conn->error);
      $stmt->bind_param('isi', $user_id, $topic, $fid);
    } else {
      $cat = $context['category'];
      $sql = "INSERT INTO inbox_threads(user_id, topic, category, status, updated_at)
              VALUES (?, ?, ?, 'open', NOW())";
      $stmt = $conn->prepare($sql);
      if (!$stmt) throw new Exception("Prepare 4 failed: ".$conn->error);
      $stmt->bind_param('iss', $user_id, $topic, $cat);
    }
    if (!$stmt->execute()) {
      $e = $stmt->error; $stmt->close();
      throw new Exception("Thread insert failed: ".$e);
    }
    $tid = (int)$conn->insert_id;
    $stmt->close();
  }

  // 3) Insert post (sender_user_id NULL, sender_type 'system')
  //    Ensure inbox_posts.meta allows NULL (JSON NULL or TEXT NULL). If JSON and NOT NULL, set '{}' here instead.
  $sql = "INSERT INTO inbox_posts(thread_id, sender_user_id, sender_type, body, meta, created_at)
          VALUES (?, NULL, 'system', ?, ?, NOW())";
  $stmt = $conn->prepare($sql);
  if (!$stmt) throw new Exception("Prepare 5 failed: ".$conn->error);

  // bind NULL to meta when no meta
  if ($metaJson === null) {
    // Workaround to bind NULL with mysqli: use bind_param then set to null via $stmt->send_long_data is overkill.
    // Instead, switch statement to dynamic SQL for null. Safer approach:
    $stmt->close();
    $sql = "INSERT INTO inbox_posts(thread_id, sender_user_id, sender_type, body, meta, created_at)
            VALUES (?, NULL, 'system', ?, NULL, NOW())";
    $stmt = $conn->prepare($sql);
    if (!$stmt) throw new Exception("Prepare 5b failed: ".$conn->error);
    $stmt->bind_param('is', $tid, $text);
  } else {
    $stmt->bind_param('iss', $tid, $text, $metaJson);
  }

  if (!$stmt->execute()) {
    $e = $stmt->error; $stmt->close();
    throw new Exception("Post insert failed: ".$e);
  }
  $stmt->close();

  // 4) Touch thread updated_at
  $conn->query("UPDATE inbox_threads SET updated_at = NOW() WHERE id = ".$tid);

  return $tid;
}
