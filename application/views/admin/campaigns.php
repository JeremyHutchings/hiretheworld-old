<div id="users">
  <div id="header-yellow">
    <div class="container">
      <div class="span-24">
        <h1>Campaigns</h1>
      </div>
      <? $this->load->view('admin/admin-header'); ?>
    </div>
  </div>

  <div id="content" class="container">
    <div id="report" class="span-24 prepend-top last">
      <a class="action span-4 append-bottom" href="<?= site_url('admin/edit/campaigns/campaign') ?>">Add new campaign</a>
      <table class="span-24">
        <thead>
          <tr>
            <th class="first span-8" rowspan=2>Campaign</th>
            <th class="span-4" rowspan=2>Registered Users</th>
            <th colspan=2>Active Users</th>
            <th colspan=2>Contests Started</th>
            <th colspan=2>Jobs Posted</th>
          </tr>
          <tr>
            <th class="span-3">Contractors</th>
            <th class="span-3">Employers</th>
            <th class="span-3">Contests</th>
            <th class="span-3">Total Budget</th>
            <th class="span-3">Jobs</th>
            <th class="span-3">Total Budget</th>
          </tr>
        </thead>
        <tbody>
        <? foreach( $campaigns as $campaign ): ?>
          <tr>
           <? if ( !is_null($campaign->campaign) ): ?>
            <td class="first item"><strong><a href="<?= site_url('admin/edit/campaigns/campaign/'.$campaign->campaign_id) ?>">
              <?= $campaign->campaign ?>
            </a></strong></td>
            <td>
              <? if ($campaign->total_users != 0): ?>
              <a href="<?= site_url('admin/listUsers/campaign/'.$campaign->campaign_id) ?>">
                <?= $campaign->total_users ?>
              </a>
              <? endif ?>
            </td>
            <td><?= ($campaign->active_contractors == 0)?'':$campaign->active_contractors ?></td>
            <td><?= ($campaign->active_clients == 0)?'':$campaign->active_clients ?></td>
            <td><?= ($campaign->contests_cnt == 0)?'':$campaign->contests_cnt ?></td>
            <td><?= ($campaign->contests_budget == 0)?'':$campaign->contests_budget ?></td>
            <td><?= ($campaign->jobs_cnt == 0)?'':$campaign->jobs_cnt ?></td>
            <td><?= ($campaign->jobs_budget == 0)?'':$campaign->jobs_budget ?></td>
            <? endif ?>
          </tr>
        <? endforeach ?>
        </tbody>
        <tfoot>
          <tr>
            <td class="first"><strong>TOTAL</strong></td>
            <td><strong><?= ($campaign->total_users == 0)?'':$campaign->total_users ?></strong></td>
            <td><strong><?= ($campaign->active_contractors == 0)?'':$campaign->active_contractors ?></strong></td>
            <td><strong><?= ($campaign->active_clients == 0)?'':$campaign->active_clients ?></strong></td>
            <td><strong><?= ($campaign->contests_cnt == 0)?'':$campaign->contests_cnt ?></strong></td>
            <td><strong><?= ($campaign->contests_budget == 0)?'':$campaign->contests_budget ?></strong></td>
            <td><strong><?= ($campaign->jobs_cnt == 0)?'':$campaign->jobs_cnt ?></strong></td>
            <td><strong><?= ($campaign->jobs_budget == 0)?'':$campaign->jobs_budget ?></strong></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>
