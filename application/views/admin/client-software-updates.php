<div class="align-center prepend-top">
  <h3>Current Version: <?=$version?></h3>
  <?= form_open_multipart('admin/client_software_updates') ?>
  <div class="prepend-top append-bottom">
    <?= form_label('Main Jar File:', 'main') ?>
    <br />
    <?= form_upload('main') ?>
  </div>
  <div class="prepend-top append-bottom">
    <?= form_label('Main Jar Signature File:', 'mainSig') ?>
    <br />
    <?= form_upload('mainSig') ?>
  </div>
  <div class="prepend-top append-bottom">
    <?= form_label('Updater Jar File:', 'updater') ?>
    <br />
    <?= form_upload('updater') ?>
  </div>
  <div class="prepend-top append-bottom">
    <?= form_label('Updater Jar Signature File:', 'updaterSig') ?>
    <br />
    <?= form_upload('updaterSig') ?>
  </div>
  <div class="prepend-top append-bottom">
    <?= form_label('Version:', 'version') ?>
    <br />
    <?= form_input('version') ?>
  </div>
  <div class="prepend-top append-bottom">
    <?= form_label('Force Reinstall:', 'reinstall') ?>
    <?= form_checkbox('reinstall', 'reinstall') ?>
  </div>
  <?= form_submit('Upload', 'Upload') ?>
  <?= form_close() ?>
</div>
