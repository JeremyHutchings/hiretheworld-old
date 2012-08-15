<div id="design-counter" class="span-7 last center prepend-top">
  <a href="<?=site_url('how-it-works/contests-employers')?>">
    <? $counter = intval(str_replace(',', '', fgets(fopen('./mkt/static/includes/credibility_numbers/entries.txt', "r")))) ?>
    <? include('application/views/includes/counter-small.php') ?>
    <h3>Designs Completed</h3>
  </a>
</div>