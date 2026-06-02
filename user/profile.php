<?php session_start(); ?>
<html>
    <style>
       
            .container {
            background-color: #FFFBF7;
            padding: 20px;
            border-radius: 20px;
            width: 100%;
            max-width: 100%;
            text-align: center;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            box-sizing: border-box;
            padding-bottom: 125px;
            }
            .visibility{
            background-color: #f9eddc;
            display: inline-block;
            padding: 10px 20px;
            border-radius: 999px;
            font-size: 14px;
            margin-bottom: 20px;
            color: #444;
            }

            .visibility.icon {
              margin-right: 6px;
            }
            
            .visibility a {
              font-weight: bold;
              text-decoration: none;
              color: #222;
            }

            .avatar {
              width: 120px;
              height: 120px;
              border-radius: 50%;
              margin-top: 1px;
              /*object-fit: cover;*/
            }

            .username {
              margin: 10px 0;
              font-size: 20px;
              font-weight: 600;
            }

            .bio-box {
              border-radius: 15px;
              padding: 15px;
              border: 2px dashed #e0e0e0;
              margin: 20px 0;
              max-width: 500px;
              margin: 20px auto;
              
            }

            .add-bio-btn {
              margin-top: 10px;
              padding: 6px 12px;
              background-color: #FDF3E7;
              border: 1px solid #ccc;
              border-radius: 8px;
              cursor: pointer;
            }
            
            .action-buttons {
              display: flex;
              justify-content: center;
              gap: 10px;
            }

            .add-bio-btn1 {
              margin-top: 10px;
              padding: 10px 15px;
              background-color: #FDF3E7;
              border: 1px solid #ccc;
              border-radius: 8px;
              cursor: pointer;
              font-weight:bold;            
            }
            
          
            .area-container {
             text-align: center;
             padding: 20px;
             /*background-color: #fff;*/
            }

            .area-line {
              font-size: 16px;
              margin-bottom: 10px;
              color: #333;
              font-weight: bold;
              
            }

            .area-line span {
              margin: 0 10px;
            }

            .edit-link {
              color: red;
              text-decoration: none;
              font-weight: bold;
            }

            .bold-text {
              font-weight: bold;
              font-size: 16px;
              color: #222;
            }
          
            .bio-box_again {
              border-radius: 15px;
              padding: 15px;
              border: 2px dashed #e0e0e0;
              margin: 20px 0;
              max-width: 500px;
              margin: 20px auto;
              background-color: #f7f7f7;
              min-height: 200px;
              
            }          
          
            .bio-btn_again {
              margin-top: 10px;
              padding: 6px 12px;
              background-color: #f7f7f7;
              border: 1px solid #ccc;
              border-radius: 8px;
              cursor: pointer;
             
            }

            div.scrollmenu {

              overflow: auto;
              max-height:300px;
              display: flex;
              flex-direction: column;
            }
            
            div.scrollmenu a {
              display: inline-block;
              color: white;
              text-align: center;
              padding: 14px;
              text-decoration: none;
            }
            
            div.scrollmenu a:hover {
              background-color: #777;
            } 
              
            
            .donation-card-wrapper {
              display: flex;
              justify-content: center;
              margin-top: 20px;
              margin-bottom: 20px;
              flex-direction: column;
            }
            .donation-section {
              width: 100%;
              padding: 0 20px;
            }

            .donation-card {
              display: flex;
              background-color: #f9f9f9;
              border-radius: 12px;
              overflow: hidden;
              box-shadow: 0 2px 8px rgba(0,0,0,0.1);
              width: 80%;
              max-width: none;
              font-family: Arial, sans-serif;
              align-items: center;
              padding: 12px;
              margin: 20px auto;
              box-sizing: border-box;
            }

            .donation-image {
             width: 100px;
             height: 100px;
             border-radius: 12px;
             margin-right: 16px;
             max-width: 100%;
            }
        
             .donation-content {
               flex: 1;
             }
             
             .donation-title {
               font-size: 18px;
               font-weight: bold;
               margin: 0 0 8px 0;
             }
             
             
            .donation-options {
              position: absolute;
              top: 10px;
              right: 10px;
            }
            
            .options-icon {
              width: 20px;
              height: 7px;
              cursor: pointer;
            }
            
            .donation-card {
              position: relative; 
            }             
            
            .progress-bar {
              width: 100%;
              height: 12px;
              /*background-color: #d0f0e9;*/
              border-radius: 8px;
              overflow: hidden;
              margin-bottom: 6px;
            }
            
            .progress {
              height: 100%;
              width: 70%;
              border-radius: 8px 0 0 8px;
              transition: width 0.3s ease-in-out;
            }
            
            .amount-raised {
              font-size: 12px;
              color: #555;
              margin: 0;
              float:left;
            }
            
            .social-wrapper {
              text-align: center;
              margin-top: 40px;
            }
            
            .social-icons {
              display: flex;
              justify-content: center;
              gap: 16px;
              margin-bottom: 20px;
            }
            
            .social-icons img {
              width: 36px;
              height: 36px;
              border-radius: 50%;
              background-color: #f2f2f2;
              padding: 6px;
              transition: transform 0.2s ease;
            }

            .social-icons img:hover {
              transform: scale(1.1);
            }
            
            .add-social-btn {
              padding: 10px 20px;
              font-size: 16px;
              font-weight: bold;
              border: 1px solid #ccc;
              border-radius: 20px;
              background-color: #fff;
              cursor: pointer;
              transition: background-color 0.3s ease;
            }
            
            .add-social-btn:hover {
              background-color: #f0f0f0;
            }            
     
     
     
     
            .profile-share-card {
              display: flex;
              justify-content: space-between;
              background-color: #d4ede3;
              border-radius: 10px;
              padding: 20px;
              max-width: 80%;
              margin: 30px auto;
              font-family: Arial, sans-serif;
              display: none;
            }
            
            .left-content {
               width: 220px;
  padding-right: 20px;
            }
            
            .message {
              font-weight: bold;
              margin-bottom: 30px;
              max-width: 300px;
            }
            
            .share {
              font-weight: bold;
              font-size: 14px;
              margin-top: 20px;
            }
            
            .arrow {
              margin-left: 5px;
            }
            

            .avatar-stack {
              display: flex;
              justify-content: flex-end;
              align-items: center;
            }
                  
            .bubble {
              width: 100%;
              max-width: 180px;
              height: auto;
              object-fit: contain;
            }
            .pinning_here_icon_wrapper {
            background: #fdf3e7;
            }
            .bio-box_again {
            background-color: #fffbf7;
            }
            .bio-btn_again {
             background-color: #fdf3e7;
            }
            
            
            @media screen and (max-width: 768px) {
  .donation-card {
    flex-direction: column;
    align-items: center;
  }

  .donation-image {
    margin-right: 0;
    margin-bottom: 12px;
    width: 80px;
    height: 80px;
  }

  .profile-share-card {
    flex-direction: column;
    align-items: center;
    text-align: center;
  }

  .left-content {
    padding-right: 0;
    width: 100%;
  }

  .avatar-stack {
    justify-content: center;
    margin-top: 10px;
  }

  .donation-title {
    font-size: 16px;
  }

  .username {
    font-size: 18px;
  }

  .bold-text,
  .area-line {
    font-size: 14px;
  }
}

.scrollmenu label {
    color: #FFF;
    padding: 10px;
    cursor: pointer;
    background-color: rgba(0, 0, 0, 0);
    text-align: left;
    color: #333;
    border: 1px dashed #333;
    margin-bottom: 5px;
    border-radius: 10px;

}

.scrollmenu input[type="checkbox"] {
  display: none;
}

.scrollmenu input[type="checkbox"]:checked + label {
  background-color: #333;
  color:#fff;
}
.pinning_here_icon_wrapper{
    width:200px;
    height: 200px;
    border: 10px double #fff;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fdf3e7;
    border-radius: 20px;
}
.pinning_here_icon_wrapper i{
    padding:5px;
    color:#444;
    background: #fdf3e7;
    width: 40px;
    height: 40px;
    border-radius:50px;
    display: flex;
    align-items: center;
    justify-content: center;
        transform: rotate(45deg);
}
.pinned_fundraisers_headign_wrapper{
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 80%;
    margin: 0 auto;
    /*padding-bottom: 150px;*/
}

    </style>

<head>
    <title>Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $admin_page="1"; include('../inc/links.php'); ?>
  
</head>

<body style="background: #FDF3E7;">
    <?php include('../inc/header.php'); ?>
    <?php 
        $user_id = $_SESSION['user']['id'];
        $Q = $conn->prepare("SELECT * FROM Users WHERE id = ?");
        $Q->bind_param('i', $user_id);
        $Q->execute();
        $result = $Q->get_result();
        $user = $result->fetch_assoc();

        // ---- load saved "Your Life" prefs ----
        $lifePrefs = [
            'demographic' => [],
            'religion'    => [],
            'university'  => [],
            'interest'    => [],
            'bill_priority' => [], 
        ];

        if ($stmt = $conn->prepare("SELECT pref_key, pref_value 
                                    FROM user_prefs 
                                    WHERE user_id = ? 
                                    ORDER BY priority ASC, id ASC")) {
            $stmt->bind_param('i', $user_id);
            $stmt->execute();
            $prefRes = $stmt->get_result();
            while ($row = $prefRes->fetch_assoc()) {
                $k = strtolower($row['pref_key']);
                if (!isset($lifePrefs[$k])) continue;
                $lifePrefs[$k][] = $row['pref_value'];
            }
            $stmt->close();
        }

        // convenience strings for UI
        $lp_demographic = implode(' | ', $lifePrefs['demographic']);
        $lp_religion    = implode(' | ', $lifePrefs['religion']);
        $lp_university  = implode(' | ', $lifePrefs['university']);
        $lp_interest    = implode(' | ', $lifePrefs['interest']);

   
    ?>
        <div class="container">
            <form action="" method="post">
                <?php
                if($user['visibility']==0){
                    ?>
                        <div class="visibility">'
                            <input type="hidden" name="visibility" value="1">
                           <span class="icon"><i class="fa-solid fa-eye-slash"></i>️</span>
                            Your profile is Private 
                            <button type="submit" name="change_visibility" style="background:rgba(0,0,0,0);border:none;outline:none;box-shadow:none;font-weight:bold">Change Visibility</button>
                       </div>
                    <?php
                }else{
                      ?>
                        <div class="visibility">
                            <input type="hidden" name="visibility" value="0">
                           <span class="icon"><i class="fa-solid fa-eye"></i>️</span>
                            Your profile is Public 
                            <button type="submit" name="change_visibility" style="background:rgba(0,0,0,0);border:none;outline:none;box-shadow:none;font-weight:bold">Change Visibility</button>
                       </div>
                    <?php
                }
                ?>
            </form>
         <?php
            if (isset($_POST['change_visibility'])) {
                $visibility = $_POST['visibility'];
            
                // Update the visibility column
                $update = $conn->prepare("UPDATE Users SET visibility = ? WHERE id = ?");
                $update->bind_param('ii', $visibility, $user_id);
                
                if ($update->execute()) {
                    echo "<script>console.log('Visibility updated'); window.location=''; </script>";
                } else {
                    echo "<script>console.error('Failed to update visibility');  window.location='';  </script>";
                }
            }
        ?>

           
           <div class="profile-card">
               <?php
       
               if($user['image']){
                   ?>
                   <div style="position: relative;">
                      <img class="avatar" src="Images/<?php echo $user['image']; ?>" alt="Profile Picture"   data-toggle="tooltip" data-placement="top" title="Persons Image"/>
                      <i class="fa fa-pencil" style=" background: #3c6e71; color: #fff; padding: 8px; border-radius: 20px; font-size: 12px; position: absolute; bottom: 2px; right: 46%; cursor:pointer;"  data-bs-toggle="modal" data-bs-target="#exampleModalUpdateProfile"></i>
                    </div>
                   <?php
               }else{
                   ?>
                   
                   <img class="avatar" src="Images/profile.png" alt="Profile Picture" />
                   <?php
               }
               
               ?>
                
                <h2 class="username" data-toggle="tooltip" data-placement="top" title="Persons Name"><?php echo $user['fname'].' '.$user['lname']; ?></h2>
            
                <div class="bio-box" >
                  <p><?php echo !empty($user['Bio']) ? htmlspecialchars($user['Bio']) : 'Share about yourself.'; ?></p>
                  <button class="add-bio-btn" data-bs-toggle="modal" data-bs-target="#exampleModal">+ add bio</button>
                </div>
    
                <div class="action-buttons">
               
                <button class="add-bio-btn1" data-bs-toggle="modal" data-bs-target="#exampleShareModal">Share profile</button>
                <button class="add-bio-btn1" data-bs-toggle="modal" data-bs-target="#exampleModal">Edit profile</button>
                 </div>
                 <hr style="color:#e0e0e0;">
                 <hr style="color:#e0e0e0;">
                 
                 
                 <div class="area-container">
                    <p class="area-line">
                      Your Area:
                      <span><?php echo !empty($user['city']) ? htmlspecialchars($user['city']) : 'City'; ?> <a href="#" class="edit-link" data-bs-toggle="modal" data-bs-target="#exampleModal">(edit)</a></span>
                      <span><?php echo !empty($user['country']) ? htmlspecialchars($user['country']) : 'State'; ?> <a href="#" class="edit-link" data-bs-toggle="modal" data-bs-target="#exampleModal">(edit)</a></span>
                      <span><?php echo !empty($user['zip']) ? htmlspecialchars($user['zip']) : 'Zipcode'; ?> <a href="#" class="edit-link" data-bs-toggle="modal" data-bs-target="#exampleModal">(edit)</a></span>
                    </p>
                    <p>*Automatically prioritize fundraisers in your area.</p>
                  </div>
                <form method="post" id="life_prefs_form">
                  <div class="search_filters">
                    <style>
                      .search_result_item.selected {
                        background-color: #fdf3e7;
                      }

                    </style>
                    <p class="area-line m-0">Your Life: </p>
                    <!-- <select name="Area" class="fund_raise_filter" id="Area">-->
                    <!--    <option value="" selected disabled>Area</option>-->
                    <!--</select>-->
                      <input type="hidden" name="prefs_form" value="1">
                      <input type="hidden" name="pref_demographic" id="pref_demographic" 
                            value="<?php echo htmlspecialchars($lp_demographic); ?>">
                      <input type="hidden" name="pref_religion" id="pref_religion" 
                            value="<?php echo htmlspecialchars($lp_religion); ?>">
                      <input type="hidden" name="pref_university" id="pref_university" 
                            value="<?php echo htmlspecialchars($lp_university); ?>">
                      <input type="hidden" name="pref_interest" id="pref_interest" 
                            value="<?php echo htmlspecialchars($lp_interest); ?>">
                      <input type="hidden" name="bill_priority_order" id="bill_priority_order" value="">
                    <div>
                        <div class="fund_raise_filter d-flex gap-3 justify-content-between" id="Select_Demographic_dropdown">
                            <span>Demographic</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div id="area_Demographic_dropdown" class="Area_drop_down" style="display:none">                                   
                      
                            <div id="Search_Demographic_results" class="search_results_wrapper">
                                
                                <div id="search_results_data">
                                      <?php
                                    //   $result = $conn->query("SELECT * FROM Demographic ORDER BY id asc");

                                    $result = $conn->query("SELECT * FROM `Demographic` 
                                    WHERE `name` NOT IN ('No Preference', 'Sign In', 'Sign Up', 'Skip') 
                                    ORDER BY id ASC");

                                      while ($rows = $result->fetch_assoc()){
                                          $name = $rows['name'];
                                          $isSelected = in_array($name, $lifePrefs['demographic'] ?? []);
                                      ?>
                                        <div class="search_result_item Demographic_item <?php echo $isSelected ? 'selected' : ''; ?>"
                                            data-demographic="<?= htmlspecialchars($name) ?>">
                                            <?= htmlspecialchars($name) ?>
                                        </div>
                                      <?php } ?>

                            
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                    <div>
                        <div class="fund_raise_filter d-flex gap-3" id="Select_Religion_dropdown">
                            <span>Religion</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                    
                        <div id="religion_dropdown" class="Area_drop_down" style="display:none">
                            <div id="Search_Religion_results" class="search_results_wrapper">
                                <div id="search_results_data_religion" style="max-height:300px;overflow-y:auto">
                                    <?php
                                    // Recursive function for parent → child → sub-child
                                    function renderReligion($conn, $parent_id = null) {
                                        if (is_null($parent_id)) {
                                            $sql = "SELECT * FROM Religion WHERE parent_id IS NULL ORDER BY id ASC";
                                        } else {
                                            $parent_id = (int)$parent_id;
                                            $sql = "SELECT * FROM Religion WHERE parent_id = $parent_id ORDER BY id ASC";
                                        }
                    
                                        $result = $conn->query($sql);
                    
                                        if ($result && $result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                $id   = (int)$row['id'];
                                                $name = htmlspecialchars($row['name']);
                    
                                                // check if this religion has children
                                                $childCheck = $conn->query("SELECT COUNT(*) AS cnt FROM Religion WHERE parent_id = $id");
                                                $hasChildren = 0;
                                                if ($childCheck) {
                                                    $childRow = $childCheck->fetch_assoc();
                                                    $hasChildren = (int)$childRow['cnt'];
                                                }
                    
                                                ?>
                                                <div class="search_result_item Religion_item <?php echo $hasChildren ? 'has-children' : ''; ?>"
                                                      data-religion="<?php echo $name; ?>"
                                                      data-id="<?php echo $id; ?>">
                    
                                                    <span class="religion_label">
                                                        <?php echo $name; ?>
                                                        <?php if ($hasChildren): ?>
                                                            <i class="fa-solid fa-chevron-right small_chevron"></i>
                                                        <?php endif; ?>
                                                    </span>
                    
                                                    <?php if ($hasChildren): ?>
                                                        <div class="religion_children"
                                                              id="religion_children_<?php echo $id; ?>"
                                                              style="display:none; margin-left:15px;">
                                                            <?php renderReligion($conn, $id); ?>
                                                        </div>
                                                    <?php endif; ?>
                    
                                                </div>
                                                <?php
                                            }
                                        }
                                    }
                    
                                    renderReligion($conn);
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                <div>
                    <div class="fund_raise_filter d-flex gap-3" id="Select_University_dropdown">
                        <span>University</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>
                
                    <div id="university_dropdown" class="Area_drop_down" style="display:none">
                        <div id="Search_University_results" class="search_results_wrapper">
                            <div id="search_results_data_university" style="max-height:300px;overflow-y:auto">
                                <?php
                                // Recursive function for nested University hierarchy
                                function renderUniversity($conn, $parent_id = null) {
                                    if (is_null($parent_id)) {
                                        $sql = "SELECT * FROM University WHERE parent_id IS NULL ORDER BY id ASC";
                                    } else {
                                        $parent_id = (int)$parent_id;
                                        $sql = "SELECT * FROM University WHERE parent_id = $parent_id ORDER BY id ASC";
                                    }
                
                                    $result = $conn->query($sql);
                
                                    if ($result && $result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            $id   = (int)$row['id'];
                                            $name = htmlspecialchars($row['name']);
                
                                            // check if university has children
                                            $childCheck = $conn->query("SELECT COUNT(*) AS cnt FROM University WHERE parent_id = $id");
                                            $hasChildren = 0;
                                            if ($childCheck) {
                                                $childRow = $childCheck->fetch_assoc();
                                                $hasChildren = (int)$childRow['cnt'];
                                            }
                                            ?>
                                            <div class="search_result_item university_item <?php echo $hasChildren ? 'has-children' : ''; ?>"
                                                  data-university="<?php echo $name; ?>"
                                                  data-id="<?php echo $id; ?>">
                
                                                <span class="university_label">
                                                    <?php echo $name; ?>
                                                    <?php if ($hasChildren): ?>
                                                        <i class="fa-solid fa-chevron-right small_chevron"></i>
                                                    <?php endif; ?>
                                                </span>
                
                                                <?php if ($hasChildren): ?>
                                                    <div class="university_children"
                                                          id="university_children_<?php echo $id; ?>"
                                                          style="display:none; margin-left:15px;">
                                                        <?php renderUniversity($conn, $id); ?>
                                                    </div>
                                                <?php endif; ?>
                
                                            </div>
                                            <?php
                                        }
                                    }
                                }
                
                                renderUniversity($conn);
                                ?>
                            </div>
                        </div>
                    </div>
                  </div>

                    <div>
                        <div class="fund_raise_filter d-flex gap-3" id="Select_Interests_dropdown">
                            <span>Interests</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div id="area_Interests_dropdown" class="Area_drop_down" style="display:none">

                            <div id="Searc_Medical_results" class="search_results_wrapper">

                                <div id="search_results_data">
                                  <?php
                                    $result = $conn->query("SELECT * FROM Interest ORDER BY id DESC");
                                    while ($rows = $result->fetch_assoc()):
                                        $name = $rows['name'];
                                        $isSelected = in_array($name, $lifePrefs['interest'] ?? []);
                                    ?>
                                    <div class="search_result_item interest_item <?php echo $isSelected ? 'selected' : ''; ?>"
                                        data-interest_item="<?= htmlspecialchars($name) ?>">
                                        <?= htmlspecialchars($name) ?>
                                    </div>
                                  <?php endwhile; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
              </form>
                <div class="row mt-3">
                  <div class="col-12">
                    <h3>Currently Selected: </h3>
                    <p>
                      <b>Demographic: </b>
                      <span id="current_demographic">
                          <?php echo $lp_demographic 
                              ? htmlspecialchars($lp_demographic) 
                              : 'None selected'; ?>
                      </span>
                    </p>
                    <p>
                      <b>Religion: </b>
                      <span id="current_religion">
                          <?php echo $lp_religion 
                              ? htmlspecialchars($lp_religion) 
                              : 'None selected'; ?>
                      </span>
                    </p>
                    <p>
                      <b>University: </b>
                      <span id="current_university">
                          <?php echo $lp_university 
                              ? htmlspecialchars($lp_university) 
                              : 'None selected'; ?>
                      </span>
                    </p>
                    <p>
                      <b>Interests: </b>
                      <span id="current_interests">
                          <?php echo $lp_interest 
                              ? htmlspecialchars($lp_interest) 
                              : 'None selected'; ?>
                      </span>
                    </p>

                    <p>*Automatically connect with fundraisers who share the same history, values and interests.</p>
                  </div>
                </div>
                <section class="top_heading_section" id="bill_type_demographic" style="background: transparent;">
                  <style>
                    input[name="Demographic"]:checked + label {
                        border: 2px solid #2F88FF;
                    }
                  </style>
                  <div class="container-xl">
                    <div class="row">
                      <div class="col-xl-8 offset-2">
                        <hr><hr>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-xl-12">
                        <h1>Customize which fundraisers you see first</h1>
                      </div>
                    </div>
                  </div>
                  <div class="container-xl">
                      <div class="row">
                          <div class="col-xxl-12 text-center">
                              <h1 class="Top_heading">Demographic</h1>
                          </div>
                      </div>
                      <div class="select_bil_type_priority">
                          <div class="Demographic_wrapper Demographic_wrapper_2">
                            <style>
                              input[name="Demographic[]"]:checked + label {
                                  border: 2px solid #2F88FF;
                              }
                            </style>
                            <?php
                            // all selected demographics from "Your Life"
                            $selectedDemographics = $lifePrefs['demographic'] ?? [];
                            // normalize once for safer comparison
                            $selectedMap = [];
                            foreach ($selectedDemographics as $sd) {
                                $selectedMap[trim(mb_strtolower($sd))] = true;
                            }

                            $noPrefDemographic = [
                                "title" => "No preference",
                                "image" => "assets/images/Container.png"
                            ];

                            $result = $conn->query("SELECT * FROM Demographic ORDER BY id asc");
                            while ($row = $result->fetch_assoc()){
                                if ($row["id"] == 15) {
                                    // special "No preference" record
                                    $noPrefDemographic = [
                                        "title" => $row['name'],
                                        "image" => $row['image']
                                    ];
                                    continue;
                                }

                                $demName   = $row['name'];
                                $normName  = trim(mb_strtolower($demName));
                                $isChecked = isset($selectedMap[$normName]);

                                ?>
                                <div class="Demographic_item mb-3">
                                    <!-- use [] so form can submit multiple if needed -->
                                    <input hidden type="checkbox"
                                          name="Demographic[]"
                                          id="<?php echo str_replace(' ','_',$demName); ?>"
                                          value="<?php echo htmlspecialchars($demName); ?>"
                                          <?php echo $isChecked ? 'checked' : ''; ?>>
                                    <label class="select_bil_type_priority_item_wrapper width-223 height-180"
                                          for="<?php echo str_replace(' ','_',$demName); ?>">
                                        <div class="select_bil_type_priority_item_before_select">
                                            <div class="after_image_bil">
                                                <img src="../portal/assets/images/<?= htmlspecialchars($row['image']); ?>"
                                                    alt=""
                                                    class="main_bil_priority_image_2"
                                                    srcset="../portal/assets/images/<?= htmlspecialchars($row['image']); ?>">
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                <?php
                            }
                            ?>

                            <?php
                            // "No preference" checked only when user has no demographics selected
                            $noPrefChecked = empty($selectedDemographics) ? 'checked' : '';
                            ?>
                            <div class="Demographic_item mb-3" style="width: auto; margin:0px auto;">
                                <input hidden type="checkbox"
                                      name="Demographic[]"
                                      id="No_preference_two"
                                      value="No preference"
                                      <?php echo $noPrefChecked; ?>>
                                <label class="select_bil_type_priority_item_wrapper width-223 height-180"
                                      for="No_preference_two">
                                    <div class="select_bil_type_priority_item_before_select">
                                        <div class="after_image_bil">
                                            <img src="../portal/assets/images/<?= htmlspecialchars($noPrefDemographic["image"]); ?>"
                                                alt=""
                                                class="main_bil_priority_image"
                                                srcset="../portal/assets/images/<?= htmlspecialchars($noPrefDemographic["image"]); ?>">
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                      </div>
                  </div>
                </section>
                <section class="top_heading_section" id="bill_type_priority" style="background: transparent;">
                  <style>
                    .main_bil_priority_image{ max-width: 100%; }
                    .bill-tile.is-editing { cursor: pointer; }
                    #bill_priority_row.bill-edit-mode .bil_number_image { display: none; }
                    #bill_priority_row .bill-tile.selected { outline: 2px solid #219d80; border-radius: 10px; }

                  </style>
                  <?php
                      $slug = 'bill_priority';

                      $stmt = $conn->prepare('SELECT items_json FROM nav_menus WHERE slug=? LIMIT 1');
                      $stmt->bind_param('s', $slug);
                      $stmt->execute();
                      $stmt->bind_result($json);
                      $found = $stmt->fetch();
                      $stmt->close();

                      $data = $found ? json_decode($json, true) : null;
                      if (!$data) { $data = ['heading'=>'', 'subheading'=>'', 'groups'=>[]]; }

                      if (!function_exists('h')) {
                          function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
                      }

                      $groups = is_array($data['groups'] ?? null) ? $data['groups'] : [];

                      // Build lookup: key => group
                      $ng = [];
                      foreach ($groups as $g) {
                          $k = $g['key'] ?? '';
                          if ($k) {
                              $ng[$k] = $g;
                          }
                      }

                      // Default order
                      $defaultBillTypes = ['medical','living','memorial','schooling'];

                      // User-specific order from user_prefs
                      $storedOrder       = $lifePrefs['bill_priority'] ?? []; // ['medical','living',...]
                      $billPriorityOrder = [];

                      foreach ($storedOrder as $val) {
                          $k = strtolower(trim($val));
                          if (in_array($k, $defaultBillTypes, true)
                              && isset($ng[$k])
                              && !in_array($k, $billPriorityOrder, true)) {
                              $billPriorityOrder[] = $k;
                          }
                      }
                      // Append any missing in default order
                      foreach ($defaultBillTypes as $k) {
                          if (isset($ng[$k]) && !in_array($k, $billPriorityOrder, true)) {
                              $billPriorityOrder[] = $k;
                          }
                      }

                      // Map 1–4 → badge images
                      $numberImgs = [
                          1 => '/assets/images/one.png',
                          2 => '/assets/images/two.png',
                          3 => '/assets/images/three.png',
                          4 => '/assets/images/four.png',
                      ];

                      // Keep old IDs so existing CSS/JS doesn’t break
                      $billKeyConfig = [
                          'medical' => [
                              'id'        => 'medical',
                              'wrap_id'   => 'medical_after',
                              'num_id'    => 'bil_image_medical',
                              'extra_cls' => 'bill_after_medical',
                          ],
                          'living' => [
                              'id'        => 'Living_Expenses',
                              'wrap_id'   => 'Living_Expenses_after',
                              'num_id'    => 'bil_image_Living_Expenses',
                              'extra_cls' => '',
                          ],
                          'memorial' => [
                              'id'        => 'Memorial',
                              'wrap_id'   => 'Memorial_after',
                              'num_id'    => 'bil_image_Memorial',
                              'extra_cls' => '',
                          ],
                          'schooling' => [
                              'id'        => 'schooling',
                              'wrap_id'   => 'schooling_after',
                              'num_id'    => 'bil_image_schooling',
                              'extra_cls' => '',
                          ],
                      ];
                  ?>
                  <div class="container-xl">
                      <div class="row">
                          <div class="col-xxl-12 text-center">
                              <?php if (!empty($data['heading'])): ?>
                                  <h1 class="Top_heading"><?= h($data['heading']) ?></h1>
                              <?php endif; ?>

                              <?php if (!empty($data['subheading'])): ?>
                                  <p class="top_paragraph jm_margin_top_30 "><?= h($data['subheading']) ?></p>
                              <?php endif; ?>
                          </div>
                      </div>

                      <!-- Edit / Save / Cancel -->
                      <div class="row mb-2">
                          <div class="col-12 text-end">
                              <button type="button" class="btn btn-outline-secondary btn-sm" id="edit_bill_priority_btn">
                                  Edit priorities
                              </button>
                              <button type="button" class="btn btn-primary btn-sm d-none" id="save_bill_priority_btn">
                                  Save
                              </button>
                              <button type="button" class="btn btn-link btn-sm d-none" id="cancel_bill_priority_btn">
                                  Cancel
                              </button>
                          </div>
                      </div>

                      <div class="select_bil_type_priority">
                          <div class="row" id="bill_priority_row">
                              <?php
                              $position = 1;
                              foreach ($billPriorityOrder as $bpKey):
                                  if (!isset($ng[$bpKey], $billKeyConfig[$bpKey])) continue;

                                  $cfg   = $billKeyConfig[$bpKey];
                                  $group = $ng[$bpKey];

                                  $title    = $group['title'] ?? '';
                                  $items    = is_array($group['items'] ?? null) ? $group['items'] : [];
                                        // --- Schooling Image Fix Start ---
                                    if ($bpKey == 'schooling') {
                                        // Aapka bataya hua path aur file name
                                        $imgAfter = '/assets/images/schooling_before_20251013_184523_f015c568.png';
                                    } else {
                                        $imgAfter = $group['images']['after'] ?? '';
                                    }
                                    // --- Schooling Image Fix End ---
                                        $numImg   = $numberImgs[$position] ?? '';
                                    ?>
                                  <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 mb-3">
                                      <label class="select_bil_type_priority_item_wrapper height-180 bill-tile"
                                            data-bill-key="<?= h($bpKey); ?>"
                                            for="<?= $cfg['id']; ?>">
                                          <div class="select_bil_type_priority_item_after_select <?= $cfg['extra_cls']; ?>"
                                              id="<?= $cfg['wrap_id']; ?>">

                                              <div class="after_image_bil">
                                                  <img src="<?= h($imgAfter); ?>" alt="" class="main_bil_priority_image"
                                                      srcset="<?= h($imgAfter); ?>">
                                                  <?php if ($numImg): ?>
                                                      <img src="<?= h($numImg); ?>" alt=""
                                                          class="bil_number_image"
                                                          id="<?= $cfg['num_id']; ?>">
                                                  <?php endif; ?>
                                              </div>

                                              <h4><?= h($title); ?></h4>
                                              <?php if ($items): ?>
                                                  <div class="other_detaails_wrapper">
                                                      <?php foreach ($items as $it): ?>
                                                          <h4><?= h($it); ?></h4>
                                                      <?php endforeach; ?>
                                                  </div>
                                              <?php endif; ?>

                                          </div>
                                      </label>
                                  </div>
                              <?php
                                  $position++;
                              endforeach;

                              // "none" tile still static (no rank number)
                              $noneImg   = $ng['none']['images']['single'] ?? '../portal/assets/images/Container.png';
                              $noneTitle = $ng['none']['title'] ?? 'No preference';
                              ?>
                              <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 mb-3 m-auto">
                                  <label class="select_bil_type_priority_item_wrapper height-180">
                                      <div class="select_bil_type_priority_item_before_select">
                                          <div class="after_image_bil">
                                              <img src="<?= h($noneImg); ?>" alt="" class="main_bil_priority_image"
                                                  srcset="<?= h($noneImg); ?>">
                                          </div>
                                          <h4><?= h($noneTitle); ?></h4>
                                      </div>
                                  </label>
                              </div>
                          </div>
                      </div>
                  </div>
                </section>


                 
                 <form action="" method='post'>
                        <div class="bio-box_again" >
                            <div class="scrollmenu" id="bioMenu" style="display:none">
                            <?php
                            // Fetch all user's fundraisers
                            $SQL = $conn->prepare("SELECT * FROM fund_raise_applications WHERE user_id = ?");
                            $SQL->bind_param('i', $user_id);
                            $SQL->execute();
                            $applications = $SQL->get_result();
                            
                            // Fetch pinned fundraiser IDs (as comma-separated string)
                            $SQS = $conn->prepare("SELECT fundraiser_id FROM pinned_fundraisers WHERE user_id = ?");
                            $SQS->bind_param('i', $user_id);
                            $SQS->execute();
                            $pinned_result = $SQS->get_result();
                            
                            $pinned_ids = [];
                            if ($row = $pinned_result->fetch_assoc()) {
                                $pinned_ids = explode(',', $row['fundraiser_id']);
                            }
                            
                            // Render checkboxes
                            while ($application = $applications->fetch_assoc()) {
                                $is_checked = in_array($application['id'], $pinned_ids) ? 'checked' : '';
                                ?>
                                <input type="checkbox" id="fundraiser_<?php echo $application['id']; ?>"
                                       value="<?php echo $application['id']; ?>"
                                       name="pinned_fundraisers[]"
                                       <?php echo $is_checked; ?>>
                                <label for="fundraiser_<?php echo $application['id']; ?>">
                                    <?php echo htmlspecialchars($application['fundraiser_title']); ?>
                                </label>
                                <?php
                            }
                            ?>
                            </div>
                            <div class="pinning_wrapper" id="pinnign_here_div">
                                <div class="pinning_here_icon_wrapper">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                </div>
                                <p>Keep track of the fundraisers that matter most.</p>
                            </div>
                            
                            <button class="bio-btn_again" id="pin_fundraisers">+ Add Fundraiser</button>
                             <button class="bio-btn_again" type="submit" name="pin_fundraisers_submit" id="pin_fundraisers_submit">Save</button>
                        </div> 
                 </form>
                     <?php
                        if (isset($_POST['pin_fundraisers_submit']) && !empty($_POST['pinned_fundraisers'])) {
                            // Convert array to comma-separated string
                            $fundraiser_ids_str = implode(',', $_POST['pinned_fundraisers']);
                        
                            // Check if this user already has pinned fundraisers
                            $check = $conn->prepare('SELECT id FROM pinned_fundraisers WHERE user_id = ?');
                            $check->bind_param('i', $user_id);
                            $check->execute();
                            $result = $check->get_result();
                        
                            if ($result->num_rows > 0) {
                                // Update existing record
                                $update = $conn->prepare('UPDATE pinned_fundraisers SET fundraiser_id = ? WHERE user_id = ?');
                                $update->bind_param('si', $fundraiser_ids_str, $user_id);
                                $update->execute();
                            } else {
                                // Insert new record
                                $insert = $conn->prepare('INSERT INTO pinned_fundraisers (user_id, fundraiser_id) VALUES (?, ?)');
                                $insert->bind_param('is', $user_id, $fundraiser_ids_str);
                                $insert->execute();
                            }
                        
                            echo "<script>window.location='';</script>";
                        }
                ?>

                <!-- <?php
                $SQ = $conn->prepare("SELECT fundraiser_id FROM pinned_fundraisers WHERE user_id = ?");
                $SQ->bind_param('i', $user_id);
                $SQ->execute();
                $pined_fundraisers = $SQ->get_result();
                
                if ($pined_fundraisers->num_rows > 0) {
                    $data = $pined_fundraisers->fetch_assoc();
                    $fundraiser_ids = explode(',', $data['fundraiser_id']); // convert string to array
                    ?>
                    
                    <div class="donation-section">
                        <div class="pinned_fundraisers_headign_wrapper">
                            <h3>Saved Fundraisers</h3>
                            <a href="#" style="color:red;font-weight:bold;text-decoration:none;" id="edit_pinned_fundraisers">(Edit)</a>
                        </div>
                
                        <?php
                        foreach ($fundraiser_ids as $fundraiser_id) {
                            // Fetch fundraiser info
                            $SQQ = $conn->prepare("SELECT * FROM fund_raise_applications WHERE id = ?");
                            $SQQ->bind_param('i', $fundraiser_id);
                            $SQQ->execute();
                            $result = $SQQ->get_result();
                            $fundraise = $result->fetch_assoc();
                
                            // Fetch raised amount
                            $SQQL = $conn->prepare("SELECT SUM(ammount) as raised FROM donations WHERE fundraiser_id = ?");
                            $SQQL->bind_param('i', $fundraiser_id);
                            $SQQL->execute();
                            $resultQ = $SQQL->get_result();
                            $raiseds = $resultQ->fetch_assoc();
                            $raised = $raiseds['raised'] ?? 0;
                
                            if ($fundraise) {
                                $title = htmlspecialchars($fundraise['fundraiser_title'] ?? 'Untitled Fundraiser');
                                $goal = htmlspecialchars($fundraise['target_amount'] ?? 100);
                                $percent = min(100, round(($raised / max(1, $goal)) * 100));
                                $status = $fundraise['status'] == '0' ? 'Incomplete' : 'Active';
                                ?>
                                <div class="donation-card">
                                    <form action="" method="post">
                                        <div class="donation-options">
                                            <input type="hidden" name="fundraise_id" value="<?php echo $fundraise['id']; ?>">
                                            <button type="submit" style="color:#000;outline:none;border:none;box-shadow:none" name="pinned_fundraiser_delete"><i class="fa-solid fa-xmark options-icon"></i></button>
                                        </div>  
                                    </form>
                                    
                
                                    <?php if (!empty($fundraise['cover_photo'])): ?>
                                        <img src="<?php echo '../' . htmlspecialchars($fundraise['cover_photo']); ?>" alt="<?php echo $title; ?>" class="donation-image">
                                    <?php else: ?>
                                        <img src="./Images/profile.png" alt="No Image" class="donation-image">
                                    <?php endif; ?>
                
                                    <div class="donation-content">
                                        <h3 class="donation-title" style="text-align:left">
                                            <?php echo $title; ?>
                                            <span style="color:red;font-weight:300;font-size:12px;">(Status: <?php echo $status; ?>)</span>
                                        </h3>
                                        <div class="progress-bar" style="background-color: #d0f0e9">
                                            <div class="progress" style="width: <?php echo $percent; ?>%; background-color: #219d80"></div>
                                        </div>
                                        <p class="amount-raised">$<?php echo $raised; ?> Raised</p>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                        ?>
                    </div>
                    <?php
                }
                ?> -->
                <?php 
                $SQ = $conn->prepare("SELECT fundraiser_id FROM pinned_fundraisers WHERE user_id = ?");
                $SQ->bind_param('i', $user_id);
                $SQ->execute();
                $pined_fundraisers = $SQ->get_result();

                $all_fundraiser_ids = []; // Store all fundraiser IDs

                if ($pined_fundraisers->num_rows > 0) {
                    while ($data = $pined_fundraisers->fetch_assoc()) {
                        // Split comma-separated fundraiser_ids and merge into main array
                        $ids = array_map('trim', explode(',', $data['fundraiser_id']));
                        $all_fundraiser_ids = array_merge($all_fundraiser_ids, $ids);
                    }

                    // Remove duplicates just in case
                    $all_fundraiser_ids = array_unique($all_fundraiser_ids);

                    ?>
                        <div class="donation-section">
                            <div class="pinned_fundraisers_headign_wrapper">
                                <h3>Saved Fundraisers</h3>
                                <a href="#" style="color:red;font-weight:bold;text-decoration:none;" id="edit_pinned_fundraisers">(Edit)</a>
                            </div>

                            <?php
                            foreach ($all_fundraiser_ids as $fundraiser_id) {
                                // Fetch fundraiser info
                                $SQQ = $conn->prepare("SELECT * FROM fund_raise_applications WHERE id = ?");
                                $SQQ->bind_param('i', $fundraiser_id);
                                $SQQ->execute();
                                $result = $SQQ->get_result();
                                $fundraise = $result->fetch_assoc();

                                // Fetch raised amount
                                $SQQL = $conn->prepare("SELECT SUM(ammount) as raised FROM donations WHERE fundraiser_id = ?");
                                $SQQL->bind_param('i', $fundraiser_id);
                                $SQQL->execute();
                                $resultQ = $SQQL->get_result();
                                $raiseds = $resultQ->fetch_assoc();
                                $raised = $raiseds['raised'] ?? 0;

                                if ($fundraise) {
                                    $title = htmlspecialchars($fundraise['fundraiser_title'] ?? 'Untitled Fundraiser');
                                    $goal = htmlspecialchars($fundraise['target_amount'] ?? 100);
                                    $percent = min(100, round(($raised / max(1, $goal)) * 100));
                                    $status = $fundraise['status'] == '0' ? 'Incomplete' : 'Active';
                                    ?>
                                    <div class="donation-card">
                                        <form action="" method="post">
                                            <div class="donation-options">
                                                <input type="hidden" name="fundraise_id" value="<?php echo $fundraise['id']; ?>">
                                                <button type="submit" style="color:#000;outline:none;border:none;box-shadow:none" name="pinned_fundraiser_delete"><i class="fa-solid fa-xmark options-icon"></i></button>
                                            </div>  
                                        </form>

                                        <?php if (!empty($fundraise['cover_photo'])): ?>
                                            <img src="<?php echo '../' . htmlspecialchars($fundraise['cover_photo']); ?>" alt="<?php echo $title; ?>" class="donation-image">
                                        <?php else: ?>
                                            <img src="./Images/profile.png" alt="No Image" class="donation-image">
                                        <?php endif; ?>

                                        <div class="donation-content">
                                            <h3 class="donation-title" style="text-align:left">
                                                <?php echo $title; ?>
                                                <span style="color:red;font-weight:300;font-size:12px;">(Status: <?php echo $status; ?>)</span>
                                            </h3>
                                            <div class="progress-bar" style="background-color: #d0f0e9">
                                                <div class="progress" style="width: <?php echo $percent; ?>%; background-color: #219d80"></div>
                                            </div>
                                            <p class="amount-raised">$<?php echo $raised; ?> Raised</p>
                                        </div>
                                    </div>
                                    <?php
                                }
                            }
                            ?>
                        </div>
                    <?php
                }

                
                if (isset($_POST['pinned_fundraiser_delete'])) {
                    $remove_id = $_POST['fundraise_id']; // fundraiser ID to remove
                
                    // Fetch existing pinned list
                    $SQ = $conn->prepare("SELECT fundraiser_id FROM pinned_fundraisers WHERE user_id = ?");
                    $SQ->bind_param('i', $user_id);
                    $SQ->execute();
                    $result = $SQ->get_result();
                
                    if ($data = $result->fetch_assoc()) {
                
                        // Explode the existing IDs
                        $fundraiser_ids = explode(',', $data['fundraiser_id']);
                
                        // Remove the one you want to delete
                        $updated_ids = array_filter($fundraiser_ids, function($id) use ($remove_id) {
                            return trim($id) != trim($remove_id);
                        });
                
                        // Re-index and implode
                        $new_ids_str = implode(',', array_values($updated_ids));
                
                        // Update back into DB
                        $UQ = $conn->prepare("UPDATE pinned_fundraisers SET fundraiser_id = ? WHERE user_id = ?");
                        $UQ->bind_param('si', $new_ids_str, $user_id);
                        $UQ->execute();
                    }
                
                    echo "<script>window.location='';</script>";
                }
                ?>



                    
                    
<!--                <div class="social-wrapper">-->
<!--                  <div class="social-icons">-->
<!--                  <?php-->
<!--$fetch = $conn->prepare("SELECT * FROM social_links WHERE user_id = ?");-->
<!--$fetch->bind_param("i", $user_id);-->
<!--$fetch->execute();-->
<!--$result = $fetch->get_result();-->
<!--$social = $result->fetch_assoc();-->
<!--?>-->
<!--<?php if (!empty($social)) { ?>-->
<!--  <?php if (!empty($social['facebook'])): ?>-->
<!--    <a href="<?php echo htmlspecialchars($social['facebook']); ?>" style="background:#1877F2;color:#FFF;width:30px;height:30px;display:flex;align-items:center;justify-content:center;border-radius:50px;" target="_blank">-->

<!--      <i class="fa-brands fa-square-facebook social-icon"></i>-->
<!--    </a>-->
<!--  <?php endif; ?>-->
<!--  <?php if (!empty($social['linkedin'])): ?>-->
<!--    <a href="<?php echo htmlspecialchars($social['linkedin']); ?>"  style="background:#0A66C2;color:#FFF;width:30px;height:30px;display:flex;align-items:center;justify-content:center;border-radius:50px;" target="_blank">-->
<!--     <i class="fa-brands fa-linkedin"></i>-->
<!--    </a>-->
<!--  <?php endif; ?>-->
<!--  <?php if (!empty($social['twitter'])): ?>-->
<!--    <a href="<?php echo htmlspecialchars($social['twitter']); ?>"  style="background:#000;color:#FFF;width:30px;height:30px;display:flex;align-items:center;justify-content:center;border-radius:50px;" target="_blank">-->
<!--     <i class="fa-brands fa-square-twitter"></i>-->
<!--    </a>-->
<!--  <?php endif; ?>-->
<!--  <?php if (!empty($social['pinterest'])): ?>-->
<!--    <a href="<?php echo htmlspecialchars($social['pinterest']); ?>"  style="background:#E60023;color:#FFF;width:30px;height:30px;display:flex;align-items:center;justify-content:center;border-radius:50px;" target="_blank">-->
<!--      <i class="fa-brands fa-square-pinterest"></i>-->
<!--    </a>-->
<!--  <?php endif; ?>-->
<!--  <?php if (!empty($social['instagram'])): ?>-->
<!--    <a href="<?php echo htmlspecialchars($social['instagram']); ?>"  style="background:linear-gradient(to right,#833ab4,#fd1d1d,#fcb045);color:#FFF;width:30px;height:30px;display:flex;align-items:center;justify-content:center;border-radius:50px;" target="_blank">-->
<!--      <i class="fa-brands fa-square-instagram"></i>-->
<!--    </a>-->
<!--  <?php endif; ?>-->
<!--  <?php if (!empty($social['youtube'])): ?>-->
<!--    <a href="<?php echo htmlspecialchars($social['youtube']); ?>"  style="background:#FF0033;color:#FFF;width:30px;height:30px;display:flex;align-items:center;justify-content:center;border-radius:50px;" target="_blank">-->
<!--      <i class="fa-brands fa-square-youtube"></i>-->
<!--    </a>-->
<!--  <?php endif; ?>-->
<!--<?php } else { ?>-->
<!--  <p style="color: gray;">No social links added yet.</p>-->
<!--<?php } ?>-->

<!--                  </div>-->
<!--                  <button class="add-social-btn" data-bs-toggle="modal" data-bs-target="#exampleModalSocial">+ add Social</button>-->
<!--                </div>                    -->
                  
                  
              <div class="profile-share-card">
                  <div class="left-content">
                    <p class="message">
                      Lorem ipsum dolor sit amet consectetur.<br>
                      Suscipit id ac egestas elit in auctor.
                    </p>
                    <p class="share">
                      Share Profile <span class="arrow">↩</span>
                    </p>
                  </div>
                
                  <div class="avatar-stack">
                    <img src="./Images/Group 1000002118.png" class="bubble" alt="Bubbled Avatars">
                  </div>
                </div>
                 
            </div>
        </div>
           
    </div>

    <?php include('../inc/footer_links.php'); ?>
<script>
    $('#pin_fundraisers_submit').hide();
    $('#pin_fundraisers').show();
    $('#pin_fundraisers').on('click',function(e){
        e.preventDefault();
        $('#pinnign_here_div').hide();
        $('#bioMenu').show();
        $(this).hide();
          $('#pin_fundraisers_submit').show();
    })
    $('#edit_pinned_fundraisers').on('click',function(e){
        e.preventDefault();
           $('#pinnign_here_div').hide();
        $('#bioMenu').show();
        $("#pin_fundraisers").hide();
          $('#pin_fundraisers_submit').show();
    })
</script>
<!-- Modal -->
<div class="modal fade" id="exampleModalSocial" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="" method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Social Links</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Social Media Fields -->
        <div class="mb-3">
          <label for="facebook" class="form-label">Facebook</label>
          <input type="url" class="form-control" name="facebook" id="facebook" value="<?php echo htmlspecialchars($social['facebook'] ?? ''); ?>">
        </div>
        <div class="mb-3">
          <label for="linkedin" class="form-label">LinkedIn</label>
          <input type="url" class="form-control" name="linkedin" id="linkedin" value="<?php echo htmlspecialchars($social['linkedin'] ?? ''); ?>">
        </div>
        <div class="mb-3">
          <label for="twitter" class="form-label">Twitter</label>
          <input type="url" class="form-control" name="twitter" id="twitter" value="<?php echo htmlspecialchars($social['twitter'] ?? ''); ?>">
        </div>
        <div class="mb-3">
          <label for="pinterest" class="form-label">Pinterest</label>
          <input type="url" class="form-control" name="pinterest" id="pinterest" value="<?php echo htmlspecialchars($social['pinterest'] ?? ''); ?>">
        </div>
        <div class="mb-3">
          <label for="instagram" class="form-label">Instagram</label>
          <input type="url" class="form-control" name="instagram" id="instagram" value="<?php echo htmlspecialchars($social['instagram'] ?? ''); ?>">
        </div>
        <div class="mb-3">
          <label for="youtube" class="form-label">YouTube</label>
          <input type="url" class="form-control" name="youtube" id="youtube" value="<?php echo htmlspecialchars($social['youtube'] ?? ''); ?>">
        </div>
        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
      </div>
      <div class="modal-footer">
        <button type="submit" name="update_social_links" class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</div>
       
<?php
  // Load available admin avatars
        $avatars_rs = $conn->query("SELECT id, name, file_path FROM user_avatars ORDER BY sort_order ASC, id ASC");
        $avatars = [];
        while ($avatars_rs && $row = $avatars_rs->fetch_assoc()) { $avatars[] = $row; }
?>
<!-- Modal -->
<div class="modal fade" id="exampleModalUpdateProfile" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <form action="" method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="user_id" value="<?php echo (int)$user['id']; ?>">
        <input type="hidden" name="avatar_id" id="chosen_avatar_id" value="">
            <input type="hidden" name="fname" class="form-control" value="<?php echo htmlspecialchars($user['fname']); ?>">
            <input type="hidden" name="lname" class="form-control" value="<?php echo htmlspecialchars($user['lname']); ?>">
            <input type="hidden" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>">
            <input type="hidden" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>">
            <input type="hidden" name="Bio" class="form-control" value="<?php echo htmlspecialchars($user['Bio']); ?>">
            <input type="hidden" name="address" class="form-control" value="<?php echo htmlspecialchars($user['address']); ?>">
            <input type="hidden" name="city" class="form-control" value="<?php echo htmlspecialchars($user['city']); ?>">
            <input type="hidden" name="zip" class="form-control" value="<?php echo htmlspecialchars($user['zip']); ?>">
            <input type="hidden" name="country" class="form-control" value="<?php echo htmlspecialchars($user['country']); ?>">




        <!-- Preview (shared) -->
        <?php
          $existingImage = !empty($user['image']) ? 'Images/' . $user['image'] : 'Images/profile.png';
        ?>
        <div class="mb-3 text-center">
          <img id="preview" src="<?php echo htmlspecialchars($existingImage); ?>" alt="Preview" style="max-width: 120px; border-radius: 50%; border:1px solid #eee;">
        </div>

        <!-- Tabs -->
        <ul class="nav nav-tabs" id="imgTab" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="upload-tab" data-bs-toggle="tab" data-bs-target="#upload-pane" type="button" role="tab">Upload Photo</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="avatar-tab" data-bs-toggle="tab" data-bs-target="#avatar-pane" type="button" role="tab">Choose Avatar</button>
          </li>
        </ul>

        <div class="tab-content border border-top-0 p-3">
          <!-- Upload pane -->
          <div class="tab-pane fade show active" id="upload-pane" role="tabpanel" aria-labelledby="upload-tab">
            <label class="form-label">Profile Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            <div class="form-text">JPG/PNG up to 5MB.</div>
          </div>

          <!-- Avatar pane -->
          <div class="tab-pane fade" id="avatar-pane" role="tabpanel" aria-labelledby="avatar-tab">
            <?php if (count($avatars)): ?>
              <style>
                .avatar-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(90px,1fr));gap:12px;}
                .avatar-cell{border:2px solid transparent;border-radius:10px;padding:6px;background:#fff;cursor:pointer;transition:.15s;}
                .avatar-cell:hover{box-shadow:0 2px 8px rgba(0,0,0,.08)}
                .avatar-cell.selected{border-color:#0d6efd;background:#eef5ff;}
                .avatar-cell img{width:100%;aspect-ratio:1/1;object-fit:cover;border-radius:8px;}
                .avatar-name{font-size:12px;margin-top:6px;text-align:center;color:#444;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
              </style>
              <div class="avatar-grid" id="avatarGrid">
                  <?php
                    $avaRes = $conn->query("SELECT id, file_path, name FROM user_avatars ORDER BY sort_order, id");
                    while ($ava = $avaRes->fetch_assoc()):
                      // DB has "assets/avatars/xxx.png" but files live in "portal/assets/avatars/..."
                      $publicUrl = '../portal/' . ltrim($ava['file_path'], '/'); // 👈 add portal/
                    ?>
                      <div class="avatar-cell"
                          data-id="<?= (int)$ava['id'] ?>"
                          data-src="<?= htmlspecialchars($publicUrl) ?>"
                          style="width:72px;height:72px;border:2px dashed #ccc;border-radius:10px;display:flex;align-items:center;justify-content:center;cursor:pointer;">
                        <img src="<?= htmlspecialchars($publicUrl) ?>" alt=""
                            style="max-width:100%;max-height:100%;border-radius:8px;">
                      </div>
                    <?php endwhile; ?>
              </div>
              <div class="form-text mt-2">Click an avatar to select it. Saving will apply the selected avatar.</div>
            <?php else: ?>
              <div class="text-muted">No avatars available yet.</div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" name="update_profile" class="btn btn-primary" style="background: #fdf3e7; color: #000; ">Save changes</button>
      </div>
    </form>
  </div>
</div>
<?php

if (isset($_POST['prefs_form'])) {
    function update_user_pref($conn, $user_id, $key, $raw) {
        $key = strtolower(trim($key));
        if ($key === '') return;

        if (is_array($raw)) {
            $values = $raw;
        } else {
            $raw = trim((string)$raw);
            if ($raw === '') {
                $values = [];
            } else {
                $parts  = explode('|', $raw);
                $values = array_map('trim', $parts);
            }
        }
        // if($key == 'bill_priority'){
        //   echo "<pre>".print_r( $values, 1)."</pre>";die;
        // }

        $del = $conn->prepare("DELETE FROM user_prefs WHERE user_id = ? AND pref_key = ?");
        $del->bind_param('is', $user_id, $key);
        $del->execute();
        $del->close();

        if (empty($values)) return;

        
        $priority = 1;
        foreach ($values as $val) {
            if ($val === '') continue;
            $v = $val;
            $ins = $conn->prepare(
                "INSERT INTO user_prefs (user_id, priority, pref_key, pref_value) 
                VALUES (?,?,?,?)"
            );
            $ins->bind_param('iiss', $user_id, $priority, $key, $v);
            $ins->execute();
            $ins->close();
            $priority++;
        }
    }

    update_user_pref($conn, $user_id, 'demographic',   $_POST['pref_demographic']   ?? '');
    update_user_pref($conn, $user_id, 'religion',      $_POST['pref_religion']      ?? '');
    update_user_pref($conn, $user_id, 'university',    $_POST['pref_university']    ?? '');
    update_user_pref($conn, $user_id, 'interest',      $_POST['pref_interest']      ?? '');
    update_user_pref($conn, $user_id, 'bill_priority', $_POST['bill_priority_order'] ?? '');

    echo "<script>window.location='';</script>";
}

if (isset($_POST['update_social_links'])) {
    $user_id   = $_POST['user_id'];
    $facebook  = trim($_POST['facebook']);
    $linkedin  = trim($_POST['linkedin']);
    $twitter   = trim($_POST['twitter']);
    $pinterest = trim($_POST['pinterest']);
    $instagram = trim($_POST['instagram']);
    $youtube   = trim($_POST['youtube']);

    // Check if record exists
    $check = $conn->prepare("SELECT id FROM social_links WHERE user_id = ?");
    $check->bind_param("i", $user_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // UPDATE
        $update = $conn->prepare("UPDATE social_links SET facebook=?, linkedin=?, twitter=?, pinterest=?, instagram=?, youtube=? WHERE user_id=?");
        $update->bind_param("ssssssi", $facebook, $linkedin, $twitter, $pinterest, $instagram, $youtube, $user_id);
        $update->execute();
    } else {
        // INSERT
        $insert = $conn->prepare("INSERT INTO social_links (user_id, facebook, linkedin, twitter, pinterest, instagram, youtube) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $insert->bind_param("issssss", $user_id, $facebook, $linkedin, $twitter, $pinterest, $instagram, $youtube);
        $insert->execute();
    }

    echo "<script>window.location='';</script>";
}
?>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="" method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">

          <div class="col-md-6">
            <label>First Name</label>
            <input type="text" name="fname" class="form-control" value="<?php echo htmlspecialchars($user['fname']); ?>">
          </div>
          <div class="col-md-6">
            <label>Last Name</label>
            <input type="text" name="lname" class="form-control" value="<?php echo htmlspecialchars($user['lname']); ?>">
          </div>
          <div class="col-md-6">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>">
          </div>
          <div class="col-md-6">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>">
          </div>
          <div class="col-12">
            <label>Bio</label>
            <textarea name="Bio" class="form-control"><?php echo htmlspecialchars($user['Bio']); ?></textarea>
          </div>
          <div class="col-md-6">
            <label>Address</label>
            <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($user['address']); ?>">
          </div>
          <div class="col-md-3">
            <label>City</label>
            <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($user['city']); ?>">
          </div>
          <div class="col-md-3">
            <label>Zip</label>
            <input type="text" name="zip" class="form-control" value="<?php echo htmlspecialchars($user['zip']); ?>">
          </div>
          <div class="col-md-6">
            <label>State</label>
            <input type="text" name="country" class="form-control" value="<?php echo htmlspecialchars($user['country']); ?>">
          </div>
          <div class="col-md-6 d-none">
            <label>Profile Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*" onchange="previewImage(event)">
            <?php
              $existingImage = !empty($user['image']) ? 'Images/' . $user['image'] : 'Images/profile.png';
            ?>
            <img id="preview" src="<?php echo $existingImage; ?>" alt="Preview" style="max-width: 100px; margin-top: 10px;">

          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="update_profile" class="btn btn-primary">Save changes</button>
      </div>
    </form>
  </div>
</div>


<!-- Modal -->
<div class="modal fade" id="exampleShareModal" tabindex="-1" aria-labelledby="exampleShareModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <form action="" method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-center" id="exampleShareModalLabel">Share Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-12 text-center">
            <input type="text" id="share_link" class="form-control" value="https://evergracefinancial.com/profile.php?user=<?= $user['id'] ?>" readonly style=" margin-bottom: 1rem; ">
              <p id="shareStatus" style=" color: green; display: none; ">Link copied!</p>
              <button type="button" name="share_profile" class="btn btn-success" onclick="copyTextToClipboard(document.getElementById('share_link').value)">Copy Link</button>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
<style>
        
        .religion_children {
            display: none;
            position: absolute;
            background: #ffffff;
            left: 210px;
            top: 0;
            width: 100%;
            border-radius: 8px;
            border: 1px solid #00000026;
        }
        
        .Religion_item.has-children > .religion_label:hover {
            background-color: #f0f0f0;
        }
        
        .small_chevron {
            transition: transform 0.2s;
        }
        
        .small_chevron.rotate {
            transform: rotate(90deg);
        }
        
        .university_item {
    padding: 4px 8px;
}

.university_label {
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 4px 6px;
    border-radius: 4px;
    transition: background-color 0.2s;
}

.university_label:hover {
    background-color: #f5f5f5;
}

.small_chevron {
    transition: transform 0.2s;
    font-size: 10px;
    margin-left: auto;
}

.small_chevron.rotate {
    transform: rotate(90deg);
}

.university_children {
    display: none;
    position: absolute;
            background: #ffffff;
            left: 210px;
            top: 0;
            width: 100%;
            border-radius: 8px;
            border: 1px solid #00000026;
}
.search_result_item{
  text-align: left;
}

    </style>  
<script>
         $(document).ready(function () {
    // Religion dropdown open/close on click of main title
    $("#Select_Religion_dropdown").on("click", function () {
        $("#religion_dropdown").toggle();
    });

    // Hover to open/close child religions
    $(document).on("mouseenter", ".Religion_item.has-children", function () {
        $(this).children(".religion_children").stop(true, true).slideDown(200);
        $(this).find(".small_chevron").addClass("rotate");
    });

    $(document).on("mouseleave", ".Religion_item.has-children", function () {
        $(this).children(".religion_children").stop(true, true).slideUp(200);
        $(this).find(".small_chevron").removeClass("rotate");
    });

    // When user clicks a leaf item (no children)
        $(document).on("click", ".Religion_item:not(.has-children) .religion_label", function (e) {
            e.stopPropagation();
            var value = $(this).closest(".Religion_item").data("religion");
            $("#Select_Religion_dropdown span").text(value);
            $("#current_religion").text(value);
            $("#pref_religion").val(value);
            $("#religion_dropdown").hide();
            console.log("Selected religion:", value);
            $("#life_prefs_form").submit();
        });

});


$(document).ready(function () {
    // University dropdown open/close
    $("#Select_University_dropdown").on("click", function () {
        $("#university_dropdown").toggle();
    });

    // Hover to show/hide sub-universities
    $(document).on("mouseenter", ".university_item.has-children", function () {
        $(this).children(".university_children").stop(true, true).slideDown(200);
        $(this).find(".small_chevron").addClass("rotate");
    });

    $(document).on("mouseleave", ".university_item.has-children", function () {
        $(this).children(".university_children").stop(true, true).slideUp(200);
        $(this).find(".small_chevron").removeClass("rotate");
    });

    // When user clicks a leaf (no children)
    $(document).on("click", ".university_item:not(.has-children) .university_label", function (e) {
        e.stopPropagation();
        var value = $(this).closest(".university_item").data("university");
        $("#Select_University_dropdown span").text(value);
        $("#current_university").text(value);
        $("#pref_university").val(value);
        $("#university_dropdown").hide();
        console.log("Selected university:", value);
        $("#life_prefs_form").submit();
    });

});


     </script>

<script>
$(document).ready(function () {
    // Demographic dropdown
    // $("#Select_Demographic_dropdown").on("click", function () {
    //     $("#area_Demographic_dropdown").toggle();
    // });

    // Multi-select Demographic
    $(document).on("click", "#Search_Demographic_results .Demographic_item", function (e) {
        e.stopPropagation();
        $(this).toggleClass("selected");

        var selected = [];
        $("#Search_Demographic_results .Demographic_item.selected").each(function () {
            selected.push($(this).data("demographic"));
        });

        var text = selected.length ? selected.join(" | ") : "Demographic";
        $("#Select_Demographic_dropdown span").text(text);
        $("#current_demographic").text(selected.length ? text : "None selected");
        $("#pref_demographic").val(selected.join(" | "));

        $("#life_prefs_form").submit();
    });

    // Interests dropdown
    // $("#Select_Interests_dropdown").on("click", function () {
    //     $("#area_Interests_dropdown").toggle();
    // });

    $(document).on("click", "#area_Interests_dropdown .interest_item", function (e) {
        e.stopPropagation();
        $(this).toggleClass("selected");

        var selected = [];
        $("#area_Interests_dropdown .interest_item.selected").each(function () {
            selected.push($(this).data("interest_item"));
        });

        var text = selected.length ? selected.join(" | ") : "Interests";
        $("#Select_Interests_dropdown span").text(text);
        $("#current_interests").text(selected.length ? text : "None selected");
        $("#pref_interest").val(selected.join(" | "));

        $("#life_prefs_form").submit();
    });
});
</script>
<script>
$(document).ready(function () {
    // When user toggles a Demographic tile in the lower section
    $(document).on("change", ".Demographic_wrapper input[name='Demographic[]']", function () {
        var val = $(this).val();

        // Handle "No preference" exclusivity
        if (val === "No preference") {
            if (this.checked) {
                // uncheck all others if No preference is selected
                $(".Demographic_wrapper input[name='Demographic[]']")
                    .not(this)
                    .prop("checked", false);
            }
        } else {
            // if a specific demographic is checked, uncheck "No preference"
            $(".Demographic_wrapper input[name='Demographic[]'][value='No preference']")
                .prop("checked", false);
        }

        // Collect all checked, excluding "No preference"
        var selected = [];
        $(".Demographic_wrapper input[name='Demographic[]']:checked").each(function () {
            var v = $(this).val();
            if (v && v !== "No preference") {
                selected.push(v);
            }
        });

        // Build display text
        var text = selected.length ? selected.join(" | ") : "Demographic";

        // Update hidden field used by life_prefs_form
        $("#pref_demographic").val(selected.join(" | "));

        // Sync top dropdown label + 'Currently Selected' line
        $("#Select_Demographic_dropdown span").text(text);
        $("#current_demographic").text(selected.length ? text : "None selected");

        // Persist to DB via same handler used by "Your Life"
        $("#life_prefs_form").submit();
    });
});
</script>
<script>
$(function () {
    var editMode       = false;
    var originalOrder  = [];
    var currentOrder   = [];
    var selectionOrder = [];

    // Initial order from DOM (what PHP rendered = current DB order or default)
    $("#bill_priority_row .bill-tile").each(function () {
        var key = $(this).data("bill-key");
        if (key && originalOrder.indexOf(key) === -1) {
            originalOrder.push(key);
        }
    });

    currentOrder = originalOrder.slice();

    function updateHiddenOrder(order) {
        $("#bill_priority_order").val(order.join(" | "));
    }

    function renderNumbersFromOrder(order) {
        var numMap = {
            1: "/assets/images/one.png",
            2: "/assets/images/two.png",
            3: "/assets/images/three.png",
            4: "/assets/images/four.png"
        };

        $("#bill_priority_row .bill-tile").each(function () {
            var key = $(this).data("bill-key");
            var idx = order.indexOf(key);
            var pos = idx + 1;
            var $num = $(this).find(".bil_number_image");

            if (idx === -1 || !numMap[pos]) {
                $num.hide();
            } else {
                $num.attr("src", numMap[pos]).show();
            }
        });
    }

    // Initial view state
    renderNumbersFromOrder(currentOrder);
    updateHiddenOrder(currentOrder);

    // Edit priorities
    $("#edit_bill_priority_btn").on("click", function () {
        editMode       = true;
        selectionOrder = [];

        $("#bill_priority_row").addClass("bill-edit-mode");
        $("#bill_priority_row .bill-tile").removeClass("selected");

        $("#edit_bill_priority_btn").addClass("d-none");
        $("#save_bill_priority_btn, #cancel_bill_priority_btn").removeClass("d-none");
    });

    // Cancel edit
    $("#cancel_bill_priority_btn").on("click", function () {
        editMode       = false;
        selectionOrder = [];

        $("#bill_priority_row").removeClass("bill-edit-mode");
        $("#bill_priority_row .bill-tile").removeClass("selected");

        renderNumbersFromOrder(currentOrder);
        updateHiddenOrder(currentOrder);

        $("#edit_bill_priority_btn").removeClass("d-none");
        $("#save_bill_priority_btn, #cancel_bill_priority_btn").addClass("d-none");
    });

    // Click tiles only in edit mode: toggle selection
    $("#bill_priority_row").on("click", ".bill-tile", function (e) {
        if (!editMode) return;
        e.preventDefault();

        var key = $(this).data("bill-key");
        if (!key) return;

        var idx = selectionOrder.indexOf(key);
        if (idx === -1) {
            selectionOrder.push(key);      // add at the end
            $(this).addClass("selected");
        } else {
            selectionOrder.splice(idx, 1); // remove
            $(this).removeClass("selected");
        }
    });

    // Save priorities
    $("#save_bill_priority_btn").on("click", function () {
        editMode = false;
        $("#bill_priority_row").removeClass("bill-edit-mode");
        $("#bill_priority_row .bill-tile").removeClass("selected");

        var newOrder = [];

        // 1) Selected ones first (in click order)
        selectionOrder.forEach(function (k) {
            if (newOrder.indexOf(k) === -1) {
                newOrder.push(k);
            }
        });

        // 2) Rest in previous order
        currentOrder.forEach(function (k) {
            if (newOrder.indexOf(k) === -1) {
                newOrder.push(k);
            }
        });

        currentOrder = newOrder;

        updateHiddenOrder(currentOrder);
        renderNumbersFromOrder(currentOrder);

        $("#edit_bill_priority_btn").removeClass("d-none");
        $("#save_bill_priority_btn, #cancel_bill_priority_btn").addClass("d-none");

        // Persist via prefs_form
        $("#life_prefs_form").submit();
    });
});
</script>


<script>
function previewImage(event) {
  const output = document.getElementById('preview');
  output.src = URL.createObjectURL(event.target.files[0]);
}

function copyTextToClipboard(text) {
  navigator.clipboard.writeText(text)
    .then(() => {
      $("#shareStatus").fadeIn();
      console.log('Text successfully copied to clipboard');
      // Optional: Provide user feedback, e.g., an alert or a temporary message
      // alert('Text copied!'); 
    })
    .catch(err => {
      console.error('Failed to copy text: ', err);
      // Optional: Handle errors, e.g., inform the user that copying failed
      // alert('Failed to copy text.');
    });
}

$(document).on('click', `.organization_item, .Demographic_item, .interest_item`, function () {
    $('.Area_drop_down').hide();
});

$(document).on('click', '.Religion_item, .university_item', function (e) {
    e.stopPropagation();

    if ($(this).hasClass('has-children')) {
        return;
    }

    $('.Area_drop_down').hide();
});

</script>
<?php
    if (isset($_POST['update_profile'])) {
        $id = $_POST['user_id'];
        $fname = $conn->real_escape_string($_POST['fname']);
        $lname = $conn->real_escape_string($_POST['lname']);
        $email = $conn->real_escape_string($_POST['email']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $bio = $conn->real_escape_string($_POST['Bio']);
        $address = $conn->real_escape_string($_POST['address']);
        $city = $conn->real_escape_string($_POST['city']);
        $zip = $conn->real_escape_string($_POST['zip']);
        $country = $conn->real_escape_string($_POST['country']);
    
        // --- BEGIN robust image/ avatar handling ---
        $imgSQL = ""; // appended to UPDATE
        // 1) If a file was uploaded, prefer that
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg','jpeg','png','webp'])) {
                die("Unsupported image type.");
            }
            if ($_FILES['image']['size'] > 5*1024*1024) {
                die("Image too large.");
            }
            $newName = uniqid('IMG_') . '.' . $ext;
            $target  = __DIR__ . '/Images/' . $newName;
            if (!is_dir(__DIR__ . '/Images')) mkdir(__DIR__ . '/Images', 0777, true);
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                die("Image upload failed.");
            }
            $imgSQL = ", image='".$conn->real_escape_string($newName)."'";

        } else {
            $avatar_id = isset($_POST['avatar_id']) ? (int)$_POST['avatar_id'] : 0;
            if ($avatar_id > 0) {
                $resAva = $conn->query("SELECT file_path FROM user_avatars WHERE id=".$avatar_id." LIMIT 1");
                if ($resAva && $rowAva = $resAva->fetch_assoc()) {
                    $srcRel = trim($rowAva['file_path'] ?? '');   // e.g. "assets/avatars/4f5f....png"
                    if ($srcRel !== '') {
                        $PROJECT_ROOT = dirname(__DIR__);                  // parent of /user
                        $DOCROOT      = rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/');

                        // Try with and without "portal/" so both layouts work
                        $candidates = [
                            // with portal/
                            $PROJECT_ROOT . '/portal/' . ltrim($srcRel, '/'),
                            __DIR__ . '/../portal/' . ltrim($srcRel, '/'),
                            $DOCROOT ? $DOCROOT . '/portal/' . ltrim($srcRel, '/') : null,

                            // fallback without portal/
                            $PROJECT_ROOT . '/' . ltrim($srcRel, '/'),
                            __DIR__ . '/../' . ltrim($srcRel, '/'),
                            $DOCROOT ? $DOCROOT . '/' . ltrim($srcRel, '/') : null,
                        ];
                        $candidates = array_filter($candidates);

                        $srcFs = null;
                        foreach ($candidates as $c) {
                            if (is_file($c) && is_readable($c)) { $srcFs = $c; break; }
                        }

                        if ($srcFs) {
                            $imagesDir = __DIR__ . '/Images';               // /user/Images
                            if (!is_dir($imagesDir)) @mkdir($imagesDir, 0777, true);
                            $ext = strtolower(pathinfo($srcFs, PATHINFO_EXTENSION));
                            if (!in_array($ext, ['jpg','jpeg','png','webp'])) $ext = 'png';
                            $newName = uniqid('AV_', true) . '.' . $ext;
                            $destFs  = $imagesDir . '/' . $newName;

                            if (@copy($srcFs, $destFs)) {
                                // keep existing rendering logic: Users.image holds just the filename in /user/Images
                                $imgSQL = ", image='" . $conn->real_escape_string($newName) . "'";
                            } else {
                                error_log("[profile] avatar copy FAILED $srcFs -> $destFs");
                            }
                        } else {
                            error_log("[profile] avatar source not found for: $srcRel");
                        }
                    }
                }
            }
        }
    
        $sql = "UPDATE Users SET fname='$fname', lname='$lname', email='$email', phone='$phone',
                Bio='$bio', address='$address', city='$city', zip='$zip', country='$country' $imgSQL
                WHERE id=$id";
    
        if ($conn->query($sql)) {
            echo "<script> window.location=''; </script>";
            exit;
        } else {
            echo "Error: " . $conn->error;
        }
    }
?>
<script>
  // Preview on file upload
  document.getElementById('image')?.addEventListener('change', function(e){
    if (e.target.files && e.target.files[0]) {
      document.getElementById('preview').src = URL.createObjectURL(e.target.files[0]);
      // If uploading, clear avatar choice
      document.getElementById('chosen_avatar_id').value = '';
      document.querySelectorAll('.avatar-cell.selected').forEach(el=>el.classList.remove('selected'));
    }
  });

  // Avatar select
  document.getElementById('avatarGrid')?.addEventListener('click', function(e){
    const cell = e.target.closest('.avatar-cell');
    if (!cell) return;
    document.querySelectorAll('.avatar-cell.selected').forEach(el=>el.classList.remove('selected'));
    cell.classList.add('selected');
    document.getElementById('chosen_avatar_id').value = cell.dataset.id;
    // live preview update (optional)
    const prev = document.getElementById('preview');
    if (prev && cell.dataset.src) prev.src = cell.dataset.src;
    // clear uploader so it doesn't override avatar
    const file = document.getElementById('image');
    if (file) file.value = '';
  });


</script>
</body>

</html>