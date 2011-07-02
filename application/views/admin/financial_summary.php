<div id="header-yellow">
  <div class="container">
    <div class="span-24">
      <h1>Financial Summary</h1>
    </div>
    <div class="span-24 append-bottom">
        <h3>Showing stats from <?= format($start_date,'M j, Y') ?> to <?= format($end_date,'M j, Y') ?></h3>
    </div>
    <div class="span-5 last append-bottom">
        <a href="#" class="action" id="filter-link">Change Date Range</a>
    </div>
    <div class="span-24 hidden append-bottom" id="filter-content">
      <div class="span-24">
        <div class="span-2">
          <a href="<?= site_url('admin/financial_summary/'.date('Y-m-d',subtract_date(1,'day')).'/'.date('Y-m-d')) ?>">Last 1 Day</a>
        </div>
        <div class="span-2">
          <a href="<?= site_url('admin/financial_summary/'.date('Y-m-d',subtract_date(1,'week')).'/'.date('Y-m-d')) ?>">Last Week</a>
        </div>
        <div class="span-2">
          <a href="<?= site_url('admin/financial_summary/'.date('Y-m-d',subtract_date(1,'month')).'/'.date('Y-m-d')) ?>">Last Month</a>
        </div>
        <div class="span-3">
          <a href="<?= site_url('admin/financial_summary/'.date('Y-m-d',subtract_date(2,'months')).'/'.date('Y-m-d')) ?>">Last 2 Months</a>
        </div>
        <div class="span-3">
          <a href="<?= site_url('admin/financial_summary/'.date('Y-m-d',subtract_date(3,'months')).'/'.date('Y-m-d')) ?>">Last 3 Months</a>
        </div>
        <div class="span-3">
          <a href="<?= site_url('admin/financial_summary/'.date('Y-m-d',subtract_date(6,'months')).'/'.date('Y-m-d')) ?>">Last 6 Months</a>
        </div>
        <div class="span-2">
          <a href="<?= site_url('admin/financial_summary/'.date('Y-m-d',subtract_date(12,'months')).'/'.date('Y-m-d')) ?>">Last Year</a>
        </div>
        <div class="span-6">
          <a href="<?= site_url('admin/financial_summary/') ?>">All Data</a>
        </div>
      </div>
      <div class="span-24 last prepend-top">
        <div class="span-24">
          <div class="span-3">
            <?= form_label('Start Date:') ?>
          </div>
          <div class="span-3">
            <?= form_input('start_date',date('Y-m-d',strtotime($start_date)),'class="span-3 date"') ?>
          </div>
        </div>
        <div class="span-24">
          <div class="span-3">
            <?= form_label('End Date:') ?>
          </div>
          <div class="span-3">
            <?= form_input('end_date',date('Y-m-d',strtotime($end_date)),'class="span-3 date"') ?>
          </div>
          <div class="span-2">
            <a href="#" class="action" id="submit-date">Go</a>
          </div>
        </div>
      </div>
    </div>
    <div id="sub-tabs" class="span-24">
      <ul>
        <li><a href="<?= site_url('admin/users') ?>">Users</a></li>
        <li><a href="<?= site_url('admin/withdrawals') ?>">Withdrawals</a></li>
        <li><a href="<?= site_url('admin/unpaidProjects') ?>">Unpaid Projects</a></li>
        <li><a href="<?= site_url('admin/revenue') ?>">Revenue</a></li>
        <li><a href="<?= site_url('admin/refunds') ?>">Refunds</a></li>
        <li class="current"><a href="<?= site_url('admin/financial_summary') ?>">Financials</a></li>
        <li><a href="<?= site_url('admin/leaderboard') ?>">Leaderboard</a></li>
        <li><a href="<?=site_url('admin/jobs') ?>">Jobs</a></li>
      </ul>
    </div>
  </div>
</div>
<div id="content">
  <h3>Financial Overview</h3>

  <table style="font-size: 90%; height: auto;">
    <tr>
      <th>User</th>
      <th>Refunds</th>
      <th>Assignments</th>
      <th>Contest Income</th>
      <th>Payments</th>
      <th>Negative Assignments</th>
      <th>Contest Fees</th>
      <th>Negative Refunds</th>
      <th>Completed Withdrawals</th>
      <th>Outstanding Withdrawals</th>
      <th>Open Projects</th>
      <th>Credits</th>
      <th>Debits</th>
      <th>Balance</th>
      <th>Liability</th>
    </tr>
    <? $liabilities = 0; ?>
    <? foreach( $financial_summary as $user_summary ) : ?>
    <tr>
      <td style="word-wrap: break-word; max-width: 65px;"><a href="<?= HTW.'admin/loginAs/'.$user_summary->user_id.'/' ?>" target="_blank"><?=$user_summary->user_name?></a></td>
      <td><?=money($user_summary->total_refunds)?></td>
      <td><?=money($user_summary->total_assignments)?></td>
      <td><?=money($user_summary->total_contest_income)?></td>
      <td><?=money($user_summary->total_payments)?></td>
      <td><?=money($user_summary->total_negative_assignments)?></td>
      <td><?=money($user_summary->total_contest_fees)?></td>
      <td><?=money($user_summary->total_negative_refunds)?></td>
      <td><?=money($user_summary->total_completed_withdrawls)?></td>
      <td><?=money($user_summary->total_outstanding_withdrawals)?></td>
      <td><?=money($user_summary->potential_refunds)?></td>
      <td><?=money($user_summary->credits)?></td>
      <td><?=money($user_summary->debits)?></td>
      <td><?=money($user_summary->balance)?></td>
      <td><?=money($user_summary->liability)?></td>
    <tr>
    <? $liabilities += $user_summary->liability ?>
    <? endforeach ?>
  </table>
  <div class="prepend-22">
  <strong>Total Liabilities:</strong> <?=money($liabilities)?>
  </div>
</div>
