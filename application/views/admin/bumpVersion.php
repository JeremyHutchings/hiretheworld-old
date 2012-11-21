<div id="bump-version-container">
  <div class="span-18 prepend-top">
    <div class="span-4">Current Version:</div>
    <div class="span-4"><?= $this->config->item('version') ?></div>
  </div>

  <div class="span-18 prepend-top">
    <div class="span-4">Config File Date:</div>
    <div class="span-4"><?= dbtime(filemtime('application/config/config.php')) ?></div>
  </div>

  <div class="span-18 prepend-top">
    <a href="<?= site_url('admin/processBumpVersion') ?>" class="action">Bump by one minor version</a>
  </div>
</div>