<?php
session_start();
include("db/config.php");
if (isset($_POST['type']) && $_POST['type'] == 'ajax_fundraiser_search') {
    $filters = isset($_POST['filters']) ? json_decode(json_encode($_POST['filters']), true) : [];

    // Base query
    $query = "SELECT * FROM fund_raise_applications WHERE status = '2'";
    $params = [];
    $types = "";

    // Build conditions dynamically
    if (!empty($filters['state'])) {
        $query .= " AND state = ?";
        $params[] = $filters['state'];
        $types .= "s";
    }
    if (!empty($filters['bill_type'])) {
        $query .= " AND what_best_desc = ?";
        $params[] = $filters['bill_type'];
        $types .= "s";
    }
    if (!empty($filters['religion'])) {
        $query .= " AND religion = ?";
        $params[] = $filters['religion'];
        $types .= "s";
    }
    if (!empty($filters['university'])) {
        $query .= " AND university = ?";
        $params[] = $filters['university'];
        $types .= "s";
    }
    if (!empty($filters['interest'])) {
        $query .= " AND interest = ?";
        $params[] = $filters['interest'];
        $types .= "s";
    }
    if (!empty($filters['medical'])) {
        $query .= " AND what_best_desc = ?";
        $params[] = $filters['medical'];
        $types .= "s";
    }

    // Order results
    $query .= " ORDER BY id DESC";

    // Prepare and execute query
    $stmt = mysqli_prepare($conn, $query);
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 mt-4">
                <div class="fund_raisers_grid_item">
                    <h4 class="fund_raisers_grid_item_heading">
                        <?php
                        $sql = "SELECT * FROM donee_information WHERE application_id = ?";
                        $stmt_name = mysqli_prepare($conn, $sql);
                        mysqli_stmt_bind_param($stmt_name, "i", $row['id']);
                        mysqli_stmt_execute($stmt_name);
                        $res = mysqli_stmt_get_result($stmt_name);
                        $row_name = mysqli_fetch_assoc($res);
                        echo htmlspecialchars($row_name['fname']);
                        mysqli_stmt_close($stmt_name);
                        ?>
                    </h4>
                    <div class="grid_image_wrapper">
                        <a href="Fundraisers-Profile-Page.php?id=<?php echo $row['id']; ?>">
                            <?php
                            if ($row['cover_photo']) {
                                echo '<img src="' . htmlspecialchars($row['cover_photo']) . '" alt="">';
                            } else {
                                echo '<img src="./assets/images/dummy_girl.png" alt="">';
                            }
                            ?>
                        </a>
                        <div class="location_bedge">
                            <i class="fa-solid fa-location-dot"></i>
                            <?php echo htmlspecialchars($row['state']); ?>
                        </div>
                        <svg width="51" height="40" viewBox="0 0 51 40" fill="none" xmlns="http://www.w3.org/2000/svg" class="verified_tag">
                            <path d="M17.6182 40L13.2136 33.9048L4.86818 32.381L5.67955 25.3333L0 20L5.67955 14.6667L4.86818 7.61905L13.2136 6.09524L17.6182 0L25.5 2.7619L33.3818 0L37.7864 6.09524L46.1318 7.61905L45.3204 14.6667L51 20L45.3204 25.3333L46.1318 32.381L37.7864 33.9048L33.3818 40L25.5 37.2381L17.6182 40ZM23.0659 26.7619L36.1636 16L32.9182 13.2381L23.0659 21.3333L18.0818 17.3333L14.8364 20L23.0659 26.7619Z" fill="#FFCC4A" />
                        </svg>
                    </div>
                    <div class="fund_raisers_grid_item_details_wrapper">
                        <a style="text-decoration:none;" href="Fundraisers-Profile-Page.php?id=<?php echo $row['id']; ?>">
                            <h1 class="fund_raisers_grid_item_title">
                                <?php echo htmlspecialchars($row['fundraiser_title']); ?>
                            </h1>
                        </a>
                        <div class="fund_raisers_grid_item_medical_icons_wrapper">
                            <span class="fund_raisers_grid_item_medical_icons_title"><?php echo htmlspecialchars($row['what_best_desc']); ?>:</span>
                            <span class="fund_raisers_grid_item_medical_icon">
                                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <!-- SVG content unchanged; keeping it concise -->
                                </svg>
                            </span>
                            <span class="fund_raisers_grid_item_medical_icon">
                                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <!-- SVG content unchanged -->
                                </svg>
                            </span>
                        </div>
                        <div class="fund_raisers_grid_item_prograssbar_wrapper mt-2">
                            <?php
                            $q_pay = "SELECT SUM(donated_amount) as total_donation FROM donations WHERE fundraiser_id = ?";
                            $stmt_pay = mysqli_prepare($conn, $q_pay);
                            mysqli_stmt_bind_param($stmt_pay, "i", $row['id']);
                            mysqli_stmt_execute($stmt_pay);
                            $pay_run = mysqli_stmt_get_result($stmt_pay);
                            $row_pay = mysqli_fetch_assoc($pay_run);
                            $progress = 0;
                            $remaining = $row['target_amount'];
                            if ($row_pay['total_donation'] >= $row['target_amount']) {
                                $progress = 100;
                            } else {
                                $remaining = $row['target_amount'] - $row_pay['total_donation'];
                                $progress = floor(($row_pay['total_donation'] / $row['target_amount']) * 100);
                            }
                            mysqli_stmt_close($stmt_pay);
                            ?>
                            <div class="progress fund_raisers_grid_item_prograssbar_outer">
                                <div class="progress-bar fund_raisers_grid_item_prograssbar_inner" role="progressbar" style="width: <?php echo $progress; ?>%" aria-valuenow="<?php echo $progress; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-6">
                                    <span class="fund_raisers_grid_item_goal">Goal: $<?php echo number_format($row['target_amount']); ?></span>
                                </div>
                                <div class="col-6 text-end">
                                    <?php if ($progress == 100) { ?>
                                        <span class="fund_raisers_grid_item_remaining">Completed</span>
                                    <?php } else { ?>
                                        <span class="fund_raisers_grid_item_remaining">Remaining: $<?php echo number_format($remaining); ?></span>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <ul class="fund_raisers_grid_item_tags_wrapper">
                            <li class="mb-2">
                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7.92446 2.10156H9.98943V6.23151H13.7752V8.29648H9.98943V15.868H7.92446V8.29648H4.13867V6.23151H7.92446V2.10156Z" fill="white" />
                                </svg>
                                <span><?php echo htmlspecialchars($row['religion']); ?></span>
                            </li>
                            <li class="mb-2">
                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_1133_823)">
                                        <path d="M8.82239 1.82617L0.5625 5.68079L2.76514 6.67198V8.54422C2.10435 8.76448 1.66382 9.42527 1.66382 10.0861C1.66382 10.7469 2.10435 11.4076 2.76514 11.6279V11.738L1.77395 14.0508C1.44356 15.042 1.66382 16.1433 3.3158 16.1433C4.96778 16.1433 5.18804 15.042 4.85764 14.0508L3.86646 11.738C4.52725 11.4076 4.96778 10.857 4.96778 10.0861C4.96778 9.31514 4.52725 8.76448 3.86646 8.54422V7.22264L8.82239 9.53541L17.0823 5.68079L8.82239 1.82617ZM13.6682 8.98475L8.71226 11.1874L6.0691 9.97593V10.0861C6.0691 10.857 5.7387 11.5178 5.18804 12.0684L5.84883 13.6103V13.7204C5.95896 14.1609 6.0691 14.6015 5.95896 15.042C6.72989 15.3724 7.61094 15.5927 8.71226 15.5927C12.3466 15.5927 13.6682 13.39 13.6682 12.2887V8.98475Z" fill="white" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_1133_823">
                                            <rect width="16.5198" height="16.5198" fill="white" transform="translate(0.5625 0.724609)" />
                                        </clipPath>
                                    </defs>
                                </svg>
                                <span><?php echo htmlspecialchars($row['university']); ?></span>
                            </li>
                            <li class="mb-2">
                                <svg width="17" height="18" viewBox="0 0 17 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M14.5818 12.2294C14.581 12.2624 14.5777 12.2953 14.5722 12.3278C14.5867 12.4025 14.5845 12.4795 14.5658 12.5533C14.547 12.6271 14.5122 12.6958 14.4638 12.7546C14.4154 12.8133 14.3546 12.8606 14.2857 12.8931C14.2169 12.9256 14.1417 12.9424 14.0656 12.9425H4.42902C4.31603 12.9425 4.20415 12.9647 4.09976 13.008C3.99537 13.0512 3.90052 13.1146 3.82063 13.1945C3.74073 13.2744 3.67735 13.3692 3.63411 13.4736C3.59087 13.578 3.56862 13.6899 3.56862 13.8029C3.56862 13.9159 3.59087 14.0277 3.63411 14.1321C3.67735 14.2365 3.74073 14.3314 3.82063 14.4113C3.90052 14.4912 3.99537 14.5545 4.09976 14.5978C4.20415 14.641 4.31603 14.6633 4.42902 14.6633H14.0656C14.2025 14.6633 14.3338 14.7177 14.4306 14.8145C14.5274 14.9113 14.5818 15.0426 14.5818 15.1795C14.5818 15.3164 14.5274 15.4477 14.4306 15.5446C14.3338 15.6414 14.2025 15.6958 14.0656 15.6958H4.42902C3.927 15.6958 3.44553 15.4963 3.09055 15.1413C2.73556 14.7864 2.53613 14.3049 2.53613 13.8029V4.16633C2.53613 3.6643 2.73556 3.18284 3.09055 2.82785C3.44553 2.47287 3.927 2.27344 4.42902 2.27344H13.6526C14.1661 2.27344 14.5818 2.68919 14.5818 3.20268V12.2294ZM6.494 5.02674C6.35708 5.02674 6.22577 5.08112 6.12896 5.17794C6.03214 5.27475 5.97775 5.40606 5.97775 5.54298C5.97775 5.67989 6.03214 5.8112 6.12896 5.90802C6.22577 6.00483 6.35708 6.05922 6.494 6.05922H10.6239C10.7609 6.05922 10.8922 6.00483 10.989 5.90802C11.0858 5.8112 11.1402 5.67989 11.1402 5.54298C11.1402 5.40606 11.0858 5.27475 10.989 5.17794C10.8922 5.08112 10.7609 5.02674 10.6239 5.02674H6.494Z" fill="white" />
                                </svg>
                                <span><?php echo htmlspecialchars($row['interest']); ?></span>
                            </li>
                        </ul>
                        <div class="fund_raisers_grid_item_donate_btn_wrapper">
                            <a href="Fundraisers-Profile-Page.php?id=<?php echo $row['id']; ?>" class="fund_raisers_grid_item_donate_btn">Donate</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
    } else {
        ?>
        <div class="col-12">
            <h3 class="text-center">No Record Matched</h3>
        </div>
        <?php
    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    exit;
}

// Handle live_states_search (example implementation; adjust as needed)
if (isset($_POST['type']) && $_POST['type'] == 'live_states_search') {
    $val = mysqli_real_escape_string($conn, $_POST['val']);
    $query = "SELECT DISTINCT state FROM fund_raise_applications WHERE state LIKE ? AND status = '2'";
    $stmt = mysqli_prepare($conn, $query);
    $searchTerm = "%$val%";
    mysqli_stmt_bind_param($stmt, "s", $searchTerm);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="search_result_item location_item" data-filter-type="state" data-state="<?php echo htmlspecialchars($row['state']); ?>">
                <i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($row['state']); ?>
            </div>
            <?php
        }
    } else {
        echo 0;
    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    exit;
}
?>