<?php
// 1) Fetch JSON
$slug = 'main';
$stmt = $conn->prepare('SELECT items_json FROM nav_menus WHERE slug=? LIMIT 1');
$stmt->bind_param('s', $slug);
$stmt->execute();
$stmt->bind_result($items_json);
$found = $stmt->fetch();
$stmt->close();
// echo"<pre>"; print_r($items_json); die();
$data = $found ? json_decode($items_json, true) : ['items' => []];
$items = isset($data['items']) && is_array($data['items']) ? $data['items'] : [];
// 2) Tiny helpers
function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

if(!isset($pge)){
    $pge = 0;
}
?>

<style>
    #Fundraiser_loader_wrapper{
        position: fixed;
        top: 0px;
        left:0px;
        width:100%;
        height: 100%;
        z-index: 111111;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.6);
        backdrop-filter: blur(5px);
    }
    .loader {
        display: block;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        position: relative;
        animation: rotate 1s linear infinite
      }
      .loader::before , .loader::after {
        content: "";
        box-sizing: border-box;
        position: absolute;
        inset: 0px;
        border-radius: 50%;
        border: 5px solid #50C878;
        animation: prixClipFix 2s linear infinite ;
      }
      .loader::after{
        border-color: #3C6E71;
        animation: prixClipFix 2s linear infinite , rotate 0.5s linear infinite reverse;
        inset: 6px;
      }

      @keyframes rotate {
        0%   {transform: rotate(0deg)}
        100%   {transform: rotate(360deg)}
      }

      @keyframes prixClipFix {
          0%   {clip-path:polygon(50% 50%,0 0,0 0,0 0,0 0,0 0)}
          25%  {clip-path:polygon(50% 50%,0 0,100% 0,100% 0,100% 0,100% 0)}
          50%  {clip-path:polygon(50% 50%,0 0,100% 0,100% 100%,100% 100%,100% 100%)}
          75%  {clip-path:polygon(50% 50%,0 0,100% 0,100% 100%,0 100%,0 100%)}
          100% {clip-path:polygon(50% 50%,0 0,100% 0,100% 100%,0 100%,0 0)}
      }
      
    #header_search_wrapper{
    background: #fff;
    position: absolute;
    width:100%;
    }
    #header_search_wrapper a{
        color:#447476;
        text-decoration: none;
    }
    #header_search_wrapper p{
        color:#447476;
        padding: 5px 10px;
        margin:0px;
    }
    #header_search_wrapper p:hover{
        background:#FACC15;
        color:#000;
    }
    
    
        /* Normal state */
    .navbar-nav .nav-link {
        padding: 8px 14px;
        border-radius: 8px;
        font-weight: 400;
        border: 2.5px solid transparent;   
        transition: color 0.25s ease, border-color 0.25s ease;
    }
    
    .navbar-nav .nav-link:hover {
        border-color: #facc15;
        color: #facc15;
        font-weight: 600!important;
    }
    
    


    
</style>

<div id="Fundraiser_loader_wrapper">
    <span class="loader"></span>
</div>

<!--<div id="password_protected_wrapper">-->
<!--    <h1>Authentication Required!</h1>-->
<!--</div>-->
<header id="main_header">
    <div class="container-xl">
        <div class="row align-items-center">
            <div class="col-xxl-2 col-xl-2 col-lg-2  col-md-2 col-sm-4 col-12">
                <div class="logo_wrapper">
                    <a href="<?php if ($admin_page == "1") {
                            echo '../';
                        } ?>index.php">
                        <img src="<?php if ($admin_page == "1") {
                            echo '../';
                        } ?>assets/images/logo.svg" alt="" class="main-logo">
                    </a>
                </div>
            </div>
            <div class="col-xxl-8 col-xl-8 col-lg-8 col-md-8 col-sm-5 col-6 ">
                <nav class="navbar navbar-expand-lg ">
                    <div class="container-fluid gx-0 justify-content-sm-end">
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="fa-solid fa-bars"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-center">
                                <?php foreach ($items as $menuKey => $item): ?>
                                    <?php if ($item['type'] === 'link'): ?>
                                        <li class="nav-item">
                                            <a class="nav-link" href="<?= h($item['url'] ?? '') ?>"><?= h($item['label'] ?? '') ?></a>
                                        </li>
                                    <?php elseif ($item['type'] === 'dropdown'): ?>
                                        <?php $children = isset($item['children']) && is_array($item['children']) ? $item['children'] : []; ?>
                                        <li class="nav-item dropdown">
                                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown<?= $menuKey ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <?= h($item['label'] ?? '') ?>
                                            </a>
                                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown<?= $menuKey ?>" style="background: #fffbf7;">
                                                <?php foreach ($children as $ch): ?>
                                                    <li><a class="dropdown-item" href="<?= h($ch['url'] ?? '') ?>"><?= h($ch['label'] ?? '') ?></a></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </li>
                                    <?php elseif ($item['type'] === 'search'): ?>
                                        <li class="nav-item search_form_menu_link" style="position:relative;">
                                            <form class="d-flex mb-0">
                                                <input class="form-control me-2" type="text" placeholder="<?= h($item['label'] ?? 'Search') ?>" name="search" id="searchs_header" aria-label="Search">
                                                <button class="btn btn-outline-success" type="submit">
                                                <i class="fa-solid fa-magnifying-glass"></i>
                                                </button>
                                            </form>
                                            <div id="header_search_wrapper"></div>
                                        </li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
            <div class="col-xxl-2 col-xl-2  col-lg-2 col-md-2 col-sm-3 col-6">



                <?php
                    if(isset($_SESSION['user'])){
                        if(userHasRole($_SESSION['user']['id'], 'User', $conn)){
                            ?>
                            <?php
                                // Load profile menu labels (defaults applied if missing)
                                $defaultProfileLabels = [
                                    'profile'         => 'Profile',
                                    'your_fundraiser' => 'Your Fundraiser',
                                    'your_donation'   => 'Your Donation',
                                    'setting'         => 'Setting',
                                    'logout'          => 'Logout',
                                ];

                                $profileLabels = $defaultProfileLabels;

                                if (isset($conn)) {
                                    if ($stmt = $conn->prepare('SELECT items_json FROM nav_menus WHERE slug=? LIMIT 1')) {
                                        $slugProfile = 'profile_menu_labels';
                                        $stmt->bind_param('s', $slugProfile);
                                        $stmt->execute();
                                        $stmt->bind_result($profile_items_json);
                                        if ($stmt->fetch()) {
                                            $decoded = json_decode($profile_items_json, true);
                                            if (is_array($decoded)) {
                                                $profileLabels = array_merge($defaultProfileLabels, $decoded);
                                            }
                                        }
                                        $stmt->close();
                                    }
                                }
                            ?>

                                <div class="dropdown">
                                    <a class="login-btn dropdown-toggle" href='#' id="dropdownMenuButton1111"  role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fa-regular fa-user"></i>     
                                        Profile
                                    </a>
                                        <ul class="dropdown-menu w-100 rounded" aria-labelledby="dropdownMenuButton1111" style="background: #fffbf7;">
                                        <li><a class="dropdown-item" href="<?php if($pge==0){ echo '../'; } ?>user/profile.php"><?php echo htmlspecialchars($profileLabels['profile']); ?></a></li>
                                        <li><a class="dropdown-item" href="<?php if($pge==0){ echo '../'; } ?>user/your-fundraiser.php"><?php echo htmlspecialchars($profileLabels['your_fundraiser']); ?></a></li>
                                        <li><a class="dropdown-item" href="<?php if($pge==0){ echo '../'; } ?>user/your-donations.php"><?php echo htmlspecialchars($profileLabels['your_donation']); ?></a></li>
                                        <li><a class="dropdown-item" href="<?php if($pge==0){ echo '../'; } ?>user/messages.php"><?php echo htmlspecialchars($profileLabels['messages']); ?></a></li>
                                        <li><a class="dropdown-item" href="<?php if($pge==0){ echo '../'; } ?>user/settings.php"><?php echo htmlspecialchars($profileLabels['setting']); ?></a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="<?php if($pge==0){ echo '../'; } ?>logout.php" style="color:#b02a37;">Logout</a></li>
                                        </ul>
                                </div>
                            <?php
                        }else{
                            ?>
                            
                                    <a class="login-btn" href='https://evergracefinancial.com/portal/edit-user.php?id=<?php echo $_SESSION['user']['id'] ?>'>
                                        <i class="fa-regular fa-user"></i>     
                                        Profile
                                    </a>
                            <?php
                        }
                
                    }else{
                        ?>
                            <a class="login-btn" href="signin.php">
                                <i class="fa-regular fa-user"></i>     
                                Login
                            </a>
                        <?php
                    }
                ?>
                
            </div>
        </div>
    </div>
</header>