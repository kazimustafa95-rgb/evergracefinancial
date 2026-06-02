<?php session_start(); ?>
<html>

<head>
  <title>Ever Grace</title>
  <?php $admin_page = "1";
  include('../inc/links.php');
  if (!isset($_GET['fundraier'])) {

    echo "<script>  alert('No fundraiser is selected!'); window.location='dashboard.php'; </script>";
  }
  $page = "verifications";
  ?>
  <style>
    .wrapper_fund_raiser {
      display: flex;
      flex-direction: column;
      gap: 35px;
    }

    .JM_main_page_wraper {
      border-radius: 40px;
      padding: 56px 48px 48px 0px;
      border-radius: 40px;
      padding: 56px 48px 48px 0px;
      width: 100%;
      background: #FFFBF7;
    }

    .side_bar {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 2px;

    }

    .side_bar_item {
      font-weight: 700;
      font-size: 29px;
      line-height: 69%;
      text-align: center;
      color: #050505;
      display: flex;
      gap: 10px;
      align-items: center;
      text-decoration: none;
    }

    .verification_section_title {
      font-weight: 700;
      font-size: 24px;
      line-height: 146%;
      text-align: center;
      color: #252525;
    }

    .tracker {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      max-width: 100%;
      min-width: 0%;
      width: 100%;
      margin: auto;
    }

    .horizontal_line {
      background: #f4f2ec;
      width: 100%;
      height: 1px;
    }

    .step {
      text-align: center;
      flex: 1;
      position: relative;
    }

    .step:not(:last-child)::after {
      content: '';
      position: absolute;
      top: 20px;
      right: -50%;
      height: 2px;
      width: 100%;
      background-color: #999;
      z-index: 1;
    }

    .label {
      padding: 10px 20px;
      border-radius: 8px;
      color: white;
      display: inline-block;
      font-weight: bold;
      margin-bottom: 10px;
      position: relative;
      margin-bottom: 10px;
      z-index: 11;

    }

    /*.under-review .label {*/
    /*    background-color: #3C6E71;*/
    /*}*/

    /*.info-needed .label {*/
    /*   background-color: #3C6E71;*/
    /*}*/

    /*.approved .label {*/
    /*   background-color: #3C6E71;*/
    /*}*/

    /*.share .label {*/
    /*   background-color: #3C6E71;*/
    /*}*/


    .icon {
      width: 60px;
      height: 60px;
      margin: 0 auto;
      border: 1px solid #c0bdb8;
      border-radius: 125px;
      display: flex;
      align-items: center;
      justify-content: center;
    }



    .message {
      font-size: 14px;
      color: #222;
    }

    .step.active .icon::before {
      content: '✔';
      color: green;
    }

    .step label:after {
      content: "";
      height: 1px;
      width: 100px;
      background: #000;
    }




    .message-center {
      max-width: 100%;
      min-width: 0%;
      width: 90%;
      margin: auto;
      border-top: 1px solid #eee;
    }

    .message-center h2 {
      text-align: center;
      position: relative;
      font-size: 22px;
      font-weight: bold;
      margin: 30px 0 15px;
    }

    .message-center h2::before {
      content: '✉️';
      position: absolute;
      left: 50%;
      top: -20px;
      transform: translateX(-50%);
      font-size: 20px;
    }

    .intro {
      text-align: center;
      font-size: 14px;
      max-width: 600px;
      margin: 0 auto 20px;
      font-weight: bold;
    }

    .chat-area {
      border-radius: 6px;
      border: 1px solid #ccc;
      padding: 15px;
      max-height: 250px;
      overflow-y: auto;
      margin-bottom: 20px;
      min-height: 300px;
      max-height: 300px;
    }

    .msg {
      margin-bottom: 15px;
      font-size: 14px;
    }

    .msg.admin {
      text-align: left;
    }

    .msg.user {
      text-align: right;
    }

    .input-area {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    textarea {
      width: 100%;
      height: 80px;
      padding: 10px;
      font-size: 14px;
      border-radius: 8px;
      border: 1px solid #ccc;
      resize: none;
    }

    .attach {
      text-align: right;
      font-size: 13px;
      color: #222;
      cursor: pointer;
    }

    .attach:hover {
      text-decoration: underline;
    }

    .send-btn {
      align-self: flex-end;
      padding: 8px 20px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 14px;
      cursor: pointer;
      transition: background-color 0.2s ease;
    }

    .send-btn:hover {
      background-color: #0056b3;
    }
  </style>
  <style>
    /* Modal Background */
    .modal {
      display: none;
      position: fixed;
      z-index: 999;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      justify-content: center;
      align-items: center;
    }

    /* Modal Box */
    .modal-content {
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
      text-align: center;
      position: relative;
      max-width: 400px;
      width: 90%;
    }

    .modal input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
    }

    .copy-btn {
      background: #4CAF50;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }

    .copy-btn:hover {
      background: #45a049;
    }

    #copied-msg {
      color: green;
      font-weight: bold;
      display: none;
      margin-top: 10px;
    }

    .close {
      position: absolute;
      top: 10px;
      right: 15px;
      font-size: 20px;
      cursor: pointer;
      color: #aaa;
    }

    .close:hover {
      color: black;
    }

    .alert-warning {
      background-color: #FDF3E7 !important;
    }

    .info-needed .label {
      background-color: #3C6E71;
      /* Default background color */
    }

    .info-needed .label.active {
      background-color: #50C878;
      /* Change to desired color when active */
    }

    .approved .label {
      background-color: #3C6E71;
      /* Default background color */
    }

    .approved .label.active {
      background-color: #50C878;
      /* Change to desired color when active */
    }

    .under-review .label {
      background-color: #3C6E71;
      /* Default background color */
    }

    .under-review .label.active {
      background-color: #50C878;
      /* Change to desired color when active */
    }

    .share .label {
      background-color: #3C6E71;
      /* Default */
    }

    .share .label.active {
      background-color: #50C878;
      /* Active green */
      color: white;
    }
  </style>
</head>

<body style="background: #FDF3E7;">
  <?php $pge = "0";
  include('../inc/header.php'); ?>
  <div class="container">
    <div class="JM_main_page_wraper">
      <div class="row">
        <div class="col-md-4">
          <?php $verification = "active";
          include('user_sidebar.php'); ?>
          <?php
          $fundraiser_id = $_GET['fundraier']; // Consider validating/sanitizing this input
          $loggedInUserId = (int)($_SESSION['user']['id'] ?? 0);
          $sessionRole = $_SESSION['user']['role'] ?? '';
          $isAdmin = ($sessionRole === 'admin') || userHasRole($loggedInUserId, 'admin', $conn);

          if ($isAdmin) {
            $Q = $conn->prepare("SELECT * FROM fund_raise_applications ORDER BY id DESC");
          } else {
            $Q = $conn->prepare("SELECT * FROM fund_raise_applications WHERE user_id = ? ORDER BY id DESC");
            $Q->bind_param('i', $loggedInUserId);
          }

          $Q->execute();
          $fundraisers = $Q->get_result();


          ?>
        </div>
        <div class="col-md-8">
          <div class="wrapper_fund_raiser">
            <h2 class="verification_section_title">Fundraisers Verification Status</h2>

            <?php while($fundraiser = $fundraisers->fetch_assoc()) { ?>
              <div class="horizontal_line"></div>
              <h5 class="fundraiser_title" style="margin-left: 50px;"><?= $fundraiser['fundraiser_title'] ?></h5>
              <div class="tracker">
                <!-- Step 1: Under Review -->
                <div class="step under-review">
                  <div class="label <?php echo $fundraiser['status'] >= 1 ? 'active' : ''; ?>">
                    Under review
                  </div>
                  <div class="icon">
                    <?php if ($fundraiser['status'] >= 1) { ?>
                      <!-- Show checkmark -->
                      <svg width="53" height="42" viewBox="0 0 53 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18.378 41.6091L13.8393 35.3282L5.23962 33.758L6.0757 26.4957L0.223145 20.9999L6.0757 15.5041L5.23962 8.24177L13.8393 6.67154L18.378 0.390625L26.4999 3.23667L34.6219 0.390625L39.1606 6.67154L47.7603 8.24177L46.9242 15.5041L52.7767 20.9999L46.9242 26.4957L47.7603 33.758L39.1606 35.3282L34.6219 41.6091L26.4999 38.7631L18.378 41.6091ZM23.9917 27.9678L37.4884 16.878L34.1441 14.032L23.9917 22.3738L18.8558 18.252L15.5115 20.9999L23.9917 27.9678Z" fill="#50C878" />
                      </svg>
                    <?php } ?>
                  </div>
                </div>

                <!-- Step 2: Info Needed -->
                <div class="step info-needed">
                  <div class="label <?php echo $fundraiser['status'] >= 3 || $fundraiser['status'] == 2 ? 'active' : ''; ?>">
                    Info needed
                  </div>
                  <div class="icon">
                    <?php if ($fundraiser['status'] >= 3 || $fundraiser['status'] == 2) { ?>
                      <svg width="53" height="42" viewBox="0 0 53 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18.378 41.6091L13.8393 35.3282L5.23962 33.758L6.0757 26.4957L0.223145 20.9999L6.0757 15.5041L5.23962 8.24177L13.8393 6.67154L18.378 0.390625L26.4999 3.23667L34.6219 0.390625L39.1606 6.67154L47.7603 8.24177L46.9242 15.5041L52.7767 20.9999L46.9242 26.4957L47.7603 33.758L39.1606 35.3282L34.6219 41.6091L26.4999 38.7631L18.378 41.6091ZM23.9917 27.9678L37.4884 16.878L34.1441 14.032L23.9917 22.3738L18.8558 18.252L15.5115 20.9999L23.9917 27.9678Z" fill="#50C878" />
                      </svg>
                    <?php } ?>
                  </div>
                  <?php if ($fundraiser['status'] == 3) { ?>
                    <div class="message"><?php echo htmlspecialchars($fundraiser['reason']); ?></div>
                  <?php } ?>
                </div>

                <!-- Step 3: Approved -->
                <div class="step approved">
                  <div class="label <?php echo $fundraiser['status'] == 2 ? 'active' : ''; ?>">
                    Approved
                  </div>
                  <div class="icon">
                    <?php if ($fundraiser['status'] == 2) { ?>
                      <svg width="53" height="42" viewBox="0 0 53 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18.378 41.6091L13.8393 35.3282L5.23962 33.758L6.0757 26.4957L0.223145 20.9999L6.0757 15.5041L5.23962 8.24177L13.8393 6.67154L18.378 0.390625L26.4999 3.23667L34.6219 0.390625L39.1606 6.67154L47.7603 8.24177L46.9242 15.5041L52.7767 20.9999L46.9242 26.4957L47.7603 33.758L39.1606 35.3282L34.6219 41.6091L26.4999 38.7631L18.378 41.6091ZM23.9917 27.9678L37.4884 16.878L34.1441 14.032L23.9917 22.3738L18.8558 18.252L15.5115 20.9999L23.9917 27.9678Z" fill="#50C878" />
                      </svg>
                    <?php } ?>
                  </div>
                </div>

                <div class="step share">
                  <?php if ($fundraiser['status'] == 2) { ?>
                    <div class="label active share_link" data-fundraiser_id="<?php echo $fundraiser['id']; ?>" style="cursor:pointer;">
                      Share Fundraiser
                    </div>
                  <?php } else { ?>
                    <div class="label" style="cursor: not-allowed;" data-bs-toggle="tooltip" data-bs-placement="top" title="Only Approved Fundraisers Are Enabled To Share!">
                      Share Fundraiser
                    </div>
                  <?php } ?>

                  <div class="icon" style="border:none">
                    <?php
                    if ($fundraiser['status'] == 2) {
                    ?>
                      <svg width="76" height="51" viewBox="0 0 76 51" fill="none" xmlns="http://www.w3.org/2000/svg" class="share_link" data-fundraiser_id="<?php echo $fundraiser['id']; ?>">
                        <path d="M43.9257 18.3631L32.9255 28.987C31.766 30.1069 29.8333 29.2766 29.8333 27.6238V22.0017C18.7894 22.0775 14.1304 24.7449 17.2464 35.3887C17.5888 36.5584 16.2651 37.4642 15.3362 36.7426C12.3595 34.4301 9.66667 30.0069 9.66667 25.5421C9.66667 14.297 18.6499 12.0656 29.8333 12.0021V6.37595C29.8333 4.72174 31.7673 3.89408 32.9255 5.01283L43.9257 15.6369C44.6911 16.3762 44.6917 17.6232 43.9257 18.3631ZM29.8333 34.1194V39.5H5.38889V14.5H9.27831C9.40174 14.4999 9.52388 14.4743 9.63739 14.4247C9.75091 14.3751 9.85347 14.3026 9.93892 14.2115C11.0812 12.9952 12.4015 12.0326 13.8358 11.2681C14.686 10.8149 14.371 9.50002 13.4122 9.50002H4.16667C2.1416 9.50002 0.5 11.1789 0.5 13.25V40.75C0.5 42.8211 2.1416 44.5 4.16667 44.5H31.0556C33.0806 44.5 34.7222 42.8211 34.7222 40.75V33.812C34.7222 33.1645 34.0961 32.7131 33.4992 32.9291C32.6623 33.2319 31.7661 33.3224 30.8875 33.1929C30.3322 33.1112 29.8333 33.5455 29.8333 34.1194Z" fill="#50C878" />
                      </svg>
                    <?php
                    } else {
                    ?>
                      <svg width="76" height="51" viewBox="0 0 76 51" fill="none" xmlns="http://www.w3.org/2000/svg" style="cursor:no-drop;" data-bs-toggle="tooltip" data-bs-placement="top" title="Only Approved Fudraiser Are enabled to share!">
                        <path d="M43.9257 18.3631L32.9255 28.987C31.766 30.1069 29.8333 29.2766 29.8333 27.6238V22.0017C18.7894 22.0775 14.1304 24.7449 17.2464 35.3887C17.5888 36.5584 16.2651 37.4642 15.3362 36.7426C12.3595 34.4301 9.66667 30.0069 9.66667 25.5421C9.66667 14.297 18.6499 12.0656 29.8333 12.0021V6.37595C29.8333 4.72174 31.7673 3.89408 32.9255 5.01283L43.9257 15.6369C44.6911 16.3762 44.6917 17.6232 43.9257 18.3631ZM29.8333 34.1194V39.5H5.38889V14.5H9.27831C9.40174 14.4999 9.52388 14.4743 9.63739 14.4247C9.75091 14.3751 9.85347 14.3026 9.93892 14.2115C11.0812 12.9952 12.4015 12.0326 13.8358 11.2681C14.686 10.8149 14.371 9.50002 13.4122 9.50002H4.16667C2.1416 9.50002 0.5 11.1789 0.5 13.25V40.75C0.5 42.8211 2.1416 44.5 4.16667 44.5H31.0556C33.0806 44.5 34.7222 42.8211 34.7222 40.75V33.812C34.7222 33.1645 34.0961 32.7131 33.4992 32.9291C32.6623 33.2319 31.7661 33.3224 30.8875 33.1929C30.3322 33.1112 29.8333 33.5455 29.8333 34.1194Z" fill="#3C6E71" />
                      </svg>
                    <?php
                    }
                    ?>

                  </div>
                </div>


              </div>
            
            <div class="mt-5">
              <p>Click <a href="/user/dashboard.php">Dashboard</a> to view/edit Fundraiser details</p>
              <?php

              if ($fundraiser['specialist']) {
              ?>

                <div class="message-center">
                  <h2>Message Center</h2>

                  <div class="chat-area" id="all_chat_box">
                    <div class="msg admin">
                      <strong>Admin:</strong> Hello! How can I help you today?
                    </div>
                    <div class="msg user">
                      <strong>You:</strong> I need help with my fundraiser approval.
                    </div>
                    <div class="msg admin">
                      <strong>Admin:</strong> Sure! Let me check it for you.
                    </div>
                  </div>

                  <div class="input-area">
                    <form id="chat_form_client">
                      <textarea id="chat_area_field" placeholder="Type responses here...."></textarea>
                      <div style="display:flex;align-items:center;justify-content:space-between">
                        <div class="attach">Attach a file <input type="file" name="Attach_file" id="Attach_file"></div>
                        <button class="send-btn" id="send_chat_btn">Send Message</button>
                    </form>

                  </div>
                </div>
            </div>
            <?php
                } else {
            ?>

            <div class="alert-warning p-3" style="display:block!important">Message board will open once this fundraiser is assigned to a specialist.</div>
            <?php
                }
            ?>

            <?php } ?>
          </div>
        </div>

      </div>
    </div>
  </div>
  </div>
  </div>

  <?php include('../inc/footer_links.php'); ?>
  <!-- Modal -->
  <div class="modal" id="shareModal">
    <div class="modal-content">
      <span class="close" id="closeModal">&times;</span>
      <h2>Share This Link</h2>
      <input type="text" id="shareInput" value="https://example.com/your-link" readonly>
      <button class="copy-btn" id="copyBtn">Copy</button>
      <div id="copied-msg">Link copied!</div>
    </div>
  </div>
  <script>
    $(document).ready(function() {

      // Open modal
      $('.share_link').on('click', function() {
        var fundraiser_id = $(this).data('fundraiser_id');
        $('#shareInput').val('https://evergracefinancial.com/Fundraisers-Profile-Page.php?id=' + fundraiser_id);
        $('#shareModal').css('display', 'flex');
      });

      // Close modal
      $('#closeModal').on('click', function() {
        $('#shareModal').css('display', 'none');
      });

      // Copy link
      $('#copyBtn').on('click', function() {
        const $input = $('#shareInput');
        $input.select();
        document.execCommand('copy');

        $('#copied-msg').fadeIn();

        setTimeout(function() {
          $('#copied-msg').fadeOut();
        }, 3000);
      });

      // Close on outside click
      $(window).on('click', function(e) {
        if ($(e.target).is('#shareModal')) {
          $('#shareModal').css('display', 'none');
        }
      });
    });
  </script>

  <script>
    $(function() {

      // Example values — replace with dynamic ones as needed
      const fundraiseId = <?php echo $fundraiser_id; ?>; // Change to current fundraiser ID
      const senderId = <?php echo $_SESSION['user']['id']; ?>; // Logged-in user/admin ID
      const senderType = 'user'; // 'user' or 'admin'
      const senderName = 'Fundaraier'; // 👈 This will be dynamic for admin

      // Function to load all messages
      function loadMessages() {
        $.ajax({
          url: 'chat_handler.php',
          type: 'GET',
          data: {
            action: 'fetch',
            fundraise_id: fundraiseId
          },
          dataType: 'json',
          success: function(data) {
            const chatBox = $('#all_chat_box');
            chatBox.empty();
            data.forEach(function(msg) {
              const className = msg.sender_type === 'admin' ? 'admin' : 'user';
              const senderLabel = msg.sender_name || (msg.sender_type === 'admin' ? 'Admin' : 'You');
              chatBox.append(`
                        <div class="msg ${className}">
                            <strong>${senderLabel}:</strong> ${msg.message}
                            <br><small>${msg.msg_date} ${msg.msg_time}</small>
                        </div>
                    `);
            });
            chatBox.scrollTop(chatBox[0].scrollHeight);
          }
        });
      }

      // Load messages initially and every 3 seconds
      loadMessages();
      setInterval(loadMessages, 3000);

      // Form submit handler
      $('#chat_form_client').on('submit', function(e) {
        e.preventDefault();

        const message = $('#chat_area_field').val().trim();
        const file = $('#Attach_file')[0].files[0];

        if (!message && !file) return; // Ignore empty form

        const formData = new FormData();
        formData.append('action', 'send');
        formData.append('fundraise_id', fundraiseId);
        formData.append('sender_type', senderType);
        formData.append('sender_id', senderId);
        formData.append('message', message);
        formData.append('sender_name', senderName);
        if (file) {
          formData.append('Attach_file', file);
        }

        $.ajax({
          url: 'chat_handler.php',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            $('#chat_area_field').val('');
            $('#Attach_file').val('');
            loadMessages();
          }
        });
      });
    });
  </script>


</body>

</html>
