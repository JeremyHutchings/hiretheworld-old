<div id="payment-form-header" class="span-17 prepend-top prepend-1 append-1">
  <span class="header-xlg span-12">Make a Payment</span>
  <hr />
</div>

<div class="span-17 prepend-1 append-1">
  <form id="payment-form" action="<?= site_url('freelance/assignments/processPayment') ?>" method="post">
    <?= form_hidden('source_id', $assignment->id, 'class="forget"') ?>
    <?= form_hidden('receiver', '', 'class="forget"') ?>
    <?= form_hidden('tax-rate', $assignment->taxRate()) ?>
    <?= form_hidden('fee-rate', $assignment->feeRate()) ?>

    <div class="span-15 last append-bottom">
      <?= form_label('Payment Type:','subtype', array('class'=>'span-4 last align-right')) ?>
      <span style="color: red; float: left; margin-right: 20px;"> *</span>
      <?= form_dropdown('subtype', $subtypes, '', 'class="span-5 last required"') ?> 
    </div>

    <div id="cc-section" class="span-15 append-bottom">
      <?= form_label('Payment Method:', '', array('class'=>'span-4 last align-right')) ?>
      <span style="color: red; float: left; margin-right: 5px;"> *</span>
      <? $count = 1; ?>
      <? foreach( $this->auth_user->paymentMethods() as $paymentMethod ): $paymentMethod = $paymentMethodObject->load( $paymentMethod ) ?>
        <div class="span-10">
          <?= form_radio(array('name'=>'payment_method_id', 'id'=>'payment_method_id'.$count, 'value'=>$paymentMethod->id, 'checked'=>$paymentMethod->is(paymentMethod::$_STATUSES['active']), 'class'=>'required')) ?>
          <?= form_label('Pay using '.$paymentMethod->cardType().' ending in '.$paymentMethod->identifier, 'payment_method_id'.$count) ?>
        </div>
        <? $count++ ?>
      <? endforeach ?>
      
      <div class="prepend-4 span-10">
        <?= form_radio(array('name'=>'payment_method_id', 'id'=>'payment_method_id_new', 'value'=>'', 'checked' => count( $this->auth_user->paymentMethods() ) == 0, 'class'=>'required')) ?>
        <?= form_label('Add a new Card', 'payment_method_id_new') ?>
      </div>      

      <div class="span-15 last prepend-top hide" id="new-card">
        <div class="span-12 append-bottom">
          <?= form_label('Full Name', 'cardOwner') ?>
          <?= form_input( array('name'=>'cardOwner', 'id'=>'cardOwner', 'class'=>'required nosave account-info cc-info') ) ?>
        </div>
        <div class="span-12 append-bottom">
          <?= form_label('Card Number', 'cardNumber') ?>
          <?= form_input( array('name'=>'cardNumber', 'id'=>'cardNumber', 'class'=>'required digits nosave cc-info') ) ?>
        </div>
        <div class="span-12 append-bottom">
          <?= form_label('CVD / CVV Number', 'CVDNumber') ?>
          <?= form_input( array('name'=>'CVDNumber', 'id'=>'CVDNumber', 'class'=>'required digits nosave cc-info') ) ?>
        </div>
        <div class="span-12 append-bottom">
          <?= form_label('Expiry', 'expMonth') ?>
          <?= form_dropdown( 'expMonth', $months, '', 'class="required nosave cc-info" id="expMonth"' ) ?>
          <?= form_dropdown( 'expYear', $years, '', 'class="required nosave cc-info" id="expYear"' ) ?>
        </div>
        <div class="span-12 append-bottom">
          <?= form_label('Address', 'address1') ?>
          <?= form_input( array('name'=>'address1', 'id'=>'address1', 'class'=>'required nosave account-info cc-info', 'maxlength'=>30) ) ?>
          <?= form_input( array('name'=>'address2', 'id'=>'address2', 'maxlength'=>30, 'placeholder'=>'Optional', 'class="nosave account-info cc-info prepend-4"') ) ?>
        </div>
        <div class="span-12 append-bottom">
          <?= form_label('City', 'city') ?>
          <?= form_input( array('name'=>'city', 'id'=>'city', 'class'=>'required nosave account-info cc-info') ) ?>
        </div>
        <div class="span-12 append-bottom">
          <?= form_label('Country', 'countryCode') ?>
          <?= form_dropdown( 'countryCode', $countries, '', 'class="required nosave account-info cc-info" id="countryCode"') ?>
        </div>
        <div class="span-12 append-bottom hidden province">
        </div>
        <div class="span-12 append-bottom">
          <?= form_label('Zip / Postal Code', 'postalCode') ?>
          <?= form_input( array('name'=>'postalCode', 'id'=>'postalCode', 'class'=>'required nosave account-info cc-info') ) ?>
        </div>
        <div class="span-15">
          <div class = "span-15">
            <?= form_label('Phone Number', 'country_code') ?></th>
            <?= form_input('country_code', '', 'class="required country-code digits" id="country_code"') ?>
            <?= form_input('area_code', '', 'class="required area-code digits" id="area_code"') ?>
            <?= form_input('number', '', 'class="required local-number digits" id="number"') ?>
          </div>
          <div class = "span-12 prepend-4">
            <div class="country-code hint">(Country Code)</div>
            <div class="area-code hint">(Area Code)</div>
            <div class="local-number hint">(Dialing Number)</div>
            <?= form_hidden('phone', '') ?>
          </div>
        </div>
      </div>
    </div>

    <div class="span-15 prepend-top last">
      <?= form_label('Amount:', '', array('class'=>'span-4 last align-right')) ?>
      <span style="color: red; float: left; margin-right: 10px;"> *</span>
      <span class="dollar-sign">$</span>
      <?= form_input('amount','','class="required number" autocomplete=off') ?>
    </div>

    <div class="span-15 prepend-top last">
      <span class="span-4 last align-right">+ Tax</span>
      <span class="span-3-5 prepend-half bold" id="tax"><?= money(0) ?></span>
    </div>
    
    <hr class="span-7 prepend-1" />
    
    <div class="span-15 append-bottom last">
      <span class="span-4 last bold align-right">Total:</span>
      <span class="span-3-5 prepend-half bold" id="total-charge"><?= money(0) ?></span>
    </div>

    <div class="span-17 last">
      <?= form_label('Notes:', '', array('class'=>'span-4 align-right')) ?>
      <span style="color: red; float: left; margin-right: 15px;">&nbsp;</span>
      <?= form_textarea('note', '') ?>
    </div>

    <div class="span-15 prepend-top last">
      <?= form_label('Your Password:', '', array('class'=>'span-4 last align-right required')) ?>
      <span style="color: red; float: left; margin-right: 20px;"> *</span>
      <?= form_password('password','', 'class="forget required"') ?>
    </div>

    <div class="span-6 prepend-10 last prepend-top append-bottom">
      <a class="action small silver" href="<?= site_url('freelance/assignments/payments').$assignment->id ?>">Cancel</a>
      <a class="action small" href="#" id="btn-submit">Make Payment</a>
    </div>
  </form>
</div>