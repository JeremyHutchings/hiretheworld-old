<html>
  <head>
    <title>upload file to s3</title>
  </head>
  <body>
    <?= form_open_multipart(site_url('api/upload')) ?>
      <?= form_upload('thing') ?>
      <?= form_submit('go', 'click here to upload your file') ?>
    <?= form_close() ?>
    <?= $link ?>
  </body>
</html>