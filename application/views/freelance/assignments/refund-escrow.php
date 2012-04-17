<? $this->load->view('freelance/assignments/payments_summary'); ?>
<div class="span-17 prepend-1 append-1">
  <form id="refund-form" action="<?= site_url('freelance/assignments/processRefund') ?>" method="post">
    <div id="job-type" class="hidden"><?= $assignment->job()->type ?></div>
    <?= form_hidden('source_id', $assignment->id, 'class="forget"') ?>
    <?= form_hidden('receiver', '', 'class="forget"') ?>
    <?= form_hidden('tax-rate', $assignment->taxRateNow()) ?>
    <?= form_hidden('fee-rate', $assignment->feeRateNow()) ?>

    <div class="span-15 prepend-top last">
      <?= form_label('Refund Amount:', '', array('class'=>'span-4 last align-right')) ?>
      <span class="required-spacer-dollar-sign">*</span>
      <span class="dollar-sign">$</span>
      <div class="span-10">
        <?= form_input('amount','','class="required number" autocomplete=off') ?>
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
      <span class="span-4 last align-right">+ Prepaid Tax:</span>
      <span class="span-2-5 align-right bold" id="tax-amount"><?= money(0) ?></span>
      <?= zenhelp('tax', 'Sorry! Employers based in Canada are required to pay provincial taxes on the success fee charged to freelancers. <a href="http://hiretheworld.zendesk.com/entries/20972133-death-and-taxes" target="_blank">Click here to learn more</a>.') ?>
    </div>

    <div class="span-15 prepend-top last fee-tax-detail hidden">
      <span class="span-4 last align-right">+ Fee + Tax:</span>
      <span class="span-2-5 align-right bold" id="fee-tax-amount"><?= money(0) ?></span>
      <a href="#" class="span-2-5 align-right" id="fee-tax-detail">(details)</a>
    </div>

    <hr class="span-7 prepend-1" />

    <div class="span-15 append-bottom last<?= ($assignment->taxRateNow() > 0) ? '' : ' hidden' ?>">
      <span class="span-4 last align-right">Total Refunded:</span>
      <span class="span-2-5 align-right bold" id="total-charge"><?= money(0) ?></span>
    </div>

    <div class="span-17 last">
      <?= form_label('Memo:<br/><span class="char-count header-sm">70</span><span class="header-sm"> characters left</span>', '', array('class' => 'span-4 last align-right', 'for' => 'note')) ?>
      <span class="required-spacer">&nbsp;</span>
      <?= form_textarea('note', '', 'class="payment-memo" maxlength="70"') ?>
    </div>

    <div class="span-15 prepend-top append-bottom">
      <a class="action small last right" href="#" id="btn-submit">Refund Escrow</a>
      <a class="action small silver right" href="<?= site_url('freelance/assignments/payments/' . $assignment->id) ?>">Cancel</a>
    </div>

  </form>
</div>