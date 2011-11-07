<div id="contactInformation">
  <div id="header-yellow">
    <div class="container">
      <h1>Fill Out Your Personal Information</h1>
    </div>
  </div>
  <div id="content" class="container">
    <? if ( $this->auth_user->confirmed ): ?>
      <div class="portalBlock span-24">
        <div class="portalHeader">
          <h3>Email Address</h3>
        </div>
        <div class="portalContent">
          <?= form_open(site_url('users/changeEmail'), array('id'=>'email')) ?>
            <div class="span-24">
              <div class = "span-10 align-right bold">Current confirmed email:</div>
              <div><?= $this->auth_user->email_address ?></div>
            </div>
            <div class="span-24">
              <div class = "span-10 align-right bold">Change your email:</div>
              <div><?= form_input('email_address', $this->auth_user->email_address, 'class="span-7"') ?></div>
            </div>
            <div class="span-24">
              <div class = "span-10 align-right bold">Your HiretheWorld password:</div>
              <div><?= form_password('password', null, 'class="span-7"') ?></div>
            </div>
            <a href="#" class="action right append-bottom prepend-top">Change Email</a>
          <?= form_close() ?>
        </div>
      </div>
    <? endif ?>

    <?= form_open(site_url('users/processContact'), array('id'=>'contact-form')) ?>
      <div class="portalBlock span-24">
        <div class="portalHeader">
          <h3>Personal Information</h3>
        </div>
        <div class="portalContent">

            <? if ( $this->auth_user->hasRole('Client') ): ?>
            <div class="span-24">
              <div class = "span-10 align-right bold">Company Name: <span class="optional">(Optional)</span></div>
              <div>
                <?= form_input('company_name', $this->auth_user->company_name, 'class=" help span-7" maxlength = "50"'); ?>
                <div class="tooltip">If you do not have a company, please use your name.</div>
              </div>
            </div>
            <? endif ?>
            <div class="span-24">
              <div class = "span-10 align-right bold">First Name:</div>
              <div><?= form_input('first_name', $this->auth_user->first_name, 'class="span-7" maxlength ="125"') ?></div>
            </div>
            <div class="span-24">
            <div class = "span-10 align-right bold">Last Name:</div>
            <div><?= form_input('last_name', $this->auth_user->last_name, 'class="span-7" maxlength = "125"') ?></div>
            </div>
            <div class="span-24">
            <div class = "span-10 align-right bold">Country:</div>
            <div><?= form_dropdown('country_id', $countries, $this->auth_user->address()->country_id, 'class="required span-7"') ?></div>
            </div>
            <div class="span-24">
            <div class = "span-10 align-right bold">State / Province:</div>
            <div id="state-div">
              <? if ( $this->auth_user->address()->country()->code == 'CA' or $this->auth_user->address()->country()->code == 'US' ): ?>
                <?= form_dropdown('state', $provinces, $this->auth_user->address()->_html->state, 'class="required span-7"') ?>
              <? else: ?>
                <?= form_input('state', $this->auth_user->address()->state, 'class="span-7" maxlength = "50"') ?>
              <? endif ?>
            </div>
            </div>
            <div class="span-24">
            <div class = "span-10 align-right bold">Phone Number:</div>
              <?= form_input('country_code', $this->auth_user->address()->countryCode(), 'class="country-code required digits"') ?>
              <?= form_input('area_code', $this->auth_user->address()->areaCode(), 'class="area-code required digits"') ?>
              <?= form_input('number', $this->auth_user->address()->phoneNumber(), 'class="local-number required digits"') ?>
              <?= form_hidden('phone_number', $this->auth_user->address()->phone_number) ?>
            </div>
            <div class = "span-24">
              <div class="span-2 last prepend-10" id = "tooltip">(Country Code)</div>
              <div class="span-2 last " id = "tooltip">(Area Code)</div>
              <div class="span-4" id = "tooltip">(Dialing Number)</div>
            </div>

            <div class = "prepend-10 prepend-top append-bottom span-12" id = "privacy">HirediveWorld will not share your personal information. <br /> <a href="https://<?= $this->config->item('container_bucket') ?>.s3.amazonaws.com/static/privacy_policy.pdf" target="_blank">Preview Privacy Policy</a>
            <div>
          </div>
        </div>
      </div>
    </div>
    <div class="align-right append-bottom span-24">
      <a class="action" href="<?= site_url('users/profile/'.$this->auth_user->_uri->user_name) ?>">Cancel</a>
      <a class="btn-submit action" href="#">Save</a>
    </div>
    <?= form_hidden('redirect', $redirect) ?>
    <?= form_hidden('user_id', $this->auth_user->id) ?>
    <?= form_hidden('email_addr', $this->auth_user->email_address) ?>
    <?= form_close() ?>
  </div>
</div>
