<div class="span-17 prepend-1 append-1">
  <form id="payment-form" action="<?= site_url('freelance/assignments/processPayment') ?>" method="post">
    <?= form_hidden('source_id', $assignment->id, 'class="forget"') ?>
    <?= form_hidden('receiver', '', 'class="forget"') ?>
    <?= form_hidden('tax-rate', $assignment->taxRate()) ?>
    <?= form_hidden('fee-rate', $assignment->feeRate()) ?>

    <div class="span-15 last">
      <?= form_label('Payment Type:','subtype', array('class'=>'span-4 last align-right')) ?>
      <a href="#" id="payment-help" class="zenhelp" title="<ul><li>A milestone payment is a part of the overall project budget, paid out as work is completed.</li><li>A bonus payment is not part of the overall budget and is used when your contractor has exceeded your expectations.</li><li>An expense reimbursement covers any costs your contractor incurred while completing your project</li></ul>"></a>
      <span style="color: red; float: left; margin-right: 20px;"> *</span>
      <?= form_dropdown('subtype', $subtypes, '', 'class="span-5 last required"') ?>
    </div>

    <div class="span-15 prepend-top last">
      <?= form_label('Amount:', '', array('class'=>'span-4 last align-right')) ?>
      <span style="color: red; float: left; margin-right: 5px;"> *</span>
      <span class="dollar-sign">$</span>
      <?= form_input('amount','','class="required number" autocomplete=off') ?>
    </div>

    <div class="span-15 prepend-top last">
      <span class="span-4 last align-right">+ Tax</span>
      <span class="span-3-5 prepend-half bold" id="tax"><?= money(0) ?></span>
    </div>

    <hr class="span-7 prepend-1" />

    <div class="span-15 append-bottom last">
      <span class="span-4 last bold align-right">Total:</span>
      <span class="span-3-5 prepend-half bold" id="total-charge"><?= money(0) ?></span>
    </div>

    <div class="span-17 last">
      <?= form_label('Notes:', '', array('class'=>'span-4 align-right')) ?>
      <span style="color: red; float: left; margin-right: 15px;">&nbsp;</span>
      <?= form_textarea('note', '', 'maxlength=250') ?>
    </div>

    <div class="span-15 prepend-top last">
      <?= form_label($this->auth_user->securityQuestion()->question, 'answer', array('class'=>'span-4 last align-right required')) ?>
      <span style="color: red; float: left; margin-right: 20px;"> *</span>
      <?= form_password('answer','', 'class="forget required"') ?>
    </div>

    <div class="span-15 last agree">
      <?= form_checkbox('agree', '', false, 'class="required" id="agree"') ?>
      <?= form_label('By checking this I understand that my credit card may be charged', 'agree') ?>
      <span style="color: red;">*</span>
    </div>

    <div class="span-6 prepend-10 last prepend-top append-bottom">
      <a class="action small silver" href="<?= site_url('freelance/assignments/payments').$assignment->id ?>">Cancel</a>
      <a class="action small" href="#" id="btn-submit">Make Payment</a>
    </div>
  </form>
</div>