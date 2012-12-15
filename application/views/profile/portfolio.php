<? if ($owns): ?>
  <div class="portfolio-action-btns">
   <a href="#new-set-modal" class="btn btn-large btn-primary" data-toggle="modal"><i class="icon-plus"></i> Create a Set</a>
  </div>
  <div id="new-set-modal" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
      <h3 id="myModalLabel">What would you like to call this set?</h3>
    </div>
    <div class="modal-body">
      <form id="new-set-form" method="post" action="/portfolios/newSet">
        <?= form_input('title','', 'class="input-xlarge" maxlength="255"') ?>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn" data-dismiss="modal" aria-hidden="true">Cancel</button>
      <button class="btn btn-primary" type="submit" id="new-set-submit">Create a Set</button>
    </div>
  </div>
<? endif ?>

<div id="tag-cloud">
  <a class="tag<?= (isset($filter_by_tag_id))?'':' current' ?>" href="<?= site_url('/profile/'.$user->user_name) ?>" title="Show All">All</a>
  <?
    foreach ($portfolio_tags as $tag)
    {
      $count = (isset($tag->tag_count) && $tag->tag_count > 1) ? $count = ' <span class="tag-count">'.$tag->tag_count.'</span>' : '';
      $url = site_url('profile/'.$user->user_name).'tag/'.$tag->tag_name.'/'.$tag->tag_type;

      if (isset($filter_by_tag_id) && $tag->tag_id == $filter_by_tag_id) {
        $current = ' current';
      } else {
        $current = '';
      }
      echo '<a class="tag'.$current.'" href="'.$url.'" title="Filter by '.$tag->tag_name.'">'.$tag->tag_name.$count.'</a> ';
    }
  ?>
</div>

<div id="boxes-container" class="clearfix">
  <? foreach($portfolio as $set): ?>
    <?
    $set = $portfolioSetObj->load($set);
    $visible = $set->isVisible();
    if ($visible || $owns) {
      $cover = $set->coverItem($portfolioItemObj);
      if ($cover->isEntry())
      {
        $entry = $cover->entry($entryObj);
        $cover_is_winner = $entry->isWinner();
      }
      else
      {
        $entry = null;
        $cover_is_winner = false;
      }
    ?>

      <div class="set-wrapper">

        <div class="set">
          <?= form_hidden('set_id', $set->id); ?>
          <?= form_hidden('set_url', createPortfolioURL($set)); ?>

          <? if ($cover_is_winner): ?>
            <? if ($entry->prizeRank() == '1'): ?>
              <div class="winner-ribbon"></div>
            <? else: ?>
              <div class="runner-up-ribbon"></div>
            <? endif ?>
          <? endif ?>

          <div class="thumb">
            <img alt="<?= $set->_html->title ?>" src="/application/images/profiles/bl.png" data-original="<?= $cover->file()->thumb() ?>" class="portfolio-thumb lazy" />
          </div>

          <div class="hidden-set-overlay<?= ($visible) ? ' hide' : '' ?>"><p>This set is hidden from public</p></div>
          <div class="set-info-overlay hide">
          <h3 class="set-title<? if ($cover_is_winner): ?> is-winner<? endif ?>">
            <a href="<?= createPortfolioURL($set) ?>"><?= ($set->_html->title) ? $set->_html->title : 'untitled' ?></a></h3>
            <div class="set-description"><?= $set->shortDescription() ?></div>
            <div class="last-modified"><?= dateShort($set->last_modified) ?></div>
            <? $set_number_of_items = $set->numberOfItems() ?>
            <div class="set-count"><?= $set_number_of_items ?> item<?= ($set_number_of_items != 1) ? 's' : '' ?> in set</div>
            <? if ($owns): ?>
              <div class="edit-hide-wrapper">
                <div class="edit-btn"><a href="<?= createPortfolioURL($set) . 'edit' ?>"><i class="icon-edit"></i> Edit</a></div>
                <div class="feature-btn">
                  <? if ($set->featured): ?>
                    <i class="icon-bookmark"></i> Featured
                  <? else: ?>
                    <i class="icon-bookmark-empty"></i> Feature
                  <? endif ?>
                </div>
                <div class="hide-btn">
                  <? if ($visible): ?>
                    <i class="icon-eye-close"></i> Hide
                  <? else: ?>
                    <i class="icon-eye-open"></i> Show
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
