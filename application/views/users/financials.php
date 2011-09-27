<div id="content" class="container prepend-top">
  <? // SIDEBAR ?>
  <div class="span-5">
  <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div class="span-19 last">  

    <? // PAGE HEADER ?>
    <div id="page-header">
      <? // SUBNAVIGATION ?>
      <ul id="subnavigation" class="button-tabs">
        <li class="<?= ($filter_tab == 'activities')? 'current':'' ?>">
          <a href="<?= site_url('financials') ?>" title="Financial Transactions">Transactions</a>
        </li>
        <li class="<?= ($filter_tab == 'payments')? 'current':'' ?>">
          <a href="<?= site_url('financials/payments') ?>" title="Payment Methods">Payment Methods</a>
        </li>
        <li class="<?= ($filter_tab == 'withdrawals')? 'current':'' ?>">
          <a href="<?= site_url('financials/withdrawals') ?>" title="Withdrawal Methods">Withdrawal Methods</a>
        </li>
      </ul>

      <? if( $filter_tab == 'payments' ): ?>
        <a class="action-tab btn-add" href="#">Add new method</a>
      <? else: ?>
        <a class="action-tab btn-add" href="#">Add new method</a>
      <? endif ?>
    </div>
    
    <? $this->load->view($view_tab) ?>
  </div>
</div>