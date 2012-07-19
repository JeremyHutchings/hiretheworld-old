<? $this->load->view('freelance/assignments/payments_summary'); ?>
<? $in_escrow = Invoice::getRawEscrowAmount($assignment->project_get_project_id()) ?>
<div class="span-17 prepend-1 append-1">
  <form id="payment-form" action="<?= site_url("freelance/assignments/processPaymentApproval/{$assignment->id}/$transaction_id") ?>" method="post">
    <div id="job-type" class="hidden"><?= $assignment->type() ?></div>
    <?= form_hidden('inescrow', $in_escrow) ?>
    <?= form_hidden('tax-rate', $assignment->taxRateNow()) ?>
    <?= form_hidden('fee-rate', $assignment->feeRateNow()) ?>

    <div class="span-15 prepend-top">
      <span class="span-4 last bold align-right">Is this your final payment?</span>
      <span class="required-spacer">&nbsp;</span>
      <span class="span-2-5"><a class="action silver small last" href="<?= site_url('freelance/assignments/ending/' . $assignment->id) ?>">Make Final Payment</a></span>
    </div>

    <div class="span-15 prepend-top">
      <hr />
    </div>

    <div class="span-15 prepend-top last">
      <span class="span-4 last align-right">Payment Amount:</span>
      <span class="span-2-5 align-right bold" id="escrow-amount"><?= money($amounts->raw) ?></span>
      <?
        $proposed_freelancer = $ledger->proposed_freelancer->total - $amounts->total;
        $diff_todate = (is_null($ledger->diff_todate)) ? 0 : $ledger->diff_todate->total;
        $escrow_payment_overlap = ($ledger->summary->total < $proposed_freelancer) ? $ledger->summary->total : $proposed_freelancer;
        $unpaid = $diff_todate - $ledger->pending->total - $escrow_payment_overlap - $ledger->proposed_employer->total;
      ?>
      <? if (($unpaid < $amounts->total) && $assignment->job()->isFixed()): ?>
        <span class="unpaid-warning"><b>Warning</b>: Releasing this amount will exceed the remaining budget for this project.</span>
        <span class="unpaid-warning-amount hidden" id="unpaid-warning-amount"><?= money($unpaid) ?></span>
      <? endif ?>
    </div>

    <div class="span-12 prepend-5 prepend-top last<?= ($in_escrow > 0) ? '' : ' hidden' ?>">
      <?= form_checkbox('use_escrow', 1, false, 'id="use-escrow"') ?>
      <?= form_label('Use Escrow', 'use-escrow') ?>
      <?= zenhelp(false, 'For more information about how your account will be charged, click <a href="http://hiretheworld.zendesk.com/entries/20892126-how-does-hiretheworld-charge-my-account" target="_blank">here</a>.') ?>
    </div>

    <div class="span-12 prepend-5 last escrow-inuse hidden">
      <span class="hint">Note: We recommend leaving your funds in escrow until your final payment. If you pay out of escrow the designer may request you to redeposit funds prior to continuing to work.</span>
    </div>

    <div class="span-15 prepend-top escrow-inuse hidden">
      <span class="span-4 last align-right">- From Escrow:</span>
      <span class="span-2-5 align-right bold" id="escrow-used"><?= money(0) ?></span>
    </div>

    <hr class="span-7 prepend-1 hidden" />

    <div class="span-15 hidden">
      <span class="span-4 last align-right">Total Payment:</span>
      <span class="span-2-5 align-right bold" id="subtotal"><?= money(0) ?></span>
    </div>

    <div class="span-15 prepend-top last fee-detail hidden">
      <span class="span-4 last align-right">+ Fee:</span>
      <span class="span-2-5 align-right bold" id="fee-amount"><?= money($amounts->htw) ?></span>
    </div>

    <div class="span-15 prepend-top last tax-detail<?= ($assignment->taxRateNow() > 0) ? '' : ' hidden' ?>">
      <span class="span-4 last align-right">+ Tax:</span>
      <span class="span-2-5 align-right bold" id="tax-amount"><?= money($amounts->tax) ?></span>
    </div>

    <div class="span-15 prepend-top last fee-tax-detail hidden">
      <span class="span-4 last align-right">+ Fee + Tax:</span>
      <span class="span-2-5 align-right bold" id="fee-tax-amount"><?= money($amounts->htw + $amounts->tax) ?></span>
      <a href="#" class="span-2-5 align-right" id="fee-tax-detail">(details)</a>
    </div>

    <hr class="span-7 prepend-1<?= ($assignment->taxRateNow() > 0) ? '' : ' escrow-inuse hidden' ?>" />

    <div class="span-15 append-bottom last<?= ($assignment->taxRateNow() > 0) ? '' : ' escrow-inuse hidden' ?>">
      <span class="span-4 last align-right">Total Charged:</span>
      <span class="span-2-5 align-right bold" id="total-charge"><?= money($amounts->total) ?></span>
      <?= zenhelp(false, 'This amount will be charged to your HiretheWorld account. For more information about how your account will be charged, click <a href="http://hiretheworld.zendesk.com/entries/20892126-how-does-hiretheworld-charge-my-account" target="_blank">here</a>.') ?>
    </div>

    <div class="span-15 last">
      <span class="span-4 last align-right">Memo:</span>
      <span class="required-spacer">&nbsp;</span>
      <span class="span-6"><?= $note ?></span>
    </div>

    <? if (!$this->auth_user->hasAdmin()): ?>
      <div class="span-15 prepend-top last">
        <?= form_label($this->auth_user->question(), 'answer', array('class'=>'span-4 last align-right required')) ?>
        <span class="required-spacer">*</span>
        <?= form_password('answer','', 'class="forget required"') ?>
      </div>

      <div class="span-15 last agree">
        <?= form_checkbox('agree', '', false, 'class="required" id="agree"') ?>
        <span class="required">*</span>
        <?= form_label('I understand my account will be charged', 'agree') ?>
        <div class="error_placement"><?= zenhelp('contract', 'For more information about how your account will be charged, click <a href="http://hiretheworld.zendesk.com/entries/20892126-how-does-hiretheworld-charge-my-account" target="_blank">here</a>.') ?></div>
      </div>
    <? endif ?>

    <div class="span-15 prepend-top append-bottom">
      <a class="action small last right" href="#" id="btn-submit">Make Payment</a>
      <a class="action small silver right" href="<?= site_url('freelance/assignments/payments/' . $assignment->id) ?>">Cancel</a>
    </div>

  </form>
</div>
