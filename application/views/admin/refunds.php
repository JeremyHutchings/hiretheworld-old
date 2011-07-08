<div id="header-yellow">
  <div class="container">
    <h1>Refunds</h1>
    <div id="sub-tabs">
      <ul>
        <li><a href="<?= site_url('admin/users') ?>">Users</a></li>
        <li><a href="<?= site_url('admin/withdrawals') ?>">Withdrawals</a></li>
        <li><a href="<?= site_url('admin/unpaidProjects') ?>">Unpaid Projects</a></li>
        <li><a href="<?= site_url('admin/revenue') ?>">Revenue</a></li>
        <li class="current"><a href="<?= site_url('admin/refunds') ?>">Refunds</a></li>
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
      <h3>Projects in the refund process</h3>
      <hr />
      <table class="span-22 last">
      <tr>
        <th class="first">Status</th>
        <th>Project</th>
        <th>Prize</th>
        <th>Owner</th>
        <th>Started, Ended</th>
        <th>Last Active</th>
      </tr>
      <? foreach($projects_in_refund as $project): $project = $projectObject->load($project) ?>
        <tr>
          <td><?= $project->status() ?></td>
          <td>
            <?= _htmltransform($project->name) ?><br />
            <a href="<?= HTW.'designtourney/project/'.url_title($project->name).'/brief/'.$project->id.'/' ?>">view</a> |
            <a href="<?= HTW.'designtourney/projects/refundComplete/'.url_title($project->name).'/brief/'.$project->id.'/' ?>">complete refund process</a>
          </td>
          <td><?= money( $project->combinedPrizeAmounts(),true ) ?></td>
          <td>
            <?= _htmltransform($project->owner()->first_name).' '._htmltransform($project->owner()->last_name).' ( '._htmltransform($project->owner()->user_name).' )' ?><br />
            <?= _htmltransform($project->owner()->email_address) ?><br />
            <?= _htmltransform($project->owner()->address()->phone_number) ?><br />
            [<a href="<?= HTW.'admin/loginAs/'.$project->owner_id.'/' ?>" target="_blank">login as user</a>]
          </td>
          <td><?= format($project->start_date) ?><br /> <?= format($project->end_date()) ?></td>
          <td><?= format($project->owner()->last_active) ?></td>
        </tr>
      <? endforeach ?>
      </table>
      <p class="urgent">There are currently <?= count($projects_in_refund); ?> projects in the refund process.</p>

      <h3>Projects eligible for refunds</h3>
      <hr />
      <p>Eligible means: paid, status == open - i.e. not in wrap up, not completed &amp; ended.</p>
      <p>Clicking refund will:</p>
      <ol>
        <li>Change the projects status to 'Refund'</li>
        <li>Perform the refund transfers - 85% back to client, 10% to HTW</li>
        <li>Bring you back here.</li>
      </ol>
      <p>Once the project's status has changed to 'Refund', you can view it, pick a winner and award the remaining 5% of the prize money, using the normal process.</p>
      <table class="span-22 last">
      <tr>
        <th class="first">Status</th>
        <th>Project</th>
        <th>Prize</th>
        <th>Owner</th>
        <th>Started, Ended</th>
        <th>Last Active</th>
      </tr>
      <? foreach($projects as $project): $project = $projectObject->load($project) ?>
        <tr>
          <td><?= $project->status() ?></td>
          <td>
            <?= _htmltransform($project->name) ?><br />
            <a href="<?= HTW.'designtourney/project/'.url_title($project->name).'/brief/'.$project->id.'/' ?>">view</a> |
            <a href="<?= HTW.'designtourney/projects/refundStart/'.$project->id.'/' ?>" class="delete">start refund process</a>
          </td>
          <td><?= money( $project->combinedPrizeAmounts(),true ) ?></td>
          <td>
            <?= _htmltransform($project->owner()->first_name).' '._htmltransform($project->owner()->last_name).' ( '._htmltransform($project->owner()->user_name).' )' ?><br />
            <?= _htmltransform($project->owner()->email_address) ?><br />
            <?= $project->owner()->address()->phone_number ?><br />
            [<a href="<?= HTW.'admin/loginAs/'.$project->owner_id.'/' ?>" target="_blank">login as user</a>]
          </td>
          <td><?= format($project->start_date) ?><br /> <?= format($project->end_date()) ?></td>
          <td><?= format($project->owner()->last_active) ?></td>
        </tr>
      <? endforeach ?>
      </table>
      <p class="urgent">There are currently <?= count($projects); ?> projects eligible for refund.</p>


      <h3>Completely Refunded Projects</h3>
      <hr />
      <table class="span-22 last">
      <tr>
        <th class="first">Status</th>
        <th>Project</th>
        <th>Prize</th>
        <th>Owner</th>
        <th>Started, Ended</th>
        <th>Last Active</th>
      </tr>
      <? foreach($refunded_projects as $project): $project = $projectObject->load($project) ?>
        <tr>
          <td><?= $project->status() ?></td>
          <td>
            <?= _htmltransform($project->name) ?><br />
            <a href="<?= HTW.'designtourney/project/'.url_title($project->name).'/brief/'.$project->id.'/' ?>">view</a> | 
          </td>
          <td><?= money( $project->combinedPrizeAmounts(),true ) ?></td>
          <td>
            <?= _htmltransform($project->owner()->first_name).' '._htmltransform($project->owner()->last_name).' ( '._htmltransform($project->owner()->user_name).' )' ?><br />
            <?= _htmltransform($project->owner()->email_address) ?><br />
            <?= $project->owner()->address()->phone_number ?><br />
            [<a href="<?= HTW.'admin/loginAs/'.$project->owner_id.'/' ?>" target="_blank">login as user</a>]
          </td>
          <td><?= format($project->start_date) ?><br /> <?= format($project->end_date()) ?></td>
          <td><?= format($project->owner()->last_active) ?></td>
        </tr>
      <? endforeach ?>
      </table>
      <p class="urgent">There are currently <?= count($refunded_projects); ?> completely refunded projects in the system.</p>


    </div>
  </div>
</div>

