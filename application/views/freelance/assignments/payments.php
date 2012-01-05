<div class="span-5 first prepend-1">
  <div>In Escrow:</div>
  <span class="span-3">Total</span>
  <span class="span-2 last"><?= money($ledger->summary->total) ?></span>
  <span class="span-3">Available</span>
  <span class="span-2 last"><?= money($ledger->summary->escrow) ?></span>
  <? if( $this->auth_user->owns($job) ): ?>
    <a href="<?= site_url('freelance/assignments/fundEscrow').$assignment->id ?>" class="action small silver">Fund Escrow</a>
  <? else: ?>
    <a href="<?= site_url('freelance/assignments/requestEscrow').$assignment->id ?>" class="action small silver">Request Deposit</a>
  <? endif ?>
</div>
<div class="span-5">
  <div>Paid to Date:</div>
  <span class="span-3">Total</span>
  <span class="span-2 last"><?= money($ledger->employer_paid->debit) ?></span>
  <span class="span-3">Freelancer</span>
  <span class="span-2 last"><?= money($ledger->freelancer_paid->credit) ?></span>
  <? if( $this->auth_user->owns($job) ): ?>
    <a href="<?= site_url('freelance/assignments/makePayment').$assignment->id ?>" class="action small">Make a Payment</a>
  <? else: ?>
    <a href="<?= site_url('freelance/assignments/requestPayment').$assignment->id ?>" class="action small">Request Payment</a>
  <? endif ?>
</div>
<div class="span-5 prepend-1">
  <div>Requested:</div>
  <span class="span-3">Total</span>
  <span class="span-2 last"><?= money($ledger->proposed->total) ?></span>
  <span class="span-3">Available</span>
  <span class="span-2 last"><?= money($ledger->proposed->escrow) ?></span>

  <div>Pending:</div>
  <span class="span-3">Total</span>
  <span class="span-2 last"><?= money($ledger->pending->total) ?></span>
  <span class="span-3">Available</span>
  <span class="span-2 last"><?= money($ledger->pending->escrow) ?></span>
</div>

<div id="payments-history" class="span-17 prepend-top prepend-1 append-1">
  <table>
    <? $header = '
      <tr>
        <th class="t-date">Date</th>
        <th class="t-description">Description</th>
        <th class="t-action">Action</th>
        <th class="t-money">In Escrow</th>
        <th class="t-money">Paid Out</th>
      </tr>';
    ?>
    <thead><?= $header ?></thead>
    <tbody>
    <?
      foreach( $assignment->payments() as $payment ):
        $payment = $paymentObject->load($payment);
        $amount = ($this->auth_user->owns($assignment)) ? $payment->amount : $payment->amount * ( 1 - $assignment->feeRate() );
    ?>
      <tr>
        <td class="t-date"><strong><?= date_format(new DateTime($payment->date), 'M d, Y, h:ia') ?></strong></td>
        <td class="t-description">
          <strong><?= $payment->getSubtype() ?> <?= money($amount) ?></strong>
          <? if( !empty($payment->note) ): ?>
            <em><?= $payment->note ?></em>
          <? endif ?>
        </td>
        <td class="t-action">
          <strong class="icon-ok-small">
            <? if( $this->auth_user->owns($job) ): ?>
            You approved payment
            <? else: ?>
            Approved payment
            <? endif ?>
          </strong>
        </td>
        <td class="t-money">&nbsp;</td>
        <td class="t-money"><?= money($amount) ?></td>
      </tr>
    <? endforeach ?>
    </tbody>
    <tfoot><?= $header ?></tfoot>
  </table>
</div>
