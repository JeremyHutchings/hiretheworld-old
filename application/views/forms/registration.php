<?
  $country = set_value('registration_countryCode');
  $province = set_value('registration_state');
  if(empty($province))
    $province = set_value('registration_provinceCode');

  if(!empty($country))
    $provinces = $this->province->getByCountryCode($country);
  else
    $provinces = array();

  if(!empty($provinces))
    $provinces = prepare_for_dropdown($provinces, 'name', 'code');
?>

<div class="registration-form span-13 container">
  <? if( !$this->auth_user->loggedIn() || !$this->auth_user->address()->country()->exists() || empty($this->auth_user->address()->phone_number) || empty($this->auth_user->first_name) || empty($this->auth_user->last_name)): ?>
    <? if(!isset($captcha)): ?>
      <div class="append-bottom">
        <h2> Account Information:</h2>
      </div>
    <? endif ?>

    <?= form_hidden('save_user_info', '1') ?>
    <div class="span-13 append-bottom different_billing hidden">
      <div class="span-11 left first align-right">
        <?= form_label('My account address is different from my billing address:', 'different_billing') ?>
      </div>
      <div class="span-1 last">
        <?= form_checkbox( array('name'=>'different_billing', 'value' => 'true', 'id' => 'different_billing') ) ?>
      </div>
    </div>

    <div class="span-12 prepend-top append-bottom add-credit-card-info">
      <?= form_label('First Name', 'first_name') ?>
      <?= form_input( array('name'=>'first_name', 'value' => set_value('first_name', $this->auth_user->first_name), 'class'=>'required account-info nosave') ) ?>
    </div>
    <div class="span-12 append-bottom add-credit-card-info">
      <?= form_label('Last Name', 'last_name') ?>
      <?= form_input( array('name'=>'last_name', 'value' => set_value('last_name', $this->auth_user->last_name), 'class'=>'required account-info nosave') ) ?>
    </div>

    <? if( !$this->auth_user->loggedIn()) : ?>
      <div class="span-12 append-bottom">
        <?= form_label('Email', 'email') ?>
        <?= form_input( array('name'=>'email', 'value' => set_value('email'), 'class'=>'required account-info email nosave', 'id'=>'email') ) ?>
      </div>

      <div class="span-12 append-bottom">
        <?= form_label('Username', 'user_name') ?>
        <?= form_input('user_name', set_value('username'), 'class="required account-info nosave" maxlength="20"') ?>
      </div>

      <div class="span-12 append-bottom">
        <?= form_label('Password', 'password') ?>
        <?= form_password('password', '', 'class="required account-info nosave forget"') ?>
      </div>

      <div class="span-12 append-bottom">
        <?= form_label('Retype Password', 'confirm_password') ?>
        <?= form_password('confirm_password', '', 'class="required nosave forget"') ?>
      </div>
    <? endif ?>

    <? if( !$this->auth_user->address()->country()->exists() ): ?>
      <div class="span-12 append-bottom add-credit-card-info">
        <?= form_label('Country', 'registration_countryCode') ?>
        <?= form_dropdown_with_separator( 'registration_countryCode', $countries, set_value('registration_countryCode'), 'class="required nosave account-info"') ?>
      </div>
      <div class="span-12 append-bottom hidden add-credit-card-info" id="registration_province_input_div">
        <?= form_label('State / Province', 'registration_provinceCode') ?>
        <? if(count($provinces) > 0): ?>
          <?= form_dropdown( 'registration_provinceCode', $provinces, $province, 'class="needed nosave account-info"') ?>
        <? else: ?>
          <?= form_input( array('name'=>'registration_state', 'value' => set_value('registration_state'), 'class'=>'account-info') ) ?>
        <? endif ?>
      </div>
    <? endif ?>

    <? if(empty($this->auth_user->address()->phone_number)): ?>
      <div class="span-13 append-bottom add-credit-card-info">
        <div class="span-4 left first">
          <?= form_label('Phone Number', 'country_code') ?></th>
        </div>
        <div class="span-9 left last">
          <?= form_input('registration_country_code', set_value('registration_country_code'), 'class="needed partialphone country-code digits" id="country_code"') ?>
          <?= form_input('registration_area_code', set_value('registration_area_code'), 'class="needed partialphone area-code digits" id="area_code"') ?>
          <?= form_input('registration_number', set_value('registration_phone_number'), 'class="needed partialphone local-number digits" id="number"') ?>
          <?= form_input( array('name'=>'registration_extension', 'value' => set_value('registration_extension'), 'class'=>'error_placement digits extension account-info') ) ?>
          <div class="country-code hint">(Country Code)</div>
          <div class="area-code hint">(Area Code)</div>
          <div class="local-number hint">(Dialing Number)</div>
          <div class="extension hint">(Extension)</div>
        </div>
        <?= form_hidden('registration_phone', '') ?>
      </div>
    <? endif ?>

    <? if( !$this->auth_user->loggedIn() && isset($captcha)) : ?>
      <div class="span-14 recaptcha">
        <?= $captcha ?>
      </div>
    <? endif ?>
  <? endif ?>
</div>
