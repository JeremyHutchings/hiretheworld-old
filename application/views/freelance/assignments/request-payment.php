<? $this->load->view('freelance/assignments/payments_summary'); ?>
<div class="span-17 prepend-1 append-1">
  <form id="payment-form" action="<?= site_url('freelance/assignments/processPaymentRequest') ?>" method="post">
    <div id="job-type" class="hidden"><?= $assignment->job()->type ?></div>
    <?= form_hidden('source_id', $assignment->id, 'class="forget"') ?>
    <?= form_hidden('receiver', '', 'class="forget"') ?>
    <?= form_hidden('tax-rate', $assignment->taxRateNow()) ?>
    <?= form_hidden('fee-rate', $assignment->feeRateNow()) ?>

    <div class="span-15 prepend-top last">
      <?= form_label('Total to Release:', '', array('class'=>'span-4 last align-right')) ?>
      <span class="required-spacer-dollar-sign">*</span>
      <span class="dollar-sign">$</span>
      <div class="span-10">
        <?= form_input('amount','','class="required number" autocomplete=off') ?>
        <div class="unpaid-warning hidden"><span><b>Warning</b>: This amount exceeds the remaining budget for this project.</span></div>
        <div class="hint">minimum payment amount is $1.00</div>
        <span class="unpaid-warning-amount hidden" id="unpaid-warning-amount"><?= money($ledger->diff_todate->raw - $ledger->pending->raw - $ledger->escrow_payment_overlap->raw - $ledger->proposed_employer->raw) ?></span>
        </div>
    </div>

    <div class="span-15 last fee-detail">
      <span class="span-4 last align-right">- 10% Success Fee:</span>
      <span class="span-2-5 align-right bold" id="fee-amount"><?= money(0) ?></span>
      <a href="#" id="fee-help" class="zenhelp" title="This fee allows us to maintain the site and to bring in more work and more clients for you and your business."></a>
    </div>

    <hr class="span-7 prepend-1" />

    <div class="span-15 append-bottom last">
      <?= form_label('Paid to You:', '', array('class'=>'span-4 last align-right')) ?>
      <span class="required-spacer-dollar-sign">*</span>
      <span class="dollar-sign">$</span>
      <div class="span-10">
        <?= form_input('freelancer','','class="required number" autocomplete=off') ?>
      </div>
    </div>

    <div class="span-15 prepend-top last tax-detail hidden">
      <span class="span-4 last align-right">+ Tax:</span>
      <span class="span-2-5 align-right bold" id="tax-amount"><?= money(0) ?></span>
    </div>

    <div class="span-15 prepend-top last fee-tax-detail hidden">
      <span class="span-4 last align-right">+ Fee + Tax:</span>
      <span class="span-2-5 align-right bold" id="fee-tax-amount"><?= money(0) ?></span>
      <a href="#" class="span-2-5 align-right" id="fee-tax-detail">(details)</a>
    </div>

    <div class="span-15 append-bottom last hidden">
      <span class="span-4 last align-right">Total Charged:</span>
      <span class="span-2-5 align-right bold" id="total-amount"><?= money(0) ?></span>
    </div>

    <div class="span-17 last">
      <?= form_label('Memo:<br/><span class="char-count header-sm">70</span><span class="header-sm"> characters left</span>', '', array('class' => 'span-4 last align-right', 'for' => 'note')) ?>
      <span class="required-spacer">&nbsp;</span>
      <?= form_textarea('note', '', 'class="payment-memo" maxlength="70"') ?>
    </div>

    <div class="span-15 prepend-top append-bottom">
      <a class="action small last right" href="#" id="btn-submit">Send Request</a>
      <a class="action small silver right" href="<?= site_url('freelance/assignments/payments/' . $assignment->id) ?>">Cancel</a>
    </div>

  </form>
</div>