<div id="report" class="span-24 prepend-top last">
  <a class="action span-4 append-bottom" href="<?= site_url('admin/edit/campaigns/campaign') ?>">Add new campaign</a>
  <table class="span-24">
    <thead>
      <tr>
        <th class="first span-8" rowspan=2>Campaign</th>
        <th class="span-4" rowspan=2>Registered Users</th>
        <th colspan=2>Active Users</th>
        <th colspan=2>Contests</th>
        <th colspan=2>Jobs</th>
        <th class="span-4" rowspan=2>Actions</th>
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
    <? foreach( $campaigns as $campaign ): ?>
      <tr>
      <? if( $campaign->campaign_expired ) $class = 'archive'; else $class=''; ?>
      <? if( !is_null($campaign->campaign) ): ?>
        <td class="first item <?=$class ?>">
          <strong>
          <? if( $campaign->campaign_id == -1 ): ?>
            <a href="<?= site_url('admin/campaigns/all/') ?>"><?= $campaign->campaign ?></a>
          <? else: ?>
            <a href="<?= site_url('admin/edit/campaigns/campaign/'.$campaign->campaign_id) ?>"><?= $campaign->campaign ?></a>
          <? endif ?>
          </strong>
        </td>
        <td class="<?=$class ?>">
        <? if ($campaign->total_users != 0): ?>
          <? if( $campaign->campaign_id != -1 ): ?>
          <? $filter = array('campaign_id='.$campaign->campaign_id, 'activity[contests]=on', 'activity[jobs]=on', 'activity[entries]=on', 'activity[applications]=on') ?>
          <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>">
            <?= $campaign->total_users ?>
          </a>
          <? else: ?>
            <?= $campaign->total_users ?>
          <? endif ?>
        <? endif ?>
        </td>
        <td class="<?=$class ?>">
        <? if( $campaign->campaign_id != -1 ): ?>
          <? $filter = array('campaign_id='.$campaign->campaign_id, 'activity[entries]=on', 'activity[applications]=on') ?>
          <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>">
            <?= ($campaign->active_contractors == 0)?'':$campaign->active_contractors ?>
          </a>
        <? else: ?>
          <?= ($campaign->active_contractors == 0)?'':$campaign->active_contractors ?>
        <? endif ?>
        </td>
        <td class="<?=$class ?>">
        <? if( $campaign->campaign_id != -1 ): ?>
          <? $filter = array('campaign_id='.$campaign->campaign_id, 'activity[contests]=on', 'activity[jobs]=on') ?>
          <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>">
            <?= ($campaign->active_clients == 0)?'':$campaign->active_clients ?>
          </a>
        <? else: ?>
          <?= ($campaign->active_clients == 0)?'':$campaign->active_clients ?>
        <? endif ?>
        </td>
        <td class="<?=$class ?>"><?= ($campaign->contests_cnt == 0)?'':$campaign->contests_cnt ?></td>
        <td class="<?=$class ?>"><?= ($campaign->contests_budget == 0)?'':$campaign->contests_budget ?></td>
        <td class="<?=$class ?>">
        <? if( $campaign->campaign_id != -1 ): ?>
          <? $filter = array('campaign_id='.$campaign->campaign_id) ?>
          <a href="<?= site_url('admin/jobs').'?'.implode('&',$filter) ?>">
            <?= ($campaign->jobs_cnt == 0)?'':$campaign->jobs_cnt ?>
          </a>
        <? else: ?>
          <?= ($campaign->jobs_cnt == 0)?'':$campaign->jobs_cnt ?>
        <? endif ?>
        </td>
        <td class="<?=$class ?>"><?= ($campaign->jobs_budget == 0)?'':$campaign->jobs_budget ?></td>
        <td class="<?=$class ?>">
          <a href="<?= site_url('admin/edit/campaigns/campaign/'.$campaign->campaign_id) ?>">[Edit]</a>&nbsp;
          <a href="<?= site_url('admin/delete/campaign/'.$campaign->campaign_id) ?>">[Expire]</a>
        </td>
        <? endif ?>
      </tr>
    <? endforeach ?>
    </tbody>
    <? if( isset($campaign) ): ?>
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
        <td></td>
      </tr>
    </tfoot>
    <? endif ?>
  </table>
</div>
