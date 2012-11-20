<div id="security-reports-container">
  <div class="span-24 prepend-top">
    <h1>Security Reports for <?= $user->displayName() ?></h1>
  </div>

  <div class="span-24">
    <h3>global stats</h3>
    <? view_table_response($percentile, true) ?>
  </div>

  <div class="span-24">
    <h3>user scores</h3>
    <? view_table_response($reports, true) ?>
  </div>

  <? if ((!empty($user->withdrawal_date)) && (!$user->canWithdraw())): ?>
    <div class="span-24">
      <a class="action" href="<?= site_url('admin/allowWithdrawals/' . $user->id) ?>">Allow Withdrawals</a>
    </div>
  <? endif ?>
</div>