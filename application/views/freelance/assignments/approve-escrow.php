<? $this->load->view('freelance/assignments/payments_summary'); ?>
<div class="span-17 prepend-1 append-1">
  <form id="payment-form" action="<?= site_url("freelance/assignments/processEscrowApproval/{$assignment->id}/$transaction_id") ?>" method="post">
    <div id="job-type" class="hidden"><?= $assignment->job()->type ?></div>
    <?= form_hidden('tax-rate', $assignment->taxRateNow()) ?>
    <?= form_hidden('fee-rate', $assignment->feeRateNow()) ?>

    <div class="span-15 prepend-top last">
      <span class="span-4 last align-right">Amount into Escrow:</span>
      <span class="span-2-5 align-right bold" id="escrow-amount"><?= money($amounts->raw) ?></span>
      <? $diff_total = (is_null($ledger->diff_total)) ? 0 : $ledger->diff_total->total ?>
      <? if (($diff_total < 0) && $assignment->job()->isFixed()): ?>
        <span class="unpaid-warning"><b>Warning</b>: Funding this amount will exceed the remaining budget for this project.</span>
        <span class="unpaid-warning-amount hidden" id="unpaid-warning-amount"><?= money($diff_total + $ledger->escrow_payment_overlap->total + $amounts->total) ?></span>
      <? endif ?>
    </div>

    <div class="span-15 prepend-top last fee-detail hidden">
      <span class="span-4 last align-right">+ Fee:</span>
      <span class="span-2-5 align-right bold" id="fee-amount"><?= money($amounts->htw) ?></span>
    </div>

    <div class="span-15 prepend-top last tax-detail<?= ($assignment->taxRateNow() > 0) ? '' : ' hidden' ?>">
      <span class="span-4 last align-right">+ Tax:</span>
      <span class="span-2-5 align-right bold" id="tax-amount"><?= money($amounts->tax) ?></span>
      <a href="#" id="tax-help" class="zenhelp" title="Sorry! Employers based in Canada are required to pay provincial taxes on the success fee charged to freelancers. <a href=&quot;http://hiretheworld.zendesk.com/entries/20972133-death-and-taxes&quot; target=&quot;_blank&quot;>Click here to learn more</a>."></a>
    </div>

    <div class="span-15 prepend-top last fee-tax-detail hidden">
      <span class="span-4 last align-right">+ Fee + Tax:</span>
      <span class="span-2-5 align-right bold" id="fee-tax-amount"><?= money($amounts->htw + $amounts->tax) ?></span>
      <a href="#" class="span-2-5 align-right" id="fee-tax-detail">(details)</a>
    </div>

    <hr class="span-7 prepend-1" />

    <div class="span-15 append-bottom last<?= ($assignment->taxRateNow() > 0) ? '' : ' hidden' ?>">
      <span class="span-4 last align-right">Total Charged:</span>
      <span class="span-2-5 align-right bold" id="total-charge"><?= money($amounts->total) ?></span>
    </div>

    <div class="span-17 last">
      <span class="span-4 last align-right">Memo:</span>
      <span class="required-spacer">&nbsp;</span>
      <span class="span-6"><?= $note ?></span>
    </div>

    <? if( !$this->auth_user->isHacked() ): ?>
      <div class="span-15 prepend-top last">
        <?= form_label($this->auth_user->securityQuestion()->question, 'answer', array('class'=>'span-4 last align-right required')) ?>
        <span class="required-spacer">*</span>
        <?= form_password('answer','', 'class="forget required"') ?>
      </div>
    <? endif ?>

    <div class="span-15 last agree">
      <?= form_checkbox('agree', '', false, 'class="required" id="agree"') ?>
      <span class="required">*</span>
      <?= form_label('I understand my account will be charged', 'agree') ?>
      <a href="#" id="contract-help" class="zenhelp" title="For more information about how your account will be charged, click <a href=&quot;http://hiretheworld.zendesk.com/entries/20892126-how-does-hiretheworld-charge-my-account&quot; target=&quot;_blank&quot;>here</a>."></a>
    </div>

    <div class="span-15 prepend-top append-bottom">
      <a class="action small last right" href="#" id="btn-submit">Fund Escrow</a>
      <a class="action small silver right" href="<?= site_url('freelance/assignments/payments/' . $assignment->id) ?>">Cancel</a>
    </div>

  </form>
</div>