<?php
// error_reporting(E_ALL);
// ini_set('display_errors', '1');
session_start();
require_once '../db/config.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
  http_response_code(400);
  exit('Invalid user');
}
$userId = (int)$_GET['id'];

// Security: ensure current user is allowed to export this user’s data.
// If only admins/specialists should export, gate here.
if (!isset($_SESSION['user'])) {
  http_response_code(401);
  exit('Unauthorized');
}

// helper: eligibility
function eligibilityForRow($row){
  $today = new DateTime('today');
  if ((int)$row['in_progress'] === 1) return ['In Progress','N/A'];
  if (!empty($row['until_date'])) {
    $ud = DateTime::createFromFormat('Y-m-d', $row['until_date']);
    if ($ud && $ud > $today) {
      $diff = (int)$today->diff($ud)->format('%a');
      return ['Restricted', (string)$diff];
    }
  }
  return ['Eligible','0'];
}

$mapNames = ['medical'=>'Medical','living'=>'Living Expenses','memorial'=>'Memorial','school'=>'School'];
// Ensure no output before headers
if (ob_get_level()) { ob_end_clean(); }

$filename = "fundraiser_status_user_{$userId}_" . date('Ymd_His') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="'.$filename.'"');
header('Pragma: no-cache');
header('Expires: 0');

$out = fopen('php://output','w');
// Optional: add BOM for Excel on Windows
fwrite($out, "\xEF\xBB\xBF");

fputcsv($out, ['Bill Type','Eligibility','Countdown (days)','Updated At']);

$sql = "SELECT * FROM user_category_status 
        WHERE user_id={$userId}
        ORDER BY FIELD(category,'medical','living','memorial','school')";
$res = $conn->query($sql);

while ($row = $res->fetch_assoc()) {
  [$label,$countdown] = eligibilityForRow($row);
  fputcsv($out, [
    $mapNames[$row['category']] ?? $row['category'],
    $label,
    $countdown,
    $row['updated_at'] ?: ''
  ]);
}
fclose($out);
exit;
