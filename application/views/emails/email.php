<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
  </head>
  <body>
    <div class="container" style="width:750px; font-family: Arial, sans-serif;">
      <!-- Header Starts -->
      <? if( !isset($exclude_header) ): ?>
        <div style="font-size:250%;">
          <strong>Hire</strong>the<strong>World</strong>
          <hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:8px; margin-top:0" />
        </div>
      <? endif ?>
      <div>
        <? $this->load->view($view); ?>
        <? if( !isset($exclude_footer) ): ?>
          <div style="background-color: #dfdfdf; width: 750px; height: 75px; padding: 10px 3px 10px 3px; font-family: Arial, sans-serif;">
            <table style="background-color:#dfdfdf;">
              <tbody>
                <tr>
                  <td style="padding: 15px 5px 10px 5px; width: 175px;">
                    <a href="https://www.hiretheworld.com"><img src="http://www.hiretheworld.com/application/images/htw_b_sm.png" width="171px" height="39px" alt="HiretheWorld" style="border: none;"/></a>
                  </td>
                  <td>
                    <table>
                      <tr>
                        <td style="padding-right: 45px;"><a href="https://www.hiretheworld.com" style="text-decoration:none; color:#000001; font-family: Arial, sans-serif;">www.hiretheworld.com</a></td>
                        <td style="padding-right: 20px;"><a href="mailto:support@hiretheworld.com" style="text-decoration:none; color:#000001; font-family: Arial, sans-serif;">support@hiretheworld.com</a></td>
                        <td><a href="tel:18887719675" style="text-decoration:none; color:#000001; font-family: Arial, sans-serif;">1-888-771-9675</a></td>
                      </tr>
                    </table>
                    <table>
                      <tr>
                        <td style="padding-right:20px;"><a href="http://twitter.com/#!/hiretheworld" style="text-decoration:none; color:#000001; font-family: Arial, sans-serif;">
                          <img src="http://www.hiretheworld.com/mkt/images/twitter-icon.png" style="border: none; margin-right: 2px;" width="16px" height="16px" /> Twitter</a></td>
                        <td style="padding-right:20px;"><a href="https://www.facebook.com/hiretheworld" style="text-decoration:none; color:#000001; font-family: Arial, sans-serif;">
                          <img src="http://www.hiretheworld.com/mkt/images/facebook-icon.png" style="border: none; margin-right: 2px;" width="16px" height="16px" /> Facebook</a></td>
                        <td style="padding-right:20px;"><a href="https://plus.google.com/103333971498824555615/posts" style="text-decoration:none; color:#000001; font-family: Arial, sans-serif;"><img src="http://www.hiretheworld.com/mkt/images/google-plus-icon.png" style="border: none;" width="16px" height="16px" /> Google+</a></td>
                        <td style="padding-right:20px;"><a href="http://www.youtube.com/hiretheworld" id="youtube" style="text-decoration:none; color:#000001; font-family: Arial, sans-serif;">
                          <img src="http://www.hiretheworld.com/mkt/images/youtube-icon.png" style="border: none; margin-right: 2px;" width="16px" height="16px" /> YouTube</a></td>
                        <td><a href="http://www.linkedin.com/company/hiretheworld-com" style="text-decoration:none; color:#000001; font-family: Arial, sans-serif;">
                          <img src="http://www.hiretheworld.com/mkt/images/linkedin-icon.png" style="border: none; margin-right: 2px;" width="16px" height="16px" /> LinkedIn</a></td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <? if($newsletter): ?>
            <table><tr><td width="750" align="center">
              <a href="*|LIST:SUBSCRIBE|*" style="color:#000001; font-size:80%; font-family: Arial, sans-serif">Subscribe</a> | <a href="*|UNSUB|*" style="color:#000001; font-size:80%; font-family: Arial, sans-serif">Unsubscribe</a> | <a href="*|FORWARD|*" style="color:#000001; font-size:80%; font-family: Arial, sans-serif">Forward to a Friend</a> | <a href="http://www.hiretheworld.com" style="color:#000001; font-size:80%; font-family: Arial, sans-serif">HiretheWorld.com</a>
            </td></tr></table>
          <? else: ?>
            <p><em>This message was sent automatically. Please do not reply to this message.</em><br/>
            You can change your <a href="http://www.hiretheworld.com/settings">notification settings</a> by logging into your account and going to your notification settings.</p>
          <? endif ?>
        <? endif ?>
      </div>
    </div>
  </body>
</html>
