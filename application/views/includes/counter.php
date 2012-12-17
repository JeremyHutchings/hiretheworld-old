<div class="counter">
  <input type="hidden" value="<?= var_export($counter) ?>" name="counter" />
  <? $counter = str_split($counter) ?>
  <div class="numbers">
    <? foreach ($counter as $index => $value): ?>
      <div class="counter-number"><?=$value ?></div>
    <? endforeach ?>
  </div>
</div>