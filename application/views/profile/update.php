<div class="span-15 append-bottom">
  <div class="left append-small prepend-top1">Show</div>
  <?= form_dropdown('entry_filter',array("all"=>"All","c"=>"All Contests","d"=>"Design Contests","i"=>"Idea Contests", "cc"=>"Closed Contests", "j"=>"All Jobs", "cj"=>"Closed Jobs"), null, 'class = "span-4"') ?>
  <div class="left append-small prepend-top1">By</div>
  <?= form_dropdown('entry_sorter',array("desc"=>"Newest First","asc"=>"Oldest First"), null, 'class = "span-4 last"') ?>
  <div class="prepend-third prepend-top1 span-5 align-right last">
    <div class="pagination right"><?= $links ?></div>
  </div>
</div>
<? $counter = 1; ?>

<? if ( $filteredActivities == 0): ?>
  <hr class="span-14 activity-separator"/>
  <div class="no-activity-message">
  <? 
    echo $user->_html->user_name . ' has ';
    switch($filter_type)
    {
      case 'all':
        echo 'not done any jobs or entered any contests.'; break;
      case 'c':
        echo 'not entered any contests.'; break;
      case 'd':
        echo 'not entered any design contests.'; break;
      case 'i':
        echo 'not entered any idea contests.'; break;
      case 'cc':
        echo 'no closed contests entries.'; break;
      case 'j':
        echo 'not done any jobs.'; break;
      case 'cj':
        echo 'no closed job assignments.'; break;
  }
  ?>
  </div>
<? endif ?>

<?
  $project_id = 0;
  $project_type = 0;
?>

<? foreach( $activities as $activity ): ?>
  <? 
    if($project_type == 2 and $project_id == $activity->project_id) continue;
    $budget = ''; 
    $project_id = $activity->project_id;
    $project_type = $activity->project_type;
    $project = systemproject::factory($activity->project_type, $activity->project_id);
    $ratings = $project->feedback($activity->user_id, $activity->project_id);
    switch($project->project_get_type())
    {
      case 3: // jobs
        $url = "/freelance/jobs/view/".$project->id;
        break;
      case 101: // assignments
        $url = "/freelance/assignments/view/".$project->id;
      break;
      case 2: // design contests 
        $url = "/designtourney/project/".url_title($project->project_get_name())."/entries/".$project->id;
      break;
      case 4: // idea contest
        $url = "/idea-contests/project/".url_title($project->project_get_name())."/entries/".$project->id;
      break;
    }

    // have to get the entry id for design contests 
    if($activity->project_type == 2)
    {
      $prize = 0;
      $entry;
      foreach($project->winners() as $winner)
      {
        $winner = $projectwinnerObj->read($winner->id);
        if($this->user->id == $winner->entry()->designer_id)
        {
          if($prize < $project->prize($winner->prize_rank)->amount)
          {
            $prize = $project->prize($winner->prize_rank);
            $entry = $winner->entry();
          }
        }
      }
      $bucket = $project->thumbsBucket();
      $container = $this->config->item('container_bucket');
      $link = get_link($container, $bucket.'/'.$entry->name());
    }
  ?>
  <hr class="span-14 activity-separator"/>
  <div class="activity-instance span-13 append-bottom <?= $project->getTypeIcon() ?>">
    <div itemscope="itemscope" itemtype="http://schema.org/Event" class="instance-info span-6">
      <?= form_hidden('img_link', $link) ?>
      <div itemprop="name" class="instance-title <?=($project->project_get_type() == 2)?'tooltip-hover':''?>"><a href="<?=$url?>"><?= $project->project_get_name() ?></a></div>
      <? if($project->project_get_type() == 2): ?>
        <div class="tooltip">
          <div id = "image"></div>
          <div class="text-left font-white word-wrap">
            The winning entry of Design Contest <?=$project->project_get_name() ?>
          </div>
        </div>
      <? endif ?>
      <div class="span-6 append-bottom">
      <?= $project->name()?></div>
      <div class="instance-type span-6 last"><strong>Type: </strong><?= $project->type() ?></div>
      <div itemprop="offers" itemscope="itemscope" itemtype="http://schema.org/Offer" class="instance-budget span-7 last"><strong>Budget: </strong><span itemprop="price"><?= $project->budget() ?></span></div>
    </div>
    <div class="instance-details span-6">
    <? if(!empty($ratings)): ?>
      <? foreach ($ratings as $rating): ?>
        <? if(!empty($rating->score)): ?>
          <? foreach ($rating->score as $cur): ?>
            <div itemscope="itemscope" itemtype="http://schema.org/AggregateRating" class="span-7 last">
              <div itemprop="name" class="span-3 last"><?= _htmltransform($cur->name) ?></div>
              <div class="span-3 align-right"><?= starRating(round($cur->value)) ?></div>
            </div>
          <? endforeach ?>
          <div class="span-7 prepend-top append-small"><?= (_htmltransform($rating->comment)) ? _htmltransform($rating->comment): "No comment has been given" ?></div>
        <? else: ?>
          <div itemscope="itemscope" itemtype="http://schema.org/AggregateRating" class="span-7 last">
            <div itemprop="name" class="span-3 last">Not rated yet</div>
            <div class="span-3 align-right"><?= starRating(0) ?></div>
          </div>
        <? endif ?>
      <? endforeach ?>
    <? else: ?>
      <div itemscope="itemscope" itemtype="http://schema.org/AggregateRating" class="span-7 last">
        <div itemprop="name" class="span-3 last">Not rated yet</div>
        <div class="span-3 align-right"><?= starRating(0) ?></div>
      </div>
    <? endif ?>
    </div>
  </div>
  <? $counter++ ?>
<? endforeach ?>

<div class="span-15 align-right last">
  <div class="pagination right"><?= $links ?></div>
</div>