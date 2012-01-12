<div id="content" class="container">
  <? $this->applying = true ?>
  <? $this->load->view('freelance/jobs/header'); ?>

  <div class="span-22 append-bottom header-xlg">
    Your Application to <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>"><?= $job->_html->title?></a>:
  </div>
  <div class="span-6 align-right header-xlg">Job Posting:</div>
  <div class="span-11 last">
    <?= nl2br(excerpt($job->_html->description, 300)) ?>
    <? if(strlen($job->_html->description) > 300): ?>
      ...<a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>">more</a>
    <? endif ?>
  </div>

  <form id="application" name="application" action="<?= site_url('freelance/applications/save/') ?>" method="post" enctype="multipart/form-data">
    <? $increment = $job->isHourly() ? 'hour' : ($job->isPerUnit() ? (is_null($job->unit_name) ? 'unit' : $job->unit_name) : '') ?>

    <?= form_hidden('draft', 0) ?>
    <?= form_hidden('job_id', $job->id) ?>
    <?= form_hidden('upfront_payment', '', 'class="forget"') ?>
    <?= form_hidden('htw-fee-percent', contract_terms::feeRate()) ?>
    <?= form_hidden('contact-complete', (int)$this->auth_user->hasCompleted('contact')) ?>
    <?= form_hidden('job-payment-tail', (!$job->isFixed() ? ' / '.$increment : '')) ?>

    <div class="span-24 last prepend-top append-bottom">
      <div class="span-6 align-right header-xlg">
        <?= form_label('Your Bid:', 'bid') ?>
      </div>
      <div class="span-7 last">
        <div class="dollar-sign">$</div><?= form_input('bid', format_number(($application->terms()->bid) ? $application->terms()->bid : $job->budget, 2), 'class="span-3 required currency"') ?><?= !$job->isFixed() ? '<span style="position: relative; top: 5px; left: -7px;"> per '.$increment.'</span>' : '' ?><span style = "color: red;"> *</span>
      </div>
      <div id="bid-help" class="zenhelp">
        <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
        <div class="hidden zenhelp-content">Payment for jobs is open to negotiation. Feel free to bid an amount that makes sense for you.</div>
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
    <? if( $job->isFixed() ): ?>
      <div class="span-24 last prepend-top append-bottom">
        <div class="span-6 align-right header-xlg">
          <?= form_label('Upfront Payment:', 'upfront_percent') ?><br/>
          <span class="header-lg">(optional)</span>
        </div>
        <div class="span-12 last" >
          <?= form_input('upfront_percent', $application->terms()->upfrontPaymentPercent(), 'class="span-2 digits"') ?><div class="span-1 header-xlg">%</div>
          <span class="dollar-sign">or $</span><?= form_input('upfront_payment', $application->terms()->upfront_payment, 'class="span-3 currency"') ?>
          <br />
          <span class="span-6 last hint">
            You can limit your risk by requiring an upfront payment. <a href="http://hiretheworld.zendesk.com/entries/20106157-what-is-an-upfront-payment" target="_blank" class="noDecor">What is an upfront payment?</a>
          </span>
        </div>
      </div>
    <? endif ?>
    <div class="span-24 last prepend-top append-bottom">
      <div class="span-6 align-right header-xlg">
        <?= form_label('Estimated Delivery:', 'delivery') ?>
      </div>
      <div class="span-10 last htw-delivery">
        <?= form_dropdown('delivery', $deliveries, $application->terms()->delivery, 'class="span-7 required"') ?><span style = "color: red;"> *</span>
      </div>
      <div id="delivery-help" class="zenhelp">
        <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
        <div class="hidden zenhelp-content">Consider the scope of this project as well as your commitments to other projects when selecting your estimated delivery timeline.</div>
      </div>
    </div>


    <div class="span-24 last prepend-top">
      <div class="span-6 align-right header-xlg ">
        <?= form_label('Cover Letter:<br/><span class="char-count header-sm">1500</span><span class="header-sm"> characters left</span>','cover_letter') ?><br/>
      </div>
      <div class="span-11 last">
        <?= form_textarea('cover_letter', set_value('cover_letter', $application->cover_letter), 'id="cover_letter" class="required char-count help" maxlength="1500"') ?>
      </div>

      <div class="tooltip">
        <ul>
          <li>Answer any specific questions given by the employer</li>
          <li>Be professional and concise. There is no room for spelling mistakes.</li>
          <li>Do not use a template cover letter this usually will not lead to an interview.</li>
          <li>Do not include your contact information (email address, chat ID etc.) This violates HiretheWorld's user policy and you can transfer contact info during the interview phase</li>
        </ul>
      </div>
      <span style = "color: red;"> *</span>
      <div id="letter-help" class="zenhelp">
        <a href="http://hiretheworld.zendesk.com/entries/20693347-the-application" >
        <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
        <div class="hidden zenhelp-content">Your cover letter is the first thing the employer will see so it’s important to spend some quality time on it. Click here for additional tips on writing a cover letter.  </div>
        </a>
      </div>
    </div>

    <div class="span-24 last prepend-top">
      <div class="span-6 align-right header-xlg">
        <?= form_label('Attachment:', 'attachment') ?>
      </div>
      <div class="span-10 last">
        <?= form_upload('attachment') ?>
        <span class="hint span-11">
          File size should be less than 50MB. Include any documents of samples that will support your application. Do not attach your resume as your profile is automatically forwarded to your potential employer.
        </span>
      </div>
      <div id="attachment-help" class="zenhelp">
        <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
        <div class="hidden zenhelp-content">Be sure to attach any documents, designs, or other files that demonstrate your abilities. Our employers are used to looking at applicant profiles, so there is no need to send a resume.</div>
      </div>
    </div>
    <? if( !$this->auth_user->hasCompleted('contact') ): ?>
      <div id="account-info" class="span-24 last prepend-top frame grey align-center">
        <div class="prepend-1 span-18">
          <h3>We need a little extra information since this is your first job application.</h3>
          <? if( !$this->auth_user->loggedIn() ): ?>
            <br/><h3>Already have a HiretheWorld account? <a href="<?= site_url('/users/login') ?>">Login here.</a></h3>
          <? endif ?>
        </div>
        <? $this->load->view('users/registration-widget'); ?>
        <div class="hint prepend-2 span-16 append-bottom">
          This information will only be used by HiretheWorld staff and will not be shared with third parties. Click to view our <a href="http://hiretheworld.zendesk.com/entries/20691726-what-is-hiretheworld-s-privacy-policy" target="_blank">Privacy Policy</a>.
        </div>
      </div>
    <? endif ?>
    <? if( $application->is('draft') ): ?>
    <div class="prepend-4 span-13 align-left prepend-top append-bottom">
      <a href="<?= site_url('freelance/applications/withdraw/'.$job->id) ?>" class="action link withdraw small span-3">Delete Draft</a>
    <? else: ?>
    <div class="prepend-8 span-9 align-left prepend-top append-bottom">
    <? endif ?>
    <? if( $this->auth_user->loggedIn() ): ?>
      <a href="#" class="action save silver" id="save-for-later">Save for later</a>
    <? endif ?>
      <a href="#" class="btn-submit action right confirm" id="submit">Apply to this Job</a>
    </div>
  </form>
</div>
