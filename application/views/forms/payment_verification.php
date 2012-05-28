<div id="pmi-verify-form" class="hidden">
  <h3>Verify Payment Method</h3>
  <div class="pmi-fallr-error-container error hidden"></div>
  <div class="pmi-fallr-success-container success hidden"></div>
  <div class="pmi-fallr-verification-container">
    When you added your payment method HiretheWorld made two charges to your credit card (<strong><span class="pmi-fallr-card-type"></span></strong> ending in <strong><span class="pmi-fallr-card-identifier"></span></strong>). Find these charges on your credit card statement or by calling your issuing institution and enter them into the fields below (in any order).
    <br /><br />
    <? if (ENVIRONMENT != 'production') : ?>
      <div class="pmi-fallr-ratios">
        Actual amounts are: <span class="pmi-fallr-ratio-1"></span>, <span class="pmi-fallr-ratio-2"></span>
      </div>
    <? endif ?>

    <? // if we want to include the payment methods // ?>
    <? if( isset($unverified_payment_methods) && is_array($unverified_payment_methods) && count($unverified_payment_methods) > 0 ) : ?>
      <select class="pmi-fallr-payment-methods <?= count($unverified_payment_methods) <= 1 ? 'hidden' : '' ?>">
        <? $paymentMethod = $this->load->model_temp('paymentmethod', true) ?>
        <? $count = 1 ?>
        <? foreach( $unverified_payment_methods as $method ) : ?>
          <? $paymentMethod->load($method) ?>
          <option <?= $count == 1 ? 'checked="checked"' : '' ?> value="<?= $paymentMethod->id ?>"><?= $paymentMethod->cardType() ?> ending in <?= $paymentMethod->identifier ?></option>
          <? $count++ ?>
        <? endforeach ?>
      </select>
      <br />
    <? endif ?>

    <div class="pmi-fallr-amount-fields">
      <?= form_label('Amount 1','amt1') ?>
      <?= form_input('amt1','','class="currency required pmi-fallr-ratio-field"') ?>
      <br />
      <?= form_label('Amount 2','amt1') ?>
      <?= form_input('amt2','','class="currency required pmi-fallr-ratio-field"') ?>
    </div>

    <div class="pmi-fallr-card-locked error hidden">
      Your payment method has been locked because you've entered the wrong amount 3 times.
      <br />
      To resolve the problem, please contact the HiretheWorld team at 1-888-771-9675 or by sending a message to support@hiretheworld.com.
    </div>

    <br />

    <div class="buttons">
      <a class="action medium pmi-fallr-submit-btn" href="#">Submit</a>
      <? if( !isset($in_workroom) ) : ?>
        <a class="action medium pmi-fallr-close-btn" href="#">Cancel</a>
      <? else: ?>
        <a class="action silver medium" href="<?= site_url() ?>">Back to Dashboard</a>
      <? endif ?>
    </div>
  </div>
</div>