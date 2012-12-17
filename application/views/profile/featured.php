<? if ($owns): ?>
  <div class="portfolio-action-btns">
    <a href="#" class="btn btn-large btn-primary"><i class="icon-move"></i> Reorder Sets</a>
  </div>
<? endif ?>

<div id="featured-boxes-container" class="clearfix">
  <? foreach($featured as $set): ?>
    <? $thing['set'] = $set; ?>
    <? $this->load->view('portfolio/set-meat', $thing) ?>
  <? endforeach ?>
</div>
