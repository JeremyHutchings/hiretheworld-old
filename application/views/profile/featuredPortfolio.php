<? if (!empty($portfolio)): ?>
  <div class ="span-7 portfolio" id = "sidebar-container">
    <div class = "span-7 header-lg header">
      <div class = "prepend-half">Portfolio</div>
    </div>
    <div class="span-7 align-center last">
      <? $featuredItem = portfolio::featuredItem($user); ?>

      <div class = "portfolioFrame center prepend-top">
        <? if( $featuredItem->exists() ): ?>
          <div class = "portfolio-cell">
            <img src="<?= get_link($this->config->item('container_bucket'),portfolio::$_FILE_THUMB_BUCKET.'/'.$featuredItem->id.'.png') ?>"  class="portfolioFeatured" />
          </div>
        <? endif ?>
      </div>
    </div>
    <div class="span-6 align-right last prepend-third">
      <a href="#" class = "view-tabs" id = "portfolio">
      <b>View entire Portfolio</b>
      </a>
    </div>
  </div>
<? endif ?>