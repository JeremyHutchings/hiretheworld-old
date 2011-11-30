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
    echo $user->_html->user_name;
    switch($filter_type)
    {
      case 'all':
        echo ' has not done any jobs or entered any contests.'; break;
      case 'c':
        echo ' has not entered any contests.'; break;
      case 'd':
        echo ' has not entered any design contests.'; break;
      case 'i':
        echo ' has not entered any idea contests.'; break;
      case 'cc':
        echo ' has no closed contests entries.'; break;
      case 'j':
        echo ' has not done any jobs.'; break;
      case 'cj':
        echo ' has no closed job assignments.'; break;
  }
  ?>
  </div>
<? endif ?>

<? foreach( $activities as $activity ): ?>
  <? $budget = ''; ?>
  <? 
    $project = systemproject::factory($activity->project_type, $activity->project_id);
    // project->id = $activity->project_id
    $ratings = $project->feedback($activity->user_id, $activity->project_id);
    //var_dump($this->db->last_query());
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
  ?>
  <hr class="span-14 activity-separator"/>
  <div class="activity-instance span-13 append-bottom <?= $project->getTypeIcon() ?>" ctivity-type="">
    
    <div itemscope="itemscope" itemtype="http://schema.org/Event" class="instance-info span-6">
      <div itemprop="name" class="instance-title"><a href="<?=$url?>"><?= $project->project_get_name() ?></a></div>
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