<?php
session_start();
include('../db/config.php');
// Include PHPMailer or use the mail() function if preferred (e.g., for simpler email sending)

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and get form data
    $to_email = filter_var($_POST['to_email'], FILTER_SANITIZE_EMAIL);
    $cc_email = filter_var($_POST['cc'], FILTER_SANITIZE_EMAIL);
    $bcc_email = filter_var($_POST['bcc'], FILTER_SANITIZE_EMAIL);
    $subject = filter_var($_POST['subject'], FILTER_SANITIZE_STRING);
    $message = $_POST['message']; // This is the content from the Summernote editor
    $comment_id = $_POST['comment_id'];

    // Use PHPMailer or PHP's mail function to send the email
    // Example using mail() function:
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-Type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: noreply@example.com" . "\r\n";
    if ($cc_email) {
        $headers .= "Cc: " . $cc_email . "\r\n";
    }
    if ($bcc_email) {
        $headers .= "Bcc: " . $bcc_email . "\r\n";
    }

     $body = "
        <html>
        <head>
            <title>" . $subject . "</title>
        </head>
        <body>
            <h3>Reply to your fundraise query</h3>
            <p>" . nl2br($message) . "</p>
        </body>
        </html>
    ";

    // Send email
    $mail_sent = mail($to_email, $subject, $body, $headers);

    // Check if the email is sent successfully
    if ($mail_sent) {
        $Q="INSERT INTO `comments_query_reply`(`comment_id`, `reply`, `user_id`) VALUES ('$comment_id','$message','".$_SESSION['user']['id']."')";
       mysqli_query($conn,$Q);
        echo "<script> window.location='read_comment.php?id=$comment_id'; </script>";
    } else {
        echo "There was an error sending the email.";
    }

    // Optionally, store the email reply in the database or perform other actions (e.g., update comment status)
}
?>
