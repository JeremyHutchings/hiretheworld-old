<? foreach( $type['credentials'] as $field ): ?>
<div class="span-19 append-bottom">
  <div class="span-9 align-right header-lg">
  <?= form_label($field['label'],$field['field']) ?>
  </div>
  <div class="span-10 last">
  <? if (array_key_exists('validation', $field)) $extra = $field['validation']; else $extra = ""; ?>
  <?
    $attr = '';
    if ( array_key_exists('attributes', $field) )
    {
      foreach( $field['attributes'] as $label=>$value )
      {
        $attr .= $label.'= "'.$value.'" ';
      }
    }
  ?>

  <? if( array_key_exists('field_type', $field) and $field['field_type'] == 'dropdown' ): ?>
    <?= form_dropdown_with_separator($field['field'], $countries, false,'class="required '.$extra.'" '.$attr) ?>
  <? else: ?>
    <?= form_input($field['field'],'','class="required '.$extra.'" '.$attr) ?>
  <? endif ?>
  </div>
</div>
<? endforeach; ?>
