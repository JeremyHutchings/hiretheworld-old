<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
  <!-- Styles  -->
  </head>
  <body>
    <div class="container">
      <!-- Header Starts -->
      <? if( !isset($exclude_header) ): ?>
        <div>
          <img class="m_logo" src="<?= HTW.'application/images/htw_b_sm.png'?>" alt="HiretheWorld" />
        </div>
      <? endif ?>
      <div>
        <? $this->load->view($view); ?>
        <? if( !isset($exclude_footer) ): ?>
          <p>Cheers,</p>
          <p><strong><em><a href="<?= HTW ?>">HiretheWorld</a></em></strong></p>
          <p>Don't forget to <a href="http://twitter.com/hiretheworld" title="HiretheWorld on Twitter">follow us on <em>Twitter</em></a>.</p>
          <p><em>This message was sent automatically. Please do not reply to this message.</em></p>
          <p>You can change your notification settings by <a href="<?= HTW.'users/login' ?>">logging into your account</a> and going to your <a href="<?= HTW.'notifications/settings' ?>">notification</a> settings.</p>
        <? endif ?>
      </div>
    </div>
  </body>
</html>
