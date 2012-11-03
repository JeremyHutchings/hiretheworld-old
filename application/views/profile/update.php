<?
  // initialize categories for private contests
  $ci = &get_instance();
  $ci->load->model_only('ProjectType');

  $categories = prepare_for_dropdown(ProjectType::contestTypes(), 'name', 'id');
?>
<div class="span-15 append-bottom">
  <div class="left append-small prepend-top1">Show</div>
  <?= form_dropdown('entry_filter',array("all"=>"All Feedback","design_contests"=>"Design Contests", "design_projects"=>"Design Projects"), null, 'class = "span-4"') ?>
  <div class="left append-small prepend-top1">By</div>
  <?= form_dropdown('entry_sorter',array("desc"=>"Newest First","asc"=>"Oldest First"), null, 'class = "span-4 last"') ?>
  <div class="prepend-third prepend-top1 span-5 align-right last">
    <div class="pagination right"><?= $this->pagination->create_links() ?></div>
  </div>
</div>
<? $counter = 1; ?>

<? if ( $filteredActivities == 0): ?>
  <hr class="span-14 activity-separator"/>
  <div class="no-activity-message">
  <?
    echo ($user->id == $this->auth_user->id)?'You have ':$user->_html->displayName(). ' has ';
    switch($filter_type)
    {
      case 'all':
        echo 'not done any projects or entered any contests.'; break;
      case 'design_contests':
        echo 'not entered any design contests.'; break;
      case 'design_projects':
        echo 'not done any design projects.'; break;
    }

    if($user->id == $this->auth_user->id)
      echo '<br /><br />To earn employer feedback, use the "Earn Money" menu to apply to projects and enter contests.';
  ?>
  </div>
<? endif ?>

<? foreach( $activities as $activity ): ?>
  <?
    $budget = '';
    $project = systemproject::factory($activity->project_type, $activity->project_id);
    $systemProject = $project->systemProject();

    switch($project->project_get_type())
    {
      case 3 :
        // ignore jobs
        continue 2;
      case 101: // assignments
        $url = createFreelanceJobURL($project->job()->id);
        break;
      case 2: // design contests
        $url = createProjectURL($project);
      break;
      case 4: // idea contest
        $url = "/idea-contests/project/".url_title($project->project_get_name())."/entries/".$project->id;
      break;
    }

    $ratings = $project->feedback($activity->user_id, $activity->project_id);
    $rating = $ratings[0];

    // have to get the entry id for design contests
    if($project->project_get_type() == 2 and $activity->user_type == 'pr')
    {
      $entry = $entryObj->read($activity->object_id);
      $link = $entry->file()->thumb();
    }
  ?>
  <hr class="span-14 activity-separator"/>
  <div class="activity-instance span-13 append-bottom <?= $project->getTypeIcon() ?>">
    <div itemscope="itemscope" itemtype="http://schema.org/Event" class="instance-info span-13">
      <div itemprop="name" class="instance-title span-13 <?= (($this->auth_user->exists() || (!$systemProject->project_auth_required)) && $project->project_get_type() == 2 && $activity->user_type == 'pr') ? 'tooltip-hover':''?>">
        <? if ((!$this->auth_user->exists()) && $systemProject->project_auth_required): ?>
          <? if ($systemProject->type_name('designtourney')): ?>
            Private <?= $categories[$systemProject->project_subcategory_id] ?> Design Contest
          <? else: ?>
            Private Project
          <? endif ?>
        <? else: ?>
          <a href="<?=$url?>"><?= (($project->project_get_type() == 2 and $activity->user_type == 'pr')?'Winner - ':'').$project->project_get_name() ?></a>
        <? endif ?>
      </div>
      <? if($project->project_get_type() == 2 and $activity->user_type == 'pr'): ?>
        <?= form_hidden('img_link', $link) ?>
      <? endif ?>
      <div class="span-15">
        <div class = "left">
          <?= $project->typeFull() == 'Freelance Job' ? 'Design Project' : $project->typeFull() ?>
        </div>
        <div class = "left divider"></div>
        <div class = "left" itemprop="dtstart"><?= dateShort($activity->date)?></div>
        <div class = "left divider"></div>
        <div class = "left" itemprop="offers" itemscope="itemscope" itemtype="http://schema.org/Offer" itemprop="price"><?= $project->budget() ?></div>
        <? if(!empty($rating->score)): ?>
          <div class = "left divider"></div>
          <div class = "left" itemscope="itemscope" itemtype="http://schema.org/AggregateRating" >
            <? $stars = 0 ?>
            <div class = "span-7 hidden star-ratings" >
              <? foreach ($rating->score as $cur): ?>
                <div itemprop="name" class="span-3 last"><?= _htmltransform($cur->name) ?></div>
                <div class="span-3 align-right"><?= starRating(round($cur->value)) ?></div>
                <? $stars += $cur->value ?>
                <meta itemprop="ratingValue" content="<?= round($cur->value) ?>" />
                <meta itemprop="bestRating" content="5" />
                <meta itemprop="reviewCount" content="<?= round($cur->rating_count) ?>" />
              <? endforeach ?>
            </div>
            <div class = "detail-star-rating"><?= starRating($stars/5)?></div>
          </div>
        <? endif ?>
      </div>
    </div>
    <div class="instance-details span-13">
      <?
        if($activity->user_type == 'pr')
          echo '<strong>Employer:</strong> '. $project->owner()->user_name;
        else
          if($project->project_get_type() == 2 and $activity->status == 4)
            echo '<strong>Winner:</strong> '. $rating->user_name;
          else if($project->project_get_type() == 3 or $project->project_get_type() == 101)
              echo '<strong>Freelancer:</strong> '. $rating->user_name;
      ?>
      <? if(!empty($rating->score)): ?>
        <div id="feedback-comment">
          <?= ($rating->comment) ? _htmltransform($rating->comment): "No comment has been given" ?>
        </div>
      <? else: ?>
      <div id="feedback-comment">
        Not rated yet
      </div>
      <? endif ?>
    </div>
  </div>
  <? $counter++ ?>
<? endforeach ?>

<div class="span-15 align-right last">
  <div class="pagination right"><?= $this->pagination->create_links() ?></div>
</div>
