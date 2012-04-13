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
    $acceptable = ( !$application->is('hired') and !$application->is('invited') and !$application->is('archived') );
    $hired = ($application->is('hired') or $application->is('completed') or $application->is('finalized'));
    $pending = $application->is('pending');
    $freelancer_terms = $application->terms(0,'freelancer');
    $employer_terms = $application->terms(0,'employer');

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
    
    $now = new DateTime(date('Y-m-d H:i:s'));
    $expiry = new DateTime($latest_terms->expiry_date);
    $time_diff = $expiry->diff($now);
    $expired = ($time_diff->days < 0 && $time_diff->h < 0 && $time_diff->i < 0 );

    // what has changed?
    $changed = array();
    foreach( contract_terms::$_TERMS_FIELDS as $field )
    {
      if( $prev_terms->$field !== null && $latest_terms->$field !== $prev_terms->$field )
      {
        $changed[$field] = true;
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
          <a href="<?= site_url('profile/').$candidate->_uri->user_name ?>" class="font-blue">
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
          <a href="<?= site_url('profile/'.$candidate->user_name) ?>" title="view candidate"><?= $candidate->_html->displayName(false) ?></a>
        </div>

        <? // Current application status ?>
        <? if( $acceptable and !$pending and !$hired ) : ?>
          <div class="offer-status">
              <div class="offer-title">offer good for</div>
              <? $now = new DateTime(date('Y-m-d H:i:s'));
                 $expiry = new DateTime($latest_terms->expiry_date);
                 $time_diff = $expiry->diff($now);
              ?>
              <div class="offer-expiry">
                <? if( !$expired ) : ?>
                  <? if( $time_diff->days > 0) : ?>
                    <?= $time_diff->format('%a days') ?>
                  <? elseif( $time_diff->h > 0 ) : ?>
                    <?= $time_diff->format('%h hours') ?>
                  <? elseif( $time_diff->i > 0 ) : ?>
                    <?= $time_diff->format('%i minutes') ?>
                  <? endif ?>
                <? else : ?>
                  Expired
                <? endif ?>
              </div>
          </div>
        <? else: ?>
        <div class = "span-7 right">
          <? if( $application->is('pending') ): ?>
            <span class="header-25">Pending</span>
            <div class = "span-13 last right">
              Your offer has been sent, please wait for <a href="<?= site_url('profile/'.$candidate->user_name) ?>" title="view candidate"><?= $candidate->_html->displayName(false) ?></a> to respond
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
            <a href = "<?= site_url('profile/'.$candidate->user_name) ?>">View Profile</a>
            <span id = "divider"></span>
            <a href = "<?= site_url('profile/'.$candidate->user_name).'#portfolio' ?>">View Portfolio</a>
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
            $this->load->view('chat/comment-thread');
          elseif( !$hired )
            if( $this->auth_user->owns($job) )
              echo '<b>You have not sent any messages. Enter your message below to initiate a conversation.</b>';
            elseif( $this->auth_user->isAdministrator() )
              echo '<b>There has been no messages sent</b>';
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
                  <span class = "client-attachement icon-attachment"><strong>Attachment</strong> <span class="hint">(Max 50MB)</span> </span>
                    <br/>
                    <span class = "span-1 last hidden" id = "delete-file-icon">
                      <img src = "/application/images/icon/list-item-delete.png">
                    </span>
                    <span class = "span-5 last" id = "upload-file-name"></span>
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
          <? $job_changed = ($changed['bid'] || $changed['job_type'] || $changed['interval'] || $changed['workload']) ?>
          <div class="offer-row clearfix <?= $job_changed ? $changed_by : '' ?>">
            <div class="job-icon <?= $latest_terms->getTypeIcon() ?>"></div>
            <? if( $latest_terms->job_type == 'h' ) : ?>
              <div class="term">
                <div class="term-title">Rate:</div>
                <div class="term-value"><?= money($latest_terms->bid(), true) . '<span class="small">/hr</span>' ?></div>
              </div>
              <div class="term">
                <div class="term-title">Hours/week:</div>
                <div class="term-value"><?= contract_terms::$_WORK_LOADS[$latest_terms->workload] ?></div>
              </div>
              <div class="term">
                <div class="term-title">Preapproved hourly increments:</div>
                <div class="term-value"><?= $latest_terms->interval / 60000 ?></div>
              </div>
            <? elseif ( $latest_terms->job_type == 'p' ) : ?>
              <? $increment = '/' . $latest_terms->getUnitName() ?>
              <div class="term">
                <div class="term-title">Rate:</div>
                <div class="term-value"><?= money($latest_terms->bid(), true) . '<span class="small">' . $increment . '</span>' ?></div>
              </div>
            <? else : ?>
              <div class="term">
                <div class="term-title">Budget:</div>
                <div class="term-value"><?= money($latest_terms->bid(), true) ?></div>
              </div>
            <? endif ?>
          </div>
          <? $escrow_changed = ($prev_terms->upfront_payment !== null and $latest_terms->upfront_payment !== $prev_terms->upfront_payment) ? true : false ?>
          <div class="offer-row <?= $escrow_changed ? $changed_by : '' ?> clearfix">
            <div class="term-title">Escrow:</div>
            <div class="term-value"><?= $latest_terms->upfrontPayment() ?></div>
            <?= $escrow_changed ? $change_text : '' ?>
          </div>
          <? $deadline_changed = ($prev_terms->estimated_end_date !== null and $latest_terms->estimated_end_date !== $prev_terms->estimated_end_date) ? true : false ?>
          <div class="offer-row <?= $deadline_changed ? $changed_by : '' ?> clearfix">
            <div class="term-title">Deadline:</div>
            <div class="term-value"><?= date('M j, Y g:ia', strtotime($latest_terms->estimated_end_date)) ?></div>
            <?= $deadline_changed ? $change_text : '' ?>
          </div>
          <? $timeline_changed = ($changed['project_timeline'] || $changed['interval']) ?>
          <div class="offer-row <?= $timeline_changed ? $changed_by : '' ?> clearfix">
            <div class="term-title">Project Timeline Settings:</div>
            <div class="term-value"><?= contract_terms::$_TIMELINE_SETTINGS[$latest_terms->project_timeline] ?> every <?= milisecondsToString($latest_terms->interval, true)->string ?></div>
            <?= $timeline_changed ? $change_text : '' ?>
          </div>
        </div>
        
        <? // To load older versions of the contract ?>
        <div class="older-version hidden"></div>

        <div class="contract-actions">
          <ul class="action-list">
            <? $revisions = $this->application->getTermsRevisions(); ?>
            <? if( count($revisions) > 0 ) : ?>
              <li>
                <a class="contract-action view-older-btn" href="#">View Older Offers</a>
                <ul class="revision-list hidden">
                  <? $count = 0; foreach( $revisions as $revision ) : $count++;?>
                    <? // Since we are already showing the most current. skip the first revision ?>
                    <? if ( $count == 1 ) continue ?>

                    <? // Add to the revision list ?>
                    <li class="<?= $count == 2 ? 'first' : ($count == count($revisions) ? 'last' : '') ?>" >
                      <?= form_hidden('terms_id', $revision['id']) ?>
                      <a href="#" class="load-revision"><?= $revision['side']?> - <?= date('M d', strtotime($revision['date'])) ?></a>
                    </li>
                  <? endforeach ?>
                </ul>
              </li>
            <? endif ?>

            <? if( $this->auth_user->owns($job) ) : ?>
              <li><a class="contract-action not-interested-btn" href="<?= site_url('freelance/applications/reject/' . $application->id) ?>">Mark as Not Interested</a></li>
            <? endif ?>

            <? if( $latest_terms->user_id != $this->auth_user->id ) : ?>
              <li><a class="contract-action counter-offer-btn"  href="<?= site_url('freelance/applications/negotiation/' . $application->id . '/1') ?>">Counter Offer</a></li>
            <? endif ?>
          </ul>
          <? if( $latest_terms->user_id != $this->auth_user->id ) : ?>
            <a class="action right accept-btn" href="<?= site_url('freelance/applications/negotiation/' . $application->id) ?>">Accept</a>
          <? else : ?>
            <a class="action right resend-btn" href="<?= site_url('freelance/applications/negotiation/' . $application->id . '/1') ?>">Re-send Offer</a>
          <? endif ?>
        </div>
      </div>
        <? /*
        <div class = "span-11 last coverletter">
          <div class = "span-5 last bold">Estimated End Date:</div>
          <div class = "span-2-5 last bold">Bid:</div>
          <div class = "span-3-5 last bold">Initial Escrow Deposit:</div>
          <div class = "header span-5 last"><?= $application->delivery() ?></div>
          <? $increment = $job->isHourly() ? ' / hr' : ($job->isPerUnit() ? ' / '.(empty($job->unit_name) ? 'unit' : $job->unit_name) : '') ?>
          <div class = "header span-2-5 last"><?= money($application->bid(), true).$increment ?></div>
          <div class = "header span-3-5 last"><?= $application->upfrontPayment() ?></div>
          <? if( false ): ?>
            <div class = "warning span-11">
              <span class = "span-5 last">Note: this is after the employer's estimated end date.</span>
            </div>
          <? endif ?>
          <? if( count( $application->files() ) ): ?>
            <div class="span-11 last header-lg prepend-top">Attachment:</div>
            <? foreach( $application->files() as $file ): $file = $fileObj->load( $file ) ?>
              <a href="<?= $file->link() ?>" class = "span-11"><?= $file->name ?></a>
            <? endforeach ?>
          <? endif ?>
          <div class="span-11 last header-lg prepend-top">Cover Letter:</div>
          <div class="span-11 last header-sm">
            <?= auto_link(nl2br($application->_html->cover_letter),'url',true) ?>
          </div>
        </div>

        <form class = "hidden" id = "hire-page" action = "<?= site_url('freelance/applications/hireSubmit') ?>" method="post" enctype="multipart/form-data">
        <?= form_hidden('job_id', $job->id) ?>
        <?= form_hidden('application_id', $application->id) ?>
        <?= form_hidden('contract_terms_id', $application->terms_id) ?>
        <div class = "span-11 last">
          <h3>Hire <?= $candidate->_html->displayName(true) ?></h3>
        </div>
        <div class = "span-11 last bold">
          What is the Position Title you would like to give this applicant?
          <?= zenhelp(false, 'A descriptive position title will help you keep track of multiple workers.') ?>
        </div>
        <div class = "span-11 last">
          <?= form_input('provider_title',$job->title,'class = "span-7" maxlength = "100"') ?>
        </div>
        <div class = "span-11 prepend-top last bold">
          Review the following terms and if they are correct, click Offer Contract to notify <?= $candidate->_html->displayName(true) ?> you wish to begin this project.
        </div>
        <div class = "span-11 prepend-top last">
          <div class = "span-5" id = "term">
            <?
              $amount = 0;
              $tax = 0;
              $total = 0;
              //$amount = $application->terms()->bid;
              //$tax = $application->terms()->tax();
              //$total = $amount + $tax;
            ?>
            <div class = "span-5 last">
              <span class = "span-3 align-right last">Total Amount:</span>
              <span class = "span-2 align-right last money"><?= money($amount) ?></span>
            </div>
            <div class = "span-5 last">
              <span class = "span-3 align-right last">+ Tax:</span>
              <span class = "span-2 align-right last money"><?= money($tax) ?></span>
            </div>
            <div class = "span-5 last bold" id = "sub-total">
              <span class = "span-3 header-sm align-right last">Charged to You:</span>
              <span class = "span-2 align-right last money"><?= money($total) ?></span>
            </div>
          </div>
          <div class = "span-6 last" id = "term">
            <?
              $up_amount = 0;
              $up_tax = 0;
              $up_total = 0;
              //$up_amount = $application->terms()->upfront_payment ;
              //$up_amount = $up_amount == '' ? 0 : $up_amount;
              //$up_tax = $tax * $application->upfrontpaymentPercent() /100;
              //$up_total = $up_amount + $up_tax;
            ?>
            <div class = "span-5 last">
              <span class = "span-3 align-right last">Escrow Deposit:</span>
              <span class = "span-2 align-right money"><?= money($up_amount) ?></span>
            </div>
            <?= zenhelp('escrow', 'Escrow allows you to deposit funds towards a project without releasing them to the freelancer until after you receive quality work. The initial escrow deposit will be funded immediately upon hiring this candidate. <a href="http://hiretheworld.zendesk.com/entries/20957086-how-to-use-escrow-step-by-step-guide" target="_blank">More about escrow</a>.') ?>
            <div class = "span-5 last">
              <span class = "span-3 align-right last">+ Tax:</span>
              <span class = "span-2 align-right money"><?= money($up_tax)?></span>
            </div>
            <div class = "span-5 last bold" id = "sub-total">
              <span class = "span-3 header-sm align-right last">Escrow Total:</span>
              <span class = "span-2 align-right money"><?= money($up_total) ?></span>
            </div>
          </div>
        </div>
        <div class = "span-11 prepend-top">
          <div class = "span-4 last header-sm">
            Estimated End Date:
          </div>
          <div class = "span-7 last header-sm bold">
            <?= $application->delivery() ?>
          </div>
        </div>
        <div class = "span-11 prepend-top last">
          Would you like to keep this project open to accept more applicants or close the posting? (You can always repost it later)
          <?= zenhelp(false, 'If you select “I want more applicants” your project posting will remain public.') ?>
        </div>
        <div class = "span-11 last">
          <div class = "span-5 last">
            <?= form_radio(array('name'=>'accept_applications', 'id'=>'job-open'.$candidate->id, 'value'=>'1')) ?>
            <?= form_label('I want more applicants', 'job-open'.$candidate->id) ?><br />
            <?= form_radio( array('id'=>'job-close'.$candidate->id,'name'=>'accept_applications'), '0', true); ?>
            <?= form_label('I have enough applicants', 'job-close'.$candidate->id) ?>
          </div>
          <div class = "span-6 prepend-top align-right" id = "hire-action">
            <a class = "cancel-hire-button action multi-click silver small" href = "#">Cancel</a>
            <a class = "offer-contract-button action small" href = "#">Offer Contract</a>
          </div>
        </div>
        </form>
        */ ?>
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
          <a href="<?= site_url('profile/'.$candidate->_uri->user_name.'/') ?>" class="font-blue">
            <img width = "40" src="<?= $candidate->avatar(40) ?>" />
          </a>
          <? $badge = $candidate->getBadge('htw-approved'); ?>
          <? if( $badge ): ?>
            <img src="<?= $badge->url(); ?>" class="badge">
            <div class="help-content hidden"><?= $badge->_html->description ?></div>
          <? endif ?>
        </div>

        <div class = "span-22 header-lg last">
          <a href="<?= site_url('profile/'.$candidate->user_name) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>,
          <?= $candidate->_html->title ?>
          <h2 class="span-5 right">Invited</h2>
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
    ?>
    <div class="candidate">
      <div class = "span-24 last candidate-header bg-dark-grey">
        <div class = "span-24 last top">
          <div class="span-2 align-center" id = "avatar-container">
            <a href="<?= site_url('profile/').$candidate->_uri->user_name ?>" class="font-blue">
              <img src="<?= $candidate->avatar(40) ?>" width ="40" id = "<?= $job->title . $application->id ?>" alt ="&nbsp"/>
            </a>
            <? $badge = $candidate->getBadge('htw-approved'); ?>
            <? if( $badge ): ?>
              <img src="<?= $badge->small_url(); ?>" class="badge">
              <div class="help-content hidden"><?= $badge->_html->description ?></div>
            <? endif ?>
          </div>

          <div class = "span-22 header-lg last">
            <a href="<?= site_url('profile/'.$candidate->user_name) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>
              <? if( $application->is('rejected') ): ?>
                <h2 class="span-5 right last">Not Interested</h2>
                <a href="<?= site_url('freelance/applications/restore/'.$application->id) ?>" class="restore-btn right">Restore applicant?</a>
              <? else : ?>
                <h2 class="span-5 right last">Withdrawn</h2>
              <? endif ?>
          </div>

          <div class = "span-10">
            <div class = "span-10 left-links">
              <a href = "<?= site_url('profile/'.$candidate->user_name) ?>">View Profile</a>
              <span id = "divider"></span>
              <a href = "<?= site_url('profile/'.$candidate->user_name).'#portfolio' ?>">View Portfolio</a>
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
        </div>
      </div>
    </div>
  <? endforeach ?>
</div>
