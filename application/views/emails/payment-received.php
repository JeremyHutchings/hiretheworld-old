<h3>Payment Received. Thank You.</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>, </p>
<p>
  This is an email to confirm that a payment of <?= money($balance) ?> was processed from the following payment method:
</p>
<p>
  <strong>Method: <?= $paymentMethod->cardType() ?> Ending in <?= $paymentMethod->_html->identifier ?></strong>
</p>
<p>
  You can see the details of all your transactions under your <a href="<?= email_url('financials', false, $email_address) ?>">financial activities</a>.
</p>
