<h3>Payment Method Added</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  You have successfully added the following payment method to your account at HiretheWorld:
</p>
<p>
  <strong>Method: <?= $paymentMethod->cardType() ?> Ending in <?= $paymentMethod->_html->identifier ?></strong>
</p>
<? if( $paymentMethod->is('inProgress') ): ?>
  <p>
    You’re almost done! Last Step: Confirm Your Card
  </p>

  <ol>
    <li>HiretheWorld made two charges to your credit card which will appear on your statement within 3 days.<br /></li>
    <li>Find these charges by reviewing your statement or calling your issuing institution.<br /></li>
    <li>Enter these two amounts into the corresponding fields in the “payment methods” screen.<br /></li>
  </ol>

  <p>
    It is important that your phone number and email address in your <a href="<?= email_url('settings', false, $email_address) ?>">settings</a> are correct because we may need to contact you to finish validating your credit card.
  </p>
<? endif ?>
<p>
  If you don't recognize this activity, please contact us immediately via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 ).
</p>
