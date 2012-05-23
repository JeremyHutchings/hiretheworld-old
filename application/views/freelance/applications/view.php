<div id="content" class="container application">
  <? $this->load->view('jobs/header') ?>

  <?
    $employer = $job->owner();
    $freelancer_terms = $application->terms(0,'freelancer');
    $employer_terms = $application->terms(0,'employer');
    $hired = ($application->is('hired') or $application->is('completed') or $application->is('finalized'));
    $withdrawn = $application->is('withdrawn') || $application->is('invitation_declined');
    $rejected = $application->is('rejected');

    if ( isset($employer_terms) && strtotime($freelancer_terms->date) < strtotime($employer_terms->date) )
    {
      $latest_terms = $employer_terms;
      $prev_terms = $freelancer_terms;
    }
    else
    {
      $latest_terms = $freelancer_terms;
      $prev_terms = $employer_terms;
    }

    $now = new DateTime(date('Y-m-d H:i:s'));
    $expiry = new DateTime($latest_terms->expiry_date);
    $time_diff = $expiry->diff($now);
    $expired = $latest_terms->isExpired();

    $changed = array();
    $no_change = true;
    foreach( contract_terms::$_TERMS_FIELDS as $field )
    {
      if( $prev_terms->$field !== null && $latest_terms->$field !== $prev_terms->$field )
      {
        $changed[$field] = true;

        // Don't count user id
        if($field != 'user_id')
          $no_change = false;
      }
      else
      {
        $changed[$field] = false;
      }
    }

    if( $latest_terms->user_id == $this->auth_user->id )
    {
      $changed_by = 'my-change';
      $changed_text = '<div class="changed-by">Your change</div>';
    }
    else
    {
      $changed_by = 'their-change';
      $changed_text = '<div class="changed-by">Their change</div>';
    }
  ?>
  <div class = "span-24 application-form" >
    <div class = "span-24 last contract-header">
       <div class = "span-24 last top">
        <div class="span-1 align-center" id = "avatar-container">
          <a href="<?= site_url('profile/').$employer->_uri->user_name ?>" class="font-blue">
            <img src="<?= $employer->avatar(68) ?>" class="avatar"  alt ="&nbsp"/>
          </a>
        </div>
        <div class="span-12 last contract-employer">
          Employer: <br />
          <h2><?= $employer->_html->displayName(false) ?></h2>
        </div>
        <div class="span-12 last">
          <div class="span-1 last">
            <? $country = $employer->address()->country(); ?>
            <img src="<?= site_url('application/images/flags/' . $country->_uri->flag()) ?>" alt="flag of <?= $country->_html->name ?>" title="<?= $country->_html->name ?>" />
          </div>
          <div class="left"><?= $country->_html->name ?></div>
          <div class="divider"></div>
        </div>

        <div class="offer-status">
          <? if( $withdrawn ) : ?>
            <div class="header-term-side">application withdrawn</div>
          <? elseif( $rejected ) : ?>
            <div class="header-term-side">offer declined</div>
          <? elseif( $hired ) : ?>
            <div class="header-term-side">
              Hired<br />
              <a class="small" href="<?= site_url('freelance/assignments/view/' . $application->assignment()->id) ?>" alt="Workroom">Go to your Workroom</a>
            </div>
          <? elseif( !$hired ) : ?>
              <? /*
              <div class="current-status">
                <? if( !$expired ) : ?>
                  <div class="offer-title">contract will start right away if accepted within</div>
                  <div class="offer-expiry">
                    <? if( $time_diff->days > 0) : ?>
                      <?= $time_diff->format('%a days') ?>
                    <? elseif( $time_diff->h > 0 ) : ?>
                      <?= $time_diff->format('%h hours') ?>
                    <? elseif( $time_diff->i > 0 ) : ?>
                      <?= $time_diff->format('%i minutes') ?>
                    <? endif ?>
                  </div>
                <? endif ?>
              </div>
              */
              ?>
          <? endif ?>

          <? // EMPTY DIV TO LOAD HEADER FOR AN OLDER CONTRACT TERM REVISION // ?>
          <div class="older-status"></div>
        </div>
      </div>
    </div>

    <div class = "left-col">
      <?
        $message = ($application->allowMessage($this->auth_user) && !$hired);
        $bidChange = $application->allowBidChange();
        $interview_height = '';
        if ($hired) $interview_height = 'full';
        elseif( $withdrawn or $rejected ) $interview_height = 'tall';
        elseif( $bidChange and !$message ) $interview_height = 'tall';
        else
        {
          if( $message ) $interview_height .= ' message';
          if( $bidChange )
          {
            if ($job->isFixed()) $interview_height .= ' bid fixed';
            else $interview_height .= ' bid';
          }
        }
      ?>
      <div class="span-12 last interview <?= $interview_height ?>">
        <div class="interview-thread">
        <?
          $comments = $this->comment->application( $application );

          if (count($comments) != 0)
          {
            $this->load->view('chat/comment-thread');
          }

          if (!$message)
          {
            if ($this->auth_user->id == $application->provider_id)
            {
              echo '<b>If the Employer decides to initiate contact, their message will show here.</b>';
            }
            elseif ($this->auth_user->isAdministrator())
            {
              echo '<b>The freelancer\'s application status has been changed, and they cannot currently send messages</b>';
            }
            elseif (!$application->is(array('hired', 'completed', 'finalized')))
            {
              if ($this->auth_user->id == $application->provider_id)
              {
                echo '<b>You have not sent any messages. Enter your message below to initiate a conversation.</b>';
              }
              elseif ($this->auth_user->isAdministrator())
              {
                echo '<b>There has been no messages sent</b>';
              }
            }
          }
        ?>

        <? if( $application->is(array('hired', 'completed', 'finalized')) ): ?>
          <? if( $this->auth_user->id == $application->provider_id ): ?>
            <b>You can continue to send messages in the <a href = "<?= site_url('freelance/assignments/discussion/'.$application->assignment()->id.'/') ?>">workroom</a></b>
          <? elseif ($this->auth_user->isAdministrator()): ?>
            <b><a href = "<?= site_url('freelance/assignments/discussion/'.$application->assignment()->id.'/') ?>">View workroom</a></b>
          <? endif ?>
        <? endif ?>
        </div>

        <div id="ajax-loader-local" class="noprint hidden">
          <img src="<?= site_url('application/images/ajax.gif?vers=1.0', true) ?>" alt="ajax-loader" />
        </div>
      </div>

      <? if( $message ): ?>
      <form id="message-box" name="message-box" action="<?= site_url('freelance/applications/interviewReply') ?>" method="post" enctype="multipart/form-data">
        <?= form_hidden('job_id', $job->id) ?>
        <?= form_hidden('application_id', $application->id) ?>
        <?= form_hidden('htw-fee-percent', $assignment->feeRateNow()) ?>
        <div class="bg-dark-grey message-box">
          <div class="span-12 last red bold <?= $message? '' : 'hidden'?>" id = "error-box">&nbsp</div>

            <? if ($message): ?>
              <div class = "span-10">
                <?= form_textarea('body', set_value('body'), 'class="send-message body"') ?>
              </div>
            <? endif ?>

            <div class="span-10 last fileinputs">
              <input name = "attachment" type="file" class="file <?= $message?'':'hidden'?>" />
              <? if ($message): ?>
              <div class="fakefile span-10 last">
                <span class = "freelancer-attachment icon-attachment span-3 last">
                  <span class = "bold">Attachment</span> <span class="hint">(Max 50MB)</span>
                </span>
                <span class = "span-1 last hidden" id = "delete-file-icon">
                  <img src = "/application/images/icon/list-item-delete.png">
                </span>
                <span class = "span-5 last" id = "upload-file-name"></span>
              </div>
              <? endif ?>
            </div>
            <div class = "span-2 last right"><a class="btn-submit multi-click action small" href="#" >Send</a></div>
          </div>
        </form>

      <? elseif( $withdrawn ): ?>
        <div class="span-12 bg-dark-grey message-box short align-center ">
          <h3 id = "red">Application <?= $application->lastActivity() ?></h3>
          <a href="<?= site_url('freelance/applications/create/'.$job->id) ?>" class="btn-reaply action small right">Re-apply</a>
        </div>
      <? elseif ($rejected): ?>
        <div class="span-12 bg-dark-grey message-box short align-center ">
          <h3 id = "red">Application <?= $application->lastActivity() ?></h3>
        </div>
      <? endif ?>
    </div>

    <div class = "right-col">
      <div class="current-version">
        <? $job_changed = ($changed['bid'] || $changed['job_type'] || $changed['workload']) ?>
        <div class="offer-row clearfix <?= $job_changed ? $changed_by : '' ?>">
          <div class="job-icon <?= $latest_terms->getTypeIcon() ?>"></div>
          <? if( $latest_terms->job_type == 'h' ) : ?>
            <div class="term">
              <div class="term-title">Rate:</div>
              <div class="term-value"><?= money($latest_terms->bid(), false) . '<span class="small">/hr</span>' ?></div>
            </div>
            <div class="term">
              <div class="term-title">Hours/week:</div>
              <div class="term-value"><?= contract_terms::$_WORK_LOADS[$latest_terms->workload] ?></div>
            </div>
            <? // TURNING THIS OFF UNTIL WEEKLY CAP IS IMPLEMENTED // ?>
            <? if( $latest_terms->project_timeline != 0 && false) : ?>
              <div class="term last">
                <div class="term-title">Preapproved hourly increments:</div>
                <div class="term-value"><?= $latest_terms->interval / 60000 ?></div>
              </div>
            <? endif ?>
          <? elseif ( $latest_terms->job_type == 'p' ) : ?>
            <? $increment = '/' . $latest_terms->getUnitName() ?>
            <div class="term">
              <div class="term-title">Rate:</div>
              <div class="term-value"><?= money($latest_terms->bid(), false) . '<span class="small">' .$increment . '</span>' ?></div>
            </div>
          <? else : ?>
            <div class="term">
              <div class="term-title">Budget:</div>
              <div class="term-value"><?= money($latest_terms->bid(), false) ?></div>
            </div>
          <? endif ?>
        </div>
        <div class="offer-row <?= $changed['upfront_payment'] ? $changed_by : '' ?> <?= $latest_terms->isHourly() ? 'hidden' : '' ?> clearfix">
          <div class="term-title">Escrow:</div>
          <div class="term-value"><?= $latest_terms->upfrontPayment() ?></div>
          <?= $changed['upfront_payment'] ? $changed_text : '' ?>
        </div>
        <div class="offer-row <?= $changed['estimated_end_date'] ? $changed_by : '' ?> clearfix">
          <div class="term-title">Deadline:</div>
          <? $deadline = empty($latest_terms->estimated_end_date) ? 'Not specified' :  date('M j, Y g:ia', strtotime($latest_terms->estimated_end_date)) ; ?>
          <div class="term-value"><?= $deadline ?></div>
          <?= $changed['estimated_end_date'] ? $changed_text : '' ?>
        </div>
        <? if( $latest_terms->isHourly() ) : ?>
          <? $timeline_changed = ($changed['project_timeline'] || $changed['interval']) ?>
          <div class="offer-row <?= $timeline_changed ? $changed_by : '' ?> clearfix">
            <div class="term-title">
              Project Timeline Settings:
              <? $text = contract_terms::$_TIMELINE_DESCRIPTIONS_FREELANCER[$latest_terms->project_timeline]." If you would like to know how autobilling works for freelancers, click <a href='https://hiretheworld.zendesk.com/entries/21439182-autobilling-for-freelancers'>here</a>." ?>
              <?= zenhelp(false, $text) ?>
            </div>
            <div class="term-value span-8"><?= contract_terms::$_TIMELINE_SETTINGS[$latest_terms->project_timeline] ?>
              <? if ($latest_terms->project_timeline != 0) : ?>
               every <?= milisecondsToString($latest_terms->interval, true)->string ?>
              <? endif ?>
            </div>
            <?= $timeline_changed ? $changed_text : '' ?>
          </div>
        <? endif ?>
      </div>
        <? // To load older versions of the contract ?>
        <div class="older-version hidden"></div>

        <div class="contract-actions">
          <ul class="action-list">
            <? $revisions = $application->getTermsRevisions(); ?>
            <? if( count($revisions) > 1 ) : ?>
              <li>
                <a class="contract-action view-older-btn" href="#">View Older Offers</a>
                <ul class="revision-list hidden">
                  <? $count = 0; foreach( $revisions as $revision ) : $count++;?>
                    <? // Since we are already showing the most current. skip the first revision ?>
                    <? if ( $count == 1 ) continue ?>

                    <? // Add to the revision list ?>
                    <li class="<?= $count == 2 ? 'first' : '' ?> <?= ($count == count($revisions) ? 'last' : '') ?>" >
                      <?= form_hidden('terms_id', $revision['id']) ?>
                      <a href="#" class="load-revision"><?= $revision['name']?> - <?= date('M d', strtotime($revision['date'])) ?></a>
                    </li>
                  <? endforeach ?>
                </ul>
              </li>
            <? endif ?>

            <? if( $latest_terms->user_id != $this->auth_user->id && !$hired ) : ?>
              <li><a class="contract-action counter-offer-btn"  href="<?= site_url('freelance/applications/negotiation/' . $application->id . '/1') ?>">Counter Offer</a></li>
            <? endif ?>
          </ul>
          <? if( !$hired ) : ?>
            <? if( $latest_terms->user_id != $this->auth_user->id ) : ?>
              <a class="action right accept-btn" href="<?= site_url('freelance/applications/negotiation/' . $application->id) ?>">Accept</a>
            <? else : ?>
              <? if( ( !$no_change || !$prev_terms->exists() ) &&  !$withdrawn && !$rejected  ) : ?>
                <a class="action right resend-btn" href="<?= site_url('freelance/applications/negotiation/' . $application->id . '/1') ?>">Modify Offer</a>
              <? elseif( !$withdrawn && !$rejected ) : ?>
                <span class="waiting right">Waiting for employer payment.</span>
              <? endif ?>
            <? endif ?>
          <? endif ?>
        </div>

      <? /*
      <div class = "span-12 last" id = "application-header">
        <div class = "span-12 last">
          <div class = "header-xsm span-5 last">Estimated End Date:</div>
          <div class = "header-xsm span-3 last">Bid:</div>
          <div class = "header-xsm span-3-5 last">Initial Escrow Deposit:</div>
          <?= zenhelp('escrow', 'This escrow deposit will be funded immediately upon being hired. <a href="http://hiretheworld.zendesk.com/entries/20957086-how-to-use-escrow-step-by-step-guide" target="_blank">More about escrow</a>.') ?>
        </div>

        <div class = "header span-5 last" id="view-delivery"><?= $application->delivery() ?></div>
        <? $increment = $job->isHourly() ? ' / hr' : ($job->isPerUnit() ? ' / '.(empty($job->unit_name) ? 'unit' : $job->unit_name) : '') ?>
        <div class = "header span-3 last" id="view-bid"><?= money($application->bid(), false).$increment ?></div>
        <div class = "header span-3-5 last" id="view-upfront-payment"><?= $application->upfrontPayment() ?></div>
        <div id="job-type" class="hidden"><?= $application->terms()->job_type ?></div>
        <?= form_hidden('initial_bid', $application->terms()->bid()) ?>
        <?= form_hidden('bid-increment', $increment); ?>
        <?= form_hidden('view-upfront-percent', $application->upfrontPaymentPercent()) ?>
        <?= form_hidden('view-bid', $application->terms()->bid()) ?>
        <?= form_hidden('view-upfront-payment', $application->terms()->upfront_payment) ?>
        <? if (false): ?>
          <div class = "warning span-11">
            <span class = "span-5 last">Note: this is after the employer's estimated end date.</span>
          </div>
          <div class="span-2 last right"><a class="btn-submit action multi-click small" href="#" >Send</a></div>
        </div>

      <? elseif( $bidChange ): ?>
      <div class="span-12 bg-dark-grey message-box short align-center ">
        <h3 id = "red"><?= $application->lastActivity() ?></h3>
        <a href="<?= site_url('freelance/applications/create/'.$job->id) ?>" class="btn-reaply action small right">Edit Application</a>
      </div>

      <a href = "#" id = "read-more" class="span-11 hidden">Read More</a>
      */ ?>
    </div>
  </div>
  <?= $this->load->view('jobs/discussion-board') ?>
</div>
