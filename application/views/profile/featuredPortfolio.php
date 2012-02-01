<? if (!empty($portfolio)): ?>
  <div class ="span-7 portfolio" id = "sidebar-container">
    <div class = "span-7 header-lg header">
      <div class = "prepend-half">Portfolio</div>
    </div>
    <a href="#" class = "view-tabs" id = "portfolio">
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
        View entire Portfolio
      </div>
    </a>
  </div>
<? endif ?>