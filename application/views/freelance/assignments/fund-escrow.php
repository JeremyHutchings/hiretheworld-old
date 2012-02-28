<? $this->load->view('freelance/assignments/payments_summary'); ?>
<div class="span-17 prepend-1 append-1">
  <form id="escrow-form" action="<?= site_url('freelance/assignments/processEscrow') ?>" method="post">
    <div id="job-type" class="hidden"><?= $assignment->job()->type ?></div>
    <?= form_hidden('source_id', $assignment->id, 'class="forget"') ?>
    <?= form_hidden('receiver', '', 'class="forget"') ?>
    <?= form_hidden('tax-rate', $assignment->taxRateNow()) ?>
    <?= form_hidden('fee-rate', $assignment->feeRateNow()) ?>

    <div class="span-15 prepend-top last">
      <?= form_label('Amount into Escrow:', '', array('class'=>'span-4 last align-right')) ?>
      <span class="required-spacer-dollar-sign">*</span>
      <span class="dollar-sign">$</span>
      <div class="span-10">
        <?= form_input('amount','','class="required number" autocomplete=off') ?>
        <div class="unpaid-warning hidden"><span><b>Warning</b>: This amount exceeds the remaining budget for this project.</span></div>
        <div class="hint">minimum escrow amount is $10.00</div>
        <span class="unpaid-warning-amount hidden" id="unpaid-warning-amount"><?= money($ledger->diff_total->raw + $ledger->escrow_payment_overlap->raw) ?></span>
      </div>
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
      <a href="#" id="tax-help" class="zenhelp" title="Sorry! Employers based in Canada are required to pay provincial taxes on the success fee charged to contractors. <a href=&quot;http://hiretheworld.zendesk.com/entries/20972133-death-and-taxes&quot; target=&quot;_blank&quot;>Click here to learn more</a>."></a>
    </div>

    <div class="span-15 prepend-top last fee-tax-detail hidden">
      <span class="span-4 last align-right">+ Fee + Tax:</span>
      <span class="span-2-5 align-right bold" id="fee-tax-amount"><?= money(0) ?></span>
      <a href="#" class="span-2-5 align-right" id="fee-tax-detail">(details)</a>
    </div>

    <hr class="span-7 prepend-1" />

    <div class="span-15 append-bottom last<?= ($assignment->taxRateNow() > 0) ? '' : ' hidden' ?>">
      <span class="span-4 last align-right">Total Charged:</span>
      <span class="span-2-5 align-right bold" id="total-amount"><?= money(0) ?></span>
    </div>

    <div class="span-17 last">
      <?= form_label('Memo:<br/><span class="char-count header-sm">70</span><span class="header-sm"> characters left</span>', '', array('class' => 'span-4 last align-right', 'for' => 'note')) ?>
      <span class="required-spacer">&nbsp;</span>
      <?= form_textarea('note', '', 'class="payment-memo" maxlength="70"') ?>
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