<? if($section == 'about'): ?>
<?= form_hidden('section_name', 'about') ?>
<div class = "span-15" id = "body">
  <?= nl2br($user->_html->about) ?>
</div>
<div class = "span-15 highlight hidden" id = "body-edit">
</div>

<? elseif($section == 'skills'): ?>
<div class = "skills-container" id = "body">
  <?= form_hidden('field_id', $id) ?>
  <div class = "span-4"><?= $skill ?></div>
  <div class="span-3 align-right"><?= starRating(round($level)) ?></div>
</div>
<div class = "span-15 highlight hidden" id = "body-edit">
</div>


<? elseif($section == 'employment'): ?>
<div class="span-15" id = "body">
  <?= form_hidden('field_id', $employment->id) ?>
  <div class="span-9" id = "position"><strong><?= $employment->_html->position ?></strong></div>
  <div class="span-6 align-right last">
    <?= dateShort($employment->start_date) ?>
    &nbsp;-&nbsp;
    <?= (!isNull($employment->end_date))?dateShort($employment->end_date):'Present' ?>
    <a href = "#" class = "icon icon-profile-edit">Edit</a>
  </div>
  <div class="span-15 last" id = "position"><?= $employment->_html->company ?></div>
  <div class="span-14 last prepend-top1"><?= nl2br($employment->_html->description) ?></div>
</div>
<div class = "span-15 highlight hidden" id = "body-edit">
</div>
<? elseif($section == 'education'): ?>
<div class="span-15" id = "body">
  <?= form_hidden('field_id', $education->id) ?>
  <div class="span-9" id = "position"><strong><?= $education->_html->school ?></strong></div>
  <div class="span-6 align-right last">
      <?= dateShort($education->start_date) ?>
      &nbsp;-&nbsp;
      <?= (!isNull($education->end_date))?dateShort($education->end_date):'Present' ?>
      <a href = "#" class = "icon icon-profile-edit">Edit</a>
  </div>
  <div class="span-15 last" id = "position"><?= $education->_html->area_of_study ?>,&nbsp;<?= $education->_html->degree ?></div>
  <div class="span-14 last prepend-top1"><?= nl2br($education->_html->description) ?></div>
</div>
<div class = "span-15 highlight hidden" id = "body-edit">
</div>
<? endif ?>