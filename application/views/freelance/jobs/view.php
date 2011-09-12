<? $this->load->view('freelance/jobs/summary-header') ?>
<div id="content" class="container">
  <div class="span-24 prepend-top append-bottom last"><hr /></div>
    <div class="span-24">
      <div class="span-17">
        <div class="span-17 append-bottom">
          <strong class="header-lg">Job Description</strong><br/>
          <?= nl2br($job->_html->description) ?>
        </div>
        <div class="span-17 append-bottom">
          <strong class="header-lg">Skills Required</strong><br/>
          <? if( count($job->skills()) > 0 ): ?>
            <?= commaDelimit( $job->skills(),'name' ) ?> <br/>
          <? endif ?>
        </div>
        <? if( isset($job->file) ): ?>
          <div class="span-17">
            <?= form_label('Attachment') ?><br/>
            <a href="<?= get_link($this->config->item('container_bucket'),job::$_FILE_BUCKET.'/'.$job->file) ?>" title="file"><?= $job->file ?></a>
          </div>
        <? endif?>
      </div>
  
      <div class="span-6 last">
        <div id="note" class="span-6 last note">
          <div class="span-6 last append-bottom header-lg">Job is <?= $job->status('short') ?></div>
          <div class="span-6 last header-lg">Total Applicants: <?= $job->numberOfCandidates() ?></div>
          
          <? if( $job->allowInvitation($this->auth_user) ): ?>
            <div class="span-6 last prepend-top">
              <a href="<?= HTW.'contractors/browse-by-category/categories/'.$job->subcategory()->category()->id ?>" class="action">Invite Contractors</a>
            </div>
          <? elseif( !$this->auth_user->owns($this->job) ): ?>
            <? // USER WAS INVITED FOR THIS JOB ?>
            <? if ($application->is('invited')): ?>
              <div class="span-6 last prepend-top header-lg">You are invited to apply</div>
              <div class="span-6 last prepend-top">
                <a href="<?= HTW.'freelance/applications/create/'.$job->id ?>" class="action">Accept Invitation</a>
              </div>
              <div class="span-6 prepend-top">
                <a href="<?= HTW.'freelance/applications/withdraw/'.$job->id ?>" class="action reject">Reject Invitation</a>
              </div>
            <? elseif( $application->is('hired') ): ?>
              <div class="span-6 last prepend-top header-lg">
                Your are hired for this job<br/>
                <a href="<?= site_url('freelance/assignments/view/'.$application->assignment()->id) ?>">Click here to view the contract</a>
              </div>
            <? elseif( $application->is('rejected') ): ?>
              <div class="span-6 last prepend-top header-lg">Your application was rejected</div>
            <? // USER APPLIED FOR THIS JOB ?>
            <? elseif( $application->isApplied() ): ?>
              <div class="span-6 last prepend-top header-lg">You applied for this job</div>
              <? if( $application->allowWithdraw() ): ?>
                <div class="span-6 last prepend-top">
                  <a href="<?= HTW.'freelance/applications/withdraw/'.$job->id ?>" class="action withdraw">Withdraw Your Application</a>
                </div>
              <? endif ?>
            <? // USER DID NOT APPLY FOR THIS JOB ?>
            <? elseif( $job->allowApplication($this->auth_user) ): ?>
              <div class="span-6 last prepend-top">
                <a href="<?= HTW.'freelance/applications/create/'.$job->id ?>" class="action">Apply to this Job</a>
              </div>
            <? endif ?>
          <? endif ?>
        </div>
        <? if (!$this->auth_user->owns($job)): ?>
        <div id="facts" class="span-6 last facts prepend-top">
          <div class="span-6 last header-lg append-bottom">Employer Facts</div>
          <div class="span-3">Location:</div>
          <div class="span-2 header-sm"><?= $job->owner()->address()->country()->_html->name ?></div>
          <div class="span-1 last"><img src="<?= HTW.'application/images/flags/'.$job->owner()->address()->country()->_html->flag() ?>" alt="flag of <?= $job->owner()->address()->country()->_html->name ?>" title="<?= $job->owner()->address()->country()->_html->name ?>" /></div>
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
            <a href="<?= HTW.'employer-profile/'.$job->owner()->_html->user_name ?>" class="action" title="View Entire Profile">View Entire Profile</a>
          </div>
        </div>
        <? endif ?>
      </div>
    </div>
    
    <? $this->load->view('freelance/jobs/candidates') ?>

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
