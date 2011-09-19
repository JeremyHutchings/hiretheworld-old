<div id="report" class="span-24 prepend-top last">
  <form method="POST" />
    Show Projects Only With Contact Info: <input type="checkbox" name="filter" onclick="this.form.submit();" <? if (!empty($filter)) { echo 'checked="checked"'; } ?>/>
  </form>  
  <table class="span-24 last">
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
    <? 
      foreach($projects as $project)
      {
        $project = $projectObject->load($project); 
        if (empty($filter) || isset($project->owner()->_html->first_name) || isset($project->owner()->_html->last_name) || isset($project->owner()->_html->user_name) ||
            isset($project->owner()->_html->email_address) || isset($project->owner()->address()->phone_number))
        {
    ?>
          <tr>
            <td>
              <?= $project->_html->name ?><br />
              <a href="<?= site_url('designtourney/project/'.url_title($project->name).'/brief/'.$project->id.'/') ?>">view</a> |
              <a href="<?= site_url('designtourney/projects/delete/'.$project->id.'/') ?>" class="delete">delete</a>
            </td>
            <td><?= money( $project->combinedPrizeAmounts(),true ) ?></td>
            <td>
              <?= $project->owner()->_html->first_name.' '.$project->owner()->_html->last_name.' ( '.$project->owner()->_html->user_name.' )' ?><br />
              <?= $project->owner()->_html->email_address ?><br />
              <?= $project->owner()->address()->phone_number ?><br />
              [<a href="<?= site_url('admin/loginAs/'.$project->owner_id.'/') ?>" target="_blank">login as user</a>]
            </td>
            <td><?= format($project->saved) ?></td>
            <td><?= format($project->owner()->last_active) ?></td>
          </tr>
      <?
        }
      }
      ?>
    </tbody>         
  </table>
</div>
