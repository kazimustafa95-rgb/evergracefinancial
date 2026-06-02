<?php if ($admin_page == "1") {
    include('../inc/site_info.php');
      include('../db/config.php');
} else {
    include('inc/site_info.php');
      include('db/config.php');
}

?>

<meta name="viewport" content="width=device-width, initial-scale=1.0" />
            <link rel="shortcut icon" href="assets/images/favicon.png?v=<?php echo rand(10000,20000); ?>">

<link rel="stylesheet" href="<?php if ($admin_page == "1") {
                                    echo '../';
                                } ?>assets/css/bootstrap.min.css">
<link rel="stylesheet" href="<?php if ($admin_page == "1") {
                                    echo '../';
                                } ?>assets/css/bootstrap-grid.min.css">
<link rel="stylesheet" href="<?php if ($admin_page == "1") {
                                    echo '../';
                                } ?>assets/css/style.css?v=<?php echo rand(012345,999999) ?>">
<!-- Comprehensive mobile pass — fluid responsive rules loaded site-wide. Loaded
     AFTER style.css so its rules win the cascade where needed. -->
<link rel="stylesheet" href="<?php if ($admin_page == "1") {
                                    echo '../';
                                } ?>assets/css/mobile-pass.css?v=<?php echo rand(012345,999999) ?>">
                                        <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/44.1.0/ckeditor5.css" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    #password_protected_wrapper {
        position: fixed;
        top: 0px;
        width: 100%;
        height: 100%;
        z-index: 111111;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
    }
    .iti{
        width: 100%;
    }
    .iti__selected-country{
        border-right: 1px solid #ced4da !important;
    }
    .form-text{
        color: #353535;
        font-family: var(--font-family);
font-size: 12px;
font-style: normal;
font-weight: 500;
line-height: normal;
    }
    
    .grid_image_wrapper img{
        height: 300px;
        object-fit: cover;
    }
    /* Dropdown menu ko hover par show karne ke liye */
.nav-item.dropdown:hover .dropdown-menu {
    display: block;
}

/* Dropdown toggle ko hover par active karne ke liye */
.nav-item.dropdown:hover > .nav-link {
   /* background-color: #f8f9fa; /* aapko apni website ke theme ke hisaab se color change karna hoga */
}
  .right_image{
         text-align: center;
     }
    .right_image img{
        width: 300px;
        height: 300px;
        
    }
.accordion-body {
    padding: 0rem 1.25rem 1rem;
}
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.2.1/build/css/intlTelInput.css">


    <script>
    // function checkPassword() {
    //     document.getElementById('password_protected_wrapper').style.display = 'none';
    //     let storedPassword = localStorage.getItem('passworddd');
    //     if (storedPassword) {
    //         // If password is already stored, open the website
    //         document.getElementById('password_protected_wrapper').style.display = 'none';
    //     } else {
    //         // Otherwise, ask for password
    //         let userPassword = prompt("Enter password to access the website:");
    //         if (userPassword === "123@321.com") {
    //             document.getElementById('password_protected_wrapper').style.display = 'block';
    //             // Save the password in localStorage if it matches
    //             localStorage.setItem('passworddd', userPassword);
    //             window.location.href = "index.php"; // Redirect to your website
    //         } else {
    //             alert("Incorrect password!");
    //             document.getElementById('password_protected_wrapper').style.display = 'block';
    //             window.location.href = "incorect_pass.php"; // Redirect to your website
    //         }
    //     }
    // }
    // window.onload = checkPassword;
</script>
        <!--<?php $userId=$_SESSION['user']['id']; ?>-->
        <?php
$userId = $_SESSION['user']['id'] ?? null;
?>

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