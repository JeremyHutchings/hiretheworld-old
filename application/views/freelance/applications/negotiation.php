<?
  $who = ( $this->auth_user->owns($job) ) ? 'freelancer' : 'employer';
  $header_title = ( $this->auth_user->owns($job) ) ? 'Freelancer' : 'Employer';
  $header_user = ( $this->auth_user->owns($job) ) ? $application->provider() : $job->owner();

  $employer = $job->owner();
  $now = new DateTime(dbtime());
  $expiry = new DateTime($latest_terms->expiry_date);
  $time_diff = $expiry->diff($now);
  $expired = $latest_terms->isExpired();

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

  $initial_bid = (!empty($latest_terms->bid)) ? $latest_terms->bid : $job->budget;
?>

<? // Who is on this page for JS // ?>
<?= form_hidden('who', $who); ?>

<div id="content" class="container negotiation">
  <h1 class="heading span-24">Contract Proposal</h1>
  <p class="contract-note span-24">
    <? if( $editting ) : ?>
      By clicking Send Offer, you agree to the terms and the contract will be sent to the <?= $who ?> to review. <br />
      If they accept within the time frame you propose, the contract will begin immediately.
    <? else : ?>
      <? if( !$this->auth_user->owns($latest_terms) ) : ?>
        By clicking confirm, you agree to the terms and the contract will begin.
      <? endif ?>
    <? endif ?>
  </p>
  <div class="span-24">
    <div id="contract" class="container span-17">
      <div class = "span-17 last contract-header">
        <div class = "span-17 last top">
          <div class="span-1 align-center" id = "avatar-container">
            <a href="<?= profileLink($header_user) ?>" class="font-blue">
              <img src="<?= $header_user->avatar(68) ?>" class="avatar"  alt ="&nbsp"/>
            </a>
          </div>
          <div class="span-8 last contract-employer">
            <?= $header_title ?>: <br />
            <h2><?= $header_user->_html->displayName(false) ?></h2>
          </div>
          <div class="span-8 last">
            <div class="span-1 last">
              <? $country = $header_user->address()->country(); ?>
              <img src="<?= site_url('application/images/flags/' . $country->_uri->flag()) ?>" alt="flag of <?= $country->_html->name ?>" title="<?= $country->_html->name ?>" />
            </div>
            <div class="left"><?= $country->_html->name ?></div>
            <div class="divider"></div>
          </div>
          <? // NOT SHOWING STATUS FOR NOW // ?>
          <? if( !$editting && false ) : ?>
            <div class="offer-status">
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
          <? endif ?>
        </div>
      </div>
  <? // Contract Body // ?>
  <? if( $editting ) : ?>
    <form action="<?= site_url('freelance/applications/createOffer') ?>" method="post" id="contract-form" >
      <?= form_hidden('application_id', $application->id) ?>
      <?= form_hidden('job_id', $job->id) ?>
      <?= form_hidden('initial_bid', $initial_bid) ?>
    <? endif ?>
      <div class="contract-body span-17">
        <div class="term-row <?= $changed['position_title'] ? $changed_by : '' ?>">
          <div class="term-title">Position Title:</div>
          <div class="term-value">
            <? $position_title = isset($latest_terms->position_title) ? $latest_terms->position_title : $job->title ?>
            <?= $editting ? '<input type="text" value="' . $position_title . '" name="position_title" id="position_title"/>' : $position_title ?>
          </div>
          <?= $changed['position_title'] ? $changed_text : '' ?>
        </div>
        <div class="term-row <?= $changed['job_type'] ? $changed_by : '' ?>">
          <div class="term-title">Job Type:</div>
          <div class="term-value">
            <? if ($job->P2H1_version <= 1): ?>
              <? if( $editting ) : ?>
                <select name="job_type">
                  <? foreach( contract_terms::$_JOB_TYPES as $val=>$type ) : ?>
                    <option <?= $latest_terms->job_type == $val ? 'selected' : ''?> value="<?=$val?>"><?= $type ?></option>
                  <? endforeach ?>
                </select>
              <? else : ?>
                <?= $latest_terms->type() ?>
              <? endif ?>
            <? else: ?>
              Fixed Budget
              <?= form_hidden('job_type', 'f') ?>
            <? endif ?>
          </div>
          <?= $changed['job_type'] ? $changed_text : '' ?>
        </div>
        <? // WORKLOAD IS NOT NEGOTIABLE, ONLY THE EMPLOYER CAN CHANGE IT // ?>
        <? if( $this->auth_user->owns($job) ) : ?>
          <div class="term-row workload-row <?= $changed['workload'] ? $changed_by : '' ?> <?= !$latest_terms->isHourly() ? 'hidden' : '' ?>">
            <div class="term-title">Maximum hours per week:</div>
            <div class="term-value">
              <? if( $editting ) : ?>
                <?= form_radio('workload_setting', 'u', true, 'id="workload_unlimited" class="not-required" ' . ($latest_terms->workload == 0 || empty($latest_terms->workload) ? 'checked' : '')) ?>
                <?= form_label('Unlimited', 'workload_unlimited', array('class'=>'radio not-required')) ?>
                <br />
                <?= form_radio('workload_setting', 'l', false, 'id="workload_limited" class="not-required" ' .  ($latest_terms->workload > 0 ? 'checked' : '') ) ?>
                <?= form_label('Limited', 'workload_limited', array('class'=>'radio not-required')) ?>
                <input type="text" name="workload" value="<?= $latest_terms->workload > 0 ? $latest_terms->workload : '' ?>" class="workload_hours not-required" id="workload_hours" /><?= form_label('hours/week', 'workload_hours', array('class'=>'radio not-required')) ?>
              <? else : ?>
                <?= $latest_terms->workload == 0 ? 'Not set' : $latest_terms->workload ?>
              <? endif ?>
            </div>
            <?= $changed['workload'] ? $changed_text : '' ?>
          </div>
        <? endif ?>
        <? if( $latest_terms->isHourly() ) : ?>
          <div class="term-row bid-row <?= $changed['bid'] ? $changed_by : '' ?>">
            <div class="term-title">Rate:</div>
            <div class="term-value">
              <?= $editting ? '$ <input type="text" value="' . $latest_terms->bid() . '" name="bid" id="bid" class="required currency"/> ' : money($latest_terms->bid(), false) ?><span id="unit-div">/hr</span>
            </div>
            <?= $changed['bid'] ? $changed_text : '' ?>
          </div>
        <? elseif ( $latest_terms->isPerUnit() ) : ?>
          <div class="term-row bid-row <?= ($changed['bid'] || $changed['unit_name']) ? $changed_by : '' ?>">
            <div class="term-title">Rate:</div>
            <div class="term-value">
              <? $unit = isset($latest_terms->unit_name) ? $latest_terms->unit_name : 'unit' ?>
              <? if( $editting ) : ?>
                $ <input type="text" value="<?= $latest_terms->bid() ?>" name="bid" id="bid" class="required currency"/><span id="unit-div"> / <input maxlength="30" type="text" value="<?= $unit ?>" name="unit_name" id="unit_name"/></span>
              <? else : ?>
               <?= money($latest_terms->bid(), false) ?>/<?=$unit ?>
              <? endif ?>
            </div>
            <?= $changed['bid'] ? $changed_text : '' ?>
          </div>
        <? else : ?>
          <div class="term-row bid-row <?= $changed['bid'] ? $changed_by : '' ?>">
            <div class="term-title">Budget:</div>
            <div class="term-value">
              <?= $editting ? '$ <input type="text" value="' . $latest_terms->bid() . '" name="bid" id="bid" class="required currency" />' : money($latest_terms->bid(), false) ?>
            </div>
            <?= $changed['bid'] ? $changed_text : '' ?>
          </div>
        <? endif ?>
        <div class="term-row escrow-row <?= $changed['upfront_payment'] ? $changed_by : '' ?> <?= $latest_terms->isHourly() ? 'hidden' : '' ?>">
          <div class="term-title">Initial Escrow Deposit:</div>
          <div class="term-value">
            <? if( $editting ) : ?>
                $ <input type="text" value="<?= $latest_terms->isHourly() ? 0 : $latest_terms->upfront_payment ?>" class="currency" name="upfront_payment" id="upfront_payment"/>
                <span class="upfront-percent-container <?= $latest_terms->isFixed() ? '' : 'hidden' ?>">
                  or % <input type="text" value="<?= $latest_terms->isFixed() ? $latest_terms->upfrontPaymentPercent() : 0 ?>" name="upfront_percent" id="upfront_percent" class="digits flipIt"/>
                </span>
            <? else : ?>
             <?= $latest_terms->upfrontPayment() ?>
            <? endif ?>
            <?= zenhelp(false, 'This escrow deposit will be funded immediately upon being hired. <a href="http://hiretheworld.zendesk.com/entries/20957086-how-to-use-escrow-step-by-step-guide" target="_blank">More about escrow</a>.') ?>
          </div>
          <?= $changed['upfront_payment'] ? $changed_text : '' ?>
        </div>
        <div class="term-row <?= $changed['estimated_end_date'] ? $changed_by : '' ?>">
          <div class="term-title">Deadline:</div>
          <div class="term-value">
            <?= form_hidden('min_date', date('M j,Y', strtotime('+1 day'))) ?>
            <?= form_hidden('current_date', date('M j,Y', strtotime($latest_terms->estimated_end_date))) ?>
            <? $deadline = date('M j,Y', strtotime($latest_terms->estimated_end_date)) ?>
            <? if( $editting ) : ?>
              <input type="text" name="deadline" id="deadline" value="<?= $deadline ?>" />
            <? else : ?>
              <?=  $deadline ?>
            <? endif ?>
          </div>
          <?= $changed['estimated_end_date'] ? $changed_text : '' ?>
        </div>

        <div class="term-row timeline-row billing-btn <?= !$latest_terms->isHourly() || !$editting ? 'hidden' : '' ?>">
          <div class="term-title">
            Project Timeline:
            <? if( $this->auth_user->owns($job) ) : ?>
              <?= zenhelp(false, 'This will allow you to review your designer\'s work through regular screen-shots and text updates. Learn more about <a href="http://help.hiretheworld.com/entries/21429471-paying-hourly-virtual-office-step-by-step-guide">Project Timeline</a>.') ?>
            <? else : ?>
              <?= zenhelp(false, 'Project Timeline requires that applicants <a href="' . site_url('tools') . '" alt="Download Virtual Design Studio">download</a> and install the Virtual Design Studio application. Learn more about <a href="http://help.hiretheworld.com/entries/21429471-paying-hourly-virtual-office-step-by-step-guide">Project Timeline</a>.') ?>
            <? endif ?>
          </div>
          <div class="term-value">
            <input type="radio" name="auto-billing" id="standard" value="s" checked="checked" /><label for="standard">Standard Settings</label><?= zenhelp(false, contract_terms::$_TIMELINE_SETTINGS[1] . ' every 10 minutes.') ?>
            <input type="radio" name="auto-billing" id="custom" value="c" /><label for="custom">Custom Settings</label>
          </div>
        </div>

        <div id="autobilling-container" class="<?= $editting || !$latest_terms->isHourly() ? 'hidden' : '' ?>">
          <div class="term-row timeline-row <?= $changed['project_timeline'] ? $changed_by : '' ?>">
            <div class="term-title">Project Timeline Preference:</div>
            <div class="term-value">
              <? if( $editting ) : ?>
                <? $descriptions = $this->auth_user->owns($job) ? contract_terms::$_TIMELINE_DESCRIPTIONS_EMPLOYER : contract_terms:: $_TIMELINE_DESCRIPTIONS_FREELANCER ?>
                <? foreach( contract_terms::$_TIMELINE_SETTINGS as $val=>$name ) : ?>
                  <? // CANNOT TURN AUTOBILLING OFF FOR HOURLY JOBS // ?>
                  <? if($val == 0) continue; ?>
                  <input type="radio" class="not-required" value="<?= $val ?>" <?= $latest_terms->project_timeline == $val ? 'checked="checked"' : '' ?> id="timeline_<?= $val?>" name="project_timeline" /><label for="timeline_<?= $val ?>"><?= $name ?></label><?= zenhelp(false, $descriptions[$val]) ?><br />
                <? endforeach ?>
              <? else : ?>
                <?= contract_terms::$_TIMELINE_SETTINGS[$latest_terms->project_timeline] ?>
              <? endif ?>
            </div>
            <?= $changed['project_timeline'] ? $changed_text : '' ?>
          </div>

          <div class="term-row interval-row <?= $changed['interval'] ? $changed_by : '' ?> <?= !$latest_terms->isHourly() ? 'hidden' : '' ?>">
            <div class="term-title">Update Interval <?= $editting ? ' (in minutes):' : ':' ?></div>
            <div class="term-value">
              <? if( $editting ) : ?>
                <input type="text" name="interval" id="interval" maxlength="3" value="<?= round($latest_terms->interval / 60000, 0) ?>" />
              <? else : ?>
                <?= round($latest_terms->interval / 60000, 0) ?> minutes
              <? endif ?>
            </div>
            <?= $changed['interval'] ? $changed_text : '' ?>
          </div>
        </div>

        <? // THIS IS FOR INCLUDING THE COVER LETTER FORM IF EMPLOYER CONTACT HAS NOT BEEN MADE ?>
        <? $hired = ($application->is('hired') or $application->is('completed') or $application->is('finalized')); ?>
        <? if (!($application->allowMessage($this->auth_user) && !$hired) && ($application->provider_id == $this->auth_user->id)): ?>
          <div class="term-row">
            <div class="term-title">
                <?= form_label('Include a note:<br/><span class="char-count header-sm">1500</span><span class="header-sm"> characters left</span>', 'cover_letter') ?><br/>
            </div>
            <div class="term-value not-bold">
              <?= form_textarea('cover_letter', $application->cover_letter, 'id="cover_letter" class="char-count not-required" maxlength="1500"') ?>
              <div class="span-9 last">
                Important: <span class="red" >Do not</span> post contact information in your note.
                <?= zenhelp(false, 'To ensure a fair playing field for the rest of our community, please wait until the interview stage before sharing contact information. For more information, please check out our <a target="_blank" href="http://help.hiretheworld.com/entries/20247661-contractor-code-of-conduct" rel="guidelines">guidelines</a>.') ?>
              </div>
              <div class="last prepend-top">
                <div class="files span-9 last prepend-top">
                  <?= form_label('Attached File(s):') ?>
                  <?= zenhelp('attachment', 'Be sure to attach any documents, designs, or other files that demonstrate your abilities. Our employers are used to looking at applicant profiles, so there is no need to send a resume.') ?>
                  <div id="files-container">
                  <? foreach($application->coverLetterFiles() as $file): ?>
                    <div class="span-9 last file">
                      <a href="<?= site_url('files/get/').$file->id ?>" class="file" target="_blank"><?= $file->name ?></a>&nbsp;
                      <a href="#" class="file-remover" id="<?= $file->id?>">(-) Remove file</a>
                    </div>
                  <? endforeach  ?>
                  </div>
                  <?= form_upload('attachment', '', 'class="nosave not-required prepend-top"') ?><br />
                  <span class="hint span-9">
                    File size should be less than 50MB. Include any documents of samples that will support your application. Do not attach your resume as your profile is automatically forwarded to your potential employer.
                  </span>
                </div>
              </div>
            </div>
          </div>
        <? endif ?>

        <div class="term-row">
          <div class="term-title">Job Description:</div>
          <div class="term-value job-description"><?= $job->_html->description ?></div>
        </div>
        <? if( $job->deliverables ) : ?>
          <div class="term-row">
            <div class="term-title">Deliverables:</div>
            <div class="term-value job-deliverables"><?= $job->_html->deliverables ?></div>
          </div>
        <? endif ?>
        <? if( $editting ) : ?>
          <? /*
          <div class="term-row">
            <div class="term-title">Make Offer Good for:</div>
            <div class="term-value">
              <select name="good_for" id="good_for">
                <option value="7">7 days</option>
                <option value="14">2 weeks</option>
                <option value="21">3 weeks</option>
                <option value="30">1 month</option>
              </select>
            </div>
            <span class="expiry-note span-16">
              *Contract will begin automatically if the <?= $who ?> accepts within this time
            </span>
          </div>
          */ ?>
          <span class="expiry-note span-16">
            *Contract will begin automatically if the <?= $who ?> accepts this offer.
          </span>
        <? endif ?>
      </div>
  <? if( $editting ) : ?>
      <a class="action right send-btn" href="#">Send Offer</a>
    </form>
  <? else : ?>
    <? // Cannot cofirm your own offer // ?>
    <? if( $latest_terms->user_id != $this->auth_user->id ) : ?>
      <div class="confirm span-16">
        <form action="<?= site_url('freelance/applications/hire') ?>" method="post" id="payment-form">
          <? if( $this->auth_user->owns($job) ) : ?>
            <? // IF HOURLY AND NO UPFRONT PAYMENT AND EMPLOYER HAS NO PAYMENT METHODS // ?>
            <? if( $total == 0 && $latest_terms->isHourly() && count($employer->paymentMethods()) <= 0 ) : ?>
              <? $total = 10 ?>
            <? endif ?>
            <? if( $total > 0 ) : ?>
              <?= form_hidden('total', $total); ?>
              <?= $this->load->view('forms/payment_methods') ?>
              <br />
              <div class="append-top left span-15">
                <h2>Total: <span class="total"><?= money( $total ) ?></span></h2>
                If the freelancer accepts the contract, your credit card will be charged <span class="total"><?= money( $total ) ?></span>
                <? if( $latest_terms->isHourly() ) : ?> which can be used towards your first payment. <? else: ?>to put into the Escrow deposit. <? endif ?> <br /><br />
                By clicking "Confirm", you agree to the HiretheWorld <a href="#">terms of service</a>.
              </div>
            <? endif ?>
          <? endif ?>
          <? if ($latest_terms->isHourly()) : ?>
            <div class="first left prepend-top">
              <div class="left"><?= form_label('I agree to the <a href="http://help.hiretheworld.com/entries/21448273-payment-for-employers-using-project-timeline" title="Payment for Employers Using Project Timeline">Project timeline payment process</a>.', 'autobillok') ?></div>
              <div class="left"><?= form_checkbox('autobillok', '', false, 'class="required valign-bottom noqtip"') ?></div>
            </div>
          <? endif ?>
          <?= form_hidden('job_id', $job->id); ?>
          <?= form_hidden('application_id', $application->id); ?>
          <?= form_hidden('terms_id', $latest_terms->id); ?>
          <a class="action confirm-btn" href="#">Confirm</a>
        </form>
      </div>
    <? endif ?>
  <? endif ?>
    </div>
    <div class="span-20 contract-actions">
      <? if( $editting ) : ?>
        <? if( $this->auth_user->owns($job) ) : ?>
          <a href="<?= site_url('freelance/jobs/applicants/' . $job->id) ?>">Cancel</a>
        <? else : ?>
          <a href="<?= site_url('freelance/applications/view/' . $job->id ) ?>">Cancel</a>
        <? endif ?>
      <? else : ?>
        <? if( $latest_terms->user_id != $this->auth_user->id ) : ?>
          <? if( $this->auth_user->owns($job) ) : ?>
            <a href="<?= site_url('freelance/applications/reject/' . $application->id) ?>">Decline Offer</a>
          <? else : ?>
            <a href="<?= site_url('freelance/applications/declineJobOffer/' . $job->id) ?>">Decline Offer</a>
          <? endif ?>
          &nbsp;|&nbsp;<a href="<?= site_url('freelance/applications/negotiation/' . $application->id . '/1') ?>" >Counter Offer</a>
          &nbsp;|&nbsp;
          <? if( $this->auth_user->owns($job) ) : ?>
            <a href="<?= site_url('freelance/jobs/applicants/' . $job->id) ?>">Cancel</a>
          <? else : ?>
            <a href="<?= site_url('freelance/applications/view/' . $job->id ) ?>">Cancel</a>
          <? endif ?>
        <? endif ?>
      <? endif?>
    </div>
  </div>
</div>