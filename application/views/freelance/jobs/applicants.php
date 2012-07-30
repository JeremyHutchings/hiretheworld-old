<div id="content" class="container applicants">
  <? $this->load->view('jobs/header') ?>

  <? if ( empty($candidates) && empty($invited_candidates) && empty($rejected_candidates) ): ?>
  <div class="box span-23 candidate append-bottom">
    There are currently no candidates in this section.
  </div>
  <? endif; ?>
  <? foreach( $candidates as $candidate ): ?>
  <?
    $application->load($candidate);
    $candidate = $application->provider();
    $dt_user = $dtUserObj->read($candidate->id);//for contests won
    $acceptable = ( !$application->is('hired') and !$application->is('invited') and !$application->is('archived') );
    $hired = ($application->is('hired') or $application->is('completed') or $application->is('finalized'));
    $pending = $application->is('pending');
    $freelancer_terms = $application->terms(0,'freelancer');
    $employer_terms = $application->terms(0,'employer');
    $htw_fee = contract_terms::feeRate();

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

    if( $latest_terms->user_id == $this->auth_user->id )
    {
      $changed_by = 'my-change';
      $change_text = '<div class="changed-by">Your change</div>';
    }
    else
    {
      $changed_by = 'their-change';
      $change_text = '<div class="changed-by">Their change</div>';
    }

    $now = new DateTime(dbtime());
    $expiry = new DateTime($latest_terms->expiry_date);
    $time_diff = $expiry->diff($now);
    $expired = $latest_terms->isExpired();

    // Fields that are allowed to be null as correct values
    $can_be_null = array('bid', 'estimated_end_date');

    // what has changed?
    $changed = array();
    $no_change = true;
    foreach( contract_terms::$_TERMS_FIELDS as $field )
    {
      if( ($prev_terms->$field !== null || in_array($field, $can_be_null)) && $latest_terms->$field !== $prev_terms->$field )
      {
        $changed[$field] = true;

        if($field != 'user_id')
          $no_change = false;
      }
      else
      {
        $changed[$field] = false;
      }
    }
  ?>

  <? // CANDIDATE ?>
  <div class="candidate">

    <? // CANDIDATE HEADER ?>
    <div class = "span-24 last candidate-header bg-dark-grey">
      <div class = "span-24 last top">
        <? // HEADER > AVATAR ?>
        <div class="span-1 align-center" id = "avatar-container">
          <a href="<?= profileLink($candidate) ?>" class="font-blue">
            <img src="<?= $candidate->avatar(40) ?>" class="avatar" id = "<?= $job->title . $application->id ?>" alt ="&nbsp"/>
          </a>
          <? $badge = $candidate->getBadge('htw-approved'); ?>
          <? if( $badge ): ?>
            <img src="<?= $badge->small_url(); ?>" class="badge">
            <div class="help-content hidden"><?= $badge->_html->description ?></div>
          <? endif ?>
        </div>

        <? // Name and title ?>
        <div class = "span-15 last header-xxlg">
          <a href="<?= profileLink($candidate) ?>" title="view candidate"><?= $candidate->_html->displayName(false) ?></a>
        </div>

        <? // Current application status ?>
        <? if( $acceptable and !$pending and !$hired ) : ?>
          <div class="offer-status hidden">
          <?
            /*
            <div class="current-status">
                <? if ( !$expired ) : ?>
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

            <? // EMPTY DIV TO LOAD HEADER FOR AN OLDER CONTRACT TERM REVISION // ?>
            <div class="older-status"></div>
          </div>
        <? else: ?>
        <div class = "span-7 right">
          <? if( $application->is('pending') ): ?>
            <span class="header-25">Pending</span>
            <div class = "span-13 last right">
              Your offer has been sent, please wait for <a href="<?= profileLink($candidate) ?>" title="view candidate"><?= $candidate->_html->displayName(false) ?></a> to respond
            </div>
          <? elseif( $hired ): ?>
            <span class="header-32">
              <?= ($application->is('hired')) ? 'Hired' : 'Work Completed' ?>
            </span>
            <div class = "span-8 last right">
              <a href = "<?= site_url('freelance/assignments/view/').$application->assignment()->id ?>" id="head">View Workroom </a>
              <span id = "divider"></span>
              <a href="#" class = "icon-expand-right" id="expand-collapse">Expand Full Application</a>
            </div>
          <? endif ?>
        </div>
        <? endif ?>

        <? // Country and accepted invitation indicator - if applicable ?>
        <div class = "span-10">
          <div class = "span-10 left-links">
            <a href = "<?= profileLink($candidate) ?>">View Profile</a>
              <? if( count($candidate->portfolio()) > 0 ): ?>
                <span id = "divider"></span>
                <a href = "<?= profileLink($candidate, '#portfolio') ?>">View Portfolio</a>
              <? endif ?>
            <? if( $application->invited ): ?>
            <span id = "divider"></span>
            <span class = "icon-invitation-applied">
              Invited Applicant
            </span>
          <? endif ?>
          </div>
        </div>
      </div>

      <hr />
      <div class = "span-24 prepend-small" id = "header-bottom">
        <div class="span-1 last">
          <? $country = $candidate->address()->country(); ?>
          <img src="<?= site_url('application/images/flags/'.$country->_uri->flag()) ?>" alt="flag of <?= $country->_html->name ?>" title="<?= $country->_html->name ?>" />
        </div>
        <div class="left"><?= $country->_html->name ?></div>
        <div id = "divider"></div>
        <div class = "feedback-inline left">
          Rating:
          <?= ($candidate->feedbackScore('pr')==0)?'None Provided':starRating($candidate->feedbackScore('pr'))?>
        </div>
        <div id = "divider"></div>
        <div class = "left">Earned: <?= money($candidate->totalEarned(), true) ?></div>
        <div id = "divider"></div>
        <div class = "left">Projects Completed: <?= $candidate->numberOfAssignments('completed') ?></div>
        <div id = "divider"></div>
        <div class = "left">Contests Won: <?= $dt_user->countTourneysWon() ?></div>
      </div>
<!--        <div class = "span-<?= ( $application->is('completed') or $application->is('finalized') ) ? '5' : '8' ?> last align-right" id = "rating-container">
          &nbsp;
            <div class = "bold span-5 last hidden" >Rate this applicant(optional):</div>
            <div id = "ratings" class = "span-5 last hidden">
              <? for ( $k = 1; $k <= 5; $k++ ): ?>
                <?= form_radio('', $k, '', 'class="star"') ?>
              <? endfor ?>
            </div>
          </div>
-->
    </div>

    <? // MAIN PART ?>
    <div class = "span-25 last <?= $hired ? 'hidden':'' ?>" id = "collapse">
      <div class="left-col span-12 last">
        <? // INTERVIEW  ?>
        <div class = "span-12 last interview <?= ($acceptable and !$hired) ? '':'tall'?>">
        <? $comments = $this->comment->application( $application ) ?>
        <div class="interview-thread">
          <?
            if( count($comments) != 0 )
            {
              $this->load->view('chat/comment-thread');
            }

            if( !$hired && !$application->allowMessage($application->provider()) )
            {
              if( $this->auth_user->owns($job) )
              {
                echo '<b>You have not sent any messages. Enter your message below to initiate a conversation.</b>';
              }
              elseif( $this->auth_user->isAdministrator() )
              {
                echo '<b>There has been no messages sent</b>';
              }
            }
          ?>

          <? if( $hired ): ?>
            <? if( $this->auth_user->owns($job) ): ?>
              <b>You can continue to send messages in the <a href = "<?= site_url('freelance/assignments/discussion/'.$application->assignment()->id.'/') ?>">workroom</a></b>
            <? elseif( $this->auth_user->isAdministrator() ): ?>
              <b><a href = "<?= site_url('freelance/assignments/discussion/'.$application->assignment()->id.'/') ?>">View workroom</a></b>
            <? endif ?>
          <? endif ?>
        </div>

          <div id="ajax-loader-local" class="noprint hidden">
            <img src="<?= site_url('application/images/ajax.gif?vers=1.0', true) ?>" alt="ajax-loader" />
          </div>
        </div>
        <? if( $acceptable and !$hired ): ?>
          <form id="message-box" name="message-box" action="<?= site_url('freelance/applications/interview') ?>" method="post" enctype="multipart/form-data">
            <?= form_hidden('job_id', $job->id) ?>
            <?= form_hidden('application_id', $application->id) ?>
            <div class="span-12 bg-dark-grey message-box">
              <div class = "span-12 red bold" id = "error-box">&nbsp</div>
              <div class = "span-10">
                <?= form_textarea('body', set_value('body'), 'class="body"') ?>
              </div>

              <div class="span-10 last fileinputs">
                <input name = "attachment" type="file" class="file" />
                <div class="fakefile span-10 last">
                  <span class = "client-attachment icon-attachment"><strong>Attachment</strong> <span class="hint">(Max 50MB)</span> </span>
                  <br/>
                </div>
                <div class="span-10">
                  <span class = "span-1 last hidden" id = "delete-file-icon">
                    <img src = "/application/images/icon/list-item-delete.png">
                  </span>
                  <span class = "span-7 last" id = "upload-file-name"></span>
                </div>
              </div>
              <div class = "span-2 last float-right"><a class="btn-submit multi-click action small" href="#" >Send</a></div>
            </div>
          </form>
        <? endif ?>
      </div>

      <? // CONTRACT ?>
      <div class = "right-col span-12 last">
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
                <div class="term-title">Maximum hours per week:</div>
                <div class="term-value"><?= ($latest_terms->workload > 0) ? $latest_terms->workload : 'Not set' ?>
                  <? if( !$hired && !$latest_terms->isExpired() && (!$no_change || !$prev_terms->exists()) ) : ?>
                    <?= zenhelp(false, 'You change this value by proposing a <a href="' . site_url('freelance/applications/negotiation/' . $application->id . '/1') . '" alt="Counter Offer">counter offer</a>.') ?>
                  <? endif ?>
                </div>
              </div>
              <? // TURNING THIS OFF UNTIL WEEKLY CAP IS IMPLEMENTED // ?>
              <? if( $latest_terms->project_timeline != 0 && false ) : ?>
                <div class="term last">
                  <div class="term-title">Preapproved hourly increments:</div>
                  <div class="term-value"><?= $latest_terms->interval / 60000 ?></div>
                </div>
              <? endif ?>
            <? elseif ( $latest_terms->job_type == 'p' ) : ?>
              <? $increment = '/' . $latest_terms->getUnitName() ?>
              <div class="term">
                <div class="term-title">Rate:</div>
                <div class="term-value"><?= money($latest_terms->bid(), false) . '<span class="small">' . $increment . '</span>' ?></div>
              </div>
            <? else : ?>
              <div class="term">
                <div class="term-title">Budget:</div>
                <div class="term-value"><?= money($latest_terms->bid(), false) ?></div>
              </div>
              <div class="term">
                <div class="term-title">- <?= $htw_fee * 100 ?>% HiretheWorld fee:</div>
                <div class="term-value"><?= money($latest_terms->bid() * (1 - $htw_fee), false) ?> (Freelancer)</div>
              </div>
            <? endif ?>
            <?= $job_changed ? $change_text : '' ?>
          </div>
          <? if( !$latest_terms->isHourly() ) : ?>
            <? $escrow_changed = ($prev_terms->upfront_payment !== null and $latest_terms->upfront_payment !== $prev_terms->upfront_payment) ? true : false ?>
            <div class="offer-row <?= $escrow_changed ? $changed_by : '' ?> clearfix">
              <div class="term-title">Escrow:</div>
              <div class="term-value"><?= $latest_terms->upfrontPayment() ?></div>
              <?= $escrow_changed ? $change_text : '' ?>
            </div>
          <? endif ?>
          <? $deadline_changed = $changed['estimated_end_date'] ?>
          <div class="offer-row <?= $deadline_changed ? $changed_by : '' ?> clearfix">
            <div class="term-title">Deadline:</div>
            <? $deadline = empty($latest_terms->estimated_end_date) ? 'Not specified' :  date('M j, Y g:ia', strtotime($latest_terms->estimated_end_date)) ; ?>
            <div class="term-value"><?= $deadline ?></div>
            <?= $deadline_changed ? $change_text : '' ?>
          </div>
          <? if( $latest_terms->isHourly() ) : ?>
            <? $timeline_changed = ($changed['project_timeline'] || $changed['interval']) ?>
            <div class="offer-row <?= $timeline_changed ? $changed_by : '' ?> clearfix">
              <div class="term-title">
                Project Timeline Settings:
                <? $text = contract_terms::$_TIMELINE_DESCRIPTIONS_EMPLOYER[$latest_terms->project_timeline]." To learn more about the project timeline, click <a href='https://hiretheworld.zendesk.com/entries/21429471-paying-hourly-project-timeline-step-by-step-guide'>here</a>." ?>
                <?= zenhelp(false, $text) ?>
              </div>
              <div class="term-value span-8"><?= contract_terms::$_TIMELINE_SETTINGS[$latest_terms->project_timeline] ?>
                <? if ($latest_terms->project_timeline != 0) : ?>
                 every <?= milisecondsToString($latest_terms->interval, true)->string ?>
                <? endif ?>
              </div>
              <?= $timeline_changed ? $change_text : '' ?>
            </div>
          <? endif ?>
        </div>

        <? // To load older versions of the contract ?>
        <div class="older-version hidden"></div>

        <div class="contract-actions span-11">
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

            <? if( $this->auth_user->owns($job) && !$hired ) : ?>
              <li><a class="contract-action not-interested-btn" href="<?= site_url('freelance/applications/reject/' . $application->id) ?>">Mark as Not Interested</a></li>
            <? endif ?>

            <? if( $latest_terms->user_id != $this->auth_user->id && !$hired && !$latest_terms->isExpired() ) : ?>
              <? if( !$no_change || !$prev_terms->exists() ) : ?>
                <li><a class="contract-action counter-offer-btn"  href="<?= site_url('freelance/applications/negotiation/' . $application->id . '/1') ?>">Counter Offer</a></li>
              <? endif ?>
            <? endif ?>
          </ul>
          <? if( !$hired ) : ?>
            <? if( $latest_terms->user_id != $this->auth_user->id ) : ?>
              <? if( $latest_terms->isExpired() ) : ?>
                <a class="action right resend-btn last" href="<?= site_url('freelance/applications/negotiation/' . $application->id . '/1') ?>">Send Offer</a>
              <? else : ?>
                <? $action = $no_change && $prev_terms->exists() ? 'Confirm Payment' : 'Accept' ?>
                <div class="span-5 right">
                  <a class="action right accept-btn last" href="<?= site_url('freelance/applications/negotiation/' . $application->id) ?>"><?= $action ?></a>
                  <div class="right align-right"> Next screen allows final review.</div>
                </div>
              <? endif ?>
            <? else : ?>
              <a class="action right resend-btn last" href="<?= site_url('freelance/applications/negotiation/' . $application->id . '/1') ?>">Modify Offer</a>
            <? endif ?>
          <? endif ?>
        </div>
      </div>
    </div>
  </div>
  <? endforeach ?>

  <? //INVITED CANDIDATES ?>
  <? foreach( $invited_candidates as $candidate ): ?>
    <?
      $application->load($candidate);
      $candidate = $application->provider();
    ?>
    <div class = "span-24 last bg-dark-grey candidate-header top append-bottom">
      <div class="span-24 last top">
        <div class="span-2 align-center" id = "avatar-container">
          <a href="<?= profileLink($candidate) ?>" class="font-blue">
            <img width = "40" src="<?= $candidate->avatar(40) ?>" />
          </a>
          <? $badge = $candidate->getBadge('htw-approved'); ?>
          <? if( $badge ): ?>
            <img src="<?= $badge->url(); ?>" class="badge">
            <div class="help-content hidden"><?= $badge->_html->description ?></div>
          <? endif ?>
        </div>

        <div class = "span-22 header-lg last">
          <div class="span-19 last">
            <a href="<?= profileLink($candidate) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>,
            <?= $candidate->_html->title ?>
          </div>
          <h2 class="span-3 right">Invited</h2>
        </div>

        <div class = "span-22 last">
          <div class="span-1 last">
            <? $country = $candidate->address()->country() ?>
            <img src="<?= site_url('application/images/flags/'.$country->_uri->flag()) ?>" alt="flag of <?= $country->_html->name ?>" title="<?= $country->_html->name ?>" />
          </div>
          <div class="span-3 header-sm"><?= $country->_html->name ?></div>
          <? if( $application->is('invitation_declined') ): ?>
            <span class="icon-invitation-declined">Invitation has been declined.</span>
          <? else : ?>
            <span class = "icon-invitation">Your Invitation Has Been Sent</span>
          <? endif ?>
        </div>
      </div>
    </div>
  <? endforeach ?>

  <? // REJECTED CANDIDATES ?>
  <? foreach( $rejected_candidates as $candidate ): ?>
    <?
      $application->load($candidate);
      $candidate = $application->provider();
      $dt_user = $dtUserObj->read($candidate->id);//for contests won
    ?>
    <div class="candidate not-interested">
      <div class = "span-24 last candidate-header bg-dark-grey">
        <div class = "span-24 last top">
          <div class="span-2 align-center" id = "avatar-container">
            <a href="<?= profileLink($candidate) ?>" class="font-blue">
              <img src="<?= $candidate->avatar(40) ?>" width ="40" id = "<?= $job->title . $application->id ?>" alt =""/>
            </a>
            <? $badge = $candidate->getBadge('htw-approved'); ?>
            <? if( $badge ): ?>
              <img src="<?= $badge->small_url(); ?>" class="badge">
              <div class="help-content hidden"><?= $badge->_html->description ?></div>
            <? endif ?>
          </div>

          <div class = "span-22 header-lg last">
            <a href="<?= profileLink($candidate) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>
              <? if( $application->is('rejected') ): ?>
                <h2 class="span-5 right last">Not Interested</h2>
                <a href="<?= site_url('freelance/applications/restore/'.$application->id) ?>" class="restore-btn right">Restore applicant?</a>
              <? else : ?>
                <h2 class="span-5 right last">Withdrawn</h2>
              <? endif ?>
          </div>

          <div class = "span-10">
            <div class = "span-10 left-links">
              <a href = "<?= profileLink($candidate) ?>">View Profile</a>
              <? if( count($candidate->portfolio()) > 0 ): ?>
                <span id = "divider"></span>
                <a href = "<?= profileLink($candidate, '#portfolio') ?>">View Portfolio</a>
              <? endif ?>
              <? if( $application->invited ): ?>
                <span id = "divider"></span>
                <span class = "icon-invitation-applied">
                  Invited Applicant
                </span>
              <? endif ?>
            </div>
          </div>
        </div>
        <hr />
        <div class = "span-24 prepend-small" id = "header-bottom">
          <div class="span-1 last">
            <? $country = $candidate->address()->country(); ?>
            <img src="<?= site_url('application/images/flags/'.$country->_uri->flag()) ?>" alt="flag of <?= $country->_html->name ?>" title="<?= $country->_html->name ?>" />
          </div>
          <div class="left"><?= $country->_html->name ?></div>
          <div id = "divider"></div>
          <div class = "feedback-inline left">
            Feedback:
            <?= ($candidate->feedbackScore('pr')==0)?'None Provided':starRating($candidate->feedbackScore('pr'))?>
          </div>
          <div id = "divider"></div>
          <div class = "left">Earned: <?= money($candidate->totalEarned(), true) ?></div>
          <div id = "divider"></div>
          <div class = "left">Projects Completed: <?= $candidate->numberOfAssignments('completed') ?></div>
          <div id = "divider"></div>
          <div class = "left">Contests Won: <?= $dt_user->countTourneysWon() ?></div>
        </div>
      </div>
    </div>
  <? endforeach ?>
</div>
