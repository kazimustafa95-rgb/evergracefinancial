<?php
// -----------------------------------------------------------------------------
// Universal item fetcher for dropdowns in Page Builder / Fundraiser module
// Supports both parent-based tables (Religion, University, Interest)
// and flat tables (Demographic, etc.)
// -----------------------------------------------------------------------------

include('../db/config.php'); // adjust this path to your configuration

header('Content-Type: application/json; charset=utf-8');

$type = $_GET['type'] ?? '';
$table = null;

// Map incoming "type" names to actual database tables
switch ($type) {
  case 'Religion':     $table = 'Religion'; break;
  case 'University':   $table = 'University'; break;
  case 'Interests':    $table = 'Interest'; break;
  case 'Demographic':  $table = 'Demographic'; break; // new table example
  default:
    echo json_encode([]); // return empty array if no match
    exit;
}

// --- Safety: ensure the table name only contains letters/underscores ---
if (!preg_match('/^[A-Za-z_]+$/', $table)) {
    echo json_encode([]);
    exit;
}

// --- Check if "parent_id" column exists in the table ---
$hasParent = false;
$check = $conn->query("SHOW COLUMNS FROM `$table` LIKE 'parent_id'");
if ($check && $check->num_rows > 0) {
    $hasParent = true;
}

// --- Build safe SQL query ---
if ($hasParent) {
    $sql = "SELECT name FROM `$table` WHERE parent_id IS NULL OR parent_id = 0 ORDER BY name ASC";
} else {
    $sql = "SELECT name FROM `$table` ORDER BY name ASC";
}

$result = $conn->query($sql);
$rows = [];

if ($result && $result->num_rows > 0) {
    while ($r = $result->fetch_assoc()) {
        // Return a normalized format: [{ "name": "Value" }]
        $rows[] = ['name' => $r['name']];
    }
}

// --- Output JSON safely ---
echo json_encode($rows, JSON_UNESCAPED_UNICODE);
