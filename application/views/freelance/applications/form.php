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
    <? if( $this->application->is('ready') and !$this->auth_user->hasCompleted('email') ): ?>
    <?= form_hidden('show-email-popup', 1) ?>
    <? endif ?>
    <?= form_hidden('job_id', $job->id) ?>
    <?= form_hidden('upfront_payment', '', 'class="forget"') ?>
    <?= form_hidden('htw-fee-percent', contract_terms::feeRate()) ?>
    <?= form_hidden('contact-complete', (int)$this->auth_user->hasCompleted('contact')) ?>
    <?= form_hidden('email-confirm', (int)$this->auth_user->hasCompleted('email')) ?>
    <?= form_hidden('job-payment-tail', (!$job->isFixed() ? ' / '.$increment : '')) ?>

    <div class="span-24 last prepend-top append-bottom">
      <div class="span-6 align-right header-xlg">
        <?= form_label('Your Bid:', 'bid') ?>
      </div>
      <div class="span-7 last">
        <div class="dollar-sign">$</div><?= form_input('bid', format_number(($application->terms()->bid) ? $application->terms()->bid : $job->budget, 2), 'class="span-3 required number"') ?><?= !$job->isFixed() ? '<span style="position: relative; top: 5px; left: -7px;"> per '.$increment.'</span>' : '' ?><span style = "color: red;"> *</span>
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
          <span class="dollar-sign">or $</span><?= form_input('upfront_payment', $application->terms()->upfront_payment, 'class="span-3 number"') ?>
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
    </div>

    <div class="span-24 last prepend-top">
      <div class="span-6 align-right header-xlg ">
        <?= form_label('Cover Letter:<br/><span class="char-count header-sm">1500</span><span class="header-sm"> characters left</span>','cover_letter') ?><br/>
      </div>
      <div class="span-11 last">
        <?= form_textarea('cover_letter', $application->cover_letter, 'id="cover_letter" class="required char-count help" maxlength="1500"') ?>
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
    </div>

    <? if( !$this->auth_user->hasCompleted('contact') ) : ?>
      <?= form_hidden('save_user_info', '1') ?>
      <div id="account-info" class="span-24 last prepend-top frame grey align-center">
        <div class="prepend-1 span-18">
          <h3>We need a little extra information since this is your first job application.</h3>
          <? if( !$this->auth_user->loggedIn() ): ?>
            <br/><h3>Already have a HiretheWorld account? <a href="<?= site_url('/users/login') ?>">Login here.</a></h3>
          <? endif ?>
        </div>

        <div class="span-14 prepend-top">
          <?= form_label('First Name:', 'first_name') ?>
          <?= form_input( array('name'=>'first_name', 'id'=>'first_name', 'class'=>'required account-info nosave'), $this->auth_user->first_name ) ?>
          <span style = "color: red;"> *</span>
        </div>

        <div class="span-14 prepend-top">
          <?= form_label('Last Name:', 'last_name') ?>
          <?= form_input( array('name'=>'last_name', 'id'=>'last_name', 'class'=>'required account-info nosave'), $this->auth_user->last_name ) ?>
          <span style = "color: red;"> *</span>
        </div>

        <? if( !$this->auth_user->loggedIn() ): ?>
          <div class="span-14 prepend-top">
            <?= form_label('Email:', 'email') ?>
            <?= form_input( array('name'=>'email', 'class'=>'required account-info cc-info email nosave', 'id'=>'email') ) ?>
            <span style = "color: red;"> *</span>
          </div>

          <div class="span-14 prepend-top">
            <?= form_label('Username:', 'user_name') ?>
            <?= form_input('user_name', '', 'class="required account-info nosave" id="user_name" maxlength="20"') ?>
            <span style = "color: red;"> *</span>
          </div>

          <div class="span-14 prepend-top">
            <?= form_label('Password:', 'password') ?>
            <?= form_password('password', '', 'class="required account-info nosave" id="password"') ?>
            <span style = "color: red;"> *</span>
          </div>

          <div class="span-14 prepend-top">
            <?= form_label('Retype Password:', 'confirm_password') ?>
            <?= form_password('confirm_password', '', 'class="required nosave" id="confirm_password"') ?>
            <span style = "color: red;"> *</span>
          </div>
        <? endif ?>

        <div class="span-14 prepend-top">
          <? $countryCode = $this->auth_user->address()->country()->code; ?>
          <?= form_label('Country:', 'countryCode') ?>
          <?= form_dropdown( 'countryCode', $countries, $countryCode, 'class="required nosave account-info cc-info" id="countryCode"') ?>
          <span style = "color: red;"> *</span>
        </div>
        <div class="span-14 prepend-top">
          <?= form_label('State / Province:', 'state') ?>
          <div id="state-div">
          <? if( $countryCode == 'CA' or $countryCode == 'US' ): ?>
            <?= form_dropdown('state', $provinces, $this->auth_user->address()->state, 'class="required account-info cc-info"') ?>
            <span style = "color: red;"> *</span>
          <? else: ?>
            <?= form_input('state', $this->auth_user->address()->state, 'class="account-info cc-info"') ?>
          <? endif ?>
          </div>
        </div>

        <div class="span-14 prepend-top">
          <?= form_label('Phone Number:', 'country_code') ?></th>
          <?= form_input('country_code', $this->auth_user->address()->countryCode(), 'class="country-code digits nosave required" id="country_code"') ?>
          <?= form_input('area_code', $this->auth_user->address()->areaCode(), 'class="area-code digits nosave required" id="area_code"') ?>
          <?= form_input('number', $this->auth_user->address()->phoneNumber(), 'class="local-number digits nosave required" id="number"') ?>
          <?= form_hidden('phone', $this->auth_user->address()->phone_number) ?>
          <span style = "color: red;"> *</span>
        </div>
        <div class="prepend-5 span-15 append-bottom">
          <div class="country-code hint">(Country Code)</div>
          <div class="area-code hint">(Area Code)</div>
          <div class="local-number hint">(Dialing Number)</div>
        </div>
        <div class="hint prepend-2 span-15 append-bottom">
          We will only contact you when needed to make sure your application is successful. Check out our <a href="http://hiretheworld.zendesk.com/entries/20691726-what-is-hiretheworld-s-privacy-policy" target="_blank">Privacy Policy</a>.        </div>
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
