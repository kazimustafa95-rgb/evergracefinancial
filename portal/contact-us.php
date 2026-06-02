<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Dashboard | Evergrace</title>
        <?php include('inc/links.php'); ?>
        <?php
             if(userHasRole($userId,'User',$conn)){
               
            }else{
                if (userHasPermission($userId, 'View Donations', $conn)){
                  
                }else{
                    echo "<script> window.location='index.php'; </script>";
                }
            }
        ?>
    </head>

    <body>

        <!-- Top Bar Start -->
        <?php include('inc/topbar.php'); ?>
     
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
                                <a   data-toggle="tooltip" title="Profile" href="edit-user.php?id=<?php echo $_SESSION['user']['id'] ?>" class=""><i class="mdi mdi-account text-light"></i></a>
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Donations</a></li>
                                </ol>
                            </div>                                      
                        </div>
                    </div>
                </div>
                <!-- end page title end breadcrumb -->
            </div>
        </div>
        
        <div class="page-wrapper">
            <div class="page-wrapper-inner">

                <!-- Left Sidenav -->
                <?php include('inc/left_sidebar.php'); ?>
                <!-- end left-sidenav-->

                <!-- Page Content-->
                <div class="page-content">
                    <div class="container-fluid"> 

      

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body new-user order-list">
<h4 class="header-title mt-0 mb-3">Contact Queries</h4>
<div class="table-responsive">
  <table class="table table-hover mb-0" id="datatable-buttons">
    <thead class="thead-light">
      <tr>
        <th>#</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Message</th>
        <th>Submitted At</th>
      </tr>
    </thead>
    <tbody>
      <?php
        // Permission gate (adjust to your roles/permissions)
        $canViewContacts = false;
        if (userHasPermission($userId,'View Contacts',$conn)
            || userHasRole($userId,'Admin',$conn)
            || userHasRole($userId,'Manager',$conn)
            || userHasRole($userId,'User',$conn)) {
          $canViewContacts = true;
        }

        if(!$canViewContacts){
          echo '<tr><td colspan="7" class="text-center">You do not have permission to view contact queries.</td></tr>';
        } else {
          $Q = "SELECT id, first_name, last_name, email, phone, reason, submitted_at
                FROM contact_form
                ORDER BY id DESC";
          $re = mysqli_query($conn,$Q);

          if($re && mysqli_num_rows($re)>0){
            $i=1;
            while($r = mysqli_fetch_assoc($re)){
              $msgShort = mb_strimwidth(strip_tags($r['reason'] ?? ''), 0, 60, '...');
              $date = !empty($r['submitted_at']) ? date('m/d/y H:i', strtotime($r['submitted_at'])) : '';
              ?>
              <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($r['first_name'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($r['last_name'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($r['email'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($r['phone'] ?? ''); ?></td>
                <td title="<?php echo htmlspecialchars($r['reason'] ?? ''); ?>">
                  <?php echo htmlspecialchars($msgShort); ?>
                </td>
                <td><?php echo $date; ?></td>
              </tr>
              <?php
            }
          } else {
            echo '<tr><td colspan="7" class="text-center">No Record Available</td></tr>';
          }
        }
      ?>
    </tbody>
  </table>
</div>      </div><!-- end card-body -->
    </div><!-- end card -->
  </div><!-- end col -->
</div><!-- end row -->

           
                    </div><!-- container -->

                    <?php include('inc/footer.php') ?>
                </div>
                <!-- end page content -->
            </div>
        </div>
        <!-- end page-wrapper -->

      <?php include('inc/footer_links.php');
      




           if($_SESSION['user']['role']=='admin'){
             
                $sql = "SELECT DATE(createDate) AS date, COUNT(*) AS user_count 
                        FROM Users 
                        WHERE createDate >= CURDATE() - INTERVAL 7 DAY
                         AND role = 'user'
                        GROUP BY DATE(createDate)
                        ORDER BY DATE(createDate) ASC";
           }
            if($_SESSION['user']['role']=='user'){

                $sql = "SELECT DATE(createDate) AS date, COUNT(*) AS user_count 
                        FROM fund_raise_applications 
                        WHERE createDate >= CURDATE() - INTERVAL 7 DAY
                         AND user_id = '".$_SESSION['user']['id']."'
                        GROUP BY DATE(createDate)
                        ORDER BY DATE(createDate) ASC";
           }


$result = $conn->query($sql);

// Create an array for the last 7 days
$last_seven_days = [];
for ($i = 6; $i >= 0; $i--) {
    $last_seven_days[] = date('Y-m-d', strtotime("-$i days"));
}

// Initialize the data array
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'x' => $row['date'],  // Date in 'Y-m-d' format
        'y' => (int) $row['user_count']  // User count
    ];
}

// Create a new array that ensures all 7 days are included, even if the count is 0
$final_data = [];
foreach ($last_seven_days as $date) {
    $found = false;
    foreach ($data as $entry) {
        if ($entry['x'] === $date) {
            $final_data[] = $entry;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $final_data[] = ['x' => $date, 'y' => 0];  // Add 0 if no user data for this date
    }
}
?>

<script>
var count_users = {
    chart: {
        type: 'area',
        height: 80,
        sparkline: {
            enabled: true
        },
    },
    stroke: {
        curve: 'smooth',
        width: 2
    },
    fill: {
        opacity: 0.05,
    },
    series: [{
        name: 'Users',  // Setting the name for the series
        data: <?php echo json_encode($final_data); ?>  // PHP-generated JSON data
    }],
    yaxis: {
        min: 0
    },
    colors: ['#fbb624'],
}

new ApexCharts(document.querySelector("#count_users"), count_users).render();
</script>

      <?php 
      



           if($_SESSION['user']['role']=='admin'){
             
                $sql = "SELECT DATE(createDate) AS date, COUNT(*) AS user_count 
                        FROM Users 
                        WHERE createDate >= CURDATE() - INTERVAL 7 DAY
                         AND role = 'user'
                        GROUP BY DATE(createDate)
                        ORDER BY DATE(createDate) ASC";
           }
            if($_SESSION['user']['role']=='user'){

                 $sql = "SELECT DATE(createDate) AS date, COUNT(*) AS user_count 
                        FROM fund_raise_applications 
                        WHERE createDate >= CURDATE() - INTERVAL 7 DAY
                         AND user_id = '".$_SESSION['user']['id']."'
                          AND status='0'
                        GROUP BY DATE(createDate)
                        ORDER BY DATE(createDate) ASC";
           }


$result = $conn->query($sql);

// Create an array for the last 7 days
$last_seven_days = [];
for ($i = 6; $i >= 0; $i--) {
    $last_seven_days[] = date('Y-m-d', strtotime("-$i days"));
}

// Initialize the data array
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'x' => $row['date'],  // Date in 'Y-m-d' format
        'y' => (int) $row['user_count']  // User count
    ];
}

// Create a new array that ensures all 7 days are included, even if the count is 0
$final_data = [];
foreach ($last_seven_days as $date) {
    $found = false;
    foreach ($data as $entry) {
        if ($entry['x'] === $date) {
            $final_data[] = $entry;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $final_data[] = ['x' => $date, 'y' => 0];  // Add 0 if no user data for this date
    }
}
?>

<script>
var count_users1 = {
    chart: {
        type: 'area',
        height: 80,
        sparkline: {
            enabled: true
        },
    },
    stroke: {
        curve: 'smooth',
        width: 2
    },
    fill: {
        opacity: 0.05,
    },
    series: [{
        name: 'Users',  // Setting the name for the series
        data: <?php echo json_encode($final_data); ?>  // PHP-generated JSON data
    }],
    yaxis: {
        min: 0
    },
    colors: ['#fbb624'],
}

new ApexCharts(document.querySelector("#apex_column123"), count_users1).render();
</script>
<script>
    $(document).ready(function(){
      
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
                           window.location='?status=true';
                       }else{
                           alert('Something went wrong!');
                             window.location='?status=false';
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