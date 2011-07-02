<? foreach( $type['credentials'] as $field ): ?>
<div class="span-24 last append-bottom">
  <div class="span-9 align-right header-lg">
  <?= form_label($field['label'],$field['field']) ?>
  </div>
  <div class="span-14 last">
  <? if (array_key_exists('validation', $field)) $extra = $field['validation']; else $extra = ""; ?>
  <?= form_input($field['field'],'','class="required '.$extra.'"') ?>
  </div>
</div>
<? endforeach; ?>
