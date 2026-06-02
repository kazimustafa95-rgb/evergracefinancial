<div class="topbar">
             <!-- Navbar -->
             <nav class="navbar-custom">

                <!-- LOGO -->
                <div class="topbar-left">
                    <a href="index.php" class="logo">
                        <!--<span>-->
                        <!--    <img src="assets/images/logo-sm.png" alt="logo-small" class="logo-sm">-->
                        <!--</span>-->
                        <span>
                            <img src="../assets/images/logo.svg" alt="logo-large" class="logo-xxl logo-sm">
                        </span>
                    </a>
                </div>
    
                <ul class="list-unstyled topbar-nav float-right mb-0">



                    <li class="dropdown">
                        <a class="nav-link dropdown-toggle waves-effect waves-light nav-user" data-toggle="dropdown" href="#" role="button"
                            aria-haspopup="false" aria-expanded="false">
                            <?php 
                                if($_SESSION['user']['image']){
                                    ?>
                                        <img src="assets/images/users/<?php echo $_SESSION['user']['image']; ?>" alt="user" class="rounded-circle"/>
                                    <?php
                                }else{
                                    ?>
                                        <img src="assets/images/users/user-4.jpg" alt="user" class="rounded-circle"/>
                                    <?php
                                }
                            ?>

                            <span class="ml-1 nav-user-name hidden-sm"> <i class="mdi mdi-chevron-down"></i> </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="edit-user.php?id=<?php echo $_SESSION['user']['id'] ?>"><i class="dripicons-user text-muted mr-2"></i> Profile</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="reset-password.php"><i class="dripicons-user text-muted mr-2"></i> Reset Password</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="general-settings.php"><i class="dripicons-gear text-muted mr-2"></i> Settings</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="logout.php"><i class="dripicons-exit text-muted mr-2"></i> Logout</a>
                        </div>
                    </li>
                </ul>
    
                <ul class="list-unstyled topbar-nav mb-0">
                        
                    <li>
                        <button class="button-menu-mobile nav-link waves-effect waves-light">
                            <i class="mdi mdi-menu nav-icon"></i>
                        </button>
                    </li>

                    <li class="hide-phone app-search">
                        <form role="search" class="">
                            <input type="text" id="tableSearch" placeholder="Search..." class="form-control">
                            <a href=""><i class="fas fa-search"></i></a>
                        </form>
                    </li>
                    
                </ul>

            </nav>
            <!-- end navbar-->
        </div>

        <script>
            document.getElementById("tableSearch").addEventListener("keyup", function () {
                let filter = this.value.toLowerCase();
                let table = document.getElementById("datatable-buttons");
                let tr = table.getElementsByTagName("tr");

                for (let i = 1; i < tr.length; i++) { // skip header
                    let tds = tr[i].getElementsByTagName("td");
                    let found = false;

                    for (let j = 0; j < tds.length; j++) {
                        let text = tds[j].textContent || tds[j].innerText;

                        if (text.toLowerCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }

                    tr[i].style.display = found ? "" : "none";
                }
            });
        </script>