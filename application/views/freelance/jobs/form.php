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
  <div class="container">
    <div class="span-24 post-a-job append-bottom prepend-top">
      <div class="span-14">
        <? if( $job->published() ): ?>
          <h1>Edit Project Posting</h1>
        <? else: ?>
          <h1>Start a Project</h1>
        <? endif ?>
      </div>
      <? $this->load->view('includes/contact-us'); ?>
    </div>
    <div class="span-24">
      <? if( $job->published() ): ?>
        <h3>You are editing your project posting "<a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>"><?= $job->_html->title ?></a>"</h3>
      <? else: ?>
        <ul id="tabs" class="steps">
          <?
            for( $i = 1 ; $i <= 3; $i++ ) {
              if( $step == $i )
                $class[$i] = 'current';
              elseif( $step > $i )
                $class[$i] = 'past';
              else
                $class[$i] = 'future';
            }
          ?>
          <li class="<?= $class[1] ?>"><a href="<?= site_url('freelance/jobs/create/?step=1', true) ?>" id="step1"><span>1</span>Project Description</a></li>
          <? if( !$job->published() ): ?>
            <li class="<?= $class[2] ?>"><a href="<?= site_url('freelance/jobs/create/?step=2', true) ?>" id="step2"><span>2</span>Select Posting Type</a></li>
          <? endif ?>
          <? if( empty($address->country_id) ): ?>
            <li class="<?= $class[3] ?>"><a href="<?= site_url('freelance/jobs/create/?step=3', true) ?>" id="step3"><span>3</span>Account Information</a></li>
          <? else: ?>
            <li class="<?= $class[3] ?> <?= ( $step < 3 )? 'hidden' : '' ?> "><a href="<?= site_url('freelance/jobs/create/?step=3', true) ?>" id="step3"><span>3</span>Payment Information</a></li>
          <? endif ?>
          <li class="right">
            <a href="<?= site_url('browse/Freelance-Jobs~(FREELANCE)/') ?>" id="nostep">Looking for work instead?</a>
          <li>
        </ul>
      <? endif ?>
    </div>

    <?= form_hidden('all_skills',json_encode($skills) ) ?>
    <form id="job-form" action="<?= site_url('freelance/jobs/save') ?>" method="post" enctype="multipart/form-data">
      <? if( $step == 1 ): ?>
        <? $this->load->view('freelance/jobs/job-description'); ?>
      <? elseif( $step == 2 ): ?>
        <? $this->load->view('freelance/jobs/posting-type'); ?>
      <? elseif( $step == 3 ): ?>
        <? $this->load->view('freelance/jobs/account-information'); ?>
      <? endif ?>
      <?= form_hidden('budget', $job->budget) ?>
      <?= form_hidden('estimated_start_date', $job->estimated_start_date) ?>
      <?= form_hidden('expiry_date', $job->expiry_date) ?>
      <?= form_hidden('publish_date') ?>
      <?= form_hidden('id', $job->id) ?>
      <?= form_hidden('draft') ?>
      <?= form_hidden('step', $step) ?>
      <?= form_hidden('budget_type_id', $job->budget_type_id) ?>
      <?= form_hidden('amount', $job->amount()) ?>
      <?= form_hidden('unit_name', $job->unit_name) ?>
    </form>
  </div>
</div>
