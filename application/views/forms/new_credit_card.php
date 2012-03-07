<?
  $country = set_value('countryCode', $this->auth_user->address()->country()->code);
  $province = set_value('state');
  if(empty($province))
    $province = set_value('provinceCode', $this->auth_user->address()->state);

  if(!empty($country))
    $provinces = $this->province->getByCountryCode($country);
  else
    $provinces = array();

  if(!empty($provinces))
    $provinces = prepare_for_dropdown($provinces, 'name', 'code');
?>

<div class="add-credit-card-form span-12">
  <div class="span-13 append-bottom">
    <div class="span-11 left first use_account_info">
      <div>
        <?= form_label('Populate billing information using your account information:') ?>
      </div>
    </div>
    <div class="span-1 last use_account_info">
      <?= form_checkbox( array('name'=>'use_account_info') ) ?>
    </div>
  </div>

  <div class="span-13 append-bottom">
    <div class="span-4 left first">
      <?= form_label('Full Name', 'cardOwner') ?>
    </div>
    <div class="span-8 last">
      <?= form_input( array('name'=>'cardOwner', 'value' => set_value('cardOwner'), 'class'=>'needed nosave account-info cc-info') ) ?>
      <?= form_hidden( 'account_name', $this->auth_user->first_name.' '.$this->auth_user->first_name ) ?>
    </div>
    <div class="span-1 last">
      <a href="#" class="zenhelp" title='Enter the name that appears on your card'></a>
    </div>
  </div>
  <div class="span-13 append-bottom">
    <div class="span-4 left first">
      <?= form_label('Card Number', 'cardNumber') ?>
    </div>
    <div class="span-8 last">
      <?= form_input( array('name'=>'cardNumber','class'=>'needed digits nosave cc-info forget creditcard', 'maxlength'=>'19') ) ?>
    </div>
    <div class="span-1 last">
      <a href="#" class="zenhelp" title='Enter the card number without spaces'></a>
    </div>
  </div>
  <div class="span-13 append-bottom">
    <div class="span-4 left first">
      <?= form_label('CVD / CVV Number', 'CVDNumber') ?>
    </div>
    <div class="span-8 last">
      <?= form_input( array('name'=>'CVDNumber', 'class'=>'needed digits nosave cc-info forget', 'maxlength'=>'4') ) ?>
    </div>
    <div class="span-1 last">
      <a href="#" class="zenhelp" title='The CVD/CVV is a 3 digit number that appears on the back of your card'></a>
    </div>
  </div>
  <div class="span-12 append-bottom">
    <div class="span-4 left first">
      <?= form_label('Expiry', 'expMonth') ?>
    </div>
    <div class="span-8 left last">
      <?= form_dropdown( 'expMonth', $months, '', 'class="needed nosave cc-info forget" id="expMonth"' ) ?>
      <?= form_dropdown( 'expYear', $years, '', 'class="needed nosave cc-info forget" id="expYear"' ) ?>
      <a href="#" class="zenhelp" title='Please enter the expiry date as it appears on your card'></a>
    </div>
  </div>
  <div class="span-13 append-bottom">
    <div class="span-4 left first">
      <?= form_label('Address', 'address1') ?>
    </div>
    <div class="span-8 left last">
      <?= form_input( array('name'=>'address1', 'value' => set_value('address1'), 'class'=>'needed nosave account-info cc-info', 'maxlength'=>30) ) ?>
      <?= form_hidden( 'account_address', $this->auth_user->address()->street ) ?>
      <?= form_input( array('name'=>'address2', 'value' => set_value('address2'), 'maxlength'=>30, 'placeholder'=>'Optional', 'class="nosave account-info cc-info"') ) ?>
    </div>
    <div class="span-1 last">
      <a href="#" class="zenhelp" title='Please enter the address you used to apply for your card'></a>
    </div>
  </div>
  <div class="span-12 append-bottom">
    <div class="span-4 left first">
      <?= form_label('City', 'city') ?>
    </div>
    <div class="span-8 left last">
      <?= form_input( array('name'=>'city', 'value' => set_value('city'), 'class'=>'needed nosave account-info cc-info') ) ?>
      <?= form_hidden( 'account_city', $this->auth_user->address()->city ) ?>
    </div>
  </div>
  <div class="span-12 append-bottom">
    <div class="span-4 left first">
      <?= form_label('Country', 'countryCode') ?>
    </div>
    <div class="span-8 left last">
      <?= form_dropdown( 'countryCode', $countries, $country, 'class="needed nosave account-info cc-info"') ?>
      <?= form_hidden( 'account_country', $this->auth_user->address()->country()->code ) ?>
    </div>
  </div>
  <div id="province_input_div" class="<?= empty($country) ? 'hidden' : '' ?> span-12 append-bottom">
    <div class="span-4 left first">
      <?= form_label('State / Province','provinceCode') ?>
    </div>
    <div class="span-8 left last">
      <? if(count($provinces) > 0): ?>
        <?= form_dropdown( 'provinceCode', $provinces, $province, 'class="needed nosave account-info"') ?>
      <? else: ?>
        <?= form_input( array('name'=>'state', 'value' => set_value('state'), 'class'=>'account-info') ) ?>
        <input type="hidden" name="provinceCode" value="--" class="cc-info">
      <? endif ?>
    </div>
  </div>
  <div class="span-12 append-bottom">
    <div class="span-4 left first">
      <?= form_label('Zip / Postal Code', 'postalCode') ?>
    </div>
    <div class="span-8 left last">
      <?= form_input( array('name'=>'postalCode', 'id'=>'postalCode', 'value' => set_value('postalCode'), 'class'=>'needed nosave account-info cc-info') ) ?>
      <?= form_hidden( 'account_postal', $this->auth_user->address()->zip_code ) ?>
    </div>
  </div>
  <div class="span-12 append-bottom">
    <div class="span-4 left first">
      <?= form_label('Phone Number', 'country_code') ?></th>
    </div>
    <div class="span-8 left last">
      <?= form_input('country_code', set_value('country_code'), 'class="needed country-code digits" id="country_code"') ?>
      <?= form_input('area_code', set_value('area_code'), 'class="needed area-code digits" id="area_code"') ?>
      <?= form_input('number', set_value('number'), 'class="needed local-number digits" id="number"') ?>
      <div class="country-code hint">(Country Code)</div>
      <div class="area-code hint">(Area Code)</div>
      <div class="local-number hint">(Dialing Number)</div>
      <?= form_hidden( 'account_phone', $this->auth_user->address()->phone_number ) ?>
    </div>
    <?= form_hidden('phone', '') ?>
  </div>
</div>
