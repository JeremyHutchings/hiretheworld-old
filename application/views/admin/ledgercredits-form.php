<div id="edit" class="span-24 prepend-top last">
  <h3><a href="<?= site_url('admin/' . $page) ?>"><?= ucfirst($page) ?></a>&nbsp;&gt;&nbsp;<?= $page_description ?></h3>
  <form id="credits-form" method="post" action="<?= site_url('admin/processLedgerCredits/' . $user->id) ?>">
    <?= form_label('Username', 'username') ?>
    <span><?= $user->user_name ?></span>
    <br />
    <?= form_label('Current Balance', 'balance-current') ?>
    <span><?= money($balance_current) ?></span>
    <br />
    <?= form_label('- Credit Balance', 'balance-credit') ?>
    <span><?= money($balance_credit) ?></span>
    <br />
    <?= form_label('- Discount Balance', 'balance-discount') ?>
    <span><?= money($balance_discount) ?></span>
    <br />
    <?= form_label('- Default Balance', 'balance-default') ?>
    <span><?= money($balance_default) ?></span>
    <br />
    <?= form_label('xdebit Balance', 'balance-xdebit') ?>
    <span><?= money($balance_xdebit) ?></span>
    <br />
    <?= form_label('xcredit Balance', 'balance-xcredit') ?>
    <span><?= money($balance_xcredit) ?></span>

    <hr />
    <div>Positive amounts add credits; Negative amounts remove credits; System will generate a message if 'note' is blank:</div>
    <br />

    <?= form_label('Credits', 'credits') ?>
    <?= form_input('credits', '') ?>
    <br />
    <?= form_label('Discounts', 'discounts') ?>
    <?= form_input('discounts', '') ?>
    <br />
    <?= form_label('Default', 'default') ?>
    <?= form_input('default', '') ?>
    <br />
    <?= form_label('Note', 'note') ?>
    <?= form_input('note', '') ?>
    <br />
    <?= form_label( 'This is a refund for a design contest', 'refund' ) ?>
    <?= form_checkbox( array('name'=>'refund', 'id'=>'refund', 'value'=>'true')) ?>
    <br />
    <?= form_label( 'This is a prize for a refunded contest', 'refund_prize' ) ?>
    <?= form_checkbox( array('name'=>'refund_prize', 'id'=>'refund_prize', 'value'=>'true')) ?>
    <br />
    <span class="hide" id="refund-data">
      <?= form_label( 'Project Id', 'refund_project_id' ) ?>
      <?= form_input( array('name'=>'refund_project_id', 'id'=>'refund_project_id')) ?>
      <br />
    </span>

    <a href="#" class="action">Save</a>
  </form>
</div>
