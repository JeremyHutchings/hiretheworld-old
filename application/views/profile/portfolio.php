<div class = "span-23 last portfolio" id = "section-container">
  <div class = "span-5 last">
    &nbsp
    <!-- <a href="#" class = "span-2">View Sets</a>
    <a href="#" class = "span-2">View All</a> -->
  </div>
  <? if($edit): ?>
    <div class="align-right span-18">
      <!-- <span class="icon-lock span-2 last">Privacy</span> -->
      <a href ="#" class="action small last" id = "add-info">Upload Items</a>
    </div>
  <? endif ?>


  <div class = "span-23 last" id="sub-section">
    <?= form_hidden('section_name', 'portfolio') ?>
    <? if( $edit ): ?>
      <div class = "span-23 highlight hidden" id = "body-add">
      </div>
    <? endif ?>
    <? foreach ($portfolio as $cur): $cur = $portfolioObj->load($cur); ?>
      <div class="left" id = "portfolio-box">
        <? if (!$cur->file()->exists()): ?>
          <div class="portfolioFrame"></div>
        <? else: ?>
          <a href="#" id="<?= $cur->id ?>">
          <div class = "left align-center portfolioFrame">
            <img src="<?= $cur->file()->link() ?>" id = "portfolio-item"/></a>
          </div>
        <? endif ?>
      </div>
      <? if( $edit ): ?>
        <div class = "span-23 highlight hidden" id = "body-edit">
        </div>
      <? endif ?>
    <? endforeach ?>
  </div>
</div>