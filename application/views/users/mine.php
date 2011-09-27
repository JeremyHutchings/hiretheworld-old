<div id="header-yellow">
  <div class="container">
    <h1>My Contests</h1>
  </div>
</div>
<div id="content" class="prepend-top">
  <div class="container">
    <? if ($user->isClient()):?>
    <div class="span-24 append-bottom">
      <a href="/designtourney/projects/new" class="action right">Create a Contest</a>
    <? elseif ($user->isProvider()):?>
    <div class="span-24 append-bottom right">
      <a href="/browse/Design-Contests:(DESIGN)" class="action right">Participate in a Contest</a>
    <? endif ?>
    </div>
    <div class="portalBlock span-24">
      <div class="portalHeader span-24">
        <h3>My Contests</h3>
      </div>
      <div class="portalContent span-24">
        <? if( count($projects) > 0 or count($vt_contests) > 0 ): ?>
          <table class="span-23 last">
            <thead>
              <tr>
                <th class="span-1"></th>
                <th class="span-9">Title</th>
                <th class="span-3">Start Date</a></th>
                <th class="span-3">Ends</a></th>
                <th class="span-2">Prize</a></th>
                <th class="span-2">Entries</a></th>
                <th class="span-3 last">Status</th>
                <th class="span-1 last"></th>
              </tr>
            </thead>
            <tbody>
              <? foreach($projects as $project): ?>
              <? if ($dt_user->isProvider() and $dt_user->id == $project->owner_id): // $project is an stdClass, so owns() function does not work ?>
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
                      <? elseif( $dt_user->owns($project) ): ?>
                        <a href="<?= site_url( contest_uri( $project ) . 'projects/preview/'.$project->id ) ?>"><?= $project->_html->name ?></a>
                      <? endif ?>
                    <? elseif( $project->status('Draft') and $dt_user->owns($project) ): ?>
                      <? if( $project->isType('dt_project') ): ?>
                        <a href="<?= site_url( 'designtourney/projects/new/'.$this->project->id ) ?>" title="View Brief"><?= $project->_html->name ?></a>
                      <? else: ?>
                      <a href="<?= site_url( contest_uri( $project ) . 'projects/create/'.$project->project_type_id.'/'.$project->budget_type_id.'/'.$project->id ) ?>" title="View Brief"><?= $project->_html->name ?></a>
                      <? endif ?>
                    <? elseif( $project->status('Wrap Up') and $project->winnersSelected() or $project->status('Complete') ): ?>
                      <? if( $dt_user->owns($project) or $dt_user->wins($project) ): ?>
                        <a href="<?= site_url( contest_uri( $project ) . 'projects/wrap-up/'.$project->id ) ?>"><?= $project->_html->name ?></a>
                      <? else : ?>
                        <a href="<?= site_url( contest_uri( $project ) . 'project/'.url_title($project->name).'/entries/'.$project->id ) ?>"><?= $project->_html->name ?></a>
                      <? endif ?>
                    <? elseif( $project->status('Wrap Up') ): ?>
                      <? if( $dt_user->owns($project) ): ?>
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
                  switch ($project->getContestType())
                  {
                    case category::$_TYPES['dt_project']:
                      $type_url = "designtourney";
                      break;
                    case category::$_TYPES['idea_contest']:
                      $type_url = "idea-contests";
                      break;
                    default:
                      $type_url = "";
                  }
                  ?>
                  <td class="span-3"><? if(!$project->published()): echo('-'); else: echo(format($project->start_date,'M j, Y')); endif ?></td>
                  <td class="span-3"><? if(!$project->published()): echo('-'); else: echo($remaining_time); endif ?></td>
                  <td class="span-2">$<?= number_format($project->combinedPrizeAmounts(),2) ?></td>
                  <td class="span-2"><?= $project->numberOfEntries() ?></td>
                  <td class="span-3 last"><? if(!$project->published()): echo('draft'); else: echo($project->status()); endif ?></td>
                  <td class="span-1 last">
                    <? if(!$project->published()): ?>
                      <a href="<?= site_url( $type_url.'/projects/delete/'.$this->project->id ) ?>" class="action narrow" title="Delete Draft">
                        <img src="<?= site_url( 'application/images/icon/CTA-delete-icon.png' ) ?>" />
                      </a> 
                    <? endif ?>
                  </td>
                </tr>
                <? $projectObject->clear($project) ?>
                <? endif ?>
              <? endforeach ?>
              <? foreach($vt_contests as $vt_contest): ?>
              <? if ($user->isProvider() and $user->id == $vt_contest->user_id): // $vt_contest is an stdClass, so owns() function does not work ?>
                <? $vt_contestObject->clear($vt_contest) ?>
              <? else: ?>
              <? $vt_contest = $vt_contestObject->load($vt_contest); ?>
              <? if ( $vt_user->hasJoined( $vt_contest ) or $vt_user->owns( $vt_contest ) ): ?>
                <tr>
                  <td class="span-1">
                  <img src="/application/images/my-contest-icons-video.png" width="25" height="25" alt="viral video contest"/>
                  </td>
                  <td class="span-9">
                    <? if( $vt_contest->is('available') ): ?>
                        <a href="<?= site_url( contest_uri( $vt_contest ) . 'contests/brief/'.$vt_contest->id ) ?>"><?= $vt_contest->_html->name ?></a>
                    <? elseif ( $vt_contest->status('available') and !time_compare(date('Y-m-d'),'>=',$vt_contest->start_date) ): ?>
                        <a href="<?= site_url( contest_uri( $vt_contest ) . 'contests/brief/'.$vt_contest->id ) ?>"><?= $vt_contest->_html->name ?></a>
                    <? elseif( $vt_contest->is('draft') ): ?>
                        <a href="<?= site_url( contest_uri( $vt_contest ) . 'contests/create/viral/' ) ?>"><?= $vt_contest->_html->name ?></a>
                    <? elseif( $vt_contest->is('paid') ): ?>
                        <a href="<?= site_url( contest_uri( $vt_contest ) . 'contests/brief/'.$vt_contest->id ) ?>"><?= $vt_contest->_html->name ?></a>
                    <? endif ?>
                  </td>
                  <?
                  if( $date = diff($vt_contest->end_date) )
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
                      $remaining_time = $vt_contest->status();
                  }

                  ?>
                  <td class="span-3"><? if(!$vt_contest->is('available')): echo('-'); else: echo(format($vt_contest->start_date,'M j, Y')); endif ?></td>
                  <td class="span-3"><? if(!$vt_contest->is('available')): echo('-'); else: echo($remaining_time); endif ?></td>
                  <td class="span-2">$<?= number_format($vt_contest->prizeAmount(),2) ?></td>
                  <td class="span-2"><?= $vt_contest->count('entries') ?></td>
                  <? // huge hack ?>
                  <td class="span-4 last"><? if(!$vt_contest->is('available')): echo('Draft'); else: echo "In Progress"; endif ?></td>
                </tr>
                <? $vt_contestObject->clear($vt_contest) ?>
                <? endif ?>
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
              <p>You're not currently involved in any contests in the system! To fix that, <a href="/browse/Design-Contests:(DESIGN)">click here to get involved</a>.</p>
            <? else: ?>
              <p>No contests found, sorry.</p>
            <? endif ?>
          </div>
        <? endif; ?>
      </div>

    </div>
  </div>
</div>
