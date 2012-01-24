<div id="account-info">
  <?= form_hidden('save_user_info', '1') ?>
  <? if (!$this->auth_user->loggedIn()): ?>
    <div class="span-14 prepend-top">
      <?= form_label('First Name:', 'first_name') ?>
      <?= form_input( array('name'=>'first_name', 'value'=>set_value('first_name'), 'id'=>'first_name', 'class'=>'nosave'), $this->auth_user->first_name ) ?>
      <span style = "color: red;"> *</span>
    </div>

    <div class="span-14 prepend-top">
      <?= form_label('Last Name:', 'last_name') ?>
      <?= form_input( array('name'=>'last_name', 'value'=>set_value('last_name'), 'id'=>'last_name', 'class'=>'nosave'), $this->auth_user->last_name ) ?>
      <span style = "color: red;"> *</span>
    </div>

      <div class="span-14 prepend-top">
        <?= form_label('Email:', 'email') ?>
        <?= form_input( array('name'=>'email', 'value'=>set_value('email'), 'class'=>'cc-info nosave', 'id'=>'email') ) ?>
        <span style = "color: red;"> *</span>
      </div>

      <div class="span-14 prepend-top">
        <?= form_label('Username:', 'user_name') ?>
        <?= form_input('user_name', set_value('user_name'), 'class="nosave" id="user_name" maxlength="20"') ?>
        <span style = "color: red;"> *</span>
      </div>

      <div class="span-14 prepend-top">
        <?= form_label('Password:', 'password') ?>
        <?= form_password('password', '', 'class="required nosave" id="password"') ?>
        <span style = "color: red;"> *</span>
      </div>

      <div class="span-14 prepend-top">
        <?= form_label('Retype Password:', 'confirm_password') ?>
        <?= form_password('confirm_password', '', 'class="nosave" id="confirm_password"') ?>
        <span style = "color: red;"> *</span>
      </div>

    <div class="span-14 prepend-top">
      <? $countryCode = $this->auth_user->address()->country()->code; ?>
      <?= form_label('Country:', 'countryCode') ?>
      <?= form_dropdown( 'countryCode', $countries, $countryCode, 'class="required nosave cc-info" id="countryCode"') ?>
      <span style = "color: red;"> *</span>
    </div>
    <div class="span-14 prepend-top">
      <?= form_label('State / Province:', 'state') ?>
      <div id="state-div">
      <? if( $countryCode == 'CA' or $countryCode == 'US' ): ?>
        <?= form_dropdown('state', $provinces, $this->auth_user->address()->state, 'class="required cc-info"') ?>
        <span style = "color: red;"> *</span>
      <? else: ?>
        <?= form_input('state', $this->auth_user->address()->state, 'class="cc-info"') ?>
      <? endif ?>
      </div>
    </div>

    <div class="span-14 prepend-top">
      <?= form_label('Phone Number:', 'country_code') ?></th>
      <?= form_input('country_code', $this->auth_user->address()->countryCode(), 'class="country-code digits nosave" id="country_code"') ?>
      <?= form_input('area_code', $this->auth_user->address()->areaCode(), 'class="area-code digits nosave" id="area_code"') ?>
      <?= form_input('number', $this->auth_user->address()->phoneNumber(), 'class="local-number digits nosave" id="number"') ?>
      <?= form_hidden('phone', $this->auth_user->address()->phone_number) ?>
      <span style = "color: red;"> *</span>
    </div>
    <div class="prepend-5 span-15">
      <div class="country-code hint">(Country Code)</div>
      <div class="area-code hint">(Area Code)</div>
      <div class="local-number hint">(Dialing Number)</div>
    </div>
      <div class="span-14 recaptcha">
        <?= $captcha ?>
      </div>
  <? else: ?>

  <? if(is_null($this->auth_user->first_name)): ?>
    <div class="span-14 prepend-top">
      <?= form_label('First Name:', 'first_name') ?>
      <?= form_input( array('name'=>'first_name', 'value'=>set_value('first_name'), 'id'=>'first_name', 'class'=>'nosave'), $this->auth_user->first_name ) ?>
      <span style = "color: red;"> *</span>
    </div>
  <? endif ?>

  <? if(is_null($this->auth_user->last_name)): ?>
    <div class="span-14 prepend-top">
      <?= form_label('Last Name:', 'last_name') ?>
      <?= form_input( array('name'=>'last_name', 'value'=>set_value('last_name'), 'id'=>'last_name', 'class'=>'nosave'), $this->auth_user->last_name ) ?>
      <span style = "color: red;"> *</span>
    </div>
  <? endif ?>

  <? if(is_null($this->auth_user->address()->country()->code) or is_null($this->auth_user->address()->state)): ?>
    <div class="span-14 prepend-top">
      <? $countryCode = $this->auth_user->address()->country()->code; ?>
      <?= form_label('Country:', 'countryCode') ?>
      <?= form_dropdown( 'countryCode', $countries, $countryCode, 'class="required nosave cc-info" id="countryCode"') ?>
      <span style = "color: red;"> *</span>
    </div>

    <div class="span-14 prepend-top">
      <?= form_label('State / Province:', 'state') ?>
      <div id="state-div">
      <? if( $countryCode == 'CA' or $countryCode == 'US' ): ?>
        <?= form_dropdown('state', $provinces, $this->auth_user->address()->state, 'class="required cc-info"') ?>
        <span style = "color: red;"> *</span>
      <? else: ?>
        <?= form_input('state', $this->auth_user->address()->state, 'class="cc-info"') ?>
      <? endif ?>
      </div>
    </div>
  <? endif ?>

  <? if(is_null($this->auth_user->address()->countryCode()) or is_null($this->auth_user->address()->areaCode()) or is_null($this->auth_user->address()->phone_number)): ?>
    <div class="span-14 prepend-top">
      <?= form_label('Phone Number:', 'country_code') ?></th>
      <?= form_input('country_code', $this->auth_user->address()->countryCode(), 'class="country-code digits nosave" id="country_code"') ?>
      <?= form_input('area_code', $this->auth_user->address()->areaCode(), 'class="area-code digits nosave" id="area_code"') ?>
      <?= form_input('number', $this->auth_user->address()->phoneNumber(), 'class="local-number digits nosave" id="number"') ?>
      <?= form_hidden('phone', $this->auth_user->address()->phone_number) ?>
      <span style = "color: red;"> *</span>
    </div>
    <div class="prepend-5 span-15">
      <div class="country-code hint">(Country Code)</div>
      <div class="area-code hint">(Area Code)</div>
      <div class="local-number hint">(Dialing Number)</div>
    </div>
  <? endif ?>

  <? endif ?>
</div>
