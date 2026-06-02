<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Evergrace</title>
        <?php include('inc/links.php') ?>
        <?php
             if(userHasRole($userId,'User',$conn)){
               
            }else{
                if (userHasPermission($userId, 'View Fundraisers', $conn)){
                  
                }else{
                    echo "<script> window.location='index.php'; </script>";
                }
            }
        ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
    </head>

    <body>

        <!-- Top Bar Start -->
        <?php include('inc/topbar.php') ?>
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
                        <h5 class="text-light"><?php echo $_SESSION['user']['fname']." ".$_SESSION['user']['lname']; ?></h5>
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
                         
                            <h4 class="page-title mb-2"><i class="mdi mdi-table-large mr-2"></i>Dashboard</h4>  
                            <div class="">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Living Expanses</a></li>
                        
                                </ol>
                            </div>                                      
                        </div><!--end page title box-->
                    </div><!--end col-->
                </div><!--end row-->
                <!-- end page title end breadcrumb -->
            </div><!--end page-wrapper-img-inner-->
        </div><!--end page-wrapper-img-->
        
        <div class="page-wrapper">
            <div class="page-wrapper-inner">

                <!-- Left Sidenav -->
            <?php include('inc/left_sidebar.php') ?>
                <!-- end left-sidenav-->

                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 
                      
        
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <?php
                                            // ---- CATEGORY INSERT / UPDATE ----
                                            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['category_name'])) {
                                                $name = $_POST['category_name'];
                                                if (!empty($_POST['category_id'])) {
                                                    $id = (int)$_POST['category_id'];
                                                    $conn->query("UPDATE living_expanses_categories SET name = '$name' WHERE id = $id");
                                                } else {
                                                    $conn->query("INSERT INTO living_expanses_categories (name) VALUES ('$name')");
                                                }
                                            }
                                            
                                            // ---- ITEM INSERT / UPDATE ----
                                            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_name'], $_POST['item_category'])) {
                                                $name = $_POST['item_name'];
                                                $cat_id = (int)$_POST['item_category'];
                                                if (!empty($_POST['item_id'])) {
                                                    $id = (int)$_POST['item_id'];
                                                    $conn->query("UPDATE living_expenses SET name = '$name', category_id = $cat_id WHERE id = $id");
                                                } else {
                                                    $conn->query("INSERT INTO living_expenses (name, category_id) VALUES ('$name', $cat_id)");
                                                }
                                            }
                                            
                                            // ---- DELETE ----
                                            if (isset($_GET['delete_category'])) {
                                                $id = (int)$_GET['delete_category'];
                                                $conn->query("DELETE FROM living_expanses_categories WHERE id = $id");
                                                echo "<script> window.location='verification_living_expanses.php'; </script>";
                                
                                            }
                                            
                                            if (isset($_GET['delete_item'])) {
                                                $id = (int)$_GET['delete_item'];
                                                $conn->query("DELETE FROM living_expenses WHERE id = $id");
                                                 echo "<script> window.location='verification_living_expanses.php'; </script>";
                                            }
                                            
                                            // ---- FETCH FOR EDITING ----
                                            $edit_category = null;
                                            $edit_item = null;
                                            
                                            if (isset($_GET['edit_category'])) {
                                                $id = (int)$_GET['edit_category'];
                                                $res = $conn->query("SELECT * FROM living_expanses_categories WHERE id = $id");
                                                if ($res->num_rows) $edit_category = $res->fetch_assoc();
                                            }
                                            
                                            if (isset($_GET['edit_item'])) {
                                                $id = (int)$_GET['edit_item'];
                                                $res = $conn->query("SELECT * FROM living_expenses WHERE id = $id");
                                                if ($res->num_rows) $edit_item = $res->fetch_assoc();
                                            }
                                        ?>
                                        
                                        <!-- Category Form -->
                                        <h5 class="mb-3"><?= $edit_category ? "Edit" : "Add" ?> Living Expanses Category</h5>
                                        <form method="POST" class="mb-4">
                                            <div class="form-row align-items-end">
                                                <div class="col-md-6">
                                                    <label>Category Name</label>
                                                    <input type="text" name="category_name" class="form-control" required value="<?= $edit_category['name'] ?? '' ?>">
                                                    <?php if ($edit_category): ?>
                                                        <input type="hidden" name="category_id" value="<?= $edit_category['id'] ?>">
                                                    <?php endif; ?>
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="submit" class="btn btn-<?= $edit_category ? 'warning' : 'primary' ?>">
                                                        <?= $edit_category ? 'Update' : 'Add' ?> Category
                                                    </button>
                                                </div>
                                                <?php if ($edit_category): ?>
                                                    <div class="col-md-2">
                                                        <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">Cancel</a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </form>
                                        
                                        <!-- Item Form -->
                                        <h5 class="mb-3"><?= $edit_item ? "Edit" : "Add" ?> Living Expanses Item</h5>
                                        <form method="POST" class="mb-4">
                                            <div class="form-row align-items-end">
                                                <div class="col-md-4">
                                                    <label>Item Name</label>
                                                    <input type="text" name="item_name" class="form-control" required value="<?= $edit_item['name'] ?? '' ?>">
                                                    <?php if ($edit_item): ?>
                                                        <input type="hidden" name="item_id" value="<?= $edit_item['id'] ?>">
                                                    <?php endif; ?>
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Select Category</label>
                                                    <select name="item_category" class="form-control" required>
                                                        <option value="">Select</option>
                                                        <?php
                                                        $cats = $conn->query("SELECT * FROM living_expanses_categories");
                                                        while ($cat = $cats->fetch_assoc()):
                                                            $selected = ($edit_item && $edit_item['category_id'] == $cat['id']) ? 'selected' : '';
                                                        ?>
                                                            <option value="<?= $cat['id'] ?>" <?= $selected ?>><?= htmlspecialchars($cat['name']) ?></option>
                                                        <?php endwhile; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="submit" class="btn btn-<?= $edit_item ? 'warning' : 'success' ?>">
                                                        <?= $edit_item ? 'Update' : 'Add' ?> Item
                                                    </button>
                                                </div>
                                                <?php if ($edit_item): ?>
                                                    <div class="col-md-2">
                                                        <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">Cancel</a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </form>
                                        
                                        <!-- Display Categories and Items -->
                                        <h4 class="mt-5">Living Expanses Categories & Items</h4>
                                        <div id="sortable-categories">
                                            <?php
                                            $categories = $conn->query("SELECT * FROM living_expanses_categories ORDER BY permanent_order ASC");
                                            while ($cat = $categories->fetch_assoc()):
                                                $cat_id = $cat['id'];
                                                $cat_name = htmlspecialchars($cat['name']);
                                                $items = $conn->query("SELECT * FROM living_expenses WHERE category_id = $cat_id ORDER BY name ASC");
                                            ?>
                                            <div class="card mb-3" data-cat_id="<?php echo $cat['id']; ?>">
                                                <div class="card-header d-flex justify-content-between align-items-center">
                                                    <strong><?= $cat_name ?></strong>
                                                    <div>
                                                        <?php 
                                                            if (userHasPermission($userId, 'Edit living Lender', $conn)){
                                                              ?>
                                                                <a href="?edit_category=<?= $cat_id ?>" class="btn btn-sm btn-warning">Edit</a>
                                                              <?php
                                                            }else{
                                                             ?>
                                                               <a href="#" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop" class="btn btn-sm btn-warning">Edit</a>
                                                             <?php
                                                            }
                                                        
                                                        ?>
                                                         <?php 
                                                            if (userHasPermission($userId, 'Delete living Lender', $conn)){
                                                              ?>
                                                                  <a href="?delete_category=<?= $cat_id ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete category and its items?')">Delete</a>
                                                              <?php
                                                            }else{
                                                             ?>
                                                                <a href="#" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop" class="btn btn-sm btn-danger" onclick="return confirm('Delete category and its items?')">Delete</a>
                                                         
                                                             <?php
                                                            }
                                                        
                                                        ?>
                                                     
                                                    </div>
                                                </div>
                                                <div class="card-body p-0">
                                                    <?php if ($items->num_rows > 0): ?>
                                                        <table class="table mb-0">
                                                            <thead class="thead-light">
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Item Name</th>
                                                                    <th style="width: 150px;">Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php $i = 1; while ($item = $items->fetch_assoc()): ?>
                                                                    <tr>
                                                                        <td><?= $i++ ?></td>
                                                                        <td><?= htmlspecialchars($item['name']) ?></td>
                                                                        <td>
                                                                            <?php 
                                                                                if (userHasPermission($userId, 'Edit Memorial Lender', $conn)){
                                                                                  ?>
                                                                                     <a href="?edit_item=<?= $item['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                                                                  <?php
                                                                                }else{
                                                                                 ?>
                                                                                   <a href="#" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop" class="btn btn-sm btn-warning">Edit</a>
                                                                                 <?php
                                                                                }
                                                                            ?>
                                                                            <?php 
                                                                                if (userHasPermission($userId, 'Delete Memorial Lender', $conn)){
                                                                                  ?>
                                                                                    <a href="?delete_item=<?= $item['id'] ?>" onclick="return confirm('Delete this item?')" class="btn btn-sm btn-danger">Delete</a>
                                                                                  <?php
                                                                                }else{
                                                                                 ?>
                                                                                    <a href="#" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop" class="btn btn-sm btn-danger" onclick="return confirm('Delete category and its   items?')">Delete</a>
                                                                                 <?php
                                                                                }
                                                                            ?>
                                                                        </td>
                                                                    </tr>
                                                                <?php endwhile; ?>
                                                            </tbody>
                                                        </table>
                                                    <?php else: ?>
                                                        <div class="p-3 text-muted">No items in this category.</div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endwhile; ?>
                                        </div>
        
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->

                    </div><!-- container -->

                   <?php include('inc/footer.php') ?>
                </div>
                <!-- end page content -->
            </div>
            <!--end page-wrapper-inner -->
        </div>
        <!-- end page-wrapper -->





   

    <?php include('inc/footer_links.php') ?>
    <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
    <script>
        $(function () {
            $("#sortable-categories").sortable({
                handle: ".card-header",
                placeholder: "ui-state-highlight",
                update: function () {
                    const orderedIds = [];
    
                    $('#sortable-categories .card').each(function (index) {
                        orderedIds.push($(this).data('cat_id'));
                    });
    
                    // Optional: Log the new order
                    console.log("New permanent order:", orderedIds);
    
                    // Send new order to PHP
                    $.ajax({
                        url: 'update_category_order.php',
                        method: 'POST',
                        data: { orderedIds: orderedIds,
                            table_name:'living_expanses_categories',
                        },
                        success: function (res) {
                            // alert("Permanent order updated successfully!");
                        },
                        error: function (err) {
                            alert("Error saving new order.");
                            console.error(err);
                        }
                    });
                }
            });
        });
    </script>
    <!-- Optional style -->
    <style>
        #sortable-categories  .card {
            cursor: move;
        }
        .cursor-grab {
            cursor:grab;
        }
    
        .ui-state-highlight {
            height: 80px;
            background-color: #f0f8ff;
            border: 2px dashed #007bff;
            margin-bottom: 15px;
        }
    </style>
    <script>
        $(document).ready(function(){
          $('.update_specialist_btn').on('click',function(e){
             e.preventDefault();
             alert();
            var modal_id = $(this).data('modal_id');
            alert('#s_specialist_'+modal_id);
            var s_specialist = $('#s_specialist_'+modal_id).val();
          
            if(s_specialist==0){
                $('#s_specialist_'+modal_id).css('border','1px solid red');
            }else{
                $('#s_specialist_'+modal_id).css('border','1px solid green');
                var type="assign_fund_raiser";
                  $.ajax({
                    url:"../inc/functions.php",
                    method:"post",
                    data:{
                        s_specialist:s_specialist,
                        modal_id:modal_id,
                        type:type
                    },
                    success:function(data){
                       if(data==1){
                           window.location='';
                       }else{
                           alert('Something went wrong!');
                             window.location='';
                       }
                    }
                })
            }
          });
            $('.reject_btn').on('click',function(e){
                e.preventDefault();
                var fundrais_id = $(this).data('fundrais_id');
                var resion =$('#Reason_'+fundrais_id).val();
                var type="reject_the_application";
                if(resion){
                    $.ajax({
                        url:"../inc/functions.php",
                        method:"post",
                        data:{
                            fundrais_id:fundrais_id,
                            resion:resion,
                            type:type
                        },
                        success:function(data){
                           if(data==1){
                               window.location='';
                           }else{
                               alert('Something went wrong!');
                                 window.location='';
                           }
                        }
                    })
                }else{
                    $('#Reason_'+fundrais_id).css('border',"1px solid red")
                }
            })
        })
    </script>
    </body>
</html>