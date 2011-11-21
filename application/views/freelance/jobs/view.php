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
        <ol>
          <? foreach( $job->files() as $file ): $file = $fileObj->load( $file ) ?>
              <li><a href="<?= $file->link() ?>" title="Download <?= $file->name ?>"><?= $file->_html->name ?></a></li>
          <? endforeach ?>
        </ol>
        <hr/>
      <? endif ?>
      <h3 id="facts">Employer Facts</h3>
      <p>
        <div class="span-2">Location:</div>
        <div class="span-3 header-sm"><?= $job->owner()->address()->country()->_html->name ?>&nbsp;</div>
        <div class="span-1 last"><img src="<?= site_url('application/images/flags/'.$job->owner()->address()->country()->_uri->flag()) ?>" alt="flag of <?= $job->owner()->address()->country()->_html->name ?>" title="<?= $job->owner()->address()->country()->_html->name ?>" /></div>
        <div class="span-2">Feedback:</div>
        <div class="span-4 last"><?= starRating(round($job->owner()->feedbackScore('client'),0)) ?></div>
        <div class = "span-6">
        <div class="span-2">Spent:</div>
        <div class="span-4 last"><strong>&nbsp;<?= money($job->owner()->totalSpent()) ?></strong></div>
        </div>
        <div class="span-3 last" id = "jobs-posted">Jobs Posted:</div>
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
          <a href="<?= site_url('employer-profile/'.$job->owner()->_uri->user_name) ?>" class="action link small right" title="View Full Profile">View Full Profile</a>
        </div>
      </p>
    </div>

    <? // RIGHT SECTION ?>
    <div class="span-17 last prepend-quarter">
      <h3>Job Description</h3>
      <p><?= nl2br($job->_html->description) ?></p>
      <h3>Deliverables</h3>
      <p><?= nl2br($job->_html->deliverables) ?></p>
      <h3>Skills Required</h3>
      <p><?= commaDelimit( $job->skills(),'name' ) ?></p>
    </div>
  </div>
</div>
