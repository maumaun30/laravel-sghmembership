<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="x-apple-disable-message-reformatting">
  <title></title>
  <style>
    table, td, div, h1, p {font-family: Arial, sans-serif;}
  </style>
</head>
<body style="margin:0;padding:20px 0px 0px 0px;">
  <table role="presentation" style="width:100%;border-collapse:collapse;border:0;border-spacing:0;background:#ffffff;">
    <tr>
      <td align="center" style="padding:0;">
        <table role="presentation" style="width:602px;border-collapse:collapse;border:1px solid #cccccc;border-spacing:0;text-align:left;">
          <tr style="display:none;">
            <td align="center" style="padding:40px 0 30px 0;background:#70bbd9;">
              <img src="https://app.sghmembership.com/assets/images/default/logowithname.png" alt="" width="300" style="height:auto;display:block;" />
            </td>
          </tr>
          <tr>
            <td style="padding:36px 30px 42px 30px;">
              <table role="presentation" style="width:100%;border-collapse:collapse;border:0;border-spacing:0;">
                <tr>
                  <td style="padding:0 0 36px 0;color:#153643;">
                    <h4 style="font-size:16px;margin:0 0 20px 0;font-family:Arial,sans-serif;">Hi {{ $memberDetails->member_fname }},</h4>
                    <p style="margin:0 0 12px 0;font-size:14px;line-height:24px;font-family:Arial,sans-serif;">Welcome to SGH Membership'! Here\'s your login information :</p>

                    <br>
                    <p style="margin:0 0 12px 0;font-size:14px;line-height:24px;font-family:Arial,sans-serif;">Account no. : {{ $memberDetails->account_no }}</p>
                    
                    <p style="margin:0 0 12px 0;font-size:14px;line-height:24px;font-family:Arial,sans-serif;">Username : {{ $memberDetails->member_username }}</p>
                    
                    <p style="margin:0 0 12px 0;font-size:14px;line-height:24px;font-family:Arial,sans-serif;">Password : {{ $memberDetails->member_password }}</p>

                    <a href="https://app.sghmembership.com/welcome">Please click here to login.</a>
                    <br>
                    <!--<a href="https://app.sghmembership.com/download_apk">Click here to download the android installer</a>-->
                    
                    <br><br>
                    <p style="margin:0 0 12px 0;font-size:14px;line-height:24px;font-family:Arial,sans-serif;">*****This is a system generated message. <b>DO NOT REPLY*****</b></p>
                  </td>
                </tr>

              </table>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>