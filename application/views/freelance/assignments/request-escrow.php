<div id="payment-form-header" class="span-17 prepend-top prepend-1 append-1">
  <span class="header-xlg span-12">Request Escrow Deposit</span>
  <hr />
</div>

<div class="span-17 prepend-1 append-1">
  <form id="payment-form" action="<?= site_url('freelance/assignments/processEscrowRequest') ?>" method="post">
    <?= form_hidden('source_id', $assignment->id, 'class="forget"') ?>

    <div class="span-15 prepend-top last">
      <div><?= form_label('Deposit Amount:') ?></div>
      <span class="dollar-sign">$</span>
      <?= form_input('amount','','class="required number span-3" autocomplete=off') ?>
    </div>

    <div class="span-15 last">
      <?= form_label('Notes:') ?>
      <span class="dollar-sign">&nbsp;</span>
      <?= form_textarea('note', '', '') ?>
    </div>

    <div class="span-6 prepend-10 last prepend-top">
      <a class="action small silver" href="<?= site_url('freelance/assignments/payments').$assignment->id ?>">Cancel</a>
      <a class="action small" href="#" id="btn-submit">Send Request</a>
    </div>
  </form>
</div>