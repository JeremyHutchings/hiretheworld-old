<h3>Payment Method Added</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  A new payment method was just added to your financial account:
</p>
<p>
  <strong>Method: <?= $paymentMethod->cardType() ?> Ending in <?= $paymentMethod->_html->identifier ?></strong>
</p>
<p>
  If you don't recognize this activity, please contact us immediately via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 ).
</p>
