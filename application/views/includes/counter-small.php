<div class="counter-small">
  <input type="hidden" value="<?=$counter ?>" name="counter" />
  <? $counter = str_split($counter) ?>
  <? foreach ($counter as $index => $value): ?>
    <div class="counter-number counter-number-<?=$value ?>"></div>
  <? endforeach ?>
</div>