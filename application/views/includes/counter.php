<? $counter = str_split($counter) ?>
<div class="counter">
  <input type="hidden" value="<?=$counter ?>" name="counter" /> 
  <div class="numbers">
    <? foreach ($counter as $index => $value): ?>
      <div class="counter-number"><?=$value ?></div>
    <? endforeach ?>
  </div>
</div>