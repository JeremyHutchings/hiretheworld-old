<h3>Payment Method Expiring</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  This is a friendly reminder that your <?= $paymentMethod->cardType() ?> ending in <?= $paymentMethod->_html->identifier ?> is set to expire in the next 2 weeks. Please be sure to add a new payment method to your HiretheWorld account if you have ongoing contracts or if you are planning to start any new design projects.
</p>
<p>
  Thanks!
</p>