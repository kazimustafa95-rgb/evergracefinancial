<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Dashboard | Evergrace</title>
        <?php include('inc/links.php'); ?>
                      <?php
             
                if (userHasPermission($userId, 'Manage SEO', $conn)){
                  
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
           
                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 

                            <?php
                            // Connect to DB first
                            // include 'db.php'; // <- Uncomment and use your DB connection here
                            
                            $page = 'View Fundraisers'; // Change this per page
                            
                            // Fetch existing data
                            $stmt = $conn->prepare("SELECT * FROM seo_content WHERE page_name = ?");
                            $stmt->bind_param("s", $page);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $data = $result->fetch_assoc();
                            $stmt->close();
                            
                            // Handle form submission
                            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                                $meta_title = $_POST['meta_title'];
                                $meta_description = $_POST['meta_description'];
                                $meta_keywords = $_POST['meta_keywords'];
                                $canonical_url = $_POST['canonical_url'];
                                $og_title = $_POST['og_title'];
                                $og_description = $_POST['og_description'];
                                $og_image = $_POST['og_image'];
                                $twitter_card = $_POST['twitter_card'];
                                $robots_meta = $_POST['robots_meta'];
                                $h1_heading = $_POST['h1_heading'];
                                $json_ld = $_POST['json_ld'];
                            
                                // Insert or update
                                $stmt = $conn->prepare("INSERT INTO seo_content 
                                    (page_name, meta_title, meta_description, meta_keywords, canonical_url, og_title, og_description, og_image, twitter_card, robots_meta, h1_heading, json_ld) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                                    ON DUPLICATE KEY UPDATE 
                                        meta_title = VALUES(meta_title),
                                        meta_description = VALUES(meta_description),
                                        meta_keywords = VALUES(meta_keywords),
                                        canonical_url = VALUES(canonical_url),
                                        og_title = VALUES(og_title),
                                        og_description = VALUES(og_description),
                                        og_image = VALUES(og_image),
                                        twitter_card = VALUES(twitter_card),
                                        robots_meta = VALUES(robots_meta),
                                        h1_heading = VALUES(h1_heading),
                                        json_ld = VALUES(json_ld)
                                ");
                                $stmt->bind_param("ssssssssssss", $page, $meta_title, $meta_description, $meta_keywords, $canonical_url, $og_title, $og_description, $og_image, $twitter_card, $robots_meta, $h1_heading, $json_ld);
                                $stmt->execute();
                                $stmt->close();
                            
                                // echo "<div class='alert alert-success'>SEO content saved successfully for <b>$page</b> page.</div>";
                                echo "<script> window.location='?status=true&msg=SEO content saved successfully for <b>$page</b> page.'; </script>";
                            }
                            ?>
                            
                            <div class="container-fluid">
                                <h2 class="mb-4 text-white">Manage SEO - <?= ucfirst($page) ?> Page</h2>
                                <?php
                                if(isset($_GET['status']) && $_GET['status']=='true'){
                                    ?>
                                    <div class='alert alert-success mt-5'><?php echo html_entity_decode($_GET['msg']); ?></div>
                                    
                                    <?php
                                }
                                ?>
                                <form method="post" class="seo-form">
                                    <div class="form-group"><label>Meta Title</label>
                                        <input type="text" name="meta_title" class="form-control" value="<?= htmlspecialchars($data['meta_title'] ?? '') ?>">
                                    </div>
                                    <div class="form-group"><label>Meta Description</label>
                                        <textarea name="meta_description" class="form-control" rows="2"><?= htmlspecialchars($data['meta_description'] ?? '') ?></textarea>
                                    </div>
                                    <div class="form-group"><label>Meta Keywords</label>
                                        <input type="text" name="meta_keywords" class="form-control" value="<?= htmlspecialchars($data['meta_keywords'] ?? '') ?>">
                                    </div>
                                    <div class="form-group"><label>Canonical URL</label>
                                        <input type="text" name="canonical_url" class="form-control" value="<?= htmlspecialchars($data['canonical_url'] ?? '') ?>">
                                    </div>
                                    <div class="form-group"><label>OG Title</label>
                                        <input type="text" name="og_title" class="form-control" value="<?= htmlspecialchars($data['og_title'] ?? '') ?>">
                                    </div>
                                    <div class="form-group"><label>OG Description</label>
                                        <textarea name="og_description" class="form-control" rows="2"><?= htmlspecialchars($data['og_description'] ?? '') ?></textarea>
                                    </div>
                                    <div class="form-group"><label>OG Image URL</label>
                                        <input type="text" name="og_image" class="form-control" value="<?= htmlspecialchars($data['og_image'] ?? '') ?>">
                                    </div>
                                    <div class="form-group"><label>Twitter Card Type</label>
                                        <input type="text" name="twitter_card" class="form-control" value="<?= htmlspecialchars($data['twitter_card'] ?? '') ?>">
                                    </div>
                                    <div class="form-group"><label>Robots Meta Tag</label>
                                        <select name="robots_meta" class="form-control">
                                            <option value="index, follow" <?= ($data['robots_meta'] ?? '') == 'index, follow' ? 'selected' : '' ?>>index, follow</option>
                                            <option value="noindex, follow" <?= ($data['robots_meta'] ?? '') == 'noindex, follow' ? 'selected' : '' ?>>noindex, follow</option>
                                            <option value="noindex, nofollow" <?= ($data['robots_meta'] ?? '') == 'noindex, nofollow' ? 'selected' : '' ?>>noindex, nofollow</option>
                                        </select>
                                    </div>
                                    <div class="form-group"><label>H1 Heading</label>
                                        <input type="text" name="h1_heading" class="form-control" value="<?= htmlspecialchars($data['h1_heading'] ?? '') ?>">
                                    </div>
                                    <div class="form-group"><label>JSON-LD Structured Data</label>
                                        <textarea name="json_ld" class="form-control" rows="4"><?= htmlspecialchars($data['json_ld'] ?? '') ?></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Save SEO</button>
                                </form>
                            </div>
                            
                            <style>
                                .seo-form {
                                    max-width: 100%;
                                    background: #fff;
                                    padding: 25px;
                                    border-radius: 10px;
                                    box-shadow: 0 0 12px rgba(0,0,0,0.1);
                                }
                                .seo-form .form-group {
                                    margin-bottom: 15px;
                                }
                                .seo-form label {
                                    font-weight: 600;
                                }
                            </style>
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