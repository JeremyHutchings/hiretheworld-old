<link rel="stylesheet" type="text/css" href="<?= site_url('application/css/designtourney/stats.css') ?>" media="all" />
<div id="design-stats">
  <h5>Project Statistics</h5>
  <h6>Scores (<?=$total_rated?> total)</h6>
  <? if( $total_rated == 0 ) $total_rated = 1; ?>
  <div class="stats-score-container span-10">
    <span class="star-container">5</span><span class="star-container"><img src="<?= site_url('application/images/projects/1stars-small.png') ?>" /></span>
    <span class="bar-container" style="width: <?= floor($rated_5/$total_rated*350) ?>px"></span> <?=$rated_5?>
  </div>
  <div class="stats-score-container span-10">
    <span class="star-container">4</span><span class="star-container"><img src="<?= site_url('application/images/projects/1stars-small.png') ?>" /></span>
    <span class="bar-container" style="border:1px solid black;width: <?= floor($rated_4/$total_rated*350) ?>px"></span> <?=$rated_4?>
  </div>
  <div class="stats-score-container span-10">
    <span class="star-container">3</span><span class="star-container"><img src="<?= site_url('application/images/projects/1stars-small.png') ?>" /></span>
    <span class="bar-container" style="width: <?= floor($rated_3/$total_rated*350) ?>px"></span> <?=$rated_3?>
  </div>
  <div class="stats-score-container span-10">
    <span class="star-container">2</span><span class="star-container"><img src="<?= site_url('application/images/projects/1stars-small.png') ?>" /></span>
    <span class="bar-container" style="width: <?= floor($rated_2/$total_rated*350) ?>px"></span> <?=$rated_2?>
  </div>
  <div class="stats-score-container span-10">
    <span class="star-container">1</span><span class="star-container"><img src="<?= site_url('application/images/projects/1stars-small.png') ?>" /></span>
    <span class="bar-container" style="width: <?= floor($rated_1/$total_rated*350) ?>px"></span> <?=$rated_1?>
  </div>
  <div class = "span-10">
    Not Interested: <?=$not_interested_count?>
    <h6>Comments</h6>
    <? createGraph($project_comments, $average_comments); ?>
    <h6>Entries</h6>
    <? createGraph($project_entries, $average_entries); ?>
    <h6>Designers</h6>
    <? createGraph($project_designers, $average_designers); ?>
    <h6>Award Amount</h6>
    <? createGraph($project_awards, $average_awards, true); ?>
  </div>
  <?
  function createGraph($this_project, $average_project, $dollar_sign = false)
  {
  ?>
    <div class="stats-amount-container">
      <span class="bar-container" style="width: <?= floor($this_project/($this_project+$average_project)*266) ?>px"></span><span class="project-container">This Project</span>
      <span class="quantity-container"><?= ($dollar_sign)?'$'.$this_project:$this_project ?></span>
    </div>
    <div class="stats-amount-container">
      <span class="bar-container" style="width: <?= floor($average_project/($this_project+$average_project)*266) ?>px"></span><span class="project-container">Average</span>
      <span class="quantity-container"><?= ($dollar_sign)?'$'.$average_project:$average_project ?></span>
    </div>
  <?
  }
  ?>
</div>
