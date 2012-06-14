<?
  $country = set_value('countryCode', $this->auth_user->address()->country()->code);
  $province = set_value('state');
  if(empty($province))
    $province = set_value('provinceCode', $this->auth_user->address()->state);

  if(!empty($country))
  {
    $provinces = $this->province->getByCountryCode($country);
  }
  else
    $provinces = array();

  if(!empty($provinces))
    $provinces = prepare_for_dropdown($provinces, 'name', 'code');

  $phone = explode('-', $this->auth_user->address()->phone_number);
  $phone_extension = '';
  if(count($phone) == 3)
  {
    $phone_country = $phone[0];
    $phone_area = $phone[1];
    $phone_local = $phone[2];
    $ext = explode('x', $phone_local);
    if(count($ext) > 1)
    {
      $phone_local = $ext[0];
      $phone_extension = $ext[1];
    }
  }
  else
  {
    $phone_country = '';
    $phone_area = '';
    $phone_local = '';
  }

  $name = $this->auth_user->first_name.' '.$this->auth_user->last_name;
  $name = trim($name);
?>

<div class="add-credit-card-form span-13">
  <div class="append-bottom">
    <h2> New Credit Card:</h2>
  </div>
  <div class="span-13 append-bottom">
    <div class="span-4 left first">
      <?= form_label('Full Name', 'cardOwner') ?>
    </div>
    <div class="span-8 last">
      <?= form_input( array('name'=>'cardOwner', 'value' => set_value('cardOwner', $name), 'class'=>'required needed nosave account-info cc-info"') ) ?>
    </div>
    <div class="span-1 last">
      <?= zenhelp(false, 'Enter the name that appears on your card'); ?>
    </div>
  </div>
  <div class="span-13 append-bottom">
    <div class="span-4 left first">
      <?= form_label('Card Number', 'cardNumber') ?>
    </div>
    <div class="span-8 last">
      <?= form_input( array('name'=>'cardNumber', 'spellcheck' => 'false', 'class'=>'limitedcreditcard required needed nosave cc-info forget creditcard digits', 'maxlength'=>'16') ) ?>
    </div>
    <div class="span-1 last">
      <?= zenhelp(false, 'Enter the card number without spaces') ?>
    </div>
  </div>
  <div class="span-13 append-bottom">
    <div class="span-4 left first">
      <?= form_label('CVD / CVV Number', 'CVDNumber') ?>
    </div>
    <div class="span-8 last">
      <?= form_input( array('name'=>'CVDNumber', 'class'=>'required needed digits nosave cc-info forget', 'maxlength'=>'3') ) ?>
    </div>
    <div class="span-1 last">
      <?= zenhelp(false, 'The CVD/CVV is a 3 digit number that appears on the back of your card') ?>
    </div>
  </div>
  <div class="span-12 append-bottom">
    <div class="span-4 left first">
      <?= form_label('Expiry', 'expMonth') ?>
    </div>
    <div class="span-8 left last">
      <?= form_dropdown( 'expMonth', $months, '', 'class="required needed nosave cc-info forget" id="expMonth"' ) ?>
      <?= form_dropdown( 'expYear', $years, '', 'class="required needed nosave cc-info forget" id="expYear"' ) ?>
      <?= zenhelp(false, 'Please enter the expiry date as it appears on your card') ?>
    </div>
  </div>
  <div class="span-13 append-bottom">
    <div class="span-4 left first">
      <?= form_label('Address', 'address1') ?>
    </div>
    <div class="span-8 left last">
      <?= form_input( array('name'=>'address1', 'value' => set_value('address1', $this->auth_user->address()->street), 'class'=>'required needed nosave account-info cc-info', 'maxlength'=>30) ) ?>
      <?= form_input( array('name'=>'address2', 'value' => set_value('address2'), 'maxlength'=>30, 'placeholder'=>'Optional', 'class="nosave account-info cc-info"') ) ?>
    </div>
    <div class="span-1 last">
      <?= zenhelp(false, 'Please enter the address you used to apply for your card') ?>
    </div>
  </div>
  <div class="span-12 append-bottom">
    <div class="span-4 left first">
      <?= form_label('City', 'city') ?>
    </div>
    <div class="span-8 left last">
      <?= form_input( array('name'=>'city', 'value' => set_value('city', $this->auth_user->address()->city), 'class'=>'required needed nosave account-info cc-info') ) ?>
    </div>
  </div>
  <div class="span-12 append-bottom">
    <div class="span-4 left first">
      <?= form_label('Country', 'countryCode') ?>
    </div>
    <div class="span-8 left last">
      <?= form_dropdown( 'countryCode', $countries, $country, 'class="required needed nosave account-info cc-info"') ?>
    </div>
  </div>
  <div id="province_input_div" class="<?= empty($country) ? 'hidden' : '' ?> span-12 append-bottom">
    <div class="span-4 left first">
      <?= form_label('State / Province','provinceCode') ?>
    </div>
    <div class="span-8 left last">
      <? if(count($provinces) > 0): ?>
        <?= form_dropdown( 'provinceCode', $provinces, $province, 'class="required needed nosave account-info"') ?>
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
      <?= form_input( array('name'=>'postalCode', 'id'=>'postalCode', 'value' => set_value('postalCode', $this->auth_user->address()->zip_code), 'class'=>'required needed nosave account-info cc-info') ) ?>
    </div>
  </div>
  <div class="span-13 append-bottom">
    <div class="span-4 left first">
      <?= form_label('Phone Number', 'country_code') ?></th>
    </div>
    <div class="span-9 left last">
      <?= form_input('country_code', set_value('country_code', $phone_country), 'class="required needed partialphone country-code digits" id="country_code"') ?>
      <?= form_input('area_code', set_value('area_code', $phone_area), 'class="required needed partialphone area-code digits" id="area_code"') ?>
      <?= form_input('number', set_value('number', $phone_local), 'class="required needed partialphone local-number digits" id="number"') ?>
      <?= form_input( array('name'=>'extension', 'value' => set_value('extension', $phone_extension), 'class'=>'error_placement extension digits account-info') ) ?>
      <div class="country-code hint">(Country Code)</div>
      <div class="area-code hint">(Area Code)</div>
      <div class="local-number hint">(Dialing Number)</div>
      <div class="extension hint">(Extension)</div>
    </div>
    <?= form_hidden('phone', '') ?>
  </div>
  <div class="span-12 append-bottom">
    <div class="span-4 left first">
      <?= form_label('Extension', 'extension') ?></th>
    </div>
    <div class="span-5 left last">
      
    </div>
  </div>
  <? if( $this->auth_user->needsPassword() ): ?>
    <div class="span-13 append-bottom">
      <div class="span-4 left first">
        <?= form_label('Select a password for your account: ', 'password_field') ?>
      </div>
      <div class="span-8 left last">
        <?= form_password('password','','class="required" maxlength="500" id="password_field"') ?>
      </div>
      <div class="span-1 last">
        <?= zenhelp(false, 'Since you registered using facebook, we need a password for your account. This password will be used to secure all of your account\'s payment activities') ?>
      </div>
    </div>
    <div class="span-12 append-bottom">
      <div class="span-4 left first">
        <?= form_label('Confirm your password', 'confirm_password') ?>
      </div>
      <div class="span-8 left last">
        <?= form_password('confirm_password','','class="required" id="confirm_password" maxlength="500" equalTo="#password_field"') ?>
      </div>
    </div>
  <? endif ?>
  <div class="span-13 append-bottom checkbox">
    <div class="span-11 left first align-right">
      <?= form_label('I understand my payment method will be charged <span class="bold total">$10</span>', 'agree') ?>
    </div>
    <div class="span-1 last">
      <?= form_checkbox('agree', '', false, 'class="required valign-bottom noqtip" id="agree"') ?>
    </div>
    <div class="span-1 last">
        <?= zenhelp(false, 'Learn more about <a href="https://hiretheworld.zendesk.com/entries/21134383-payment-method-verification">verification</a>') ?>
    </div>
    <div class="span-10 left prepend-1 align-right">
      (This amount will appear as two charges on your credit card statement.  You will need to find and enter these two charges to finish verifying your payment method.)
    </div>
  </div>
  <? if ($this->auth_user->exists()): ?>
    <?= form_hidden('email', $this->auth_user->email_address); ?>
  <? endif ?>
</div>
