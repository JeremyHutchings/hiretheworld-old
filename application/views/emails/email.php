<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
  </head>
  <body>
    <div class="container" style="width:750px;">
      <!-- Header Starts -->
      <div style="font-size:250%;">
        <strong>Hire</strong>the<strong>World</strong>
        <hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:8px; margin-top:0" />
      </div>
      <div>
        <? $this->load->view($view); ?>
        <? if( !isset($exclude_footer) ): ?>
          <p>Cheers,
          <br/>HiretheWorld</p>
          <div style="background-color:#dfdfdf; width:750px; height:75px; font-size:120%;">
            <a href="http://www.hiretheworld.com"><img src="<?= HTW.'application/images/htw_b_sm.png'?>" alt="HiretheWorld" style="margin:18px; float:left;"/></a>
            <table style="padding-top:12px;">
              <tr>
                <td style="padding-right:40px;"><a href="http://www.hiretheworld.com" style="text-decoration:none; color:#000001;">www.hiretheworld.com</a></td>
                <td style="padding-right:40px;"><a href="mailto:support@hiretheworld.com" style="text-decoration:none; color:#000001;">info@hiretheworld.com</a></td>
                <td><a href="tel:18887719675" style="text-decoration:none; color:#000001;">1-888-771-9675</a></td>
              </tr>
            </table>
            <table>
              <tr>
                <td style="padding-right:20px;"><a href="http://twitter.com/#!/hiretheworld" style="text-decoration:none; color:#000001;">
                  <img src="<?= HTW.'mkt/images/twitter-icon.png'?>"/> Twitter</a></td>
                <td style="padding-right:20px;"><a href="https://www.facebook.com/hiretheworld" style="text-decoration:none; color:#000001;">
                  <img src="<?= HTW.'mkt/images/facebook-icon.png'?>"/> Facebook</a></td>
                <td style="padding-right:20px;"><a href="https://plus.google.com/103333971498824555615/posts" style="text-decoration:none; color:#000001;"><img src="<?= HTW.'mkt/images/google-plus-icon.png'?>"/> Google+</a></td>
                <td style="padding-right:20px;"><a href="http://www.youtube.com/hiretheworld" id="youtube" style="text-decoration:none; color:#000001;">
                  <img src="<?= HTW.'mkt/images/youtube-icon.png'?>"/> YouTube</a></td>
                <td><a href="http://www.linkedin.com/company/hiretheworld-com" style="text-decoration:none; color:#000001;">
                  <img src="<?= HTW.'mkt/images/linkedin-icon.png'?>"/> LinkedIn</a></td>
              </tr>
            </table>
          </div>
          <p><em>This message was sent automatically. Please do not reply to this message.</em>
          <br/>You can change your <a href="<?= HTW.'notifications/settings' ?>">notification settings</a> by logging into your account and going to your notification settings.</p>
        <? endif ?>
      </div>
    </div>
  </body>
</html>
