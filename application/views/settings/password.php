<form class = "span-19 last" id = "password-form" action = "<?= site_url('settings/changePassword') ?>" method="post" enctype="multipart/form-data">
<?= form_hidden('user_id', $this->auth_user->id) ?>
  <div id="page-content" class="span-19 last">
   	<div class="span-19 header-xlg">Change your password</div>
    <div class = "span-19 last prepend-top">
      <div class = "prepend-third span-5 align-right bold prepend-top1">Current Password:
      </div>
      <?= form_password('password', null, 'class="span-8 forget required" maxlength = "50"') ?>
    </div>
    <div class = "span-19 last prepend-top">
      <div class = "prepend-third span-5 align-right bold prepend-top1">New Password:
      </div>
      <?= form_password('new_password', null, 'class="span-8 forget required" maxlength = "50"') ?>
    </div>
    <div class = "span-19 last prepend-top">
      <div class = "prepend-third span-5 align-right bold prepend-top1">Confirm New Password:
      </div>
      <?= form_password('confirm_password', null, 'class="span-8 forget required" maxlength = "50"') ?>
    </div>

  	<hr class="span-14 prepend-1 prepend-top" />
    <div class="span-9 prepend-half">&nbsp</div>
  	<a href="#" class="action-tab medium span-4" id = "btn-password-save">Save Password</a>
  </div>
</form>