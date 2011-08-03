<h3>Payment Method Verified</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Your payment method was successfully verified:
</p>
<p>
  <strong>Method: <?= $paymentMethod->cardType() ?> Ending in <?= $paymentMethod->_html->identifier ?></strong>
</p>
<p>
  If you don't recognize this activity, please contact us immediately via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 ).
</p>
