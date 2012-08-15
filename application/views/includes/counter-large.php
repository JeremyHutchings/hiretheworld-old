<div class="counter-large">
  <input type="hidden" value="<?=$count ?>" name="counter" />
  <? $count = str_split($count) ?>
  <? foreach ($count as $index => $value): ?>
    <div class="counter-number counter-number-<?=$value ?>"></div>
  <? endforeach ?>
</div>