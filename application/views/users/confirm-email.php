<p>We have already sent you a confirmation email to <strong><?= $this->auth_user->_html->email_address ?></strong>.</p>
<p>if you haven\'t received it:</p>
<ol>
  <li>please wait a few minutes, emails can take some time to arrive.</li>
  <li>check your spam folders. if you find it there, make sure to add us to your address book so we don't get flagged again.</li>
  <li>if the above email address is incorrect, type the correct one in the box below.</li>
</ol>
<?= form_open(site_url('users/updateemail'), array('id'=>'email-form'), array('user_id'=>$this->auth_user->id)) ?>
  <?= form_label('email', 'email_address') ?>
  <?= form_input('email_address', $this->auth_user->email_address, 'class="required email" id="email_address"') ?>
  <a href="#" class="action" id="submit-form">resend</a>
<?= form_close() ?>
