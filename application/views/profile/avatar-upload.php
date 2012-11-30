<form id="avatar-form" action="<?= site_url('settings/saveAvatar') ?>" method="post">
  <?= form_hidden('name', 'avatar_upload') ?>
  <div id="current-picture-container" class="pull-left">
    <p>Current picture:</p>
    <img id="avatar" src="<?= $this->auth_user->avatar() ?>" ><br />
  </div>
  <div>
    <?= form_label('Select new picture:', '') ?>
    <?= form_upload('image') ?><br />
    <div class="help-block">Hint: Uploading square images will look best!</div>
  </div>
</form>
