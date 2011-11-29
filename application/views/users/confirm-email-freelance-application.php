<p>Please confirm your <strong>Email Address</strong> to complete your application.</p>
<p>You should have received an confirmation message at <strong><?= $this->auth_user->_html->email_address ?></strong>. Clicking the activation link in that email will allow us to submit your application to the employer.</p>
<p>If you haven't received it:</p>
<ol>
  <li>Please wait a few minutes... emails can take some time to arrive.</li>
  <li>Check your spam folders. If you find it there, make sure to add us to your address book so we don't get flagged again!</li>
  <li>Check that the email below is correct. If it isn't please correct it and press the "resend" button</li>
</ol>
<?= form_open(site_url('users/updateEmail'), array('id'=>'confirm-email-form'), array('user_id'=>$this->auth_user->id)) ?>
  <?= form_label('Email', 'email_address') ?>
  <?= form_input('email_address', $this->auth_user->email_address, 'class="required email" id="email_address"') ?>
<?= form_close() ?>
