<?= form_hidden('project_id', $project->id); ?>
<?= form_hidden('code', $code); ?>
<div id="container" class="container hot-or-not-done">
  <h1>You're done! Thank you for rating.</h1>
  <h2>Share this contest to get more ratings</h2>
  <div id="entries"></div>
  <div class="span-24 action-btn-wrapper">
    <a class="action large" href="<?= site_url('designtourney/projects/new') ?>">Start Your Own Contest Now!</a>
  </div>
 </div>