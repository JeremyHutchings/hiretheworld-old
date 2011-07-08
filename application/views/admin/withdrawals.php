<div id="header-yellow">
  <div class="container">
    <h1>Withdrawls</h1>
    <div id="sub-tabs">
      <ul>
        <li><a href="<?= site_url('admin/users') ?>">Users</a></li>
        <li class="current"><a href="<?= site_url('admin/withdrawals') ?>">Withdrawals</a></li>
        <li><a href="<?= site_url('admin/unpaidProjects') ?>">Unpaid Projects</a></li>
        <li><a href="<?= site_url('admin/revenue') ?>">Revenue</a></li>
        <li><a href="<?= site_url('admin/refunds') ?>">Refunds</a></li>
        <li><a href="<?= site_url('admin/financial_summary') ?>">Financials</a></li>
        <li><a href="<?= site_url('admin/leaderboard') ?>">Leaderboard</a></li>
        <li><a href="<?=site_url('admin/jobs') ?>">Jobs</a></li>
      </ul>
    </div>
  </div>
</div>
<div id="content">
	<div class="container">
		<div class="span-22 prepend-1 append-1 prepend-top last">
			<table class="span-22 last">
				<tr>
				  <th class="first">User</th>
				  <th>Method</th>
				  <th>Address</th>
				  <th>Amount</th>
				  <th>&nbsp;</th>
				</tr>
				<? foreach($withdrawals as $withdrawal): $withdrawal = $withdrawalObject->load($withdrawal) ?>
				  <tr>
					<td><?= _htmltransform($withdrawal->method()->owner()->user_name) ?></td>
					<td><?= _htmltransform($withdrawal->method()->name()) ?></td>
					<td><?= _htmltransform($withdrawal->method()->credentials()) ?></td>
					<td><?= money($withdrawal->amount) ?></td>
					<td>
					  [<a href="<?= HTW.'admin/loginAs/'.$withdrawal->method()->user_id.'/' ?>" target="_blank">login as user</a>]
					  <? if( $withdrawal->status == withdrawal::$_STATUS['Requested'] ): ?>
						<br />
						[<a href="<?= HTW.'admin/processWithdrawal/'.$withdrawal->id.'/' ?>">Mark as Paid</a>]
					  <? endif ?>
					</td>
				  </tr>
				<? endforeach ?>
			</table>
		</div>
	</div>
</div>
