<? // Setting up auto fill
  $credential1 = null;
  $credential2 = null;
  $credential3 = null;
  $credential4 = null;
  $credential5 = null;
  $credential6 = null;

  // Paypal, Payoneer and Email money transfer
  if( $type['type'] == 1 || $type['type'] == 2 || $type['type'] == 5)
    $credential1 = $this->auth_user->email_address;
  // Western Union
  elseif( $type['type'] == 3 )
  {
    $credential1 = ucfirst($this->auth_user->first_name).' '.ucfirst($this->auth_user->last_name);
    $credential2 = $this->auth_user->address()->country()->id;
  }
  // Mailed Cheque
  elseif( $type['type'] == 4 )
  {
    $credential1 = ucfirst($this->auth_user->first_name).' '.ucfirst($this->auth_user->last_name);
    $credential2 = $this->auth_user->address()->street;
    $credential3 = $this->auth_user->address()->city;
    $credential4 = $this->auth_user->address()->state;
    $credential5 = $this->auth_user->address()->zip_code;
  }
?>
<? foreach( $type['credentials'] as $field ): ?>
<div class="span-19 append-bottom">
  <div class="span-7 align-right header-lg">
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
    <? if( $field['options'] == 'countries' ): ?>
      <?= form_dropdown_with_separator($field['field'], $countries, $$field['field'],'class="required '.$extra.'" '.$attr) ?>
    <? else: ?>
      <?= form_dropdown_with_separator($field['field'], $provinces, $$field['field'],'class="required '.$extra.'" '.$attr) ?>
    <? endif ?>
  <? else: ?>
    <?= form_input($field['field'],$$field['field'],'class="required '.$extra.'" '.$attr) ?>
  <? endif ?>
  </div>
</div>
<? endforeach; ?>
