<div class = "span-23 last portfolio" id = "section-container">
  <div class = "span-5">
    <a href="#" class = "span-2">View Sets</a>
    <a href="#" class = "span-2">View All</a>
  </div>
  <? if($edit): ?>
    <div class="left prepend-12">
      <!-- <span class="icon-lock span-2 last">Privacy</span> -->
      <a href ="#" class="action small span-2 last" id = "add-info">Upload Items</a>
    </div>
  <? endif ?>


  <div class = "span-23 last" id="sub-section">
  <?= form_hidden('section_name', 'portfolio') ?>
    <? foreach ($portfolio as $cur): $cur = $portfolioObj->load($cur); ?>
      <div class="left" id = "portfolio-box">
        <? if (!$cur->file()->exists()): ?>
          <div class="portfolioPlaceholder"></div>
        <? else: ?>
          <a href="#" id="<?= $cur->id ?>"><img src="<?= $cur->file()->link() ?>" /></a>
        <? endif ?>
      </div>
    <? endforeach ?>
  </div>
</div>