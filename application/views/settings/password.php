<form class = "span-19 last" id = "password-form" action = "<?= site_url('settings/changePassword') ?>" method="post" enctype="multipart/form-data">
<?= form_hidden('user_id', $this->auth_user->id) ?>
  <div id="page-content" class="span-19 last">
   	<div class="span-19 header-xlg">Change your password</div>
    <?
      /* Do not ask for the current password, if we don't have one yet */
    ?>
    <? if( !is_numeric($this->auth_user->fb_id) or !$this->auth_user->reset_password == 1 ): ?>
      <div class = "span-19 last prepend-top">
        <?= form_label('Current Password:', 'password') ?>
        <?= form_password('password', null, 'class="forget required" maxlength = "50"') ?>
      </div>
    <? endif ?>
    <div class = "span-19 last prepend-top">
      <?= form_label('New Password:', 'new_password') ?>
      <?= form_password('new_password', null, 'class="forget required" maxlength = "50"') ?>
    </div>
    <div class = "span-19 last prepend-top">
      <?= form_label('Confirm New Password:', 'confirm_password') ?>
      <?= form_password('confirm_password', null, 'class="forget required" maxlength = "50"') ?>
    </div>

  	<hr class="span-12 prepend-1 prepend-top" />
    <div class="span-16 prepend-8">
      <a href="#" class="action" id = "btn-password-save">Change Password</a>
    </div>
  </div>
</form>