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
    echo ($user->id == $this->auth_user->id)?'You have ':$user->_html->user_name. ' has ';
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

    if($user->id == $this->auth_user->id)
      echo '<br /><br />To earn employer feedback, use the "Earn Money" menu to apply to jobs and enter contests.';
  ?>
  </div>
<? endif ?>

<? foreach( $activities as $activity ): ?>
  <?
    $budget = '';
    $project = systemproject::factory($activity->project_type, $activity->project_id);
    $ratings = $project->feedback($activity->user_id, $activity->project_id);
    $rating = $ratings[0];
    switch($project->project_get_type())
    {
      case 3: // jobs
        $url = "/freelance/jobs/view/".$activity->project_id;
        break;
      case 101: // assignments
        $url = "/freelance/jobs/view/".$project->job()->id;
        break;
      case 2: // design contests
        $url = "/designtourney/project/".url_title($project->project_get_name())."/entries/".$project->id;
      break;
      case 4: // idea contest
        $url = "/idea-contests/project/".url_title($project->project_get_name())."/entries/".$project->id;
      break;
    }

    // have to get the entry id for design contests
    if($project->project_get_type() == 2 and $activity->user_type == 'pr')
    {
      $entry = $entryObj->read($activity->object_id);
      $bucket = $entry->project()->thumbsBucket();
      $container = $this->config->item('container_bucket');
      $link = get_link($container, $bucket.'/'.$entry->name());
    }
  ?>
  <hr class="span-14 activity-separator"/>
  <div class="activity-instance span-13 append-bottom <?= $project->getTypeIcon() ?>">
    <div itemscope="itemscope" itemtype="http://schema.org/Event" class="instance-info span-13">
      <div itemprop="name" class="instance-title span-13 <?=($project->project_get_type() == 2 and $activity->user_type == 'pr')?'tooltip-hover':''?>"><a href="<?=$url?>"><?= (($project->project_get_type() == 2 and $activity->user_type == 'pr')?'Winner - ':'').$project->project_get_name() ?></a></div>
      <? if($project->project_get_type() == 2 and $activity->user_type == 'pr'): ?>
        <?= form_hidden('img_link', $link) ?>
      <? endif ?>
      <div class="span-15">
        <div class = "left">
          <?= $project->name()?>
        </div>
        <div class = "left divider"></div>
        <div class = "left" itemprop="dtstart"><?= dateShort($activity->date)?></div>
        <div class = "left divider"></div>
        <div class = "left" itemprop="offers" itemscope="itemscope" itemtype="http://schema.org/Offer" itemprop="price"><?= $project->budget() ?></div>
        <? if(isset($rating) && !empty($rating->score)): ?>
          <div class = "left divider"></div>
          <div class = "left" itemscope="itemscope" itemtype="http://schema.org/AggregateRating" >
            <div class = "span-7 hidden" id = "star-ratings">
               <? $star = 0 ?>
               <? foreach ($rating->score as $cur): ?>
                 <? $star += $cur->value ?>
                 <div class = "span-3"><?=$cur->name?></div>
                 <div class = "span-3"><?=starRating($cur->value)?></div>
               <? endforeach ?>
             </div>
             <span id = "detail-star-rating"><?= starRating($star/5)?><img src="/application/images/icon/help.png" alt="Details"/></span>
             <div class = "span-7 hidden" id = "star-ratings">
               <? $star = 0 ?>
               <? foreach ($rating->score as $cur): ?>
                 <? $star += $cur->value ?>
                 <div class = "span-3"><?=$cur->name?></div>
                 <div class = "span-3"><?=starRating($cur->value)?></div>
               <? endforeach ?>
             </div>
          </div>
        <? endif ?>
      </div>
    </div>
    <div class="instance-details span-13">
      <? if(isset($rating)): ?>
        <?
          if($activity->user_type == 'pr')
            echo '<strong>Employer:</strong> '. $project->owner()->user_name;
          else
            if($project->project_get_type() == 2 and $activity->status == 4)
              echo '<strong>Winner:</strong> '. $rating->user_name;
            else if($project->project_get_type() == 3 or $project->project_get_type() == 101)
                echo '<strong>Contractor:</strong> '. $rating->user_name;
        ?>
        <? if(!empty($rating->score)): ?>
          <div id="feedback-comment">
            <?= (_htmltransform($rating->comment)) ? _htmltransform($rating->comment): "No comment has been given" ?>
          </div>
        <? else: ?>
        <div id="feedback-comment">
          Not rated yet
        </div>
        <? endif ?>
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
  <div class="pagination right"><?= $links ?></div>
</div>