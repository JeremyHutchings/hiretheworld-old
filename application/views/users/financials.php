<div id="content" class="container prepend-top">
  <? // SIDEBAR ?>
  <div class="span-5">
  <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div id="page-content" class="span-18 last">

    <? // PAGE HEADER ?>
    <div id="page-header">
      <? // SUBNAVIGATION ?>
      <ul id="tabs" class="buttons dark-grey">
        <li class="first <?= ($filter_tab == 'activities')? 'current':'' ?>">
          <a href="<?= site_url('financials') ?>" title="Financial Transactions">Transactions</a>
        </li>
        <li class="<?= ($filter_tab == 'payments')? 'current':'' ?>">
          <a href="<?= site_url('financials/payments') ?>" title="Payment Methods">Payment Methods</a>
        </li>
        <li class="last <?= ($filter_tab == 'withdrawals')? 'current':'' ?>">
          <a href="<?= site_url('financials/withdrawals') ?>" title="Withdrawal Methods">Withdrawal Methods</a>
        </li>
      </ul>

      <? if (isset($action) && ($action == 'verify')): ?>
        <br /><a class="action-tab btn-add prepend-top" href="<?= site_url('financials/payments/add') ?>">Add New Payment Method</a>
      <? elseif (($filter_tab == 'payments')): ?>
        <br /><a class="action-tab btn-add prepend-top" href="#">Add New Payment Method</a>
      <? elseif (($filter_tab == 'withdrawals')): ?>
        <br /><a class="action-tab btn-add prepend-top" href="#">Add New Withdrawal Method</a>
      <? endif ?>
    </div>

    <? $this->load->view($view_tab) ?>
  </div>
</div>