<? $this->load->view('admin/date-filter') ?>
<?
  $total = array();
  foreach( $columns as $key => $value ) $total[$key] = 0;
?>
<div id="report" class="span-24 prepend-top last">
  <a class="action span-4 append-bottom" href="<?= site_url('admin/edit/campaigns/campaign') ?>">Add new campaign</a>
  <table class="span-24">
    <thead>
      <tr>
        <th class="first span-7" rowspan=2>Campaign</th>
        <th class="span-1" rowspan=2>Reg. Users</th>
        <th class="span-3" colspan=2>Active Users</th>
        <th class="span-6" colspan=3>Contests</th>
        <th class="span-7" colspan=6>Jobs</th>
        <th class="span-2" rowspan=2>Paid</th>
        <th class="span-2" rowspan=2>Client Value</th>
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
        <th>Closed</th>
        <th>Hired</th>
        <th>Done</th>
      </tr>
    </thead>
    <tbody>
    <? foreach( $campaigns as $campaign ): ?>
      <? foreach( $total as $key => $value ) $total[$key] += $campaign->$key; ?>
      <tr>
      <? if( $campaign->campaign_expired ) $class = 'archive'; else $class=''; ?>
      <? /* EXPAIRED CAMPAIGNS subtotal */ ?>
      <? if( $campaign->campaign_id == -1 ): ?>
        <td class="first item <?=$class ?>">
          <strong><a href="<?= site_url('admin/campaigns/all/') ?>">EXPAIRED CAMPAIGNS</a></strong>
        </td>
        <td class="archive"><?= $campaign->total_users ?></td>
        <td class="archive"><?= ($campaign->active_contractors == 0)?'':$campaign->active_contractors ?></td>
        <td class="archive"><?= ($campaign->active_clients == 0)?'':$campaign->active_clients ?></td>
        <? foreach( $contestStatuses as $status ): $column = 'cnt_contests_'.$status; ?>
        <td class="archive"><?= ($campaign->$column == 0)?'':$campaign->$column ?></td>
        <? endforeach ?>
        <? foreach( $jobStatuses as $status ): $column = 'cnt_jobs_'.$status; ?>
        <td class="archive"><?= ($campaign->$column == 0)?'':$campaign->$column ?></td>
        <? endforeach ?>
        <td class="archive"><?= ($campaign->total_paid == 0)?'':money($campaign->total_paid) ?></td>
        <td class="archive"><?= ($campaign->client_value == 0)?'':money($campaign->client_value) ?></td>
        <td class="archive">&nbsp;</td>
      <? elseif( !is_null($campaign->campaign) ): ?>
        <td class="first item <?=$class ?>">
          <strong>
            <a href="<?= site_url('admin/edit/campaigns/campaign/'.$campaign->campaign_id) ?>"><?= $campaign->campaign ?></a>
          </strong>
        </td>
        <td class="<?=$class ?>">
        <? if ($campaign->total_users != 0): ?>
          <? $filter = array('campaign_id='.$campaign->campaign_id) ?>
          <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>"><?= $campaign->total_users ?></a>
        <? endif ?>
        </td>
        <td class="<?=$class ?>">
        <? if ($campaign->active_contractors != 0): ?>
          <? $filter = array('campaign_id='.$campaign->campaign_id, 'activity[entries]=on', 'activity[applications]=on') ?>
          <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>"><?= $campaign->active_contractors ?></a>
          &nbsp;(<?= round(100*$campaign->active_contractors/$campaign->total_users,0) ?>%)
        <? endif ?>
        </td>
        <td class="<?=$class ?>">
        <? if ($campaign->active_clients != 0): ?>
          <? $filter = array('campaign_id='.$campaign->campaign_id, 'activity[contests]=on', 'activity[jobs]=on') ?>
          <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>"><?= $campaign->active_clients ?></a>
          &nbsp;(<?= round(100*$campaign->active_clients/$campaign->total_users,0) ?>%)
        <? endif ?>
        </td>
        <? $filter = array('campaign_id='.$campaign->campaign_id); ?>
        <? foreach( $contestStatuses as $status ): $column = 'cnt_contests_'.$status; ?>
        <td class="<?=$class ?>">
          <!--<a href="<?= site_url('admin/contests').'?'.implode('&',$filter) ?>">-->
            <?= ($campaign->$column == 0)?'':$campaign->$column ?>
          <!--</a>-->
        </td>
        <? endforeach ?>
        <? $filter = array('campaign_id='.$campaign->campaign_id); ?>
        <? foreach( $jobStatuses as $status ): $column = 'cnt_jobs_'.$status; ?>
        <td class="<?=$class ?>">
          <a href="<?= site_url('admin/jobs').'?'.implode('&',$filter) ?>">
            <?= ($campaign->$column == 0)?'':$campaign->$column ?>
          </a>
        </td>
        <? endforeach ?>
        <td class="<?=$class ?>"><?= ($campaign->total_paid == 0)?'':money($campaign->total_paid) ?></td>
        <td class="<?=$class ?>"><?= ($campaign->client_value == 0)?'':money($campaign->client_value) ?></td>
        <td class="<?=$class ?>">
        <? if( !$campaign->campaign_expired ): ?>
          <a href="<?= site_url('admin/delete/campaign/'.$campaign->campaign_id) ?>">[Expire]</a>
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
        <? foreach( $columns as $key => $value ): ?>
        <? if( $value == 'money' ): ?>
        <td><strong><?= ($total[$key] == 0)?' ':money($total[$key]) ?></strong></td>
        <? else: ?>
        <td><strong><?= ($total[$key] == 0)?' ':$total[$key] ?></strong></td>
        <? endif ?>
        <? endforeach ?>
        <td></td>
      </tr>
    </tfoot>
    <? endif ?>
  </table>
</div>
