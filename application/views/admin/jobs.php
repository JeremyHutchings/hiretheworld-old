<div id="header-yellow">
  <div class="container">
  	<div class="span-24">
    	<h1>Open Jobs</h1>
    </div>
    <div id="sub-tabs" class="span-24">
      <ul>
        <li><a href="<?= site_url('admin/users') ?>">Users</a></li>
        <li><a href="<?= site_url('admin/withdrawals') ?>">Withdrawals</a></li>
        <li><a href="<?= site_url('admin/unpaidProjects') ?>">Unpaid Projects</a></li>
        <li><a href="<?= site_url('admin/revenue') ?>">Revenue</a></li>
        <li><a href="<?= site_url('admin/refunds') ?>">Refunds</a></li>
        <li><a href="<?= site_url('admin/financial_summary') ?>">Financials</a></li>
        <li><a href="<?= site_url('admin/leaderboard') ?>">Leaderboard</a></li>
        <li class="current"><a href="<?=site_url('admin/jobs') ?>">Jobs</a></li>
      </ul>
    </div>
  </div>
</div>
<div id="content">
	<div class="container">
		<div class="span-24 prepend-top last">
      <table class="span-24">
        <tr>
          <th class="first">Job</th>
          <th>Fixed Price</th>
          <th>Posted By</th>
          <th>Estimated Start Date</th>
          <th>Estimated End Date</th>
          <th>Listed In</th>
          <th>Skills</th>
          <th>Applicants</th>
        </tr>
        <? foreach( $jobs as $job ): $job = $jobObject->load($job) ?>
          <tr>
          <td class="first"><?= _htmltransform($job->title) ?><br />
				  <a href="<?= HTW.'/freelance/jobs/view/'.$job->id ?>">view</a> |
				  <a href="<?= HTW.'/freelance/jobs/adminDelete/'.$job->id ?>" class="delete">delete</a></td>
          <td><?= money($job->budget) ?></td>
          <td><?= _htmltransform($job->owner()->first_name).' '._htmltransform($job->owner()->last_name).' ( '._htmltransform($job->owner()->user_name).' )' ?><br />
				  <?= _htmltransform($job->owner()->email_address) ?><br />
				  <?= $job->owner()->address()->phone_number ?><br />
				  [<a href="<?= HTW.'admin/loginAs/'.$job->owner_id.'/' ?>" target="_blank">login as user</a>]</td>
          <td><?= $job->estimated_start_date ?></td>
          <td><?= $job->estimated_end_date ?></td>
          <td><?= _htmltransform($job->subcategory()->category()->name) ?> &raquo; <?= _htmltransform($job->subcategory()->name) ?></td>
          <td><?= commaDelimit( $job->skills(),'name' ) ?></td>
          <td><a href="<?= HTW.'freelance/jobs/candidates/'.$job->id ?>" title="View Applicants"><?= $job->numberOfCandidates() ?></td>
          </tr>
        <? endforeach ?>
      </table>
	  </div>
	</div>
</div>