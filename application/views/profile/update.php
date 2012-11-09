<?
  // initialize categories for private contests
  $ci = &get_instance();
  $ci->load->model_only('ProjectType');

  $categories = prepare_for_dropdown(ProjectType::contestTypes(), 'name', 'id');
  $counter = 1;
?>

<? if ( $filteredActivities == 0): ?>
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

    if($user->id == $this->auth_user->id) {
      echo 'To earn employer feedback, use the "Earn Money" menu to apply to projects and enter contests.';
    }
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
    if(
      ($this->auth_user->exists() || (!$systemProject->project_auth_required))
      && $project->project_get_type() == 2
      && $activity->user_type == 'pr'
    )
    {
      $entry = $entryObj->read($activity->object_id);
      $link = $entry->thumbFile();
    } else {
      $entry = NULL;
      $link = NULL;
    }
  ?>
  <div class="media" itemscope="itemscope" itemtype="http://schema.org/Event">
    <a class="pull-left" href="#">
      <?
        if ($entry) {
          // yes
          echo '<img class="media-object" width="176px" src="'.$link.'">';
        } else {
          // no
          echo '<img class="media-object" src="http://placehold.it/176x176/&text=Private">';
        }
      ?>
    </a>
    <div class="media-body">
      <h4 itemprop="name" class="media-heading">
      <? if ((!$this->auth_user->exists()) && $systemProject->project_auth_required): ?>
        <? if ($systemProject->type_name('designtourney')): ?>
          Private <?= $categories[$systemProject->project_subcategory_id] ?> Design Contest
        <? else: ?>
          Private Project
        <? endif ?>
      <? else: ?>
        <a href="<?=$url?>"><?= (($project->project_get_type() == 2 and $activity->user_type == 'pr')?'Winner - ':'').$project->project_get_name() ?></a>
      <? endif ?>
      </h4>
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
      Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
      tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
      quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
      consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
      cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
      proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
    </div>
  </div>
  <? $counter++ ?>
<? endforeach ?>

<div class="span-15 align-right last">
  <div class="pagination right"><?= $this->pagination->create_links() ?></div>
</div>
