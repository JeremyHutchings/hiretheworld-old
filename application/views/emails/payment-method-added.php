<h3>Payment Method Added</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  A new payment method was just added to your financial account:
</p>
<p>
  <strong>Method: <?= $paymentMethod->cardType() ?> Ending in <?= $paymentMethod->_html->identifier ?></strong>
</p>
<? if( $paymentMethod->is('inProgress') ): ?>
  <p>
    Your payment method requires verification. Credit Card verification is done through HireTheWorld. Once we determine that your credit card is valid and it belongs to you, we will verify it. In order for us to validate your credit card, we may need to <a href="<?= site_url('users/contactInformation') ?>">contact you</a>. It is important that your phone number and email address in your <a href="<?= site_url('users/contactInformation') ?>">profile</a> are correct.
  </p>
<? endif ?>
<p>
  If you don't recognize this activity, please contact us immediately via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 ).
</p>
