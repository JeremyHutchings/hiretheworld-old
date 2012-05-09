<h3>You got Paid!</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Congratulations <?= $user->_html->user_name ?>!,</p>
<p>
You’ve just received your first payment from your employer. Click <a href="<?=email_url('financials/withdrawls', false, $email_address) ?>">here</a> to begin withdrawing your money from HiretheWorld.
</p>
<p>If you aren’t sure how to do this, click <a href="http://hiretheworld.zendesk.com/entries/20680136-withdrawing-your-earnings">here</a> to learn more about the withdrawal process.
</p>
<p>
Thanks!<br/>
HTW Team
</p>