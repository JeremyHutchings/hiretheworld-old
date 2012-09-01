<div class="span12 design-counter">
  <h2 class="top">Freelancers in <strong><? include('mkt/static/includes/credibility_numbers/countries.txt') ?> Countries</strong></h2>
  <!-- numbers -->
  <? $counter = intval(str_replace(',', '', fgets(fopen('./mkt/static/includes/credibility_numbers/entries.txt', "r")))) ?>
  <div class="row">
    <div class="span12">
      <? include('application/views/includes/counter.php') ?>
    </div>
  </div>
  <div class="row">
    <h2>Graphic Designs Completed</h2>
  </div>
</div>