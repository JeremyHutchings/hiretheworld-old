<div id="content" class="container prepend-top">
  <? // SIDEBAR ?>
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div id="page-content" class="span-18 last">
    <? $cnt = $this->auth_user->numberOfContests($user_type, 'all'); ?>
    <? if( $cnt > 0 ): ?>

    <? // PAGE HEADER ?>
    <div id="page-header">
      <? // SUBNAVIGATION ?>
      <ul id="tabs" class="buttons dark-grey dark-grey">
        <li class="first <?= ($filter_tab == 'all') ? 'current' : '' ?>">
          <a href="<?= site_url('designtourney/projects/mine/'.$user_type.'/all') ?>" title="All Contests">
            All Contests<? if( $cnt>0 ) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <li class="<?= ($filter_tab == 'active') ? 'current' : '' ?>">
          <a href="<?= site_url('designtourney/projects/mine/'.$user_type.'/active') ?>" title="Open Contests">
            Open<? $cnt = $this->auth_user->numberOfContests($user_type, 'active'); if( $cnt>0 ) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <li class="<?= ( $user_type != 'client' ) ? 'last' : '' ?> <?= ($filter_tab == 'archive') ? 'current' : '' ?>">
          <a href="<?= site_url('designtourney/projects/mine/'.$user_type.'/archive') ?>" title="Closed Contests">
            Closed<? $cnt = $this->auth_user->numberOfContests($user_type, 'archive'); if( $cnt>0 ) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <? if( $user_type == 'client' ): ?>
        <li class="last <?= ($filter_tab == 'draft') ? 'current' : '' ?>">
          <a href="<?= site_url('designtourney/projects/mine/'.$user_type.'/draft') ?>" title="Draft Contests">
            Drafts<? $cnt = $this->auth_user->numberOfContests($user_type, 'draft'); if( $cnt>0 ) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <? endif ?>
      </ul>
      <? if($user_type == 'client'): ?>
        <a href="<?= site_url('start-a-design-contest') ?>" class="action-tab right">Start a Contest</a>
      <? else: ?>
        <a class="action-tab right" href="<?= site_url('/browse/projects/DESIGN/') ?>" title="Browse Contests">Browse Contests</a>
      <? endif ?>

    </div>

    <? // LIST CONTENT ?>
    <table class="records-list">
      <tbody>
        <? foreach($projects as $project): ?>
        <?
          if($user_type == 'provider')
            $winner = $project->project_winner_id;
          $project = $projectObject->load($project);
          $project->initializeProject( $project->project_type_id, $project->budget_type_id);
          $remaining = $project->remainingTime();
          if( $project->status('Draft') )
            if( $project->isType('dt_project') )
              $link = site_url('start-a-design-contest/'.$project->projectType()->url_name.'/'.$project->id);
            else
              $link = site_url( contest_uri( $project ) . 'projects/create/'.$project->project_type_id.'/'.$project->budget_type_id.'/'.$project->id );

          elseif( $project->status('Wrap Up') and $project->winnersSelected() and $this->auth_user->mustCompleteWrapUp($project) )
            $link = site_url( contest_uri( $project ) . 'projects/wrap-up/'.$project->id );

          elseif( $user_type == 'client' and  $project->status('Wrap Up'))
          {
              $link = site_url( contest_uri( $project ) . 'entries/rate/'.$project->id );
          }

          else
            $link = site_url( contest_uri( $project ) . 'project/'.url_title($project->name).'/'.$project->id );
        ?>
        <tr>
          <td class="span-7">
            <? // CURRENT CONTEST TITLE: use a 'div' tag to keep the table CSS background colour ?>
            <div class="title <?= $project->getTypeIcon() ?>">
              <a class="name" href="<?= $link ?>"><?= $project->_html->name ?></a>
              <span class="category">
                <?= $project->_html->getContestTypeString() ?>s&nbsp;&raquo;&nbsp;<?= $project->projectType()->_html->name ?>
              </span>
            </div>
          </td>
          <td class="span-11">
            <? // CURRENT CONTEST STATUS BAR ?>
            <span class="<?= $project->getStatusIcon() ?> icon-right status">
            <?= $project->status() ?>
            <? if( $project->status('Draft') ) : ?>
            <a href="<?= site_url('designtourney/projects/delete/'.$project->id) ?>">[delete]</a>
            <? endif ?>
            </span>
            <table class="statusbar small">
            <thead>
              <tr>
                <th class="span-2"><span class="icon-prize-small">prize</span></th>
                <th class="entries"><span class="icon-entries-small">entries</span></th>
                <th class="span-4"><span class="icon-time-small">start date</span></th>
                <th class="span-7 last-child"><span class="icon-time-small">time remaining</span></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><?= money($project->combinedPrizeAmounts()) ?></td>
                <td>
                  <?= $project->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?>
                </td>
                <td><?= ( !$project->published() ) ? '-' : format($project->start_date,'M j, Y') ?></td>
                <td class = "last-child">
                  <?= ( !$project->published() ) ? '-' : $remaining ?>
                </td>
              </tr>

              <tr>
                <td class = "action-td last-child" colspan = '3'> </td>
                <td class = "action-td last-child">
                <?
                  $ret = '';
                  if($user_type == 'client')
                  {

                    if($project->status('Open') and $project->numberOfEntries() > 0)
                    {
                      $ret = 'rate your entries!';
                    }
                    elseif ($project->status('Wrap Up'))
                    {
                      if(!$project->winnersSelected() and $project->numberOfEntries() > 0)
                      {
                        $ret = 'pick a winner!';
                      }
                      elseif
                      (
                        $project->winnersSelected() &&
                        (!$project->rating()->ratedBy($this->auth_user)) &&
                        $project->requiresRating()
                      )
                      {
                        $ret = 'provide feeback!';
                      }
                    }
                  }
                  else
                  {
                    if($project->status('Wrap Up') and $this->auth_user->mustCompleteWrapUp($project))
                    {
                      $winnerObject->read( $winner );
                      if( !$winnerObject->fileUploaded() )
                      {
                        $ret = $project->getContestType() == category::$_TYPES['dt_project'] ? 'upload files!' : 'click here!';
                      }
                      elseif ((!$project->rating()->ratedBy($this->auth_user)) && $project->requiresRating())
                      {
                        $ret = $project->getContestType() == category::$_TYPES['dt_project'] ? 'provide feedback!' : 'click here!';
                      }
                    }
                  }
                ?>
                <? if( !empty($ret) ): ?>
                  <a class="action yellow tiny" href="<?= $link ?>"><?= $ret ?></a>
                <? endif ?>
                </td>
              </tr>
            </tbody>
            </table>
          </td>
        </tr>
      <? endforeach ?>
      </tbody>
    </table>

    <? else: ?>
      <? if( $user_type == 'client' ): ?>
        <? $this->load->view('users/employer-roadmap') ?>
      <? else: ?>
        <? $this->load->view('users/freelancer-roadmap') ?>
      <? endif ?>
    <? endif ?>
  </div>
</div>
