<? if ($owns): ?>
  <div class="portfolio-action-btns">
    <a href="<?= site_url('portfolios/newSet') ?>" class="btn btn-large btn-primary"><i class="icon-plus"></i> Create a Set</a>
  </div>
<? endif ?>

<div id="tag-cloud">
  <?
    foreach ($portfolio_tags as $tag)
    {
      $count = (isset($tag->tag_count) && $tag->tag_count > 1) ? $count = ' <span class="tag-count">'.$tag->tag_count.'</span>' : '';
      $url = site_url('profile/'.$user->user_name).'?tags='.$tag->tag_url;

      echo '<span class="tag-item"><a href="'.$url.'">'.$tag->tag_name.$count.'</a> </span>';
    }
  ?>
</div>

<div id="boxes-container" class="clearfix">
  <? foreach($portfolio as $set): ?>
    <?
    $set = $portfolioSetObj->load($set);
    if ($set->isVisible() or $owns) {
      $cover = $set->coverItem();
      $cover_is_winner = ($cover->isEntry()) ? ($cover->entry()->isWinner()) : false;
    ?>

      <div class="set-wrapper">

        <div class="set">
          <?= form_hidden('set_id', $set->id); ?>
          <?= form_hidden('set_url', createPortfolioURL($set)); ?>

          <? if ($cover_is_winner): ?>
            <? if ($cover->entry()->prizeRank() == '1'): ?>
              <div class="winner-ribbon"></div>
            <? else: ?>
              <div class="runner-up-ribbon"></div>
            <? endif ?>
          <? endif ?>

          <div class="thumb">
            <img alt="<?= $set->_html->title ?>" src="<?= $cover->file()->thumb() ?>" class="portfolio-thumb" />
          </div>
          <div class="hidden-set-overlay<? if($set->isVisible()): ?> hide<? endif ?>"><p>This set is hidden from public</p></div>
          <div class="set-info-overlay hide">
          <h3 class="set-title<? if ($cover_is_winner): ?> is-winner<? endif ?>">
              <a href="<?= createPortfolioURL($set) ?>"><?= $set->_html->title ?></a></h3>
            <div class="set-description"><?= $set->shortDescription() ?></div>
            <div class="last-modified"><?= dateShort($set->last_modified) ?></div>
            <? if ($owns): ?>
              <div class="edit-hide-wrapper">
                <div class="edit-btn"><a href="<?= createPortfolioURL($set) . 'edit' ?>"><i class="icon-edit"></i> Edit</a></div>
                <!--div class="feature-btn">Feature</div-->
                <div class="hide-btn">
                  <? if ($set->isVisible()): ?><i class="icon-eye-close"></i> Hide
                  <? else: ?><i class="icon-eye-open"></i> Show
                  <? endif ?>
                </div>
              </div>
            <? endif ?>
          </div>
        </div>

        <div class="set-stats">

          <div class="set-type">
            <? if ($set->isContest()): ?>
              <i class="icon-trophy"></i><span class="hide">This set was automatically generated from a contest</span>
            <? else: ?>
              <i class="icon-asterisk"></i><span class="hide">This set is user-created</span>
            <? endif ?>
          </div>
        </div>
      </div>
    <? } //endif ?>
  <? endforeach ?>

</div>


