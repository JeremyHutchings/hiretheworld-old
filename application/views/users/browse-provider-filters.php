<? foreach (fr_user::$_FILTERS as $filter): $type = $filter['type']  ?>
  <? if ($filter['name'] != 'rate'): ?>
  <div class="portalContent span-6 append-bottom">
    <div class="span-6 last header-lg"><strong><?= $filter['label'] ?></strong></div>
    <div class="span-6 last header-sm">
      <? 
        if( isset($filter_parameters[$filter['name']]) )
          $checked = '';
        else
          $checked = 'checked="checked"';
        if( isset($filter['parent']) )
        {
          $parent = 'parent="'.$filter['parent'].'"';
          if( isset($filter_parameters[$filter['parent']]) )
            $params = $filter_parameters[$filter['parent']];
        }
        else
        {
          $parent = '';
          $params = NULL;
        }
      ?> 
  
      <input type="<?= $type ?>" name="<?= $filter['name'] ?>_all" id="<?= $filter['name'] ?>_all" class="filterAll" multiple="<?= $filter['multiple'] ?>" <?= $checked ?> value="all_<?= $filter['name'] ?>" <?= $parent ?> /><label for="<?= $filter['name'] ?>_all"><?= $filter['all'] ?></label>
    </div>
  
    <? foreach (fr_user::filterOptions($filter,$params) as $option): ?>
      <? 
        if( isset( $filter_parameters[$filter['name']] ) and in_array($option['id'],$filter_parameters[$filter['name']]) )
          $checked = 'checked="checked"';
        else
          $checked = '';
      ?>
    <div class="span-6 last header-sm">
      <input type="<?= $type ?>" name="<?= $filter['name'] ?>[<?= $option['id'] ?>]" id="<?= $filter['name'] ?>[<?= $option['id'] ?>]"  allow_multiple="<?= $filter['multiple'] ?>" value="<?= $option['id'] ?>" <?= $checked ?> /><label for="<?= $filter['name'] ?>[<?= $option['id'] ?>]" style="font-weight:normal"><?= $option['name'] ?></label>
    </div>
    <? endforeach ?>
  </div>
  <? endif ?>
<? endforeach ?>
