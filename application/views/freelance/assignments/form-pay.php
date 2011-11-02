<? $assets = get_assets('freelance/assignments/form-pay'); ?>
<? foreach( $assets['style_sheets'] as $sheet ): ?>
  <link rel="stylesheet" type="text/css" href="<?= site_url('application/css/'.$sheet) ?>" media="all" />
<? endforeach ?>
<? foreach( $assets['scripts'] as $sheet ): ?>
  <script type="text/javascript" src="<?= site_url('application/scripts/'.$sheet.'?vers='.time()) ?>"></script> 
<? endforeach ?>
<div class="span-15" id="pay-box">
  <div class="span-15 last" id="form-header">
    <div class="span-14 prepend-1 last">Make Payment</div>
  </div>
  <form class="span-15 last" id="form" action="<?= site_url('freelance/assignments/pay') ?>" method="post">
    <div class="span-14 prepend-1 prepend-top last">
      <div class="span-4 align-right header-sm">
        <?= form_label('Payment Type:','subtype') ?>
      </div>
      <div class="span-10 last">
        <?= form_dropdown('subtype',$subtypes,'','class="span-5 last required"') ?> 
      </div>
    </div>
    <div class="span-14 prepend-1 prepend-top last">
      <div class="span-4 align-right">
        <?= form_label('Amount Paid:') ?>
      </div>
      <div class="span-8 ast">
        <?= form_input('amount','','class="required number" autocomplete=off') ?>
      </div>
    </div>
    <div class="span-14 prepend-1 prepend-top last">
      <div class="span-4 align-right">
        <?= form_label('+ Tax') ?>
      </div>
      <div class="span-3" id="tax">
        <?= money(0) ?>
      </div>
    </div>
    <div class="span-14 last">
      <div class="span-7 prepend-1">
        <hr />
      </div>
    </div>
    <div class="span-14 prepend-1 append-bottom last">
      <div class="span-4 align-right">
        <?= form_label('Amount charged to you:') ?>
      </div>
      <div class="span-3" id="total-charge">
        <?= money(0) ?>
      </div>
    </div>
    <div class="span-14 prepend-1 append-bottom last">
      <div class="span-4 align-right">
        <?= form_label('Description:') ?>
      </div>
      <div class="span-9">
        <?= form_textarea('note','','class="span-9"') ?>
        <p>A description will make it easier to keep track of your payments</p>
      </div>
    </div>
    <div class="span-14 prepend-1 append-bottom last">
      <div class="span-4 align-right">
        <?= form_label('Password:') ?>
      </div>
      <div class="span-3">
        <?= form_password('password','','class="forget required"') ?>
      </div>
    </div>
    <?= form_hidden('source_id',$assignment->id,'class="forget"') ?>
    <?= form_hidden('receiver','','class="forget"') ?>
    <?= form_hidden('tax-rate',$assignment->taxRate()) ?>
    <?= form_hidden('fee-rate',$assignment->feeRate()) ?>
    <div class="span-15 last append-bottom prepend-top">
      <div class="span-6 prepend-5"><a class="btn-submit action" href="#">Make Payment</a></div>
      <div class="span-3"><a class="btn-back action" href="#">Cancel</a></div>
    </div>
  </form>
</div>
