<?php
include('../db/config.php');
// Send message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] == 'send') {
    $fundraise_id = intval($_POST['fundraise_id']);
    $sender_type = $_POST['sender_type'];
    $sender_id = intval($_POST['sender_id']);
    $message = trim($_POST['message']);
    $msg_date = date('Y-m-d');
    $msg_time = date('H:i:s');
    $filePath = '';

    if (isset($_FILES['Attach_file']) && $_FILES['Attach_file']['error'] == 0) {
        $target_dir = "uploads/";
        $file_name = basename($_FILES["Attach_file"]["name"]);
        $target_file = $target_dir . time() . "_" . $file_name;
        if (move_uploaded_file($_FILES["Attach_file"]["tmp_name"], $target_file)) {
            $filePath = $target_file;
        }
    }

    if ($message === '' && $filePath === '') {
        echo "Empty message and no file!";
        exit;
    }

    // If both, concatenate message and file link
    if ($filePath !== '') {
        $fileLink = "<a href='https://evergracefinancial.com/user/$filePath' target='_blank'>Download Attachment</a>";
        $message .= ($message ? "<br>" : "") . $fileLink;
    }
    $sender_name = $_POST['sender_name']; // New
    $stmt = $conn->prepare("INSERT INTO messages (fundraise_id, sender_type, sender_id, sender_name, message, msg_date, msg_time) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isissss", $fundraise_id, $sender_type, $sender_id, $sender_name, $message, $msg_date, $msg_time);
    $stmt->execute();
    echo "Message and/or file sent.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $_GET['action'] == 'fetch') {
    $fundraise_id = intval($_GET['fundraise_id']);

    $stmt = $conn->prepare("SELECT * FROM messages WHERE fundraise_id = ? ORDER BY msg_date ASC, msg_time ASC");
    $stmt->bind_param("i", $fundraise_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $messages = [];
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
    echo json_encode($messages);
    exit;
}

?>
