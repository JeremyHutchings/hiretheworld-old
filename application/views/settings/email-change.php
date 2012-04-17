<?= form_open(site_url('settings/changeEmail'), array('id'=>'change-email-form'), array('user_id'=>$this->auth_user->id)) ?>
  <h4>Change Your Email Address</h4>
  <?= form_label('New Email Address:', 'email_addr', array('class' => 'span-10')) ?>
  <?= form_input('email_addr', $this->auth_user->email_address, 'class="span-7"') ?>
  <?= form_label('Your HiretheWorld password:', 'passw', array('class' => 'span-10')) ?>
  <?= form_password('passw', null, 'class="span-7 forget required"') ?>
<?= form_close() ?>
