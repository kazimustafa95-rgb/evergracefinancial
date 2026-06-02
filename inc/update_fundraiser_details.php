<?php 
include("../db/config.php");

$response = ['status' => 'error', 'message' => 'Something went wrong'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = intval($_POST['application_id']);
    $state = $_POST['state'];
    $zip = $_POST['zip'];
    $what_best_desc = $_POST['what_best_desc'];
    $fundraising_for = $_POST['fundraising_for'];
    $target_amount = $_POST['target_amount'];
    $youtube = $_POST['youtube_vide_link'];
    $story = $_POST['story'];
    $title = $_POST['fundraiser_title'];
    $religion = $_POST['religion'];
    $university = $_POST['university'];
    $interest = $_POST['interest'];

    // Organization (array to comma string)
    $organization = '';
    if (!empty($_POST['organization']) && is_array($_POST['organization'])) {
        $organization = implode(',', $_POST['organization']);
    }

    $coverPath = null;
    if(isset($_FILES['edit_cover_photo']) && $_FILES['edit_cover_photo']['error'] == 0){

        $fileTmpPath = $_FILES['edit_cover_photo']['tmp_name'];
        $fileName    = $_FILES['edit_cover_photo']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Create unique filename like: cover_uniqid.png
        $uniquePart = uniqid('', true);
        $newFileName = 'cover_' . $uniquePart . '.' . $fileExtension;

        // Filesystem absolute path
        $uploadDirFS = realpath(__DIR__ . '/../assets/images');
        if ($uploadDirFS === false) {
            $uploadDirFS = __DIR__ . '/../assets/images';
        }

        $dest_path = rtrim($uploadDirFS, '/\\') . DIRECTORY_SEPARATOR . $newFileName;

        if(move_uploaded_file($fileTmpPath, $dest_path)){
            // ✅ Save relative path for DB
            $coverPath = 'assets/images/' . $newFileName;
        } else {
            $response['message'] = 'File upload failed';
            echo json_encode($response); exit;
        }
    }

    if($coverPath){
        $sql = "UPDATE fund_raise_applications SET 
            state=?, zip=?, what_best_desc=?, fundraising_for=?, 
            target_amount=?, youtube_vide_link=?, story=?, 
            fundraiser_title=?, religion=?, university=?, 
            interest=?, organization=?, cover_photo=?
            WHERE id=?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssissssssssi",
            $state, $zip, $what_best_desc, $fundraising_for,
            $target_amount, $youtube, $story, $title,
            $religion, $university, $interest, $organization,
            $coverPath, $id
        );
    } else {
        $sql = "UPDATE fund_raise_applications SET 
            state=?, zip=?, what_best_desc=?, fundraising_for=?, 
            target_amount=?, youtube_vide_link=?, story=?, 
            fundraiser_title=?, religion=?, university=?, 
            interest=?, organization=?
            WHERE id=?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssisssssssi",
            $state, $zip, $what_best_desc, $fundraising_for,
            $target_amount, $youtube, $story, $title,
            $religion, $university, $interest, $organization,
            $id
        );
    }

    if ($stmt->execute()) {
        $response['status'] = 'success';
        $response['message'] = 'Updated successfully';
    } else {
        $response['message'] = 'Database update failed: ' . $stmt->error;
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>
