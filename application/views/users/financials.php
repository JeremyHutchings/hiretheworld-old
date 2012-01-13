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

      <? if( $filter_tab == 'payments' or $filter_tab == 'withdrawals' ): ?>
        <a class="action-tab btn-add" href="#">Add new method</a>
        <a href="#" class="zenhelp" title='Use the “Add new method” button above to begin the payment method validation process. Click <a href="http://hiretheworld.zendesk.com/entries/503609-how-do-i-add-a-payment-method">here</a> for more detailed instructions.'>
        </a>
      <? endif ?>
    </div>

    <? $this->load->view($view_tab) ?>
  </div>
</div>