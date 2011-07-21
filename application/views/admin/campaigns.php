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
    <div class="span-24 prepend-top last">
      <a class="action span-4 append-bottom" href="<?= site_url('admin/edit/campaigns/campaign') ?>">Add new campaign</a>
      <table class="span-24">
        <thead>
          <tr>
            <th class="first span-8" rowspan=2>Campaign</th>
            <th class="span-4" rowspan=2>Registered Users</th>
            <th class="span-4" rowspan=2>Active Employers</th>
            <th colspan=2>Contests</th>
            <th colspan=2>Jobs</th>
          </tr>
          <tr>
            <th class="span-4">Contests Started</th>
            <th class="span-4">Total Budget</th>
            <th class="span-4">Jobs Posted</th>
            <th class="span-4">Total Budget</th>
          </tr>
        </thead>
        <tbody>
        <? foreach( $campaigns as $campaign ): ?>
          <tr>
            <? if ( !$campaign->campaign ): ?>
            <td class="first"><strong>TOTAL</strong></td>
            <td><strong><?= $campaign->total_users ?></strong></td>
            <td><strong><?= 0 ?></strong></td>
            <td><strong><?= 0 ?></strong></td>
            <td><strong><?= 0 ?></strong></td>
            <td><strong><?= 0 ?></strong></td>
            <td><strong><?= 0 ?></strong></td>
            <? else: ?>
            <td class="first item"><strong><a href="<?= site_url('admin/edit/campaigns/campaign/'.$campaign->campaign_id) ?>">
              <?= $campaign->campaign ?>
            </a></strong></td>
            <td><a href="<?= site_url('admin/listUsers/campaign/'.$campaign->campaign_id) ?>">
                <?= $campaign->total_users ?>
            </a></td>
            <td><a href="<?= site_url('admin/listUsers/campaign/'.$campaign->campaign_id) ?>">
                <?= 0 ?>
            </a></td>
            <td><a href="<?= site_url('admin/listUsers/campaign/'.$campaign->campaign_id) ?>">
                <?= 0 ?>
            </a></td>
            <td><a href="<?= site_url('admin/listUsers/campaign/'.$campaign->campaign_id) ?>">
                <?= 0 ?>
            </a></td>
            <td><a href="<?= site_url('admin/listUsers/campaign/'.$campaign->campaign_id) ?>">
                <?= 0 ?>
            </a></td>
            <td><a href="<?= site_url('admin/listUsers/campaign/'.$campaign->campaign_id) ?>">
                <?= 0 ?>
            </a></td>
            <? endif ?>
          </tr>
        <? endforeach ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
