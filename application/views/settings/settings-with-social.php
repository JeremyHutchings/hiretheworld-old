<form class = "span-19 last" id = "setting-form" action = "<?= site_url('settings/saveSetting') ?>" method="post" enctype="multipart/form-data">
  <?= form_hidden('user_id', $this->auth_user->id) ?>
  <div class="span-19 header-xlg">Personal Information</div>
  <div class = "span-19">
    HiretheWorld will not share your personal information. Read our <a href = "http://hiretheworld.zendesk.com/entries/20691726-what-is-hiretheworld-s-privacy-policy" target="_blank">Privacy Policy.</a>
  </div>

  <? if ( $this->auth_user->hasRole('Client') ): ?>
  <div class = "span-19 last prepend-top ">
    <?= form_label('Company Name (optional):', 'company_name') ?>
    <?= form_input('company_name', $this->auth_user->company_name, 'maxlength = "50"') ?>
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


  <div class = "span-19 last">
    <?= form_label('Private Profle:', 'private') ?>
    <?= form_checkbox(array( 'id' => 'private', 'name' => 'private', 'checked' => (bool)$this->auth_user->isPrivate(), 'value' => '1' )) ?>
    <span id="private-profile">Don't show my profile in Browse</span>
  </div>

  <hr class="span-14 prepend-1 prepend-top" />

  <div class="span-19 header-xlg">Twitter and Facebook Accounts</div>
  <div class="span-19 prepend-top">
    <span class = "span-7">
    <? if( $this->auth_user->isConnected('facebook') ): ?>
      Connected as <?= $this->facebook->name() ?><img src="<?= $this->facebook->picture() ?>" alt="avatar" />
      <br />
      <a href="<?= $this->facebook->getLogoutUrl() ?>">Disconnect from Facebook</a>
    <? else: ?>
      <a href="<?= $this->facebook->login_url() ?>">
        <img src="<?= site_url('/application/images/facebook-connect.png')?>">
      </a>
    <? endif ?>
    </span>
    <span class = "span-7">
    <? if( $this->auth_user->isConnected('twitter') ): ?>
      Connected as <?= $this->twitter->user( $this->auth_user )->name ?><img src="<?= $this->twitter->user( $this->auth_user )->profile_image_url_https ?>" alt="avatar" />
      <br />
      <a href="<?= site_url('settings/?twitter_logout=1') ?>">Disconnect from Twitter</a>
    <? else: ?>
      <a href="<?= $this->twitter->login_url() ?>">
        <img src="<?= site_url('application/images/twitter-connect.png') ?>" alt="Connect to Twitter" />
      </a>
    <? endif ?>
    </span>
  </div>
  <div class = "span-19 last prepend-top">
    <div class = "prepend-third span-15 bold">Auto-share the following actions:</div>
    <div class = "prepend-1 span-13" id = "connect">
      <? foreach($notifications as $key => $value): ?>
        <div class = "span-13">
          <?= form_checkbox(array('id' => 'sharing_'.$key, 'name' => 'sharings[]', 'value'=>$key, 'checked' => $this->auth_user->shares($key))) ?>
          <?= form_label($value['shareable'], 'sharing_'.$key) ?>
        </div>
      <? endforeach ?>
    </div>
  </div>

  <hr class="span-14 prepend-1 prepend-top" />
  <div class="span-9 prepend-half">&nbsp</div>
    <a href="#" class="action span-3" id = "btn-setting-save">Save Settings</a>
  </form>
