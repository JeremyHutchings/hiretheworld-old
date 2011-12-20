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

          <div class="span-23 append-bottom">
            <div class="prepend-4 span-1">
              <?= form_radio(array('name'=>'payment_type','id'=>'pay-with-cc','value'=>'', 'checked'=>true)) ?>
            </div>
            <div class="span-3">
              <?= form_label('<img src="/application/images/visa.png" alt="Visa"/><img src="/application/images/master.png" alt="Mastercard" />', 'add')  ?>
            </div>
            <div class="prepend-1 span-1">
              <?= form_radio(array('name'=>'payment_type','id'=>'pay-with-paypal','value'=>'','checked'=>false)) ?>
            </div>
            <div class="span-4">
              <?= form_label('<img src="/application/images/amex.png" alt="American Express"/><img src="/application/images/paypal.png" alt="Paypal"/>', 'paypal')  ?>
            </div>
          </div>

          <div id="cc-section" class="span-23 append-bottom">

            <? $count = 1; ?>

            <? foreach( $this->auth_user->paymentMethods() as $paymentMethod ): $paymentMethod = $paymentMethodObject->load( $paymentMethod ) ?>
              <div class="span-23 last">
                <div class="prepend-4 span-1">
                  <?= form_radio(array('name'=>'payment_method_id','id'=>'payment_method_id'.$count,'value'=>$paymentMethod->id,'checked'=>$paymentMethod->is(paymentMethod::$_STATUSES['active']),'class'=>'required')) ?>
                </div>
                <div class="span-17 last">
                  <?= form_label('Pay using '.$paymentMethod->cardType().' ending in '.$paymentMethod->identifier, 'payment_method_id'.$count) ?>
                </div>
              </div>
              <? $count++ ?>
            <? endforeach ?>

            <div class="span-23 prepend-top">
              <div class="prepend-4 span-1">
                <?= form_radio(array('name'=>'payment_method_id','id'=>'payment_method_id_new','value'=>'','checked'=>count( $this->auth_user->paymentMethods() ) == 0,'class'=>'required')) ?>
              </div>
              <div class="span-17 last">
                <?= form_label('Add a new Visa or Master Card', 'payment_method_id_new') ?>
              </div>
            </div>

            <div class="span-23" id="new-card">
              <div class="span-12 append-bottom">
                <?= form_label('Full Name', 'cardOwner') ?>
                <?= form_input( array('name'=>'cardOwner', 'id'=>'cardOwner', 'class'=>'needed nosave account-info cc-info') ) ?>
              </div>
              <div class="span-12 append-bottom">
                <?= form_label('Card Number', 'cardNumber') ?>
                <?= form_input( array('name'=>'cardNumber', 'id'=>'cardNumber', 'class'=>'needed digits nosave cc-info') ) ?>
              </div>
              <div class="span-12 append-bottom">
                <?= form_label('CVD / CVV Number', 'CVDNumber') ?>
                <?= form_input( array('name'=>'CVDNumber', 'id'=>'CVDNumber', 'class'=>'needed digits nosave cc-info') ) ?>
              </div>
              <div class="span-12 append-bottom">
                <?= form_label('Expiry', 'expMonth') ?>
                <?= form_dropdown( 'expMonth', $months, '', 'class="needed nosave cc-info" id="expMonth"' ) ?>
                <?= form_dropdown( 'expYear', $years, '', 'class="needed nosave cc-info" id="expYear"' ) ?>
              </div>
              <div class="span-12 append-bottom">
                <?= form_label('Address', 'address1') ?>
                <?= form_input( array('name'=>'address1', 'id'=>'address1', 'class'=>'needed nosave account-info cc-info', 'maxlength'=>30) ) ?>
                <?= form_input( array('name'=>'address2', 'id'=>'address2', 'maxlength'=>30, 'placeholder'=>'Optional', 'class="nosave account-info cc-info"') ) ?>
              </div>
              <div class="span-12 append-bottom">
                <?= form_label('City', 'city') ?>
                <?= form_input( array('name'=>'city', 'id'=>'city', 'class'=>'needed nosave account-info cc-info') ) ?>
              </div>
              <div class="span-12 append-bottom">
                <?= form_label('Country', 'countryCode') ?>
                <?= form_dropdown( 'countryCode', $countries, '', 'class="needed nosave account-info cc-info" id="countryCode"') ?>
              </div>
              <div class="span-12 append-bottom hidden province">
              </div>
              <div class="span-12 append-bottom">
                <?= form_label('Zip / Postal Code', 'postalCode') ?>
                <?= form_input( array('name'=>'postalCode', 'id'=>'postalCode', 'class'=>'needed nosave account-info cc-info') ) ?>
              </div>
              <div class="span-15 append-bottom">
                <?= form_label('Phone Number', 'country_code') ?></th>
                <?= form_input('country_code', '', 'class="needed country-code digits" id="country_code"') ?>
                <?= form_input('area_code', '', 'class="needed area-code digits" id="area_code"') ?>
                <?= form_input('number', '', 'class="needed local-number digits" id="number"') ?>
                <div class="country-code hint">(Country Code)</div>
                <div class="area-code hint">(Area Code)</div>
                <div class="local-number hint">(Dialing Number)</div>
                <?= form_hidden('phone', '') ?>
              </div>
            </div>
          </div>

          <div id="paypal-section" class="hide span-23">
            <div class="span-12 append-bottom">
              <?= form_label('Country','paypal-country') ?>
              <?= form_dropdown('paypal-country',$countries,$this->auth_user->address()->country()->code, 'class="nosave needed"') ?>
            </div>
            <div class="span-12 append-bottom province">
            </div>
          </div>

    <div class="span-15 prepend-top last">
      <?= form_label('Payment Type:','subtype') ?>
      <span class="dollar-sign">&nbsp;</span>
      <?= form_dropdown('subtype',$subtypes,'','class="span-5 last required"') ?> 
    </div>

    <div class="span-15 prepend-top last">
      <div><?= form_label('Amount:') ?></div>
      <span class="dollar-sign">$</span>
      <?= form_input('amount','','class="required number span-3" autocomplete=off') ?>
    </div>

    <div class="span-15 prepend-top last">
      <span class="label">+ Tax</span>
      <span class="span-3" id="tax"><?= money(0) ?></span>
    </div>
    
    <hr class="span-7 prepend-1" />
    
    <div class="span-15 append-bottom last">
      <span class="label bold">Total:</span>
      <span class="span-3 bold" id="total-charge"><?= money(0) ?></span>
    </div>

    <div class="span-15 last">
      <?= form_label('Notes:') ?>
      <span class="dollar-sign">&nbsp;</span>
      <?= form_textarea('note', '', '') ?>
    </div>

    <div class="span-15 prepend-top last">
      <div><?= form_label('Your Password:') ?></div>
      <span class="dollar-sign">&nbsp;</span>
      <?= form_password('password','','class="forget required"') ?>
    </div>

    <div class="span-6 prepend-10 last prepend-top">
      <a class="action small silver" href="<?= site_url('freelance/assignments/payments').$assignment->id ?>">Cancel</a>
      <a class="action small" href="#" id="btn-submit">Make Payment</a>
    </div>
  </form>
</div>