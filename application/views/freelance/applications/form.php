<script src="//www.youtube.com/player_api"></script>
<?
  $increment = $job->isHourly() ? 'hour' : ($job->isPerUnit() ? (is_null($job->unit_name) ? 'unit' : $job->unit_name) : '');
  $initial_bid = set_value('bid', ($application->terms()->bid) ? $application->terms()->bid : $job->budget);
  $upfront_payment = ($application->terms()->upfront_payment) ? $application->terms()->upfront_payment : 0;

  $upfront_percent = $initial_bid == null ? 0 : ($upfront_payment / $initial_bid);
  $upfront_percent = ($upfront_percent < 0.1) ? 0.1 : $upfront_percent;
  $upfront_payment = $initial_bid * $upfront_percent;

  if ($upfront_payment < 10 && $initial_bid != null)
  {
    $upfront_payment = 10;
    $upfront_percent = ($upfront_payment / $initial_bid);
  }
?>
<div id="content" class="container application negotiation">
  <? $this->applying = true ?>
  <? $this->load->view('freelance/jobs/header'); ?>

<ul id="tabs" class="buttons append-bottom dark-grey light-grey expander">
    <li class="first last" id="brief-button">
      <a href="#">View Design Details</a>
    </li>
</ul>

<div class="span-24 frame light-grey clear hidden expander-content">
  <div id="brief" class="span-24 last">
    <? // LEFT SECTION ?>
    <div id="facts" class="span-6 frame grey last">
      <? if( $job->startDate() != '' ): ?>
        <h3>Start Date</h3>
        <p><?= $job->startDate() ?></p>
        <hr/>
      <? endif ?>
      <? if( $job->duration() != '' ): ?>
        <h3>Project Duration</h3>
        <p><?= $job->duration() ?></p>
        <hr/>
      <? endif ?>
      <? if( $job->workload() != '' ): ?>
        <h3>Workload</h3>
        <p><?= $job->workload() ?></p>
        <hr/>
      <? endif ?>
      <? if( $job->project_timeline != 0 ): ?>
        <h3>Project Timeline Preference</h3>
        <?= zenhelp(false, 'To be hired for this position, applicants must have <a href="' . site_url('tools') . '" alt="Download Virtual Design Studio">downloaded</a> and installed the Virtual Design Studio application. Learn more about <a href="http://help.hiretheworld.com/entries/21429471-paying-hourly-virtual-office-step-by-step-guide" alt="Project Timeline">Project Timeline</a>.'); ?>
        <p><?= contract_terms::$_TIMELINE_SETTINGS[$job->project_timeline] ?> every <?= milisecondsToString($job->interval, true)->string ?></p>
        <hr/>
      <? endif ?>
      <? if( count( $job->files() ) ): ?>
        <h3>Files</h3>
        <ol>
          <? foreach( $job->files() as $file ): $file = $fileObj->load( $file ) ?>
              <li><a href="<?= $file->link() ?>" title="Download <?= $file->name ?>"><?= $file->_html->name ?></a></li>
          <? endforeach ?>
        </ol>
        <hr/>
      <? endif ?>

      <h3>Employer Facts</h3>
      <div class="span-6 last prepend-top">
        <? $country = $job->owner()->address()->country(); ?>
        <div class="span-2">Location:</div>
        <div class="span-4 header-sm last">
          <img src="<?= site_url('application/images/flags/'.$country->_uri->flag()) ?>" alt="" title="<?= $country->_html->name ?>" />
          <?= $country->_html->name ?>
        </div>
        <div class="span-2">Feedback:</div>
        <div class="span-4 last"><?= starRating(round($job->owner()->feedbackScore('client'),0)) ?></div>
        <div class = "span-6">
          <div class="span-2">Spent:</div>
          <div class="span-4 last"><strong>&nbsp;<?= money($job->owner()->totalSpent()) ?></strong></div>
        </div>
        <div class="span-2">Projects:</div>
        <div class="span-4 last"><strong>&nbsp;<?= $job->owner()->childModel('fr_user')->numberOfJobs('active', true) + $job->owner()->childModel('dt_user')->numberOfContests() ?></strong></div>
        <div class="span-6 last prepend-top">
          <strong>
          <? if( $job->owner()->primaryPaymentMethod()->is('active') ): ?>
            <img src="<?= site_url('application/images/badges/PV-badge.png') ?>" alt="Verified" title="Payment Method Verified" class="payment-verified-icon employer-payment-fact" />
            <span class="green">Verified payment method</span>
          <? elseif( $job->owner()->primaryPaymentMethod()->is('inProgress') ): ?>
            <span class="blue">Payment method verification in progress</span>
          <? else: ?>
            <span class="red">No payment method</span>
          <? endif ?>
          </strong>
        </div>
        <div class="span-6 last prepend-top">
          <a href="<?= profileLink($job->owner()) ?>" title="View Full Profile">View Full Profile</a>
        </div>
      </div>
    </div>

    <? // RIGHT SECTION ?>
    <div class="span-17 last prepend-quarter">
      <h3>Project Description</h3>
      <p><?= nl2br($job->_html->description) ?></p>
      <h3>Deliverables</h3>
      <p><?= nl2br($job->_html->deliverables) ?></p>
      <h3>Skills Required</h3>
      <p><?= commaDelimit( $job->skills(),'name' ) ?></p>
    </div>
  </div>
</div>

  <div id="form">
    <h1 class="heading span-24 left">Your Application:</h1>
    <p class="contract-note span-24">
    </p>
    <div class="span-24">
      <div id="contract" class="container span-20">
        <div class = "span-20 last contract-header">
          <div class = "span-20 last top">
            <div class="span-1 align-center" id = "avatar-container">
              <a href="<?= profileLink($job->owner()) ?>" class="font-blue">
                <img src="<?= $job->owner()->avatar(68) ?>" class="avatar"  alt ="<?= $job->owner()->_html->displayName() ?>"/>
              </a>
            </div>
            <div class="span-15 last contract-employer">
              Employer: <br />
              <h2><?= $job->owner()->_html->displayName(false) ?></h2>
            </div>
            <div class="span-8 last">
              <div class="span-1 last">
                <? $country = $job->owner()->address()->country(); ?>
                <img src="<?= site_url('application/images/flags/' . $country->_uri->flag()) ?>" alt="flag of <?= $country->_html->name ?>" title="<?= $country->_html->name ?>" />
              </div>
              <div class="left"><?= $country->_html->name ?></div>
              <div class="divider"></div>
            </div>
          </div>
        </div>
      <? // Contract Body // ?>
      <form id="application" name="application" action="<?= site_url('freelance/applications/save/') ?>" method="post" enctype="multipart/form-data">
        <?= form_hidden('draft', 0) ?>
        <?= form_hidden('job_id', $job->id) ?>
        <?= form_hidden('application_id', $application->id) ?>
        <?= form_hidden('initial_bid', $initial_bid) ?>
        <?= form_hidden('htw-fee-percent', contract_terms::feeRate()) ?>
        <?= form_hidden('contact-complete', (int)$this->auth_user->hasCompleted('contact')) ?>
        <?= form_hidden('job-payment-tail', (!$job->isFixed() ? ' / '.$increment : '')) ?>

        <div class="contract-body span-20">
          <div class="term-row">
            <div class="term-title header-xlg">Position Title:</div>
            <div class="term-value">
              <input type="text" value="<?= $job->title ?>" name="position_title" id="position_title" class="required" />
            </div>
          </div>
          <div class="term-row">
            <div class="term-title header-xlg">Project Type:</div>
            <div class="term-value">
              <? if ($job->P2H1_version <= 1): ?>
                <select name="job_type"  class="required">
                  <? foreach( contract_terms::$_JOB_TYPES as $val=>$type ) : ?>
                    <option <?= $job->type == $val ? 'selected' : ''?> value="<?=$val?>"><?= $type ?></option>
                  <? endforeach ?>
                </select>
              <? else: ?>
                Fixed Budget
                <?= form_hidden('job_type', 'f') ?>
              <? endif ?>
            </div>
          </div>
          <? if( $job->isHourly() ) : ?>
            <div class="term-row bid-row">
              <div class="term-title header-xlg">Rate:</div>
              <div class="term-value">
                $ <input type="text" value="<?= $initial_bid ?>" name="bid" id="bid" class="required currency"/> <span id="unit-div">/hr</span>
              </div>
            </div>
          <? // not showing per unit for now // ?>
          <? elseif ( $job->isPerUnit() and 0 ) : ?>
            <div class="term-row bid-row">
              <div class="term-title header-xlg">Rate:</div>
              <div class="term-value">
                $ <input type="text" value="<?= $initial_bid ?>" name="bid" id="bid" class="required currency"/><span id="unit-div"> / <input type="text" maxlength="30" value="<?= $job->unit_name ?>" name="unit_name" id="unit_name"/></span>
              </div>
            </div>
          <? else : ?>
            <div class="term-row bid-row">
              <div class="term-title header-xlg">Budget:</div>
              <div class="term-value">
                $ <input type="text" value="<?= $initial_bid ?>" name="bid" id="bid" class="required currency"/>
              </div>
            </div>
          <? endif ?>
          <div class="span-13 last prepend-3 prepend-top">
            <strong class="span-6 header-sm">- <?= contract_terms::feeRate() * 100 ?>% HiretheWorld fee:</strong>
            <div class="span-6" id="htw-fee"><?= money(0)?></div>
          </div>
          <div class="span-10 prepend-2">
            <hr class="span-9"/>
          </div>
          <div class="span-13 last prepend-3 append-bottom">
            <strong class="span-6 header-sm">Paid to you:</strong>
            <div class="span-6" id="paid-to-contractor"><?= money(0)?></div>
          </div>
          <div class="term-row escrow-row <?= $job->isHourly() ? 'hidden' : '' ?>">
            <div class="term-title header-xlg">Initial Escrow Deposit:</div>
            <div class="term-value">
              $ <input type="text" value="<?= $job->isHourly() ? 0 : format_number($upfront_payment, 2) ?>" name="upfront_payment" id="upfront_payment" class="currency"/>
              <span class="upfront-percent-container <?= $job->isFixed() ? '' : 'hidden' ?>">
                or % <input type="text" value="<?= $job->isFixed() ? round($upfront_percent * 100) : 0 ?>" name="upfront_percent" id="upfront_percent" class="digits flipIt"/>
              </span>
              <?= zenhelp('deposit', 'Note: The deposit includes the 10% HTW fee. (A $10 deposit will make $9 available to you.)') ?>
            </div>
          </div>
          <span class="span-8 prepend-8 append-top hint escrow-hint">
            <div class="fixed-escrow-hint  <?= $job->isFixed() ? '' : 'hidden' ?>">
              To help protect our community, all applications require a 10% (minimum $10) initial escrow deposit, though we recommend asking for up to 50% in escrow.
            </div>
            <div class="non-fixed-escrow-hint <?= $job->isFixed() ? 'hidden' : '' ?>">
              To help protect our community, all applications require a minimum $10 initial escrow deposit.
            </div>
            <a href="http://hiretheworld.zendesk.com/entries/20891853-what-is-an-upfront-escrow-deposit" target="_blank" class="noDecor">What is an initial escrow deposit?</a>
          </span>
          <div class="term-row">
            <div class="term-title header-xlg">Deadline:</div>
            <div class="term-value">
              <? $current_date = !empty($job->estimated_end_date) ? strtotime($job->estimated_end_date) : strtotime('+2 weeks'); ?>
              <?= form_hidden('min_date', date('M j,Y', strtotime('+1 day'))) ?>
              <?= form_hidden('current_date', date('M j,Y', $current_date)) ?>
              <? $deadline = date('M j,Y', $current_date) ?>
              <input type="text" name="deadline" id="deadline" value="<?= $deadline ?>"  class="required" />
              <?= zenhelp('delivery', 'Consider the scope of this project as well as your commitments to other projects when selecting your estimated delivery timeline.') ?>
            </div>
          </div>
          <div class="term-row timeline-row billing-btn <?= !$job->isHourly() ? 'hidden' : '' ?>">
            <div class="term-title header-xlg">
              Project Timeline:
              <?= zenhelp(false, 'Project Timeline requires that applicants <a href="' . site_url('tools') . '" alt="Download Virtual Office">download</a> and install the Virtual Office application. Learn more about <a href="http://help.hiretheworld.com/entries/21429471-paying-hourly-virtual-office-step-by-step-guide">Project Timeline</a>.') ?>
            </div>
            <div class="term-value">
              <input type="radio" name="auto-billing" id="standard" value="s" checked="checked" /><label for="standard">Standard Settings</label><?= zenhelp(false, contract_terms::$_TIMELINE_SETTINGS[1] . ' every 10 minutes.') ?>
              <input type="radio" name="auto-billing" id="custom" value="c" /><label for="custom">Custom Settings</label>
            </div>
          </div>

          <div id="autobilling-container" class="hidden">
            <div class="prepend-1">
              <hr class="span-18"/>
            </div>
            <div class="term-row timeline-row">
              <div class="term-title header-lg prepend-1"></div>
              <div class="term-value">
                <? foreach( contract_terms::$_TIMELINE_SETTINGS as $val=>$name ) : ?>
                  <? // CANNOT TURN AUTOBILLING OFF FOR HOURLY JOBS // ?>
                  <? if( $val == 0 ) continue; ?>
                  <input type="radio" class="not-required" value="<?= $val ?>" <?= $job->project_timeline == $val ? 'checked="checked"' : '' ?> id="timeline_<?= $val?>" name="project_timeline" /><label for="timeline_<?= $val ?>"><?= $name ?></label><?= zenhelp(false, contract_terms::$_TIMELINE_DESCRIPTIONS_FREELANCER[$val]) ?><br />
                <? endforeach ?>
              </div>
            </div>
            <div id="interval-row" class="term-row">
              <div class="term-title header-lg prepend-1">Update Interval (in minutes):</div>
              <div class="term-value">
                <input type="text" name="interval" id="interval" maxlength="3" value="<?= round($job->interval / 60000, 0) ?>" />
              </div>
            </div>
          </div>
          <div class="term-row">
            <? if ($job->P2H1_version <= 1): ?>
              <? // old applications have cover letters ?>
              <div class="term-title header-xlg">
                <?= form_label('Cover Letter:<br/><div class="hint">Tell the employer why you are the right person for this job. </div><span class="char-count header-sm">1500</span><span class="header-sm"> characters left</span>', 'cover_letter') ?><br/>
                  <div id="screencast" class="prepend-top">
                    <a href="#" class="play-video" video-id="BfABlSrsyWE"><img src="<?=site_url('application/images/screencasts/').'2.png' ?>" /></a>
                  </div>
              </div>
            <? else: ?>
              <? // hire me sends a message instead ?>
              <div class="term-title header-xlg">
                <?= form_label('Message to Employer:<br/><div class="hint">Your response to the employer\'s inviation. </div><span class="char-count header-sm">1500</span><span class="header-sm"> characters left</span>', 'cover_letter') ?><br/>
              </div>
            <? endif ?>
            <div class="term-value not-bold">
              <?= form_textarea('cover_letter', $application->cover_letter, 'id="cover_letter" class="char-count" maxlength="1500"') ?>
              <div class="span-18 last <?= ($job->P2H1_version <= 1) ? '' : 'hidden' ?>">
                Important: <span class="red" >Do not</span> post contact information in your cover letter.
                <?= zenhelp(false, 'To ensure a fair playing field for the rest of our community, please wait until the interview stage before sharing contact information. For more information, please check out our <a target="_blank" href="http://help.hiretheworld.com/entries/20247661-contractor-code-of-conduct" rel="guidelines">guidelines</a>.') ?>
              </div>
              <div class="last prepend-top <?= ($job->P2H1_version <= 1) ? '' : 'hidden' ?>">
                <div class="files span-11 last prepend-top">
                  <?= form_label('Attached File(s):') ?>
                  <?= zenhelp('attachment', 'Be sure to attach any documents, designs, or other files that demonstrate your abilities. Our employers are used to looking at applicant profiles, so there is no need to send a resume.') ?>
                  <br/>
                  <div id="files-container">
                  <? foreach($application->coverLetterFiles() as $file): ?>
                    <div class="span-11 last file">
                      <a href="<?= site_url('files/get/').$file->id ?>" class="file" target="_blank"><?= $file->name ?></a>&nbsp;
                      <a href="#" class="file-remover" id="<?= $file->id?>">(-) Remove file</a>
                    </div>
                  <? endforeach  ?>
                  </div>
                  <?= form_upload('attachment', '', 'class="nosave prepend-top"') ?><br />
                  <span class="hint span-11">
                    File size should be less than 50MB. Include any documents of samples that will support your application. Do not attach your resume as your profile is automatically forwarded to your potential employer.
                  </span>
                </div>
              </div>
            </div>
            <br />
          </div>
        </div>

        <? // CONTACT INFO // ?>
        <? if( !$this->auth_user->hasCompleted('contact') ): ?>
          <div id="account-info" class="span-18 last prepend-top frame grey align-center">
            <div class="prepend-1 span-17">
              <h3>We need a little extra information since this is your first project application.</h3>
              <? if( !$this->auth_user->loggedIn() ): ?>
                <br/><h3>Already have a HiretheWorld account? <a href="<?= site_url('/users/login') ?>">Login here.</a></h3>
              <? endif ?>
            </div>
            <div class="span-18 right prepend-top align-center">
              <? $this->load->view('forms/registration'); ?>
            </div>
            <div class="hint span-16 append-bottom">
              This information will only be used by HiretheWorld staff and will not be shared with third parties. Click to view our <a href="http://hiretheworld.zendesk.com/entries/20691726-what-is-hiretheworld-s-privacy-policy" target="_blank">Privacy Policy</a>.
            </div>
          </div>
        <? endif ?>

        <span class="expiry-note span-16 prepend-top">
          *Contract will begin automatically if the employer accepts your application.
        </span>
        <div class="right span-11 align-left prepend-top append-bottom">
          <a href="#" class="btn-submit action right confirm" id="submit">Apply</a>
          <? if( $this->auth_user->loggedIn() ): ?>
           <a href="#" class="action multi-click right save silver" id="save-for-later">Save for later</a>
          <? endif ?>
        </div>
      </form>
      </div>
    </div>
  </div>
</div>
