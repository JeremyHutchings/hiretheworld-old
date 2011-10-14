<p>We have already sent you a confirmation email to <strong><?= $this->auth_user->_html->email_address ?></strong>.</p>
<p>If you haven't received it:</p>
<ol>
  <li>Please wait a few minutes... emails can take some time to arrive.</li>
  <li>Check your spam folders. If you find it there, make sure to add us to your address book so we don't end up there again!</li>
  <li>If the above email address is incorrect, type the correct one in the box below.</li>
</ol>
<?= form_open(site_url('users/updateemail'), array('id'=>'confirm-email-form'), array('user_id'=>$this->auth_user->id)) ?>
  <?= form_label('Email', 'confirm_email_address') ?>
  <?= form_input('confirm_email_address', $this->auth_user->email_address, 'class="required email" id="confirm_email_address"') ?>
<?= form_close() ?>
