<h3>Withdrawal Request Processed Successfully</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Your request for a withdrawal with the following information has been processed successfully:
</p>
<p>
  <strong>Amount: <?= money($withdrawal->amount) ?></strong><br />
  <strong>Method: <?= $withdrawal->method()->_html->name() ?></strong><br />
  <strong>Credentials: <?= $withdrawal->method()->_html->credentials() ?></strong>
</p>
<? if(isset($mtcn)): ?>
  <p>
    Your information for you to pick up your payment from Western Union is the following:<br />
    <strong>MTCN: <?= $mtcn ?></strong><br />
    <strong>Sender: Przemek Cerazy</strong><br />
    <strong>Country: Canada</strong>
  </p>
<? endif ?>

<p>If you don't recognize this activity, please contact us immediately via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 ).</p>