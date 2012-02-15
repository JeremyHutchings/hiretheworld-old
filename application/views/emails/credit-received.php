<h3>Credit Transfer Received</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  You just received a payment of <?= money($payment->amount($user)) ?> from <?= $payment->source()->job()->owner()->_html->displayName() ?> for "<?= $payment->source()->application()->_html->provider_title ?>".
<p>
  Please note that this is strictly a credit transfer. You will not be able to withdraw this amount from your account until <?= $payment->source()->provider()->_html->displayName() ?> has funded this transfer. You can view all your transactions under your <a href="<?= HTW.'financials' ?>">financial activities</a>.
</p>
