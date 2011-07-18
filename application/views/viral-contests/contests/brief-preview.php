<div id="header-yellow">
  <div class="container">
    <h1><?= $contest->name ?></h1>
  </div>
</div>
<div id="brief" class="container prepend-top">
  <img src="<?= site_url('application/images/brief-progressbar-step2.png'); ?>" />
  <div class="preview-notice prepend-top span-24">
    <p class="span-16 prepend-half">
      Below is a preview of how your contest brief will look like to videographers.
    </p>
    <div class="span-7 align-right">
      <a href="#" class="action large edit">Edit</a>
      <a href="#" class="action large confirm last">Confirm and pay</a>
    </div>
  </div>
  <div class="contest-header span-24 prepend-top">
    <div class="span-5">
      <img src="<?= $contest->logo() ?>" alt="Logo for <?= $contest->name ?>" class="contest-logo" />
    </div>
    <div class="span-13">
      <p class="span-13 last append-bottom">
        <?= $contest->description ?>
      </p>
      <div class="span-4">
        Prizes:
      </div>
      <div class="span-4">
        Entries:
      </div>
      <div class="span-5 last">
        Ends in:
      </div>
    </div>
    <div class="span-6 last">
      <a href="#" class="action upload-entry">upload video</a>
      <a href="#" class="action submit-pitch last">submit pitch</a>
    </div>
  </div>
  <pre class="span-24"><? var_dump($contest); ?></pre>
</div>
