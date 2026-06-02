<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Dashboard | Evergrace</title>
        <?php include('inc/links.php'); ?>

        <?php
            if (!userHasPermission($userId, 'Manage CMS', $conn)){
                echo "<script> window.location='index.php'; </script>";
            }
        ?>
    </head>

    <body>
        <?php include('inc/topbar.php'); ?>
        <style>
            /* Scoped toggle styling to ensure it applies */
            .toggle-btn-group{
                display:inline-flex;
                border-radius:8px;
                overflow:hidden;
                border:1px solid #e4e6ef;
                box-shadow:0 1px 2px rgba(0,0,0,0.05);
            }
            .toggle-btn{
                padding:10px 20px;
                font-weight:600;
                border:none;
                background:#fff;
                color:#4a4a4a;
                transition:all 0.15s ease;
                outline:none;
            }
            .toggle-btn + .toggle-btn{border-left:1px solid #e4e6ef;}
            .toggle-btn.yes.active{background:#15c0a0;color:#fff;}
            .toggle-btn.no.active{background:#f83367;color:#fff;}
            .toggle-btn:hover{background:#f5f7fb;}
        </style>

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
                    </div>                    
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <h4 class="page-title mb-2"><i class="mdi mdi-monitor mr-2"></i>Completed Fundraisers</h4>
                            <div>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Website CMS</a></li>
                                    <li class="breadcrumb-item active">Completed Fundraisers</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-wrapper page_content_wrapper">
            <div class="page-wrapper-inner">
                <?php include('inc/left_sidebar.php'); ?>

                <?php
                    // Handle save
                    if (isset($_POST['save_completed_toggle'])) {
                        $show_completed = isset($_POST['show_completed']) ? (int)$_POST['show_completed'] : 0;

                        $check = mysqli_query($conn, "SELECT * FROM completed_fundraisers_visibility WHERE id = 1");
                        if ($check && mysqli_num_rows($check) > 0) {
                            $update = "UPDATE completed_fundraisers_visibility SET show_completed = '$show_completed' WHERE id = 1";
                            mysqli_query($conn, $update);
                        } else {
                            $insert = "INSERT INTO completed_fundraisers_visibility (id, show_completed) VALUES (1, '$show_completed')";
                            mysqli_query($conn, $insert);
                        }

                        echo "<script>window.location.href=window.location.href;</script>";
                    }

                    $show_completed = 1;
                    $visibility = mysqli_query($conn, "SELECT show_completed FROM completed_fundraisers_visibility WHERE id = 1");
                    if ($visibility && mysqli_num_rows($visibility) > 0) {
                        $visibility_row = mysqli_fetch_assoc($visibility);
                        $show_completed = (int)$visibility_row['show_completed'];
                    }
                ?>

                <div class="page-content">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">Show/Hide Completed Fundraisers</h4>
                                        <form method="POST">
                                            <div class="form-group mb-3">
                                                <label class="d-block mb-2 fw-semibold text-uppercase" style="letter-spacing:0.5px;">Display on site?</label>
                                                <div class="toggle-btn-group" id="completed-toggle">
                                                    <button type="button" class="toggle-btn yes <?php echo $show_completed ? 'active' : ''; ?>" data-value="1">Yes</button>
                                                    <button type="button" class="toggle-btn no <?php echo !$show_completed ? 'active' : ''; ?>" data-value="0">No</button>
                                                </div>
                                                <input type="hidden" name="show_completed" id="show_completed_value" value="<?php echo $show_completed; ?>">
                                                <small class="text-muted d-block mt-2">Controls visibility of the “Completed Fundraisers” section on the public site.</small>
                                            </div>
                                            <button type="submit" name="save_completed_toggle" class="btn btn-primary mt-2">Save</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php include('inc/footer.php'); ?>
                    </div>
                </div>
            </div>

            <?php include('inc/footer_links.php'); ?>
        </div>
        <script>
            (function(){
                const hiddenInput = document.getElementById('show_completed_value');
                const buttons = document.querySelectorAll('#completed-toggle .toggle-btn');
                buttons.forEach(btn => {
                    btn.addEventListener('click', () => {
                        buttons.forEach(b => b.classList.remove('active'));
                        btn.classList.add('active');
                        hiddenInput.value = btn.dataset.value;
                    });
                });
            })();
        </script>
    </body>
</html>
