<? $this->load->view('freelance/assignments/payments_summary'); ?>
<? $in_escrow = Invoice::getRawEscrowAmount($assignment->project_get_project_id()) ?>
<div class="span-17 prepend-1 append-1">
  <form id="payment-form" action="<?= site_url('freelance/assignments/processPayment') ?>" method="post">
    <div id="job-type" class="hidden"><?= $assignment->type() ?></div>
    <?= form_hidden('source_id', $assignment->id, 'class="forget"') ?>
    <?= form_hidden('receiver', '', 'class="forget"') ?>
    <?= form_hidden('inescrow', $in_escrow) ?>
    <?= form_hidden('tax-rate', $assignment->taxRateNow()) ?>
    <?= form_hidden('fee-rate', $assignment->feeRateNow()) ?>

    <div class="span-15 prepend-top last hidden">
      <?= form_label('Payment Type:','subtype', array('class'=>'span-4 last align-right')) ?>
      <?= zenhelp('payment', '<ul><li>A milestone payment is a part of the overall project budget, paid out as work is completed.</li><li>A bonus payment is not part of the overall budget and is used when your freelancer has exceeded your expectations.</li><li>An expense reimbursement covers any costs your freelancer incurred while completing your project</li></ul>') ?>
      <span class="required-spacer">*</span>
      <?= form_dropdown('subtype', $subtypes, '', 'class="span-5 last"') ?>
    </div>

    <div class="span-15 prepend-top">
      <span class="span-4 last bold align-right">Is this your final payment?</span>
      <span class="required-spacer">&nbsp;</span>
      <span class="span-2-5"><a class="action silver small last" href="<?= site_url('freelance/assignments/ending/' . $assignment->id) ?>">Make Final Payment</a></span>
    </div>

    <div class="span-15 prepend-top">
      <hr />
    </div>

    <div class="span-15 prepend-top last">
      <?= form_label('Payment Amount:', '', array('class'=>'span-4 last align-right')) ?>
      <span class="required-spacer-dollar-sign">*</span>
      <span class="dollar-sign">$</span>
      <div class="span-10">
        <?= form_input('amount','','class="required number" autocomplete=off') ?>
        <div class="unpaid-warning hidden"><span><b>Warning</b>: This amount exceeds the remaining budget for this project.</span></div>
        <div class="hint">Minimum payment amount is $1.00.</div>
        <span class="unpaid-warning-amount hidden" id="unpaid-warning-amount"><?= money($ledger->diff_todate->raw - $ledger->pending->raw - $ledger->escrow_payment_overlap->raw - $ledger->proposed_employer->raw) ?></span>
      </div>
    </div>

    <div class="span-12 prepend-5 last<?= ($in_escrow > 0) ? '' : ' hidden' ?>">
      <?= form_checkbox('use_escrow', 1, false, 'id="use-escrow"') ?>
      <?= form_label('Use Escrow', 'use-escrow') ?>
      <?= zenhelp(false, 'For more information about how your account will be charged, click <a href="http://hiretheworld.zendesk.com/entries/20892126-how-does-hiretheworld-charge-my-account" target="_blank">here</a>.') ?>
    </div>

    <div class="span-12 prepend-5 last escrow-inuse hidden">
      <span class="hint">Note: We recommend leaving your funds in escrow until your final payment. If you pay out of escrow the freelancer may request you to redeposit funds prior to continuing to work.</span>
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

    <div class="span-15 last hidden">
      <?= form_label('Freelancer Amount:', '', array('class'=>'span-4 last align-right')) ?>
      <span class="required-spacer-dollar-sign">*</span>
      <span class="dollar-sign">$</span>
      <div class="span-10">
        <?= form_input('freelancer','','class="required number" autocomplete=off') ?>
      </div>
    </div>

    <div class="span-15 prepend-top last fee-detail hidden">
      <span class="span-4 last align-right">+ Fee:</span>
      <span class="span-2-5 align-right bold" id="fee-amount"><?= money(0) ?></span>
    </div>

    <div class="span-15 prepend-top last tax-detail<?= ($assignment->taxRateNow() > 0) ? '' : ' hidden' ?>">
      <span class="span-4 last align-right">+ Tax:</span>
      <span class="span-2-5 align-right bold" id="tax-amount"><?= money(0) ?></span>
    </div>

    <div class="span-15 prepend-top last fee-tax-detail hidden">
      <span class="span-4 last align-right">+ Fee + Tax:</span>
      <span class="span-2-5 align-right bold" id="fee-tax-amount"><?= money(0) ?></span>
      <a href="#" class="span-2-5 align-right" id="fee-tax-detail">(details)</a>
    </div>

    <hr class="span-7 prepend-1<?= ($assignment->taxRateNow() > 0) ? '' : ' escrow-inuse hidden' ?>" />

    <div class="span-15 append-bottom last<?= ($assignment->taxRateNow() > 0) ? '' : ' escrow-inuse hidden' ?>">
      <span class="span-4 last align-right">Total Charged:</span>
      <span class="span-2-5 align-right bold" id="total-charge"><?= money(0) ?></span>
      <?= zenhelp(false, 'This amount will be charged to your HiretheWorld account. For more information about how your account will be charged, click <a href="http://hiretheworld.zendesk.com/entries/20892126-how-does-hiretheworld-charge-my-account" target="_blank">here</a>.') ?>
    </div>

    <div class="span-15 last">
      <?= form_label('Memo:<br/><span class="char-count header-sm">70</span><span class="header-sm"> characters left</span>', '', array('class' => 'span-4 last align-right', 'for' => 'note')) ?>
      <span class="required-spacer">&nbsp;</span>
      <?= form_textarea('note', '', 'class="payment-memo" maxlength="70"') ?>
    </div>

    <? if (!$this->auth_user->hasAdmin()): ?>
      <div class="span-15 prepend-top last">
        <?= form_label($this->auth_user->question(), 'answer', array('class'=>'span-4 last align-right required pwordfield')) ?>
        <span style="color: red; float: left; margin-right: 20px;"> *</span>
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
