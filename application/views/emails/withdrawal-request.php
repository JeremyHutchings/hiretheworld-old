<h3>Withdrawal Request Received</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  A new withdrawal request was just received:
</p>
<p>
  <strong>Amount: <?= money($withdrawal->amount) ?></strong><br />
  <strong>Method: <?= $withdrawal->method()->_html->name() ?></strong><br />
  <strong>Credentials: <?= $withdrawal->method()->_html->credentials() ?></strong>
</p>
<p>If this information is correct, you do not need to do anything further.  Your payment will be delivered to you, via the method you requested, according to HireTheWorld's <a href="https://hiretheworld.zendesk.com/entries/20702071-deposit-schedule">Deposit Schedule</a>.  Note that your transaction may still be subject to fees from the company you have chosen to transfer funds with.</p>
<p>If you don't recognize this activity, please contact us immediately via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 ).</p>