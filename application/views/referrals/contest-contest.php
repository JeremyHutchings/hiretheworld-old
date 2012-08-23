<div id="contest-contest" class="container prepend-top">

  <? if (!$this->auth_user->loggedIn()): ?>
  <div id="signup" class="span-18 center yellow">
    <div id="signup-form" class="container">
      <h1>Free Book Cover Contest Brief</h1>
      <form id="project-info" action="<?= site_url('designtourney/projects/saveBrief') ?>" method="post">
        <?= form_input('organization_name', '', 'class="span-17 signup-form center required" placeholder="Title of your Book"') ?>
        <?= form_textarea('question_62', '', 'class="span-17 signup-form center required" placeholder="Describe your book in one or two sentences"') ?>
        <?= form_hidden('project_type_id', '15'); ?>
        <?= form_hidden('save-brief', '1'); ?>
        <?= form_hidden('step', '2'); ?>
      </form>
      <form id="register" action="<?= site_url('users/add') ?>" method="post">
        <div class="double">
          <?= form_input('user_name', '', 'class="span-8 signup-form first required" placeholder="Username"') ?>
          <?= form_input('email_address', '', 'id="email_address" class="span-8 signup-form required" placeholder="Email"') ?>
        </div>
        <div class="double">
          <?= form_password('password', '', 'class="span-8 signup-form first required" placeholder="Password"') ?>
          <?= form_password('confirm_password', '', 'class="span-8 signup-form" placeholder="Re-enter Password"') ?>
          <?= form_hidden('user_agreement', '1') ?>
          <?= form_hidden('confirmed', '0') ?>
          <?= form_hidden('selected_product', '0') ?>
          <?= form_hidden('newsletter', '0') ?>
          <?= form_hidden('contest-ballot', '1') ?>
        </div>
      </form>
      <a href="#" id="submit-button" class="action signup-form multi-click">Submit my Entry!</a>
    </div>
    <div id="success" class="hidden">
      <h1>Thanks for your entry!</h1>
      <p><b id="username">(Username)</b>, here is your <b>Referral URL</b>.</p>
      <p id="url" class="code">http://www.hiretheworld.com/referral/woot-woot-woot</p>
      <p>This will track how many people you refer.  Every person who enters their book details through your link gives you an <b>extra ballot</b>.  If you can't wait to start your book cover contest, feel free to proceed.  It is saved as a draft project on the dashboard.
      <a href="<?= site_url('/') ?>" class="action signup-form multi-click">Go to the Dashboard</a>
    </div>
  </div>
  <? endif ?>

</div>