<? $this->load->view('freelance/jobs/summary-header') ?>
  
<div id="content" class="container">
  <div class="span-24 prepend-top append-bottom last"><hr /></div>
    <div class="span-24">
    <? if($filter == 'description') :?>
    <? $this->load->view('freelance/jobs/description') ?>
    <? endif ?>
    
      

    <? if($filter == 'applicants') :?>
    <? $this->load->view('freelance/jobs/candidates') ?>
    <? endif ?>

    <? if($filter == 'workroom') :?>
    <? $this->load->view('freelance/jobs/workroom') ?>
    <? endif ?>
    <? // FREELANCER APPLICATION VIEW ?>
    <? if( $this->auth_user->hasApplied($job) ): ?>
      <div class="span-24 last header-xlg"><strong>Your Application</strong></div>
      <div class="span-23 box last prepend-top">
        <div id="applicationCover" class="span-16">
          <div class="span-16 header-lg">Cover Letter:</div>
          <div class="span-16 header-sm"><?= nl2br($application->_html->cover_letter) ?></div>
          <? if( !isNull($application->file) ): ?>
          <div class="span-16 last header-sm">
            <a href="<?= get_link($this->config->item('container_bucket'),candidate::$_FILE_BUCKET.'/'.$application->file) ?>" title="file">
              <?= $application->file ?>
            </a>
          </div>
          <? endif ?>
        </div>
        <div class="span-6 right last note">
          <div class="span-6 header-lg"><strong>Estimated Delivery:</strong></div>
          <div class="span-6 header-xlg append-bottom"><?= $application->delivery() ?></div>
          <div class="span-6 header-lg">Your Bid:&nbsp;&nbsp;<strong class="header-xlg"><?= $application->bid('short') ?></strong></div>
          <div class="span-6 header-sm append-bottom"><strong>Paid to you:&nbsp;&nbsp;<?= money($application->paidToContractor()) ?> USD</strong></div>
          <? if ($job->isFixed()): ?>
            <div class="span-4 header-lg"><strong>Upfront Payment:</strong></div>
            <div class="span-4 big-text header-xlg"><?= $application->upfrontPayment() ?></div>
          <? endif ?>
        </div>
      </div>
      <? if( $application->allowMessage($this->auth_user) ): ?>
        <? $this->load->view('freelance/jobs/interview-thread') ?>
      <? endif ?>
      <? if( $application->allowBidChange() ): ?>
        <div class="span-24 header-lg">If the employer and you have proposed new terms, please change it here:</div>
        <? $this->load->view('freelance/applications/form-bid') ?>
      <? endif ?>
    <? endif ?>

  </div>
</div>
