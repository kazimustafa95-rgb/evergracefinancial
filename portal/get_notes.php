<?php 

include '../db/config.php';
$lender_id = (int) $_POST['lender_id']; // always cast to int for safety

$sql = "SELECT * FROM lender_notes WHERE lender_id = $lender_id ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($note = mysqli_fetch_assoc($result)) {
        echo "<div class='d-flex justify-content-between border p-2'>
                <span>{$note['note']}</span>
                <button class='btn btn-danger btn-sm' onclick='deleteNote({$note['id']})'>Delete</button>
              </div>";
    }
} else {
    echo "<div class='text-muted'>No notes available.</div>";
}

?>