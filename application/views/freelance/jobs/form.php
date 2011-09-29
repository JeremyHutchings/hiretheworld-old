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
          if( !$step = $this->input->get('continue') )
            $step = 1;
          for( $i = 1 ; $i <= 4; $i++ ) {
            if( $step == $i )
              $class[$i] = 'current';
            elseif( $step > $i )
              $class[$i] = 'past';
            else
              $class[$i] = 'future';
          }
        ?>
        <li class="<?= $class[1] ?>"><a href="#job-description" id="tab1"><span>1</span>Job Description</a></li>
        <li class="<?= $class[2] ?>"><a href="#posting-type" id="tab2"><span>2</span>Select Posting Type</a></li>
        <li class="<?= $class[3] ?>"><a href="#account-information" id="tab3"><span>3</span>Account Information</a></li>
        <li class="<?= $class[4] ?>"><a href="#post-job" id="tab4">Post My Job!</a></li>
      </ul>
    </div>

    <?= form_hidden('all_skills',json_encode($skills) ) ?>
    <form id="job" id="job-form" action="<?= HTW.'freelance/jobs/add' ?>" method="post" enctype="multipart/form-data">

      <div class="tabContent step-1" id="job-description">
        <? $this->load->view('freelance/jobs/job-description'); ?>
      </div>

      <div class="step-2" id="posting-type">
        <? //if( $this->input->get('continue') >= 2 ): ?>
          <? $this->load->view('freelance/jobs/posting-type'); ?>
        <? //endif ?>
      </div>

      <div class="step-3" id="account-information">
        <? //if( $this->input->get('continue') >= 3 ): ?>
          <? $this->load->view('freelance/jobs/account-information'); ?>
        <? //endif ?>
      </div>

      <div class="step-4" id="post-job">
      </div>

      <?= form_hidden('publish_date') ?>
      <?= form_hidden('id', $job->id) ?>
      <?= form_hidden('draft') ?>

    </form>
  </div>
</div>
