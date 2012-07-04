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

<div class="span-10">
  <fieldset>
    <div class="frame span-10 credit_card">
      <div class="span-10 credit_card_bar">
        <h4 class="credit-card-title">New Payment Card</h4>
        <div id="credit-card-icons">
          <div class="credit-card-image visa grey"></div>
          <div class="credit-card-image mastercard grey"></div>
        </div>
      </div>
      <ul>
        <li class="fieldrow">
          <?= form_input( array('name'=>'cardNumber', 'spellcheck' => 'false', 'class'=>'limitedcreditcard required needed nosave cc-info forget creditcard digits', 'placeholder' => 'Credit Card Number', 'maxlength'=>'16', 'tabindex' => 1) ) ?>
          <?= form_input( array('name'=>'CVDNumber', 'class'=>'required needed digits nosave cc-info forget', 'placeholder' => 'CVD', 'maxlength'=>'3', 'tabindex' => 2) ) ?>
          <?= zenhelp(false, 'The CVD/CVV is a 3 digit number that appears on the back of your card') ?>
        </li>
        <li class="fieldrow right expiry">
          <?= form_label('Expires', 'expMonth') ?>
          <?= form_dropdown( 'expMonth', $months, '', 'class="required needed nosave cc-info forget" id="expMonth" tabindex="3"' ) ?>
          <?= form_dropdown( 'expYear', $years, '', 'class="required needed nosave cc-info forget" id="expYear" tabindex="4"' ) ?>
        </li>
        <li class="fieldrow">
          <?= form_input( array('name'=>'cardOwner', 'value' => set_value('cardOwner', $name), 'placeholder' => 'Name on Credit Card', 'class'=>'required needed nosave account-info cc-info"', 'tabindex' => 5) ) ?>
        </li>
      </ul>
    </div>

    <div id="american_express" class="span-10 prepend-top hidden">
      <p><img src="/application/images/credit-card-icons/large/amex-card-color-large.png" alt="" class="thumbnail">Sorry - sadly, we currently can't accept American Express on this page - if you need to pay via Amex, please contact us: 1-888-771-9675</p>
    </div>
  </fieldset>

  <fieldset>
    <legend>Cardholder Details</legend>
    <ul>
      <li class="fieldrow">
        <?= form_input( array('name'=>'address1', 'value' => set_value('address1', $this->auth_user->address()->street), 'placeholder'=>'Address', 'class'=>'required needed nosave account-info cc-info', 'maxlength'=>30, 'tabindex' => 6) ) ?>
      </li>
      <li class="fieldrow under">
        <?= form_input( array('name'=>'address2', 'value' => set_value('address2'), 'maxlength'=>30, 'placeholder'=>'Address (Optional)', 'class="nosave account-info cc-info"', 'tabindex' => 7) ) ?>
      </li>
      <li class="fieldrow under">
        <?= form_input( array('name'=>'city', 'value' => set_value('city', $this->auth_user->address()->city), 'placeholder'=>'City', 'class'=>'required needed nosave account-info cc-info', 'tabindex' => 8) ) ?>
        <?= form_dropdown_with_separator( 'countryCode', $countries, set_value('countryCode'), 'class="required nosave account-info" tabindex="9"') ?>
      </li>
      <li class="fieldrow under">
        <?= form_input( array('name'=>'postalCode', 'id'=>'postalCode', 'value' => set_value('postalCode', $this->auth_user->address()->zip_code), 'placeholder' => 'Postal Code', 'class'=>'required needed nosave account-info cc-info', 'tabindex' => 10) ) ?>
        <div id="province_input_div">
          <? if(count($provinces) > 0): ?>
            <?= form_dropdown( 'provinceCode', $provinces, $province, 'class="required needed nosave account-info" tabindex="11"') ?>
          <? else: ?>
            <?= form_input( array('name'=>'state', 'value' => set_value('state'), 'class'=>'account-info', 'placeholder' => 'Province/State', 'tabindex' => 11) ) ?>
          <? endif ?>
        </div>
      </li>
    </ul>
  </fieldset>
  <fieldset>
    <legend>Phone Number &amp; Email</legend>
    <ul>
      <li class="fieldrow">
        <?= form_input('country_code', set_value('country_code'), 'class="required needed country-code digits" id="country_code" placeholder="Country Code" tabindex="12"'); ?>
        <?= form_input('area_code', set_value('area_code'), 'class="required needed area-code digits" id="area_code" placeholder="Area Code" tabindex="13"'); ?>
        <?= form_input('local_number', set_value('local_number'), 'class="required needed local-number digits" id="number" placeholder="Local Number" tabindex="14"'); ?>
        <?= form_hidden('phone', ''); ?>
      </li>
      <li class="fieldrow under">
        <?= form_input('email_address', set_value('email_address', $this->auth_user->email_address), 'class="needed email_address email" id="email_address" placeholder="Email Address" tabindex="15"'); ?>
      </li>
      <li class="fieldrow under">
        <p class="hint">Freelancers never see your contact details and we <em>never</em> share them with anyone. We use them for payment verification - and sometimes to contact you to ensure your project is successful.</p>
      </li>
    </ul>
  </fieldset>
</div>