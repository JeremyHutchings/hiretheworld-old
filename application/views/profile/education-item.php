<div class="span-16 append-bottom" id = "body">
  <?= form_hidden('field_id', $education->id) ?>
  <h4 class="span-10" id = "school"><?= $education->_html->school ?></h4>
  <div class="span-6 align-right last">
      <?= dateShort($education->start_date) ?>
      &nbsp;-&nbsp;
      <?= ($education->end_date)?dateShort($education->end_date):'Present' ?>
      <? if($edit): ?>
      <a href = "#" class = "icon icon-profile-edit">Edit</a>
      <? endif ?>
  </div>
  <h5 class="span-16 last" id = "area-of-study"><?= $education->_html->area_of_study ?>,&nbsp;<?= $education->_html->degree ?></h5>
  <div class="span-16 last prepend-top1"><?= nl2br($education->_html->description) ?></div>
</div>
<? if( $edit ): ?>
<div class = "span-16 highlight hidden" id = "body-edit"></div>
<? endif ?>