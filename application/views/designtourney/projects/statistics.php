<?
    $rated_5 = $this->project->numberOfEntries(5);
    $rated_4 = $this->project->numberOfEntries(4);
    $rated_3 = $this->project->numberOfEntries(3);
    $rated_2 = $this->project->numberOfEntries(2);
    $rated_1 = $this->project->numberOfEntries(1);
    $total_rated = $rated_5 + $rated_4 + $rated_3 + $rated_2 + $rated_1;
    $project_comments = $this->project->commentsCount();
    $average_comments = $this->project->averageComments();
    $project_entries = $this->project->numberOfEntries(null, array('dt_entries.deleted' => 0));
    $average_entries = $this->project->averageEntryCount();
?>
<div id="design-stats">
  <div class="row span">
    <div class="offset2">
      <h6>Scores (<?=$total_rated?> total)</h6>
    </div>
  </div>
  <? if( $total_rated == 0 ) $total_rated = 1; ?>
  <br />
  <div class="row span stats-score-container">
    <div class="offset2">
      <span class="star-container-text">5</span><span class="star-container"><img src="<?= site_url('application/images/projects/1stars-small.png') ?>" /></span>
      <span class="bar-container" style="width: <?= floor($rated_5/$total_rated*350) ?>px"></span> <?=$rated_5?>
    </div>
  </div>
  <br />
  <div class="row span stats-score-container">
    <div class="offset2">
      <span class="star-container-text">4</span><span class="star-container"><img src="<?= site_url('application/images/projects/1stars-small.png') ?>" /></span>
      <span class="bar-container" style="width: <?= floor($rated_4/$total_rated*350) ?>px"></span> <?=$rated_4?>
    </div>
  </div>
  <br />
  <div class="row span stats-score-container">
    <div class="offset2">
      <span class="star-container-text">3</span><span class="star-container"><img src="<?= site_url('application/images/projects/1stars-small.png') ?>" /></span>
      <span class="bar-container" style="width: <?= floor($rated_3/$total_rated*350) ?>px"></span> <?=$rated_3?>
    </div>
  </div>
  <br />
  <div class="row span stats-score-container">
    <div class="offset2">
      <span class="star-container-text">2</span><span class="star-container"><img src="<?= site_url('application/images/projects/1stars-small.png') ?>" /></span>
      <span class="bar-container" style="width: <?= floor($rated_2/$total_rated*350) ?>px"></span> <?=$rated_2?>
    </div>
  </div>
  <br />
  <div class="row span stats-score-container">
    <div class="offset2">
      <span class="star-container-text">1</span><span class="star-container"><img src="<?= site_url('application/images/projects/1stars-small.png') ?>" /></span>
      <span class="bar-container" style="width: <?= floor($rated_1/$total_rated*350) ?>px"></span> <?=$rated_1?>
    </div>
  </div>
  <div class="span8 offset2">
    <hr>
  </div>
  <div class = "row span">
    <div class="offset2">
      <h6>Comments</h6>
      <? createGraph($project_comments, $average_comments); ?>
    </div>
  </div>
  <div class="span8 offset2">
    <hr>
  </div>
  <div class="row span">
    <div class="offset2">
      <h6>Entries</h6>
      <? createGraph($project_entries, $average_entries); ?>
    </div>
  </div>
  <br />
  <?
  function createGraph($this_project, $average_project, $dollar_sign = false)
  {
  ?>
   <? $project_length = floor($this_project/($this_project+$average_project)*266) ?>
   <? $average_length = floor($average_project/($this_project+$average_project)*266) ?>
    <div class="stats-amount-container">
      <span class="bar-container" style="width:<?=$project_length?>px;">&nbsp;</span>
      <span class="project-container <? if($project_length >= 80) echo 'light' ?>">This Project</span>
      <span class="quantity-container <? if($project_length >= 397) echo 'light' ?>"><?= ($dollar_sign)?'$'.$this_project:$this_project ?></span>
    </div>
    <div class="stats-amount-container">
      <span class="bar-container" style="width:<?=$average_length?>px;">&nbsp;</span>
      <span class="project-container <? if($average_length >= 60) echo 'light'?>">Average</span>
      <span class="quantity-container <? if($average_length >= 397) echo 'light' ?>"><?= ($dollar_sign)?'$'.$average_project:$average_project ?></span>
    </div>
  <?
  }
  ?>
</div>
