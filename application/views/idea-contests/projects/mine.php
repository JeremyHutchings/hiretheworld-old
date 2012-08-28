<div id="content" class="container prepend-top">
  <? // SIDEBAR ?>
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div class="span-19 last">
    <? $cnt = $this->auth_user->numberOfContests($user_type, 'all'); ?>
    <? if( $cnt > 0 ): ?>

    <? // PAGE HEADER ?>
    <div id="page-header">
      <? // SUBNAVIGATION ?>
      <ul id="tabs" class="buttons dark-grey">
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
        <li class="<?= ($filter_tab == 'archive') ? 'current' : '' ?>">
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
        <a href="/designtourney/projects/new" class="action-tab right">Start a Contest</a>
      <? else: ?>
        <a class="action-tab right" href="<?= site_url('/browse/Design-Contests:(DESIGN)/') ?>" title="Browse Contests">Browse Contests</a>
      <? endif ?>

    </div>

    <? // LIST CONTENT ?>
    <table class="records-list">
      <tbody>
        <? foreach($projects as $project): ?>
        <?
          $project = $projectObject->load($project);
          $remaining = $project->remainingTime();

          if( $project->status('Draft') )
            if( $project->isType('dt_project') )
              $link = site_url('designtourney/projects/new/'.$this->project->id);
            else
              $link = site_url( contest_uri( $project ) . 'projects/create/'.$project->project_type_id.'/'.$project->budget_type_id.'/'.$project->id );

          elseif( ($project->status('Wrap Up') and $project->winnersSelected()) or $project->status('Complete') )
            $link = site_url( contest_uri( $project ) . 'projects/wrap-up/'.$project->id );

          elseif( $user_type == 'client' and  $project->status('Wrap Up'))
          {
              $link = site_url( contest_uri( $project ) . 'entries/rate/'.$project->id );
          }

          else
            $link = site_url( contest_uri( $project ) . 'project/'.url_title($project->name).'/entries/'.$project->id );
        ?>
        <tr>
          <td class="span-10">
            <? // CURRENT CONTEST TITLE: use a 'div' tag to keep the table CSS background colour ?>
            <div class="title <?= $project->getTypeIcon() ?>">
              <a class="name" href="<?= $link ?>"><?= $project->_html->name ?></a>
              <span class="category">
                <?= $project->_html->getContestTypeString() ?>s&nbsp;&raquo;&nbsp;<?= $project->projectType()->_html->name ?>
              </span>
            </div>
          </td>
          <td class="span-14">
            <? // CURRENT CONTEST STATUS BAR ?>
            <span class="<?= $project->getStatusIcon() ?> icon-right status"><?= $project->status() ?></span>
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
                  <?= $project->numberOfEntries() ?>
                </td>
                <td><?= ( !$project->published() ) ? '-' : format($project->start_date,'M j, Y') ?></td>
                <td class = "last-child">
                  <?= ( !$project->published() ) ? '-' : $remaining ?>
                </td>
              </tr>

              <tr>
                <td class = "action-td" colspan = '3'> </td>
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
                      if($this->auth_user->wins($project))
                        if(!$project->fileUploaded())
                        {
                          $ret = $project->getContestType() == category::$_TYPES['dt_project'] ? 'upload files!' : 'click here!';
                        }
                        elseif ((!$project->rating()->ratedBy($this->auth_user)) && $project->requiresRating())
                        {
                          $ret = $project->getContestType() == category::$_TYPES['dt_project'] ? 'provide feedback!' : 'click here!';
                        }
                    }
                    ?>

                    <? if (!empty($ret)) : ?>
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
        <h4 class="span-10">Run a creative contest and get hundreds of designers working for you on demand, but only pay for the one finished product you love.</h4>
        <div class="span-8">
          <a href="/designtourney/projects/new" class="action medium">Start a Contest</a>
        </div>
      <? else: ?>
        <h3 class="prepend-1 span-17 last append-bottom">HiretheWorld allows you to work <strong>when</strong> you want,<br/><strong>where</strong> you want and <strong>how</strong> you want. Here's how:</h3>
        <div class="prepend-2 span-6">
          <img src="<?= site_url('/application/images/activate-contractor-images-1.png') ?>" />
        </div>
        <div class="prepend-2 span-7">
          <img src="<?= site_url('/application/images/activate-contractor-images-2.png') ?>" />
        </div>
        <div class="span-12 prepend-top">
          <a class="action-tab" href="<?= site_url('/browse/OPEN') ?>" title="Browse Projects and Contests">Browse Projects and Contests</a>
        </div>
      <? endif ?>
    <? endif ?>
  </div>
</div>
