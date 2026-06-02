<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Dashboard | Evergrace</title>
        <?php include('inc/links.php'); ?>

                       <?php
             
                if (userHasPermission($userId, 'Manage CMS', $conn)){
                  
                }else{
                    echo "<script> window.location='index.php'; </script>";
                }
           
        ?>
<style>
    .page_content_wrapper img{
        width:600px;
        height: 400px;
        object-fit: contain;
        object-position:  center center;
    }
</style>
    </head>

    <body>

        <!-- Top Bar Start -->
        <?php include('inc/topbar.php'); ?>
        <!-- Top Bar End -->
        <div class="page-wrapper-img">
            <div class="page-wrapper-img-inner">
                <div class="sidebar-user media">                    
                                    <?php 
                        if($_SESSION['user']['image']){
                            ?>
                                <img src="assets/images/users/<?php echo $_SESSION['user']['image'] ?>" alt="user" class="rounded-circle img-thumbnail mb-1">
                            <?php
                        }else{
                            ?>
                                <img src="assets/images/users/user-4.jpg" alt="user" class="rounded-circle img-thumbnail mb-1">
                            <?php
                        }
                    ?>    
                    <span class="online-icon"><i class="mdi mdi-record text-success"></i></span>
                    <div class="media-body">
                        <h5 class="text-light"><?php echo $_SESSION['user']['fname']." ".$_SESSION['user']['lname']; ?> </h5>
                        <ul class="list-unstyled list-inline mb-0 mt-2">
                            <li class="list-inline-item">
                                <a  data-toggle="tooltip" title="Profile" href="edit-user.php?id=<?php echo $_SESSION['user']['id'] ?>" class=""><i class="mdi mdi-account text-light"></i></a>
                            </li>

                            <li class="list-inline-item">
                                <a data-toggle="tooltip" title="Logout" href="logout.php" class=""><i class="mdi mdi-power text-danger"></i></a>
                            </li>
                        </ul>
                    </div>                    
                </div>
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            
                            <h4 class="page-title mb-2"><i class="mdi mdi-monitor mr-2"></i>Dashboard</h4>  
                            <div class="">
                                <ol class="breadcrumb">
   
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>

                                </ol>
                            </div>                                      
                        </div>
                    </div>
                </div>
                <!-- end page title end breadcrumb -->
            </div>
        </div>
        
        <div class="page-wrapper page_content_wrapper">
            <div class="page-wrapper-inner">

                <!-- Left Sidenav -->
                <?php include('inc/left_sidebar.php'); ?>
                <!-- end left-sidenav-->
                <?php 
                $Q="SELECT * FROM home_page_content order by id desc limit 1";
                $re=mysqli_query($conn,$Q);
                $row=mysqli_fetch_assoc($re);
     
                ?>
                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                        <?php
// Handle form submission for FAQ section heading/content
if (isset($_POST['save_faq_section'])) {
    $faq_heading = mysqli_real_escape_string($conn, $_POST['faq_heading']);
    $faq_content = mysqli_real_escape_string($conn, $_POST['faq_content']);

    // Check if the record already exists
    $check = mysqli_query($conn, "SELECT * FROM faq_section WHERE id = 1");

    if (mysqli_num_rows($check) > 0) {
        // Update
        $update = "UPDATE faq_section SET heading='$faq_heading', content='$faq_content' WHERE id = 1";
        mysqli_query($conn, $update);
    } else {
        // Insert
        $insert = "INSERT INTO faq_section (id, heading, content) VALUES (1, '$faq_heading', '$faq_content')";
        mysqli_query($conn, $insert);
    }

    echo "<script>window.location.href=window.location.href;</script>"; // Prevent resubmit
}

// Load data for the form
$faq_section = mysqli_query($conn, "SELECT * FROM faq_section WHERE id = 1");
$section_data = mysqli_fetch_assoc($faq_section);
?>

<!-- HTML Form for FAQ Heading and Content -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">FAQ Section Heading & Content</h4>
                <form method="POST">
                    <div class="form-group">
                        <label>Heading</label>
                        <input type="text" name="faq_heading" class="form-control" required value="<?php echo $section_data['heading'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Content</label>
                        <textarea name="faq_content" class="form-control" rows="5" required><?php echo $section_data['content'] ?? ''; ?></textarea>
                    </div>
                    <button type="submit" name="save_faq_section" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>

                         <div class="row justify-content-center align-items-center">
                        <?php
                            // Handle Add or Update FAQ
                            if (isset($_POST['save_faq'])) {
                                $question = mysqli_real_escape_string($conn, $_POST['question']);
                                $answer = mysqli_real_escape_string($conn, $_POST['answer']);
                            
                                if (!empty($_POST['faq_id'])) {
                                    // Update existing FAQ
                                    $faq_id = intval($_POST['faq_id']);
                                    $query = "UPDATE faqs SET question='$question', answer='$answer' WHERE id=$faq_id";
                                } else {
                                    // Insert new FAQ
                                    $query = "INSERT INTO faqs (question, answer) VALUES ('$question', '$answer')";
                                }
                            
                                mysqli_query($conn, $query);
                                echo "<script>window.location.href='?status=true';</script>"; // Refresh page to avoid form resubmit
                            }
                            
                            // Handle Delete
                            if (isset($_GET['delete'])) {
                                $faq_id = intval($_GET['delete']);
                                mysqli_query($conn, "DELETE FROM faqs WHERE id = $faq_id");
                                echo "<script>window.location.href='?status=true';</script>"; // Refresh page to avoid form resubmit
                            }
                            
                            // Handle Edit Load
                            $editFAQ = null;
                            if (isset($_GET['edit'])) {
                                $faq_id = intval($_GET['edit']);
                                $result = mysqli_query($conn, "SELECT * FROM faqs WHERE id = $faq_id");
                                if (mysqli_num_rows($result) > 0) {
                                    $editFAQ = mysqli_fetch_assoc($result);
                                }
                            }
                            ?>
                            
                            <!-- HTML Content -->
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title mt-0 mb-3"><?php echo $editFAQ ? "Edit FAQ" : "Add New FAQ"; ?></h4>
                            
                                        <form method="POST">
                                            <input type="hidden" name="faq_id" value="<?php echo $editFAQ['id'] ?? ''; ?>">
                                            <div class="form-group">
                                                <label for="question">Question</label>
                                                <input type="text" name="question" class="form-control" required value="<?php echo $editFAQ['question'] ?? ''; ?>">
                                            </div>
                                            <div class="form-group">
                                                <label for="answer">Answer</label>
                                                <textarea name="answer" class="form-control" required><?php echo $editFAQ['answer'] ?? ''; ?></textarea>
                                            </div>
                                            <button type="submit" name="save_faq" class="btn btn-primary"><?php echo $editFAQ ? "Update FAQ" : "Add FAQ"; ?></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- FAQ List Table -->
                            <div class="col-12 mt-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">All FAQs</h4>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Question</th>
                                                    <th>Answer</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $faqs = mysqli_query($conn, "SELECT * FROM faqs ORDER BY id DESC");
                                                $i=1;
                                                while ($faq = mysqli_fetch_assoc($faqs)) {
                                                    echo "<tr>
                                                        <td>{$i}</td>
                                                        <td><textarea rows='3' style='width:100%;border:none;' readonly>{$faq['question']}</textarea></td>
                                                        <td><textarea rows='3' style='width:100%;border:none;' readonly>{$faq['answer']}</textarea></td>
                                                        <td>
                                                            <a href='?edit={$faq['id']}' class='btn btn-warning'>   <i class='fa fa-edit text-white'></i></a>
                                                            <a  href='?delete={$faq['id']}' class='btn btn-danger' data-placement='top' title='Delete Faq' onclick=\"return confirm('Delete this FAQ?');\">
                                                                                                               <i class='fa fa-trash text-white'></i>
                                                                                                            </a>
                                                        </td>
                                                    </tr>";
                                                    $i++;
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                    </div><!-- end row -->

           
                    </div><!-- container -->

                    <?php include('inc/footer.php') ?>
                </div>
                <!-- end page content -->
            </div>
        </div>
        <!-- end page-wrapper -->

      <?php include('inc/footer_links.php'); ?>
     
    </body>
</html>