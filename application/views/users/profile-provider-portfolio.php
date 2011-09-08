<? $this->load->view("users/profile-provider-info-view"); ?>
<? if( $edit ): ?>
<div id="projectEdit" class="span-24 prepend-top hide"></div>
<? endif ?>
<div id="portfolioView" class="span-24 append-bottom portalBlock">
<? if( $edit ): ?>
  <div class="portalHeader span-23 prepend-1">
    Portfolio Items
    <div class="profileAdd">
      <a href="#" class="action small-action" id="add-portfolio-item">
        <img src="<?= HTW.'application/images/icon/CTA-add-icon.png' ?>" />&nbsp;add
      </a>
    </div>
  </div>
<? else: ?>
  <div class="portalHeader span-23 prepend-1">Portfolio Items</div>
<? endif ?>
  <div class="span-24 portalContent" id="portfolioGrid">
  <? foreach ($portfolio as $cur): ?>
      <div class="portfolioBox">

      <? if (!$cur->image): ?>
      <div class="portfolioPlaceholder"></div>
      <? else: ?>
      <div class="portfolioItem">
        <a href="#" class="enlarge" id="<?= $cur->id ?>"><img src="<?= get_link($this->config->item('container_bucket'),portfolio::$_FILE_BUCKET.'/'.$cur->image) ?>" /></a>
      </div>
      <? endif ?>
      <? if( $edit ): ?>
          <a href="#" class="action small-action edit-portfolio-item" id="<?= $cur->id ?>"><img src="<?= HTW.'application/images/icon/CTA-edit-icon.png' ?>" />&nbsp;edit</a>
          <a href="<?= HTW.'users/deletePortfolioItem/'.$cur->id ?>" class="action small-action delete-portfolio-item">
            <img src="<?= HTW.'application/images/icon/CTA-delete-icon.png' ?>" />&nbsp;delete
          </a>
      <? endif ?>
    </div>
    <div itemscope="itemscope" itemtype="http://schema.org/CreativeWork" class="tooltip" id="tooltip-<?= $cur->id ?>">
      <? if (!$cur->image): ?>
      <div class="portfolioPlaceholder"></div>
      <? else: ?>
      <img itemprop="image" src="<?= get_link($this->config->item('container_bucket'),portfolio::$_FILE_BUCKET.'/'.$cur->image) ?>" />
      <? endif ?>
      <div class="span-7">
        <p>
          <span class="header-lg">Date:</span>
          <span itemprop="datePublished" class="header-sm"><?= dateShort($cur->ddate) ?></span>
        </p>
        <p>
          <span class="header-lg">Category</span>
          <span itemprop="genre" class="header-sm"><?= ($cur->category)?$categories[$cur->category]:'n/a' ?></span>
        </p>
        <p>
          <span class="header-lg">Project URL</span>
          <span itemprop="url" class="header-sm"><?= ($cur->url)?$cur->url:'n/a' ?></span>
        </p>
        <p>
          <span class="header-lg">Project Description</span>
          <span itemprop="description"><?= _htmltransform($cur->description) ?></span>
        </p>
      </div>
      <a class="close-tooltip" href="#">Close</a>
    </div>

  <? endforeach ?>
  </div>
</div>

<div id="overlay" class="overlay" style="background: black; opacity: 0.5; height: 100%; width: 100%; position: fixed; display: none; left: 0px; top: 0px; z-index: -1; "></div>