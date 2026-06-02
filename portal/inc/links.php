        <?php
  
        include('../db/config.php');
        ?>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A premium admin dashboard template by themesbrand" name="description" />
        <meta content="Mannatthemes" name="author" />

        <!-- App favicon -->
            <link rel="shortcut icon" href="../assets/images/favicon.png?v=<?php echo rand(10000,99999) ?>">


        <link href="assets/plugins/jvectormap/jquery-jvectormap-2.0.2.css" rel="stylesheet">
        <link href="assets/plugins/ticker/jquery.jConveyorTicker.css" rel="stylesheet" type="text/css" />
        <link href="assets/plugins/dropify/css/dropify.min.css" rel="stylesheet">
        <!-- App css -->
         
        <!-- DataTables -->
        <link href="assets/plugins/datatables/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/plugins/datatables/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <!-- Responsive datatable examples -->
        <link href="assets/plugins/datatables/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" /> 

        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/icons.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/metismenu.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/style.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/colors.css" rel="stylesheet" type="text/css" />
        <style>
            @media (max-width: 1024px) {
                .topbar .topbar-left {
                    width: 90px;
                }
            }
            .sidebar-user img.img-thumbnail {
                height: 64px;
                width:64px;
                /*object-fit: contain;*/
            }
            .fro_profile .fro_profile-main .fro_profile-main-pic, .fro_profile .fro_profile-main .fro_profile-main-pic img {
                width: 128px;
               height: 128px;
             /*object-fit: contain;*/
            }
          
            .table thead tr th {
                font-weight: 500;
                color: #6c757d;
                font-size: 16px;
            }
            .dt-button-collection {
                z-index: 1055 !important; /* Higher than modal-backdrop or other overlays */
            }
            
            .dt-button-background{
                display: none !important;
            }
        </style>
        <style>
            /* Ensure dropdown is not fullscreen or modal-like */
            .dt-button-collection {
                position: absolute !important;
                background-color: white !important;
                border: 1px solid #ccc;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
                z-index: 9999 !important;
            }
        
            /* Fix backdrop issue (disable any full-page overlay effect) */
            body.dt-button-collection-open {
                pointer-events: auto !important;
                overflow: auto !important;
            }
            .buttons-columnVisibility{
                   display: flex;
                align-items: center;
                gap: 15px;
                flex-direction: row-reverse;
                justify-content: flex-end;
            }
            .dt-button-collection .active:after{
                content:'\2713';
                color: #51C879;
                font-size:14px;
            }
            .page-wrapper .page-wrapper-inner{
                padding:0px 5px;
            }
            
            @media (max-width: 1268px) {
                .left-sidenav {
                    position: fixed;
                    top: $topbar-height;
                    overflow-y: auto;
                    z-index: 998;
                    bottom: 0;
                    .left-sidenav-menu{
                        margin-top: $topbar-height;
                    }
                }
                .page-content {
                    min-height: 100vh;
                    margin-top: 20px;
                }
                .app-search{
                    display: none;
                }
                .page-wrapper {
                    .page-wrapper-inner{
                        padding: 0;
                    }
                }
                
                .sidebar-user{
                    display: none;
                }
                
                .page-wrapper-img{
                    min-height: auto;
                }
                .left-sidenav{
                        min-width: 210px;
                }
                
            }
             @media (max-width: 1500px) {
                .left-sidenav{
                    min-width: 210px;
                }
                body{
                    font-size: 13px;
                }
                .table thead tr th {
                    font-size: 13px;
                }
             }
        </style>
        <?php $userId=$_SESSION['user']['id']; ?>
        <?php
        function userHasPermission($userId, $permissionName, $conn) {
            $query = "
                SELECT 1
                FROM Users u
                JOIN roles r ON u.role_id = r.id
                JOIN role_permissions rp ON r.id = rp.role_id
                JOIN permissions p ON rp.permission_id = p.id
                WHERE u.id = ? AND p.permission_name = ?
                LIMIT 1
            ";
        
            $stmt = $conn->prepare($query);
            $stmt->bind_param("is", $userId, $permissionName);
            $stmt->execute();
            $stmt->store_result();
        
            return $stmt->num_rows > 0;
        }
        function userHasRole($userId, $roleName, $conn) {
            $query = "
                SELECT 1
                FROM Users u
                JOIN roles r ON u.role_id = r.id
                WHERE u.id = ? AND r.role_name = ?
                LIMIT 1
            ";
        
            $stmt = $conn->prepare($query);
            $stmt->bind_param("is", $userId, $roleName);
            $stmt->execute();
            $stmt->store_result();
        
            return $stmt->num_rows > 0;
        }
        
        ?>