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
          <div class="span-6 last append-bottom header-lg">Job Is <?= $job->status('short') ?></div>
          <div class="span-6 last header-lg">Total Applicants: <?= $job->numberOfCandidates() ?></div>
          
          <? if( $job->allowInvitation($this->auth_user) ): ?>
            <div class="span-6 last prepend-top">
              <a href="<?= HTW.'contractors/browse-by-category/categories/'.$job->subcategory()->category()->id ?>" class="action large">Invite Contractors</a>
            </div>
          <? else: ?>
            <? // USER WAS INVITED FOR THIS JOB ?>
            <? if ($application->is('invited')): ?>
              <div class="span-6 last prepend-top">
                <a href="<?= HTW.'freelance/applications/create/'.$job->id ?>" class="action large">Accept Invitation</a>
              </div>
              <div class="span-6 prepend-top">
                <a href="<?= HTW.'freelance/applications/withdraw/'.$job->id ?>" class="action large reject">Reject Invitation</a>
              </div>
            <? // USER APPLIED FOR THIS JOB ?>
            <? elseif ( $application->isApplied() ): ?>
              <div class="span-6 last prepend-top header-lg">You applied for this job</div>
              <? if( $application->allowWithdraw() ): ?>
                <div class="span-6 last prepend-top">
                  <a href="<?= HTW.'freelance/applications/withdraw/'.$job->id ?>" class="action large withdraw">Withdraw Your Application</a>
                </div>
              <? endif ?>
            <? // USER DID NOT APPLY FOR THIS JOB ?>
            <? else: ?>
              <div class="span-6 last prepend-top">
                <a href="<?= HTW.'freelance/applications/create/'.$job->id ?>" class="action large">Apply to this Job</a>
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
            <a href="<?= HTW.'employer-profile/'.$job->owner()->_html->user_name ?>" class="action large" title="View Entire Profile">View Entire Profile</a>
          </div>
        </div>
        <? endif ?>
      </div>
  
    <? // POSTING OWNER ONLY ?>
    <? // CANDIDATES WERE MOVED HERE ONLY IF POSTING OWNER ?>
    <? if( $job->allowInterview($this->auth_user) ): ?>
      <div class="span-24 listFilter prepend-top append-bottom" name="applicants">
        <div class="span-3">
          <a href="<?= site_url('freelance/jobs/view/'.$job->id.'/all') . '#applicants' ?>" <?= ($filter == 'all')? 'class="current"' : '' ?>>
            Applicants<? $cnt = $job->numberOfCandidates(); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </div>
        <div class="span-3">
          <a href="<?= site_url('freelance/jobs/view/'.$job->id.'/interviewing') . '#applicants' ?>" <?= ($filter == 'interviewing')? 'class="current"' : '' ?>>
            Interview<? $cnt = $job->numberOfCandidates('interviewing'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </div>
        <div class="span-3">
          <a href="<?= site_url('freelance/jobs/view/'.$job->id.'/invited') . '#applicants' ?>" <?= ($filter == 'invited')? 'class="current"' : '' ?>>
            Invited<? $cnt = $job->numberOfCandidates('invited'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </div>
        <div class="span-3">
          <a href="<?= site_url('freelance/jobs/view/'.$job->id.'/hired') . '#applicants' ?>" <?= ($filter == 'hired')? 'class="current"' : '' ?>>
            Hired<? $cnt = $job->numberOfCandidates('hired'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </div>
        <div class="span-3">
          <a href="<?= site_url('freelance/jobs/view/'.$job->id.'/archive') . '#applicants' ?>" <?= ($filter == 'archive')? 'class="current"' : '' ?>>
            Archive
            <? $cnt = $job->numberOfCandidates('archive'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </div>
      </div>
      <div class="white-background span-22 last">
        <? if (empty( $candidates )): ?>
        <div class="box span-23 candidate append-bottom">
          <?= "There are currently no candidates in this section." ?>
        </div>
        <? endif; ?>
        <? foreach( $candidates as $candidate) : $candidate = $candidateObject->load($candidate) ?>
        <div class="box span-23 candidate">
          <div class="span-3 last container">
            <div class="span-3 last">
              <img src="<?= $candidate->avatar() ?>" />&nbsp;
              <? $badge = $candidate->htwApproved(); ?>
              <? if ($badge): ?>
              <img src="<?= $badge->url(); ?>" class="approval_badge"/>
              <span class="approval_badge_tooltip"><?= $badge->_html->description ?></span>
              <? endif ?>
            </div>
          </div>
          <div class="span-19 last container">
            <div class="span-10 last header-lg">
              <? if (!$candidate->isHired($job)):  ?>
              <a href="<?= site_url('freelance/applications/view/'.$job->id.'/'.$candidate->provider_id) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>,
              <? else: ?>
              <a href="<?= site_url('freelance/assignments/view/'.$candidate->assignment()->id) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>,
              <? endif ?>
              <strong class="header-sm"><?= $candidate->_html->title ?></strong>
            </div>
            <div class="span-9 align-right last">
              <? if( !$candidate->isHired($job) and !$candidate->isInvited($job) and !$candidate->isArchived($job) ): ?>
                <a href="<?= site_url('freelance/applications/view/'.$job->id.'/'.$candidate->provider_id) ?>" title="interview candidate" class="interview preface action">View Full Application</a>
                <a href="<?= site_url('freelance/applications/reject/'.$job->id.'/'.$candidate->provider_id) ?>" title="reject application" class="action reject">Reject</a>
                <?= form_hidden('candidate_name',$candidate->displayName()) ?>
                <?= form_hidden('candidate_id',$candidate->id) ?>
              <? elseif( $candidate->isHired($job) ): ?>
                <a href="<?= site_url('freelance/assignments/view/'.$candidate->assignment()->id.'/') ?>" title="View Contract" class="action">View Contract</a>
              <? endif ?>
            </div>
            <div class="span-12 last prepend-top">
              <?= form_label('Bid') ?>: <?= $candidate->bidDescription() ?>
            </div>
            <div class="span-12 prepend-top last">
              <?= form_label('Cover Letter') ?>: <?= nl2br($candidate->_html->previewCoverLetter()) ?>
              <a href="<?= site_url('freelance/applications/view/'.$job->id.'/'.$candidate->id) ?>" title="view candidate">more</a>
            </div>
          </div>
        </div>
        <? endforeach ?>
      </div>
    <? endif ?>
    </div>
    <? // FREELANCER APPLICATION VIEW ?>
    <? if ( !$this->auth_user->owns($job) and ($candidate->isApplied() or $candidate->isHired($job) or $candidate->isInterviewing($job)) and !$candidate->isInvited($job)): ?>
      <div class="span-24 last header-xlg"><strong>Your Application</strong></div>
      <div class="span-23 box last prepend-top">
        <div id="applicationCover" class="span-16">
          <div class="span-16 header-lg">Cover Letter:</div>
          <div class="span-16 header-sm"><?= nl2br($candidate->_html->cover_letter) ?></div>
          <? if( !isNull($candidate->file) ): ?>
          <div class="span-16 last header-sm">
            <a href="<?= get_link($this->config->item('container_bucket'),candidate::$_FILE_BUCKET.'/'.$candidate->file) ?>" title="file">
              <?= $candidate->file ?>
            </a>
          </div>
          <? endif ?>
        </div>
        <div class="span-6 right last note">
          <div class="span-6 header-lg"><strong>Estimated Delivery:</strong></div>
          <div class="span-6 header-xlg append-bottom"><?= $candidate->delivery() ?></div>
          <div class="span-6 header-lg">Your Bid:&nbsp;&nbsp;<strong class="header-xlg"><?= $candidate->bid('short') ?></strong></div>
          <div class="span-6 header-sm append-bottom"><strong>Paid to you:&nbsp;&nbsp;<?= money($candidate->paidToContractor()) ?> USD</strong></div>
          <? if ($job->isFixed()): ?>
            <div class="span-4 header-lg"><strong>Upfront Payment:</strong></div>
            <div class="span-4 big-text header-xlg"><?= $candidate->upfrontPayment() ?></div>
          <? endif ?>
        </div>
      </div>
      <? if( $application->isApplied() ): ?>
        <? $this->load->view('freelance/jobs/interview-thread') ?>
        <? // UPDATE BID IF NOT PENDING OR HIRED ?>
          <? if (!$application->is('pending') and !$application->is('hired')): ?>
          <div class="span-24 header-lg">If the employer and you have proposed new terms, please change it here:</div>
          <? $this->load->view('freelance/applications/form-bid') ?>
        <? endif ?>
      <? endif ?>
    <? endif ?>
  </div>
</div>
