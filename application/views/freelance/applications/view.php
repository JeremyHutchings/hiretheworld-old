<? $this->load->view('freelance/jobs/summary-header') ?>
<div id="content" class="container">
  <div class="span-23 prepend-top last">
    <?= nl2br(excerpt($job->_html->description,300)) ?> ...
    <a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>">( view job posting )</a>
  </div>
  <div class="span-24 prepend-top last"><hr /></div>
  <div class="white-background span-24 last" id="view_applications">
    <? $this->load->view('freelance/applications/candidate-header') ?>
    <? // LEFT SECTION ?>
    <div id="profileLeft" class="span-7 container">
      <div class="span-5 prepend-top prepend-1 append-1">
        <a href="<?= HTW.'freelancer-profile/'.$candidate->_html->user_name ?>" class="action large" title="View Entire Profile">View Entire Profile</a>
      </div>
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
      <? if ( ! $candidate->isInvited($job) or $candidate->isWithdrawn() ): ?>
        <div class="span-16 last header-lg">Cover Letter:</div>
        <div class="span-16 last header-sm"><?= nl2br($candidate->_html->cover_letter) ?></div>
        <? if( !isNull($candidate->file) ): ?>
          <div class="span-16 last header-sm">
            <a href="<?= get_link($this->config->item('container_bucket'),candidate::$_FILE_BUCKET.'/'.$candidate->file) ?>" title="file">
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
            <div class="span-6 header-xlg"><?= $candidate->delivery() ?></div>
            <? if($job->isFixed()): ?>
              <div class="span-4 header-xlg"><?= $candidate->bid('short') ?></div>
              <div class="span-4 big-text header-xlg"><?= $candidate->upfrontPayment() ?></div>
            <? else: ?>
              <div class="span-8 header-xlg"><?= $candidate->bid('short') ?></div>
            <? endif ?>
          </div>
        </div>
      <? else: ?>
        <p>This candidate has not yet accepted your invitation.</p>
      <? endif ?>
      <? if ( !$candidate->isWithdrawn() ): ?>
        <? if ( $page == 'candidate' and ! $candidate->isInvited($job) ): ?>
        <div class="span-16 last prepend-top right" id="actions">
          <? if( !$candidate->isHired($job) and !$candidate->isPending() ): ?>
            <div class="span-3 prepend-6">
              <a href="#" title="Interview Candidate" class="interview action">Interview</a>
            </div>
            <div class="span-3">
              <a href="<?= HTW.'freelance/applications/hire/'.$job->id.'/'.$candidate->provider_id ?>" class="action" id="hire-link" title="Hire Candidate">Hire</a>
            </div>
          <? endif ?>
          <? if( !$candidate->isHired($job) and !$candidate->isRejected($job) ): ?>
            <div class="span-3">
              <a href="<?= HTW.'freelance/applications/reject/'.$job->id.'/'.$candidate->provider_id ?>" title="Decline Application" class="action reject">Reject</a>
              <?= form_hidden('candidate_name',$candidate->displayName()) ?>
              <?= form_hidden('candidate_id',$candidate->id) ?>
            </div>
          <? endif ?>
        </div>
        <? elseif ( $page == 'hire' ): ?>
        <div class="container">
          <? $this->load->view('freelance/applications/form-hire'); ?>
        </div>
        <? endif ?>
      <? endif ?>
    </div>
    <div id="interview-box">
      <? $this->load->view('freelance/jobs/interview-thread.php') ?>
    </div>
  </div>
</div>
