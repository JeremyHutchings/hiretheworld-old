<h3>Payment Method Verified</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
<? if( !$auto ): ?>
  Your payment method was successfully verified:
<? else: ?>
  Congratulations! Your contest concluded successfully and your payment method has been successfully verified:
<? endif ?>
</p>
<p>
  <strong>Method: <?= $paymentMethod->cardType() ?> Ending in <?= $paymentMethod->_html->identifier ?></strong>
</p>
<p>
  If you don't recognize this activity, please contact us immediately via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 ).
</p>
