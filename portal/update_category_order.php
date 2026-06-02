<?php
require_once '../db/config.php'; // or wherever your DB connection is

if (!empty($_POST['orderedIds']) && is_array($_POST['orderedIds'])) {
    $orderedIds = $_POST['orderedIds'];
    $table_name=$_POST['table_name'];
    foreach ($orderedIds as $order => $cat_id) {
        $cat_id = intval($cat_id);
        $order = intval($order) + 1; // +1 so it starts from 1 not 0
        $stmt = $conn->prepare("UPDATE $table_name SET permanent_order = ? WHERE id = ?");
        $stmt->bind_param('ii', $order, $cat_id);
        $stmt->execute();
        $stmt->close();
    }

    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
}
