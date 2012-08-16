<div id="map" class="span-24 center">
  <h2 class="top">Freelancers in <strong class="orange"><? include('mkt/static/includes/credibility_numbers/countries.txt') ?></strong> Countries</h2>
  <!-- numbers -->
  <? $counter = intval(str_replace(',', '', fgets(fopen('./mkt/static/includes/credibility_numbers/entries.txt', "r")))) ?>
  <? include('application/views/includes/counter-large.php') ?>
  <br/>
  <h2>Graphic Designs Completed</h2>
</div>