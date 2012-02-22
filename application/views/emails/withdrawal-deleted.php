<h3>Withdrawal Method Removed</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  The following withdrawal method has been removed from your financial account:
</p>
<p>
  <strong>Method: <?= $withdrawalMethod->_html->name() ?></strong><br />
  <strong>Credentials: <?= $withdrawalMethod->_html->credentials() ?></strong>
<p>
  If you don't recognize this activity, please contact us immediately via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 ).
</p>
