<div id="report" class="span-24">
  <? $this->load->view_escaped('admin/pagination') ?>
  <table>
    <thead>
      <tr>
        <th class="first span-1"><a href="#" class="sort" id="id">Id</a></th>
        <th class="span-5">Contest</th>
        <th class="span-2"><a href="#" class="sort" id="status">Status</a></th>
        <th class="span-1"><a href="#" class="sort" id="saved">Change Date</a></th>
        <th class="span-1">Prize</th>
        <th class="span-1">Entries</th>
        <th class="span-1"><a href="#" class="sort" id="start_date">Start Date</a></th>
        <th class="span-1"><a href="#" class="sort" id="end_date">End Date</a></th>
        <th class="span-1"><a href="#" class="sort" id="length">Length</a></th>
        <th class="span-5">Owner</th>
        <th class="span-5">Actions</th>
      </tr>
    </thead>
    <tbody>
    <? foreach( $projects as $project ): $project = $projectObject->load($project) ?>
      <tr>
        <td class="first">
          <a href="<?= createProjectURL($project) ?>" title="View Contest"><?= $project->_html->id ?></a>
        </td>
        <td>
          <a href="<?= createProjectURL($project) ?>" title="View Contest"><?= $project->_html->name ?></a><br />
          Type: <?= $project->projectType()->_html->name ?>
          <? if ($project->admin_status & Project::$_ADMIN_STATUS['not_confident']) : ?>
            <br />Old Moderation Flag <a href="/designtourney/projects/adminClearOldModerationFlag/<?= $project->id ?>/">[clear]</a>
          <? endif ?>
          <?
            if ($project->status() == 'Open') {
              $health = $project->healthiness();
              $highest_rated = $project->highestRatedEntry()->rating;
              if (is_null($highest_rated)) {
                $highest_rated = 0;
              }

              if ((diff('now', $project->start_date)->days <= 2) && ($project->numberOfEntries() <= 20))
              {
                $health_color = 'info';
                $health_text = 'AWAITING ENTRIES';
                $health_active = false;
              }
              elseif( $health > 50 )
              {
                $health_color = 'success';
                $health_text = 'HEALTHY';
                $health_active = true;
              }
              elseif ($health > 40)
              {
                $health_color = 'warning';
                $health_text = 'NEEDS ATTENTION';
                $health_active = true;
              }
              else
              {
                $health_color = 'danger';
                $health_text = 'UNHEALTHY';
                $health_active = true;
              }
            ?>
            <div class="health-progress progress <?= $health_active ? 'active' : '' ?> span-4 progress-<?= $health_color ?>">
              <div class="bar" style="width: 100%; padding-top: 2px; cursor: default;"><?= $health_text ?></div>
            </div>
            <?
            }
          ?>
        </td>
        <td>
          <? if( $project->deleted ): ?>
          <strong class="red">deleted</strong>
          <? elseif( $project->refunded ): ?>
          <strong class="red">refunded</strong>
          <? else : ?>
          <?= $project->status() ?>
          <? endif ?>
        </td>
        <td><? if( $project->saved ) echo format($project->saved, 'm/d/y g:ia') ?></td>
        <td><?= money($project->combinedPrizeAmounts()) ?></td>
        <td>
          <a href="<?= createProjectURL($project) ?>" title="View Contest"><?= $project->numberOfEntries() ?></a>
          <? if (isset($highest_rated)) {
            echo '<p title="Highest Rating so far">'.$highest_rated.'*</p>';
          }?>
        </td>
        <td><? if( $project->start_date ) echo format($project->start_date, 'm/d/y g:ia'); ?></td>
        <td><? if( $project->end_date() ) echo format($project->end_date(), 'm/d/y g:ia'); ?></td>
        <td><?= $project->length ?></td>
        <td>
          <a href="<?= site_url('admin/loginAs/'.$project->owner_id.'/') ?>" target="_blank" title="Login as User">
            <?= $project->owner()->_html->user_name ?>
          </a><br />
          <?= $project->owner()->_html->first_name.' '.$project->owner()->_html->last_name ?><br />
          <?= $project->owner()->_html->email_address ?><br />
          <?= $project->owner()->address()->phone_number ?><br />
          <? if( $project->owner()->_html->last_active ) echo '<b>Last Active:</b> '.format($project->owner()->_html->last_active, 'm/d/y g:ia') ?>
        </td>
        <td>
          <? if( $project->deleted ): ?>
            <a href="<?= site_url('/designtourney/projects/adminRestore/'.$project->id) ?>">[Restore]</a>
          <? else: ?>
            <? if( $project->status('Draft') ): ?>
              <a href="<?= site_url('designtourney/projects/publish/'.$project->id.'/manual') ?>">[Start]</a><br/>
            <? elseif ($project->status('Moderation')): ?>
              <a href="<?= site_url('designtourney/projects/adminApprove/'.$project->id) ?>">[Approve]</a>
            <? elseif ($project->status('Open')): ?>
              <a href="<?= site_url('designtourney/projects/adminModeration/'.$project->id) ?>" title="move contest to moderation">[Moderation]</a>
            <? elseif ($project->status('Wrap Up')): ?>
              <a href="<?= site_url('designtourney/projects/adminComplete/'.$project->id) ?>" title="set the contest status to Complete">[Complete]</a>
            <? elseif ($project->status('Complete')): ?>
              <a href="<?= site_url('designtourney/projects/adminWrapUp/'.$project->id) ?>" title="set the contest status to Wrap Up">[Wrap Up]</a>
            <? endif ?>
            <br />
            <? if ( !$project->refunded and !$project->status('Complete') ): ?>
              <a href="<?= site_url('designtourney/projects/adminRefund/'.$project->id) ?>" class="refund">[ Refund ]</a>
            <? endif ?>
            <br />
            <a href="<?= site_url('designtourney/projects/adminDelete/'.$project->id) ?>" class="delete">[Delete]</a>
            <br/>
            <a href="<?= site_url('admin/sendToZoho/contest/'.$project->id) ?>" ><?=empty($this->project->systemProject()->project_zoho_id) ? '[Add to Zoho]' : '[Update Zoho]' ?></a>
            <a href="<?= site_url('designtourney/projects/designerList/' . $project->id) ?>">[Designer List]</a>
          <? endif ?>
         </td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
  <? $this->load->view_escaped('admin/pagination') ?>
</div>
