<?
  $tries_left = 3 - $paymentMethod->tried;
  $tries_left_string = ($tries_left > 1) ? "$tries_left tries" : "1 try";
?>
<div class="span-18">
  <div class="portalBlock sectionEdit span-18">
    <div class="portalHeaderEdit span-18">
      <div class="span-10 prepend-1 last">Verify Payment Method</div>
    </div>
    <form id="payment-form" method="post" action="<?= site_url('users/processVerifyPaymentMethod/' . $paymentMethod->id) ?>">

      <div class="span-18 last">
        <div class="span-15 prepend-2 last prepend-top">
          Please enter the two amounts charged to this payment method (<?= $paymentMethod->cardType() ?> ending in <?= $paymentMethod->_html->identifier ?>).
        </div>
      </div>
      <div class="span-18 last">
        <div class="span-15 prepend-2 last prepend-top">
          You have <?= $tries_left_string ?> left.
          <? if (ENVIRONMENT != 'production'): ?>
            Actual amounts are: <?= $paymentMethod->ratio_amt_1 ?>, <?= $paymentMethod->ratio_amt_2 ?>
          <? endif ?>
        </div>
      </div>

      <div class="span-18 last prepend-top">
        <div class="span-8 align-right header-lg">
          <?= form_label('Amount 1','amt1') ?>
          <strong class="red">*</strong>
        </div>
        <div class="span-7 last">
          <?= form_input('amt1','','class="currency required"') ?>
        </div>
      </div>

      <div class="span-18 last prepend-top">
        <div class="span-8 align-right header-lg">
          <?= form_label('Amount 2','amt2') ?>
          <strong class="red">*</strong>
        </div>
        <div class="span-7 last">
          <?= form_input('amt2','','class="currency required"') ?>
        </div>
      </div>

      <div class="span-17 prepend-top append-bottom align-right last submit portalButtons" >
        <a class="btn-cancel action silver" href="<?= site_url('financials/payments/') ?>">Cancel</a>
        <a id="saveButton" class="btn-submit action" href="#">Submit</a>
      </div>

    </form>
  </div>
</div>