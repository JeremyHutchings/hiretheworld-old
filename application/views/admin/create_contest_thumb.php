<div class="span-24">
  <div class="span-24" id="picture-container">
    <img src="<?= $entry->file()->link() ?>" class="prepend-top append-bottom" />
  </div>
</div>
<? if(is_numeric($entry->id)): ?>
  <? $res = $this->db->query('SELECT * FROM mkt_metadata_contest_thumbs WHERE entry_id='.$entry->id) ?>
  <? if($res->num_rows() == 0): ?>
    <div id="x1" class="hidden">0</div>
    <div id="y1" class="hidden">0</div>
    <div id="x2" class="hidden">0</div>
    <div id="y2" class="hidden">0</div>
  <? else: ?>
  <? $row = $res->row() ?>
    <div id="x1" class="hidden"><?= $row->x1 ?></div>
    <div id="y1" class="hidden"><?= $row->y1 ?></div>
    <div id="x2" class="hidden"><?= $row->x2 ?></div>
    <div id="y2" class="hidden"><?= $row->y2 ?></div>
  <? endif ?>
  <?= form_open('admin/create_contest_thumb') ?>
  <?= form_hidden('entry_id',$entry->id) ?>
  <?= form_hidden('point1', '') ?>
  <?= form_hidden('point2', '') ?>
  <?= form_submit('Create', 'Create') ?>
  <?= form_close() ?>
<? endif ?>
