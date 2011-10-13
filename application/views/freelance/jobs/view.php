<div id="content" class="container">
  <? $this->load->view('jobs/header') ?>

  <div id="brief" class="span-24 last">
    <? // LEFT SECTION ?>
    <div class="span-6 frame grey last">
      <? if( $job->startDate() != '' ): ?>
        <h3>Start Date</h3>
        <p><?= $job->startDate() ?></p>
        <hr/>
      <? endif ?>
      <? if( $job->duration() != '' ): ?>
        <h3>Job Duration</h3>
        <p><?= $job->duration() ?></p>
        <hr/>
      <? endif ?>
      <? if( $job->workload() != '' ): ?>
        <h3>Workload</h3>
        <p><?= $job->workload() ?></p>
        <hr/>
      <? endif ?>
      <? if( count( $job->files() ) ): ?>
        <h3>Files</h3>
        <? foreach( $job->files() as $file ): $file = $fileObj->load( $file ) ?>
          <p><a href="<?= $file->link() ?>" title="Download <?= $file->name ?>"><?= $file->name ?></a></p>
        <? endforeach ?>
        <hr/>
      <? endif ?>
      <h3 id="facts">Employer Facts</h3>
      <p>
        <div class="span-2">Location:</div>
        <div class="span-3 header-sm"><?= $job->owner()->address()->country()->_html->name ?></div>
        <div class="span-1 last"><img src="<?= site_url('application/images/flags/'.$job->owner()->address()->country()->_html->flag()) ?>" alt="flag of <?= $job->owner()->address()->country()->_html->name ?>" title="<?= $job->owner()->address()->country()->_html->name ?>" /></div>
        <div class="span-2">Feedback:</div>
        <div class="span-4 last"><?= starRating(round($job->owner()->feedbackScore('client'),0)) ?></div>
        <div class="span-2">Spent:</div>
        <div class="span-4 last"><strong>&nbsp;<?= money($job->owner()->totalSpent()) ?></strong></div>
        <div class="span-2">Jobs Posted:</div>
        <div class="span-4 last"><strong>&nbsp;<?= 0 ?></strong></div>
        <div class="span-2">Jobs Filled:</div>
        <div class="span-4 last"><strong>&nbsp;<?= 0 ?></strong></div>
        <div class="span-6 prepend-top last">
          <strong>
          <? if( $job->owner()->primaryPaymentMethod()->is('active') ): ?>
            <span class="green">Verified payment method</span>
          <? elseif( $job->owner()->primaryPaymentMethod()->is('inProgress') ): ?>
            <span class="blue">Payment method verification in progress</span>
          <? else: ?>
            <span class="red">No payment method</span>
          <? endif ?>
          </strong>
        </div>
        <div class="span-6 last">
          <a href="<?= site_url('employer-profile/'.$job->owner()->_html->user_name) ?>" class="action link small right" title="View Full Profile">View Full Profile</a>
        </div>
      </p>
    </div>

    <? // RIGHT SECTION ?>
    <div class="span-17 last prepend-quarter">
      <h3>Job Description</h3>
      <p><?= nl2br($job->_html->description) ?></p>
      <h3>Skills Required</h3>
      <p><?= commaDelimit( $job->skills(),'name' ) ?></p>
    </div>
  </div>

  <? if( !$this->auth_user->owns($job) and !$this->auth_user->hasApplied($job)): ?>
  <div class="span-23 align-right prepend-top append-bottom last">
    <a href="<?= site_url('freelance/applications/create/'.$job->id) ?>" class="action small">Apply to this Job</a>
  </div>
  <? endif ?>
</div>
