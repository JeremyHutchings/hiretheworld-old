<h3>Withdrawal Method Added</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  A new withdrawal method has been added to your financial account:
</p>
<p>
  <strong>Method: <?= $withdrawalMethod->_html->name() ?></strong><br />
  <strong>Credentials: <?= $withdrawalMethod->_html->credentials() ?></strong>
<p>
  If you don't recognize this activity, please contact us immediately via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 ).
</p>
