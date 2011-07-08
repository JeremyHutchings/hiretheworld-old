<div id="header-yellow">
  <div class="container">
    <h1>Unpaid Projects</h1>
    <div id="sub-tabs">
      <ul>
        <li><a href="<?= site_url('admin/users') ?>">Users</a></li>
        <li><a href="<?= site_url('admin/withdrawals') ?>">Withdrawals</a></li>
        <li class="current"><a href="<?= site_url('admin/unpaidProjects') ?>">Unpaid Projects</a></li>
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
			  <th class="first">Project</th>
			  <th>Prize</th>
			  <th>Owner</th>
			  <th>Saved</th>
			  <th>Last Active</th>
			</tr>
			<? foreach($projects as $project): $project = $projectObject->load($project) ?>
			  <tr>
				<td>
				  <?= _htmltransform($project->name) ?><br />
				  <a href="<?= HTW.'designtourney/project/'.url_title($project->name).'/brief/'.$project->id.'/' ?>">view</a> |
				  <a href="<?= HTW.'designtourney/projects/delete/'.$project->id.'/' ?>" class="delete">delete</a>
				</td>
				<td><?= money( $project->combinedPrizeAmounts(),true ) ?></td>
				<td>
				  <?= _htmltransform($project->owner()->first_name).' '._htmltransform($project->owner()->last_name).' ( '._htmltransform($project->owner()->user_name).' )' ?><br />
				  <?= _htmltransform($project->owner()->email_address) ?><br />
				  <?= $project->owner()->address()->phone_number ?><br />
				  [<a href="<?= HTW.'admin/loginAs/'.$project->owner_id.'/' ?>" target="_blank">login as user</a>]
				</td>
				<td><?= format($project->saved) ?></td>
				<td><?= format($project->owner()->last_active) ?></td>
			  </tr>
			<? endforeach ?>
		  </table>
		</div>
	</div>
</div>
