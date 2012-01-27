<? header("Content-Type: text/plain"); ?>
<? if($section == 'about'): ?>
<? if(!empty($user->about)): ?>
  <div class = "span-15" id = "body">
    <a href="#" class = "icon icon-profile-edit right" id = "edit-info">Edit</a>
    <?= nl2br($user->_html->about) ?>
  </div>
  <? if($bodyedit): ?><div class="left highlight hidden" id="body-edit"></div><? endif ?>
<? endif ?>
<? elseif($section == 'skills'): ?>
<div id="skills-table-row">
  <div id="skills-holder">
    <div class = "skills-container"  id = "body">
      <?= form_hidden('field_id', $id) ?>
      <h5 class = "span-4 last"><?= $skill ?></h5>
      <div class="left"><?= skillRating(round($level)) ?></div>
    </div>
    <div class = "span-15 highlight hidden" id = "body-edit"></div>
  </div>
</div>

<? elseif($section == 'employment'): ?>
<? if(!$firstEmployment): ?><div class="span-15 breaker">&nbsp</div> <? endif ?>
<div class="span-15" id = "body">
  <?= form_hidden('field_id', $employment->id) ?>
  <h4 class="span-9" id = "position"><?= $employment->_html->position ?></h4>
  <div class="span-6 align-right last">
    <?= dateShort($employment->start_date) ?>
    &nbsp;-&nbsp;
    <?= ($employment->end_date)?dateShort($employment->end_date):'Present' ?>
    <a href = "#" class = "icon icon-profile-edit">Edit</a>
  </div>
  <h5 class="span-15 last" id = "company"><?= $employment->_html->company ?></h5>
  <div class="span-15 last prepend-top1"><?= nl2br($employment->_html->description) ?></div>
</div>
<div class = "span-15 highlight hidden" id = "body-edit"></div>

<? elseif($section == 'education'): ?>
<? if(!$firstEducation): ?><div class="span-15 breaker">&nbsp</div> <? endif ?>
<div class="span-15" id = "body">
  <?= form_hidden('field_id', $education->id) ?>
  <h4 class="span-9" id = "school"><?= $education->_html->school ?></h4>
  <div class="span-6 align-right last">
      <?= dateShort($education->start_date) ?>
      &nbsp;-&nbsp;
      <?= ($education->end_date)?dateShort($education->end_date):'Present' ?>
      <a href = "#" class = "icon icon-profile-edit">Edit</a>
    </div>
  <h5 class="span-15 last" id = "area-of-study"><?= $education->_html->area_of_study ?>,&nbsp;<?= $education->_html->degree ?></h5>
  <div class="span-15 last prepend-top1"><?= nl2br($education->_html->description) ?></div></div>
<div class = "span-15 highlight hidden" id = "body-edit"></div>

<? elseif($section == 'hourly-rate'): ?>
<? $hourly_rate = number_format ($this->auth_user->hourly_rate, 2, '.', ''); ?>
<?= $hourly_rate == '0.00' ? '' : '<div  id="body">$'.$hourly_rate.' USD</div>' ?>
<? elseif($section == 'keywords'): ?>
<?= empty($keyword_description_html) ? '' : '<div itemprop="description"  class = "left" id = "body">'.$keyword_description_html.'</div>' ?>
<? elseif($section == 'portfolio'): ?>
  <?
    $thumbBucket = portfolio::$_FILE_THUMB_BUCKET;
    $container = $this->config->item('container_bucket');
  ?>
  <div class = "center align-center" id = "portfolio-box">
    <?= form_hidden('field_id', $portfolio->id) ?>
    <? $thumbnail = get_link($container, $thumbBucket.'/'.$portfolio->id.'.png');
    ?>
    <?= form_hidden('link', $portfolio->file()->exists()?$portfolio->file()->link():'') ?>
    <div class = "align-center portfolioFrame">
      <a href="#" class = "portfolio-detail">
        <img src = "<?=$thumbnail?>" />
      </a>
    </div>
    <a href = "#" class = "action small edit-portfolio">Edit</a>
    <a href = "#" class = "action small delete-portfolio">Delete</a>
  </div>
  <div class = "span-23 highlight hidden" id = "body-edit">
  </div>

<? elseif($section == 'featuredSkills'): ?>
  <? if(empty($featuredSkills)): ?>
    <a href = "#add-new-featured-skill" class = "add-info">+Highlight your top skills by featuring them in Skills section</a>
      <? else: ?>
        <? foreach($featuredSkills as $skill): ?>
          <div class="featured-skill" id = "body">
            <?= form_hidden('skill_id', $skill->id) ?>
            <a class = "action yellow narrow small append-bottom1"><?= $skill->name ?></a>
          </div>
        <div class = "span-15 highlight hidden" id = "body-edit"></div>
      <? endforeach ?>
    <? endif ?>
<? endif ?>