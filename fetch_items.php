<?php
// Simple helper to return parent-level items by type
include('db/config.php'); // or your existing $conn file

header('Content-Type: application/json');

$type = $_GET['type'] ?? '';
$table = null;

switch($type){
  case 'Religion': $table='Religion'; break;
  case 'University': $table='University'; break;
  case 'Interests': $table='Interest'; break;
  default: echo json_encode([]); exit;
}

$q = $conn->query("SELECT name FROM $table WHERE parent_id IS NULL OR parent_id=0 ORDER BY name ASC");
$rows = [];
while($r = $q->fetch_assoc()){
  $rows[] = ['name' => $r['name']];
}
echo json_encode($rows);
