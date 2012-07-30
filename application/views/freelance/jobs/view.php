<div id="content" class="container">
  <? $this->load->view('jobs/header') ?>

  <div id="brief" class="span-24 last">
    <? // LEFT SECTION ?>
    <div id="facts" class="span-6 frame grey last">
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
      <? if( $job->project_timeline != 0 ): ?>
        <h3>Project Timeline Preference</h3>
        <?= zenhelp(false, 'To be hired for this position, applicants must have <a href="' . site_url('tools') . '" alt="Download Virtual Design Studio">downloaded</a> and installed the Virtual Design Studio application. Learn more about <a href="https://hiretheworld.zendesk.com/entries/21429471-paying-hourly-virtual-office-step-by-step-guide" alt="Project Timeline">Project Timeline</a>.'); ?>
        <p><?= contract_terms::$_TIMELINE_SETTINGS[$job->project_timeline] ?> every <?= milisecondsToString($job->interval, true)->string ?></p>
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

      <h3>Employer Facts</h3>
      <div class="span-6 last prepend-top">
        <? $country = $job->owner()->address()->country(); ?>
        <div class="span-2">Location:</div>
        <div class="span-4 header-sm last">
          <img src="<?= site_url('application/images/flags/'.$country->_uri->flag()) ?>" alt="" title="<?= $country->_html->name ?>" />
          <?= $country->_html->name ?>
        </div>
        <div class="span-2">Rating:</div>
        <div class="span-4 last"><?= starRating(round($job->owner()->feedbackScore('client'),0)) ?></div>
        <div class = "span-6">
          <div class="span-2">Spent:</div>
          <div class="span-4 last"><strong>&nbsp;<?= money($job->owner()->totalSpent()) ?></strong></div>
        </div>
        <div class="span-2">Projects:</div>
        <div class="span-4 last"><strong>&nbsp;<?= $job->owner()->childModel('fr_user')->numberOfJobs('active', true) + $job->owner()->childModel('dt_user')->numberOfContests() ?></strong></div>
        <div class="span-6 last">
          <strong>
          <? if( $job->owner()->primaryPaymentMethod()->is('active') ): ?>
            <img src="<?= site_url('application/images/badges/PV-badge.png') ?>" alt="Verified" title="Payment Method Verified" style="padding-right: 5px; position: absolute" class="payment-verified-icon" />
            <span class="green" style="padding-left: 35px">Verified payment method</span>
          <? elseif( $job->owner()->primaryPaymentMethod()->is('inProgress') ): ?>
            <span class="blue">Payment method verification in progress</span>
          <? else: ?>
            <span class="red">No payment method</span>
          <? endif ?>
          </strong>
        </div>
        <div class="span-6 last prepend-top">
          <a href="<?= profileLink($job->owner()) ?>" title="View Full Profile">View Full Profile</a>
        </div>
      </div>
    </div>

    <? // RIGHT SECTION ?>
    <div class="span-17 last prepend-quarter">
      <h3>Project Description</h3>
      <p><?= nl2br($job->_html->description) ?></p>
      <? if( !empty($job->deliverables) ): ?>
        <h3>Deliverables</h3>
        <p><?= nl2br($job->_html->deliverables) ?></p>
      <? endif ?>
      <h3>Skills Required</h3>
      <p>
        <? $skills = $job->skills() ?>
        <? foreach ($skills as $index => $skill): ?>
          <a href="<?= site_url('skill/'.$skill->skill_url) ?>"><?=$skill->name?></a><?=($index != count($skills)-1 ? ', ' : '') ?>
        <? endforeach ?>
      </p>
    </div>
  </div>

  <? //$this->load->view('jobs/discussion-board') ?>
  <br/>
  <? $this->load->view('scalable-content/keyword-list') ?>

</div>
