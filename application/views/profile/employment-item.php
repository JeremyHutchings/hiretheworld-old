<div class="span-16 append-bottom" id = "body">
  <?= form_hidden('field_id', $employment->id) ?>
  <h4 class="span-10" id = "position"><?= $employment->_html->position ?></h4>
  <div class="span-6 align-right last">
    <?= dateShort($employment->start_date) ?>
    &nbsp;-&nbsp;
    <?= ($employment->end_date)?dateShort($employment->end_date):'Present' ?>
    <? if($edit): ?>
    <a href = "#" class = "icon icon-profile-edit">Edit</a>
    <? endif ?>
  </div>
  <h5 class="span-16 last" id = "company"><?= $employment->_html->company ?></h5>
  <div class="span-16 last prepend-top1"><?= nl2br($employment->_html->description) ?></div>
</div>
<? if( $edit ): ?>
<div class = "span-16 highlight hidden" id = "body-edit">
</div>
<? endif ?>