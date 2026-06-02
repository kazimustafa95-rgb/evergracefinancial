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
                                        <h4 class="header-title mt-0 mb-3">Donations</h4>
                                        <div class="table-responsive">
                                            <table class="table table-hover mb-0" id="datatable-buttons">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th class="border-top-0">Application</th>
                                                        <th class="border-top-0">Fundraising For</th>
                                                        <th class="border-top-0">Total Bill</th>                                    
                                                        <th class="border-top-0">Donation</th>
                                                        <th class="border-top-0">date</th>
                                                        <th class="border-top-0">Donation By</th>
                                                        <!--<th class="border-top-0">Payment Method ID</th>-->
                                                        <th class="border-top-0">Transection ID</th>
                                                      
                                                    </tr><!--end tr-->
                                                </thead>
                                                <tbody>
                                                    <?php
                                                         if(userHasRole($userId,'User',$conn)){
                                                            $Q="SELECT * FROM `donations` where `user_id`='".$_SESSION['user']['id']."' order by `id` desc ";
                                                        }else{
                                                            $Q="SELECT * FROM `donations` where status!='0' order by `id` desc"; 
                                                        }
                                                    // echo $Q;
                                                    $re=mysqli_query($conn,$Q);
                                                    if(mysqli_num_rows($re)>0){
                                                        $i=1;
                                                        while($row=mysqli_fetch_assoc($re)){
                                                            ?>
                                                                 <tr>
                                                                    <td>
                                                                        <?php
                                                                             if(userHasRole($userId,'User',$conn)){
                                                                               ?>
                                                                                  <a href="view_fund_raiser.php?id=<?php echo $row['fundraiser_id']; ?>">
                                                                                   <?php echo str_pad(((int)$row['fundraiser_id']), 2, '0', STR_PAD_LEFT); ?>

                                                                                    </a>
                                                       
                                                                               <?php
                                                                            }else{
                                                                                if (userHasPermission($userId, 'View Fundraiser Details', $conn)){
                                                                                   ?>
                                                                                      <a href="view_fund_raiser.php?id=<?php echo $row['fundraiser_id']; ?>">
                                                                                       <?php echo str_pad(((int)$row['fundraiser_id']), 2, '0', STR_PAD_LEFT); ?>
                                                                                        </a>
                                                           
                                                                                   <?php
                                                                                }else{
                                                                                      ?>
                                                                                      <a href="#" data-toggle="tooltip" data-placement="top" title="Manager Access Only." style="opacity:0.6;cursor:no-drop">
                                                                                        <?php echo str_pad(((int)$row['fundraiser_id']), 2, '0', STR_PAD_LEFT); ?>
                                                                                        </a>
                                                           
                                                                                   <?php
                                                                                }
                                                                            }
                                                                        ?>
                                                                    </td>
                                                                    <td>
                                                                        
                                                                         <?php 
                                                                        $SQL="SELECT * FROM fund_raise_applications where id='".$row['fundraiser_id']."'";
                                                                        $rs=mysqli_query($conn,$SQL);
                                                                        $rows=mysqli_fetch_assoc($rs);
                                                                        
                                                                        ?>
                                                                        <?php echo $rows['fundraising_for']; ?>
                                                                    </td>
                                                                    <td>                                                                
                                                                        <?php echo "$".number_format($rows['target_amount']); ?>
                                                                    </td>
                                                                    <td><?php echo "$".number_format($row['donated_amount']); ?></td>
                                                                    <td><?php
                                                                            $formattedDate = date('m/d/y', strtotime($row['createDate']));
                                                                            echo $formattedDate;
                                                                        ?></td>  
                                                                    <td>
                                                                        
                                                                        <?php
                                                                            if($row['user_id']){
                                                                                $QQ="SELECT * FROM Users where id='".$row['user_id']."'";
                                                                                $reQ=mysqli_query($conn,$QQ);
                                                                                $rowsQ=mysqli_fetch_assoc($reQ);
                                                                                echo $rowsQ['fname']." ".$rowsQ['lname'];  
                                                                            }else{
                                                                                echo 'Guest';
                                                                            }
                                                                         ?>
                                                                    </td>
                                                                       <!--<td><?php echo $row['payment_id']; ?></td>  -->
                                                                       <td><?php echo $row['transection_id']; ?></td>  
                                                                
                                                                </tr>   <!--end tr-->
                                                            
                                                            <?php
                                                        }
                                                    }else{
                                                        ?>
                                                            <tr>
                                                                <td colspan="9" style="text-align:center;">No Record Available</td>
                                                            </tr>
                                                        <?php
                                                    }
                                            
                                                    ?>
                                               
                                                 
                                                                                          
                                                </tbody>
                                            </table> <!--end table-->                                               
                                        </div><!--end /div-->
                                    </div><!--end card-body-->
                                </div><!--end card-->
                            </div><!--end col-->
                        </div><!--end row-->

           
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