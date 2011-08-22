<div id="report" class="span-24 prepend-top last">
  <a class="action span-4 append-bottom" href="<?= site_url('admin/edit/campaigns/campaign') ?>">Add new campaign</a>
  <table class="span-24">
    <thead>
      <tr>
        <th class="first span-7" rowspan=2>Campaign</th>
        <th class="span-1" rowspan=2>Reg. Users</th>
        <th class="span-3" colspan=2>Active Users</th>
        <th class="span-6" colspan=3>Contests</th>
        <th class="span-7" colspan=5>Jobs</th>
        <th class="span-2" rowspan=2>Paid</th>
        <th class="span-2" rowspan=2>Actions</th>
      </tr>
      <tr>
        <th>Contractors</th>
        <th>Employers</th>
        <th>Created</th>
        <th>Started</th>
        <th>Finished</th>
        <th>Created</th>
        <th>Deleted</th>
        <th>Open</th>
        <th>Hired</th>
        <th>Done</th>
      </tr>
    </thead>
    <? $jobStatuses = array('created', 'deleted', 'open', 'in_progress', 'finished'); ?>
    <?
      $total = array(
        'total_users'         => 0,
        'active_contractors'  => 0,
        'active_clients'      => 0,
        'contests_cnt'        => 0,
        'contests_cnt'        => 0,
        'contests_budget'     => 0,
        'cnt_jobs_created'    => 0,
        'cnt_jobs_deleted'    => 0,
        'cnt_jobs_open'       => 0,
        'cnt_jobs_in_progress'=> 0,
        'cnt_jobs_finished'   => 0,
        'jobs_paid'           => 0
      );
    ?>
    <tbody>
    <? foreach( $campaigns as $campaign ): ?>
    <? foreach( $total as $key => $value ) $total[$key] += $campaign->$key; ?>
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
        <? if ($campaign->active_contractors != 0): ?>
          <? if( $campaign->campaign_id != -1 ): ?>
          <? $filter = array('campaign_id='.$campaign->campaign_id, 'activity[entries]=on', 'activity[applications]=on') ?>
          <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>">
            <?= $campaign->active_contractors ?>
          </a>
          <? else: ?>
            <?= $campaign->active_contractors ?>
          <? endif ?>
          &nbsp;(<?= round(100*$campaign->active_contractors/$campaign->total_users,0) ?>%)
        <? endif ?>
        </td>
        <td class="<?=$class ?>">
        <? if ($campaign->active_clients != 0): ?>
          <? if( $campaign->campaign_id != -1 ): ?>
          <? $filter = array('campaign_id='.$campaign->campaign_id, 'activity[contests]=on', 'activity[jobs]=on') ?>
          <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>">
            <?= ($campaign->active_clients == 0)?'':$campaign->active_clients ?>
          </a>
          <? else: ?>
            <?= ($campaign->active_clients == 0)?'':$campaign->active_clients ?>
          <? endif ?>
          &nbsp;(<?= round(100*$campaign->active_clients/$campaign->total_users,0) ?>%)
        <? endif ?>
        </td>
        <td class="<?=$class ?>"><?= ($campaign->contests_cnt == 0)?'':$campaign->contests_cnt ?></td>
        <td class="<?=$class ?>"><?= ($campaign->contests_cnt == 0)?'':$campaign->contests_cnt ?></td>
        <td class="<?=$class ?>"><?= ($campaign->contests_cnt == 0)?'':$campaign->contests_cnt ?></td>
        <? if( $campaign->campaign_id != -1 ): ?>
          <? $filter = array('campaign_id='.$campaign->campaign_id); ?>
          <? foreach( $jobStatuses as $status ): $column = 'cnt_jobs_'.$status; ?>
          <td class="<?=$class ?>">
            <a href="<?= site_url('admin/jobs').'?'.implode('&',$filter) ?>">
              <?= ($campaign->$column == 0)?'':$campaign->$column ?>
            </a>
          </td>
          <? endforeach ?>
        <? else: ?>
          <? foreach( $jobStatuses as $status ): $column = 'cnt_jobs_'.$status; ?>
          <td class="<?=$class ?>">
            <?= ($campaign->$column == 0)?'':$campaign->$column ?>
          </td>
          <? endforeach ?>
        <? endif ?>
        <td class="<?=$class ?>">
          <?= ($campaign->jobs_paid == 0)?'':money($campaign->jobs_paid) ?>
        </td>
        <td class="<?=$class ?>">
        <? if( $campaign->campaign_id != -1 ): ?>
          <? if( !$campaign->campaign_expired ): ?>
          <a href="<?= site_url('admin/delete/campaign/'.$campaign->campaign_id) ?>">[Expire]</a>
          <? endif ?>
        <? endif ?>
        </td>
        <? endif ?>
      </tr>
    <? endforeach ?>
    </tbody>
    <? if( isset($campaign) ): ?>
    <tfoot>
      <tr>
        <td class="first"><strong>TOTAL</strong></td>
        <? foreach( $total as $value ): ?>
        <td><strong><?= ($value == 0)?' ':$value ?></strong></td>
        <? endforeach ?>
        <td></td>
      </tr>
    </tfoot>
    <? endif ?>
  </table>
</div>
