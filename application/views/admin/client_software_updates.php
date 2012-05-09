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
    <?= form_label('Windows Updater File:', 'updater') ?>
    <br />
    <?= form_upload('updaterWindows') ?>
  </div>
  <div class="prepend-top append-bottom">
    <?= form_label('Windows Updater Signature File:', 'updaterSig') ?>
    <br />
    <?= form_upload('updaterSigWindows') ?>
  </div>

  <div class="prepend-top append-bottom">
    <?= form_label('Mac OS X Updater File:', 'updater') ?>
    <br />
    <?= form_upload('updaterOSX') ?>
  </div>
  <div class="prepend-top append-bottom">
    <?= form_label('Mac OS X Updater Signature File:', 'updaterSig') ?>
    <br />
    <?= form_upload('updaterSigOSX') ?>
  </div>

  <div class="prepend-top append-bottom">
    <?= form_label('X11 Updater File:', 'updater') ?>
    <br />
    <?= form_upload('updaterX11') ?>
  </div>
  <div class="prepend-top append-bottom">
    <?= form_label('Windows Updater Signature File:', 'updaterSig') ?>
    <br />
    <?= form_upload('updaterSigX11') ?>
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
