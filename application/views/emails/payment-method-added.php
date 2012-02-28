<h3>Payment Method Added</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  A new payment method has been added to your financial account:
</p>
<p>
  <strong>Method: <?= $paymentMethod->cardType() ?> Ending in <?= $paymentMethod->_html->identifier ?></strong>
</p>
<? if( $paymentMethod->is('inProgress') ): ?>
  <p>
    Your payment method requires verification. Credit Card verification is done through HiretheWorld. In order for us to validate your credit card, we may need to <a href="<?= site_url('settings') ?>">contact you</a>. It is important that your phone number and email address in your <a href="<?= site_url('settings') ?>">settings</a> are correct.
  </p>
<? endif ?>
<p>
  If you don't recognize this activity, please contact us immediately via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 ).
</p>
