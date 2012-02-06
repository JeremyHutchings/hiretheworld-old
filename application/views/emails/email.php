<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
  </head>
  <body>
    <div class="container">
      <!-- Header Starts -->
      <div style="font-size:250%;">
        <strong>Hire</strong>the<strong>World</strong>
        <hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:8px; margin-top:0" />
      </div>
      <div>
        <? $this->load->view($view); ?>
        <? if( !isset($exclude_footer) ): ?>
          <p>Cheers,</p>
          <p>HiretheWorld</p>
          <div style=background-color:#dfdfdf;width:750px;>
            <img class="m_logo" src="<?= HTW.'application/images/htw_b_sm.png'?>" alt="HiretheWorld" style="margin:18px;"/>
            <table style="float:right; margin:18px;" >
              <tr><td>www.hiretheworld.com</td><td>info@hiretheworld.com</td><td>1-888-771-9675</td></tr>
              <tr><td>Twitter</td><td>Facebook</td><td>Google+</td><td>YouTube</td><td>LinkedIn</td></tr>
            </table>
          </div>
          <p>Don't forget to <a href="http://twitter.com/hiretheworld" title="HiretheWorld on Twitter">follow us on <em>Twitter</em></a>.</p>
          <p><em>This message was sent automatically. Please do not reply to this message.</em></p>
          <p>You can change your notification settings by <a href="<?= HTW.'users/login' ?>">logging into your account</a> and going to your <a href="<?= HTW.'notifications/settings' ?>">notification</a> settings.</p>
        <? endif ?>
      </div>
    </div>
  </body>
</html>
