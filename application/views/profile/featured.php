
<div id="featured-boxes-container" class="clearfix<?= ($owns)?' active':'' ?>">
  <? foreach($featured as $set): ?>
    <? $thing['set'] = $set; ?>
    <? $this->load->view('portfolio/set-meat', $thing) ?>
  <? endforeach ?>
</div>
<span class="tooltip-content hide">Click and drag to reorder your featured sets!</span>
