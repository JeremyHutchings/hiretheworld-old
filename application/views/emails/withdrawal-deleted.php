<h3>Withdrawal Method Removed</h3>
<p>Hello <?= $user->first_name ?>,</p>
<p>
  The following withdrawal method was just removed from your financial account:
</p>
<p>
  <strong>Method: <?= $withdrawalMethod->name() ?></strong><br />
  <strong>Credentials: <?= $withdrawalMethod->credentials() ?></strong>
<p>
  If you don't recognize this activity, please contact us immediately via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 ).
</p>
