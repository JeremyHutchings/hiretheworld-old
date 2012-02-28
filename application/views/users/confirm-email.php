<p>We have already sent you a confirmation email to <strong><?= $this->auth_user->_html->email_address ?></strong>.</p>
<p>If you haven't received it:</p>
<ol>
  <li>Please wait a few minutes... emails can take some time to arrive.</li>
  <li>Check your spam folders. If you find it there, make sure to add us to your address book so we don't get flagged again!</li>
  <li>Check that the email below is correct. If it isn't please correct it and press the "resend" button</li>
</ol>
<div id="confirm-email-form">
  <?= form_label('Email', 'email_address') ?>
  <?= form_input('email_address', $this->auth_user->email_address, 'class="required email" id="email_address"') ?>
</form>
