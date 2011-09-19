<div id="page-header" class="container prepend-top">
  <? // SUBNAVIGATION ?>
  <div id="subnavigation" class="container">
    <ul class="button-tabs">
      <li class="<?= ($filter_tab == 'all') ? 'current' : '' ?>">
        <a href="<?= site_url('designtourney/projects/mine/all') ?>" title="<?= $page_subtitle ?>">
          Contests<? $cnt = $this->auth_user->numberOfTourneysStarted(); if ($cnt>0) echo ' ('.$cnt.')'; ?>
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
      
        elseif( $project->status('Wrap Up') )
          $link = site_url( contest_uri( $project ) . 'entries/rate/'.$project->id );
      
        else
          $link = site_url( contest_uri( $project ) . 'project/'.url_title($project->name).'/entries/'.$project->id );
      ?>
      <tr>
        <td class="span-10">
          <? // CURRENT CONTEST TITLE: use a 'div' tag to keep the background colour from the table CSS ?>
          <div class="title <?= $project->getTypeIcon() ?>">
            <a href="<?= $link ?>"><?= $project->_html->name ?></a><br/>
            <a href="<?= HTW.'employer-profile/'.$job->owner()->_html->user_name ?>" ><?= $job->owner()->_html->displayName() ?></a></strong>
          </div>
        </td>
        <td class="span-14">
          <? // CURRENT CONTEST STATUS BAR ?>
          <span class="<?= $project->getStatusIcon() ?> icon-right"><?= $project->status() ?></span>
          <table class="statusbar small">
          <thead>
            <tr>
              <th class="span-2"><span class="icon-prize-small">prize</span></th>
              <th class="span-1"><span class="icon-entries-small">entries</span></th>
              <th class="span-4"><span class="icon-time-small">start date</span></th>
              <th class="span-7"><span class="icon-time-small">time remaining</span></th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><?= money($project->combinedPrizeAmounts()) ?></td>
              <td><?= $project->numberOfEntries() ?></td>
              <td><?= ( !$project->published() ) ? '-' : format($project->start_date,'M j, Y') ?></td>
              <td><?= ( !$project->published() ) ? '-' : $remaining ?></td>
            </tr>
          </tbody>
          </table>
        </td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
</div>
