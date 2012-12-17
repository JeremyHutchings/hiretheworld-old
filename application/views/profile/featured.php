
<div id="featured-boxes-container" class="clearfix">
  <? foreach($featured as $set): ?>
    <? $thing['set'] = $set; ?>
    <? $this->load->view('portfolio/set-meat', $thing) ?>
  <? endforeach ?>
</div>
