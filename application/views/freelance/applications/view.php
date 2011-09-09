<? $this->load->view('freelance/jobs/summary-header') ?>
<div id="content" class="container">
  <div class="span-23 prepend-top last">
    <?= nl2br(excerpt($job->_html->description,300)) ?> ...
    <a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>">( view job posting )</a>
  </div>
  <div class="span-24 prepend-top append-bottom last"><hr /></div>
  <div class="white-background span-24 last" id="view_applications">
    <div id="profileTop" class="span-24">
      <? // CONTRACTOR REJECTED THE OFFER ?>
      <? // CONTRACTOR IS OFFERED A JOB BUT NOT HIRED YET ?>
      <? if( $application->is('pending') ): ?>
        <div class="span-23 hired-notice append-bottom">
          <div class="span-22 header-lg">
            <a href="<?= site_url('freelancer-profile/'.$candidate->_html->user_name) ?>"><strong><? echo $candidate->_html->displayName(); ?></strong></a> has not replied to your offer for <strong><? echo $job->_html->title ?></strong>.
          </div>
        </div>
      <? // CONTRACTOR IS HIRED ?>
      <? elseif( $application->is('hired') ): ?>
        <div class="span-23 hired-notice append-bottom">
          <div class="span-22 header-lg">
            <a href="<?= site_url('freelancer-profile/'.$candidate->_html->user_name) ?>"><strong><? echo $candidate->_html->displayName(); ?></strong></a> accepted your offer for <strong><? echo $job->_html->title ?></strong>.
            <a href="<?= site_url('freelance/assignments/view/'.$application->assignment()->id) ?>">Click here to view the contract</a>.
          </div>
        </div>
      <? endif ?>
    
      <div class="span-3 comment-profile-box">
        <img src="<?= $candidate->avatar() ?>" alt="<?= $candidate->_html->displayName() ?>" />
        <? $badge = $candidate->htwApproved(); ?>
        <? if ($badge): ?>
          <img src="<?= $badge->url(); ?>" class="approval_badge"/>
          <span class="approval_badge_tooltip"><?= $badge->_html->description ?></span>
        <? endif ?>
      </div>
      <div class="span-21">
        <div class="span-13 profileNameTitle">
          <span class="profileName"><?= $candidate->_html->displayName() ?>,&nbsp;</span>
          <span class="profileTitle"><?= $candidate->_html->title ?></span>
        </div>
        <div class="span-8 profileLocation last align-right">
          <b class="header-lg">Location:</b>&nbsp;
          <span class="header-lg"><?= $candidate->address()->country()->_html->name ?></span>
          <img src="<?= site_url('application/images/flags/'.$candidate->address()->country()->_html->flag()) ?>" alt="flag of <?= $candidate->address()->country()->_html->name ?>" title="<?= $candidate->address()->country()->_html->name ?>" />
        </div>
        <div class="span-8 profileLocation last align-right">
          <span class="header-lg"><?= $application->status() ?></span>
        </div>
        <div class="span-21 last prepend-top">
          <b class="header-lg">About:</b>&nbsp;
          <span class="header-sm"><?= $candidate->_html->description ?></span>
        </div>
        <div class="span-24 prepend-top append-bottom last">
          <div class="span-5">
            <span class="header-lg">Primary Role:</span><br/>
            <span><?= $candidate->role()->_html->name ?></span>
          </div>
          <div class="span-6">
            <span class="header-lg">Availability:</span><br/>
            <span><?= format_number($candidate->availability,2) ?> hrs / week</span>
          </div>
          <div class="span-6">
            <b class="header-lg">Preferred Hourly Rate:</b><br/>
            <span>$<?= format_number($candidate->hourly_rate,2) ?> USD</span>
          </div>
          <div class="span-6 last">
            <b class="header-lg">English Proficiency:</b><br/>
            <span><?= "" ?></span>
          </div>
        </div>
      </div>
    </div>

    <? // LEFT SECTION ?>
    <div id="profileLeft" class="span-7 container">
      <div class="span-5 prepend-top prepend-1 append-1">
        <a href="<?= HTW.'freelancer-profile/'.$candidate->_html->user_name ?>" class="action" title="View Entire Profile">View Entire Profile</a>
      </div>
      <? $this->feedback_score = $candidate->feedbackScore('provider'); ?>
      <? $this->feedback = $candidate->feedbackFull('provider'); ?>
      <? $this->load->view("users/profile-provider-ratings"); ?>
      <? // ACTIVITY SUMMARY ?>
      <div id="activitySummary" class="span-7 append-bottom">
        <div class="span-4 last">Member Since</div>
        <div class="span-3 last">&nbsp;<?= dateShort($candidate->registration_date) ?></div>
        <div class="span-4 last">Last Worked</div>
        <div class="span-3 last">&nbsp;<?= dateShort($candidate->last_active) ?></div>
        <div class="span-4 last">Contest Participated In</div>
        <div class="span-3 last">&nbsp;<?= $dt_user->numberOfTourneysParticipated() ?></div>
        <div class="span-4 last">Contests Won</div>
        <div class="span-3 last">&nbsp;<?= $dt_user->numberOfTourneysWon() ?></div>
        <div class="span-4 last">Completed Assignments</div>
        <div class="span-3 last">&nbsp;<?= $candidate->numberOfAssignments('completed') ?></div>
        <div class="span-4 last">Active Assignments</div>
        <div class="span-3 last">&nbsp;<?= $candidate->numberOfAssignments('in progress') ?></div>
        <div class="span-4 last">Total Earned</div>
        <div class="span-3 last">&nbsp;<?= money($candidate->totalEarned()) ?></div>
        <div class="span-4 last">Hours Paid</div>
        <div class="span-3 last">&nbsp;<?= format_number($candidate->hours(),2) ?></div>
      </div>
    </div>
    <? // RIGHT SECTION ?>
    <div id="profileRight" class="span-16 box last prepend-1">
      <? if( $application->is('invited') ): ?>
        <p>This candidate has not yet accepted your invitation.</p>
      <? elseif( $application->is('withdrawn') ): ?>
        <p>This application has been withdrawn.</p>
      <? else: ?>
        <div class="span-16 last header-lg">Cover Letter:</div>
        <div class="span-16 last header-sm"><?= nl2br($application->_html->cover_letter) ?></div>
        <? if( !isNull($application->file) ): ?>
          <div class="span-16 last header-sm">
            <a href="<?= get_link($this->config->item('container_bucket'),candidate::$_FILE_BUCKET.'/'.$application->file) ?>" title="file">
              <?= $candidate->file ?>
            </a>
          </div>
        <? endif ?>
        <div class="span-15 last note prepend-top">
          <div class="span-15 prepend-top">
            <div class="span-6 header-lg"><strong>Estimated Delivery:</strong></div>
            <? if($job->isFixed()): ?>
              <div class="span-4 header-lg"><strong>Their Bid:</strong></div>
              <div class="span-4 header-lg"><strong>Upfront Payment:</strong></div>
            <? else: ?>
              <div class="span-8 header-lg"><strong>Their Bid:</strong></div>
            <? endif ?>
          </div>
          <div class="span-15 append-bottom">
            <div class="span-6 header-xlg"><?= $application->delivery() ?></div>
            <? if( $job->isFixed() ): ?>
              <div class="span-4 header-xlg"><?= $application->bid('short') ?></div>
              <div class="span-4 big-text header-xlg"><?= $application->upfrontPayment() ?></div>
            <? else: ?>
              <div class="span-8 header-xlg"><?= $application->bid('short') ?></div>
            <? endif ?>
          </div>
        </div>
      <? endif ?>
      <? if( !$application->is('withdrawn') ): ?>
        <? if( $page == 'candidate' and ! $application->is('invited') ): ?>
        <div class="span-16 last prepend-top right" id="actions">
          <? if( !$application->is('hired') and !$application->is('pending') ): ?>
            <div class="span-3 prepend-6">
              <a href="#" title="Interview Candidate" class="interview action">Send Message</a>
            </div>
            <div class="span-3">
              <a href="<?= HTW.'freelance/applications/hire/'.$job->id.'/'.$candidate->id ?>" class="action" id="hire-link" title="Hire Candidate">Hire</a>
            </div>
          <? endif ?>
          <? if( $application->allowReject() ): ?>
            <div class="span-3">
              <a href="<?= HTW.'freelance/applications/reject/'.$application->id ?>" title="Decline Application" class="action reject">Reject</a>
              <?= form_hidden('candidate_name',$candidate->displayName()) ?>
              <?= form_hidden('candidate_id',$application->id) ?>
            </div>
          <? endif ?>
        </div>
        <? endif ?>
      <? endif ?>
    </div>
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
    <div id="interview-box">
      <? $this->load->view('freelance/jobs/interview-thread.php') ?>
    </div>
  </div>
</div>
