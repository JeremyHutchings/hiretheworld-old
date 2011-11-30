<? if($section == 'employment'): ?>
<?= form_hidden('field_id', $employment->id) ?>
<div class="span-9" id = "position"><strong><?= $employment->_html->position ?></strong></div>
<div class="span-6 align-right last">
  <?= dateShort($employment->start_date) ?>
  &nbsp;-&nbsp;
  <?= ($employment->end_date)?dateShort($employment->end_date):'Present' ?>
  <? if($edit): ?>
  <a href = "#" class = "icon icon-pencil">Edit</a>
  <? endif ?>
</div>
<div class="span-15 last" id = "position"><?= $employment->_html->company ?></div>
<div class="span-14 last prepend-top1"><?= nl2br($employment->_html->description) ?></div>

<? elseif($section == 'education'): ?>
<?= form_hidden('field_id', $education->id) ?>
<div class="span-9" id = "position"><strong><?= $education->_html->school ?></strong></div>
<div class="span-6 align-right last">
    <?= dateShort($education->start_date) ?>
    &nbsp;-&nbsp;
    <?= ($education->end_date)?dateShort($education->end_date):'Present' ?>
    <? if($edit): ?>
    <a href = "#" class = "icon icon-pencil">Edit</a>
    <? endif ?>
</div>
<div class="span-15 last" id = "position"><?= $education->_html->area_of_study ?>,&nbsp;<?= $education->_html->degree ?></div>
<div class="span-14 last prepend-top1"><?= nl2br($education->_html->description) ?></div>
<? endif ?>