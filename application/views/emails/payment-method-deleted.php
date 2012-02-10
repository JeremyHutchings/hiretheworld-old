<h3>Payment Method Removed</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  The following payment method has been removed from your HiretheWorld account:
</p>
<p>
  <strong>Method: <?= $paymentMethod->cardType() ?> Ending in <?= $paymentMethod->_html->identifier ?></strong><br />
<p>
  If you don't recognize this activity, please contact us immediately via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 ).
</p>
