<h3>Payment Failed</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  We tried to process a payment of <?= money($balance) ?> using the following method, but it was rejected:
</p>
<p>
  <strong>Method: <?= $paymentMethod->cardType() ?> Ending in <?= $paymentMethod->_html->identifier ?></strong><br />
</p>
<p>
  Please make sure to update your payment methods immediately. You can do this by visiting your <a href="<?= email_url('financials/payments', false, $email_address) ?>">financial section</a>. If you require assistance, please contact us by email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 ).
</p>
