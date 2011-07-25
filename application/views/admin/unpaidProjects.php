<div id="report" class="span-22 prepend-1 append-1 prepend-top last">
  <table class="span-22 last">
    <thead>
      <tr>
        <th class="first">Project</th>
        <th>Prize</th>
        <th>Owner</th>
        <th>Saved</th>
        <th>Last Active</th>
      </tr>
    </thead>
    <tbody>
    <? foreach($projects as $project): $project = $projectObject->load($project) ?>
      <tr>
        <td>
          <?= $project->_html->name ?><br />
          <a href="<?= HTW.'designtourney/project/'.url_title($project->name).'/brief/'.$project->id.'/' ?>">view</a> |
          <a href="<?= HTW.'designtourney/projects/delete/'.$project->id.'/' ?>" class="delete">delete</a>
        </td>
        <td><?= money( $project->combinedPrizeAmounts(),true ) ?></td>
        <td>
          <?= $project->owner()->_html->first_name.' '.$project->owner()->_html->last_name.' ( '.$project->owner()->_html->user_name.' )' ?><br />
          <?= $project->owner()->_html->email_address ?><br />
          <?= $project->owner()->address()->phone_number ?><br />
          [<a href="<?= HTW.'admin/loginAs/'.$project->owner_id.'/' ?>" target="_blank">login as user</a>]
        </td>
        <td><?= format($project->saved) ?></td>
        <td><?= format($project->owner()->last_active) ?></td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
</div>
