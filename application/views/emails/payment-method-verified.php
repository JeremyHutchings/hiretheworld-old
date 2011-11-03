<h3>Payment Method Verified</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
<? if( !$auto ): ?>
  Great News! Your payment method, ending in <?= $paymentMethod->_html->identifier ?>, has been verified. You can now hire contractors from HiretheWorld.
<? else: ?>
  Congratulations! Your contest concluded successfully and your payment method, ending in <?= $paymentMethod->_html->identifier ?>, has been verified.
<? endif ?>
</p>
