<div class="counter-small">
  <? $designs = intval(str_replace(',', '', fgets(fopen('./mkt/static/includes/credibility_numbers/entries.txt', "r")))) ?>
  <input type="hidden" value="<?=$designs ?>" name="design-counter" />
  <? $designs = str_split($designs) ?>
  <? foreach ($designs as $index => $value): ?>
    <div class="counter-number counter-number-<?=$value ?>"></div>
  <? endforeach ?>
</div>