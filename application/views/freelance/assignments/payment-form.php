<? $this->load->view('freelance/assignments/payments_summary'); ?>
<div class="span-17 prepend-1 append-1">
  <form id="payment-form" action="<?= site_url('freelance/assignments/processPayment') ?>" method="post">
    <?= form_hidden('source_id', $assignment->id, 'class="forget"') ?>
    <?= form_hidden('receiver', '', 'class="forget"') ?>
    <?= form_hidden('tax-rate', $assignment->taxRate()) ?>
    <?= form_hidden('fee-rate', $assignment->feeRate()) ?>

    <div class="span-15 prepend-top last">
      <?= form_label('Payment Type:','subtype', array('class'=>'span-4 last align-right')) ?>
      <span class="required-spacer">*</span>
      <?= form_dropdown('subtype', $subtypes, '', 'class="span-5 last required"') ?>
    </div>

    <div class="span-15 prepend-top last">
      <?= form_label('Amount:', '', array('class'=>'span-4 last align-right')) ?>
      <span class="required-spacer-dollar-sign">*</span>
      <span class="dollar-sign">$</span>
      <div class="span-10">
        <?= form_input('amount','','class="required number" autocomplete=off') ?>
        <div class="unpaid-warning hidden"><span>warning: unpaid amount is only <span class="unpaid-warning-amount" id="unpaid-warning-amount"><?= money($ledger->diff_total->raw) ?></span></span></div>
        <div class="hint">minimum payment amount is $1.00</div>
      </div>
    </div>

    <div class="span-15 prepend-top last">
      <span class="span-4 last align-right">Freelancer Amount</span>
      <span class="span-2-5 align-right bold" id="escrow-amount"><?= money(0) ?></span>
    </div>

    <div class="span-15 prepend-top last">
      <span class="span-4 last align-right">+ HiretheWorld Fee</span>
      <span class="span-2-5 align-right bold" id="fee-amount"><?= money(0) ?></span>
    </div>

    <div class="span-15 prepend-top last<?= ($assignment->taxRate() > 0) ? '' : ' hidden' ?>">
      <span class="span-4 last align-right">+ Tax</span>
      <span class="span-2-5 align-right bold" id="tax-amount"><?= money(0) ?></span>
    </div>

    <hr class="span-7 prepend-1" />

    <div class="span-15 append-bottom last">
      <?= form_label('Total:', '', array('class'=>'span-4 last align-right')) ?>
      <span class="required-spacer-dollar-sign">*</span>
      <span class="dollar-sign">$</span>
      <div class="span-10">
        <?= form_input('total','','class="required number" autocomplete=off') ?>
      </div>
    </div>

    <div class="span-17 last">
      <?= form_label('Memo:<br/><span class="char-count header-sm">70</span><span class="header-sm"> characters left</span>', '', array('class' => 'span-4 last align-right', 'for' => 'note')) ?>
      <span class="required-spacer">&nbsp;</span>
      <?= form_textarea('note', '', 'class="payment-memo" maxlength="70"') ?>
    </div>

    <div class="span-15 prepend-top last">
      <?= form_label('Your Password:', '', array('class'=>'span-4 last align-right required')) ?>
      <span class="required-spacer">*</span>
      <?= form_password('password','', 'class="forget required"') ?>
    </div>

    <div class="span-15 last agree">
      <?= form_checkbox('agree', '', false, 'class="required" id="agree"') ?>
      <?= form_label('By checking this I understand that my credit card may be charged', 'agree') ?>
      <span style="color: red;">*</span>
    </div>

    <div class="span-15 prepend-top append-bottom">
      <a class="action small last right" href="#" id="btn-submit">Make Payment</a>
      <a class="action small silver right" href="<?= site_url('freelance/assignments/payments/' . $assignment->id) ?>">Cancel</a>
    </div>

  </form>
</div>