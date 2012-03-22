<? if( $this->auth_user->owns($project) ) : ?>
  <div id="payment-box" class="hidden">
    <form id="payment-form" method="post" action="#">
      <? foreach( $this->auth_user->paymentMethods(PaymentMethod::$_STATUSES['active']) as $paymentMethod ): $paymentMethod = $paymentMethodObject->load( $paymentMethod ) ?>
        <div class="span-12 last">
          <div class="span-2">
            <?= form_radio(array('name'=>'payment_method_id','id'=>'payment_method_id','value'=>$paymentMethod->id,'checked'=>$paymentMethod->is( paymentMethod:: $_STATUSES['active']),'class'=>'required')) ?>
          </div>
          <div class="span-10 last">
            <?= form_label('Pay using '.$paymentMethod->cardType().' ending in '.$paymentMethod->identifier,'payment_method_id') ?>
          </div>
        </div>
      <? endforeach ?>
      <div class="span-12 last">
        <div class="span-2">
          <?= form_radio(array('name'='payment_method_id','id'=>'payment_method_id_not','checked'=>count( $this->auth_user->paymentMethods() ) == 0)) ?>
        </div>
        <div class="span-10 last">
          <?= form_label('Add a new Card','payment_method_id_not')  ?>
        </div>
      </div>
      <div id="new-card" class="hidden">
        <div class="span-11 prepend-top last">
          <div class="span-4">
            <?= form_label('Card Owner','cardOwner') ?>
              <a href="#" class="help" title="Full Name as it appears on the credit card">?</a>
          </div>
          <div class="span-7 last">
            <?= form_input('cardOwner','') ?>
          </div>
        </div>
        <div class="span-11 prepend-top last">
          <div class="span-4">
            <?= form_label('Card Number','cardNumber') ?>
          </div>
          <div class="span-7 last">
            <?= form_input('cardNumber','','class="digits forget"') ?>
          </div>
        </div>
        <div class="span-11 prepend-top last">
          <div class="span-4">
            <?= form_label('Expiry','expMonth') ?>
          </div>
          <div class="span-7 last">
            <?= form_dropdown('expMonth',$months,'','class="span-3"') ?>
            <?= form_dropdown('expYear',$years,'','class="span-3"') ?>
          </div>
        </div>
        <div class="span-11 prepend-top last">
          <div class="span-4">
            <?= form_label('CVD / CVV','CVDNumber') ?>
          </div>
          <div class="span-7 last">
            <?= form_input('CVDNumber','','class="digits forget"') ?>
          </div>
        </div>
        <div class="span-11 prepend-top last">
          <div class="span-4">
            <?= form_label('Country','countryCode') ?>
          </div>
          <div class="span-7 last">
            <?= form_dropdown_with_separator('countryCode',$countries,$this->auth_user->address()->country()->code) ?>
          </div>
        </div>
        <div class="span-11 prepend-top last">
          <div class="span-4">
            <?= form_label('Address 1','address1') ?>
          </div>
          <div class="span-7 last">
            <?= form_input('address1','') ?>
          </div>
        </div>
        <div class="span-11 prepend-top last">
          <div class="span-4">
            <?= form_label('Address 2','address2') ?>
          </div>
          <div class="span-7 last">
            <?= form_input('address2','') ?>
          </div>
        </div>
        <div class="span-11 prepend-top last">
          <div class="span-4">
            <?= form_label('City','city') ?>
          </div>
          <div class="span-7 last">
            <?= form_input('city','') ?>
          </div>
        </div>
        <div class="span-11 prepend-top last">
          <div id="province" class="hidden">
            <div class="span-4">
              <?= form_label('State / Province','provinceCode') ?>
            </div>
            <div class="span-7 last">
              <select name="provinceCode"></select>
            </div>
          </div>
        </div>
        <div class="span-11 prepend-top last">
          <div class="span-4">
            <?= form_label('Zip / Postal Code','postalCode') ?>
          </div>
          <div class="span-7 last">
            <?= form_input('postalCode','') ?>
          </div>
        </div>
        <div class="span-11 prepend-top last">
          <div class="span-4">
            <?= form_label('Phone','phone') ?>
          </div>
          <div class="span-7 last">
            <?= form_input('phone','','class="digits"') ?>
          </div>
        </div>
      </div>
      <?= form_hidden('email',$this->auth_user->email_address) ?>
      <?= form_hidden('orderNumber','Design-Contest-'.time()) ?>
    </form>
  </div>
<? endif ?>
