<? if ($owns): ?>
  <div class="create-button-wrapper">
    <div class="cta-box">
      <a href="<?= site_url('portfolio/newSet') ?>" class="action huge cta">Create a Set</a>
    </div>
  </div>
<? endif ?>

<div id="tag-cloud"></div>

<div id="boxes-container" class="clearfix">
  <? foreach($portfolio as $set): ?>
    <?
$set = $portfolioSetObj->read($set->id);
$cover = $portfolioItemObj->read($set->coverItem()->id);
    ?>

    <div class="set-wrapper">

      <div class="set span4">
        <?= form_hidden('set_id', $set->id); ?>
        <div class="thumb">
          <img alt="<?= $set->_html->title ?>" src="<?= $cover->thumbFile() ?>" class="portfolio-thumb" />
        </div>
        <div class="set-info hidden">
          <h3><?= $set->_html->title ?></h3>
          <?= $set->_html->description ?>
          <p id="last-modified"><?= dateShort($set->last_modified) ?></p>
        </div>
        <div class="edit-hide-wrapper hidden">
          <div class="edit-btn">Edit</div>
          <div class="top-btn">Top</div>
          <div class="hide-btn">Hide</div>
        </div>
      </div>

      <div class="set-stats">
      </div>
    </div>

  <? endforeach ?>

</div>


