<? $ci = &get_instance(); $ci->load->model('paymentMethod'); ?>
<div class="payment-methods" />
  <div id="pmi-verify-form" class="hidden">
    <h3>Verify Payment Method</h3>
    <div class="pmi-fallr-error-container error hidden"></div>
    <div class="pmi-fallr-verification-container">
      When you added your payment method HiretheWorld made two charges to your credit card (<span class="pmi-fallr-card-type"></span> ending in <span class="pmi-fallr-card-identifier"></span>). Find these charges on your credit card statement or by calling your issuing institution and enter them into the fields below (in any order).
      <br /><br />
      <? if (ENVIRONMENT != 'production') : ?>
        <div class="pmi-fallr-ratios">
          Actual amounts are: <span class="pmi-fallr-ratio-1"></span>, <span class="pmi-fallr-ratio-2"></span>
        </div>
      <? endif ?>
      <?= form_label('Amount 1','amt1') ?>
      <?= form_input('amt1','','class="currency required"') ?>

      <?= form_label('Amount 2','amt1') ?>
      <?= form_input('amt2','','class="currency required"') ?>
    </div>
  </div>
  <? if( $this->auth_user->loggedIn() and count( $this->auth_user->paymentMethods() ) > 0 ): ?>
    <?
      $count = 1;
      $count_verified = 0;
      $hidden = 'hidden';
      $select_inprogress = (!$this->auth_user->hasVerifiedPaymentMethod());
    ?>
    <? foreach( $this->auth_user->paymentMethods() as $paymentMethod ): $paymentMethod = $ci->paymentMethod->load( $paymentMethod ) ?>
      <div class="span-15 append-bottom pmi">
        <?
          $radio_properties = array(
            'name' => 'payment_method_id',
            'id' => 'payment_method_id'.$count,
            'value' => $paymentMethod->id,
          );

          if( ($paymentMethod->is('active') || $paymentMethod->is('inProgress')) && ($paymentMethod->tried < PaymentMethod::$_VERIFICATION_TRIES_LIMIT) )
          {
            $count_verified++;
            $radio_properties['class'] = 'required';
          }
          else
          {
            $radio_properties['disabled'] = 'disabled';
          }

          if ($select_inprogress && $paymentMethod->is('inProgress'))
          {
            $radio_properties['checked'] = true;
            $select_inprogress = false;
          }
          else
          {
            $radio_properties['checked'] = $paymentMethod->isVerified() && $paymentMethod->isPrimary();
          }

          echo form_radio($radio_properties);
        ?>
        <? if (isset($radio_properties['disabled'])): ?>
          <?= form_label($paymentMethod->cardType() . ' ending in ' . $paymentMethod->identifier . ' (locked)', 'payment_method_id'.$count) ?>
          <?= zenhelp(false, 'This payment method has been locked for security reasons. Please contact the HiretheWorld team at 1-888-771-9675 or by sending a message to support@hiretheworld.com.') ?>
        <? else: ?>
          <? if( $paymentMethod->is('inProgress') ) : ?>
            <?= form_label('Pay using unverified ' . $paymentMethod->cardType().' ending in '.$paymentMethod->identifier, 'payment_method_id'.$count) ?>
            <?= zenhelp(false, 'This payment method is unverified. ' . form_hidden('pmi-verify-payment-number', $count) . ' Click here to <a href="' . site_url('users/verifyPaymentMethod/' . $paymentMethod->id) . '" class="verify-btn">complete verification</a>.') ?>
          <? else : ?>
            <?= form_label('Pay using ' . $paymentMethod->cardType().' ending in '.$paymentMethod->identifier, 'payment_method_id'.$count) ?>
          <? endif ?>
        <? endif ?>
      </div>
      <? $count++ ?>
    <? endforeach ?>
    <div class="span-15 append-bottom pmi">
      <?= form_radio(array('name' => 'payment_method_id', 'id' => 'payment_method_id_new', 'value' => '', 'checked' => ($count_verified == 0), 'class' => 'required')) ?>
      <?= form_label('Add a new Visa or Master Card', 'payment_method_id_new') ?>
    </div>
  <? else: $hidden = '' ?>
  <? endif ?>
  <div id="new-card" class="<?= $hidden ?>">
    <?= $this->load->view('forms/new_credit_card') ?>
  </div>
</div>
