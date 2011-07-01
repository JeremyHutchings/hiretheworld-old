<h3>Payment Method Added</h3>
<p>Hello <?= $user->first_name ?>,</p>
<p>
  A new payment method was just added to your financial account:
</p>
<p>
  <strong>Method: <?= $paymentMethod->cardType() ?> Ending in <?= $paymentMethod->identifier ?></strong>
</p>
<!--<p>
  <? if( $paymentMethod->requiresManualVerification() ): ?>
    Please note that this payment method requires verification in order to be used for future transactions. You can verify your card by going to your <a href="<?= HTW.'financials/payments/' ?>">Payment Methods</a> section, under your financials.
  <? else: ?>
    We have made one small transaction using this payment method. In order to verify your payment method, go to your <a href="<?= site_url('financials/payments') ?>">Payment Methods</a> section, under your financials. Then click the verify link for this payment method. Enter the transaction amount from your statement. You can also get the transaction amount from your banking institution. This payment method will not be activated until verified. The transaction amount is in US dollars, so if you are verifying a non-USD payment method, make sure you enter the original USD amount.
  <? endif ?>
</p>-->
<p>
  If you don't recognize this activity, please contact us immediately via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 ).
</p>
