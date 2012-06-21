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
  if(count($phone) == 3)
  {
    $phone_country = $phone[0];
    $phone_area = $phone[1];
    $phone_local = $phone[2];
  }
  else
  {
    $phone_country = '';
    $phone_area = '';
    $phone_local = '';
  }

  $name = $this->auth_user->first_name.' '.$this->auth_user->last_name;
  $name = trim($name);

  $months = paymentMethod::$_MONTHS;
  $years = array();
  for( $i = 0; $i <= 10; $i++ )
  {
    $years[date('y') + $i] = date('Y') + $i;
  }
  $countries = prepare_for_dropdown( $this->country->all('object', array('name'=>'ASC')), 'name', 'code' );
?>

<div class="frame span-10 credit_card">
  <div class="span-10 credit_card_bar">
    <h4 class="credit-card-title">New Payment Card</h4>
    <div id="credit-card-icons">
      <div class="credit-card-image visa grey"></div>
      <div class="credit-card-image mastercard grey"></div>
    </div>
  </div>
  <div class="prepend-1 span-9 prepend-top-small">
    <?= form_input( array('name'=>'cardNumber', 'spellcheck' => 'false', 'class'=>'limitedcreditcard required needed nosave cc-info forget creditcard digits', 'placeholder' => 'Credit Card Number', 'maxlength'=>'16') ) ?>
    <?= form_input( array('name'=>'CVDNumber', 'class'=>'required needed digits nosave cc-info forget', 'placeholder' => 'CVD', 'maxlength'=>'3') ) ?>
    <?= zenhelp(false, 'The CVD/CVV is a 3 digit number that appears on the back of your card') ?>
  </div>
  <div class="span-5 prepend-top-small expiry right">
    <?= form_label('Expires', 'expMonth') ?>
    <?= form_dropdown( 'expMonth', $months, '', 'class="required needed nosave cc-info forget" id="expMonth"' ) ?>
    <?= form_dropdown( 'expYear', $years, '', 'class="required needed nosave cc-info forget" id="expYear"' ) ?>
  </div>
  <div class="prepend-1 append-bottom span-9 prepend-top-small">
    <?= form_input( array('name'=>'cardOwner', 'value' => set_value('cardOwner', $name), 'placeholder' => 'Name on Credit Card', 'class'=>'required needed nosave account-info cc-info"') ) ?>
  </div>
</div>

<div id="american_express" class="span-10 prepend-top hidden">
  <p><img src="/application/images/credit-card-icons/large/amex-card-color-large.png" alt="" class="thumbnail">Sorry - sadly, we currently can't accept American Express on this page - if you need to pay via Amex, please contact us: 1-888-771-9675</p>
</div>

<div class="span-10 prepend-top">
  <div>
    <?= form_input( array('name'=>'address1', 'value' => set_value('address1', $this->auth_user->address()->street), 'placeholder'=>'Address', 'class'=>'required needed nosave account-info cc-info', 'maxlength'=>30) ) ?>
  </div>
  <div>
    <?= form_input( array('name'=>'address2', 'value' => set_value('address2'), 'maxlength'=>30, 'placeholder'=>'Address (Optional)', 'class="nosave account-info cc-info"') ) ?>
  </div>
  <div>
    <?= form_input( array('name'=>'city', 'value' => set_value('city', $this->auth_user->address()->city), 'placeholder'=>'City', 'class'=>'required needed nosave account-info cc-info') ) ?>
    <?= form_dropdown_with_separator( 'countryCode', $countries, set_value('countryCode'), 'class="required nosave account-info"') ?>
  </div>
  <div>
    <?= form_input( array('name'=>'postalCode', 'id'=>'postalCode', 'value' => set_value('postalCode', $this->auth_user->address()->zip_code), 'placeholder' => 'Postal Code', 'class'=>'required needed nosave account-info cc-info') ) ?>
    <div id="province_input_div">
      <? if(count($provinces) > 0): ?>
        <?= form_dropdown( 'provinceCode', $provinces, $province, 'class="needed nosave account-info"') ?>
      <? else: ?>
        <?= form_input( array('name'=>'state', 'value' => set_value('state'), 'class'=>'account-info', 'placeholder' => 'Province/State') ) ?>
      <? endif ?>
    </div>
  </div>
</div>

<div class="span-10 left last">
  <?
      echo form_label('Phone Number & Email');
      echo '<br />';
      echo form_input('country_code', set_value('country_code'), 'class="needed country-code digits" id="country_code" placeholder="Country Code"');
      echo form_input('area_code', set_value('area_code'), 'class="needed area-code digits" id="area_code" placeholder="Area Code"');
      echo form_input('local_number', set_value('local_number'), 'class="needed local-number digits" id="number" placeholder="Local Number"');
      echo form_hidden('phone', '');
      echo form_input('email_address', set_value('email_address'), 'class="needed email_address email" id="email_address" placeholder="Email Address"');
      echo '<p class="hint">Freelancers never see your contact details and we <em>never</em> share them with anyone. We use them for payment verification - and sometimes to contact you to ensure your project is successful.</p>';
   ?>
</div>