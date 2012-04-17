<html>
  <head>
    <title>upload file to s3</title>
  </head>
  <body>
    <?= form_open_multipart(site_url('admin/upload')) ?>
      what is this for?<br>
      <?= form_dropdown('purpose', array('static'=>'general', 'static/forum'=>'forum', 'static/email'=>'email attachment', 'static/static'=>'static page')) ?><br>
      <?= form_upload('thing') ?><br>
      <?= form_submit('go', 'click here to upload your file') ?>
    <?= form_close() ?>
    <?= $link ?>
  </body>
</html>