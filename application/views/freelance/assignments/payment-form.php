<div id="workroom" class="container prepend-top">
  <div class="span-24">
    <? $this->load->view('freelance/assignments/header'); ?>
  </div>

  <div class="span-5 last">
    <? $this->load->view('freelance/assignments/sidebar'); ?>
  </div>

  <div id= "workroom-content" class="span-19 last">
    <div id="payment-form-header" class="span-17 prepend-top prepend-1 append-1">
      <span class="header-xlg span-12">Make a Payment</span>
      <hr />
    </div>

    <div class="span-17 prepend-1 append-1">
      <form id="payment-form" action="<?= site_url('freelance/assignments/pay') ?>" method="post">
        <?= form_hidden('source_id', $assignment->id, 'class="forget"') ?>
        <?= form_hidden('receiver', '', 'class="forget"') ?>
        <?= form_hidden('tax-rate', $assignment->taxRate()) ?>
        <?= form_hidden('fee-rate', $assignment->feeRate()) ?>

        <div class="span-15 prepend-top last">
          <?= form_label('Payment Type:','subtype') ?>
          <span class="dollar-sign">&nbsp;</span>
          <?= form_dropdown('subtype',$subtypes,'','class="span-5 last required"') ?> 
        </div>
        <div class="span-15 prepend-top last">
          <div><?= form_label('Amount:') ?></div>
          <span class="dollar-sign">$</span>
          <?= form_input('amount','','class="required number span-3" autocomplete=off') ?>
        </div>
        <div class="span-15 prepend-top last">
          <span class="label">+ Tax</span>
          <span class="span-3" id="tax"><?= money(0) ?></span>
        </div>
        
        <hr class="span-7 prepend-1" />
        
        <div class="span-15 append-bottom last">
          <span class="label bold">Total:</span>
          <span class="span-3 bold" id="total-charge"><?= money(0) ?></span>
        </div>

        <div class="span-15 append-bottom last">
          <?= form_label('Notes:') ?>
          <span class="dollar-sign">&nbsp;</span>
          <?= form_textarea('note', '', '') ?>
        </div>
        <div class="span-6 prepend-10 last prepend-top">
          <a class="action small silver" href="<?= site_url('freelance/assignments/payments').$assignment->id ?>">Cancel</a>
          <a class="action small" href="#">Make Payment</a>
        </div>
      </form>
    </div>
  </div>
</div>