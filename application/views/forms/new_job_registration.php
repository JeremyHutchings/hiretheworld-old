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

  $countries = prepare_for_dropdown( $this->country->all('object', array('name'=>'ASC')), 'name', 'code' );
?>

<? if( empty($this->auth_user->email_address) || !$this->auth_user->address()->country()->exists() || empty($this->auth_user->address()->phone_number) || empty($this->auth_user->first_name) || empty($this->auth_user->last_name)): ?>
  <div class="registration-form span-10 container prepend-top">
    <? if( empty($this->auth_user->email_address)) : ?>
      <?= form_input( array('name'=>'email', 'value' => set_value('email'), 'class'=>'required account-info email nosave', 'placeholder' => 'Email Address', 'id'=>'email') ) ?>
    <? endif ?>
    <?= form_hidden('save_user_info', '1') ?>
    <? if($needsToPay): ?>
      <div class="span-9 left first">
        <?= form_label('My contact information is different:', 'different_billing') ?>
      </div>
      <div class="span-1 last">
        <?= form_checkbox( array('name'=>'different_billing', 'value' => 'true', 'id' => 'different_billing') ) ?>
      </div>
    <? endif ?>

    <div id="registration-info" class="span-10 <?= $needsToPay ? 'hidden' : '' ?>">
      <div class="span-10">
        <h3>Contact Details</h3>
        <p>It looks like this is your first time visiting HiretheWorld, so we'll need a few pieces of information before we post your project:</p>
      </div>
      <? if(empty($this->auth_user->first_name) || empty($this->auth_user->last_name)) :?>
        <?= form_input( array('name'=>'first_name', 'value' => set_value('first_name', $this->auth_user->first_name), 'class'=>'required account-info nosave', 'placeholder'=>'First Name') ) ?>
        <?= form_input( array('name'=>'last_name', 'value' => set_value('last_name', $this->auth_user->last_name), 'class'=>'required account-info nosave', 'placeholder'=>'Last Name') ) ?>
      <? endif ?>

      <? if( !$this->auth_user->address()->country()->exists() ): ?>
        <?= form_dropdown_with_separator( 'registration_countryCode', $countries, set_value('registration_countryCode'), 'class="required nosave account-info"') ?>
        <div id="registration_province_input_div">
          <? if(count($provinces) > 0): ?>
            <?= form_dropdown( 'registration_provinceCode', $provinces, $province, 'class="needed nosave account-info"') ?>
          <? else: ?>
            <?= form_input( array('name'=>'registration_state', 'value' => set_value('state'), 'class'=>'account-info', 'placeholder' => 'Province/State') ) ?>
          <? endif ?>
        </div>
      <? endif ?>
      <? if(empty($this->auth_user->address()->phone_number)): ?>
        <div class="span-10 left last">
          <?= form_input('registration_country_code', set_value('registration_country_code'), 'class="needed country-code digits" id="country_code" placeholder="Country Code"') ?>
          <?= form_input('registration_area_code', set_value('registration_area_code'), 'class="needed area-code digits" id="area_code" placeholder="Area Code"') ?>
          <?= form_input('registration_local_number', set_value('registration_local_number'), 'class="needed local-number digits" id="number" placeholder="Local Number"') ?>
          <?= form_hidden('registration_phone', '') ?>
        </div>
      <? endif ?>
    </div>
  </div>
<? endif ?>