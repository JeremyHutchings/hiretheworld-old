<div id="security-reports-container">
  <? if (isset($reports)): ?>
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
  <? else: ?>
    <? if (empty($user->withdrawal_date) || (!$user->canWithdraw())): ?>
      <div class="span-24 prepend-top append-bottom">
        There are no security reports for this user.  If you click 'allow withdrawals', the user will have the withdrawal_date set to today, which will 'trust' the user for any future withdrawal requests.
      </div>

      <div class="span-24">
        <a class="action" href="<?= site_url('admin/allowWithdrawals/' . $user->id) ?>">Allow Withdrawals</a>
      </div>
    <? else : ?>
      <div class="span-24 prepend-top append-bottom">
        This user is already allowed to make withdrawal requests (earliest allowed withdrawal date was <?= $user->withdrawal_date ?>).
      </div>
    <? endif ?>
  <? endif ?>

  <div class="span-24 prepend-top">
    <h1>Copyright Complaints</h1>
  </div>
  <div class="span-24">
    <?= view_table_response( array($flagged_entries), true ) ?>
  </div>

</div>