<? if( $paymentMethod->is('active') ): ?>
  <h3>New Payment Method</h3>
  <p>There is a new payment method added to <a href="<?= site_url('profile/'.$paymentMethod->owner()->user_name) ?>"><?= $paymentMethod->owner()->user_name ?></a>'s profile. This payment method successfullly passed IP Validation checks, and didn't raise any flags.</p>
<? elseif( $paymentMethod->is('inProgress') ): ?>
  <h3>New Payment Method requires verification</h3>
  <p>There is a new payment method added to <a href="<?= site_url('profile/'.$paymentMethod->owner()->user_name) ?>"><?= $paymentMethod->owner()->user_name ?></a>'s profile. This payment method requires verification. You will need to verify that the payment method belongs to the actual user of the site. If your're comfortable that this is a legit payment method, you can approve it <a href="<?= site_url('admin/listPaymentMethods') ?>">here</a></p>
<? endif ?>
