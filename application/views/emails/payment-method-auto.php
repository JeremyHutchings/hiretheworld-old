<h3>Payment Method Now Primary Verified</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Congratulations! Your contest concluded successfully and your payment method has been successfully verified:
</p>
<p>
  <strong>Method: <?= $paymentMethod->cardType() ?> Ending in <?= $paymentMethod->_html->identifier ?></strong>
</p>
<p>
<? if( !$wasPrimary ): ?>
  The payment method you used for the contest has been set as your primary verified payment method. 
<? else: ?>
  The payment method you used for the contest is now your primary verified payment method. 
<? endif ?>
  This means it's now easier than ever to start future contests and hire your favourite HiretheWorld talent through our <a href="<?= site_url('how-it-works/hire-a-freelance-contractor') ?>">Contractor platform</a>. If you need a website programmed, designs modified, or anything else that can be done through the Internet, this is the place to get your work done quickly, easily and affordably.
</p>
<p>
  If you do not wish this payment method to be your primary payment method, you can find the payment settings in the financial section of your dashboard. Details can be found in our <a href="http://hiretheworld.zendesk.com/entries/20351308-how-do-i-change-my-primary-payment-method">help section</a>.
</p>
<p>
  If you do decide to set a different card as primary, be aware that it will not be verified and will require you to go through the verification process. 
</p>
<p>
  Thanks very much!
</p>
<p>
  If you don't recognize this activity, please contact us immediately via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 ).
</p>