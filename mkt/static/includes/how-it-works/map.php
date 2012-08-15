<div id="map" class="span-24 center">
  <h2 class="top">Freelancers in <strong class="orange"><? include('mkt/static/includes/credibility_numbers/countries.txt') ?></strong> Countries</h2>
  <!-- numbers -->
  <div class="counter">
    <? $designs = str_split(intval(str_replace(',', '', fgets(fopen('./mkt/static/includes/credibility_numbers/entries.txt', "r"))))) ?>
    <? foreach ($designs as $index => $value): ?>
      <div class="counter-number counter-number-<?=$value ?>"></div>
    <? endforeach ?>
  </div>
  <br/>
  <h2>Graphic Designs Completed</h2>
</div>