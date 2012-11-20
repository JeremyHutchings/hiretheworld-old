<? if ($owns): ?>

  <div class="create-button-wrapper">
    <div class="cta-box">
      <a href="<?= site_url('portfolio/newSet') ?>" class="action huge cta">Create a Set</a>
    </div>
  </div>
<? endif ?>

<div id="tag-cloud">
  <span class="tag-item current">All</span>
  <span class="tag-item">tags <span class="tag-count">3</span></span>
  <span class="tag-item">don't <span class="tag-count">2</span></span>
  <span class="tag-item">work <span class="tag-count">1</span></span>
  <span class="tag-item">yet <span class="tag-count">1</span></span>
</div>

<div id="boxes-container" class="clearfix">
  <? foreach($portfolio as $set): ?>
    <?
$set = $portfolioSetObj->load($set);
$cover = ($set->coverItem()->id) ? $portfolioItemObj->load($set->coverItem()) : "";
    ?>

    <div class="set-wrapper">

      <div class="set">
        <?= form_hidden('set_id', $set->id); ?>
        <?= form_hidden('set_url', createPortfolioURL($set)); ?>
        <div class="runner-up-ribbon hide"></div>
        <div class="winner-ribbon hide"></div>
        <div class="thumb">
          <img alt="<?= $set->_html->title ?>" src="<?= $cover->file()->thumb() ?>" class="portfolio-thumb" />
        </div>
        <div class="hidden-set-overlay<? if($set->visible): ?> hide<? endif ?>"><p>This set is hidden from public</p></div>
        <div class="set-info-overlay hide">
          <h3 class="set-title">
            <a href="<?= createPortfolioURL($set) ?>"><?= $set->_html->title ?></a></h3>
          <div class="set-description"><?= $set->_html->description ?></div>
          <div class="last-modified"><?= dateShort($set->last_modified) ?></div>
          <div class="edit-hide-wrapper">
            <div class="edit-btn">Edit</div>
            <div class="feature-btn">Feature</div>
            <div class="hide-btn"><? if ($set->visible): ?>Hide<? else: ?>Show<? endif ?></div>
          </div>
        </div>
      </div>

      <div class="set-stats">
        
        <div class="set-type"><? if ($set->contest_id): ?><i class="icon-trophy"></i>This is/was a contest<? else: ?><i class="icon-pencil"></i>This is user-created<? endif ?></div>
      </div>
    </div>

  <? endforeach ?>

</div>


