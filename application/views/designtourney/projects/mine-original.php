<div id="page-header" class="container prepend-top">
  <? // SUBNAVIGATION ?>
  <div id="subnavigation" class="container">
    <ul class="button-tabs">
      <li class="<?= ($filter_tab == 'all') ? 'current' : '' ?>">
        <a href="<?= site_url('designtourney/projects/all') ?>" title="<?= $page_subtitle ?>">
          Contests<? $cnt = $this->auth_user->numberOfApplications('all'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
        </a>
      </li>
    </ul>
  </div>
</div>
<? //      <a href="/designtourney/projects/new" class="action right">Create a Contest</a> ?>

<? // LIST CONTENT ?>
<div id="content" class="container">
  <table class="records-list span-24">
    <tbody>
    <? foreach($jobs as $job): $job = $jobObject->load($job) ?>
      <tr>
        <td class="span-11">
          <? // CURRENT APPLICATION TITLE ?>
          <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>" class="title" title="View Application">
            <?= _htmltransform($job->title) ?>
          </a>
        </td>
        <td class="span-13">
          <? // CURRENT APPLICATION STATUS BAR ?>
          <table class="statusbar small">
          <thead>
            <tr>
              <th class="span-4"><span class="icon-bid-small">your bid</span></th>
              <th class="span-9">
                <span class="icon-time-small">status</span>
                <?
                  if( $job->visibility() == 'Public' or $job->visibility() == 'Invite Only' )
                    $statusClass = 'icon-status-green';
                  else
                    $statusClass = 'icon-status-red icon-right';
                ?>
                <span class="<?= $statusClass ?> icon-right"><?= $job->visibility() ?></span>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><?= '100'//$application->bidDescription('short') ?></td>
              <td><?= 'test'//$application->status() ?></td>
            </tr>
          </tbody>
          </table>
        </td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
</div>


<div id="content" class="prepend-top">
  <div class="container">
    <? if ($user->isClient()):?>
    <div class="span-24 append-bottom">
      <a href="/designtourney/projects/new" class="action right">Create a Contest</a>
    <? elseif ($user->isProvider()):?>
    <div class="span-24 append-bottom right">
      <a href="/designtourney/projects/open" class="action right">Participate in a Contest</a>
    <? endif ?>
    </div>
    <div class="portalBlock span-24">
      <div class="portalHeader span-24">
        <h3>My Contests</h3>
      </div>
      <div class="portalContent span-24">
        <? if( count($projects) > 0 ): ?>
          <table class="span-23 last">
            <thead>
              <tr>
                <th class="span-1"></th>
                <th class="span-9">Title</th>
                <th class="span-3">Start Date</a></th>
                <th class="span-3">Ends</a></th>
                <th class="span-2">Prize</a></th>
                <th class="span-2">Entries</a></th>
                <th class="span-4 last">Status</th>
              </tr>
            </thead>
            <tbody>
              <? foreach($projects as $project): ?>
              <? if ($user->isProvider() and $user->id == $project->owner_id): // $project is an stdClass, so owns() function does not work ?>
                <? $projectObject->clear($project) ?>
              <? else: ?>
              <? $project = $projectObject->load($project); $budgetType = $project->budgetType(); ?>
                <tr>
                  <td class="span-1">
                  <img src="/application/images/<?=$project->getContestTypeImg()?>.png" width="25" height="25" alt="<?=$project->getContestTypeString()?>"/>
                  </td>
                  <td class="span-9">
                    <? if( $project->status('Open') ): ?>
                      <? if( $project->published() ): ?>
                        <a href="<?= site_url( contest_uri( $project ) . 'project/'.url_title($project->name).'/entries/'.$project->id ) ?>"><?= $project->_html->name ?></a>
                      <? elseif( $user->owns($project) ): ?>
                        <a href="<?= site_url( contest_uri( $project ) . 'projects/preview/'.$project->id ) ?>"><?= $project->_html->name ?></a>
                      <? endif ?>
                    <? elseif( $project->status('Draft') and $user->owns($project) ): ?>
                      <? if( $project->isType('dt_project') ): ?>
                        <a href="<?= site_url('designtourney/projects/new/'.$this->project->id)  ?>" title="Edit Brief"><?= $project->_html->name ?></a>
                      <? else: ?>
                        <a href="<?= site_url( contest_uri( $project ) . 'projects/create/'.$project->project_type_id.'/'.$project->budget_type_id.'/'.$project->id ) ?>" title="Edit Brief"><?= $project->_html->name ?></a>
                      <? endif ?>
                    <? elseif( $project->status('Wrap Up') and $project->winnersSelected() or $project->status('Complete') ): ?>
                      <? if( $user->owns($project) or $user->wins($project) ): ?>
                        <a href="<?= site_url( contest_uri( $project ) . 'projects/wrap-up/'.$project->id ) ?>"><?= $project->_html->name ?></a>
                      <? else : ?>
                        <a href="<?= site_url( contest_uri( $project ) . 'project/'.url_title($project->name).'/entries/'.$project->id ) ?>"><?= $project->_html->name ?></a>
                      <? endif ?>
                    <? elseif( $project->status('Wrap Up') ): ?>
                      <? if( $user->owns($project) ): ?>
                        <a href="<?= site_url( contest_uri( $project ) . 'entries/rate/'.$project->id ) ?>"><?= $project->_html->name ?></a>
                      <? else : ?>
                        <a href="<?= site_url( contest_uri( $project ) . 'project/'.url_title($project->name).'/entries/'.$project->id ) ?>"><?= $project->_html->name ?></a>
                      <? endif ?>
                    <? else: ?>
                      <a href="<?= site_url( contest_uri( $project ) . 'project/'.url_title($project->name).'/entries/'.$project->id ) ?>"><?= $project->_html->name ?></a>
                    <? endif ?>
                  </td>
                  <?
                  if( $date = diff($project->end_date()) )
                  {
                    if($date->days > 0 and $date->hours > 0)
                      if($date->days == 1 and $date->hours == 1)
                        $remaining_time = $date->days.' day '.$date->hours.' hour';
                      elseif($date->days == 1 and $date->hours != 1)
                        $remaining_time = $date->days.' day '.$date->hours.' hours';
                      elseif($date->days != 1 and $date->hours == 1)
                        $remaining_time = $date->days.' days '.$date->hours.' hour';
                      else
                        $remaining_time = $date->days.' days '.$date->hours.' hours';
                    elseif($date->days > 0)
                      if($date->days == 1)
                        $remaining_time = $date->days.' day';
                      else
                        $remaining_time = $date->days.' days';
                    elseif($date->hours > 0)
                      if($date->hours == 1 )
                        $remaining_time = $date->hours.' hour';
                      else
                        $remaining_time = $date->hours.' hours';
                    elseif($date->minutes > 0)
                      if($date->minutes == 1 )
                        $remaining_time = $date->minutes.' minutes';
                      else
                        $remaining_time = $date->minutes.' minutes';
                    else
                      $remaining_time = $project->status();
                  }

                  ?>
                  <td class="span-3"><? if(!$project->published()): echo('-'); else: echo(format($project->start_date,'M j, Y')); endif ?></td>
                  <td class="span-3"><? if(!$project->published()): echo('-'); else: echo($remaining_time); endif ?></td>
                  <td class="span-2">$<?= number_format($project->combinedPrizeAmounts(),2) ?></td>
                  <td class="span-2"><?= $project->numberOfEntries() ?></td>
                  <td class="span-4 last"><? if(!$project->published()): echo('draft'); else: echo($project->status()); endif ?></td>
                </tr>
                <? $projectObject->clear($project) ?>
                <? endif ?>
              <? endforeach ?>
            </tbody>
          </table>
        <? else: ?>
          <div class="span-22 note">
            <h4>No Contests!</h4>
            <? if($user->isClient()): ?>
              <p>You don't currently have any contests in the system! To fix that, <a href="/designtourney/projects/new">click here to create a new contest</a>.</p>
            <? elseif ($user->isProvider()): ?>
              <p>You're not currently involved in any contests in the system! To fix that, <a href="/designtourney/projects/open">click here to get involved</a>.</p>
            <? else: ?>
              <p>No contests found, sorry.</p>
            <? endif ?>
          </div>
        <? endif; ?>
      </div>

    </div>
  </div>
</div>
