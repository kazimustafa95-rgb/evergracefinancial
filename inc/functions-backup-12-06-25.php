<?php
session_start();
include("../db/config.php");
require_once '../twilio/vendor/autoload.php'; // Composer autoloader
require '../plugins/phpmailer/vendor/autoload.php';
require '../emails/otp_template.php'; // Include the email layout
require_once '../portal/inc/helper.php';

    // ini_set('display_errors', 1);
    // error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


use Twilio\Rest\Client;
$mail = new PHPMailer(true);
 // Server settings
    $mail->isSMTP();
    $mail->Host = 'n535eg.com';       // e.g., smtp.gmail.com
    $mail->SMTPAuth = true;
    $mail->Username = 'test@n535eg.com';      // your SMTP username
    $mail->Password = 'z1x1c1V1@';        // your SMTP password
    $mail->SMTPSecure = 'ssl';               // ssl or tls
    $mail->Port = 465;                       // 465 for ssl, 587 for tls
if(isset($_POST['type']) && $_POST['type'] == 'send_otp_code') {
    // print_r($_POST);
    // die();
    if($_POST['v_type']!='email'){
           // Extract country code and clean phone number
        $code = explode('+', $_POST['country_code']);
        $cleaned_phone = preg_replace('/\D/', '', $_POST['phone']);
    
        // // Check if the phone number starts with "0" and remove only the first "0"
        // if (substr($cleaned_phone, 0, 1) === "0") {
        //     $cleaned_phone = substr($cleaned_phone, 1);
        // }
    
        $phone = '+' . $code[1] .' '. $_POST['phone'];
    
        // Twilio credentials (replace with your own)
        $sid = 'ACfb7b646910b614dcec98bd3262ca858b';
        $token = 'f679d915e05fecbbc37e70cfac464a8c';
        $twilio_phone_number = '+18283725273'; // Your Twilio phone number
    
        // Create a Twilio client instance
        $client = new Client($sid, $token);
    
        // Generate a random OTP code (you can customize it)
        $otp_code = rand(111111, 999999);
        $SQL="UPDATE `Users` SET `status`='0',`verify_code`='$otp_code',`IsVerify`='No' WHERE id='".$_SESSION['user']['id']."'";
                        mysqli_query($conn,$SQL);
        try {
            // Send SMS via Twilio
            $message = $client->messages->create(
                $phone, // To phone number
                [
                    'from' => $twilio_phone_number, // Your Twilio phone number
                    'body' => "Your OTP code is: " . $otp_code // Message content
                ]
            );
    
            // Store OTP in session or database for verification later
            $_SESSION['otp_code'] = $otp_code;
    
            // Respond with success message
            echo 1;
        } catch (Exception $e) {
             echo 1;
            // Handle any errors
            // echo json_encode(['status' => 'error', 'message' => 'Error sending OTP: ' . $e->getMessage()]);
        }
    }else{
        try {
            $otp = rand(111111, 999999);
                    $SQL="UPDATE `Users` SET `status`='0',`verify_code`='$otp',`IsVerify`='No' WHERE id='".$_SESSION['user']['id']."'";
                        mysqli_query($conn,$SQL);
            $user_email = $_POST['email'];
        
       
        
            // Recipients
            $mail->setFrom('test@n535eg.com', 'Evergrace');
            $mail->addAddress($user_email);
        
            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Your OTP Code';
            $mail->Body    = getOtpTemplate($otp);
        
            $mail->send();
            echo '1';
        } catch (Exception $e) {
            echo "Mailer Error: {$mail->ErrorInfo}";
        }
    }
 
}

if(isset($_POST['type']) && $_POST['type']=='verify_verification_code'){
    $q="SELECT * FROM Users where id='".$_SESSION['user']['id']."'";
    $req=mysqli_query($conn,$q);
    $row=mysqli_fetch_assoc($req);
    
    if(isset($_POST['country_code'])){
        $code = explode('+', $_POST['country_code']);
    }else{
        $code[1] = 0;
    }
            
    if($_POST['code']==$row['verify_code']){
  
         $SQL="UPDATE `Users` SET `status`='1',`verify_code`='',`IsVerify`='Yes', `phone`='+".$code[1].str_replace(' ','',$_POST['phone'] ?? '')."' WHERE id='".$_SESSION['user']['id']."'";
   
        if(mysqli_query($conn,$SQL)){
       
            $_SESSION['user']['status']='1';
              $_SESSION['user']['verify_code']='';
                    $_SESSION['user']['IsVerify']='Yes';
            echo $_POST['code'];
        }
    }else{
        echo 'error';
    }
}
if (isset($_POST['type']) && $_POST['type'] == 'signup_donee_modal') {

    // Extract the form data
    extract($_POST);

    // Step 1: Check if email already exists
    $email_check_query = "SELECT * FROM `Users` WHERE `email` = ?";
    if ($stmt = mysqli_prepare($conn, $email_check_query)) {
        mysqli_stmt_bind_param($stmt, "s", $email); // "s" stands for string
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            // Email already exists, redirect with error message
            echo "1";
            exit();
        } else {
            // Step 2: If email is not taken, hash the password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);  // Use BCRYPT to hash the password

            // Generate a verification code
            $code = rand(111111, 999999);

            // Prepare the insert query using a prepared statement to avoid SQL injection
            $insert_query = "INSERT INTO `Users`(`fname`, `lname`, `email`, `password`, `status`, `image`, `Bio`, `verify_code`, `IsVerify`)
                             VALUES (?, ?, ?, ?, 0, '', '', ?, 'No')";

            if ($stmt = mysqli_prepare($conn, $insert_query)) {
                mysqli_stmt_bind_param($stmt, "sssss", $fname, $lname, $email, $password, $code);
                
                if (mysqli_stmt_execute($stmt)) {
                    // Insert success, fetch the user details
                    $select_query = "SELECT * FROM `Users` WHERE `email` = ? ORDER BY `id` DESC LIMIT 1";
                    if ($stmt_select = mysqli_prepare($conn, $select_query)) {
                        mysqli_stmt_bind_param($stmt_select, "s", $email);
                        mysqli_stmt_execute($stmt_select);
                        $result_select = mysqli_stmt_get_result($stmt_select);
                        $row = mysqli_fetch_assoc($result_select);

                        // Store user in session
                        $_SESSION['user'] = $row;
                        
                        echo "2";  // Indicating successful signup
                    }
                }
            }
        }
    }
}

if(isset($_POST['type']) && $_POST['type']=='popup_login_form'){
    // print_r($_POST);
      $Q="SELECT * FROM Users where email='".$_POST['email']."'";
      $re=mysqli_query($conn,$Q);
      if(mysqli_num_rows($re)>0){
          $row=mysqli_fetch_assoc($re);
          
          if($row['password']==$_POST['Pass']){
               if($row['IsVerify']=="Yes"){
                    $_SESSION['user']=$row;
                    echo "2";
                 }else{
                    $code = rand(111111, 999999);
                    $SQL="UPDATE `Users` SET `status`='0',`verify_code`='$code',`IsVerify`='No' WHERE id='".$row['id']."'";
                    mysqli_query($conn,$SQL);
                    $QQQ="SELECT * FROM Users where email='".$_POST['email']."'";
                    $reQQ=mysqli_query($conn,$QQQ);
                    $rowQQ=mysqli_fetch_assoc($reQQ);
                    $_SESSION['user']= $rowQQ;
                    echo "1";
                 }
          }else{
            echo "0";
          }
         
      }else{
        echo "0";
      }
}




// // Check if the form is submitted and type is 'create_fund_raise_request'
// if (isset($_POST['type']) && $_POST['type'] == 'create_fund_raise_request') {
    
//     // Debugging: Print the POST data (for development only)
// //     print_r($_POST);
// // die();
//     // Sanitize and validate the POST data before using them in the SQL query
//     $state =$_POST['state'];
//     $zip = $_POST['Zipcode'];
  
//     $temp = explode('->',$_POST['search']);
//       $what_best_desc = $temp[1];
//     $fundraising_for = $_POST['who_are_fundraisers_for'];
//     $fundraising_for_type = $temp[0];
//     $total_bill_amount = $_POST['Total_bill_amount'];
//     $target_amount = $_POST['target_amount'];
//     $cover_photo = $_POST['uploaded_cover_image'];
//     $youtube_vide_link = $_POST['youtube_vide_link'];
//     $story = $_POST['editorValue'];
//     $fundraiser_title = $_POST['fund_raise_title'];
//     $religion = isset($_POST['Religion']) ? " " : " ";
// $religion = isset($_POST['University']) ? " " : " ";
// $religion = isset($_POST['Interests']) ? " " : " ";
// $religion = isset($_POST['Demographic']) ? " " : " ";

//     $status = 0; // Default status
    
//     // Ensure the user is logged in
//     if (!isset($_SESSION['user']['id'])) {
//         echo "User not logged in.";
//         exit;
//     }
    
//     $user_id = $_SESSION['user']['id'];
    
//     // Prepared statement to insert the data into the database
//     $query = "INSERT INTO `fund_raise_applications` 
//                 (`state`, `zip`, `what_best_desc`, `fundraising_for`, `total_bil_amount`, `target_amount`, `cover_photo`, `youtube_vide_link`, `story`, `fundraiser_title`, `religion`, `university`, `interest`, `status`, `Demographic`, `user_id`, `what_best_desc_type`) 
//               VALUES 
//                 (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
//     // Prepare the statement
//     if ($stmt = mysqli_prepare($conn, $query)) {
        
//         // Bind the parameters
//         mysqli_stmt_bind_param($stmt, "sssssssssssssssss", $state, $zip, $what_best_desc, $fundraising_for, $total_bill_amount, $target_amount, $cover_photo, $youtube_vide_link, $story, $fundraiser_title, $religion, $university, $interest, $status, $Demographic, $user_id,$fundraising_for_type);
        
//         // Execute the statement
//         if (mysqli_stmt_execute($stmt)) {
//             // Get the last inserted ID
//             $last_inserted_id = mysqli_insert_id($conn);
            
//             // Return the last inserted ID (for success)
//             echo $last_inserted_id;
//         } else {
//             // Handle SQL execution error
//             echo "Error executing query: " . mysqli_error($conn);
//         }
        
//         // Close the statement
//         mysqli_stmt_close($stmt);
//     } else {
//         // Handle prepare statement error
//         echo "Error preparing query: " . mysqli_error($conn);
//     }
    
// }

if (isset($_POST['type']) && $_POST['type'] === 'create_fund_raise_request') {
    // Expecting:
    // fund_raise_title, Zipcode, state, who_are_fundraisers_for,
    // selectedCategory, selectedItems (JSON array),
    // billAmounts (JSON map), gallery (JSON array),
    // editorValue (HTML story), youtube_vide_link (optional),
    // University, Religion, Interests[] (array), Demographic[] (array), Organization (optional)

    // Require login
    if (empty($_SESSION['user']['id'])) {
        http_response_code(401);
        echo "User not logged in.";
        exit;
    }
    $user_id = (int)$_SESSION['user']['id'];

    // Helpers
    $get = function($k, $default=''){ return isset($_POST[$k]) ? $_POST[$k] : $default; };
    $safeArr = function($key) {
        $v = $_POST[$key] ?? [];
        if (is_string($v)) {
            // when sent as querystring, PHP might give a scalar; try json_decode
            $j = json_decode($v, true);
            if (is_array($j)) return $j;
            return $v !== '' ? [$v] : [];
        }
        return is_array($v) ? $v : [];
    };

    $state       = trim($get('state'));
    $zip         = trim($get('Zipcode'));
    $fund_title  = trim($get('fund_raise_title'));
    $who_for     = trim($get('who_are_fundraisers_for'));  // e.g. "Yourself"
    $category    = strtolower(trim($get('selectedCategory'))); // 'living' | 'school' | 'medical' | 'memorial' | etc.
    $story_html  = $get('editorValue');
    $yt_link     = trim($get('youtube_vide_link'));
    $university  = trim($get('University'));
    $religion    = trim($get('Religion'));
    $organization= trim($get('Organization'));

    // JSON payloads
    $selectedItems = $get('selectedItems');      // JSON array of strings
    $billAmounts   = $get('billAmounts');        // JSON map: item => {amount, start?, end?}
    $galleryJson   = $get('gallery');            // JSON array of {url, filename, ...}

    // Decode JSON safely
    $selectedItems = is_array($selectedItems) ? $selectedItems : json_decode($selectedItems, true);
    $selectedItems = is_array($selectedItems) ? $selectedItems : [];

    $billAmounts = is_array($billAmounts) ? $billAmounts : json_decode($billAmounts, true);
    $billAmounts = is_array($billAmounts) ? $billAmounts : [];

    $gallery = is_array($galleryJson) ? $galleryJson : json_decode($galleryJson, true);
    $gallery = is_array($gallery) ? $gallery : [];

    // Arrays for tags
    $interests   = $safeArr('Interests');   // array
    $demographic = $safeArr('Demographic'); // array

    // Compute totals
    $total_bill = 0.00;
    foreach ($billAmounts as $k => $obj) {
        if (!is_array($obj)) continue;
        $amt = isset($obj['amount']) ? (float)$obj['amount'] : 0.0;
        $total_bill += max(0, $amt);
    }
    // Use the computed total as both total_bil_amount and target_amount (adjust if you have other business logic)
    $total_bil_amount = number_format($total_bill, 2, '.', '');
    $target_amount    = $total_bil_amount;

    // Cover photo = first gallery item url (without querystring), if present
    $cover_photo = null;
    if (!empty($gallery)) {
        $u = $gallery[0]['url'] ?? '';
        // strip query string for cleanliness
        $cover_photo = explode('?', $u, 2)[0];
    }

    // Legacy columns still present in your table:
    // what_best_desc: previously came from "search"; now we can summarize selected items
    $what_best_desc = '';
    if (!empty($selectedItems)) {
        // short descriptor: "Home: Mortgage, Home: Rental, Vehicle: Loan" or fallback to category
        $what_best_desc = implode(', ', array_map('strval', $selectedItems));
    } elseif (!empty($category)) {
        $what_best_desc = ucfirst($category);
    }

    // what_best_desc_type = previously search[0]; now use selectedCategory
    $what_best_desc_type = $category ?: '';

    // status: default 0 (incomplete/pending review depending on your flow)
    $status = 0;

    // Prepare insert into main table
    $sql = "INSERT INTO fund_raise_applications
            (state, zip, what_best_desc, fundraising_for, total_bil_amount, target_amount, cover_photo,
             youtube_vide_link, story, fundraiser_title, religion, university, interest, status, Demographic,
             user_id, what_best_desc_type, selected_category, organization)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

    if (!$stmt = mysqli_prepare($conn, $sql)) {
        http_response_code(500);
        echo "Error preparing main insert: " . mysqli_error($conn);
        exit;
    }

    // Store interests/demographics as JSON in legacy columns too (keeps old pages happy)
    $interest_json   = json_encode(array_values($interests), JSON_UNESCAPED_UNICODE);
    $demographic_json= json_encode(array_values($demographic), JSON_UNESCAPED_UNICODE);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssssssssssisisss",
        $state,
        $zip,
        $what_best_desc,
        $who_for,
        $total_bil_amount,
        $target_amount,
        $cover_photo,
        $yt_link,
        $story_html,
        $fund_title,
        $religion,
        $university,
        $interest_json,
        $status,
        $demographic_json,
        $user_id,
        $what_best_desc_type,
        $category,
        $organization
    );

    if (!mysqli_stmt_execute($stmt)) {
        http_response_code(500);
        echo "Error executing main insert: " . mysqli_error($conn);
        mysqli_stmt_close($stmt);
        exit;
    }
    $fundraiser_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    // Insert line items
    if (!empty($selectedItems)) {
        $ins = $conn->prepare("INSERT INTO fundraiser_bills (fundraiser_id, category, item_key, amount, start_date, end_date)
                               VALUES (?,?,?,?,?,?)");
        foreach ($selectedItems as $item) {
            $key = (string)$item;
            $row = $billAmounts[$key] ?? [];
            $amt = isset($row['amount']) ? (float)$row['amount'] : 0.0;
            $start = null; $end = null;

            // Only living/school get dates (per your note)
            if ($category === 'living' || $category === 'school') {
                $start = !empty($row['start']) ? $row['start'] : null;
                $end   = !empty($row['end'])   ? $row['end']   : null;
                // sanity: YYYY-MM-DD or null
                if ($start && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $start)) $start = null;
                if ($end   && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end))   $end   = null;
            }

            $amt = number_format(max(0,$amt), 2, '.', '');
            $cat = $category ?: '';

            $ins->bind_param('issdss', $fundraiser_id, $cat, $key, $amt, $start, $end);
            $ins->execute();
        }
        $ins->close();
    }

    // Insert gallery
    if (!empty($gallery)) {
        $insG = $conn->prepare("INSERT INTO fundraiser_gallery (fundraiser_id, file_path, file_name, sort_order, meta)
                                VALUES (?,?,?,?,?)");
        $i = 0;
        foreach ($gallery as $g) {
            $url = isset($g['url']) ? (string)$g['url'] : '';
            $file_path = explode('?', $url, 2)[0]; // strip query
            $file_name = isset($g['filename']) ? (string)$g['filename'] : null;
            $meta = json_encode($g, JSON_UNESCAPED_UNICODE);
            $insG->bind_param('issis', $fundraiser_id, $file_path, $file_name, $i, $meta);
            $insG->execute();
            $i++;
        }
        $insG->close();
    }

    // Insert attributes (Interests/Demographic) as pivot rows (keeps future filtering fast)
    if (!empty($interests)) {
        $insA = $conn->prepare("INSERT INTO fundraiser_attributes (fundraiser_id, attr_type, attr_value) VALUES (?,?,?)");
        $typ  = 'interest';
        foreach ($interests as $val) {
            $v = trim((string)$val);
            if ($v==='') continue;
            $insA->bind_param('iss', $fundraiser_id, $typ, $v);
            $insA->execute();
        }
        $insA->close();
    }
    if (!empty($demographic)) {
        $insA = $conn->prepare("INSERT INTO fundraiser_attributes (fundraiser_id, attr_type, attr_value) VALUES (?,?,?)");
        $typ  = 'demographic';
        foreach ($demographic as $val) {
            $v = trim((string)$val);
            if ($v==='') continue;
            $insA->bind_param('iss', $fundraiser_id, $typ, $v);
            $insA->execute();
        }
        $insA->close();
    }
    inbox_system_post($conn, $user_id, [
        'fundraiser_id'=>$fundraiser_id,
        'text'=>'Fundraiser created and pending review'
    ]);
    // Success: return the new fundraiser id (your frontend already expects this)
    echo $fundraiser_id;
    exit;
}




// if (isset($_POST['type']) && $_POST['type'] == 'update_fund_raise_request') {
    
//     // Sanitize and validate the POST data before using them in the SQL query
//     $state = $_POST['state'];
//     $zip = $_POST['Zipcode'];
   
//     $temp = explode('->',$_POST['search']);
//       $what_best_desc = $temp[1];
//           $fundraising_for_type = $temp[0];
//     $fundraising_for = $_POST['who_are_fundraisers_for'];
//     $total_bill_amount = $_POST['Total_bill_amount'];
//     $target_amount = $_POST['target_amount'];
//     $cover_photo = $_POST['uploaded_cover_image'];
//     $youtube_vide_link = $_POST['youtube_vide_link'];
//     $story = $_POST['editorValue'];
//     $fundraiser_title = $_POST['fund_raise_title'];
//     $religion = $_POST['Religion'];
//     $university = $_POST['University'];

//     if (!isset($_POST['Interests'])) {
//         $QQQ = "SELECT * FROM fund_raise_applications WHERE id='" . $_POST['record_id'] . "'";
//         $re = mysqli_query($conn, $QQQ);
//         $row = mysqli_fetch_assoc($re);
//         $interest = $row['interest'];
//     } else {
//         $interest = is_array($_POST['Interests']) ? implode(',', $_POST['Interests']) : $_POST['Interests'];
//     }

//     $Demographic = $_POST['Demographic'];
//     $status = 0; // Default status

//     // Ensure the user is logged in
//     if (!isset($_SESSION['user']['id'])) {
//         echo "User not logged in.";
//         exit;
//     }

//     $user_id = $_SESSION['user']['id'];

//     // Check if record_id is provided in the POST data
//     if (isset($_POST['record_id']) && !empty($_POST['record_id'])) {
//         $record_id = $_POST['record_id']; // The ID of the record you want to update

//         // Prepared statement to update the data
//         $query = "UPDATE `fund_raise_applications` 
//                   SET 
//                       `state` = ?, 
//                       `zip` = ?, 
//                       `what_best_desc` = ?, 
//                       `fundraising_for` = ?, 
//                       `total_bil_amount` = ?, 
//                       `target_amount` = ?, 
//                       `cover_photo` = ?, 
//                       `youtube_vide_link` = ?, 
//                       `story` = ?, 
//                       `fundraiser_title` = ?, 
//                       `religion` = ?, 
//                       `university` = ?, 
//                       `interest` = ?, 
//                       `status` = ?, 
//                       `user_id` = ?,
//                       `Demographic` = ?,
//                       `what_best_desc_type` = ?
//                   WHERE `id` = ?";
        
//         // Prepare the statement
//         if ($stmt = mysqli_prepare($conn, $query)) {
            
//             // Bind the parameters
//             mysqli_stmt_bind_param($stmt, "ssssssssssssssssss", $state, $zip, $what_best_desc, $fundraising_for, $total_bill_amount, $target_amount, $cover_photo, $youtube_vide_link, $story, $fundraiser_title, $religion, $university, $interest, $status, $user_id, $Demographic,$fundraising_for_type, $record_id);
            
//             // Execute the statement
//             if (mysqli_stmt_execute($stmt)) {
//                 echo $record_id; // Success
//             } else {
//                 echo "Error updating record: " . mysqli_error($conn);
//             }
            
//             mysqli_stmt_close($stmt);
//         } else {
//             echo "Error preparing query: " . mysqli_error($conn);
//         }
//     } else {
//         echo "Record ID is missing.";
//     }
// }

if (isset($_POST['type']) && $_POST['type'] === 'update_fund_raise_request') {
    if (empty($_SESSION['user']['id'])) { http_response_code(401); echo "User not logged in."; exit; }
    $user_id = (int)$_SESSION['user']['id'];

    // required id
    if (empty($_POST['record_id'])) { http_response_code(400); echo "Record ID is missing."; exit; }
    $record_id = (int)$_POST['record_id'];

    // fetch current row (to preserve status/fields when not provided)
    $cur = $conn->query("SELECT * FROM fund_raise_applications WHERE id={$record_id} LIMIT 1");
    if (!$cur || !$cur->num_rows) { http_response_code(404); echo "Fundraiser not found."; exit; }
    $current = $cur->fetch_assoc();

    // helpers
    $get = function($k,$def=''){ return isset($_POST[$k]) ? $_POST[$k] : $def; };
    $safeArr = function($key){
        $v = $_POST[$key] ?? null;
        if ($v === null) return null; // signal: not provided
        if (is_string($v)) {
            $j = json_decode($v, true);
            if (is_array($j)) return $j;
            return $v !== '' ? [$v] : [];
        }
        return is_array($v) ? $v : [];
    };

    // basic fields (fall back to current row if not provided)
    $state      = trim($get('state', $current['state']));
    $zip        = trim($get('Zipcode', $current['zip']));
    $fund_title = trim($get('fund_raise_title', $current['fundraiser_title']));
    $who_for    = trim($get('who_are_fundraisers_for', $current['fundraising_for']));
    $category   = strtolower(trim($get('selectedCategory', $current['selected_category'] ?? '')));
    $story_html = $get('editorValue', $current['story']);
    $yt_link    = trim($get('youtube_vide_link', $current['youtube_vide_link']));
    $university = trim($get('University', $current['university']));
    $religion   = trim($get('Religion', $current['religion']));
    $organization = trim($get('Organization', $current['organization'] ?? ''));

    // arrays / JSONs
    $selectedItems = $get('selectedItems', null);
    $selectedItems = is_array($selectedItems) ? $selectedItems : ($selectedItems !== null ? json_decode($selectedItems, true) : null);

    $billAmounts = $get('billAmounts', null);
    $billAmounts = is_array($billAmounts) ? $billAmounts : ($billAmounts !== null ? json_decode($billAmounts, true) : null);

    $gallery = $get('gallery', null);
    $gallery = is_array($gallery) ? $gallery : ($gallery !== null ? json_decode($gallery, true) : null);

    // Interests & Demographic (if not provided, keep existing text JSON)
    $interests   = $safeArr('Interests');   // null => not provided
    $demographic = $safeArr('Demographic'); // null => not provided

    // compute totals if billAmounts provided; else keep existing totals
    if (is_array($billAmounts)) {
        $sum = 0.0;
        foreach ($billAmounts as $k => $obj) {
            if (!is_array($obj)) continue;
            $sum += max(0.0, (float)($obj['amount'] ?? 0));
        }
        $total_bil_amount = number_format($sum, 2, '.', '');
        $target_amount    = $total_bil_amount; // adjust if you want different logic
    } else {
        $total_bil_amount = $current['total_bil_amount'];
        $target_amount    = $current['target_amount'];
    }

    // cover photo: prefer explicit uploaded_cover_image if given, else from gallery[0], else keep current
    $cover_photo = trim($get('uploaded_cover_image', ''));
    if ($cover_photo === '') {
        if (is_array($gallery) && !empty($gallery)) {
            $u = (string)($gallery[0]['url'] ?? '');
            $cover_photo = $u ? explode('?', $u, 2)[0] : $current['cover_photo'];
        } else {
            $cover_photo = $current['cover_photo'];
        }
    }

    // what_best_desc + type: summarize selected items or category; fallback to current
    if (is_array($selectedItems) && !empty($selectedItems)) {
        $what_best_desc = implode(', ', array_map('strval', $selectedItems));
        $what_best_desc_type = $category ?: ($current['what_best_desc_type'] ?? '');
    } else {
        // keep existing (do not try to read legacy 'search')
        $what_best_desc = $current['what_best_desc'];
        $what_best_desc_type = $current['what_best_desc_type'];
    }

    // status: keep current unless explicitly passed
    $status = isset($_POST['status']) ? (int)$_POST['status'] : (int)$current['status'];

    // interests/demographic legacy JSON (only overwrite when provided)
    $interest_json =
        ($interests === null)
        ? $current['interest']
        : json_encode(array_values($interests), JSON_UNESCAPED_UNICODE);

    $demographic_json =
        ($demographic === null)
        ? $current['Demographic']
        : json_encode(array_values($demographic), JSON_UNESCAPED_UNICODE);

    // UPDATE main row
    $sql = "UPDATE fund_raise_applications SET
            state=?, zip=?, what_best_desc=?, fundraising_for=?, total_bil_amount=?, target_amount=?,
            cover_photo=?, youtube_vide_link=?, story=?, fundraiser_title=?, religion=?, university=?, interest=?,
            status=?, user_id=?, Demographic=?, what_best_desc_type=?, selected_category=?, organization=?
            WHERE id=?";
    if (!$stmt = $conn->prepare($sql)) { http_response_code(500); echo "Error preparing update: ".mysqli_error($conn); exit; }

    $stmt->bind_param(
        "sssssssssssssiissssi",
        $state, $zip, $what_best_desc, $who_for, $total_bil_amount, $target_amount,
        $cover_photo, $yt_link, $story_html, $fund_title, $religion, $university, $interest_json,
        $status, $user_id, $demographic_json, $what_best_desc_type, $category, $organization,
        $record_id
    );

    if (!$stmt->execute()) {
        http_response_code(500); echo "Error executing update: ".mysqli_error($conn); $stmt->close(); exit;
    }
    $stmt->close();

    // --- Refresh normalized children if new payloads were provided ---

    // Bills
    if (is_array($selectedItems) && is_array($billAmounts)) {
        $conn->query("DELETE FROM fundraiser_bills WHERE fundraiser_id={$record_id}");
        $insB = $conn->prepare("INSERT INTO fundraiser_bills (fundraiser_id, category, item_key, amount, start_date, end_date)
                                VALUES (?,?,?,?,?,?)");
        foreach ($selectedItems as $item) {
            $key = (string)$item;
            $row = $billAmounts[$key] ?? [];
            $amt = number_format(max(0,(float)($row['amount'] ?? 0)), 2, '.', '');
            $start = null; $end = null;
            if ($category === 'living' || $category === 'school') {
                $start = !empty($row['start']) ? $row['start'] : null;
                $end   = !empty($row['end'])   ? $row['end']   : null;
                if ($start && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $start)) $start = null;
                if ($end   && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end))   $end   = null;
            }
            $cat = $category ?: '';
            $insB->bind_param('issdss', $record_id, $cat, $key, $amt, $start, $end);
            $insB->execute();
        }
        $insB->close();
    }

    // Gallery
    if (is_array($gallery)) {
        $conn->query("DELETE FROM fundraiser_gallery WHERE fundraiser_id={$record_id}");
        $insG = $conn->prepare("INSERT INTO fundraiser_gallery (fundraiser_id, file_path, file_name, sort_order, meta)
                                VALUES (?,?,?,?,?)");
        $i=0;
        foreach ($gallery as $g) {
            $url = isset($g['url']) ? (string)$g['url'] : '';
            $file_path = explode('?', $url, 2)[0];
            $file_name = isset($g['filename']) ? (string)$g['filename'] : null;
            $meta = json_encode($g, JSON_UNESCAPED_UNICODE);
            $insG->bind_param('issis', $record_id, $file_path, $file_name, $i, $meta);
            $insG->execute();
            $i++;
        }
        $insG->close();
    }

    // Attributes (only replace if provided)
    if ($interests !== null) {
        $conn->query("DELETE FROM fundraiser_attributes WHERE fundraiser_id={$record_id} AND attr_type='interest'");
        if (!empty($interests)) {
            $insA = $conn->prepare("INSERT INTO fundraiser_attributes (fundraiser_id, attr_type, attr_value) VALUES (?,?,?)");
            $typ  = 'interest';
            foreach ($interests as $v) {
                $val = trim((string)$v); if ($val==='') continue;
                $insA->bind_param('iss', $record_id, $typ, $val);
                $insA->execute();
            }
            $insA->close();
        }
    }
    if ($demographic !== null) {
        $conn->query("DELETE FROM fundraiser_attributes WHERE fundraiser_id={$record_id} AND attr_type='demographic'");
        if (!empty($demographic)) {
            $insA = $conn->prepare("INSERT INTO fundraiser_attributes (fundraiser_id, attr_type, attr_value) VALUES (?,?,?)");
            $typ  = 'demographic';
            foreach ($demographic as $v) {
                $val = trim((string)$v); if ($val==='') continue;
                $insA->bind_param('iss', $record_id, $typ, $val);
                $insA->execute();
            }
            $insA->close();
        }
    }
    // Tell the user their fundraiser was updated
    inbox_system_post($conn, $user_id, [
    'fundraiser_id' => (int)$record_id,
    'text'          => 'Your fundraiser details were updated.',
    'meta'          => ['by_user' => $user_id]
    ]);

    echo $record_id; // success
    exit;
}



// Assuming you've already included your DB connection code

// if (isset($_POST['type']) && $_POST['type'] == 'gat_application_record_data') {
//     // Extract the record_id passed from the AJAX call
//     if (isset($_POST['record_id'])) {
//         $record_id = $_POST['record_id'];

//         // Prepare SQL query to fetch the record data
//         $Q = "SELECT * FROM `fund_raise_applications` WHERE `id` = '$record_id'";

//         $result = mysqli_query($conn, $Q);

//         if ($result) {
//             $data = mysqli_fetch_assoc($result); // Fetch the record data

//             // Check if we have data, then return as JSON
//             if ($data) {
//                 echo json_encode([
//                     'status' => 'success',
//                     'data' => $data
//                 ]);
//             } else {
//                 echo json_encode([
//                     'status' => 'error',
//                     'message' => 'No record found.'
//                 ]);
//             }
//         } else {
//             echo json_encode([
//                 'status' => 'error',
//                 'message' => 'Error executing query: ' . mysqli_error($conn)
//             ]);
//         }
//     } else {
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'Record ID not provided.'
//         ]);
//     }
// }

// Fetch Step-1 bills (fundraiser_bills) for a fundraiser
function get_fundraiser_bills(mysqli $conn, int $fundraiserId): array {
    $rows = [];
    $sql = "SELECT id, fundraiser_id, category, item_key, amount, start_date, end_date, created_at
            FROM fundraiser_bills
            WHERE fundraiser_id = ?
            ORDER BY id ASC";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('i', $fundraiserId);
        if ($stmt->execute()) {
            $res = $stmt->get_result();
            while ($r = $res->fetch_assoc()) {
                // Normalize types: keep amount as string, keep dates as Y-m-d or null
                $rows[] = [
                    'id'             => (int)$r['id'],
                    'fundraiser_id'  => (int)$r['fundraiser_id'],
                    'category'       => (string)$r['category'],
                    'item_key'       => (string)$r['item_key'],
                    'amount'         => (string)$r['amount'],    // preserve 12,2 precision
                    'start_date'     => $r['start_date'] ?: null,
                    'end_date'       => $r['end_date'] ?: null,
                    'created_at'     => (string)$r['created_at'],
                ];
            }
        }
        $stmt->close();
    }
    return $rows;
}

// Documents for a fundraiser (fund_raise_application_documents)
function get_fundraiser_documents(mysqli $conn, int $applicationId): array {
    $rows = [];
    $sql = "SELECT id, application_id, bill_key, bill_label, company_display,
                   amount_cents, uploaded_file_url, created_at, updated_at
            FROM fund_raise_application_documents
            WHERE application_id = ?
            ORDER BY id ASC";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('i', $applicationId);
        if ($stmt->execute()) {
            $res = $stmt->get_result();
            while ($r = $res->fetch_assoc()) {
                // normalize
                $amount = null;
                if ($r['amount_cents'] !== null && $r['amount_cents'] !== '') {
                    // keep as string to preserve formatting on JS side
                    $amount = number_format(((int)$r['amount_cents']) / 100, 2, '.', '');
                }
                $rows[] = [
                    'id'              => (int)$r['id'],
                    'application_id'  => (int)$r['application_id'],
                    'bill_key'        => (string)$r['bill_key'],
                    'bill_label'      => (string)$r['bill_label'],
                    'company_display' => $r['company_display'] !== null ? (string)$r['company_display'] : null,
                    'amount'          => $amount, // string or null
                    'url'             => $r['uploaded_file_url'] !== null ? (string)$r['uploaded_file_url'] : null,
                    'created_at'      => (string)$r['created_at'],
                    'updated_at'      => (string)$r['updated_at'],
                ];
            }
        }
        $stmt->close();
    }
    return $rows;
}

// Read the full fundraiser record for EDIT hydration
if (isset($_POST['type']) && $_POST['type'] === 'gat_application_record_data') {
    header('Content-Type: application/json; charset=utf-8');

    // conn assumed from your includes
    if (!isset($conn) || !$conn instanceof mysqli) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'DB connection missing']);
        exit;
    }

    // Accept multiple param names; prefer ?fundraiser= in GET-style usage on client
    $id = 0;
    if (isset($_POST['fundraiser'])) $id = (int)$_POST['fundraiser'];
    if (!$id && isset($_POST['record_id'])) $id = (int)$_POST['record_id'];
    if (!$id && isset($_POST['id'])) $id = (int)$_POST['id'];

    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Missing fundraiser id']);
        exit;
    }

    // -------- MAIN ROW --------
    $main = null;
    if ($stmt = $conn->prepare("SELECT * FROM fund_raise_applications WHERE id = ? LIMIT 1")) {
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            $res  = $stmt->get_result();
            $main = $res->fetch_assoc() ?: null;
        }
        $stmt->close();
    }
    if (!$main) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Fundraiser not found']);
        exit;
    }

    // -------- BILLS (itemized) --------
    // $bills = [];
    // if ($q = $conn->query("SELECT fundraiser_id, category, item_key, bill_no, amount, start_date, end_date, issuer_name 
    //                        FROM fundraiser_bills 
    //                        WHERE fundraiser_id = {$id}
    //                        ORDER BY id ASC")) {
    //     while ($r = $q->fetch_assoc()) {
    //         $bills[] = [
    //             'bill_type'   => (string)($r['item_key'] ?? ''),   // UI value
    //             'bill_no'     => (string)($r['bill_no'] ?? ''),
    //             'amount'      => (string)($r['amount'] ?? ''),
    //             'start_date'  => (string)($r['start_date'] ?? ''),
    //             'end_date'    => (string)($r['end_date'] ?? ''),
    //             'category'    => (string)($r['category'] ?? ''),
    //             'issuer_name' => (string)($r['issuer_name'] ?? ''),
    //         ];
    //     }
    //     $q->close();
    // }
    $bills = get_fundraiser_bills($conn, (int)$id);

    // -------- GALLERY / COVER --------
    $gallery = [];
    if ($q = $conn->query("SELECT file_path, file_name, sort_order 
                           FROM fundraiser_gallery 
                           WHERE fundraiser_id = {$id}
                           ORDER BY sort_order ASC, id ASC")) {
        while ($r = $q->fetch_assoc()) {
            $url = (string)($r['file_path'] ?? '');
            if ($url !== '') $gallery[] = $url;
        }
        $q->close();
    }
    $cover_image = (string)($main['cover_photo'] ?? '');

    // -------- ATTRIBUTES (interests/demographic/organizations) --------
    $interests    = [];
    $demographics = [];
    $organizations = [];
    if ($q = $conn->query("SELECT attr_type, attr_value 
                           FROM fundraiser_attributes 
                           WHERE fundraiser_id = {$id}")) {
        while ($r = $q->fetch_assoc()) {
            $t = (string)$r['attr_type'];
            $v = (string)$r['attr_value'];
            if ($t === 'interest')      $interests[] = $v;
            if ($t === 'demographic')   $demographics[] = $v;
            if ($t === 'organization')  $organizations[] = $v;
        }
        $q->close();
    }
    // Fallbacks to legacy JSON columns if attributes table is empty
    if (!$interests && !empty($main['interest'])) {
        $tmp = json_decode($main['interest'], true);
        if (is_array($tmp)) $interests = array_values(array_map('strval', $tmp));
    }
    if (!$demographics && !empty($main['Demographic'])) {
        $tmp = json_decode($main['Demographic'], true);
        if (is_array($tmp)) $demographics = array_values(array_map('strval', $tmp));
    }
    // if (!$organizations && !empty($main['organization'])) {
    //     $tmp = json_decode($main['organization'], true);
    //     if (is_array($tmp)) $organizations = array_values(array_map('strval', $tmp));
    // }

    // -------- SUPPORTING DOCUMENTS --------
    // $documents = [];
    // if ($q = $conn->query("SELECT id, title, doc_type, uploaded_file_url, file_url, doc_url 
    //                        FROM Supporting_Documentation 
    //                        WHERE application_id = {$id}")) {
    //     while ($r = $q->fetch_assoc()) {
    //         $url = '';
    //         foreach (['uploaded_file_url','file_url','doc_url'] as $k) {
    //             if (!empty($r[$k])) { $url = (string)$r[$k]; break; }
    //         }
    //         if ($url !== '') {
    //             $documents[] = [
    //                 'name' => (string)($r['title'] ?? basename($url)),
    //                 'url'  => $url,
    //                 'type' => (string)($r['doc_type'] ?? '')
    //             ];
    //         }
    //     }
    //     $q->close();
    // }
    $documents = get_fundraiser_documents($conn, (int)$id);

    // -------- DONEE / ACCOUNT & BILL INFO --------
    $account_info = null;
    if ($q = $conn->query("SELECT * FROM donee_information WHERE application_id = {$id} LIMIT 1")) {
        if ($r = $q->fetch_assoc()) {
            $account_info = [
                'account_name'   => trim(($r['fname'] ?? '').' '.($r['lname'] ?? '')),
                'bill_no'        => (string)($r['Account_No'] ?? ''),
                'amount_due'     => (string)($main['total_bil_amount'] ?? ''),
                'total_amount'   => (string)($main['target_amount'] ?? ''),
                'due_date'       => (string)($r['due_date'] ?? ''),
                'post_due_date'  => (string)($r['post_due_date'] ?? ''),
                'bill_address'   => (string)($r['street_address'] ?? ''),
                'zipcode'        => (string)($r['zipcode'] ?? ($main['zip'] ?? '')),
                'state'          => (string)($r['state'] ?? ($main['state'] ?? '')),
                'university'     => (string)($main['university'] ?? ''),
                'religion'       => (string)($main['religion'] ?? ''),
                'email'          => (string)($r['Email'] ?? ''),
                'phone'          => (string)($r['Phonee'] ?? ''),
            ];
        }
        $q->close();
    }

    // -------- BILL ISSUER (single select) --------
    $bill_issuer_id   = null;
    $bill_issuer_name = null;
    if (!empty($main['bill_issuer_id'])) {
        $bill_issuer_id = (int)$main['bill_issuer_id'];
        if ($q = $conn->query("SELECT name FROM bill_issuers WHERE id = {$bill_issuer_id} LIMIT 1")) {
            if ($r = $q->fetch_assoc()) $bill_issuer_name = (string)$r['name'];
            $q->close();
        }
    }

    $billinfo = get_fundraiser_billinfo($conn, (int)$id);

    // -------- COMPOSITE PAYLOAD --------
    $data = [
        'id'                   => (int)$main['id'],
        'fundraiser_title'     => (string)($main['fundraiser_title'] ?? ''),
        'selected_category'    => (string)($main['selected_category'] ?? ($main['category'] ?? '')),
        'what_best_desc'       => (string)($main['what_best_desc'] ?? ''),
        'what_best_desc_type'  => (string)($main['what_best_desc_type'] ?? ''),
        'fundraising_for'      => (string)($main['fundraising_for'] ?? ''),
        'state'                => (string)($main['state'] ?? ''),
        'zip'                  => (string)($main['zip'] ?? ''),
        'story'                => (string)($main['story'] ?? ''),
        'youtube_vide_link'    => (string)($main['youtube_vide_link'] ?? ''),
        'university'           => (string)($main['university'] ?? ''),
        'religion'             => (string)($main['religion'] ?? ''),
        'target_amount'        => (string)($main['target_amount'] ?? ''),
        'total_bil_amount'     => (string)($main['total_bil_amount'] ?? ''),
        'cover_photo'          => $cover_image,
        'gallery'              => $gallery,
        'interests'            => $interests,
        'Demographic'          => $main['Demographic'] ? json_decode($main['Demographic']) : '',
        'organization'         => (string)($main['organization'] ?? ''),
        'documents'            => $documents,
        'account_info'         => $account_info,
        'bill_issuer_id'       => $bill_issuer_id,
        'bill_issuer_name'     => $bill_issuer_name,
        'billinfo'             => $billinfo,

        'bills' => $bills
    ];

    echo json_encode(['status' => 'success', 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}


// // Assuming you've already included your DB connection code
// if (isset($_POST['type']) && $_POST['type'] == 'fetch_fundraisers_by_category') {
//     error_reporting(E_ALL);
//     ini_set('display_errors', '1');
//     if (empty($_SESSION['user']['id'])) {
//         echo json_encode(['status' => 'error', 'message' => 'Not authenticated.']);
//         exit;
//     }
//     $userId = (int) $_SESSION['user']['id'];

//     // Guard: types array from POST
//     $types = isset($_POST['items']) ? $_POST['items'] : [];
//     if (!is_array($types) || empty($types)) {
//         echo json_encode(['status' => 'error', 'message' => 'Type array is required.']);
//         exit;
//     }

//     // Normalize types: trim, dedupe, remove empties
//     $types = array_values(array_unique(array_filter(array_map(function($v){
//         return trim((string)$v);
//     }, $types))));

//     if (empty($types)) {
//         echo json_encode(['status' => 'error', 'message' => 'No valid types provided.']);
//         exit;
//     }

//     try {
//         // Fallback: OR chain with JSON_CONTAINS(what_best_desc_type, JSON_QUOTE(?))
//         $ors = [];
//         foreach ($types as $_) { $ors[] = "JSON_CONTAINS(`what_best_desc_type`, JSON_QUOTE(?))"; }
//         $whereTypes = implode(' OR ', $ors);

//         $sql = "
//             SELECT DISTINCT fundraising_for
//             FROM `fund_raise_applications`
//             WHERE `user_id` = ?
//             AND ($whereTypes)
//             AND `createDate` >= DATE_SUB(CURDATE(), INTERVAL 1 YEAR)
//             AND TRIM(`fundraising_for`) = 'Yourself'
//         ";

//         $stmt = mysqli_prepare($conn, $sql);
//         if (!$stmt) { throw new Exception('Prepare failed: ' . mysqli_error($conn)); }

//         // Bind: first userId, then N strings
//         $typesStr = 'i' . str_repeat('s', count($types));
//         mysqli_stmt_bind_param($stmt, $typesStr, $userId, ...$types);

//         if (!mysqli_stmt_execute($stmt)) {
//             throw new Exception('Execute failed: ' . mysqli_stmt_error($stmt));
//         }

//         $res = mysqli_stmt_get_result($stmt);
//         if ($res === false) {
//             throw new Exception('Get result failed: ' . mysqli_error($conn));
//         }

//         $rows = [];
//         while ($row = mysqli_fetch_assoc($res)) {
//             $rows[] = $row;
//         }

//         echo json_encode([
//             'status' => 'success',
//             'count'  => count($rows),
//             'data'   => $rows
//         ]);
//     } catch (Exception $e) {
//         echo json_encode([
//             'status' => 'error',
//             'message' => $e->getMessage()
//         ]);
//     } finally {
//         if (isset($stmt) && $stmt instanceof mysqli_stmt) { mysqli_stmt_close($stmt); }
//     }
// }

// ... your requires and session_start() above
if (isset($_POST['type']) && $_POST['type'] === 'get_category_eligibility') {
    header('Content-Type: application/json');

    if (empty($_SESSION['user']['id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Not authenticated.']);
        exit;
    }
    $userId = (int) $_SESSION['user']['id'];

    // Incoming plain text like "Medical" | "Living" | "Memorial" | "School"
    $item = isset($_POST['item']) ? trim((string)$_POST['item']) : '';
    if ($item === '') {
        echo json_encode(['status' => 'error', 'message' => 'Item is required.']);
        exit;
    }

    // Map UI labels to enum values used by user_category_status
    // Adjust if your UI text differs
    $map = [
        'medical'  => 'medical',
        'living'   => 'living',           // accept "Living" or "Living Expenses"
        'living expenses' => 'living',
        'memorial' => 'memorial',
        'school'   => 'school'
    ];
    $norm = strtolower(trim($item));
    $category = $map[$norm] ?? null;
    if ($category === null) {
        // Try some forgiving matches
        if (strpos($norm, 'living') !== false) { $category = 'living'; }
        elseif (strpos($norm, 'medic') !== false) { $category = 'medical'; }
        elseif (strpos($norm, 'memor') !== false) { $category = 'memorial'; }
        elseif (strpos($norm, 'school') !== false) { $category = 'school'; }
    }
    if ($category === null) {
        echo json_encode(['status' => 'error', 'message' => 'Unknown category']);
        exit;
    }

    // Ensure table exists (safe no-op if already created)
    $conn->query("
        CREATE TABLE IF NOT EXISTS `user_category_status`(
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT NOT NULL,
            `category` ENUM('medical','living','memorial','school') NOT NULL,
            `until_date` DATE NULL,
            `in_progress` TINYINT(1) NOT NULL DEFAULT 0,
            `updated_by` INT NULL,
            `updated_at` DATETIME NULL,
            `note` VARCHAR(255) NULL,
            UNIQUE KEY `uniq_user_cat` (`user_id`,`category`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // Seed a row for this user/category if missing
    $userIdEsc = (int)$userId;
    $catEsc = mysqli_real_escape_string($conn, $category);
    $conn->query("INSERT IGNORE INTO user_category_status(user_id,category,in_progress,until_date,updated_at)
                  VALUES($userIdEsc,'$catEsc',0,NULL,NOW())");

    // Fetch row
    $sql = "SELECT in_progress, until_date FROM user_category_status
            WHERE user_id=$userIdEsc AND category='$catEsc' LIMIT 1";
    $res = $conn->query($sql);
    if (!$res || !$res->num_rows) {
        // If somehow missing, treat as Eligible
        echo json_encode([
            'status' => 'success',
            'data' => ['eligibility' => 'Eligible', 'countdown' => '0']
        ]);
        exit;
    }
    $row = $res->fetch_assoc();

    // Compute eligibility
    $today = new DateTime('today');
    $eligibility = 'Eligible';
    $countdown = '0';

    if ((int)$row['in_progress'] === 1) {
        $eligibility = 'In Progress';
        $countdown = 'N/A';
    } elseif (!empty($row['until_date'])) {
        $ud = DateTime::createFromFormat('Y-m-d', $row['until_date']);
        if ($ud && $ud > $today) {
            $diff = (int)$today->diff($ud)->format('%a');
            $eligibility = 'Restricted';
            $countdown = (string)$diff;
        }
    }

    echo json_encode([
        'status' => 'success',
        'data' => [
            'eligibility' => $eligibility,
            'countdown'   => $countdown
        ]
    ]);
    exit;
}


// Assuming you've already included your DB connection code

if (isset($_POST['type']) && $_POST['type'] == 'get_confirm_bill_data') {
    // Extract the record_id passed from the AJAX call
    if (isset($_POST['record_id'])) {
        $record_id = $_POST['record_id'];
        $SQL="SELECT * FROM `fund_raise_applications` WHERE `id` = '$record_id'";
        $REW =mysqli_query($conn,$SQL);
        $fund=mysqli_fetch_assoc($REW);
        // Prepare SQL query to fetch the record data
        $Q = "SELECT * FROM `company_verifications` WHERE `id` = '".$fund['com_id']."'";

        $result = mysqli_query($conn, $Q);

        if ($result) {
            $data = mysqli_fetch_assoc($result); // Fetch the record data

            // Check if we have data, then return as JSON
            if ($data) {
                echo json_encode([
                    'status' => 'success',
                    'data' => $data,
                    'fund' => $fund,
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'No record found.'
                ]);
            }
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Error executing query: ' . mysqli_error($conn)
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Record ID not provided.'
        ]);
    }
}


// Assuming you've already included your DB connection code

if (isset($_POST['type']) && $_POST['type'] == 'donee_information') {
    // Extract the record_id passed from the AJAX call
    if (isset($_POST['record_id'])) {
        $record_id = $_POST['record_id'];

        // Prepare SQL query to fetch the record data
        $Q = "SELECT * FROM `donee_information` WHERE `application_id` = '$record_id'";

        $result = mysqli_query($conn, $Q);

        if ($result) {
            $data = mysqli_fetch_assoc($result); // Fetch the record data

            // Check if we have data, then return as JSON
            if ($data) {
                echo json_encode([
                    'status' => 'success',
                    'data' => $data
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'No record found.'
                ]);
            }
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Error executing query: ' . mysqli_error($conn)
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Record ID not provided.'
        ]);
    }
}

if (isset($_POST['type']) && $_POST['type'] == 'Supporting_Documentation') {
    // Extract the record_id passed from the AJAX call
    if (isset($_POST['record_id'])) {
        $record_id = $_POST['record_id'];

        // Prepare SQL query to fetch the record data
        $Q = "SELECT * FROM `Supporting_Documentation` WHERE `application_id` = '$record_id'";

        $result = mysqli_query($conn, $Q);

        if ($result) {
            $data = mysqli_fetch_assoc($result); // Fetch the record data

            // Check if we have data, then return as JSON
            if ($data) {
                echo json_encode([
                    'status' => 'success',
                    'data' => $data
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'No record found.'
                ]);
            }
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Error executing query: ' . mysqli_error($conn)
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Record ID not provided.'
        ]);
    }
}
// Check if the 'type' parameter is set and equals 'upload file to the server'
// if (isset($_POST['type']) && $_POST['type'] === 'upload_file_to_the_server') {

//     // Check if the file was uploaded
//     if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
//         // Define the upload directory (Make sure this directory is writable)
//         $uploadDir = '../assets/images/';
        
//         // Ensure the directory exists
//         if (!is_dir($uploadDir)) {
//             mkdir($uploadDir, 0777, true);
//         }

//         // Get the file info
//         $fileName = $_FILES['file']['name'];
//         $fileTmpName = $_FILES['file']['tmp_name'];
//         $fileSize = $_FILES['file']['size'];
//         $fileError = $_FILES['file']['error'];
//         $fileType = $_FILES['file']['type'];

//         // Generate a unique name for the file
//         $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
//         $uniqueFileName = uniqid('upload_') . '.' . $fileExtension;

//         // Define the full file path
//         $filePath = $uploadDir . $uniqueFileName;
//         $filePath1 = 'assets/images/' . $uniqueFileName;
//         // Move the file from the temporary location to the target directory
//         if (move_uploaded_file($fileTmpName, $filePath)) {
//             // Return the file path as the response
//             echo json_encode([
//                 'success' => true,
//                 'file_path' => $filePath1
//             ]);
//         } else {
//             echo json_encode([
//                 'success' => false,
//                 'message' => 'Failed to move uploaded file.'
//             ]);
//         }
//     } else {
//         echo json_encode([
//             'success' => false,
//             'message' => 'No file uploaded or error during upload.'
//         ]);
//     }
// }

// Multiple upload: supports both single and multi inputs (file or files[])
if (isset($_POST['type']) && $_POST['type'] === 'upload_files_to_server') {

    $uploadDirFS = realpath(__DIR__ . '/../assets/images'); // filesystem absolute
    if ($uploadDirFS === false) {
        $uploadDirFS = __DIR__ . '/../assets/images';
    }
    if (!is_dir($uploadDirFS)) { mkdir($uploadDirFS, 0777, true); }

    $makeSafe = function($name) { return preg_replace('/[^A-Za-z0-9_\.-]/', '_', $name); };
    $allowed = ['jpg','jpeg','png','webp','gif'];

    // Normalize $_FILES into an array of file entries
    $files = [];
    if (isset($_FILES['file'])) { // legacy single
        $files[] = $_FILES['file'];
    }
    if (isset($_FILES['files'])) { // new multi
        $f = $_FILES['files'];
        for ($i = 0; $i < count($f['name']); $i++) {
            if ($f['error'][$i] === UPLOAD_ERR_OK) {
                $files[] = [
                    'name' => $f['name'][$i],
                    'type' => $f['type'][$i],
                    'tmp_name' => $f['tmp_name'][$i],
                    'error' => $f['error'][$i],
                    'size' => $f['size'][$i],
                ];
            }
        }
    }

    if (!$files) {
        echo json_encode(['success'=>false,'message'=>'No files provided.']); exit;
    }

    $results = [];
    foreach ($files as $file) {
        if ($file['error'] !== UPLOAD_ERR_OK) { continue; }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) { continue; }

        // Basic MIME guard
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']); finfo_close($finfo);
        if (strpos($mime, 'image/') !== 0) { continue; }

        // Stable ID + filename (ID lets us replace later on edit)
        $id = bin2hex(random_bytes(8)); // 16 hex chars
        $base = $id . '_' . $makeSafe(pathinfo($file['name'], PATHINFO_FILENAME));
        $filename = $base . '.' . $ext;

        $destFS = rtrim($uploadDirFS, '/\\') . DIRECTORY_SEPARATOR . $filename;
        if (!move_uploaded_file($file['tmp_name'], $destFS)) { continue; }

        // Public/relative URL for frontend
        $publicRel = 'assets/images/' . $filename;

        $results[] = [
            'id' => $id,
            'url' => $publicRel,
            'name' => $file['name'],
            'size' => (int)$file['size'],
            'mime' => $mime,
        ];
    }

    echo json_encode([
        'success' => (bool)count($results),
        'items'   => $results,
        'message' => count($results) ? 'Uploaded' : 'No files accepted.'
    ]);
    exit;
}

// Replace existing image bytes after client-side edit (keeps same ID in storage/UI)
if (isset($_POST['type']) && $_POST['type'] === 'replace_image') {
    // expects: $_POST['id'], $_POST['filename'] (the current file name), and $_FILES['file'] (new edited image)
    if (!isset($_POST['id'], $_POST['filename'], $_FILES['file'])) {
        echo json_encode(['success'=>false,'message'=>'Missing parameters.']); exit;
    }

    $id = preg_replace('/[^a-f0-9]/', '', $_POST['id']); // sanitize id
    $filename = basename($_POST['filename']); // current stored filename e.g., {id}_originalname.ext

    $uploadDirFS = __DIR__ . '/../assets/images';
    $destFS = $uploadDirFS . '/' . $filename;

    if (!file_exists($destFS)) {
        echo json_encode(['success'=>false,'message'=>'Original file not found.']); exit;
    }

    // Optional: enforce that filename begins with the same id_
    if (strpos($filename, $id . '_') !== 0) {
        echo json_encode(['success'=>false,'message'=>'ID/file mismatch.']); exit;
    }

    // Overwrite the file with the edited one
    if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success'=>false,'message'=>'Upload error.']); exit;
    }

    // Write atomically
    $tmp = $destFS . '.tmp';
    if (!move_uploaded_file($_FILES['file']['tmp_name'], $tmp)) {
        echo json_encode(['success'=>false,'message'=>'Failed to replace file.']); exit;
    }
    rename($tmp, $destFS);

    // Bust caches (same filename), return same URL with cache key
    $publicRel = 'assets/images/' . $filename;
    echo json_encode([
        'success'=>true,
        'id'=>$id,
        'url'=>$publicRel . '?t=' . time()
    ]);
    exit;
}

// Check if the 'type' parameter is set and equals 'upload file to the server'
if (isset($_POST['type']) && $_POST['type'] === 'Upload_verification_doc') {
    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success'=>false,'message'=>'No file or upload error']); exit;
    }

    $uploadDirFS = realpath(__DIR__ . '/../assets/images'); // filesystem path
    if ($uploadDirFS === false) { $uploadDirFS = __DIR__ . '/../assets/images'; }
    if (!is_dir($uploadDirFS)) { mkdir($uploadDirFS, 0775, true); }

    // Limits + whitelist
    $maxBytes = 10 * 1024 * 1024; // 10 MB
    $allowedExt  = ['jpg','jpeg','png','pdf'];
    $allowedMime = ['image/jpeg','image/png','application/pdf'];

    $origName = $_FILES['file']['name'];
    $tmpPath  = $_FILES['file']['tmp_name'];
    $size     = (int)$_FILES['file']['size'];

    if ($size <= 0 || $size > $maxBytes) {
        echo json_encode(['success'=>false,'message'=>'File too large or empty']); exit;
    }

    // Extension check (lowercase, single extension)
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        echo json_encode(['success'=>false,'message'=>'Invalid file type']); exit;
    }

    // MIME check using finfo
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($tmpPath) ?: '';
    if (!in_array($mime, $allowedMime, true)) {
        echo json_encode(['success'=>false,'message'=>'Invalid MIME type']); exit;
    }

    // Generate safe filename
    $unique = bin2hex(random_bytes(8));
    $fileName = "upload_{$unique}.{$ext}";
    $destFS   = rtrim($uploadDirFS,'/\\') . DIRECTORY_SEPARATOR . $fileName;

    if (!move_uploaded_file($tmpPath, $destFS)) {
        echo json_encode(['success'=>false,'message'=>'Move failed']); exit;
    }

    // Public URL/path returned to frontend
    $publicPath = 'assets/images/' . $fileName;
    echo json_encode(['success'=>true,'file_path'=>$publicPath]); exit;
}

// if (isset($_POST['type']) && $_POST['type'] === 'Update_bill_data') {


 
//     $application_id = $_POST['application_id'];
//     $company_name = $_POST['company_name'];
//     $address = $_POST['address'];
//     $phone = $_POST['phone'];
//     $email = $_POST['email'];
//     $website = $_POST['website'];
//     $selectedCompany = $_POST['selectedCompany'];
//     $added_by = $_SESSION['user']['id'];

//     // Check if application ID exists in company_verifications
//      $checkQuery = "SELECT * FROM `company_verifications` WHERE `fundraiser_id` = '$application_id'";
//     $checkResult = mysqli_query($conn, $checkQuery);

//     if (mysqli_num_rows($checkResult) > 0) {
//         // Record exists
//         if ($selectedCompany == '000') {
//             $comp = mysqli_fetch_assoc($checkResult);
//             $updateQuery = "UPDATE `company_verifications` SET
//                 `company_name` = '$company_name',
//                 `address` = '$address',
//                 `phone` = '$phone',
//                 `email` = '$email',
//                 `website` = '$website',
//                 `fundraiser_id` = '$application_id',
//                 `added_by` = '$added_by',
//                 `status` = '0'
//                 WHERE `id` = '".$comp['id']."'";
            
//             if (mysqli_query($conn, $updateQuery)) {
//                 $Q = "UPDATE `fund_raise_applications` SET `com_id` = '".$comp['id']."', `com_type`='' WHERE id = '$application_id'";
//                 mysqli_query($conn, $Q);
              
//                 echo 1;
//             } else {
//                 echo "Error updating company_verifications: " . mysqli_error($conn);
//             }
//         } else {
//             // Just update com_id to selectedCompany
//             $Q = "UPDATE `fund_raise_applications` SET `com_id` = '$selectedCompany', `com_type`='approved' WHERE id = '$application_id'";
//             if (mysqli_query($conn, $Q)) {
                  
//                 $QSQ = "DELETE FROM `company_verifications` WHERE `fundraiser_id` = '$application_id'";
//                 $rwq = mysqli_query($conn,$QSQ);
//                 echo 1;
//             } else {
//                 echo "Error linking existing company: " . mysqli_error($conn);
//             }
//         }
//     } else {
//         // Record does not exist, insert
//         if ($selectedCompany == '000') {
//             $insertQuery = "INSERT INTO `company_verifications`
//                 (`company_name`, `address`, `phone`, `email`, `website`, `fundraiser_id`, `added_by`, `status`)
//                 VALUES ('$company_name', '$address', '$phone', '$email','$webiste', '$application_id', '$added_by', '0')";
            
//             if (mysqli_query($conn, $insertQuery)) {
//                 $new_id = mysqli_insert_id($conn);
//                 $Q = "UPDATE `fund_raise_applications` SET `com_id` = '$new_id', `com_type`=''  WHERE id = '$application_id'";
//                 mysqli_query($conn, $Q);
//                 echo 1;
//             } else {
//                 echo "Error inserting new company: " . mysqli_error($conn);
//             }
//         } else {
//             $Q = "UPDATE `fund_raise_applications` SET `com_id` = '$selectedCompany', `com_type`='approved' WHERE id = '$application_id'";
//             if (mysqli_query($conn, $Q)) {
//                 echo 1;
//             } else {
//                 echo "Error linking to selected company: " . mysqli_error($conn);
//             }
//         }
//     }
// }

if (isset($_POST['type']) && $_POST['type'] === 'Update_bill_data') {
    mysqli_begin_transaction($conn);
    try {
        $fundraiser_id = (int)$_POST['application_id'];
        $added_by      = (int)$_SESSION['user']['id'];
        $issuers       = json_decode($_POST['issuers'] ?? '[]', true);

        // clear existing links for this fundraiser
        $del = mysqli_prepare($conn, "DELETE FROM fund_raise_application_companies WHERE fundraiser_id=?");
        mysqli_stmt_bind_param($del, "i", $fundraiser_id);
        mysqli_stmt_execute($del);
        mysqli_stmt_close($del);

        // (optional) cleanup old manual verifications tied to this fundraiser
        // leave them if you want history; otherwise delete orphans with a subquery

        // prepared statements
        $insLink = mysqli_prepare($conn, "INSERT INTO fund_raise_application_companies
            (fundraiser_id,bill_key,bill_label,company_type,company_id,verification_id)
            VALUES (?,?,?,?,?,?)");

        $insManual = mysqli_prepare($conn, "INSERT INTO company_verifications
            (company_name,address,phone,email,website,fundraiser_id,added_by,status)
            VALUES (?,?,?,?,?,?,?,0)");

        foreach ($issuers as $i) {
            $bill_key   = substr(trim($i['bill_key'] ?? ''), 0, 191);
            $bill_label = substr(trim($i['bill_label'] ?? ''), 0, 255);
            $sel        = trim($i['selectedCompany'] ?? '');
            if ($bill_key === '' || $bill_label === '') { throw new Exception('Bad bill key/label'); }

            if ($sel !== '000' && $sel !== '') {
                // approved path
                $company_id = (int)$sel;
                $verification_id = null;
                $type = 'approved';
                mysqli_stmt_bind_param($insLink, "isssii",
                    $fundraiser_id, $bill_key, $bill_label, $type, $company_id, $verification_id);
                if (!mysqli_stmt_execute($insLink)) throw new Exception('Link insert failed');
            } else {
                // manual path
                $company_name = trim($i['company_name'] ?? '');
                $address      = trim($i['address'] ?? '');
                $phone        = trim($i['phone'] ?? '');
                $email        = trim($i['email'] ?? '');
                $website      = trim($i['website'] ?? '');
                if ($company_name===''||$address===''||$phone===''||$email===''||$website==='') {
                    throw new Exception('The company details are missing');
                }
                mysqli_stmt_bind_param($insManual, "sssssis",
                    $company_name, $address, $phone, $email, $website, $fundraiser_id, $added_by);
                if (!mysqli_stmt_execute($insManual)) throw new Exception('Manual insert failed');
                $verification_id = mysqli_insert_id($conn);
                $type = 'manual';
                $company_id = null;
                mysqli_stmt_bind_param($insLink, "isssii",
                    $fundraiser_id, $bill_key, $bill_label, $type, $company_id, $verification_id);
                if (!mysqli_stmt_execute($insLink)) throw new Exception('Link insert (manual) failed');
            }
        }

        mysqli_stmt_close($insLink);
        mysqli_stmt_close($insManual);

        // legacy single fields: clear to avoid misleading state
        mysqli_query($conn, "UPDATE fund_raise_applications SET com_id=NULL, com_type=NULL WHERE id=".$fundraiser_id);

        mysqli_commit($conn);
        echo json_encode(['status'=>'success']);
    } catch (Throwable $e) {
        mysqli_rollback($conn);
        http_response_code(400);
        echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
    }
    exit;
}


// if (isset($_POST['type']) && $_POST['type'] === 'Update_donee_info') {
//     extract($_POST);

//     // Check if the application_id already exists in the donee_information table
//     $checkQuery = "SELECT * FROM `donee_information` WHERE `application_id` = '$application_id'";
//     $checkResult = mysqli_query($conn, $checkQuery);

//     if (mysqli_num_rows($checkResult) > 0) {
//         // Record exists, so update the data
//         $updateQuery = "UPDATE `donee_information` SET 
//                         `fname` = '$fname', 
//                         `lname` = '$lname', 
//                         `DOB` = '$DOB', 
//                         `Account_No` = '$Account_No', 
//                         `Email` = '$Email', 
//                         `Phonee` = '$Phonee',
//                         `street_address` = '$Street_address',
//                         `city` = '$City',
//                         `state` = '$State',
//                         `zipcode` = '$Zipcode'
//                         WHERE `application_id` = '$application_id'";

//         if (mysqli_query($conn, $updateQuery)) {
//             echo 1;  // Successfully updated
//         } else {
//             echo "Error updating record: " . mysqli_error($conn);
//         }
//     } else {
//         // Record does not exist, so insert a new record
//         $insertQuery = "INSERT INTO `donee_information`(`application_id`, `fname`, `lname`, `DOB`, `Account_No`, `Email`, `Phonee`, `street_address`, `city`, `state`, `zipcode`) 
//                         VALUES ('$application_id', '$fname', '$lname', '$DOB', '$Account_No', '$Email', '$Phonee', '$Street_address', '$City', '$State', '$Zipcode')";

//         if (mysqli_query($conn, $insertQuery)) {
//             echo 1;  // Successfully inserted
//         } else {
//             echo "Error inserting record: " . mysqli_error($conn);
//         }
//     }
// }

if (isset($_POST['type']) && $_POST['type'] === 'Update_donee_info') {
    mysqli_begin_transaction($conn);
    try {
        $application_id = (int)$_POST['application_id'];
        $blocks = json_decode($_POST['billBlocks'] ?? '[]', true);
        if (!$application_id || !is_array($blocks) || !count($blocks)) {
            throw new Exception('Invalid payload');
        }

        // Replace existing billinfo set
        $del = mysqli_prepare($conn, "DELETE FROM fund_raise_application_billinfo WHERE application_id=?");
        mysqli_stmt_bind_param($del, "i", $application_id);
        mysqli_stmt_execute($del);
        mysqli_stmt_close($del);

        // Prepare insert
        $ins = mysqli_prepare($conn, "INSERT INTO fund_raise_application_billinfo
          (application_id,bill_key,bill_label,company_display,amount_cents,mode,
           bill_id_number,holder_fullname,billing_address,dob,phone,account_number,email)
          VALUES (?,?,?,?,?,?,?,?,?,?,?, ?,?)");

        // normalize helper
        $toCents = function($s){
            if ($s === null || $s === '') return null;
            $n = preg_replace('/[^\d]/','', (string)$s);
            return $n === '' ? null : (int)$n * 100; // you can adjust if you already store dollars
        };

        foreach ($blocks as $b) {
            // minimal validation
            $bill_key   = substr(trim($b['bill_key'] ?? ''), 0, 191);
            $bill_label = substr(trim($b['bill_label'] ?? ''), 0, 255);
            $mode       = ($b['mode'] === 'same') ? 'same' : 'different';

            $bill_id_number  = trim($b['bill_id_number'] ?? '');
            $holder_fullname = trim($b['holder_fullname'] ?? '');
            $billing_address = trim($b['billing_address'] ?? '');
            $dob             = trim($b['dob'] ?? '');
            $phone           = trim($b['phone'] ?? '');
            $account_number  = trim($b['account_number'] ?? '');
            $email           = trim($b['email'] ?? '');

            if ($bill_key==='' || $bill_label==='' || $bill_id_number==='' || $holder_fullname==='' ||
                $billing_address==='' || $dob==='' || $phone==='' || $account_number==='') {
                throw new Exception('Missing required fields for bill ' . $bill_key);
            }

            $company = substr(trim($b['company'] ?? ''), 0, 255);
            $amountCents = $toCents($b['amount'] ?? null);

            mysqli_stmt_bind_param(
                $ins,
                "isssiisssssss",
                $application_id,
                $bill_key,
                $bill_label,
                $company,
                $amountCents,
                $mode,
                $bill_id_number,
                $holder_fullname,
                $billing_address,
                $dob,
                $phone,
                $account_number,
                $email
            );
            if (!mysqli_stmt_execute($ins)) throw new Exception('Insert failed');
        }
        mysqli_stmt_close($ins);

        // Optional: update legacy single table with first block to preserve old flows
        if (!empty($blocks)) {
            $b0 = $blocks[0];
            $email0 = mysqli_real_escape_string($conn, trim($b0['email'] ?? ''));
            $exists = mysqli_query($conn, "SELECT id FROM donee_information WHERE application_id=".$application_id);
            $q = ($exists && mysqli_num_rows($exists))
               ? "UPDATE donee_information SET
                    fname='".mysqli_real_escape_string($conn, explode(' ',trim($b0['holder_fullname']))[0] ?? '')."',
                    lname='".mysqli_real_escape_string($conn, trim(substr(trim($b0['holder_fullname']), strpos(trim($b0['holder_fullname']),' ')+1))) ."',
                    DOB='".mysqli_real_escape_string($conn, $b0['dob'])."',
                    Account_No='".mysqli_real_escape_string($conn, $b0['account_number'])."',
                    Email='". $email0 ."',
                    Phonee='".mysqli_real_escape_string($conn, $b0['phone'])."',
                    street_address='".mysqli_real_escape_string($conn, $b0['billing_address'])."',
                    city='',
                    state='',
                    zipcode=''
                  WHERE application_id=".$application_id
               : "INSERT INTO donee_information
                    (application_id,fname,lname,DOB,Account_No,Email,Phonee,street_address,city,state,zipcode)
                  VALUES (
                    ".$application_id.",
                    '".mysqli_real_escape_string($conn, explode(' ',trim($b0['holder_fullname']))[0] ?? '')."',
                    '".mysqli_real_escape_string($conn, trim(substr(trim($b0['holder_fullname']), strpos(trim($b0['holder_fullname']),' ')+1))) ."',
                    '".mysqli_real_escape_string($conn, $b0['dob'])."',
                    '".mysqli_real_escape_string($conn, $b0['account_number'])."',
                    '".$email0."',
                    '".mysqli_real_escape_string($conn, $b0['phone'])."',
                    '".mysqli_real_escape_string($conn, $b0['billing_address'])."',
                    '','',''
                  )";
            mysqli_query($conn, $q);
        }

        mysqli_commit($conn);
        echo json_encode(['status'=>'success']);
    } catch (Throwable $e) {
        mysqli_rollback($conn);
        http_response_code(400);
        echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
    }
    exit;
}

// if (isset($_POST['type']) && $_POST['type'] === 'Update_Documentation') {
//     extract($_POST);

//     // Check if the application_id already exists in the Supporting_Documentation table
//     $checkQuery = "SELECT * FROM `Supporting_Documentation` WHERE `application_id` = '$application_id'";
//     $checkResult = mysqli_query($conn, $checkQuery);

//     if (mysqli_num_rows($checkResult) > 0) {
//         // Record exists, so update the data in Supporting_Documentation table
//         $updateQuery = "UPDATE `Supporting_Documentation` SET 
//                         `Bill_no` = '$Bill_no', 
//                         `bill_holder_name` = '$bill_holder_name', 
//                         `Bill_address` = '$Bill_address', 
//                         `Amount_due` = '$Amount_due', 
//                         `due_date` = '$due_date', 
//                         `post_due_date` = '$post_due_date', 
//                         `Account_info` = '$Account_info', 
//                         `uploaded_file_url` = '$uploaded_file_url'
//                         WHERE `application_id` = '$application_id'";

//         if (mysqli_query($conn, $updateQuery)) {
//             echo 1;  // Successfully updated
//         } else {
//             echo "Error updating record: " . mysqli_error($conn);
//         }
//     } else {
//         // Record does not exist, so insert a new record into Supporting_Documentation table
//         $insertQuery = "INSERT INTO `Supporting_Documentation`(`application_id`, `Bill_no`, `bill_holder_name`, `Bill_address`, `Amount_due`, `due_date`, `post_due_date`, `Account_info`, `uploaded_file_url`)
//                         VALUES ('$application_id', '$Bill_no', '$bill_holder_name', '$Bill_address', '$Amount_due', '$due_date', '$post_due_date', '$Account_info', '$uploaded_file_url')";

//         if (mysqli_query($conn, $insertQuery)) {
//             echo 1;  // Successfully inserted
//         } else {
//             echo "Error inserting record: " . mysqli_error($conn);
//         }
//     }
// }

if (isset($_POST['type']) && $_POST['type'] === 'Update_Documentation_files') {
    mysqli_begin_transaction($conn);
    try {
        $application_id = (int)$_POST['application_id'];
        $blocks = json_decode($_POST['blocks'] ?? '[]', true);
        if (!$application_id || !is_array($blocks) || !count($blocks)) {
            throw new Exception('Invalid payload');
        }

        // Replace the document set for this application
        $del = mysqli_prepare($conn, "DELETE FROM fund_raise_application_documents WHERE application_id=?");
        mysqli_stmt_bind_param($del, "i", $application_id);
        mysqli_stmt_execute($del);
        mysqli_stmt_close($del);

        $ins = mysqli_prepare($conn, "INSERT INTO fund_raise_application_documents
          (application_id,bill_key,bill_label,company_display,amount_cents,uploaded_file_url)
          VALUES (?,?,?,?,?,?)");

        $toCents = function($s){
            if ($s === null || $s === '') return null;
            $n = preg_replace('/[^\d]/','', (string)$s);
            return $n === '' ? null : (int)$n * 100;
        };

        foreach ($blocks as $b) {
            $bill_key   = substr(trim($b['bill_key'] ?? ''), 0, 191);
            $bill_label = substr(trim($b['bill_label'] ?? ''), 0, 255);
            $company    = substr(trim($b['company'] ?? ''), 0, 255);
            $amountC    = $toCents($b['amount'] ?? null);
            $url        = trim($b['uploaded_file_url'] ?? '');

            if ($bill_key==='' || $bill_label==='' || $url==='') {
                throw new Exception('Missing bill identity or file URL');
            }

            mysqli_stmt_bind_param($ins, "isssis",
                $application_id, $bill_key, $bill_label, $company, $amountC, $url
            );
            if (!mysqli_stmt_execute($ins)) throw new Exception('Insert failed');
        }

        mysqli_stmt_close($ins);
        mysqli_commit($conn);
        echo json_encode(['status'=>'success']);
    } catch (Throwable $e) {
        mysqli_rollback($conn);
        http_response_code(400);
        echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
    }
    exit;
}

if(isset($_POST['type']) && $_POST['type']=='complete_application_request'){
    $Q="UPDATE `fund_raise_applications` SET `status`='1' where `id`='".$_POST['record_id']."'";
    if(mysqli_query($conn,$Q)){
        echo 1;
    }else{
        echo 0;
    }
    
}



// Assuming you've already included your DB connection code

if (isset($_POST['type']) && $_POST['type'] == 'reject_the_application') {

        $record_id = $_POST['fundrais_id'];

        // Prepare SQL query to fetch the record data
        $Q = "UPDATE `fund_raise_applications` SET `status`='3', `reason`='".$_POST['resion']."', `Rejected`='".$_POST['reason_selection']."', `requested_info`='".$_POST['reason_selection_requested_info']."'  WHERE `id` = '$record_id'";

        $result = mysqli_query($conn,$Q);

        if ($result) {
            echo 1;
        } else {
            echo 0;
        }

}

// Assuming you've already included your DB connection code

if (isset($_POST['type']) && $_POST['type'] == 'live_states_search') {
if(isset($_POST['val'])){
        // Sanitize the input value
    $searchTerm = mysqli_real_escape_string($conn, $_POST['val']);
    
    // Use prepared statement to prevent SQL injection
    $Q = "SELECT DISTINCT state as stats FROM states WHERE state LIKE ?  order by id desc ";
        $stmt = mysqli_prepare($conn, $Q);
    
    // Bind the parameter to the prepared statement
    $searchPattern = "%$searchTerm%";
    mysqli_stmt_bind_param($stmt, "s", $searchPattern);
}else{
        // Sanitize the input value

    
    // Use prepared statement to prevent SQL injection
    $Q = "SELECT DISTINCT state as stats FROM states ";
            $stmt = mysqli_prepare($conn, $Q);
}


    
    // Execute the statement
    mysqli_stmt_execute($stmt);
    
    // Get the result
    $result = mysqli_stmt_get_result($stmt);
    if(mysqli_num_rows($result)>0){
           
                // Fetch and display the results
            while ($row = mysqli_fetch_assoc($result)) {
                 if(isset($_POST['activeFilters'])){
                    if($_POST['activeFilters']==$row['stats']){
                        ?>
                        
                          <div class="search_result_item location_item" data-state='<?php echo $row['stats'] ?>'>
                          <i class="fa-solid fa-location-dot"></i> <?php echo $row['stats'] ?><i class="fa-solid fa-xmark click_to_remove_from_search" data-type="state"></i>
                        </div>
                        
                        <?php
                    }else{
                          ?>
                      
                      
                        <div class="search_result_item location_item" data-state='<?php echo $row['stats'] ?>'>
                            <i class="fa-solid fa-location-dot"></i> <?php echo $row['stats'] ?>
                        </div>
                    <?php 
                    }
                }else{
                    ?>
                        <div class="search_result_item location_item" data-state='<?php echo $row['stats'] ?>'>
                            <i class="fa-solid fa-location-dot"></i> <?php echo $row['stats'] ?>
                        </div>
                    <?php  
                }
             
            }
      
    
    }else{
        echo 0;
    }



}
if (isset($_POST['type']) && $_POST['type'] == 'fundraiser_top_section_search') {

    // Sanitize the input value
     $searchTerm =$_POST['val'];
     if($searchTerm){
           // Use prepared statement to prevent SQL injection
            $Q = "SELECT * FROM fund_raise_applications WHERE (state LIKE ? or fundraiser_title LIKE ? or what_best_desc LIKE ?) and status = 2 order by id desc limit 3";
            $stmt = mysqli_prepare($conn, $Q);
            
            // Bind the parameters to the prepared statement
            $searchPattern = "%$searchTerm%";
            mysqli_stmt_bind_param($stmt, "sss", $searchPattern, $searchPattern, $searchPattern);
            
            // Execute the statement
            mysqli_stmt_execute($stmt);
            
            // Get the result
            $result = mysqli_stmt_get_result($stmt);
            if(mysqli_num_rows($result) > 0){
                // Fetch and display the results
                while ($row = mysqli_fetch_assoc($result)) {
                    // Highlight the search term in both the fundraiser_title and state
                    $highlightedTitle = str_ireplace($searchTerm, '<strong>' . $searchTerm . '</strong>', $row['fundraiser_title']);
                    $highlightedState = str_ireplace($searchTerm, '<strong>' . $searchTerm . '</strong>', $row['state']);
                    ?>
                    
                         <a href="Fundraisers-Profile-Page.php?id=<?php echo $row['id']; ?>"><p><?php echo $highlightedTitle; ?>
                         <br>
                         <span style="font-weight:400;font-size:11px;"><i class="fa-solid fa-location-dot" style="margin-right:5px;"></i><?php echo $highlightedState; ?></span>
                         </p></a>
                
                    <?php 
                }
            } else {
                echo 0;
            }
     }
  
}

if (isset($_POST['type']) && $_POST['type'] == 'contact_form_subbmission_form') {
    // Sanitize the input data to prevent SQL injection
    $f_name = mysqli_real_escape_string($conn, $_POST['f_name']);
    $l_name = mysqli_real_escape_string($conn, $_POST['l_name']);
    $comment = mysqli_real_escape_string($conn, $_POST['co_mment']);
    $email = mysqli_real_escape_string($conn, $_POST['E_mail']);
    $fundraise_user_id = mysqli_real_escape_string($conn, $_POST['fundraise_user_id']);
    $fundraise_id = mysqli_real_escape_string($conn, $_POST['fundraise_id']);
    // Create the SQL query
     $Q = "INSERT INTO `fundraise_post_comments` (`fname`, `lname`, `comment`, `email`, `fundraise_user_id`, `fundraise_id`) 
          VALUES ('$f_name', '$l_name', '$comment', '$email', '$fundraise_user_id', '$fundraise_id')";

    // Execute the query
    if (mysqli_query($conn, $Q)) {
        echo 1; // Success
    } else {
        echo mysqli_error($conn);
    }
}




if (isset($_POST['type']) && $_POST['type'] == 'user_reaction') {
    // Sanitize the input data to prevent SQL injection
    $emojie_img = mysqli_real_escape_string($conn, $_POST['emojie_img']);
    $emoji_name = mysqli_real_escape_string($conn, $_POST['emoji_name']);
    $fundraise_id = mysqli_real_escape_string($conn, $_POST['fundraise_id']);
    $reactant_user_id = mysqli_real_escape_string($conn, $_POST['reactant_user_id']);
    // Create the SQL query
    
    $SQL="SELECT * FROM `reactions` WHERE `user_id`='$reactant_user_id' and `fundraise_id` ='$fundraise_id'";
    $res=mysqli_query($conn,$SQL);
    $prev=mysqli_fetch_assoc($res);
    if(mysqli_num_rows($res)>0){
             $Q = "UPDATE `reactions` SET `user_id`='$reactant_user_id',`fundraise_id`='$fundraise_id',`emoji`='$emojie_img',`status`='1',`emoji_name`='$emoji_name' where `id`='". $prev['id']."'";
    }else{
             $Q = "INSERT INTO `reactions`(`user_id`, `fundraise_id`, `emoji`, `status`, `emoji_name`)
             VALUES ('$reactant_user_id','$fundraise_id','$emojie_img','1','$emoji_name')";
    }
    


    // Execute the query
    if (mysqli_query($conn, $Q)) {
        echo 1; // Success
    } else {
        echo mysqli_error($conn);
    }
}





if (isset($_POST['type']) && $_POST['type'] == 'update_payment_remarks') {
    
    $Q = "UPDATE `donations` SET `remarks`='".$_POST['feedback']."' WHERE `id`='".$_POST['pay_id']."'";

    // Execute the query
    if (mysqli_query($conn, $Q)) {
        echo 1; // Success
    } else {
        echo mysqli_error($conn);
    }
}



if (isset($_POST['type']) && $_POST['type'] == 'prayer_for_fundraise') {
    
    
    
    $Q = "INSERT INTO `prayers`(`fundraise_id`, `user_id`) VALUES ('".$_POST['fundraise_id']."','".$_SESSION['user']['id']."')";

    // Execute the querylive_states_search
    if (mysqli_query($conn, $Q)) {
        echo 1; // Success
    } else {
        echo mysqli_error($conn);
    }
}

/*
if (isset($_POST['type']) && $_POST['type'] == 'ajax_fundraiser_search') {
    
     extract($_POST);
    $query="";
    if(empty($filters['state']) && empty($filters['bill_type']) && empty($filters['religion']) && empty($filters['university']) && empty($filters['interest']) && empty($filters['medical'])){
     $query="state=''";
    }else{
          // Build conditions dynamically
        if (!empty($filters['state'])) {
            if($query==""){
                  $query .= " state = '".$filters['state']."'";
            }else{
                $query .= " AND state = '".$filters['state']."'";
            }
          
      
        }
        if (!empty($filters['bill_type'])) {
            if($query==""){
                  $query .= " what_best_desc_type = '".$filters['bill_type']."'";
            }else{
                $query .= " AND what_best_desc_type = '".$filters['bill_type']."'";
            }
            
        
        }
        if (!empty($filters['religion'])) {
               if($query==""){
                 $query .= " religion = '".$filters['religion']."'";
            }else{
            $query .= " AND religion = '".$filters['religion']."'";
            }
            
        
        }
        if (!empty($filters['university'])) {
       
               if($query==""){
                      $query .= " university = '".$filters['university']."'";
            }else{
                 $query .= " AND university = '".$filters['university']."'";
            }
         
        }
        if (!empty($filters['interest'])) {
           
              if($query==""){
                  $query .= " interest = '".$filters['interest']."'";
            }else{
                 $query .= " AND interest = '".$filters['interest']."'";
            }
          
        }
      if (!empty($filters['medical'])) {
            $medicalArray = explode(',', $filters['medical']);
        
            $medicalConditions = [];
            foreach ($medicalArray as $val) {
                $val = trim($val); // optional: clean whitespace
                $medicalConditions[] = "what_best_desc LIKE '%" . mysqli_real_escape_string($conn, $val) . "%'";
            }
        
            $medicalQuery = implode(' OR ', $medicalConditions);
        
            if ($query == "") {
                $query .= "($medicalQuery)";
            } else {
                $query .= " AND ($medicalQuery)";
            }
        }

           if (!empty($filters['Demographic'])) {
              if($query==""){
                    $query .= "  Demographic = '".$filters['Demographic']."'";
            }else{
                    $query .= " AND Demographic = '".$filters['Demographic']."'";
            }
         
      
        }
    }
     

   
          $Q = "SELECT * FROM fund_raise_applications WHERE status = '2' ORDER BY  CASE WHEN $query THEN 0 ELSE 1 END";
  

     // Execute the query using mysqli_query()
                    $re = mysqli_query($conn, $Q);
                
                    // Check if query executed successfully
                    if ($re) {
                        if(mysqli_num_rows($re)>0){
                             // Loop through the results
                            while ($row = mysqli_fetch_assoc($re)) {
                                ?>
                                                            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 mt-4">
                        <div class="fund_raisers_grid_item">
                            <h4 class="fund_raisers_grid_item_heading">
                                <?php
                                
                                $SQsL="SELECT * FROM donee_information where application_id='".$row['id']."'";
                                $ress=mysqli_query($conn,$SQsL);
                                $rowsn=mysqli_fetch_assoc($ress);
                                echo $rowsn['fname'];
                                
                                ?>
                                
                                </h4>
                            <div class="grid_image_wrapper">
                                        <a href="Fundraisers-Profile-Page.php?id=<?php echo $row['id']; ?>">  <?php
                                        if($row['cover_photo']){
                                            ?>
                                                  <img src="<?php echo $row['cover_photo']; ?>" alt="" srcset="<?php echo $row['cover_photo']; ?>">
                                            <?php
                                        }else{
                                            ?>
                                                  <img src="./assets/images/dummy_girl.png" alt="" srcset="./assets/images/dummy_girl.png">
                                            <?php
                                        }
                                        ?></a>
                                <div class="location_bedge">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <?php echo $row['state'] ?>
                                </div>
                                <svg width="51" height="40" viewBox="0 0 51 40" fill="none" xmlns="http://www.w3.org/2000/svg" class="verified_tag">
                                    <path d="M17.6182 40L13.2136 33.9048L4.86818 32.381L5.67955 25.3333L0 20L5.67955 14.6667L4.86818 7.61905L13.2136 6.09524L17.6182 0L25.5 2.7619L33.3818 0L37.7864 6.09524L46.1318 7.61905L45.3204 14.6667L51 20L45.3204 25.3333L46.1318 32.381L37.7864 33.9048L33.3818 40L25.5 37.2381L17.6182 40ZM23.0659 26.7619L36.1636 16L32.9182 13.2381L23.0659 21.3333L18.0818 17.3333L14.8364 20L23.0659 26.7619Z" fill="#FFCC4A" />
                                </svg>
                            </div>
                            <div class="fund_raisers_grid_item_details_wrapper">
                               <a style="text-decoration:none;" href="Fundraisers-Profile-Page.php?id=<?php echo $row['id']; ?>">
                                   <h1 class="fund_raisers_grid_item_title">
                                    <?php echo $row['fundraiser_title']; ?>
                                </h1>
                               </a> 
                                <div class="fund_raisers_grid_item_medical_icons_wrapper">
                                    <span class="fund_raisers_grid_item_medical_icons_title"><?php echo $row['what_best_desc_type']; ?>:</span>
                                    <span class="fund_raisers_grid_item_medical_icon">
                                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.66 2.66602H22.34C23.8853 2.66602 24.6573 2.66602 25.2813 2.88335C25.8694 3.09231 26.4015 3.43383 26.8364 3.88146C27.2714 4.32909 27.5974 4.87081 27.7893 5.46468C28 6.10735 28 6.90202 28 8.49268V27.1647C28 28.3087 26.6867 28.9167 25.856 28.1567C25.623 27.9413 25.3173 27.8218 25 27.8218C24.6827 27.8218 24.377 27.9413 24.144 28.1567L23.5 28.746C23.0917 29.1236 22.5561 29.3333 22 29.3333C21.4439 29.3333 20.9083 29.1236 20.5 28.746C20.0917 28.3685 19.5561 28.1588 19 28.1588C18.4439 28.1588 17.9083 28.3685 17.5 28.746C17.0917 29.1236 16.5561 29.3333 16 29.3333C15.4439 29.3333 14.9083 29.1236 14.5 28.746C14.0917 28.3685 13.5561 28.1588 13 28.1588C12.4439 28.1588 11.9083 28.3685 11.5 28.746C11.0917 29.1236 10.5561 29.3333 10 29.3333C9.44391 29.3333 8.90828 29.1236 8.5 28.746L7.856 28.1567C7.62295 27.9413 7.3173 27.8218 7 27.8218C6.6827 27.8218 6.37705 27.9413 6.144 28.1567C5.31333 28.9167 4 28.3087 4 27.1647V8.49268C4 6.90202 4 6.10602 4.21067 5.46602C4.61067 4.24868 5.53733 3.29402 6.71867 2.88335C7.34267 2.66602 8.11467 2.66602 9.66 2.66602ZM9.33333 8.99935C9.06812 8.99935 8.81376 9.10471 8.62623 9.29224C8.43869 9.47978 8.33333 9.73413 8.33333 9.99935C8.33333 10.2646 8.43869 10.5189 8.62623 10.7065C8.81376 10.894 9.06812 10.9993 9.33333 10.9993H10C10.2652 10.9993 10.5196 10.894 10.7071 10.7065C10.8946 10.5189 11 10.2646 11 9.99935C11 9.73413 10.8946 9.47978 10.7071 9.29224C10.5196 9.10471 10.2652 8.99935 10 8.99935H9.33333ZM14 8.99935C13.7348 8.99935 13.4804 9.10471 13.2929 9.29224C13.1054 9.47978 13 9.73413 13 9.99935C13 10.2646 13.1054 10.5189 13.2929 10.7065C13.4804 10.894 13.7348 10.9993 14 10.9993H22.6667C22.9319 10.9993 23.1862 10.894 23.3738 10.7065C23.5613 10.5189 23.6667 10.2646 23.6667 9.99935C23.6667 9.73413 23.5613 9.47978 23.3738 9.29224C23.1862 9.10471 22.9319 8.99935 22.6667 8.99935H14ZM9.33333 13.666C9.06812 13.666 8.81376 13.7714 8.62623 13.9589C8.43869 14.1464 8.33333 14.4008 8.33333 14.666C8.33333 14.9312 8.43869 15.1856 8.62623 15.3731C8.81376 15.5607 9.06812 15.666 9.33333 15.666H10C10.2652 15.666 10.5196 15.5607 10.7071 15.3731C10.8946 15.1856 11 14.9312 11 14.666C11 14.4008 10.8946 14.1464 10.7071 13.9589C10.5196 13.7714 10.2652 13.666 10 13.666H9.33333ZM14 13.666C13.7348 13.666 13.4804 13.7714 13.2929 13.9589C13.1054 14.1464 13 14.4008 13 14.666C13 14.9312 13.1054 15.1856 13.2929 15.3731C13.4804 15.5607 13.7348 15.666 14 15.666H22.6667C22.9319 15.666 23.1862 15.5607 23.3738 15.3731C23.5613 15.1856 23.6667 14.9312 23.6667 14.666C23.6667 14.4008 23.5613 14.1464 23.3738 13.9589C23.1862 13.7714 22.9319 13.666 22.6667 13.666H14ZM9.33333 18.3327C9.06812 18.3327 8.81376 18.438 8.62623 18.6256C8.43869 18.8131 8.33333 19.0675 8.33333 19.3327C8.33333 19.5979 8.43869 19.8523 8.62623 20.0398C8.81376 20.2273 9.06812 20.3327 9.33333 20.3327H10C10.2652 20.3327 10.5196 20.2273 10.7071 20.0398C10.8946 19.8523 11 19.5979 11 19.3327C11 19.0675 10.8946 18.8131 10.7071 18.6256C10.5196 18.438 10.2652 18.3327 10 18.3327H9.33333ZM14 18.3327C13.7348 18.3327 13.4804 18.438 13.2929 18.6256C13.1054 18.8131 13 19.0675 13 19.3327C13 19.5979 13.1054 19.8523 13.2929 20.0398C13.4804 20.2273 13.7348 20.3327 14 20.3327H22.6667C22.9319 20.3327 23.1862 20.2273 23.3738 20.0398C23.5613 19.8523 23.6667 19.5979 23.6667 19.3327C23.6667 19.0675 23.5613 18.8131 23.3738 18.6256C23.1862 18.438 22.9319 18.3327 22.6667 18.3327H14Z" fill="black" />
                                            <path d="M13.333 5.58941C13.3923 5.59168 13.4698 5.59395 13.5655 5.59622C13.6613 5.59849 13.757 5.59963 13.8527 5.59963C13.9622 5.59963 14.0682 5.59849 14.1707 5.59622C14.2733 5.59395 14.3463 5.59282 14.3896 5.59282C14.6722 5.59282 14.8831 5.64277 15.0222 5.74267C15.1635 5.84257 15.2342 5.97085 15.2342 6.12751C15.2342 6.20698 15.2102 6.28758 15.1624 6.36932C15.1145 6.45106 15.0404 6.52371 14.9401 6.58728C14.8398 6.65086 14.7099 6.6974 14.5503 6.72692V6.73373C14.7646 6.74962 14.9344 6.78822 15.0598 6.84952C15.1851 6.91083 15.2752 6.98462 15.3299 7.07089C15.3846 7.15717 15.412 7.24686 15.412 7.33994C15.412 7.48298 15.3744 7.60332 15.2991 7.70095C15.2239 7.79858 15.1156 7.8735 14.9743 7.92573C14.833 7.97568 14.6643 8.00065 14.4682 8.00065C14.4135 8.00065 14.3349 7.99952 14.2323 7.99725C14.1297 7.9927 14.0055 7.99043 13.8596 7.99043C13.7593 7.99043 13.6613 7.99157 13.5655 7.99384C13.4698 7.99384 13.3923 7.99611 13.333 8.00065V7.93254C13.406 7.928 13.4607 7.91891 13.4971 7.90529C13.5336 7.89167 13.5575 7.86442 13.5689 7.82355C13.5826 7.78269 13.5895 7.72138 13.5895 7.63965V5.95042C13.5895 5.86641 13.5826 5.80511 13.5689 5.76651C13.5575 5.72564 13.5325 5.69839 13.4937 5.68477C13.4572 5.66888 13.4037 5.6598 13.333 5.65753V5.58941ZM14.3451 5.65753C14.2562 5.65753 14.1981 5.67683 14.1707 5.71542C14.1457 5.75402 14.1331 5.83235 14.1331 5.95042V7.63965C14.1331 7.71911 14.1388 7.77928 14.1502 7.82015C14.1639 7.86102 14.1867 7.88826 14.2186 7.90189C14.2528 7.91551 14.303 7.92232 14.3691 7.92232C14.5332 7.92232 14.6529 7.87123 14.7281 7.76906C14.8056 7.66462 14.8444 7.51704 14.8444 7.32632C14.8444 7.1515 14.7999 7.0164 14.711 6.92104C14.6244 6.82568 14.4796 6.778 14.2767 6.778H13.9861C13.9861 6.778 13.9861 6.76892 13.9861 6.75076C13.9861 6.73032 13.9861 6.72011 13.9861 6.72011H14.2802C14.3873 6.72011 14.4694 6.69513 14.5264 6.64518C14.5833 6.59296 14.6232 6.52485 14.646 6.44084C14.6688 6.35456 14.6802 6.26261 14.6802 6.16498C14.6802 5.99696 14.654 5.87095 14.6016 5.78694C14.5492 5.70067 14.4637 5.65753 14.3451 5.65753Z" fill="white" />
                                            <path d="M16.034 5.36123C16.1298 5.36123 16.205 5.38507 16.2597 5.43275C16.3167 5.47816 16.3452 5.54173 16.3452 5.62347C16.3452 5.70521 16.3167 5.76991 16.2597 5.81759C16.205 5.863 16.1298 5.88571 16.034 5.88571C15.9383 5.88571 15.8619 5.863 15.8049 5.81759C15.7502 5.76991 15.7229 5.70521 15.7229 5.62347C15.7229 5.54173 15.7502 5.47816 15.8049 5.43275C15.8619 5.38507 15.9383 5.36123 16.034 5.36123ZM16.3007 6.20244V7.68392C16.3007 7.77928 16.3167 7.84399 16.3486 7.87805C16.3828 7.9121 16.4398 7.92913 16.5196 7.92913V8.00065C16.4785 7.99838 16.4147 7.99611 16.3281 7.99384C16.2415 7.9893 16.1537 7.98703 16.0648 7.98703C15.9759 7.98703 15.8858 7.9893 15.7947 7.99384C15.7035 7.99611 15.6351 7.99838 15.5895 8.00065V7.92913C15.6693 7.92913 15.7251 7.9121 15.757 7.87805C15.7912 7.84399 15.8083 7.77928 15.8083 7.68392V6.61112C15.8083 6.50895 15.7924 6.43403 15.7605 6.38635C15.7308 6.3364 15.6738 6.31142 15.5895 6.31142V6.2399C15.6624 6.24671 15.7331 6.25012 15.8015 6.25012C15.8972 6.25012 15.9861 6.24671 16.0682 6.2399C16.1526 6.23082 16.2301 6.21833 16.3007 6.20244Z" fill="white" />
                                            <path d="M17.3656 5.33398V7.68392C17.3656 7.77928 17.3816 7.84399 17.4135 7.87805C17.4477 7.9121 17.5047 7.92913 17.5844 7.92913V8.00065C17.5411 7.99838 17.4762 7.99611 17.3895 7.99384C17.3029 7.9893 17.2152 7.98703 17.1263 7.98703C17.0373 7.98703 16.9473 7.9893 16.8561 7.99384C16.7672 7.99611 16.7 7.99838 16.6544 8.00065V7.92913C16.7342 7.92913 16.79 7.9121 16.8219 7.87805C16.8561 7.84399 16.8732 7.77928 16.8732 7.68392V5.74267C16.8732 5.6405 16.8573 5.56557 16.8254 5.51789C16.7957 5.46794 16.7387 5.44297 16.6544 5.44297V5.37145C16.7273 5.37826 16.798 5.38166 16.8664 5.38166C16.9598 5.38166 17.0487 5.37826 17.1331 5.37145C17.2174 5.36237 17.2949 5.34988 17.3656 5.33398Z" fill="white" />
                                            <path d="M18.4475 5.33398V7.68392C18.4475 7.77928 18.4635 7.84399 18.4954 7.87805C18.5296 7.9121 18.5866 7.92913 18.6663 7.92913V8.00065C18.623 7.99838 18.5581 7.99611 18.4714 7.99384C18.3848 7.9893 18.2971 7.98703 18.2082 7.98703C18.1192 7.98703 18.0292 7.9893 17.938 7.99384C17.8491 7.99611 17.7819 7.99838 17.7363 8.00065V7.92913C17.8161 7.92913 17.8719 7.9121 17.9038 7.87805C17.938 7.84399 17.9551 7.77928 17.9551 7.68392V5.74267C17.9551 5.6405 17.9392 5.56557 17.9072 5.51789C17.8776 5.46794 17.8206 5.44297 17.7363 5.44297V5.37145C17.8092 5.37826 17.8799 5.38166 17.9483 5.38166C18.0417 5.38166 18.1306 5.37826 18.215 5.37145C18.2993 5.36237 18.3768 5.34988 18.4475 5.33398Z" fill="white" />
                                        </svg>
                                    </span>
                                    <span class="fund_raisers_grid_item_medical_icon">
                                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path opacity="0.3" fill-rule="evenodd" clip-rule="evenodd" d="M9.66 2.66602H22.34C23.8853 2.66602 24.6573 2.66602 25.2813 2.88335C25.8694 3.09231 26.4015 3.43383 26.8364 3.88146C27.2714 4.32909 27.5974 4.87081 27.7893 5.46468C28 6.10735 28 6.90202 28 8.49268V27.1647C28 28.3087 26.6867 28.9167 25.856 28.1567C25.623 27.9413 25.3173 27.8218 25 27.8218C24.6827 27.8218 24.377 27.9413 24.144 28.1567L23.5 28.746C23.0917 29.1236 22.5561 29.3333 22 29.3333C21.4439 29.3333 20.9083 29.1236 20.5 28.746C20.0917 28.3685 19.5561 28.1588 19 28.1588C18.4439 28.1588 17.9083 28.3685 17.5 28.746C17.0917 29.1236 16.5561 29.3333 16 29.3333C15.4439 29.3333 14.9083 29.1236 14.5 28.746C14.0917 28.3685 13.5561 28.1588 13 28.1588C12.4439 28.1588 11.9083 28.3685 11.5 28.746C11.0917 29.1236 10.5561 29.3333 10 29.3333C9.44391 29.3333 8.90828 29.1236 8.5 28.746L7.856 28.1567C7.62295 27.9413 7.3173 27.8218 7 27.8218C6.6827 27.8218 6.37705 27.9413 6.144 28.1567C5.31333 28.9167 4 28.3087 4 27.1647V8.49268C4 6.90202 4 6.10602 4.21067 5.46602C4.61067 4.24868 5.53733 3.29402 6.71867 2.88335C7.34267 2.66602 8.11467 2.66602 9.66 2.66602ZM9.33333 8.99935C9.06812 8.99935 8.81376 9.10471 8.62623 9.29224C8.43869 9.47978 8.33333 9.73413 8.33333 9.99935C8.33333 10.2646 8.43869 10.5189 8.62623 10.7065C8.81376 10.894 9.06812 10.9993 9.33333 10.9993H10C10.2652 10.9993 10.5196 10.894 10.7071 10.7065C10.8946 10.5189 11 10.2646 11 9.99935C11 9.73413 10.8946 9.47978 10.7071 9.29224C10.5196 9.10471 10.2652 8.99935 10 8.99935H9.33333ZM14 8.99935C13.7348 8.99935 13.4804 9.10471 13.2929 9.29224C13.1054 9.47978 13 9.73413 13 9.99935C13 10.2646 13.1054 10.5189 13.2929 10.7065C13.4804 10.894 13.7348 10.9993 14 10.9993H22.6667C22.9319 10.9993 23.1862 10.894 23.3738 10.7065C23.5613 10.5189 23.6667 10.2646 23.6667 9.99935C23.6667 9.73413 23.5613 9.47978 23.3738 9.29224C23.1862 9.10471 22.9319 8.99935 22.6667 8.99935H14ZM9.33333 13.666C9.06812 13.666 8.81376 13.7714 8.62623 13.9589C8.43869 14.1464 8.33333 14.4008 8.33333 14.666C8.33333 14.9312 8.43869 15.1856 8.62623 15.3731C8.81376 15.5607 9.06812 15.666 9.33333 15.666H10C10.2652 15.666 10.5196 15.5607 10.7071 15.3731C10.8946 15.1856 11 14.9312 11 14.666C11 14.4008 10.8946 14.1464 10.7071 13.9589C10.5196 13.7714 10.2652 13.666 10 13.666H9.33333ZM14 13.666C13.7348 13.666 13.4804 13.7714 13.2929 13.9589C13.1054 14.1464 13 14.4008 13 14.666C13 14.9312 13.1054 15.1856 13.2929 15.3731C13.4804 15.5607 13.7348 15.666 14 15.666H22.6667C22.9319 15.666 23.1862 15.5607 23.3738 15.3731C23.5613 15.1856 23.6667 14.9312 23.6667 14.666C23.6667 14.4008 23.5613 14.1464 23.3738 13.9589C23.1862 13.7714 22.9319 13.666 22.6667 13.666H14ZM9.33333 18.3327C9.06812 18.3327 8.81376 18.438 8.62623 18.6256C8.43869 18.8131 8.33333 19.0675 8.33333 19.3327C8.33333 19.5979 8.43869 19.8523 8.62623 20.0398C8.81376 20.2273 9.06812 20.3327 9.33333 20.3327H10C10.2652 20.3327 10.5196 20.2273 10.7071 20.0398C10.8946 19.8523 11 19.5979 11 19.3327C11 19.0675 10.8946 18.8131 10.7071 18.6256C10.5196 18.438 10.2652 18.3327 10 18.3327H9.33333ZM14 18.3327C13.7348 18.3327 13.4804 18.438 13.2929 18.6256C13.1054 18.8131 13 19.0675 13 19.3327C13 19.5979 13.1054 19.8523 13.2929 20.0398C13.4804 20.2273 13.7348 20.3327 14 20.3327H22.6667C22.9319 20.3327 23.1862 20.2273 23.3738 20.0398C23.5613 19.8523 23.6667 19.5979 23.6667 19.3327C23.6667 19.0675 23.5613 18.8131 23.3738 18.6256C23.1862 18.438 22.9319 18.3327 22.6667 18.3327H14Z" fill="black" />
                                            <g opacity="0.3">
                                                <path d="M13.333 5.58941C13.3923 5.59168 13.4698 5.59395 13.5655 5.59622C13.6613 5.59849 13.757 5.59963 13.8527 5.59963C13.9622 5.59963 14.0682 5.59849 14.1707 5.59622C14.2733 5.59395 14.3463 5.59282 14.3896 5.59282C14.6722 5.59282 14.8831 5.64277 15.0222 5.74267C15.1635 5.84257 15.2342 5.97085 15.2342 6.12751C15.2342 6.20698 15.2102 6.28758 15.1624 6.36932C15.1145 6.45106 15.0404 6.52371 14.9401 6.58728C14.8398 6.65086 14.7099 6.6974 14.5503 6.72692V6.73373C14.7646 6.74962 14.9344 6.78822 15.0598 6.84952C15.1851 6.91083 15.2752 6.98462 15.3299 7.07089C15.3846 7.15717 15.412 7.24686 15.412 7.33994C15.412 7.48298 15.3744 7.60332 15.2991 7.70095C15.2239 7.79858 15.1156 7.8735 14.9743 7.92573C14.833 7.97568 14.6643 8.00065 14.4682 8.00065C14.4135 8.00065 14.3349 7.99952 14.2323 7.99725C14.1297 7.9927 14.0055 7.99043 13.8596 7.99043C13.7593 7.99043 13.6613 7.99157 13.5655 7.99384C13.4698 7.99384 13.3923 7.99611 13.333 8.00065V7.93254C13.406 7.928 13.4607 7.91891 13.4971 7.90529C13.5336 7.89167 13.5575 7.86442 13.5689 7.82355C13.5826 7.78269 13.5895 7.72138 13.5895 7.63965V5.95042C13.5895 5.86641 13.5826 5.80511 13.5689 5.76651C13.5575 5.72564 13.5325 5.69839 13.4937 5.68477C13.4572 5.66888 13.4037 5.6598 13.333 5.65753V5.58941ZM14.3451 5.65753C14.2562 5.65753 14.1981 5.67683 14.1707 5.71542C14.1457 5.75402 14.1331 5.83235 14.1331 5.95042V7.63965C14.1331 7.71911 14.1388 7.77928 14.1502 7.82015C14.1639 7.86102 14.1867 7.88826 14.2186 7.90189C14.2528 7.91551 14.303 7.92232 14.3691 7.92232C14.5332 7.92232 14.6529 7.87123 14.7281 7.76906C14.8056 7.66462 14.8444 7.51704 14.8444 7.32632C14.8444 7.1515 14.7999 7.0164 14.711 6.92104C14.6244 6.82568 14.4796 6.778 14.2767 6.778H13.9861C13.9861 6.778 13.9861 6.76892 13.9861 6.75076C13.9861 6.73032 13.9861 6.72011 13.9861 6.72011H14.2802C14.3873 6.72011 14.4694 6.69513 14.5264 6.64518C14.5833 6.59296 14.6232 6.52485 14.646 6.44084C14.6688 6.35456 14.6802 6.26261 14.6802 6.16498C14.6802 5.99696 14.654 5.87095 14.6016 5.78694C14.5492 5.70067 14.4637 5.65753 14.3451 5.65753Z" fill="white" />
                                                <path d="M16.034 5.36123C16.1298 5.36123 16.205 5.38507 16.2597 5.43275C16.3167 5.47816 16.3452 5.54173 16.3452 5.62347C16.3452 5.70521 16.3167 5.76991 16.2597 5.81759C16.205 5.863 16.1298 5.88571 16.034 5.88571C15.9383 5.88571 15.8619 5.863 15.8049 5.81759C15.7502 5.76991 15.7229 5.70521 15.7229 5.62347C15.7229 5.54173 15.7502 5.47816 15.8049 5.43275C15.8619 5.38507 15.9383 5.36123 16.034 5.36123ZM16.3007 6.20244V7.68392C16.3007 7.77928 16.3167 7.84399 16.3486 7.87805C16.3828 7.9121 16.4398 7.92913 16.5196 7.92913V8.00065C16.4785 7.99838 16.4147 7.99611 16.3281 7.99384C16.2415 7.9893 16.1537 7.98703 16.0648 7.98703C15.9759 7.98703 15.8858 7.9893 15.7947 7.99384C15.7035 7.99611 15.6351 7.99838 15.5895 8.00065V7.92913C15.6693 7.92913 15.7251 7.9121 15.757 7.87805C15.7912 7.84399 15.8083 7.77928 15.8083 7.68392V6.61112C15.8083 6.50895 15.7924 6.43403 15.7605 6.38635C15.7308 6.3364 15.6738 6.31142 15.5895 6.31142V6.2399C15.6624 6.24671 15.7331 6.25012 15.8015 6.25012C15.8972 6.25012 15.9861 6.24671 16.0682 6.2399C16.1526 6.23082 16.2301 6.21833 16.3007 6.20244Z" fill="white" />
                                                <path d="M17.3656 5.33398V7.68392C17.3656 7.77928 17.3816 7.84399 17.4135 7.87805C17.4477 7.9121 17.5047 7.92913 17.5844 7.92913V8.00065C17.5411 7.99838 17.4762 7.99611 17.3895 7.99384C17.3029 7.9893 17.2152 7.98703 17.1263 7.98703C17.0373 7.98703 16.9473 7.9893 16.8561 7.99384C16.7672 7.99611 16.7 7.99838 16.6544 8.00065V7.92913C16.7342 7.92913 16.79 7.9121 16.8219 7.87805C16.8561 7.84399 16.8732 7.77928 16.8732 7.68392V5.74267C16.8732 5.6405 16.8573 5.56557 16.8254 5.51789C16.7957 5.46794 16.7387 5.44297 16.6544 5.44297V5.37145C16.7273 5.37826 16.798 5.38166 16.8664 5.38166C16.9598 5.38166 17.0487 5.37826 17.1331 5.37145C17.2174 5.36237 17.2949 5.34988 17.3656 5.33398Z" fill="white" />
                                                <path d="M18.4475 5.33398V7.68392C18.4475 7.77928 18.4635 7.84399 18.4954 7.87805C18.5296 7.9121 18.5866 7.92913 18.6663 7.92913V8.00065C18.623 7.99838 18.5581 7.99611 18.4714 7.99384C18.3848 7.9893 18.2971 7.98703 18.2082 7.98703C18.1192 7.98703 18.0292 7.9893 17.938 7.99384C17.8491 7.99611 17.7819 7.99838 17.7363 8.00065V7.92913C17.8161 7.92913 17.8719 7.9121 17.9038 7.87805C17.938 7.84399 17.9551 7.77928 17.9551 7.68392V5.74267C17.9551 5.6405 17.9392 5.56557 17.9072 5.51789C17.8776 5.46794 17.8206 5.44297 17.7363 5.44297V5.37145C17.8092 5.37826 17.8799 5.38166 17.9483 5.38166C18.0417 5.38166 18.1306 5.37826 18.215 5.37145C18.2993 5.36237 18.3768 5.34988 18.4475 5.33398Z" fill="white" />
                                            </g>
                                        </svg>
                                    </span>
                                </div>
                                <div class="fund_raisers_grid_item_prograssbar_wrapper  mt-2">
                                      <?php 
                                            $Q_pay="SELECT SUM(`donated_amount`) as `total_donation` FROM `donations` WHERE `fundraiser_id`='".$row['id']."'";
                                            $pay_run=mysqli_query($conn,$Q_pay);
                                           $row_pay=mysqli_fetch_assoc($pay_run);
                                                 $row_pay['total_donation'];
                                                $prograss=0;
                                          $remaining=$rows['target_amount'];
                                                if($row_pay['total_donation']>=$row['target_amount']){
                                                    $prograss=100;
                                                }else{
                                                  $remaining = ($row['target_amount']-$row_pay['total_donation']);
                                                  $prograss = floor((($row_pay['total_donation']/$row['target_amount'])*100));
                                                }
                                            
                                            
                                            ?>
                                    
                                    <div class="progress fund_raisers_grid_item_prograssbar_outer">
                                        <div class="progress-bar fund_raisers_grid_item_prograssbar_inner " role="progressbar" style="width: <?php echo $prograss; ?>%" aria-valuenow="<?php echo $prograss; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-6">
                                            <span class="fund_raisers_grid_item_goal">Goal: $<?php echo number_format($row['target_amount']); ?></span>
                                        </div>
                                        <div class="col-6 text-end">
                                              <?php if($prograss==100){
                                                 ?>
                                                 <span class="fund_raisers_grid_item_remaining">Completed</span>
                                                 
                                                 <?php
                                                 }else{
                                                 ?>
                                                 <span class="fund_raisers_grid_item_remaining">Remaining: $<?php echo number_format($remaining); ?></span>
                                                 <?php
                                                 } ?>
                                        </div>
                                    </div>
                                </div>
                                <ul class="fund_raisers_grid_item_tags_wrapper">
                                    <!--<li>-->
                                    <!--    <svg width="13" height="15" viewBox="0 0 13 15" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                                    <!--        <path d="M3.80014 1.24979L2.39183 5.29989C1.93188 6.62222 1.76367 8.02846 1.89877 9.42197C2.03387 10.8155 2.46906 12.1632 3.17446 13.3726L3.52137 13.9673L2.33195 14.6611L1.98503 14.0664C1.17943 12.6852 0.682433 11.146 0.528206 9.55457C0.373978 7.9631 0.566175 6.35711 1.09159 4.84698L2.4999 0.796875L3.80014 1.24979ZM9.61924 1.24979L11.0282 5.29989C11.4881 6.62227 11.6562 8.02853 11.521 9.42204C11.3857 10.8155 10.9504 12.1633 10.2449 13.3726L9.89801 13.9673L11.0874 14.6611L11.4343 14.0664C12.2401 12.6853 12.7372 11.1461 12.8915 9.55465C13.0459 7.96318 12.8538 6.35716 12.3285 4.84698L10.9195 0.796875L9.61924 1.24979ZM7.39801 14.0636V10.5628L9.60547 8.35537L8.63218 7.38207L6.70969 9.30456L4.7872 7.38207L3.81391 8.35537L6.02137 10.5628V14.0636H7.39801Z" fill="white" />-->
                                    <!--        <path fill-rule="evenodd" clip-rule="evenodd" d="M6.45748 1.67383C5.32174 1.67383 4.73942 3.03533 5.5248 3.8565L5.99561 4.34866L4.61621 5.79138L5.36235 6.50518L6.71009 5.0948L8.05783 6.5038L8.80398 5.7907L7.42457 4.34797L7.89539 3.85582C8.68008 3.03465 8.09913 1.67383 6.96271 1.67383H6.45748ZM7.14924 3.14271L6.71009 3.60182L6.27094 3.14271C6.23608 3.10621 6.21268 3.06028 6.20365 3.01062C6.19462 2.96096 6.20035 2.90974 6.22012 2.8633C6.2399 2.81686 6.27286 2.77723 6.31493 2.74933C6.35699 2.72143 6.40631 2.70647 6.45679 2.70631H6.96271C7.18986 2.70631 7.30687 2.97889 7.14924 3.14271Z" fill="white" />-->
                                    <!--    </svg>-->
                                    <!--    <span>Cancer</span>-->
                                    <!--</li>-->
                                    <!--<li>-->
                                    <!--    <svg width="15" height="10" viewBox="0 0 15 10" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                                    <!--        <path fill-rule="evenodd" clip-rule="evenodd" d="M3.17285 7.62296V8.99961C3.17285 9.18216 3.24537 9.35724 3.37446 9.48633C3.50354 9.61541 3.67862 9.68793 3.86118 9.68793H14.186C14.3686 9.68793 14.5437 9.61541 14.6728 9.48633C14.8018 9.35724 14.8744 9.18216 14.8744 8.99961V3.49301C14.8744 3.31046 14.8018 3.13538 14.6728 3.00629C14.5437 2.87721 14.3686 2.80469 14.186 2.80469H13.3291V4.06742C13.4235 4.20798 13.5511 4.32316 13.7005 4.4028C13.85 4.48245 14.0167 4.52411 14.186 4.52412V7.96712C13.9132 7.96867 13.6521 8.07813 13.4597 8.27159C13.2674 8.46505 13.1594 8.72678 13.1594 8.99961H4.89194C4.8885 8.72828 4.7784 8.46922 4.58544 8.27845C4.39248 8.08768 4.13218 7.98054 3.86083 7.9802V7.62296H3.17285Z" fill="white" />-->
                                    <!--        <path d="M8.16638 3.49188C8.16638 3.85699 8.02134 4.20715 7.76317 4.46532C7.505 4.72349 7.15484 4.86853 6.78973 4.86853C6.42462 4.86853 6.07447 4.72349 5.8163 4.46532C5.55813 4.20715 5.41309 3.85699 5.41309 3.49188C5.41309 3.12677 5.55813 2.77662 5.8163 2.51845C6.07447 2.26027 6.42462 2.11523 6.78973 2.11523C7.15484 2.11523 7.505 2.26027 7.76317 2.51845C8.02134 2.77662 8.16638 3.12677 8.16638 3.49188Z" fill="white" />-->
                                    <!--        <path fill-rule="evenodd" clip-rule="evenodd" d="M1.62778 0.0507812C1.44522 0.0507812 1.27014 0.123301 1.14106 0.252387C1.01197 0.381473 0.939453 0.556551 0.939453 0.739106V6.2457C0.939453 6.42826 1.01197 6.60333 1.14106 6.73242C1.27014 6.8615 1.44522 6.93402 1.62778 6.93402H11.9526C12.1352 6.93402 12.3103 6.8615 12.4394 6.73242C12.5684 6.60333 12.641 6.42826 12.641 6.2457V0.739106C12.641 0.556551 12.5684 0.381473 12.4394 0.252387C12.3103 0.123301 12.1352 0.0507812 11.9526 0.0507812H1.62778ZM2.65958 0.739106H10.9205C10.9209 1.01264 11.0298 1.27485 11.2233 1.46817C11.4168 1.66149 11.6791 1.77012 11.9526 1.77022V5.21321C11.6798 5.21476 11.4187 5.32422 11.2263 5.51768C11.034 5.71114 10.926 5.97288 10.926 6.2457H2.65889C2.65545 5.97438 2.54534 5.71532 2.35238 5.52454C2.15942 5.33377 1.89912 5.22663 1.62778 5.22629V1.77159C1.90149 1.77141 2.16393 1.66255 2.35741 1.46894C2.55089 1.27533 2.65958 1.01282 2.65958 0.739106Z" fill="white" />-->
                                    <!--    </svg>-->
                                    <!--    <span>Utilities</span>-->
                                    <!--</li>-->
                                    <!--<li>-->
                                    <!--    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                                    <!--        <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7019 5.80408C10.7019 6.5343 10.4118 7.23461 9.89548 7.75095C9.37914 8.2673 8.67883 8.55737 7.94861 8.55737C7.21839 8.55737 6.51808 8.2673 6.00173 7.75095C5.48539 7.23461 5.19531 6.5343 5.19531 5.80408C5.19531 5.07386 5.48539 4.37355 6.00173 3.8572C6.51808 3.34086 7.21839 3.05078 7.94861 3.05078C8.67883 3.05078 9.37914 3.34086 9.89548 3.8572C10.4118 4.37355 10.7019 5.07386 10.7019 5.80408ZM9.32526 5.80408C9.32526 6.16919 9.18022 6.51934 8.92205 6.77752C8.66387 7.03569 8.31372 7.18073 7.94861 7.18073C7.5835 7.18073 7.23334 7.03569 6.97517 6.77752C6.717 6.51934 6.57196 6.16919 6.57196 5.80408C6.57196 5.43897 6.717 5.08881 6.97517 4.83064C7.23334 4.57247 7.5835 4.42743 7.94861 4.42743C8.31372 4.42743 8.66387 4.57247 8.92205 4.83064C9.18022 5.08881 9.32526 5.43897 9.32526 5.80408Z" fill="white" />-->
                                    <!--        <path fill-rule="evenodd" clip-rule="evenodd" d="M7.94852 0.296875C3.76695 0.296875 0.376953 3.68687 0.376953 7.86844C0.376953 12.05 3.76695 15.44 7.94852 15.44C12.1301 15.44 15.5201 12.05 15.5201 7.86844C15.5201 3.68687 12.1301 0.296875 7.94852 0.296875ZM1.7536 7.86844C1.7536 9.30704 2.24438 10.6314 3.06692 11.6831C3.64473 10.9247 4.38999 10.31 5.24453 9.88711C6.09908 9.4642 7.03979 9.24447 7.99326 9.24509C8.93446 9.24399 9.86348 9.45785 10.7095 9.87035C11.5555 10.2828 12.2961 10.8831 12.8749 11.6253C13.4713 10.8431 13.8728 9.93012 14.0463 8.96191C14.2198 7.99369 14.1603 6.99808 13.8726 6.05745C13.5849 5.11682 13.0774 4.25821 12.392 3.55267C11.7066 2.84713 10.8631 2.31495 9.93116 2.00014C8.99926 1.68533 8.00579 1.59696 7.03295 1.74234C6.06012 1.88771 5.13588 2.26265 4.33672 2.83614C3.53756 3.40963 2.88645 4.16517 2.43727 5.04025C1.98808 5.91534 1.75373 6.8848 1.7536 7.86844ZM7.94852 14.0634C6.52638 14.0657 5.14714 13.5764 4.04434 12.6785C4.48818 12.0429 5.07903 11.5239 5.76658 11.1658C6.45414 10.8077 7.21804 10.6211 7.99326 10.6217C8.7588 10.6211 9.51345 10.8031 10.1945 11.1527C10.8756 11.5022 11.4634 12.0093 11.9091 12.6316C10.7978 13.5588 9.39582 14.0656 7.94852 14.0634Z" fill="white" />-->
                                    <!--    </svg>-->
                                    <!--    <span>Job</span>-->
                                    <!--</li>-->
                                    <li class="mb-2">
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M7.92446 2.10156H9.98943V6.23151H13.7752V8.29648H9.98943V15.868H7.92446V8.29648H4.13867V6.23151H7.92446V2.10156Z" fill="white" />
                                        </svg>
                                        <span><?php echo $row['religion'] ?></span>
                                    </li>
                                    <li class="mb-2">
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1133_823)">
                                                <path d="M8.82239 1.82617L0.5625 5.68079L2.76514 6.67198V8.54422C2.10435 8.76448 1.66382 9.42527 1.66382 10.0861C1.66382 10.7469 2.10435 11.4076 2.76514 11.6279V11.738L1.77395 14.0508C1.44356 15.042 1.66382 16.1433 3.3158 16.1433C4.96778 16.1433 5.18804 15.042 4.85764 14.0508L3.86646 11.738C4.52725 11.4076 4.96778 10.857 4.96778 10.0861C4.96778 9.31514 4.52725 8.76448 3.86646 8.54422V7.22264L8.82239 9.53541L17.0823 5.68079L8.82239 1.82617ZM13.6682 8.98475L8.71226 11.1874L6.0691 9.97593V10.0861C6.0691 10.857 5.7387 11.5178 5.18804 12.0684L5.84883 13.6103V13.7204C5.95896 14.1609 6.0691 14.6015 5.95896 15.042C6.72989 15.3724 7.61094 15.5927 8.71226 15.5927C12.3466 15.5927 13.6682 13.39 13.6682 12.2887V8.98475Z" fill="white" />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1133_823">
                                                    <rect width="16.5198" height="16.5198" fill="white" transform="translate(0.5625 0.724609)" />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                        <span><?php echo $row['university']; ?></span>
                                    </li>
                                    <li class="mb-2">
                                        <svg width="17" height="18" viewBox="0 0 17 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M14.5818 12.2294C14.581 12.2624 14.5777 12.2953 14.5722 12.3278C14.5867 12.4025 14.5845 12.4795 14.5658 12.5533C14.547 12.6271 14.5122 12.6958 14.4638 12.7546C14.4154 12.8133 14.3546 12.8606 14.2857 12.8931C14.2169 12.9256 14.1417 12.9424 14.0656 12.9425H4.42902C4.31603 12.9425 4.20415 12.9647 4.09976 13.008C3.99537 13.0512 3.90052 13.1146 3.82063 13.1945C3.74073 13.2744 3.67735 13.3692 3.63411 13.4736C3.59087 13.578 3.56862 13.6899 3.56862 13.8029C3.56862 13.9159 3.59087 14.0277 3.63411 14.1321C3.67735 14.2365 3.74073 14.3314 3.82063 14.4113C3.90052 14.4912 3.99537 14.5545 4.09976 14.5978C4.20415 14.641 4.31603 14.6633 4.42902 14.6633H14.0656C14.2025 14.6633 14.3338 14.7177 14.4306 14.8145C14.5274 14.9113 14.5818 15.0426 14.5818 15.1795C14.5818 15.3164 14.5274 15.4477 14.4306 15.5446C14.3338 15.6414 14.2025 15.6958 14.0656 15.6958H4.42902C3.927 15.6958 3.44553 15.4963 3.09055 15.1413C2.73556 14.7864 2.53613 14.3049 2.53613 13.8029V4.16633C2.53613 3.6643 2.73556 3.18284 3.09055 2.82785C3.44553 2.47287 3.927 2.27344 4.42902 2.27344H13.6526C14.1661 2.27344 14.5818 2.68919 14.5818 3.20268V12.2294ZM6.494 5.02674C6.35708 5.02674 6.22577 5.08112 6.12896 5.17794C6.03214 5.27475 5.97775 5.40606 5.97775 5.54298C5.97775 5.67989 6.03214 5.8112 6.12896 5.90802C6.22577 6.00483 6.35708 6.05922 6.494 6.05922H10.6239C10.7609 6.05922 10.8922 6.00483 10.989 5.90802C11.0858 5.8112 11.1402 5.67989 11.1402 5.54298C11.1402 5.40606 11.0858 5.27475 10.989 5.17794C10.8922 5.08112 10.7609 5.02674 10.6239 5.02674H6.494Z" fill="white" />
                                        </svg>
                                        <span><?php echo $row['interest']; ?></span>
                                    </li>
                                </ul>
                                <div class="fund_raisers_grid_item_donate_btn_wrapper">
                                    <a href="Fundraisers-Profile-Page.php?id=<?php echo $row['id']; ?>" class="fund_raisers_grid_item_donate_btn">Donate</a>
                                </div>

                            </div>
                        </div>
                    </div>
                                <?php
                            }
                        }else{
                            ?>
                            <div class="col-12">
                                <h3 class="text-center">No Record Matched</h3>
                            </div>
                            <?php
                        }
                       
                    } else {
                        // If the query failed, print an error message
                        
                    }
}
*/



if (isset($_POST['type']) && $_POST['type'] == 'ajax_fundraiser_search') {

    // Expecting: $_POST['filters'] as an array
    $filters = isset($_POST['filters']) && is_array($_POST['filters']) ? $_POST['filters'] : [];

    // Normalize + escape
    $state       = isset($filters['state'])       ? mysqli_real_escape_string($conn, trim($filters['state']))       : '';
    $bill_type   = isset($filters['bill_type'])   ? mysqli_real_escape_string($conn, trim($filters['bill_type']))   : '';
    $religion    = isset($filters['religion'])    ? mysqli_real_escape_string($conn, trim($filters['religion']))    : '';
    $university  = isset($filters['university'])  ? mysqli_real_escape_string($conn, trim($filters['university']))  : '';
    $interest    = isset($filters['interest'])    ? mysqli_real_escape_string($conn, trim($filters['interest']))    : '';
    $medical     = isset($filters['medical'])     ? trim($filters['medical'])                                       : '';
    $demographic = isset($filters['Demographic']) ? mysqli_real_escape_string($conn, trim($filters['Demographic'])) : '';

    /**
     * 1) Medical LIKE block for scoring
     */
    $medicalMatchSql = '0'; // default: never true
    if ($medical !== '') {
        $medicalArray = array_filter(array_map('trim', explode(',', $medical)));
        $medicalConds = [];
        foreach ($medicalArray as $val) {
            $v = mysqli_real_escape_string($conn, $val);
            $medicalConds[] = "fra.what_best_desc LIKE '%{$v}%'";
        }
        if (!empty($medicalConds)) {
            $medicalMatchSql = '(' . implode(' OR ', $medicalConds) . ')';
        }
    }

    /**
     * 2) Match score: how many filters this row matches
     */
    $scoreParts = [];

    if ($state !== '') {
        $scoreParts[] = "CASE WHEN fra.state = '{$state}' THEN 1 ELSE 0 END";
    }

    if ($bill_type !== '') {
        $scoreParts[] = "CASE WHEN fra.what_best_desc_type = '{$bill_type}' THEN 1 ELSE 0 END";
    }

    if ($religion !== '') {
        $scoreParts[] = "CASE WHEN fra.religion = '{$religion}' THEN 1 ELSE 0 END";
    }

    if ($university !== '') {
        $scoreParts[] = "CASE WHEN fra.university = '{$university}' THEN 1 ELSE 0 END";
    }

    if ($interest !== '') {
        $scoreParts[] = "CASE WHEN fra.interest = '{$interest}' THEN 1 ELSE 0 END";
    }

    if ($medical !== '' && $medicalMatchSql !== '0') {
        $scoreParts[] = "CASE WHEN {$medicalMatchSql} THEN 1 ELSE 0 END";
    }

    if ($demographic !== '') {
        $scoreParts[] = "CASE WHEN fra.Demographic = '{$demographic}' THEN 1 ELSE 0 END";
    }

    $hasFilters    = !empty($scoreParts);
    $matchScoreSql = $hasFilters ? implode(' + ', $scoreParts) : '0';

    /**
     * 3) Religion priority
     *    Catholic first, then Christian (parent), then others
     *    Make sure 'Christian' / 'Christianity' matches your DB.
     */
    $subToMainMap = [
        'Catholic' => 'Christian', // change to exact DB value if needed
    ];

    $religionParent = '';
    if ($religion !== '' && isset($subToMainMap[$religion])) {
        $religionParent = mysqli_real_escape_string($conn, $subToMainMap[$religion]);
    }

    if ($religion !== '') {
        if ($religionParent !== '') {
            $religionPrioritySql = "
                CASE
                    WHEN fra.religion = '{$religion}' THEN 0
                    WHEN fra.religion = '{$religionParent}' THEN 1
                    ELSE 2
                END
            ";
        } else {
            $religionPrioritySql = "
                CASE
                    WHEN fra.religion = '{$religion}' THEN 0
                    ELSE 1
                END
            ";
        }
    } else {
        $religionPrioritySql = "0";
    }

    /**
     * 4) Final query:
     *    - status = 2 only
     *    - If any filter is selected => only show match_count > 0
     *    - Order:
     *        1) match_count DESC
     *        2) religion_priority ASC
     *        3) id DESC
     */
    $Q = "
        SELECT
            fra.*,
            ({$matchScoreSql}) AS match_count,
            ({$religionPrioritySql}) AS religion_priority
        FROM fund_raise_applications AS fra
        WHERE fra.status = '2'
    ";

    if ($hasFilters) {
        // hide no-match rows if at least one filter is selected
        $Q .= " HAVING match_count > 0";
    }

    $Q .= "
        ORDER BY
            match_count DESC,
            religion_priority ASC,
            fra.id DESC
    ";

    // Debug if needed:
    // echo '<pre>'.$Q.'</pre>'; exit;

    $re = mysqli_query($conn, $Q);

    if ($re) {
        if (mysqli_num_rows($re) > 0) {

            while ($row = mysqli_fetch_assoc($re)) {
                ?>
                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 mt-4">
                    <div class="fund_raisers_grid_item">
                        <h4 class="fund_raisers_grid_item_heading">
                            <?php
                            $SQsL = "SELECT * FROM donee_information WHERE application_id='" . $row['id'] . "'";
                            $ress = mysqli_query($conn, $SQsL);
                            $rowsn = mysqli_fetch_assoc($ress);
                            echo htmlspecialchars($rowsn['fname']);
                            ?>
                        </h4>

                        <div class="grid_image_wrapper">
                            <a href="Fundraisers-Profile-Page.php?id=<?php echo $row['id']; ?>">
                                <?php if (!empty($row['cover_photo'])) { ?>
                                    <img src="<?php echo $row['cover_photo']; ?>" alt="" srcset="<?php echo $row['cover_photo']; ?>">
                                <?php } else { ?>
                                    <img src="./assets/images/dummy_girl.png" alt="" srcset="./assets/images/dummy_girl.png">
                                <?php } ?>
                            </a>
                            <div class="location_bedge">
                                <i class="fa-solid fa-location-dot"></i>
                                <?php echo htmlspecialchars($row['state']); ?>
                            </div>
                            <!-- verified_tag SVG as in your original -->
                            <svg width="51" height="40" viewBox="0 0 51 40" fill="none" xmlns="http://www.w3.org/2000/svg" class="verified_tag">
                                <path d="M17.6182 40L13.2136 33.9048L4.86818 32.381L5.67955 25.3333L0 20L5.67955 14.6667L4.86818 7.61905L13.2136 6.09524L17.6182 0L25.5 2.7619L33.3818 0L37.7864 6.09524L46.1318 7.61905L45.3204 14.6667L51 20L45.3204 25.3333L46.1318 32.381L37.7864 33.9048L33.3818 40L25.5 37.2381L17.6182 40ZM23.0659 26.7619L36.1636 16L32.9182 13.2381L23.0659 21.3333L18.0818 17.3333L14.8364 20L23.0659 26.7619Z" fill="#FFCC4A" />
                            </svg>
                        </div>

                        <div class="fund_raisers_grid_item_details_wrapper">
                            <a style="text-decoration:none;" href="Fundraisers-Profile-Page.php?id=<?php echo $row['id']; ?>">
                                <h1 class="fund_raisers_grid_item_title">
                                    <?php echo htmlspecialchars($row['fundraiser_title']); ?>
                                </h1>
                            </a>

                            <div class="fund_raisers_grid_item_medical_icons_wrapper mt-2">
                                <span class="fund_raisers_grid_item_medical_icons_title">
                                    <?php echo htmlspecialchars($row['what_best_desc_type']); ?>:
                                </span>
                                <span class="fund_raisers_grid_item_medical_icon">
                                    <!-- keep your SVG -->
                                </span>
                                <span class="fund_raisers_grid_item_medical_icon">
                                    <!-- keep your SVG -->
                                </span>
                            </div>

                            <div class="fund_raisers_grid_item_prograssbar_wrapper mt-2">
                                <?php
                                $Q_pay   = "SELECT SUM(`donated_amount`) AS total_donation FROM `donations` WHERE `fundraiser_id`='" . $row['id'] . "'";
                                $pay_run = mysqli_query($conn, $Q_pay);
                                $row_pay = mysqli_fetch_assoc($pay_run);

                                $totalDonation = isset($row_pay['total_donation']) && $row_pay['total_donation'] !== null
                                    ? (float)$row_pay['total_donation']
                                    : 0;

                                $target    = (float)$row['target_amount'];
                                $prograss  = 0;
                                $remaining = $target;

                                if ($target > 0) {
                                    if ($totalDonation >= $target) {
                                        $prograss  = 100;
                                        $remaining = 0;
                                    } else {
                                        $remaining = $target - $totalDonation;
                                        $prograss  = floor(($totalDonation / $target) * 100);
                                    }
                                }
                                ?>
                                <div class="progress fund_raisers_grid_item_prograssbar_outer">
                                    <div class="progress-bar fund_raisers_grid_item_prograssbar_inner"
                                         role="progressbar"
                                         style="width: <?php echo $prograss; ?>%"
                                         aria-valuenow="<?php echo $prograss; ?>"
                                         aria-valuemin="0"
                                         aria-valuemax="100"></div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-6">
                                        <span class="fund_raisers_grid_item_goal">
                                            Goal: $<?php echo number_format($target); ?>
                                        </span>
                                    </div>
                                    <div class="col-6 text-end">
                                        <?php if ($prograss == 100) { ?>
                                            <span class="fund_raisers_grid_item_remaining">Completed</span>
                                        <?php } else { ?>
                                            <span class="fund_raisers_grid_item_remaining">
                                                Remaining: $<?php echo number_format($remaining); ?>
                                            </span>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>

                            <ul class="fund_raisers_grid_item_tags_wrapper">
                                <li class="mb-2">
                                    <!-- plus icon SVG -->
                                    <span><?php echo htmlspecialchars($row['religion']); ?></span>
                                </li>
                                <li class="mb-2">
                                    <!-- university icon SVG -->
                                    <span><?php echo htmlspecialchars($row['university']); ?></span>
                                </li>
                                <li class="mb-2">
                                    <!-- interest icon SVG -->
                                    <span><?php echo htmlspecialchars($row['interest']); ?></span>
                                </li>
                            </ul>

                            <div class="fund_raisers_grid_item_donate_btn_wrapper">
                                <a href="Fundraisers-Profile-Page.php?id=<?php echo $row['id']; ?>" class="fund_raisers_grid_item_donate_btn">
                                    Donate
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }

        } else {
            ?>
            <div class="col-12">
                <h3 class="text-center">No Record Matched</h3>
            </div>
            <?php
        }
    } else {
        // Uncomment for debugging:
        // echo "MySQL Error: " . mysqli_error($conn);
    }
}



if (isset($_POST['type']) && $_POST['type'] == 'assign_fund_raiser') {
 
 
    $Q = "UPDATE `fund_raise_applications` SET `status`='1',`specialist`='".$_POST['s_specialist']."' WHERE `id`='".$_POST['modal_id']."'";
    $user_id=$_SESSION['user']['id'];
    // Execute the query
    if (mysqli_query($conn, $Q)) {
        $fundraiser_id=$_POST['modal_id'];
        $Qr="SELECT * FROM Users where id='".$_POST['s_specialist']."'";
        $rer=mysqli_query($conn,$Qr);
        $rowsr=mysqli_fetch_assoc($rer);
        $s_specialist = $rowsr['fname']." ".$rowsr['lname']." (ID: ".$rowsr['id'].")";
        $message=" Assigned Fundraiser to : $s_specialist!";
        $status=1;
       $sql = "INSERT INTO `f_timeline` (`fundraiser_id`, `message`, `status` , `user_id`) 
                VALUES ($fundraiser_id, '$message', $status,$user_id)";
        
        mysqli_query($conn, $sql);
        echo 1; // Success
    } else {
        echo mysqli_error($conn);
    }
}

if (isset($_POST['type']) && $_POST['type'] == 'update_status_rejected') {

    $fundraiser_id = (int)$_POST['fundraiser_id'];
    $reason        = trim((string)($_POST['reason_selection'] ?? 'Rejected'));

    // Fetch fundraiser
    $QQQQ = $conn->prepare("SELECT id, user_id, fundraiser_title as title, specialist FROM fund_raise_applications WHERE id = ?");
    $QQQQ->bind_param('i', $fundraiser_id);
    $QQQQ->execute();
    $re = $QQQQ->get_result();
    $fundraiser = $re->fetch_assoc();
    if (!$fundraiser) { echo 0; exit; }

    // Specialist
    $specialist_id = (int)$fundraiser['specialist'];
    $Qr  = $conn->prepare("SELECT id, fname, lname FROM Users WHERE id = ?");
    $Qr->bind_param('i', $specialist_id);
    $Qr->execute();
    $specialist_result = $Qr->get_result();
    $spec = $specialist_result->fetch_assoc();
    $s_specialist = $spec ? ($spec['fname'].' '.$spec['lname'].' (ID: '.$spec['id'].')') : ('Specialist (ID: '.$specialist_id.')');

    $status  = 3; // Rejected
    $message = $reason;

    // Timeline
    $SQL = $conn->prepare("INSERT INTO `f_timeline` (`fundraiser_id`, `message`, `status`, `user_id`) VALUES (?, ?, ?, ?)");
    $SQL->bind_param('isii', $fundraiser_id, $message, $status, $specialist_id);
    $SQL->execute();

    // Fundraiser row
    $QQQ = $conn->prepare("UPDATE fund_raise_applications SET status = ?, reason = ? WHERE id = ?");
    $QQQ->bind_param('isi', $status, $message, $fundraiser_id);
    $QQQ->execute();

    // System thread post (non-blocking)
    try {
        $ownerId   = (int)$fundraiser['user_id'];
        $title     = trim((string)($fundraiser['title'] ?? ''));
        $safeTitle = $title !== '' ? $title : ('Fundraiser #'.$fundraiser_id);

        $text = "Your fundraiser \"{$safeTitle}\" has been **rejected** by {$s_specialist}. Reason: {$reason}";
        $meta = [
            'event'          => 'fundraiser_status',
            'status'         => 'rejected',
            'fundraiser_id'  => $fundraiser_id,
            'reason'         => $reason,
            'specialist_id'  => $specialist_id,
            'specialist_name'=> $s_specialist,
        ];

        inbox_system_post($conn, $ownerId, [
            'fundraiser_id' => $fundraiser_id,
            'text'          => $text,
            'meta'          => $meta,
        ]);
    } catch (Throwable $e) {
        error_log('inbox_system_post (rejected) failed: '.$e->getMessage());
    }

    echo 1;
}

if (isset($_POST['type']) && $_POST['type'] == 'update_status_info_needed') {

    $fundraiser_id = (int)$_POST['fundraiser_id'];
    $need          = trim((string)($_POST['reason_selection_requested_info'] ?? 'More information required'));

    // Fetch fundraiser
    $QQQQ = $conn->prepare("SELECT id, user_id, fundraiser_title as title, specialist FROM fund_raise_applications WHERE id = ?");
    $QQQQ->bind_param('i', $fundraiser_id);
    $QQQQ->execute();
    $re = $QQQQ->get_result();
    $fundraiser = $re->fetch_assoc();
    if (!$fundraiser) { echo 0; exit; }

    // Specialist
    $specialist_id = (int)$fundraiser['specialist'];
    $Qr  = $conn->prepare("SELECT id, fname, lname FROM Users WHERE id = ?");
    $Qr->bind_param('i', $specialist_id);
    $Qr->execute();
    $specialist_result = $Qr->get_result();
    $spec = $specialist_result->fetch_assoc();
    $s_specialist = $spec ? ($spec['fname'].' '.$spec['lname'].' (ID: '.$spec['id'].')') : ('Specialist (ID: '.$specialist_id.')');

    $status  = 3; // Using 3 here per your current logic
    $message = $need;

    // Timeline
    $SQL = $conn->prepare("INSERT INTO `f_timeline` (`fundraiser_id`, `message`, `status`, `user_id`) VALUES (?, ?, ?, ?)");
    $SQL->bind_param('isii', $fundraiser_id, $message, $status, $specialist_id);
    $SQL->execute();

    // Fundraiser row
    $QQQ = $conn->prepare("UPDATE fund_raise_applications SET status = ?, reason = ? WHERE id = ?");
    $QQQ->bind_param('isi', $status, $message, $fundraiser_id);
    $QQQ->execute();

    // System thread post (non-blocking)
    try {
        $ownerId   = (int)$fundraiser['user_id'];
        $title     = trim((string)($fundraiser['title'] ?? ''));
        $safeTitle = $title !== '' ? $title : ('Fundraiser #'.$fundraiser_id);

        $text = "Your fundraiser \"{$safeTitle}\" has an **information request** from {$s_specialist}: {$need}";
        $meta = [
            'event'          => 'fundraiser_status',
            'status'         => 'info_requested',
            'fundraiser_id'  => $fundraiser_id,
            'requested_info' => $need,
            'specialist_id'  => $specialist_id,
            'specialist_name'=> $s_specialist,
        ];

        inbox_system_post($conn, $ownerId, [
            'fundraiser_id' => $fundraiser_id,
            'text'          => $text,
            'meta'          => $meta,
        ]);
    } catch (Throwable $e) {
        error_log('inbox_system_post (info_needed) failed: '.$e->getMessage());
    }

    echo 1;
}


                
        //    if (isset($_POST['type']) && $_POST['type'] == 'update_status_rejected') {
        //         $fundraiser_id = $_POST['fundraiser_id'];
            
        //         // Fetch fundraiser info
        //         $QQQQ = $conn->prepare("SELECT * FROM fund_raise_applications WHERE id = ?");
        //         $QQQQ->bind_param('i', $fundraiser_id);
        //         $QQQQ->execute();
        //         $re = $QQQQ->get_result();
        //         $fundraiser = $re->fetch_assoc();
            
        //         // Get specialist info
        //         $specialist_id = $fundraiser['specialist'];
        //         $Qr = $conn->prepare("SELECT * FROM Users WHERE id = ?");
        //         $Qr->bind_param('i', $specialist_id);
        //         $Qr->execute();
        //         $specialist_result = $Qr->get_result();
        //         $rowsr = $specialist_result->fetch_assoc();
        //         $s_specialist = $rowsr['fname'] . " " . $rowsr['lname'] . " (ID: " . $rowsr['id'] . ")";
            
        //         $message = $_POST['reason_selection'];
        //         $status = 3;
            
        //         // Insert into timeline
        //         $SQL = $conn->prepare("INSERT INTO `f_timeline` (`fundraiser_id`, `message`, `status` , `user_id`) VALUES (?, ?, ?, ?)");
        //         $SQL->bind_param('isii', $fundraiser_id, $message, $status, $specialist_id);
        //         $SQL->execute();
            
        //         // Update fundraiser status and reason
        //         $QQQ = $conn->prepare("UPDATE fund_raise_applications SET status = ?, reason = ? WHERE id = ?");
        //         $QQQ->bind_param('isi', $status, $message, $fundraiser_id);
        //         $QQQ->execute();
                
        //         echo 1; // Success
        //     }
        //     if (isset($_POST['type']) && $_POST['type'] == 'update_status_info_needed') {
        //         $fundraiser_id = $_POST['fundraiser_id'];
            
        //         // Fetch fundraiser info
        //         $QQQQ = $conn->prepare("SELECT * FROM fund_raise_applications WHERE id = ?");
        //         $QQQQ->bind_param('i', $fundraiser_id);
        //         $QQQQ->execute();
        //         $re = $QQQQ->get_result();
        //         $fundraiser = $re->fetch_assoc();
            
        //         // Get specialist info
        //         $specialist_id = $fundraiser['specialist'];
        //         $Qr = $conn->prepare("SELECT * FROM Users WHERE id = ?");
        //         $Qr->bind_param('i', $specialist_id);
        //         $Qr->execute();
        //         $specialist_result = $Qr->get_result();
        //         $rowsr = $specialist_result->fetch_assoc();
        //         $s_specialist = $rowsr['fname'] . " " . $rowsr['lname'] . " (ID: " . $rowsr['id'] . ")";
            
        //         $message = $_POST['reason_selection_requested_info'];
        //         $status = 3;
            
        //         // Insert into timeline
        //         $SQL = $conn->prepare("INSERT INTO `f_timeline` (`fundraiser_id`, `message`, `status`, `user_id`) VALUES (?, ?, ?, ?)");
        //         $SQL->bind_param('isii', $fundraiser_id, $message, $status, $specialist_id);
        //         $SQL->execute();
            
        //         // Update fundraiser status and reason
        //         $QQQ = $conn->prepare("UPDATE fund_raise_applications SET status = ?, reason = ? WHERE id = ?");
        //         $QQQ->bind_param('isi', $status, $message, $fundraiser_id);
        //         $QQQ->execute();
            
        //         echo 1; // Success
        //     }
            

// if (isset($_POST['type']) && $_POST['type'] == 'update_status_info_General') {

//     // Optional: Show PHP errors while debugging
//     ini_set('display_errors', 1);
//     error_reporting(E_ALL);

//     $status = 1;
//     $fundraiser_id = intval($_POST['fundraiser_id']);

//     if ($_POST['select_status'] == 'Approved') {
//         $status = 2;
//                 $message = 'Moved to Approved Fundraisers';
//     }else{
//          if ($_POST['select_status'] == 'Completed Fundraisers') {
//              $status = 6;
//                  $message = 'Moved to Completed Fundraisers';
//          }else{
//                     $status = 3;  
//                         $message = 'Requested Info: '.$_POST['select_status'];
//          }
   
//     }

//     // Fetch fundraiser info
//     $QQQQ = $conn->prepare("SELECT * FROM fund_raise_applications WHERE id = ?");
//     $QQQQ->bind_param('i', $fundraiser_id);
//     $QQQQ->execute();
//     $re = $QQQQ->get_result();
//     $fundraiser = $re->fetch_assoc();

//     // Get specialist info
//     $specialist_id = intval($fundraiser['specialist']);
//     $Qr = $conn->prepare("SELECT * FROM Users WHERE id = ?");
//     $Qr->bind_param('i', $specialist_id);
//     $Qr->execute();
//     $specialist_result = $Qr->get_result();
//     $rowsr = $specialist_result->fetch_assoc();
//     $s_specialist = $rowsr['fname'] . " " . $rowsr['lname'] . " (ID: " . $rowsr['id'] . ")";


//     $date = date('Y-m-d');

//     // Insert into timeline
//     $SQL = $conn->prepare("INSERT INTO `f_timeline` (`fundraiser_id`, `message`, `status`, `user_id`) VALUES (?, ?, ?, ?)");
//     $SQL->bind_param('isii', $fundraiser_id, $message, $status, $specialist_id);
//     $SQL->execute();
//     $IsPaid=0;
//     // Update fundraiser status and reason
//     $QQQ = $conn->prepare("UPDATE fund_raise_applications SET status = ?, reason = ?, IsPaid = ?, createDate = ? WHERE id = ?");
//     $QQQ->bind_param('isisi', $status, $message,$IsPaid, $date, $fundraiser_id);
//     $QQQ->execute();

//     echo 1; // Success
// }

if (isset($_POST['type']) && $_POST['type'] == 'update_status_info_General') {

    $fundraiser_id = (int)$_POST['fundraiser_id'];
    $rawSelect     = trim((string)($_POST['select_status'] ?? ''));

    // Map UI -> status/message
    $status = 1; // default
    if ($rawSelect === 'Approved') {
        $status  = 2;
        $message = 'Moved to Approved Fundraisers';
        $statusKey = 'approved';
    } elseif ($rawSelect === 'Completed Fundraisers') {
        $status  = 6;
        $message = 'Moved to Completed Fundraisers';
        $statusKey = 'completed';
    } else {
        // Any other selection is treated as info request
        $status  = 3;
        $message = 'Requested Info: ' . $rawSelect;
        $statusKey = 'info_requested';
    }

    // Fetch fundraiser (owner, title, specialist)
    $QQQQ = $conn->prepare("SELECT id, user_id, fundraiser_title, specialist FROM fund_raise_applications WHERE id = ?");
    $QQQQ->bind_param('i', $fundraiser_id);
    $QQQQ->execute();
    $re = $QQQQ->get_result();
    $fundraiser = $re->fetch_assoc();
    if (!$fundraiser) { http_response_code(404); echo 0; exit; }

    $specialist_id = (int)$fundraiser['specialist'];
    $Qr = $conn->prepare("SELECT id, fname, lname FROM Users WHERE id = ?");
    $Qr->bind_param('i', $specialist_id);
    $Qr->execute();
    $specialist_result = $Qr->get_result();
    $spec = $specialist_result->fetch_assoc();
    $s_specialist = $spec ? ($spec['fname'].' '.$spec['lname'].' (ID: '.$spec['id'].')') : ('Specialist (ID: '.$specialist_id.')');

    $date = date('Y-m-d');

    // Timeline
    $SQL = $conn->prepare("INSERT INTO `f_timeline` (`fundraiser_id`, `message`, `status`, `user_id`) VALUES (?, ?, ?, ?)");
    $SQL->bind_param('isii', $fundraiser_id, $message, $status, $specialist_id);
    $SQL->execute();

    // Update fundraiser row
    $IsPaid = 0;
    $QQQ = $conn->prepare("
        UPDATE fund_raise_applications
        SET status = ?, reason = ?, IsPaid = ?, createDate = ?
        WHERE id = ?
    ");
    $QQQ->bind_param('isisi', $status, $message, $IsPaid, $date, $fundraiser_id);
    $QQQ->execute();

    // ---- Post to user's system thread (non-blocking) ----
    try {
        $ownerId   = (int)$fundraiser['user_id'];
        $title     = trim((string)($fundraiser['title'] ?? ''));
        $safeTitle = $title !== '' ? $title : ('Fundraiser #'.$fundraiser_id);

        // Human-facing text per branch
        if ($statusKey === 'approved') {
            $text = "Your fundraiser \"{$safeTitle}\" has been **approved** by {$s_specialist}.";
        } elseif ($statusKey === 'completed') {
            $text = "Your fundraiser \"{$safeTitle}\" has been **marked completed** by {$s_specialist}.";
        } else { // info_requested
            $text = "Your fundraiser \"{$safeTitle}\" has an **information request**: {$rawSelect}";
        }

        // Structured meta for UI/filters
        $meta = [
            'event'          => 'fundraiser_status',
            'status'         => $statusKey,
            'fundraiser_id'  => $fundraiser_id,
            'specialist_id'  => $specialist_id,
            'specialist_name'=> $s_specialist,
            'effective_date' => $date,
            'ui_selection'   => $rawSelect,
        ];

        inbox_system_post($conn, $ownerId, [
            'fundraiser_id' => $fundraiser_id,
            'text'          => $text,
            'meta'          => $meta
        ]);
    } catch (Throwable $e) {
        error_log('inbox_system_post (general) failed: '.$e->getMessage());
        // do not break main flow
    }

    echo 1; // Success
}



            
            
if (isset($_POST['type']) && $_POST['type'] == 'update_fund_raiser_amount_details') {

    $fundraiserID = mysqli_real_escape_string($conn, $_POST['Fundraiser__ID_______hidden']);
    $newAmount = floatval($_POST['amount']);
    // Step 1: Get existing target amount
    $query = "SELECT target_amount FROM fund_raise_applications WHERE id = '$fundraiserID'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $currentAmount = floatval($row['target_amount']);

        // Step 2: Add new amount
        $updatedAmount =  $newAmount;

        // Step 3: Update the table
        $updateQuery = "UPDATE fund_raise_applications 
                        SET target_amount = '$updatedAmount' 
                        WHERE id = '$fundraiserID'";

        if (mysqli_query($conn, $updateQuery)) {
            echo json_encode(["status" => "success", "message" => "Target amount updated successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to update amount."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Fundraiser not found."]);
    }
}
if (isset($_POST['type']) && $_POST['type'] == 'get_donations_details_results') {
   
    $fundraiser_id = mysqli_real_escape_string($conn, $_POST['fundraiser_id']);
    
    $query = "SELECT * FROM donations WHERE fundraiser_id = '$fundraiser_id'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) {
    echo '<table class="table table-bordered">';
    echo '<thead><tr><th>Amount</th><th>Date</th><th>Actions</th></tr></thead><tbody>';
    
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<tr data-id="'.$row['id'].'">';

        echo '<td><input type="number" class="form-control edit_donation_amount" value="'.htmlspecialchars($row['donated_amount']).'"></td>';
        echo '<td>'.date('Y-m-d', strtotime($row['created_at'])).'</td>';
        echo '<td>
                <button class="btn btn-sm btn-success update_donation_btn">Update</button>
                <button class="btn btn-sm btn-danger delete_donation_btn">Delete</button>
              </td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
    }else{
            echo '<div class="alert alert-warning text-center mb-0">📭 No donations available for this fundraiser.</div>';

    }
}

if (isset($_POST['type']) && $_POST['type'] == 'search_bill_issued_company') {
    $searchTerm = '%' . $_POST['val'] . '%'; // Wrap value with wildcards

    $SQL = $conn->prepare("SELECT * FROM company_verifications WHERE company_name LIKE ?");
    $SQL->bind_param("s", $searchTerm);
    $SQL->execute();
    $result = $SQL->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            ?>
            <a><p class="search_bill_issued_company_item" data-id="<?php echo $row['id']; ?>"> <?php echo $row['company_name']; ?>  </p></a>
            <?php
        }
    } else {
        echo "No companies found.";
    }

    $SQL->close();
}

if (isset($_POST['type']) && $_POST['type'] == 'change_paed_status') {
    $SQLL="UPDATE `fund_raise_applications` SET `IsPaid`='".$_POST['selectedValue']."' , `PaidDate` = '".date('Y-m-d')."' WHERE `id`='".$_POST['fundraiser_id']."'";
    mysqli_query($conn,$SQLL);


    $fundraiser_id=$_POST['fundraiser_id'];
    $Qr="SELECT * FROM Users where id='".$_SESSION['user']['id']."'";
    $rer=mysqli_query($conn,$Qr);
    $rowsr=mysqli_fetch_assoc($rer);
    $user_id=$_SESSION['user']['id'];
    $s_specialist = $rowsr['fname']." ".$rowsr['lname']." (ID: ".$rowsr['id'].")";
    $message=" Marked as Paid Fundraiser.";
    $statuss=1;
    $sql = "INSERT INTO `f_timeline` (`fundraiser_id`, `message`, `status` , `user_id`) 
            VALUES ($fundraiser_id, '$message', $statuss, $user_id)";
    mysqli_query($conn, $sql);  

    echo 1;
}


if(isset($_POST['type']) && $_POST['type']=='bulk_specialist_assign'){
    $f_ids=explode(',',$_POST['SelectedFIDs']);
    foreach($f_ids as $fid){
        
        $Q = "UPDATE `fund_raise_applications` SET `status`='1',`specialist`='".$_POST['s_specialist']."' WHERE `id`='$fid'";
        // Execute the query
        if (mysqli_query($conn, $Q)) {
            $fundraiser_id=$fid;
            $Qr="SELECT * FROM Users where id='".$_POST['s_specialist']."'";
            $rer=mysqli_query($conn,$Qr);
            $rowsr=mysqli_fetch_assoc($rer);
            $s_specialist = $rowsr['fname']." ".$rowsr['lname']." (ID: ".$rowsr['id'].")";
            $message="Fundraiser Application has been assigned to the specialist: $s_specialist!";
            $status=1;
            $SQL=$conn->prepare("INSERT INTO `f_timeline` (`fundraiser_id`, `message`, `status`) VALUES (?, ?, ?)");
            $SQL->bind_param('dsd',$fundraiser_id,$message,$status);
            $SQL->execute();

        } else {
     
        }
        
    }
    echo 1;
}




// if (isset($_POST['type']) && $_POST['type'] == 'update_status_Under_review') {

//     // Optional: Show PHP errors while debugging
//     ini_set('display_errors', 1);
//     error_reporting(E_ALL);

//     $status = 1;
//     $fundraiser_id = intval($_POST['fundraiser_id']);

//     // Fetch fundraiser info
//     $QQQQ = $conn->prepare("SELECT * FROM fund_raise_applications WHERE id = ?");
//     $QQQQ->bind_param('i', $fundraiser_id);
//     $QQQQ->execute();
//     $re = $QQQQ->get_result();
//     $fundraiser = $re->fetch_assoc();

//     // Get specialist info
//     $specialist_id = intval($fundraiser['specialist']);
//     $Qr = $conn->prepare("SELECT * FROM Users WHERE id = ?");
//     $Qr->bind_param('i', $specialist_id);
//     $Qr->execute();
//     $specialist_result = $Qr->get_result();
//     $rowsr = $specialist_result->fetch_assoc();
//     $s_specialist = $rowsr['fname'] . " " . $rowsr['lname'] . " (ID: " . $rowsr['id'] . ")";

//     $message = 'Under Review';
//     $date = date('Y-m-d');

//     // Insert into timeline
//     $SQL = $conn->prepare("INSERT INTO `f_timeline` (`fundraiser_id`, `message`, `status`, `user_id`) VALUES (?, ?, ?, ?)");
//     $SQL->bind_param('isii', $fundraiser_id, $message, $status, $specialist_id);
//     $SQL->execute();
//     $IsPaid=0;
//     // Update fundraiser status and reason
//     $QQQ = $conn->prepare("UPDATE fund_raise_applications SET status = ?, reason = ?, IsPaid = ?, createDate = ? WHERE id = ?");
//     $QQQ->bind_param('isisi', $status, $message,$IsPaid, $date, $fundraiser_id);
//     $QQQ->execute();

//     echo 1; // Success
// }

if (isset($_POST['type']) && $_POST['type'] == 'update_status_Under_review') {


    $status = 1; // Under Review
    $fundraiser_id = intval($_POST['fundraiser_id']);

    // Fetch fundraiser info (owner, title, etc.)
    $QQQQ = $conn->prepare("SELECT id, user_id, title, specialist FROM fund_raise_applications WHERE id = ?");
    $QQQQ->bind_param('i', $fundraiser_id);
    $QQQQ->execute();
    $re = $QQQQ->get_result();
    $fundraiser = $re->fetch_assoc();

    if (!$fundraiser) {
        http_response_code(404);
        echo 0;
        exit;
    }

    // Get specialist info (who is reviewing)
    $specialist_id = intval($fundraiser['specialist']);
    $Qr = $conn->prepare("SELECT id, fname, lname FROM Users WHERE id = ?");
    $Qr->bind_param('i', $specialist_id);
    $Qr->execute();
    $specialist_result = $Qr->get_result();
    $rowsr = $specialist_result->fetch_assoc();

    $s_specialist = $rowsr
        ? ($rowsr['fname'] . " " . $rowsr['lname'] . " (ID: " . $rowsr['id'] . ")")
        : "Specialist (ID: $specialist_id)";

    $message = 'Under Review';
    $date = date('Y-m-d');

    // Insert timeline entry
    $SQL = $conn->prepare("INSERT INTO `f_timeline` (`fundraiser_id`, `message`, `status`, `user_id`) VALUES (?, ?, ?, ?)");
    $SQL->bind_param('isii', $fundraiser_id, $message, $status, $specialist_id);
    $SQL->execute();

    // Update fundraiser row
    $IsPaid = 0;
    $QQQ = $conn->prepare("
        UPDATE fund_raise_applications
        SET status = ?, reason = ?, IsPaid = ?, createDate = ?
        WHERE id = ?
    ");
    $QQQ->bind_param('isisi', $status, $message, $IsPaid, $date, $fundraiser_id);
    $QQQ->execute();

    // ---- System thread + post to owner (non-blocking) ----
    try {
        $ownerId = (int)$fundraiser['user_id'];
        $title   = trim((string)($fundraiser['title'] ?? ''));
        $safeTitle = $title !== '' ? $title : ("Fundraiser #" . $fundraiser_id);

        // Human-friendly message
        $text = "Your fundraiser \"{$safeTitle}\" is now Under Review by {$s_specialist}.";

        // Structured context for the UI
        $meta = [
            'event'          => 'fundraiser_status',
            'status'         => 'under_review',
            'fundraiser_id'  => $fundraiser_id,
            'specialist_id'  => $specialist_id,
            'specialist_name'=> $s_specialist,
            'effective_date' => $date
        ];

        // Will reuse or create a 'system' thread keyed by fundraiser_id
        inbox_system_post($conn, $ownerId, [
            'fundraiser_id' => $fundraiser_id,
            'text'          => $text,
            'meta'          => $meta
        ]);
    } catch (Exception $e) {
        error_log('inbox_system_post (under_review) failed: ' . $e->getMessage());
        // continue without failing the status update
    }

    echo 1; // Success
}



// ===== Helpers (place near top once) =====
function json($arr, $code=200){
  http_response_code($code);
  header('Content-Type: application/json');
  echo json_encode($arr); exit;
}
function sanitizeHtml($html){
  // keep tiny subset; replace with HTML Purifier if you have it
  $allowed = '<b><strong><i><em><u><br><a>';
  $clean = strip_tags($html, $allowed);
  // make links safe: add rel and target
  $clean = preg_replace('/<a\s+/i', '<a rel="noopener" target="_blank" ', $clean);
  return $clean;
}
function hasAnyRole($conn, $roles){
  $uid = (int)($_SESSION['user']['id'] ?? 0);
  if (!$uid) return false;
  $q = $conn->query("SELECT r.role_name FROM Users u JOIN roles r ON r.id=u.role_id WHERE u.id=$uid LIMIT 1");
  $rn = ($q && $row=$q->fetch_assoc()) ? $row['role_name'] : '';
  return in_array($rn, $roles, true);
}
function readableTimeAgo($ts){
  $dt = new DateTime($ts);
  $now = new DateTime();
  $diff = $now->getTimestamp() - $dt->getTimestamp();
  if ($diff < 60) return $diff.'s ago';
  if ($diff < 3600) return floor($diff/60).'m ago';
  if ($diff < 86400) return floor($diff/3600).'h ago';
  return $dt->format('M j, Y');
}

// ===== Endpoints =====

// List threads for current user
if (isset($_GET['type']) && $_GET['type']==='inbox_list_threads') {
  if (empty($_SESSION['user']['id'])) json(['status'=>'error','message'=>'auth'], 401);
  $uid = (int)$_SESSION['user']['id'];

  // latest thread info + unread counts
  $sql = "
    SELECT t.id, t.topic, t.category, t.updated_at,
           (SELECT body FROM inbox_posts p WHERE p.thread_id=t.id ORDER BY p.id DESC LIMIT 1) AS last_body,
           (SELECT COUNT(*) FROM inbox_posts p
              LEFT JOIN inbox_participants pr ON pr.thread_id=p.thread_id AND pr.user_id=$uid
            WHERE p.thread_id=t.id
              AND (pr.last_read_at IS NULL OR p.created_at > pr.last_read_at)
           ) AS unread_count
    FROM inbox_threads t
    WHERE t.user_id=$uid
    ORDER BY t.updated_at DESC
    LIMIT 100";
  $res = $conn->query($sql);
  $out = [];
  while ($row = $res->fetch_assoc()) {
    $out[] = [
      'id' => (int)$row['id'],
      'topic' => $row['topic'],
      'category' => $row['category'],
      'updated_at' => $row['updated_at'],
      'updated_ago' => readableTimeAgo($row['updated_at']),
      'last_snippet' => mb_strimwidth(strip_tags($row['last_body'] ?? ''), 0, 90, '…'),
      'unread_count' => (int)$row['unread_count'],
    ];
  }
  json(['status'=>'success','data'=>$out]);
}

// Get thread + posts
if (isset($_GET['type']) && $_GET['type'] === 'inbox_get') {
    if (empty($_SESSION['user']['id'])) {
        json(['status' => 'error', 'message' => 'auth'], 401);
    }
    $uid = (int) $_SESSION['user']['id'];
    $tid = (int) ($_GET['thread_id'] ?? 0);
    if ($tid <= 0) {
        json(['status' => 'error', 'message' => 'bad id'], 400);
    }

    // 1) Load thread and enforce ownership
    $stmt = $conn->prepare("SELECT id, user_id, topic, category, status FROM inbox_threads WHERE id = ?");
    $stmt->bind_param('i', $tid);
    $stmt->execute();
    $tres = $stmt->get_result();
    $t = $tres->fetch_assoc();
    $stmt->close();

    if (!$t || (int)$t['user_id'] !== $uid) {
        json(['status' => 'error', 'message' => 'not found'], 404);
    }

    // 2) Mark read (participant row upsert)
    $stmt = $conn->prepare("
        INSERT INTO inbox_participants(thread_id, user_id, last_read_at)
        VALUES (?, ?, NOW())
        ON DUPLICATE KEY UPDATE last_read_at = NOW()
    ");
    $stmt->bind_param('ii', $tid, $uid);
    $stmt->execute();
    $stmt->close();

    // 3) Fetch posts (include system/user/staff)
    $posts = [];
    $stmt = $conn->prepare("
        SELECT id, sender_user_id, sender_type, body, meta, created_at
        FROM inbox_posts
        WHERE thread_id = ?
        ORDER BY id ASC
    ");
    $stmt->bind_param('i', $tid);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($p = $res->fetch_assoc()) {
        // Body was sanitized on insert (in inbox_system_post / user post handler).
        // Render as-is to avoid double-escaping. If you want belt+suspenders:
        //   allow a very limited set of tags or strip entirely on write.
        $bodyHtml = (string)$p['body'];

        $posts[] = [
            'id'                    => (int)$p['id'],
            'sender_type'           => $p['sender_type'],       // 'system' | 'user' | 'staff'
            'sender_user_id'        => isset($p['sender_user_id']) ? (int)$p['sender_user_id'] : null,
            'created_at'            => $p['created_at'],
            'created_at_readable'   => readableTimeAgo($p['created_at']),
            'body_html'             => $bodyHtml,
            'meta'                  => json_decode($p['meta'] ?? '[]', true) ?: [],
        ];
    }
    $stmt->close();

    // 4) Can the viewer post into this thread?
    // Users: can reply to general_inquiry, category_challenge, direct; not to system.
    $canPost = in_array($t['topic'], ['general_inquiry', 'category_challenge', 'direct'], true);

    $statusLabel = ucfirst(str_replace('_',' ', $t['status']));

    json([
        'status' => 'success',
        'thread' => [
            'id'           => $tid,
            'topic'        => $t['topic'],
            'category'     => $t['category'],
            'status'       => $t['status'],
            'status_label' => $statusLabel
        ],
        'posts_count' => count($posts),
        'posts'       => $posts,
        'can_post'    => $canPost
    ]);
}


// Send a post in a thread
if (isset($_POST['type']) && $_POST['type']==='inbox_post') {
  if (empty($_SESSION['user']['id'])) json(['status'=>'error','message'=>'auth'], 401);
  $uid = (int)$_SESSION['user']['id'];
  $tid = (int)($_POST['thread_id'] ?? 0);
  $body = trim($_POST['body'] ?? '');
  if (!$tid || $body==='') json(['status'=>'error','message'=>'missing'], 400);

  $t = $conn->query("SELECT * FROM inbox_threads WHERE id=$tid")->fetch_assoc();
  if (!$t || (int)$t['user_id'] !== $uid) json(['status'=>'error','message'=>'forbidden'], 403);

  // Only allow posting to user-initiated or direct topics
  if (!in_array($t['topic'], ['general_inquiry','category_challenge','direct'], true)){
    json(['status'=>'error','message'=>'read-only'], 403);
  }

  $clean = sanitizeHtml($body);
  $stmt = $conn->prepare("INSERT INTO inbox_posts(thread_id, sender_user_id, sender_type, body) VALUES (?, ?, 'user', ?)");
  $stmt->bind_param('iis', $tid, $uid, $clean);
  $stmt->execute(); $stmt->close();

  $conn->query("UPDATE inbox_threads SET status='awaiting_specialist', updated_at=NOW() WHERE id=$tid");
  $conn->query("INSERT INTO inbox_participants(thread_id,user_id,last_read_at) VALUES ($tid,$uid,NOW())
                ON DUPLICATE KEY UPDATE last_read_at=NOW()");

  json(['status'=>'success']);
}

// Create general inquiry
if (isset($_POST['type']) && $_POST['type']==='inbox_create_general') {
  if (empty($_SESSION['user']['id'])) json(['status'=>'error','message'=>'auth'], 401);
  $uid = (int)$_SESSION['user']['id'];
  $body = trim($_POST['body'] ?? '');
  if ($body==='') json(['status'=>'error','message'=>'empty'], 400);

  $stmt = $conn->prepare("INSERT INTO inbox_threads(user_id, topic, status, created_by) VALUES (?, 'general_inquiry', 'awaiting_specialist', ?)");
  $stmt->bind_param('ii', $uid, $uid);
  $stmt->execute(); $threadId = $stmt->insert_id; $stmt->close();

  $clean = sanitizeHtml($body);
  $stmt = $conn->prepare("INSERT INTO inbox_posts(thread_id, sender_user_id, sender_type, body) VALUES (?, ?, 'user', ?)");
  $stmt->bind_param('iis', $threadId, $uid, $clean);
  $stmt->execute(); $stmt->close();

  $conn->query("INSERT INTO inbox_participants(thread_id,user_id,last_read_at) VALUES ($threadId,$uid,NOW())");

  json(['status'=>'success','thread_id'=>$threadId]);
}

// Create category eligibility challenge
if (isset($_POST['type']) && $_POST['type']==='inbox_create_category_challenge') {
  if (empty($_SESSION['user']['id'])) json(['status'=>'error','message'=>'auth'], 401);
  $uid = (int)$_SESSION['user']['id'];
  $cat = strtolower(trim($_POST['category'] ?? ''));
  $body = trim($_POST['body'] ?? '');
  if (!in_array($cat, ['medical','living','memorial','school'], true)) json(['status'=>'error','message'=>'bad category'], 400);
  if ($body==='') json(['status'=>'error','message'=>'empty'], 400);

  // Option: keep one open challenge per user/category
  $threadId = 0;
  $q = $conn->query("SELECT id FROM inbox_threads WHERE user_id=$uid AND topic='category_challenge' AND category='".$conn->real_escape_string($cat)."' AND status IN ('open','awaiting_user','awaiting_specialist') LIMIT 1");
  if ($q && $r=$q->fetch_assoc()) {
    $threadId = (int)$r['id'];
  } else {
    $stmt = $conn->prepare("INSERT INTO inbox_threads(user_id, topic, category, status, created_by) VALUES (?, 'category_challenge', ?, 'awaiting_specialist', ?)");
    $stmt->bind_param('isi', $uid, $cat, $uid);
    $stmt->execute(); $threadId = $stmt->insert_id; $stmt->close();
  }

  $clean = sanitizeHtml($body);
  $stmt = $conn->prepare("INSERT INTO inbox_posts(thread_id, sender_user_id, sender_type, body) VALUES (?, ?, 'user', ?)");
  $stmt->bind_param('iis', $threadId, $uid, $clean);
  $stmt->execute(); $stmt->close();

  $conn->query("INSERT INTO inbox_participants(thread_id,user_id,last_read_at) VALUES ($threadId,$uid,NOW())
                ON DUPLICATE KEY UPDATE last_read_at=NOW()");

  json(['status'=>'success','thread_id'=>$threadId]);
}

// List threads (with filters) for staff
if (isset($_GET['type']) && $_GET['type']==='inbox_admin_list_threads') {
  $uid = (int)($_SESSION['user']['id'] ?? 0);
  if (!$uid) json(['status'=>'error','message'=>'auth'],401);
  $isStaff = hasAnyRole($conn, ['Specialist','Manager','Executive','admin']);
  if (!$isStaff) json(['status'=>'error','message'=>'forbidden'],403);

  $q = trim($_GET['q'] ?? '');
  $status = trim($_GET['status'] ?? '');
  $topic = trim($_GET['topic'] ?? '');
  $category = trim($_GET['category'] ?? '');

  $where = ["1=1"];
  if ($status !== '')   $where[] = "t.status='".$conn->real_escape_string($status)."'";
  if ($topic !== '')    $where[] = "t.topic='".$conn->real_escape_string($topic)."'";
  if ($category !== '') $where[] = "t.category='".$conn->real_escape_string($category)."'";
  if ($q !== '') {
    $qq = $conn->real_escape_string($q);
    $where[] = "(u.fname LIKE '%$qq%' OR u.lname LIKE '%$qq%' OR u.email LIKE '%$qq%' OR CONCAT(u.fname,' ',u.lname) LIKE '%$qq%')";
  }
  $whereSql = implode(' AND ', $where);

  $sql = "
    SELECT t.id, t.topic, t.category, t.updated_at, t.user_id,
           u.fname, u.lname, u.email,
           (SELECT body FROM inbox_posts p WHERE p.thread_id=t.id ORDER BY p.id DESC LIMIT 1) AS last_body,
           0 AS unread_count -- staff unread not tracked here
    FROM inbox_threads t
    JOIN Users u ON u.id = t.user_id
    WHERE $whereSql
    ORDER BY t.updated_at DESC
    LIMIT 200";
  $res = $conn->query($sql);
  $out = [];
  while ($row = $res->fetch_assoc()) {
    $out[] = [
      'id' => (int)$row['id'],
      'topic' => $row['topic'],
      'category' => $row['category'],
      'updated_ago' => readableTimeAgo($row['updated_at']),
      'last_snippet' => mb_strimwidth(strip_tags($row['last_body'] ?? ''), 0, 90, '…'),
      'unread_count' => (int)$row['unread_count'],
      'user_id' => (int)$row['user_id'],
      'user_name' => trim(($row['fname'] ?? '').' '.($row['lname'] ?? '')),
      'user_email' => $row['email'] ?? ''
    ];
  }
  json(['status'=>'success','data'=>$out]);
}

// Get a thread (staff)
if (isset($_GET['type']) && $_GET['type']==='inbox_admin_get') {
  $uid = (int)($_SESSION['user']['id'] ?? 0);
  if (!$uid) json(['status'=>'error','message'=>'auth'],401);
  $isStaff = hasAnyRole($conn, ['Specialist','Manager','Executive','admin']);
  if (!$isStaff) json(['status'=>'error','message'=>'forbidden'],403);

  $tid = (int)($_GET['thread_id'] ?? 0);
  if (!$tid) json(['status'=>'error','message'=>'bad id'],400);

  $t = $conn->query("SELECT t.*, u.fname, u.lname, u.email FROM inbox_threads t JOIN Users u ON u.id=t.user_id WHERE t.id=$tid")->fetch_assoc();
  if (!$t) json(['status'=>'error','message'=>'not found'],404);

  $posts = [];
  $res = $conn->query("SELECT id, sender_user_id, sender_type, body, created_at FROM inbox_posts WHERE thread_id=$tid ORDER BY id ASC");
  while ($p = $res->fetch_assoc()) {
    $posts[] = [
      'id' => (int)$p['id'],
      'sender_type' => $p['sender_type'],
      'created_at' => $p['created_at'],
      'created_at_readable' => readableTimeAgo($p['created_at']),
      'body_html' => sanitizeHtml($p['body']),
    ];
  }
  json(['status'=>'success','thread'=>[
        'id'=>$tid,'topic'=>$t['topic'],'category'=>$t['category'],'status'=>$t['status'],
        'user_id'=>(int)$t['user_id'],
        'user_name'=>trim(($t['fname']??'').' '.($t['lname']??'')),
        'user_email'=>$t['email'] ?? ''
      ],
      'posts'=>$posts,
      'can_post'=>true]);
}

// Post as specialist
if (isset($_POST['type']) && $_POST['type']==='inbox_admin_post') {
  $uid = (int)($_SESSION['user']['id'] ?? 0);
  if (!$uid) json(['status'=>'error','message'=>'auth'],401);
  $isStaff = hasAnyRole($conn, ['Specialist','Manager','Executive','admin']);
  if (!$isStaff) json(['status'=>'error','message'=>'forbidden'],403);

  $tid = (int)($_POST['thread_id'] ?? 0);
  $body = trim($_POST['body'] ?? '');
  if (!$tid || $body==='') json(['status'=>'error','message'=>'missing'],400);

  $exists = $conn->query("SELECT id FROM inbox_threads WHERE id=$tid")->fetch_assoc();
  if (!$exists) json(['status'=>'error','message'=>'not found'],404);

  $clean = sanitizeHtml($body);
  $stmt = $conn->prepare("INSERT INTO inbox_posts(thread_id, sender_user_id, sender_type, body) VALUES (?, ?, 'specialist', ?)");
  $stmt->bind_param('iis', $tid, $uid, $clean);
  $stmt->execute(); $stmt->close();

  $conn->query("UPDATE inbox_threads SET status='awaiting_user', updated_at=NOW() WHERE id=$tid");
  json(['status'=>'success']);
}

// Change thread status (staff)
if (isset($_POST['type']) && $_POST['type']==='inbox_admin_set_status') {
  $uid = (int)($_SESSION['user']['id'] ?? 0);
  if (!$uid) json(['status'=>'error','message'=>'auth'],401);
  $isStaff = hasAnyRole($conn, ['Specialist','Manager','Executive','admin']);
  if (!$isStaff) json(['status'=>'error','message'=>'forbidden'],403);

  $tid = (int)($_POST['thread_id'] ?? 0);
  $status = trim($_POST['status'] ?? '');
  if (!$tid || !in_array($status,['open','awaiting_user','awaiting_specialist','closed'],true)) json(['status'=>'error','message'=>'bad status'],400);

  $conn->query("UPDATE inbox_threads SET status='".$conn->real_escape_string($status)."', updated_at=NOW() WHERE id=$tid");
  json(['status'=>'success']);
}

// Start a direct thread with a user (staff)
if (isset($_POST['type']) && $_POST['type']==='inbox_admin_new_direct') {
  $uid = (int)($_SESSION['user']['id'] ?? 0);
  if (!$uid) json(['status'=>'error','message'=>'auth'],401);
  $isStaff = hasAnyRole($conn, ['Specialist','Manager','Executive','admin']);
  if (!$isStaff) json(['status'=>'error','message'=>'forbidden'],403);

  $to = (int)($_POST['user_id'] ?? 0);
  $body = trim($_POST['body'] ?? '');
  if (!$to || $body==='') json(['status'=>'error','message'=>'missing'],400);

  // create thread (topic=direct)
  $stmt = $conn->prepare("INSERT INTO inbox_threads(user_id, topic, status, created_by) VALUES (?, 'direct', 'awaiting_user', ?)");
  $stmt->bind_param('ii', $to, $uid);
  $stmt->execute(); $tid = $stmt->insert_id; $stmt->close();

  $clean = sanitizeHtml($body);
  $stmt = $conn->prepare("INSERT INTO inbox_posts(thread_id, sender_user_id, sender_type, body) VALUES (?, ?, 'specialist', ?)");
  $stmt->bind_param('iis', $tid, $uid, $clean);
  $stmt->execute(); $stmt->close();

  json(['status'=>'success','thread_id'=>$tid]);
}

// Get companies selected for Step 7 (Bill Issuers)
if (isset($_POST['type']) && $_POST['type'] === 'get_fundraiser_companies') {
    header('Content-Type: application/json; charset=utf-8');

    $id = 0;
    if (isset($_POST['fundraiser'])) $id = (int)$_POST['fundraiser'];
    if (!$id && isset($_POST['record_id'])) $id = (int)$_POST['record_id'];
    if ($id <= 0) { echo json_encode(['success'=>false,'message'=>'Missing fundraiser id']); exit; }

    $rows = [];
    $sql = "SELECT id, fundraiser_id, bill_key, bill_label, company_type, company_id, verification_id, created_at
            FROM fund_raise_application_companies
            WHERE fundraiser_id = ?
            ORDER BY id ASC";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            $res = $stmt->get_result();
            while ($r = $res->fetch_assoc()) {
                $rows[] = [
                    'id'              => (int)$r['id'],
                    'fundraiser_id'   => (int)$r['fundraiser_id'],
                    'bill_key'        => (string)$r['bill_key'],     // e.g. "general-medical"
                    'bill_label'      => (string)$r['bill_label'],   // e.g. "General Medical"
                    'company_type'    => (string)$r['company_type'], // 'approved' | 'manual'
                    'company_id'      => $r['company_id'] !== null ? (int)$r['company_id'] : null,
                    'verification_id' => $r['verification_id'] !== null ? (int)$r['verification_id'] : null,
                    'created_at'      => (string)$r['created_at'],
                ];
            }
        }
        $stmt->close();
    }

    echo json_encode(['success'=>true,'companies'=>$rows], JSON_UNESCAPED_UNICODE);
    exit;
}

// Fetch Step-9 billinfo blocks
function get_fundraiser_billinfo(mysqli $conn, int $applicationId): array {
    $rows = [];
    $sql = "SELECT id, application_id, bill_key, bill_label, company_display,
                   amount_cents, mode, bill_id_number, holder_fullname,
                   billing_address, dob, phone, account_number, email,
                   created_at, updated_at
            FROM fund_raise_application_billinfo
            WHERE application_id = ?
            ORDER BY id ASC";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('i', $applicationId);
        if ($stmt->execute()) {
            $res = $stmt->get_result();
            while ($r = $res->fetch_assoc()) {
                $amount = null;
                if ($r['amount_cents'] !== null && $r['amount_cents'] !== '') {
                    $amount = number_format(((int)$r['amount_cents'])/100, 2, '.', '');
                }
                $rows[] = [
                    'id'              => (int)$r['id'],
                    'application_id'  => (int)$r['application_id'],
                    'bill_key'        => (string)$r['bill_key'],       // e.g. "general-medical"
                    'bill_label'      => (string)$r['bill_label'],     // e.g. "General Medical"
                    'company_display' => $r['company_display'] !== null ? (string)$r['company_display'] : null,
                    'amount'          => $amount,                      // string "11.00" | null
                    'mode'            => (string)$r['mode'],           // 'same' | 'different'
                    'bill_id_number'  => (string)$r['bill_id_number'],
                    'holder_fullname' => (string)$r['holder_fullname'],
                    'billing_address' => (string)$r['billing_address'],
                    'dob'             => (string)$r['dob'],
                    'phone'           => (string)$r['phone'],
                    'account_number'  => (string)$r['account_number'],
                    'email'           => $r['email'] !== null ? (string)$r['email'] : null,
                    'created_at'      => (string)$r['created_at'],
                    'updated_at'      => (string)$r['updated_at'],
                ];
            }
        }
        $stmt->close();
    }
    return $rows;
}


?>