<h3>Credit Transfer Sent</h3>
<p>Hello <?= $user->_html->first_name ?>,	</p>
<? if( $payment->is(payment::$_TYPES['assignment']) or $payment->is(payment::$_TYPES['freelance final payment']) ): ?>
  <p>
    You just sent a payment of <?= money($payment->amount($user)) ?> to <?= $payment->source()->provider()->_html->displayName() ?> for "<?= $payment->source()->application()->_html->provider_title ?>".
  </p>
<? else: ?>
  <p>
    You just sent a refund of <?= money($payment->amount($user)) ?> to <?= $payment->source()->job()->owner()->_html->displayName() ?> for "<?= $payment->source()->application()->_html->provider_title ?>".
  </p>
<? endif ?>
<? if( !$payment->funded and $user->owns($payment->source()->job()) ): ?>
  <p>
    Please note that this is strictly a credit transfer and your credit card has not been charged yet. You can see the details of all your transactions under your <a href="<?= HTW.'financials' ?>">financial activities</a>.
  </p>
<? elseif( !$payment->funded ): ?>
  <p>Please note that this is strictly a credit transfer. You will not be able to withdraw this amount from your account until <?= $payment->source()->provider()->_html->displayName() ?> has funded this transfer. You can view all your transactions under your <a href="<?= HTW.'financials' ?>">financial activities</a>.</p>
<? endif ?>
