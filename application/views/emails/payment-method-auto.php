<h3>Payment Method Auto-Verified</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Since your contest successfully completed, your payment method was automatically verified:
</p>
<p>
  <strong>Method: <?= $paymentMethod->cardType() ?> Ending in <?= $paymentMethod->_html->identifier ?></strong>
</p>
<p>
<? if( $paymentMethod->primary == 1 ): ?>
  As this payment method is your primary one, you may now hire a Contractor for a specific job you have in mind!
<? else: ?>
  As this payment method is not your primary one, please note that you need a verified primary method to hire a Contractor for a specific job you have in mind.
<? endif ?>
</p>
<p>
  If you don't recognize this activity, please contact us immediately via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 ).
</p>
