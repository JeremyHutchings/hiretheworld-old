<div id="project-header">
  <div id="header-yellow">
    <div class="container">
      <h1><?= $page_title ?></h1>
    </div>
  </div>
</div>
<div id="content" class="container">
  <div class="white-background span-24 last prepend-top">
    <? // FREELANCER HAS FINAL PAYMENT WITHHELD FOR FEEDBACK ?>
    <? if ( !$this->auth_user->owns($assignment->job()) and $assignment->finalPaymentIsWithheld()): ?>
      <div class="span-24 hired-notice append-bottom" id="feedback-notice">
        <div class="span-24 header-lg">
          The final payment of <?= money($assignment->withheldPayment()); ?> will be transferred to your account after giving the employer feedback.
        </div>
      </div>
    <? endif ?>
    <? // LEFT SECTION ?>
    <div class="span-8 container">
      <div class="span-3 last">
        <? if( $this->auth_user->owns($assignment->job()) ): ?>
          <img class="center" src="<?= $assignment->provider()->avatar() ?>" alt="<?= $assignment->provider()->displayName() ?>" />
        <? else: ?>
          <img class="center" src="<?= $assignment->job()->owner()->avatar() ?>" alt="<?= $assignment->job()->owner()->displayName() ?>" />
        <? endif ?>
      </div>
      <div class="span-5 last">
        <div class="span-5 last profileName">
          <? if( $this->auth_user->owns($assignment->job()) ): ?>
            <?= $assignment->provider()->displayName(true) ?>
          <? else: ?>
            <?= $assignment->job()->owner()->displayName(true) ?>
          <? endif ?>
        </div>
        <div class="span-5 profileLocation last prepend-top">
          <? if( $this->auth_user->owns($assignment->job()) ): ?>
            <img src="<?= HTW.'system/application/images/flags/'.$assignment->provider()->address()->country()->flag() ?>" alt="flag of <?= $assignment->provider()->address()->country()->name ?>" title="<?= $this->auth_user->address()->country()->name ?>" />
            <span class="header-lg">
              <?= $assignment->provider()->address()->country()->name ?>
            </span>
          <? else: ?>
            <img src="<?= HTW.'system/application/images/flags/'.$assignment->job()->owner()->address()->country()->flag() ?>" alt="flag of <?= $assignment->job()->owner()->address()->country()->name ?>" title="<?= $this->auth_user->address()->country()->name ?>" />
            <span class="header-lg">
              <?= $assignment->job()->owner()->address()->country()->name ?>
            </span>
          <? endif ?>
        </div>
        <div class="span-5 last prepend-top">
          <? if( $this->auth_user->owns($assignment->job()) ): ?>
            <a href="<?= HTW.'freelancer-profile/'.$assignment->provider()->user_name ?>" class="action" id="viewProfile" title="View Entire Profile">View Entire Profile</a>
          <? else: ?>
            <a href="<?= HTW.'employer-profile/'.$assignment->job()->owner()->user_name ?>" class="action" id="viewProfile" title="View Entire Profile">View Entire Profile</a>
          <? endif ?>
        </div>
      </div>
    </div>
    <? // RIGHT SECTION ?>
    <div class="span-16 last">
      <div class="span-15 last note">
        <div class="span-15">
          <div class="span-4 header-xlg"><strong>Contract Terms</strong></div>
          <div class="span-7" id="original-posting"><a href="<?= HTW.'freelance/jobs/'.$job->id ?>">(view original job posting and application)</a></div>
          <? if( $assignment->isActive() and $this->auth_user->owns($job) ): ?>
          <div class="span-4 align-right last">
            <a href="<?= HTW.'freelance/assignments/ending/'.$assignment->id ?>" class="action" title="End Contract">End Contract</a>
          </div>
          <? elseif( $assignment->isEnded() and $this->auth_user->isHired($job) and !$this->auth_user->rated($assignment, 'user')): ?>
          <div class="span-4 align-right last">
            <a href="<?= HTW.'freelance/assignments/feedback/'.$assignment->id ?>" class="action" title="Give Feedback">Give Feedback</a>
          </div>
          <? endif ?>
        </div>
        <hr />
        <div class="span-15">
          <div class="span-15 header-sm"><strong>
            <? if ( $assignment->isActive() ): ?>Active since <?= dateShort($assignment->start_date) ?>
            <? elseif ($assignment->isEnded() ): ?><span class="red">Ended on <?= dateShort($assignment->end_date) ?></span><? endif ?>
          </strong></div>
        </div>
        <div class="span-15 prepend-top">
          <div class="span-6 header-lg"><strong>Estimated Delivery:</strong></div>
          <div class="span-4 header-lg"><strong>Rate:</strong></div>
          <div class="span-4 header-lg"><strong>Upfront Payment:</strong></div>
        </div>
        <div class="span-15 append-bottom">
          <div class="span-6 header-xlg"><?= $candidate->delivery() ?></div>
          <div class="span-4 header-xlg"><?= $assignment->terms($this->auth_user,'money') ?></div>
          <div class="span-4 big-text header-xlg"><? if ($candidate->upfrontPayment($this->auth_user) != 0): ?><?= money($candidate->upfrontPayment($this->auth_user)) ?>&nbsp;(<?= format_number($candidate->upfrontPayment($this->auth_user)/$candidate->bid('number',$this->auth_user)*100,0) ?>%)<? endif ?></div>
        </div>
      </div>
      <div class="span-15 box prepend-top">
        <div class="span-15 last">
          <div class="span-11 header-xlg"><strong>Payments</strong></div>
          <? if ($candidate->status == candidate::$_APP_STATUS['pending']): ?>
            <div class="span-12 header-lg"><? echo $assignment->provider()->displayName().' has not accepted your job offer yet.' ?></div>
          <? elseif ($candidate->status == candidate::$_APP_STATUS['withdrawn']): ?>
            <div class="span-12 header-lg"><? echo $assignment->provider()->displayName().' has withdrawn from this assignment.' ?></div>
          <? elseif ($candidate->status == candidate::$_APP_STATUS['hired']): ?>
            <? if ( $this->auth_user->owns($job) and !$assignment->isEnded() ): ?>
            <div class="span-4 align-right last">
              <a href="<?= HTW.'freelance/assignments/makePayment/'.$assignment->id?>" class="action" id="pay-link" title="Make Payment">Make Payment</a>
            </div>
            <? endif ?>
          <? endif ?>
          <hr />
          <div id="pay-outerbox" class="span-15"></div>
          <div class="span-15">
            <div class="span-5 header-1g"><strong>Agreed Amount:</strong></div>
            <div class="span-5 header-1g"><strong>Paid to Date:</strong></div>
            <div class="span-4 header-1g"><strong>Remaining:</strong></div>
          </div>
          <div class="span-15 append-bottom">
            <div class="span-5"><?= $assignment->terms($this->auth_user,'money') ?></div>
            <div class="span-5"><?= money($assignment->paidToDate($this->auth_user)) ?></div>
            <div class="span-4"><?= money($assignment->terms($this->auth_user, 'number') - $assignment->paidToDate($this->auth_user)) ?></div>
          </div>
        </div>
      </div>
    </div>
    
    <? if( $assignment->isEnded() and $assignment->reason_id != 4 ): // 4 stands for assignments ended when freelancers withdraw / reject the job ?>
    <div id="feedback-box">
      <? if( $assignment->client()->rated($assignment) ): ?>
      
      <div class="portalBlock span-24 prepend-top" id="feedback">
        <div class="portalHeader span-24">
          <h3>Freelancer Feedback for Employer</h3>
        </div>
        <div class="span-8 prepend-1 prepend-top append-bottom">
          <? foreach ($client_ratings as $cur): ?>
          <div class="span-7">
            <div class="span-3"><?= $cur->name ?></div>
            <div class="span-3 align-right"><?= starRating($cur->value) ?></div>
          </div>
          <? endforeach ?>
        </div>
        <div class="span-13 prepend-top last">
          <div class="span-13 header-lg">Comments:</div>
          <div class="span-13 append-bottom last">
            <?= nl2br($client_comments) ?>
          </div>
        </div>
      </div>
      
      <? endif ?>
      
      <? if( $assignment->provider()->rated($assignment) ): ?>
      
      <div class="portalBlock span-24 prepend-top" id="feedback">
        <div class="portalHeader span-24">
          <h3>Employer Feedback for Freelancer</h3>
        </div>
        <div class="span-8 prepend-1 prepend-top append-bottom">
          <? foreach ($provider_ratings as $cur): ?>
          <div class="span-7">
            <div class="span-3"><?= $cur->name ?></div>
            <div class="span-3 align-right"><?= starRating($cur->value) ?></div>
          </div>
          <? endforeach ?>
        </div>
        <div class="span-13 prepend-top last">
          <div class="span-13 header-lg">Comments:</div>
          <div class="span-13 append-bottom last">
            <?= nl2br($provider_comments) ?>
          </div>
        </div>
      </div>
      
      <? endif ?>
    </div>
    <? endif ?>

    <div id="interview-box">
      <? $this->load->view('freelance/jobs/interview-thread.php') ?>
    </div>
  </div>
</div>
