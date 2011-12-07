<div id="workroom" class="container prepend-top">
  <div class="span-24">
    <? $this->load->view('freelance/assignments/header'); ?>
  </div>

  <div class="span-5">
    <? $this->load->view('freelance/assignments/sidebar'); ?>
  </div>

  <div class="span-14">
    <div class="white-background span-24 last prepend-top">
      <? // Determining the user you are in contract with ?>
      <? if( $this->auth_user->owns($assignment->job()) ):
        $contractor = $assignment->provider();
      else:
        $contractor = $assignment->job()->owner();
      endif ?>
      <? // FREELANCER HAS FINAL PAYMENT WITHHELD FOR FEEDBACK ?>
      <? if( !$this->auth_user->owns($assignment->job()) and $assignment->finalPaymentIsWithheld() ): ?>
        <div class="span-24 hired-notice append-bottom" id="feedback-notice">
          <div class="span-24 header-lg">
            The final payment of <?= money($assignment->withheldPayment()); ?> will be transferred to your account after giving the employer feedback.
          </div>
        </div>
      <? endif ?>
      <? // LEFT SECTION ?>
      <div class="span-8 container">
        <div class="span-3 last">
          <a href="<?= site_url('profile/'.$contractor->_uri->user_name.'/') ?>" class="font-blue">
          <img class="center profile_avatar" src="<?= $contractor->avatar() ?>" alt="<?= $contractor->_html->displayName() ?>" />
          </a>
          <? $badge = $contractor->htwApproved() ?>
          <? if ($badge): ?>
            <img src="<?= $badge->url(); ?>" class="approval_badge" id="assignment"/>
            <span class="approval_badge_tooltip" id="assignment"><?= $badge->description ?></span>
          <? endif ?>
        </div>
        <div class="span-5 last">
          <div class="span-5 last profileName">
            <?= $contractor->_html->displayName(true) ?>
          </div>
          <div class="span-5 profileLocation last prepend-top">
            <img src="<?= site_url('application/images/flags/'.$contractor->address()->country()->_uri->flag()) ?>" alt="flag of <?= $contractor->address()->country()->_html->name ?>" title="<?= $contractor->address()->country()->_html->name ?>" />
            <span class="header-lg">
              <?= $contractor->address()->country()->_html->name ?>
            </span>
          </div>
          <div class="span-5 last prepend-top">
            <!--
              If the current user is the job owner, then display a link to the freelancer profile.
              Otherwise, display a link to the employer's profile.
             -->
            <? if( $this->auth_user->owns( $assignment->job() ) ): ?>
              <a href="<?= site_url('freelancer-profile/'.$contractor->_uri->user_name) ?>" class="action" id="viewProfile" title="View Entire Profile">View Entire Profile</a>
            <? else: ?>
              <a href="<?= site_url('employer-profile/'.$contractor->_uri->user_name) ?>" class="action" id="viewProfile" title="View Entire Profile">View Entire Profile</a>
            <? endif ?>
          </div>
        </div>
      </div>
      <? // RIGHT SECTION ?>
      <div class="span-16 last">
        <? // CONTRACT TERMS ?>
        <div class="span-15 last note">
          <div class="span-15">
            <div class="span-4 header-xlg"><strong>Contract Terms</strong></div>
            <div class="span-7" id="original-posting"><a href="<?= site_url('freelance/jobs/'.$job->id) ?>">(view original job posting and application)</a></div>
            <? if( $assignment->isActive() and $this->auth_user->owns($job) ): ?>
            <div class="span-4 align-right last">
              <a href="<?= site_url('freelance/assignments/ending/'.$assignment->id) ?>" class="action small" title="End Contract">End Contract</a>
            </div>
            <? elseif( $assignment->isEnded() and $this->auth_user->isHired($job) and !$this->auth_user->rated($assignment, 'user')): ?>
            <div class="span-4 align-right last">
              <a href="<?= site_url('freelance/assignments/feedback/'.$assignment->id) ?>" class="action small" title="Give Feedback">Give Feedback</a>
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
            <? if($assignment->job()->isFixed()): ?>
              <div class="span-4 header-lg"><strong>Budget:</strong></div>
              <div class="span-4 header-lg"><strong>Upfront Payment:</strong></div>
            <? else: ?>
              <div class="span-8 header-lg"><strong>Budget:</strong></div>
            <? endif ?>
          </div>
          <div class="span-15 append-bottom">
            <div class="span-6 header-xlg"><?= $application->delivery() ?></div>
            <? if($assignment->job()->isFixed()): ?>
              <div class="span-4 header-xlg"><?= $application->bid('short') ?></div>
              <div class="span-4 big-text header-xlg"><?= $application->upfrontPayment() ?></div>
            <? else: ?>
              <div class="span-8 header-xlg"><?= $application->bid('short') ?></div>
            <? endif ?>
          </div>
          <? if( $application->provider_id == $this->auth_user->id ): ?>
          <hr />
          <div class="span-15">
            <div class="span-6 header-lg"><strong>HiretheWorld fee (<?= $assignment->feeRate() * 100 ?>%):</strong></div>
            <div class="span-4 header-lg"><?= money(-$application->terms()->bid * $assignment->feeRate()) ?></div>
            <? if($assignment->job()->isFixed()): ?>
              <div class="span-4 header-lg"><?= money(-$application->terms()->upfront_payment * $assignment->feeRate()) ?></div>
            <? endif ?>
          </div>
          <div class="span-15">
            <div class="span-6 header-lg"><strong>Paid to you:</strong></div>
            <div class="span-4 header-lg"><?= money($application->terms()->bid * ( 1 - $assignment->feeRate() )) ?></div>
            <? if($assignment->job()->isFixed()): ?>
              <div class="span-4 header-lg"><?= money($application->terms()->upfront_payment * ( 1 - $assignment->feeRate() )) ?></div>
            <? endif ?>
          </div>
          <? endif ?>
        </div>
        <? // PAYMENTS BOX ?>
        <div class="span-15 box prepend-top">
          <div class="span-10 header-xlg"><strong>Payment Log</strong></div>
          <? if( $application->is('pending') ): ?>
            <div class="span-12 header-lg"><? echo $assignment->provider()->_html->displayName().' has not accepted your job offer yet.' ?></div>
          <? elseif( $application->is('withdrawn') ): ?>
            <div class="span-12 header-lg"><? echo $assignment->provider()->_html->displayName().' has withdrawn from this assignment.' ?></div>
          <? elseif( $application->is('hired') ): ?>
            <? if( $this->auth_user->owns($job) and !$assignment->isEnded() ): ?>
            <div class="span-5 align-right last">
              <a href="<?= site_url('freelance/assignments/makePayment/'.$assignment->id) ?>" class="action small" id="pay-link" title="Make Payment">Make one time payment</a>
            </div>
            <? endif ?>
          <? endif ?>
          <div id="pay-outerbox" class="span-15"></div> <? // THE PAYMENT FORM ?>
          <table class="span-15" id="payment_log_table"> <? // PAYMENT LOG TABLE ?>
            <thead>
              <tr>
                <th class="span-5 header-1g">Transaction</th>
                <th class="span-4 header-1g">Date</th>
                <th colspan=2 class="span-5 header-1g">
                  Amount <? if (!$this->auth_user->owns($assignment)): ?> Paid to You <? endif ?>
                </th>
              </tr>
            </thead>
            <tbody>
            <? foreach( $assignment->payments() as $payment ): $payment = $paymentObject->load($payment); ?>
              <tr>
                <td><?= $payment->getSubtype() ?></td>
                <td><?= date_format(new DateTime($payment->date), 'Y-m-d, h:i A') ?></td>
                <td colspan=2>
                  <? if ($this->auth_user->owns($assignment)) echo money($payment->amount);
                    else echo money($payment->amount * ( 1 - $assignment->feeRate() )); ?>
                </td>
              </tr>
            <? endforeach ?>
            </tbody>
            <thead>
              <tr>
                <th class="hidden-cell">&nbsp;</th>
                <th class="hidden-cell">&nbsp;</th>
                <th class="span-3 header-lg">Total</th>
                <? if($assignment->job()->isFixed()): ?>
                  <th class="header-lg">Remaining</th>
                <? endif ?>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="hidden-cell">&nbsp;</td>
                <td class="hidden-cell">&nbsp;</td>
                <td>
                <? if( $application->provider_id == $this->auth_user->id ): ?>
                  <?= money($assignment->receivedToDate()) ?>
                <? else: ?>
                  <?= money($assignment->paidToDate()) ?>
                <? endif ?>
                </td>
                <? if($assignment->job()->isFixed()): ?>
                  <td>
                  <? if( $application->provider_id == $this->auth_user->id ): ?>
                    <?= money($application->terms()->bid * (1-$assignment->feeRate()) - $assignment->receivedToDate()) ?>
                  <? else: ?>
                    <?= money($application->terms()->bid - $assignment->paidToDate()) ?>
                  <? endif ?>
                  </td>
                <? endif ?>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <? if( $assignment->isEnded() ): ?>
      <div id="feedback-box">
        <? if( $assignment->client()->rated($assignment) and $assignment->provider()->rated($assignment) ): ?>
          <div class="portalBlock span-24 prepend-top" id="feedback">
            <div class="portalHeader span-24">
              <h3>Contractor Feedback for Employer</h3>
            </div>
            <div class="span-8 prepend-1 prepend-top append-bottom">
              <? foreach ($client_ratings as $cur): ?>
              <div class="span-7">
                <div class="span-3"><?= _htmltransform($cur->name) ?></div>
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
          <? if( ( $assignment->client()->rated($assignment) and $assignment->provider()->rated($assignment) ) or $this->auth_user->owns($assignment) ): ?>
          <div class="portalBlock span-24 prepend-top" id="feedback">
            <div class="portalHeader span-24">
              <h3>Employer Feedback for Contractor</h3>
            </div>
            <div class="span-8 prepend-1 prepend-top append-bottom">
              <? foreach ($provider_ratings as $cur): ?>
              <div class="span-7">
                <div class="span-3"><?= _htmltransform($cur->name) ?></div>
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
        <? //$this->load->view('freelance/jobs/interview-thread.php') ?>
        <? // Put old-style interview thread here for now. Will change when we decide what to do in P2H3 ?>
        <? if ( $this->auth_user->owns($job) or $application->is('hired') or $application->is('pending') or count($comments) > 0 ): ?>
        <? // don't show the line if there's nothing under it ?>
        <div class="span-24 prepend-top append-bottom" id="interview-thread"><hr /></div>
        <? endif ?>
        <?
          if( $this->auth_user->owns($job) )
            $respondent = $application->provider();
          else
            $respondent = $application->job()->owner();
        ?>
        <div class="span-24 append-bottom">
          <? if( count($comments) > 0 ): ?>
            <h2 class="align-left">Conversation between you and <?= $respondent->_html->displayName() ?></h2>
          <? else : ?>
            <h2 class="align-left">Send message to <?= $respondent->_html->displayName() ?></h2>
          <? endif ?>
        </div>
        <div class="span-24 last">
          <? foreach($comments as $comment):
            $file = $comment->file;
            $comment = $commentObject->load($comment);
            $comment->file = $file; ?>
            <div class="comment">
              <div class="sender span-3 clickable append-bottom <?= $comment->author()->_html->user_name == $this->auth_user->_html->user_name ? 'black':'' ?> ">
                <?= $comment->author()->_html->displayName() ?>
              </div>
              <div class="span-14 excerpt clickable">
                <?= strip_tags(excerpt($comment->_html->body,100)) ?>...
              </div>
              <div class="filler span-14 clickable">&nbsp;</div>
              <div class="text-right expand span-5 last date">
                <?= format($comment->date) ?>
              </div>
              <div class="span-24 append-bottom last full-comment">
                <div class="span-24 last">
                  <?= nl2br($comment->_html->body) ?>
                </div>
              </div>
              <? if( $comment->file()->exists() ): ?>
              <div class="span-24 last">
                <a href="<?= $comment->file()->link() ?>" title="file"><?= $comment->file()->name ?></a>
              </div>
              <? endif ?>
              <div class="span-24 last">
                <hr />
              </div>
            </div>
          <? endforeach ?>
        </div>

        <div class="span-24 last">
          <form id="message-form" action="<?= site_url('freelance/applications/contractCommentSubmit/'.$assignment->id) ?>" method="post" enctype="multipart/form-data">
            <div class="span-24 last">
              <?= form_textarea('body', set_value('body'), 'class="span-24 bg-dark-grey required"') ?>
            </div>
            <div class="span-4 font-dark">
              <?= form_label('Attachment', 'attachment') ?>
            </div>
            <div class="span-17 last">
              <?= form_upload('attachment') ?>
            <br /><br />&nbsp;Files may not be over the size of 4 MB
            </div>
            <?= form_hidden('job_id', $job->id) ?>
            <?= form_hidden('application_id', $application->id) ?>
            <div class="span-24 align-right last">
              <a class="btn-send action" href="#" >Send</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
