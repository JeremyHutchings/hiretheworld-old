<div id="featured-boxes-container" class="clearfix">
  <? foreach($featured as $set): ?>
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
            <img alt="<?= $set->_html->title ?>" src="/application/images/profiles/bl.png" data-original="<?= $cover->file()->thumb() ?>" class="portfolio-thumb lazy" />
          </div>

          <div class="hidden-set-overlay<? if($set->isVisible()): ?> hide<? endif ?>"><p>This set is hidden from public</p></div>
          <div class="set-info-overlay hide">
          <h3 class="set-title<? if ($cover_is_winner): ?> is-winner<? endif ?>">
            <a href="<?= createPortfolioURL($set) ?>"><?= ($set->_html->title) ? $set->_html->title : 'untitled' ?></a></h3>
            <div class="set-description"><?= $set->shortDescription() ?></div>
            <div class="last-modified"><?= dateShort($set->last_modified) ?></div>
            <? $set_number_of_items = $set_counts[$set->id] ?>
            <div class="set-count"><?= $set_number_of_items ?> item<?= ($set_number_of_items != 1) ? 's' : '' ?> in set</div>
            <? if ($owns): ?>
              <div class="edit-hide-wrapper">
                <div class="edit-btn"><a href="<?= createPortfolioURL($set) . 'edit' ?>"><i class="icon-edit"></i> Edit</a></div>
                <div class="feature-btn">Feature</div>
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
          <?
            $project_global_id = $set->spid;

            $loved = ($user_loves[$project_global_id]) ? 1 : 0;
            $viewed = ($user_views[$project_global_id]) ? 1 : 0;
            $love_count = $project_loves[$project_global_id];
            $view_count = $project_views[$project_global_id];
          ?>
          <div class="project-stats">
            <div class="left clearfix views-loves">
              <a class="count-views <?= $viewed ? 'count-viewed' : '' ?> view-btn nolink" href="#" id="<?= "count:view:{$project_global_id}" ?>"><div class="icon-eye-open"></div><div class="count-count"><?= $view_count ?></div></a>
              <a class="count-loves <?= $loved ? 'count-loved' : '' ?> love-btn" href="#" id="<?= "count:love:{$project_global_id}:{$loved}" ?>"><div class="icon-heart"></div><div class="count-count"><?= $love_count ?></div></a>
            </div>
          </div>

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
