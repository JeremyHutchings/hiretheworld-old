<div class="summary container span-4-5 prepend-1 last">
  <? if ($ledger->proposed->total > 0): ?>
    <div class="summary title">Requested</div>
    <span class="span-2-5 last ">Total</span>
    <span class="span-2 last summary funds"><?= money($ledger->proposed->total) ?></span>
    <span class="span-2-5 last">- Tax and Fees</span>
    <span class="span-2 last summary funds"><?= money($ledger->proposed->total - $ledger->proposed->escrow) ?></span>
    <span class="span-2-5 last">Available</span>
    <span class="span-2 last summary funds"><?= money($ledger->proposed->escrow) ?></span>
  <? else: ?>
    &nbsp;
  <? endif ?>
</div>
<? $next_class_internal = ($ledger->proposed->total > 0) && ($ledger->pending->total > 0); ?>
<div class="summary container <?= $next_class_internal ? 'internal' : '' ?> span-4-5 last">
  <? if ($ledger->pending->total > 0): ?>
    <div class="summary title">Pending</div>
    <span class="span-2-5 last">Total</span>
    <span class="span-2 last summary funds"><?= money($ledger->pending->total) ?></span>
    <span class="span-2-5 last">- Tax and Fees</span>
    <span class="span-2 last summary funds"><?= money($ledger->pending->total - $ledger->pending->escrow) ?></span>
    <span class="span-2-5 last">Available</span>
    <span class="span-2 last summary funds"><?= money($ledger->pending->escrow) ?></span>
  <? else: ?>
    &nbsp;
  <? endif ?>
</div>
<? $next_class_internal = ($ledger->pending->total > 0); ?>
<div class="summary container <?= $next_class_internal ? 'internal' : '' ?> span-4-5 last">
  <div class="summary title">In Escrow</div>
  <span class="span-2-5 last">Total</span>
  <span class="span-2 last summary funds"><?= money($ledger->summary->total) ?></span>
  <span class="span-2-5 last">- Tax and Fees</span>
  <span class="span-2 last summary funds"><?= money($ledger->summary->total - $ledger->summary->escrow) ?></span>
  <span class="span-2-5 last">Available</span>
  <span class="span-2 last summary funds"><?= money($ledger->summary->escrow) ?></span>
  <div class="escrow-button-container">
  <? if (isset($show_escrow_buttons) && $show_escrow_buttons && $assignment->isActive()): ?>
    <? if ($this->auth_user->owns($job)): ?>
      <a href="<?= site_url('freelance/assignments/fundEscrow/' . $assignment->id) ?>" class="span-3 action small silver">Fund Escrow</a>
    <? else: ?>
      <a href="<?= site_url('freelance/assignments/requestEscrow/' . $assignment->id) ?>" class="span-3 action small silver">Request Deposit</a>
    <? endif ?>
  <? endif ?>
  </div>
</div>
<div class="summary container internal span-4-5 last">
  <div class="summary title">Paid to Date</div>
  <span class="span-2-5 last">Total</span>
  <span class="span-2 last summary funds"><?= money($ledger->employer_paid->debit) ?></span>
  <span class="span-2-5 last">- Tax and Fees</span>
  <span class="span-2 last summary funds"><?= money($ledger->employer_paid->debit - $ledger->freelancer_paid->credit) ?></span>
  <span class="span-2-5 last">Available</span>
  <span class="span-2 last summary funds"><?= money($ledger->freelancer_paid->credit) ?></span>
  <div class="escrow-button-container">
  <? if (isset($show_escrow_buttons) && $show_escrow_buttons): ?>
    <? if ($this->auth_user->owns($job)): ?>
      <a href="<?= site_url('freelance/assignments/makePayment/' . $assignment->id) ?>" class="span-3 action small">Make a Payment</a>
    <? else: ?>
      <a href="<?= site_url('freelance/assignments/requestPayment/' . $assignment->id) ?>" class="span-3 action small">Request Payment</a>
    <? endif ?>
  <? endif ?>
  </div>
</div>
<? if (!isset($show_escrow_buttons)): ?>
  <div class="span-18 prepend-1 append-1 summary-footer"><hr></div>
<? endif ?>