<h3>Credit Transfer Received</h3>
<p>Hello <?= $user->first_name ?>,</p>
<? if( $payment->is(payment::$_TYPES['assignment']) ): ?>
  <p>
    You just received a payment of <?= money($payment->amount($user)) ?> from <?= $payment->source()->job()->owner()->displayName() ?> for "<?= $payment->source()->provider_title ?>".
  </p>
<? else: ?>
  <p>
    You just received a payment of <?= money($payment->amount($user)) ?> from <?= $payment->source()->provider()->displayName() ?> for "<?= $payment->source()->provider_title ?>".
  </p>
<? endif ?>
<? if( !$payment->funded and $payment->is(payment::$_TYPES['assignment']) ): ?>
  <p>
    Please note that this is strictly a credit transfer. You will not be able to withdraw this amount from your account until <?= $payment->source()->job()->owner()->displayName() ?> has funded this transfer. You can view all your transactions under your <a href="<?= HTW.'financials' ?>">financial activities</a>.
  </p>
<? elseif( !$payment->funded ): ?>
  <p>
    Please note that this is strictly a credit transfer. You will not be able to withdraw this amount from your account until <?= $payment->source()->provider()->displayName() ?> has funded this transfer. You can view all your transactions under your <a href="<?= HTW.'financials' ?>">financial activities</a>.
  </p>
<? endif ?>
