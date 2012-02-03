<form id="avatar-form" action="<?= site_url('settings/saveAvatar') ?>" method="post">
  <div class = "avatar-container">
    <?= form_hidden('name', 'avatar_upload') ?>
    <?= form_label('Avatar:', '') ?>
    <div class = " last">
      <img id="avatar" src = "<?= $this->auth_user->avatar() ?>" ><br />
      <?= form_upload('image') ?><br />
      <div class = "hint">Hint: Uploading square images will look best!</div>
    </div>
  </div>
</form>