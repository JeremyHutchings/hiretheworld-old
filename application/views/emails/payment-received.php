<h3>Payment Received. Thank You.</h3>
<p>Hello <?= $user->_html->first_name ?>,	</p>
<p>
  This is an email to confirm that a payment of <?= money($balance) ?> was processed from the following payment method:
</p>
<p>
  <strong>Method: <?= $paymentMethod->cardType() ?> Ending in <?= $paymentMethod->_html->identifier ?></strong>
</p>
<p>
  You can see the details of all your transactions under your <a href="<?= HTW.'financials' ?>">financial activities</a>.
</p>
