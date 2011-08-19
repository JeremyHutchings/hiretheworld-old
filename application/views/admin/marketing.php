<div id="report" class="span-24 prepend-top last">
  <table class="span-24">
    <thead>
      <tr>
        <th class="first span-8" rowspan=2>Campaign</th>
        <th class="span-4" rowspan=2>Registered Users</th>
        <th colspan=2>Active Users</th>
        <th colspan=2>Contests</th>
        <th colspan=2>Jobs</th>
      </tr>
      <tr>
        <th class="span-3">Contractors</th>
        <th class="span-3">Employers</th>
        <th class="span-3">Started</th>
        <th class="span-3">Total Budget</th>
        <th class="span-3">Posted</th>
        <th class="span-3">Total Budget</th>
      </tr>
    </thead>
    <tbody>
    <?
      $total = array(
        'total_users'         => 0,
        'active_contractors'  => 0,
        'active_clients'      => 0,
        'contests_cnt'        => 0,
        'contests_budget'     => 0,
        'jobs_cnt'            => 0,
        'jobs_budget'         => 0
      );
    ?>
    <? foreach( $campaigns as $campaign ): ?>
      <tr>
        <td class="first item"><strong><?= $campaign->group_name ?></strong></td>
        <td><?= ($campaign->total_users == 0)?'':$campaign->total_users ?></td>
        <td><?= ($campaign->active_contractors == 0)?'':$campaign->active_contractors ?></td>
        <td><?= ($campaign->active_clients == 0)?'':$campaign->active_clients ?></td>
        <td><?= ($campaign->contests_cnt == 0)?'':$campaign->contests_cnt ?></td>
        <td><?= ($campaign->contests_budget == 0)?'':$campaign->contests_budget ?></td>
        <td><?= ($campaign->jobs_cnt == 0)?'':$campaign->jobs_cnt ?></td>
        <td><?= ($campaign->jobs_budget == 0)?'':$campaign->jobs_budget ?></td>
      </tr>
    <? endforeach ?>
    </tbody>
    <tfoot>
      <tr>
        <td class="first"><strong>TOTAL</strong></td>
        <? foreach( $total as $value ): ?>
        <td><strong><?= ($value == 0)?' ':$value ?></strong></td>
        <? endforeach ?>
      </tr>
    </tfoot>
  </table>
</div>
