<? $this->load->view('freelance/assignments/payments_summary'); ?>
<div class="span-17 prepend-1 append-1">
  <form id="payment-form" action="<?= site_url("freelance/assignments/processEscrowApproval/{$assignment->id}/$transaction_id") ?>" method="post">

    <div class="span-15 prepend-top last">
      <span class="span-4 last align-right">Freelancer Amount</span>
      <span class="span-3-5 prepend-half bold" id="escrow-amount"><?= money($amounts->escrow) ?></span>
    </div>

    <div class="span-15 prepend-top last">
      <span class="span-4 last align-right">+ Estimated Fee</span>
      <span class="span-3-5 prepend-half bold" id="fee-amount"><?= money($amounts->htw) ?></span>
    </div>

    <div class="span-15 prepend-top last<?= ($assignment->taxRate() > 0) ? '' : ' hidden' ?>">
      <span class="span-4 last align-right">+ Estimated Tax</span>
      <span class="span-3-5 prepend-half bold" id="tax-amount"><?= money($amounts->tax) ?></span>
    </div>

    <hr class="span-7 prepend-1" />

    <div class="span-15 append-bottom last">
      <span class="span-4 last bold align-right">Total:</span>
      <span class="span-3-5 prepend-half bold" id="total-charge"><?= money($amounts->total) ?></span>
      <? if ($ledger->diff_total->total < 0): ?>
        <div class="span-15 last">
          <span class="span-4 last">&nbsp;</span>
          <span class="span-10 prepend-half unpaid-warning"><span>warning: unpaid amount is only <span class="unpaid-warning-amount" id="unpaid-warning-amount"><?= money($ledger->diff_total->total + $amounts->total) ?></span></span></span>
        </div>
      <? endif ?>
    </div>

    <div class="span-17 last">
      <span class="span-4 last bold align-right">Notes:</span>
      <span class="span-3-5 prepend-half"><?= $note ?></span>
    </div>

    <div class="span-15 prepend-top last">
      <?= form_label('Your Password:', '', array('class'=>'span-4 last align-right required')) ?>
      <span style="color: red; float: left; margin-right: 20px;"> *</span>
      <?= form_password('password','', 'class="forget required"') ?>
    </div>

    <div class="span-15 last agree">
      <?= form_checkbox('agree', '', false, 'class="required" id="agree"') ?>
      <?= form_label('By checking this I understand that my credit card may be charged', 'agree') ?>
      <span style="color: red;">*</span>
    </div>

    <div class="span-15 prepend-top append-bottom">
      <a class="action small last right" href="#" id="btn-submit">Fund Escrow</a>
      <a class="action small silver right" href="<?= site_url('freelance/assignments/payments/' . $assignment->id) ?>">Cancel</a>
    </div>

  </form>
</div>