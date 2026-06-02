<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Evergrace</title>
        <?php include('inc/links.php') ?>
        <?php
            //  if(userHasRole($userId,'User',$conn)){
               
            // }else{
            //     if (userHasPermission($userId, 'View Fundraisers', $conn)){
                  
            //     }else{
            //         echo "<script> window.location='index.php'; </script>";
            //     }
            // }
        ?>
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Creditors</a></li>
                        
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
                                                if (isset($_POST['submit_lender'])) {
                        
                                                    $company_name = $_POST['company_name'];
                                                    $address = $_POST['address'];
                                                    $phone = $_POST['phone'];
                                                    $email = $_POST['email'];
                                                    $Lender_Type = $_POST['lender_type'];
                                                             $note = $_POST['note'];
                                                    $lander_focus='';
                                                    if($Lender_Type=='Medical'){
                                                        $lander_focus = $_POST['lender_type_medical'];
                                                    }
                                                    if($Lender_Type=='Memorial'){
                                                        $lander_focus = $_POST['lender_type_memorial'];
                                                    }
                                                    if($Lender_Type=='Living Expenses'){
                                                        $lander_focus = $_POST['lender_type_Living_Expenses'];
                                                    }
                                                    $added_by = $_SESSION['user']['id'];
                                                    $status = 1;
                                                
                                                    // Escape inputs to prevent SQL injection
                                                    $company_name = mysqli_real_escape_string($conn, $company_name);
                                                    $address = mysqli_real_escape_string($conn, $address);
                                                    $phone = mysqli_real_escape_string($conn, $phone);
                                                    $email = mysqli_real_escape_string($conn, $email);
                                                
                                                     $sql = "INSERT INTO company_verifications 
                                                            (company_name, address, phone, email, added_by, status, Lender_Type, Lender_Focus, note)
                                                            VALUES ('$company_name', '$address', '$phone', '$email', '$added_by', '$status', '$Lender_Type', '$lander_focus', '$note')";
                                                
                                                    if (mysqli_query($conn, $sql)) {
                                                        echo "<script> window,location=''; </script>";
                                                    } else {
                                                        echo "Error: " . mysqli_error($conn);
                                                    }
                                                
                                                }
                                                                                    
                                                if (isset($_POST['update_lender']) && isset($_GET['id'])) {
                                                    include 'db_connection.php'; // if not already included
                                                    session_start();
                                                
                                                    $id = intval($_GET['id']);
                                                
                                                    $company_name = $_POST['company_name'];
                                                    $address = $_POST['address'];
                                                    $phone = $_POST['phone'];
                                                    $email = $_POST['email'];
                                                    $added_by = $_SESSION['user']['id'];
                                                        $Lender_Type = $_POST['lender_type'];
                                                    $lander_focus='';
                                                    if($Lender_Type=='Medical'){
                                                        $lander_focus = $_POST['lender_type_medical'];
                                                    }
                                                    if($Lender_Type=='Memorial'){
                                                        $lander_focus = $_POST['lender_type_memorial'];
                                                    }
                                                    if($Lender_Type=='Living Expenses'){
                                                        $lander_focus = $_POST['lender_type_Living_Expenses'];
                                                    }
                                                     $note = $_POST['note'];
                                                    // Escape input
                                                    $company_name = mysqli_real_escape_string($conn, $company_name);
                                                    $address = mysqli_real_escape_string($conn, $address);
                                                    $phone = mysqli_real_escape_string($conn, $phone);
                                                    $email = mysqli_real_escape_string($conn, $email);
                                                
                                                     $sql = "UPDATE company_verifications SET 
                                                            company_name = '$company_name',
                                                            address = '$address',
                                                            phone = '$phone',
                                                            email = '$email',
                                                            added_by = '$added_by',
                                                            Lender_Type = '$Lender_Type',
                                                            Lender_Focus = '$lander_focus',
                                                            note = '$note'
                                                            WHERE id = '$id'";
                                                
                                                    if (mysqli_query($conn, $sql)) {
                                                        echo "<script>window.location='';</script>"; // redirect after update
                                                    } else {
                                                        echo "Error updating record: " . mysqli_error($conn);
                                                    }
                                                
                                                    mysqli_close($conn);
                                                }


                                                if(isset($_GET['id'])){
                                                    $id=$_GET['id'];
                                                    $Q=$conn->prepare("SELECT * FROM company_verifications where id = ?");
                                                    $Q->bind_param('i',$id);
                                                    $Q->execute();
                                                    $result=$Q->get_result();
                                                    $details=$result->fetch_Assoc();
                                       
                                                }
                                                if(userHasRole($userId,'admin',$conn) || userHasRole($userId,'Executive',$conn) || userHasRole($userId,'Manager',$conn)){
                                                      
                                                      ?>
                                                       <h3 class="mt-0 bold">Add Creditors (Verified)</h3>
                                                        <!-- Form Start -->
                                                            <form action="" method="POST">
                                                                <div class="form-group">
                                                                    <label for="company_name">Company Name</label>
                                                                    <input type="text" class="form-control" name="company_name" <?php if($details){  ?> value="<?php echo $details['company_name']; ?>"  <?php  } ?> required>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="company_name">Creditor Type</label>
                                                                    <select type="text" class="form-control" name="lender_type" id="lender_type"  required>
                                                                        <option value="Medical" <?php if($details){ if($details['Lender_Type']=='Medical'){ echo 'selected'; } } ?>>Medical</option>
                                                                        <option value="Memorial"  <?php if($details){ if($details['Lender_Type']=='Memorial'){ echo 'selected'; } } ?>>Memorial</option>
                                                                        <option value="Living Expenses" <?php if($details){ if($details['Lender_Type']=='Living Expenses'){ echo 'selected'; } } ?>>Living Expenses</option>
                                                                    </select>
                                                                </div>
                                                                  <div class="form-group" id="medical_lender_focus">
                                                                    <label for="company_name">Creditor Focus</label>
                                                                    <select type="text" class="form-control" name="lender_type_medical" required>
                                                                        <?php
                                                                        $Q="SELECT * FROM `medical_items`";
                                                                        $re=mysqli_query($conn,$Q);
                                                                        while($rowss=mysqli_fetch_assoc($re)){
                                                                            if($rowss['name']==$details['Lender_Focus']){
                                                                               ?>
                                                                             <option value="<?php echo $rowss['name']; ?>" selected><?php echo $rowss['name']; ?></option>
                                                                            <?php 
                                                                            }else{
                                                                                ?>
                                                                             <option value="<?php echo $rowss['name']; ?>" selected><?php echo $rowss['name']; ?></option>
                                                                            <?php 
                                                                            }
                                                                            
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                                <div class="form-group" id="Memorial_lender_focus" style="display: none;">
                                                                    <label for="company_name">Creditor Focus</label>
                                                                    <select type="text" class="form-control" name="lender_type_memorial" >
                                                                           <?php
                                                                        $Q="SELECT * FROM `memorial`";
                                                                        $re=mysqli_query($conn,$Q);
                                                                        while($rowss=mysqli_fetch_assoc($re)){
                                                                            if($rowss['name']==$details['Lender_Focus']){
                                                                               ?>
                                                                             <option value="<?php echo $rowss['name']; ?>" selected><?php echo $rowss['name']; ?></option>
                                                                            <?php 
                                                                            }else{
                                                                                ?>
                                                                             <option value="<?php echo $rowss['name']; ?>" selected><?php echo $rowss['name']; ?></option>
                                                                            <?php 
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                                <div class="form-group" id="Living_Expenses_lender_focus" style="display: none;">
                                                                    <label for="company_name">Creditor Focus</label>
                                                                    <select type="text" class="form-control" name="lender_type_Living_Expenses" >
                                                                           <?php
                                                                        $Q="SELECT * FROM `living_expenses`";
                                                                        $re=mysqli_query($conn,$Q);
                                                                        while($rowss=mysqli_fetch_assoc($re)){
                                                                           if($rowss['name']==$details['Lender_Focus']){
                                                                               ?>
                                                                             <option value="<?php echo $rowss['name']; ?>" selected><?php echo $rowss['name']; ?></option>
                                                                            <?php 
                                                                            }else{
                                                                                ?>
                                                                             <option value="<?php echo $rowss['name']; ?>" selected><?php echo $rowss['name']; ?></option>
                                                                            <?php 
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="address">Address</label>
                                                                    <textarea class="form-control" name="address" rows="2"  required><?php if($details){   echo $details['address'];   } ?></textarea>
                                                                </div>
                                        
                                                                <div class="form-group">
                                                                    <label for="phone">Phone</label>
                                                                    <input type="text" class="form-control" name="phone" <?php if($details){  ?> value="<?php echo $details['phone']; ?>"  <?php  } ?> required>
                                                                </div>
                                        
                                                                <div class="form-group">
                                                                    <label for="email">Email</label>
                                                                    <input type="email" class="form-control" name="email" <?php if($details){  ?> value="<?php echo $details['email']; ?>"  <?php  } ?> required>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="email">Note</label>
                                                                    <textarea class="form-control" name="note"><?php if($details){  ?> <?php echo $details['note']; ?>  <?php  } ?> </textarea>
                                                                </div>
                                                                <!-- Hidden fields for metadata -->
                                                                <input type="hidden" name="status" value="1">
                                        
                                                                <button type="submit" class="btn btn-primary mt-3" <?php if($details){  ?> name="update_lender"  <?php  }else{ ?> name="submit_lender" <?php } ?> ><?php if($details){  ?> Update  <?php  }else{ ?> Submit <?php } ?></button>
                                                                <?php if($details){  ?> <a  class="btn btn-secondary mt-3" href="lenders.php">Add New</a>  <?php  }?>
                                                            </form>
                                                            <!-- Form End -->
                                                      <?php
                                                }else{
                                                   
                                                }
                                            ?>
                                            
                                            
                           
                    
                                        <hr>
                                        <style>
                                            .table thead tr th{
                                                font-size:14px !important;
                                            }
                                        </style>
                                        <!-- Lenders Table Start -->
                                        <h4 class="mt-4">All Creditors  (Verified)</h4>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped mt-3" id="datatable-buttons">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Company Name</th>
                                                        <th>Creditor Type</th>
                                                        <th>Creditor Focus</th>
                                                        <th>Address</th>
                                                        <th>Phone</th>
                                                        <th>Email</th>
                                                        <th>Created At</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    include 'db_connection.php';
                                                    $sql = "SELECT * FROM company_verifications where status = '1' ORDER BY created_at DESC";
                                                    $result = $conn->query($sql);
                                                    $i = 1;
                    
                                                    if ($result->num_rows > 0) {
                                                        while ($row = $result->fetch_assoc()) {
                                                            echo "<tr>
                                                                <td>{$i}</td>
                                                                <td>{$row['company_name']}</td>
                                                                <td>{$row['Lender_Type']}</td>
                                                                <td>{$row['Lender_Focus']}</td>
                                                                <td>{$row['address']}</td>
                                                                <td>{$row['phone']}</td>
                                                                <td>{$row['email']}</td>
                                                                <td>" . date('d/m/Y', strtotime($row['created_at'])) . "</td>";
                                                                  
                                                                if($row['status']==0){
                                                                    ?>
                                                                   <td><span class="badge badge-danger">Pending</span></td> 
                                                                    <?php
                                                                } 
                                                                    if($row['status']==2){
                                                                    ?>
                                                                    <td><span class="badge badge-warning">Rejected</span></td>
                                                                    <?php
                                                                }  
                                                                    if($row['status']==1){
                                                                    ?>
                                                                    <td><span class="badge badge-warning">Approved</span></td>
                                                                    <?php
                                                                }  
                                                            ?>
                                                                <td> 
                                                                    <div class="d-flex align-items-center" style="gap:5px;">
                                                                        <a href="view-lender.php?id=<?php echo $row['id']; ?>" class="btn btn-warning text-white" data-toggle="tooltip" data-placement="top" title="View Creditor">
                                                                            <i class="fa fa-eye"></i>
                                                                        </a>
                                                                        <?php 
                                                                            if (userHasPermission($userId, 'Delete Creditor', $conn)){
                                                                                ?>
                                                                                   <a href="delete.php?table=company_verifications&page=lenders&id=<?php echo $row['id']; ?>"  onclick="return confirm('Are you sure you want to delete this Creditor?');" class="d-none btn btn-danger waves-effect waves-light delete_user"  data-toggle="tooltip" data-placement="top" title="Delete Creditor">
                                                                                        <i class="mdi mdi-trash-can-outline text-white"></i>
                                                                                    </a>
                                                                                <?php
                  
                                                                            }else{
                                                                              
                                                                            }
                                                                        ?>
                                                                        <?php 
                                                                            if (userHasPermission($userId, 'Status Change Creditor', $conn)){
                                                                                ?>
                                                                                        <a href='change_status.php?id=<?php echo $row['id']; ?>&status=1&page=lenders'   data-toggle="tooltip" data-placement="top" title="Status Change" class='btn btn-sm btn-success update_lander_status' data-lid=<?php echo $row['id'];  ?>>    <i class="mdi mdi-pan-right text-white"></i> </a>
                                                                   
                                                                                <?php
                  
                                                                            }else{
                                                                              
                                                                            }
                                                                        ?>
                                                                        <a href="lenders.php?id=<?php echo $row['id']; ?>"  class="btn btn-primary waves-effect waves-light delete_user"  data-toggle="tooltip" data-placement="top" title="Edit Creditor">
                                                                            <i class="mdi mdi-pencil-outline text-white"></i>
                                                                        </a>
                                                                   </div>
                                                                </td>
                                                              </tr>
                                                            <?php
                                                          
                                                            $i++;
                                                        }
                                                    } else {
                                                      
                                                    }
                                            
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- Lenders Table End -->
                    
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                   <?php include('inc/footer.php') ?>



                </div>
                <!-- end page content -->
            </div>
            <!--end page-wrapper-inner -->
        </div>
        <!-- end page-wrapper -->


        <div class="modal fade" id="notesModal" tabindex="-1" role="dialog">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header"><h5 class="modal-title">Creditor Notes</h5></div>
              <div class="modal-body">
                <textarea id="newNote" class="form-control" placeholder="Write a new note..."></textarea>
                <button id="addNote" class="btn btn-success mt-2">Add Note</button>
                <hr>
                <div id="notesList"></div>
              </div>
            </div>
          </div>
        </div>



        <div class="modal fade" id="cahnge_status_modal" tabindex="-1" role="dialog">
          <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
              <div class="modal-header"><h5 class="modal-title">Update Status</h5></div>
              <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <input type="text" id="Lender_id" hidden>
                        <select id="select_new_status" class="form-control">
                            <option value="NILL" selected>---SELECT STATUS---</option>
                            <option value="0">Pedding</option>
                              <option value="1">Verified</option>
                              <option value="2">Reject</option>
                        </select>
                        <p class="pt-5" id="msg__update_lander">Status Updated Successfully! Please wait...</p>
                    </div>
                    
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="Update_status_modal">Save changes</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              </div>
            </div>
          </div>
        </div>


   

    <?php include('inc/footer_links.php') ?>
<script>
    $('#msg__update_lander').hide();
    
    $(document).on('click', '.update_lander_status', function (e) {
        e.preventDefault();
    
                var LID = $(this).data('lid');
                $('#Lender_id').val(LID);
                $('#cahnge_status_modal').modal('show');
    });

    $('#Update_status_modal').on('click',function(e){
        e.preventDefault();
         var LID =$('#Lender_id').val();
        var status = $('#select_new_status').val();
    
        if (status === 'NILL') {
            $('#select_new_status').css('border', '1px solid red');
        } else {
            $('#select_new_status').css('border', '');
            $('#msg__update_lander').show();
    
            setTimeout(function () {
                window.location = 'change_status.php?id=' + LID + '&status=' + status + '&page=lenders';
            }, 2000);
        }
    })
    let selectedLenderId = 0;

$('#notesModal').on('show.bs.modal', function(e) {
    selectedLenderId = $(e.relatedTarget).data('id');
    fetchNotes();
});

function fetchNotes() {
    $.ajax({
        url:"get_notes.php",
        method:"post",
        data:{lender_id:selectedLenderId},
        success:function(data){
            console.log(data);
              $('#notesList').html(data);
        }
    })
}

$('#addNote').on('click', function() {
    const note = $('#newNote').val();
    if (!note) return;
    $.post('add_note.php', { lender_id: selectedLenderId, note }, function(data) {
                console.log(data)
        $('#newNote').val('');
        
        fetchNotes();
    });
});

function deleteNote(id) {
    if (!confirm("Delete this note?")) return;
    $.post('delete_note.php', { id }, function() {
        fetchNotes();
    });
}

$(document).ready(function () {
    // Hide all focus fields initially
    $('#medical_lender_focus, #Memorial_lender_focus, #Living_Expenses_lender_focus').hide();

    // On lender_type change
    $('#lender_type').on('change', function () {
        const value = $(this).val();

        // Hide all and remove required
        $('#medical_lender_focus, #Memorial_lender_focus, #Living_Expenses_lender_focus')
            .hide()
            .find('select').prop('required', false);

        // Show selected and make required
        if (value === 'Medical') {
            $('#medical_lender_focus').show().find('select').prop('required', true);
        } else if (value === 'Memorial') {
            $('#Memorial_lender_focus').show().find('select').prop('required', true);
        } else if (value === 'Living Expenses') {
            $('#Living_Expenses_lender_focus').show().find('select').prop('required', true);
        }
    });

    // Trigger on load if needed
    $('#lender_type').trigger('change');
});
</script>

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