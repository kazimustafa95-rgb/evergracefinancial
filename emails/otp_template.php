<?php
function getOtpTemplate($otp) {
   

    return "
    <html>
    <body style='margin:0; padding:0; font-family: Arial, sans-serif; background-color:#f4f4f4;'>
      <table width='100%' bgcolor='#f4f4f4' cellpadding='0' cellspacing='0'>
        <tr>
          <td align='center'>
            <table width='600' style='background:#fff; margin:40px auto; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);'>
              <tr>
                <td align='center' style='padding:30px 20px 20px;'>
                  <img src='https://evergracefinancial.com/assets/images/logo.png' alt='Logo' style='max-width:150px;' />
                </td>
              </tr>
              <tr>
                <td style='padding: 20px 40px 10px; text-align: center;'>
                  <h2 style='color:#333; margin-bottom:10px;'>Your OTP Code</h2>
                  <p style='color:#555; font-size:16px; margin:0;'>Use the code below to complete your verification.</p>
                </td>
              </tr>
              <tr>
                <td align='center' style='padding: 30px 20px;'>
                  <div style='display:inline-block; background:#007bff; color:#fff; font-size:24px; letter-spacing:4px; padding:12px 24px; border-radius:6px; font-weight:bold;'>
                    $otp
                  </div>
                </td>
              </tr>
              <tr>
                <td style='padding: 10px 40px; text-align: center;'>
                  <p style='color:#888; font-size:14px; line-height:1.6;'>This code is valid for the next 10 minutes. Do not share it with anyone.</p>
                </td>
              </tr>
              <tr>
                <td style='padding: 20px 40px 30px; text-align: center;'>
                  <p style='color:#aaa; font-size:12px;'>If you didn’t request this, you can ignore this email.</p>
                </td>
              </tr>
              <tr>
                <td style='background:#f1f1f1; padding: 20px; text-align: center;'>
                  <p style='color:#999; font-size:12px; margin:0;'>&copy; ".date('Y')." Evergrace. All rights reserved.</p>
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
    </body>
    </html>";
}
?>
