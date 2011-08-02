<? $this->load->view('freelance/jobs/summary-header') ?>
<div id="content" class="container">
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
        <div class="span-6 last header-lg">
          <? if ($this->auth_user->owns($job)): ?>
            <strong><a href="<?= site_url('freelance/jobs/view/'.$job->id.'/applied/#applicants',true) ?>" class="action">View Applicants ( <?= $job->numberOfCandidates('applied') ?> )</a></strong>
          <? else: ?>
            <strong> Applicants: <?= $job->numberOfCandidates() ?></strong>
          <? endif ?>
        </div>
        <? // POSTING OWNER ONLY ?>
        
        <? if ($job->isClosed() and !$this->auth_user->owns($job)): ?>
          <div class="span-6 last prepend-top header-lg">This job is closed</div>
        
        <? elseif ($this->auth_user->owns($job)): ?>
          <? // JOB WAS FILLED ?>
          <? if ($job->isFilled()): ?>
            <div class="span-6 last prepend-top header-lg">This job has been filled</div>
            <? if( !$job->isClosed() ): ?>
              <div class="span-6 last prepend-top">
                <a href="<?= HTW.'contractors/browse-by-category/categories/'.$job->subcategory()->category()->id ?>" class="action large">Invite Contractors</a>
                <br /><a href="<?= HTW.'freelance/jobs/close/'.$job->id ?>" class="action large close">Close Job</a>
              </div>
            <? endif ?>
          <? // JOB WAS NOT FILLED ?>
          <? elseif ($job->status != job::$_STATUS['draft']): ?>
            <div class="span-6 last prepend-top">
              <a href="<?= HTW.'contractors/browse-by-category/categories/'.$job->subcategory()->category()->id ?>" class="action large">Invite Contractors</a>
            </div>
          <? endif ?>
        </div>
      </div>
        
        <? // CANDIDATES WERE MOVED HERE ONLY IF POSTING OWNER ?>
        <div class="span-24 listFilter prepend-top append-bottom" name="applicants">
        <a name="applicants" style="padding:0;">
          <div class="span-3">
            <a href="<?= site_url('freelance/jobs/view/'.$job->id.'/applied') . '#applicants' ?>" <?= ($filter == 'applied')? 'class="current"' : '' ?>>
              Applicants<? $cnt = $job->numberOfCandidates('applied'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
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
            <a href="<?= site_url('freelance/jobs/view/'.$job->id.'/pending') . '#applicants' ?>" <?= ($filter == 'pending')? 'class="current"' : '' ?>>
              Pending<? $cnt = $job->numberOfCandidates('pending'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
            </a>
          </div>
          <div class="span-3">
            <a href="<?= site_url('freelance/jobs/view/'.$job->id.'/hired') . '#applicants' ?>" <?= ($filter == 'hired')? 'class="current"' : '' ?>>
              Hired<? $cnt = $job->numberOfCandidates('hired'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
            </a>
          </div>
          <div class="span-3">
            <a href="<?= site_url('freelance/jobs/view/'.$job->id.'/archive') . '#applicants' ?>" <?= ($filter == 'archive')? 'class="current"' : '' ?>>
              Archived
              <?
                $cnt = $job->numberOfCandidates('archive'); if ($cnt>0) echo ' ('.$cnt.')';
              ?>
            </a>
          </div>
        </div>
        <div class="white-background span-22 last">
          <? if (empty( $candidates )): ?>
            <div class="box span-17 candidate append-bottom">
              <?= "There are currently no candidates in this section." ?>
            </div>
          <? endif; ?>
          <? foreach( $candidates as $candidate) : $candidate = $candidateObject->load($candidate) ?>
          <div class="box span-22 candidate">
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
                <?= form_label('Bid') ?>: <?= $candidate->bid('full',$this->auth_user) ?>
              </div>
              <div class="span-12 prepend-top last">
                <?= form_label('Cover Letter') ?>: <?= nl2br($candidate->_html->previewCoverLetter()) ?>
                <a href="<?= site_url('freelance/applications/view/'.$job->id.'/'.$candidate->id) ?>" title="view candidate">more</a>
              </div>
              </div>
            </div>
          <? endforeach ?>
        </div>
          
        <? // EVERYONE ELSE ?>
        <? else: ?>
          <? // USER WAS INVITED FOR THIS JOB ?>
          <? if ($candidate->isInvited($job)): ?>
            <div class="span-6 last prepend-top">
              <a href="<?= HTW.'freelance/applications/create/'.$job->id ?>" class="action large">Accept Invitation</a>
            </div>
            <div class="span-6 prepend-top">
              <a href="<?= HTW.'freelance/applications/withdraw/'.$job->id ?>" class="action large reject">Reject Invitation</a>
            </div>
          <? // USER APPLIED FOR THIS JOB ?>
          <? elseif ( $candidate->hasApplied($job) or $candidate->isInterviewing($job) ): ?>
            <div class="span-6 last prepend-top header-lg">You applied for this job</div>
            <div class="span-6 last prepend-top">
              <?= $candidate->status() ?>
            </div>
            <? if( !$candidate->isHired($job) && !$candidate->isRejected($job) ): ?>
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
      <? // OTHER USERS ?>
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
            <span class="green">Verified Payment method</span>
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
    <? // FREELANCER APPLICATION VIEW ?>
    <? if ( !$this->auth_user->owns($job) and ($candidate->hasApplied($job) or $candidate->isHired($job) or $candidate->isInterviewing($job)) and !$candidate->isInvited($job)): ?>
      <hr class="span-24 prepend-top" />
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
          <div class="span-4 header-lg"><strong>Your Bid:</strong></div>
          <div class="span-4 header-xlg append-bottom"><?= $candidate->bid('short',$this->auth_user) ?></div>
          <div class="span-4 header-lg"><strong>Upfront Payment:</strong></div>
          <div class="span-4 big-text header-xlg"><? if ($candidate->upfrontPayment($this->auth_user) != 0): ?><?= money($candidate->upfrontPayment($this->auth_user)) ?>&nbsp;(<?= $candidate->upfrontPayment($this->auth_user)/$candidate->bid*100 ?>%)<? endif ?></div>
        </div>
      </div>
      <? if ($candidate->hasApplied($job) or $candidate->isInterviewing($job)): ?>
        <? $this->load->view('freelance/jobs/interview-thread') ?>
        <? // UPDATE BID IF NOT PENDING OR HIRED ?>
          <? if (!$candidate->isPending($job) and !$candidate->isHired($job)): ?>
          <form id="bid-change" name="bid-change" action="<?= HTW.'freelance/applications/changeBidSubmit/'.$job->id ?>" method="post" enctype="multipart/form-data">
            <div class="span-23 note">
  
              <div id="bid-change-left" class="span-6">
                <p>Employer's Budget:</p>
                <div class="span-6 last append-bottom">
                  <div class="span-4 align-right header-lg">
                    Proposed Bid:
                  </div>
                  <div style="float:left">
                    <strong>$ &nbsp;</strong>
                  </div>
                  <div class="span-5 append-3 header-lg last">
                    <?= format_number($job->proposedBid(),2) ?>
                  </div>
                </div>
  
                <div class="span-6 last">
                  <div class="span-4 align-right">
                    <?= form_label('+ HiretheWorld fee (' . $job->feeRate() * 100 . '%)') ?>
                  </div>
                  <div class="span-3">
                    <?= money($job->proposedFee()) ?>
                  </div>
                </div>
                <div class="span-14 last">
                  <div class="span-5 prepend-1">
                    <hr />
                  </div>
                </div>
  
                <div class="span-6 last append-bottom">
                  <div class="span-4 align-right">
                    <?= form_label('Charged to employer') ?>
                  </div>
                  <div class="span-3">
                    <?= money($job->budget) ?>
                  </div>
                </div>
              </div>
  
              <div id="bid-change-right" class="span-14">
                <?= form_hidden('job_id',$job->id) ?>
                <?= form_hidden('provider_id',$candidate->id) ?>
                <?= form_hidden('upfront_payment','','class="forget"') ?>
                <?= form_hidden('htw-fee-percent',$assignment->feeRate()) ?>
                <p>If the employer and you have proposed new terms, please change it here:</p>
  
                <div class="span-14 last append-bottom">
                  <div class="span-4 align-right header-lg">
                    <?= form_label('Your Bid','bid') ?>
                  </div>
                  <div style="float:left">
                    <strong>$ &nbsp;</strong>
                  </div>
                  <div class="span-5 append-3 last">
                    <?= form_input('bid',$candidate->bid('number',$this->auth_user),'class="span-3 required number"') ?>
                  </div>
                </div>
  
                <div class="span-14 last">
                  <div class="span-4 align-right">
                    <?= form_label('+ HiretheWorld fee (' . $job->feeRate() * 100 . '%)') ?>
                  </div>
                  <div class="span-3" id="htw-fee">
                    <?= money(0) ?>
                  </div>
                </div>
                <div class="span-14 last">
                  <div class="span-7 prepend-1">
                    <hr />
                  </div>
                </div>
  
                <div class="span-14 last append-bottom">
                  <div class="span-4 align-right">
                    <?= form_label('Charged to employer') ?>
                  </div>
                  <div class="span-3" id="total-charge">
                    <?= money(0) ?>
                  </div>
                </div>
  
                <div class="span-14 last append-bottom prepend-top">
                  <div class="span-4 align-right header-lg">
                    <?= form_label('Upfront Payment','upfront_payment') ?>
                    <br/>
                    <span class="hint">(optional)</span>
                  </div>
                  <div class="span-6 last">
                    <?= form_input('upfront_percent',$candidate->bid('number',$this->auth_user) == 0 ? 0 : $candidate->upfrontPayment($this->auth_user) / $candidate->bid * 100,'class="span-3 digits"') ?><strong>%</strong>
                    <br />
                    <span class="hint left">You can limit your risk by requiring an upfront payment. <!--a href="#" title="help text here">What is an upfront payment</a></span-->
                  </div>
                  <div class="span-3" id="upfront-amount">
                    <?= money(0) ?>
                  </div>
                </div>
  
                <div class="span-14 last append-bottom">
                  <div class="span-4 align-right header-sm">
                    <?= form_label('Estimated Delivery','delivery') ?>
                  </div>
                  <div class="span-10 last">
                    <?= form_dropdown('delivery',$deliveries,$candidate->delivery,'class="span-7 last required"') ?>
                  </div>
                </div>
  
                <div class="span-10 prepend-4 last append-bottom">
                  <a class="btn-submit action large" href="#">Update My Bid</a>
                </div>
              </div>
  
            </div>
          </form>
        <? endif ?>
      <? endif ?>
    <? endif ?>
  </div>
</div>
