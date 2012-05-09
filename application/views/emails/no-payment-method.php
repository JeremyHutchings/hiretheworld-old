<h3>Urgent: Set Up Your Payment Method</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Your account shows a negative balance of <?= money($balance) ?>, but you have not set up a primary payment method with us yet. Please make sure you visit the <a href="<?= email_url('financials/payments', false, $email_address) ?>">financial</a> section of your dashboard (at the top right) to set up a payment method. If you need assistance, please contact us via email ( support@hiretheworld.com ) or phone( 1-888-771-9675 ).
</p>
