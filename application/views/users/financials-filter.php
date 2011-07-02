<div id="header-yellow">
  <div class="container">
    <h1><?= $page_title ?></h1>
    <div id="sub-tabs">
      <ul>
        <li class="<?= ($page=='activities')? 'current':'' ?>">
          <a href="<?= site_url('financials') ?>" title="Financial Activities">Activities</a>
        </li>
        <li class="<?= ($page=='payments')? 'current':'' ?>">
          <a href="<?= site_url('financials/payments') ?>" title="Payment Methods">Payment Methods</a>
        </li>
        <li class="<?= ($page=='withdrawals')? 'current':'' ?>">
          <a href="<?= site_url('financials/withdrawals') ?>" title="Withdrawal Methods">Withdrawal Methods</a>
        </li>
      </ul>
    </div>
  </div>
</div>
