<div id="header-yellow">
<div id="header-yellow"></div>
<div id="post-a-job">
  <div class="container">
    <div class="span-24 post-a-job append-bottom prepend-top">
      <div class="span-14">
        <h1>Post a Job</h1>
      </div>
      <? $this->load->view('includes/contact-us'); ?>
    </div>
    <div class="span-24">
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
        <li class="<?= $class[1] ?>"><a href="<?= site_url('freelance/jobs/create/?step=1', true) ?>" id="step1"><span>1</span>Job Description</a></li>
        <li class="<?= $class[2] ?>"><a href="<?= site_url('freelance/jobs/create/?step=2', true) ?>" id="step2"><span>2</span>Select Posting Type</a></li>
        <li class="<?= $class[3] ?>"><a href="<?= site_url('freelance/jobs/create/?step=3', true) ?>" id="step3"><span>3</span>Account Information</a></li>
      </ul>
    </div>
    <div class="span-24">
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
        <li class="<?= $class[1] ?>"><a href="<?= site_url('freelance/jobs/create/?step=1', true) ?>" id="step1"><span>1</span>Job Description</a></li>
        <li class="<?= $class[2] ?>"><a href="<?= site_url('freelance/jobs/create/?step=2', true) ?>" id="step2"><span>2</span>Select Posting Type</a></li>
        <li class="<?= $class[3] ?>"><a href="<?= site_url('freelance/jobs/create/?step=3', true) ?>" id="step3"><span>3</span>Account Information</a></li>
      </ul>
    </div>

    <?= form_hidden('all_skills',json_encode($skills) ) ?>
    <form id="job-form" action="<?= HTW.'freelance/jobs/add' ?>" method="post" enctype="multipart/form-data">
      <? if( $step == 1 ): ?>
        <? $this->load->view('freelance/jobs/job-description'); ?>
      <? elseif( $step == 2 ): ?>
        <? $this->load->view('freelance/jobs/posting-type'); ?>
      <? elseif( $step == 3 ): ?>
        <? $this->load->view('freelance/jobs/account-information'); ?>
      <? endif ?>
      <?= form_hidden('budget', $job->budget) ?>
      <?= form_hidden('estimated_start_date', $job->estimated_start_date) ?>
      <?= form_hidden('publish_date') ?>
      <?= form_hidden('id', $job->id) ?>
      <?= form_hidden('draft') ?>
      <?= form_hidden('step', $step) ?>
    </form>
  </div>
</div>
