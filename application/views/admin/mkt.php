<div id="report" class="container">
  <div class="span-24 prepend-top">
    <p>These contests haven't been reviewed for their suitability for use in marketing yet. Go through them and choose yes or no for each one and choose a niche that the contest falls into.</p>

    <table>
      <thead>
        <tr>
          <th class="first span-1">Checked?</th>
          <th class="span-5">Contest</th>
          <th class="span-2"><a href="#" class="sort" id="status">Status</a></th>
          <th class="span-1">Prize</th>
          <th class="span-1">Entries</th>
          <th class="span-1"><a href="#" class="sort" id="start_date">Start Date</a></th>
          <th class="span-1"><a href="#" class="sort" id="end_date">End Date</a></th>
          <th class="span-4">Owner</th>
          <th class="span-2">Actions</th>
        </tr>
      </thead>
      <tbody>
      <? foreach( $projects as $project ): $project = $projectObject->load($project) ?>
        <tr>
          <td class="first">
            <?= $project->_html->mkt_material_checked ?>
          </td>
          <td>
            <a href="<?= site_url('designtourney/projects/viewEntries/'.$project->id) ?>" title="View Contest"><?= $project->_html->name ?></a><br />
            Type: <?= $project->projectType()->_html->name ?>, id: <?= $project->_html->id ?>
          </td>
          <td>
            <? if( $project->deleted ): ?>
            <strong class="red">deleted</strong>
            <? else: ?>
            <?= $project->status() ?>
            <? endif ?>
          </td>
          <td><?= money($project->combinedPrizeAmounts()) ?></td>
          <td>
            <a href="<?= site_url('designtourney/projects/viewEntries/'.$project->id) ?>" title="View Entries"><?= $project->numberOfEntries() ?></a>
          </td>
          <td><? if( $project->start_date ) echo format($project->start_date, 'm/d/y g:ia'); ?></td>
          <td><? if( $project->end_date() ) echo format($project->end_date(), 'm/d/y g:ia'); ?></td>
          <td>
            <a href="<?= site_url('admin/loginAs/'.$project->owner_id.'/') ?>" target="_blank" title="Login as User">
              <?= $project->owner()->_html->user_name ?>
            </a><br />
            <?= $project->owner()->_html->first_name.' '.$project->owner()->_html->last_name ?><br />
            <?= $project->owner()->_html->email_address ?><br />
            <?= $project->owner()->address()->phone_number ?><br />
          </td>
          <td>
            <? if( $project->deleted ): ?>
              <a href="<?= site_url('/designtourney/projects/adminRestore/'.$project->id) ?>">[Restore]</a>
            <? else: ?>
              <? if( $project->status('Draft') ): ?>
                <a href="<?= site_url('designtourney/projects/publish/'.$project->id.'/manual') ?>">[Start]</a><br/>
              <? elseif ($project->status('Moderation')): ?>
                <a href="<?= site_url('designtourney/projects/adminApprove/'.$project->id) ?>">[Approve]</a>
              <? elseif ($project->status('Wrap Up')): ?>
                <a href="<?= site_url('designtourney/projects/adminComplete/'.$project->id) ?>" title="set the contest status to Complete">[Complete]</a>
              <? elseif ($project->status('Complete')): ?>
                <a href="<?= site_url('designtourney/projects/adminWrapUp/'.$project->id) ?>" title="set the contest status to Wrap Up">[Wrap Up]</a>
              <? endif ?>
              <a href="<?= site_url('designtourney/projects/adminDelete/'.$project->id) ?>" class="delete">[Delete]</a>
            <? endif ?>
           </td>
        </tr>
      <? endforeach ?>
      </tbody>
    </table>

  </div>
</div>