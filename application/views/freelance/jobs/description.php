<div id="brief" class="span-24 last">
  <? // LEFT SECTION ?>
  <div class="span-6 frame grey">
    <h3>Project Type</h3>
    <p><?= 'fghfgh' ?></p>
    <hr/>
    <h3>Project Name</h3>
    <p><?= 'gfh' ?></p>
    <? if( count( $job->files() ) ): ?>
      <hr/>
      <h3>Files</h3>
      <? foreach( $job->files() as $file ): $file = $fileObj->load( $file ) ?>
        <p><a href="<?= $file->link() ?>" title="Download <?= $file->name ?>"><?= $file->name ?></a></p>
      <? endforeach ?>
    <? endif ?>

    <hr/>
    <h3 id="facts">Employer Facts</h3>
    <p>
      <div class="span-3">Location:</div>
      <div class="span-2 header-sm"><?= $job->owner()->address()->country()->_html->name ?></div>
      <div class="span-1 last"><img src="<?= site_url('application/images/flags/'.$job->owner()->address()->country()->_html->flag()) ?>" alt="flag of <?= $job->owner()->address()->country()->_html->name ?>" title="<?= $job->owner()->address()->country()->_html->name ?>" /></div>
      <div class="span-3">Feedback:</div>
      <div class="span-3 last"><?= starRating(round($job->owner()->feedbackScore('client'),0)) ?></div>
      <div class="span-3">Spent:</div>
      <div class="span-3 last"><strong>&nbsp;<?= money($job->owner()->totalSpent()) ?></strong></div>
      <div class="span-3">Jobs Posted:</div>
      <div class="span-3 last"><strong>&nbsp;<?= 0 ?></strong></div>
      <div class="span-3">Jobs Filled:</div>
      <div class="span-3 last"><strong>&nbsp;<?= 0 ?></strong></div>
      <div class="span-6 last">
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
      <div class="span-6 prepend-top last">
        <a href="<?= site_url('employer-profile/'.$job->owner()->_html->user_name) ?>" class="action small" title="View Entire Profile">View Entire Profile</a>
      </div>
    </p>
  </div>

  <? // RIGHT SECTION ?>
  <div class="span-17 last">
    <h3>Job Description</h3>
    <p><?= nl2br($job->_html->description) ?></p>
    <h3>Skills Required</h3>
    <p><?= commaDelimit( $job->skills(),'name' ) ?></p>
  </div>
</div>

<? if( !$this->auth_user->owns($job) ): ?>
<div class="span-23 align-right prepend-top append-bottom last">
  <a href="<?= site_url('freelance/applications/create/'.$job->id) ?>" class="action small">Apply to this Job</a>
</div>
<? endif ?>
