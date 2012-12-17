
<div id="featured-boxes-container" class="clearfix<?= ($owns)?' active':'' ?>">
  <? foreach($featured as $set): ?>
    <? $thing['set'] = $set; ?>
    <? $this->load->view('portfolio/set-meat', $thing) ?>
  <? endforeach ?>
  <? if (count($featured) == 0): ?>
    <div id="empty-portfolio">
      <p class="text-center">Click on the featured icon ( <i class="icon-bookmark"></i> ) on <a href="<?= site_url("profile/{$user->user_name}/portfolio") ?>">your portfolio sets</a> to make them featured. Show your best work all in one place!</p>
    </div>
  <? endif ?>
</div>
<span class="tooltip-content hide">Click and drag to reorder your featured sets!</span>
