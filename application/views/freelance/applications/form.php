<?
  $increment = $job->isHourly() ? 'hour' : ($job->isPerUnit() ? (is_null($job->unit_name) ? 'unit' : $job->unit_name) : '');
  $initial_bid = ($application->terms()->bid) ? $application->terms()->bid : $job->budget;
  $upfront_payment = ($application->terms()->upfront_payment) ? $application->terms()->upfront_payment : 0;

  $upfront_percent = ($upfront_payment / $initial_bid);
  $upfront_percent = ($upfront_percent < 0.1) ? 0.1 : $upfront_percent;
  $upfront_payment = $initial_bid * $upfront_percent;
  if ($upfront_payment < 10)
  {
    $upfront_payment = 10;
    $upfront_percent = ($upfront_payment / $initial_bid);
  }
?>
<div id="content" class="container">
  <? $this->applying = true ?>
  <? $this->load->view('freelance/jobs/header'); ?>

<ul id="tabs" class="buttons append-bottom dark-grey light-grey expander">
    <li class="first last" id="brief-button">
      <a href="#">View Project Details</a>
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
        <h3>Auto Billing Requirements</h3>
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
        <div class="span-6 last">
          <strong>
          <? if( $job->owner()->primaryPaymentMethod()->is('active') ): ?>
            <span class="green">Verified payment method</span>
          <? elseif( $job->owner()->primaryPaymentMethod()->is('inProgress') ): ?>
            <span class="blue">Payment method verification in progress</span>
          <? else: ?>
            <span class="red">No payment method</span>
          <? endif ?>
          </strong>
        </div>
        <div class="span-6 last prepend-top">
          <a href="<?= site_url('profile/'.$job->owner()->_uri->user_name) ?>" title="View Full Profile">View Full Profile</a>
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

  <div id="application" class="span-22 header-xlg">
    <h3>Your Application:</h3>
  </div>

  <form id="application" name="application" action="<?= site_url('freelance/applications/save/') ?>" method="post" enctype="multipart/form-data">
    <div id="job-type" class="hidden"><?= $job->type ?></div>
    <?= form_hidden('draft', 0) ?>
    <?= form_hidden('job_id', $job->id) ?>
    <?= form_hidden('application_id', $application->id) ?>
    <?= form_hidden('initial_bid', $initial_bid) ?>
    <?= form_hidden('htw-fee-percent', contract_terms::feeRate()) ?>
    <?= form_hidden('contact-complete', (int)$this->auth_user->hasCompleted('contact')) ?>
    <?= form_hidden('job-payment-tail', (!$job->isFixed() ? ' / '.$increment : '')) ?>

    <div class="span-24 last prepend-top append-bottom">
      <div class="span-6 align-right header-xlg">
        <?= form_label('Mark as an offer:', 'offer') ?>
      </div>
      <div class="span-7 last">
        <?= form_checkbox('offer', 'class="span-3"') ?>
        <?= zenhelp('offer', 'By marking this application as an offer, you will have to re confirm contract terms after the employer has agreed to your contract terms.') ?>
      </div>
    </div>
    <div class="span-24 last prepend-top append-bottom">
      <div class="span-6 align-right header-xlg">
        <?= form_label('Your Bid:', 'bid') ?>
      </div>
      <div class="span-7 last">
        <div class="dollar-sign">$</div><?= form_input('bid', format_number($initial_bid, 2), 'class="span-3 required currency"') ?><?= !$job->isFixed() ? '<span style="position: relative; top: 5px; left: -7px;"> per '.$increment.'</span>' : '' ?><span style = "color: red;"> *</span>
        <?= zenhelp('bid', 'Payment for jobs is open to negotiation. Feel free to bid an amount that makes sense for you.') ?>
      </div>
    </div>

    <div class="span-24 last">
      <strong class="span-6 align-right header-sm">- 10% HiretheWorld fee:</strong>
      <div class="span-6" id="htw-fee"><?= money(0)?></div>
    </div>
    <div class="span-20 prepend-2">
      <hr class="span-9"/>
    </div>
    <div class="span-24 last append-bottom">
      <strong class="span-6 align-right header-sm">Paid to you:</strong>
      <div class="span-6" id="paid-to-contractor"><?= money(0)?></div>
    </div>
    <div class="span-24 last prepend-top append-bottom">
      <div class="span-6 align-right header-xlg">
        <?= form_label('Initial Escrow Deposit:', 'upfront_percent') ?><br/>
      </div>
      <div class="span-12 last" >
        <? if ($job->isFixed()): ?>
          <?= form_input('upfront_percent', round($upfront_percent * 100), 'class="span-2 digits flipIt"') ?>
          <span class="span-1 header-xlg">%</span>
          <span class="span-1 header-xlg">or</span>
        <? else: ?>
          <? form_hidden('upfront_percent', 0) ?>
        <? endif ?>
        <span class="dollar-sign">$</span>
        <?= form_input('upfront_payment', format_number($upfront_payment, 2), 'class="span-3 currency"') ?><span style = "color: red;"> *</span>
        <?= zenhelp('deposit', 'Note: The deposit includes the 10% HTW fee. (A $10 deposit will make $9 available to you.)') ?>

        <span class="span-11 last hint">
          <? if ($job->isFixed()): ?>
            To help protect our community, all applications require a 10% (minimum $10) initial escrow deposit, though we recommend asking for up to 50% in escrow.
          <? else: ?>
            To help protect our community, all applications require a minimum $10 initial escrow deposit.
          <? endif ?>
          <a href="http://hiretheworld.zendesk.com/entries/20891853-what-is-an-upfront-escrow-deposit" target="_blank" class="noDecor">What is an initial escrow deposit?</a>
        </span>
      </div>
    </div>
    <div class="span-24 last prepend-top append-bottom">
      <div class="span-6 align-right header-xlg">
        <?= form_label('Estimated Delivery:', 'delivery') ?>
      </div>
      <div class="span-10 last htw-delivery">
        <?= form_dropdown('delivery', $deliveries, $application->terms()->delivery, 'class="span-7 required"') ?><span style = "color: red;"> *</span>
        <?= zenhelp('delivery', 'Consider the scope of this project as well as your commitments to other projects when selecting your estimated delivery timeline.') ?>
      </div>
    </div>

    <div class="span-24 last prepend-top">
      <div class="span-6 align-right header-xlg ">
        <?= form_label('Cover Letter:<br/><span class="char-count header-sm">1500</span><span class="header-sm"> characters left</span>', 'cover_letter') ?><br/>
      </div>
      <div class="span-11 last">
        <?= form_textarea('cover_letter', $application->cover_letter, 'id="cover_letter" class="required char-count" maxlength="1500"') ?>
      </div>
      <span style = "color: red;"> *</span>
      <?= zenhelp(false, 'Your cover letter is the first thing the employer will see so it\'s important to spend some quality time on it. Click <a href="http://hiretheworld.zendesk.com/entries/20693347-the-application">here</a> for additional tips on writing a cover letter.') ?>
      <br />
    </div>
    <div class="span-24 last">
      <div class="span-18 last right">
        Important: <span class="red" >Do not</span> post contact information in your cover letter.
        <?= zenhelp(false, 'To ensure a fair playing field for the rest of our community, please wait until the interview stage before sharing contact information. For more information, please check out our <a target="_blank" href="https://hiretheworld.zendesk.com/entries/20247661-contractor-code-of-conduct" rel="guidelines">guidelines</a>.') ?>
      </div>
    </div>

    <div class="span-24 last prepend-top">
      <div class="files prepend-6 span-11 last">
        <?= form_label('Attached File(s):') ?>
        <?= zenhelp('attachment', 'Be sure to attach any documents, designs, or other files that demonstrate your abilities. Our employers are used to looking at applicant profiles, so there is no need to send a resume.') ?>
        <br/>
        <div id="files-container">
        <? foreach($application->files() as $file): ?>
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
    <? if( !$this->auth_user->hasCompleted('contact') ): ?>
      <div id="account-info" class="span-24 last prepend-top frame grey align-center">
        <div class="prepend-1 span-18">
          <h3>We need a little extra information since this is your first project application.</h3>
          <? if( !$this->auth_user->loggedIn() ): ?>
            <br/><h3>Already have a HiretheWorld account? <a href="<?= site_url('/users/login') ?>">Login here.</a></h3>
          <? endif ?>
        </div>
        <div class="span-20 right prepend-top align-center">
          <? $this->load->view('forms/registration'); ?>
        </div>
        <div class="hint prepend-2 span-16 append-bottom">
          This information will only be used by HiretheWorld staff and will not be shared with third parties. Click to view our <a href="http://hiretheworld.zendesk.com/entries/20691726-what-is-hiretheworld-s-privacy-policy" target="_blank">Privacy Policy</a>.
        </div>
      </div>
    <? endif ?>
    <? if( $application->is('draft') ): ?>
    <div class="prepend-4 span-13 align-left prepend-top append-bottom">
      <a href="<?= site_url('freelance/applications/deleteDraft/'.$job->id) ?>" class="action link withdraw small span-3">Delete Draft</a>
    <? else: ?>
    <div class="prepend-8 span-9 align-left prepend-top append-bottom">
    <? endif ?>
      <a href="#" class="btn-submit action right confirm" id="submit">Apply</a>
      <? if( $this->auth_user->loggedIn() ): ?>
       <a href="#" class="action multi-click right save silver" id="save-for-later">Save for later</a>
      <? endif ?>
    </div>
  </form>
</div>
</div>
