<div id="header-yellow">
  <div class="container">
      <h1>Featured Design Contests</h1>
  </div>
</div>

<div class="content">
  <div class="container">
    <p class="span-24 last prepend-top">
      Please <a href="<?= site_url('users/login') ?>">log in</a> to see all <?= $project->numberOfPaidProjects() ?> contests!
    </p>
    <div class="span-24 last append-bottom">
      <table class="span-24 last">
        <tr>
          <th class="span-14 first">Project</th>
          <th class="span-3">Type</th>
          <th class="span-3">Ends In</th>
          <th class="span-2">Prizes</th>
          <th class="span-2 last">Entries</th>
        </tr>
        <? foreach($projects as $project): $project = $projectObject->load($project) ?>
          <tr>
            <td class="span-9">
                <strong><a href="<?= site_url('idea-contests/project/'.url_title($project->name).'/entries/'.$project->id) ?>" class="font-dark"><?= $project->_html->name ?></a></strong>
                <br />
                <?= $project->_html->public_description ?>
              <?
                if( $date = diff($project->end_date()) )
                {
                  if($date->days > 0 and $date->hours > 0)
                    $remaining_time = $date->days.' days '.$date->hours.' hours';
                  elseif($date->days > 0)
                    $remaining_time = $date->days.' days';
                  elseif($date->hours > 0)
                    $remaining_time = $date->hours.' hours';
                  elseif($date->minutes > 0)
                    $remaining_time = $date->minutes.' minutes';
                  else
                 	$remaining_time = $project->status();
                }
              ?>
            </td>
            <td class="span-3">
              <?= $project->projectType()->_html->name ?>
              <? if( $project->projectType()->_html->name == 'Small Website' or $project->projectType()->_html->name == 'Large Website' ): ?>
                <br />( <?= $project->number_of_pages ?> pages )
              <? endif ?>
            </td>
            <td class="span-3"><?= $remaining_time ?></td>
            <td class="span-2">$<?= number_format($project->combinedPrizeAmounts(),2) ?></td>
            <td class="span-2 last"><?= $project->numberOfEntries() ?></td>
          </tr>
        <? endforeach ?>
      </table>
    </div>
  </div>
</div>
