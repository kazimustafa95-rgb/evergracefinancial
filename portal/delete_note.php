<?php

include '../db/config.php';
$id = (int)$_POST['id'];
$conn->query("DELETE FROM lender_notes WHERE id = $id");

?>