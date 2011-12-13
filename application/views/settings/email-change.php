<?= form_open(site_url('settings/changeEmail'), array('id'=>'confirm-email-form'), array('user_id'=>$this->auth_user->id)) ?>
  <div class = "span-19 last prepend-top">
    <div class = "prepend-third span-5 align-right bold">Your Email Address:
    </div>
    <div class = "span-8">
    <?= $this->auth_user->email_address?>
    </div>
  </div>
  <div class = "span-19 last prepend-top">
    <div class = "prepend-third span-5 align-right bold prepend-top1">Change Email Address to:
    </div>
    <?= form_input('email_addr', null, 'class="span-8"') ?>
  </div>
  <div class = "span-19 last prepend-top">
    <div class = "prepend-third span-5 align-right bold prepend-top1">Your HiretheWorld password:
    </div>
    <?= form_password('passw', null, 'class="span-8"') ?>
  </div>
<?= form_close() ?>
