<? $address = $this->auth_user->address(); ?>
<div id="header-yellow"></div>
<div id="save-content" class="hidden">
  <? if( $this->auth_user->loggedIn() ): ?>
    <p>Your project posting has been saved. You can continue editing it, at any time, by accessing your HiretheWorld account.</p>
  <? else: ?>
    <p>Your project posting has been saved. Remember that without a <a href="<?= site_url('users/signup') ?>">username</a> you can only retrieve your posting by using the same computer and the same browser. You can always <a href="<?= site_url('users/signup') ?>">create an account here</a>.</p>
  <? endif ?>
</div>
<div id="post-a-job">
  <div id="content" class="container">
    <div class="span-24 post-a-job append-bottom prepend-top">
      <div class="span-14">
        <? if( $job->published() ): ?>
          <h1>Edit Project Posting</h1>
        <? else: ?>
          <h1>Start your <?= !empty($skill_name) ? $skill_name : "New" ?> Project</h1>
        <? endif ?>
      </div>
      <?
        // TODO: make the contact us thing better
        $this->load->view('includes/contact-us');
      ?>
    </div>
    <div class="span-24">
      <? if( $job->published() ): ?>
        <h3>You are editing your project posting "<a href="<?= createFreelanceJobURL($job) ?>"><?= $job->_html->title ?></a>"</h3>
      <? endif ?>
    </div>

    <form id="job-form" action="<?= site_url('freelance/jobs/save') ?>" method="post" enctype="multipart/form-data">
      <? if( $step == 1 ): ?>
        <? $this->load->view('freelance/jobs/new_job_job-description'); ?>
      <? elseif( $step == 2 ): ?>
        <? $this->load->view('freelance/jobs/new_job_account_information'); ?>
      <? endif ?>
      <?= form_hidden('budget', $job->budget) ?>
      <?= form_hidden('flexible', 'y') ?>
      <?= form_hidden('estimated_start_date', $job->estimated_start_date) ?>
      <?= form_hidden('expiry_date', $job->expiry_date) ?>
      <?= form_hidden('publish_date') ?>
      <?= form_hidden('id', $job->id) ?>
      <?= form_hidden('draft') ?>
      <?= form_hidden('step', $step) ?>
      <?= form_hidden('budget_type_id', $job->budget_type_id) ?>
      <?= form_hidden('amount', $job->amount()) ?>
    </form>
    <div class="hidden" id="signup-form">
      <? $this->load->view('freelance/jobs/new_job_signup'); ?>
    </div>
    <div class="hidden" id="login-form">
      <? $this->load->view('forms/new_job_login'); ?>
    </div>
    <div class="hidden" id="private-highlighted-message">
      <div>You selected to post a private job and make it highlighted. These options contradict each other. <br /> Would you like to continue to post a highlighted job?</div>
      <div class="center">
        <a class="action" id="post-highlighted">Yes</a>
        <a class="action" id="post-private">No</a>
      </div>
    </div>
  </div>
</div>
