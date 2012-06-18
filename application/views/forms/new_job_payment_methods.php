<? $ci = &get_instance(); $ci->load->model('paymentMethod'); ?>
<div class="payment-methods" />
  <div class="span-10">
    <h3> Payment Details </h3>
  </div>
  <?= $this->load->view('forms/payment_verification.php') ?>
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
            <?= form_hidden('pmi-verify-payment-number', $count) ?>
            <?= form_label('Pay using ' . $paymentMethod->cardType().' ending in '.$paymentMethod->identifier . ' (<a href="' . site_url('users/verifyPaymentMethod/' . $paymentMethod->id) . '" class="verify-btn">Click here to verify</a>)', 'payment_method_id'.$count) ?>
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
    <?= $this->load->view('forms/new_job_new_credit_card') ?>
  </div>
</div>
