<form class = "span-19 last" id = "setting-form" action = "<?= site_url('settings/saveSetting') ?>" method="post" enctype="multipart/form-data">
  <?= form_hidden('user_id', $this->auth_user->id) ?>
  <div class="span-19 header-xlg">Personal Information</div>
  <div class = "span-19">
    HiretheWorld will not share your personal information. Read our <a href = "http://hiretheworld.zendesk.com/entries/20691726-what-is-hiretheworld-s-privacy-policy" target="_blank">Privacy Policy.</a>
  </div>

  <? if( !$this->auth_user->hasRole('Client') || ($this->auth_user->hasRole('Client') && $this->dt_user->numberOfContests('client', 'Moderation') == 0 )): ?>
    <? if ( $this->auth_user->hasRole('Client') ): ?>
      <div class = "span-19 last prepend-top ">
        <?= form_label('Company Name (optional):', 'company_name') ?>
        <?= form_input('company_name', $this->auth_user->company_name, 'maxlength = "50"') ?>
      </div>
    <? endif ?>
    <? if ($this->auth_user->hasAdmin() || ($this->auth_user->countAliases() <= 1)): ?>
      <div class = "span-19 last prepend-top ">
        <?= form_label('Username:', 'user_name') ?>
        <?= form_input('user_name', $this->auth_user->user_name, 'maxlength = "25"') ?>
        <?= zenhelp(false, "You will only be able to change your username once.  Please choose carefully.") ?>
      </div>
    <? endif ?>
    <div class = "span-19 last prepend-top">
      <?= form_label('First Name:', 'first_name') ?>
      <?= form_input('first_name', $this->auth_user->first_name, 'maxlength = "50"') ?>
    </div>
    <div class = "span-19 last prepend-top">
      <?= form_label('Last Name:', 'last_name') ?>
      <?= form_input('last_name', $this->auth_user->last_name, 'maxlength = "50"') ?>
    </div>
    <div class = "span-19 last prepend-top">
      <?= form_label('Country:', 'country_id') ?>
      <?= form_dropdown_with_separator('country_id', $countries, $this->auth_user->address()->country_id, 'class="required span-5"') ?>
    </div>

    <div class = "span-19 last prepend-top">
      <?= form_label('State / Province:', 'state') ?>
      <div id = "state-div">
      <? if ( $this->auth_user->address()->country()->exists() ): ?>
        <? if ( $this->auth_user->address()->country()->code == 'CA' or $this->auth_user->address()->country()->code == 'US' ): ?>
          <?= form_dropdown('state', $provinces, $this->auth_user->address()->_html->state, 'class="required span-5"') ?>
        <? else: ?>
         <?= form_input('state', $this->auth_user->address()->state, 'class="span-5"') ?>
        <? endif ?>
      <? else: ?>
        <?= form_dropdown('state', array('Select One ...'), null, 'class="required span-5"') ?>
      <? endif ?>
      </div>
    </div>

    <div class = "span-19 last prepend-top">
      <?= form_label('Phone Number:', 'country_code') ?>
      <?= form_input('country_code', $this->auth_user->address()->countryCode(), 'class="country-code required digits"') ?>
      <?= form_input('area_code', $this->auth_user->address()->areaCode(), 'class="area-code required digits"') ?>
      <?= form_input('number', $this->auth_user->address()->phoneNumber(), 'class="local-number required digits"') ?>
      <?= form_hidden('phone_number', $this->auth_user->address()->phone_number) ?>
    </div>
    <div class = "span-14 last prepend-5">
      <span class="hint" id = "tooltip">(Country Code)</span>
      <span class="hint" id = "tooltip">(Area Code)</span>
      <span class="hint prepend-quarter" id = "tooltip">(Dialing Number)</span>
    </div>
  <? else: ?>
    <?= form_hidden('company_name', $this->auth_user->company_name) ?>
    <?= form_hidden('user_name', $this->auth_user->user_name) ?>
    <?= form_hidden('first_name', $this->auth_user->first_name) ?>
    <?= form_hidden('last_name', $this->auth_user->last_name) ?>
    <?= form_hidden('country_id', $this->auth_user->address()->country_id) ?>
    <?= form_hidden('state', $this->auth_user->address()->coustatentry_id) ?>
    <?= form_hidden('phone_number', $this->auth_user->address()->phone_number) ?>
  <? endif ?>

  <div class = "span-19 last prepend-top">
    <?= form_label('Email Address:', '') ?>
    <span id="email-address">
      <?= $this->auth_user->email_address?>
      &nbsp;(<a id="change-email" href="#">Change</a>)
    </span>
  </div>

  <div class = "avatar-container span-19 last prepend-top append-bottom">
    <?= form_label('Avatar:', '') ?>
    <div class = "span-13 last">
      <img src = "<?= $this->auth_user->avatar() ?>" ><br />
      <?= form_upload('image') ?><br />
      <div class = "hint">Hint: Uploading square images will look best!</div>
    </div>
  </div>

  <? if(isset($this->auth_user->first_name)): ?>
    <div class = "span-19 last">
      <?= form_label('Show Real Name:', 'show_name') ?>
      <?= form_checkbox(array( 'id' => 'show_name', 'name' => 'show_name', 'checked' => (bool)$this->auth_user->show_name, 'value' => '1' )) ?>
      <span id="show-name">Display my real name when people view my profile</span>
    </div>
  <? endif ?>


  <div class="span-19 last">
    <?= form_label('Private Profle:', 'private') ?>
    <?= form_checkbox(array( 'id' => 'private', 'name' => 'private', 'checked' => (bool)$this->auth_user->isPrivate(), 'value' => '1' )) ?>
    <span id="private-profile">Hide my profile from Browse Designers, logged out users and<br/> search engines (like Google).</span>
  </div>

  <div class="span-16 prepend-3 last prepend-top">
    If you want to deactivate your account, <a href="<?= site_url('settings/deactivate/') ?>" title="dactivate your account" id="deactivate-link" />click here.</a>
    <div class="hide" id="deactivation-content">
      <h1 style="font-weight: bold; font-size: 20px;">Are you sure you want to close your account permanently?</h1>
      <p>Deactivating your account will have the following effects:</p>
      <ul>
        <li>You will immediately be logged out of HiretheWorld</li>
        <li>You will no longer be able to participate in design contests</li>
        <li>You will no longer receive email updates from us</li>
      </ul>
    </div>
  </div>


  <hr class="span-14 prepend-1 prepend-top" />
  <div class="span-9 prepend-half">&nbsp</div>
    <a href="#" class="action span-3" id = "btn-setting-save">Save Settings</a>
  </form>
