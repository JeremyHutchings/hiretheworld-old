<form id="video-form" action="<?= $action ?>?nexturl=<?= site_url('viral-contests/') ?>" method="post" enctype="multipart/form-data">
  <input name="file" type="file" />
  <input type="hidden" name="token" value="<?= $token ?>" />
  <input type="submit" value="Submit" />
</form>
