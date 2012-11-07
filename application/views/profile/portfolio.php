<? if ($owns): ?>
  <div class="create-button-wrapper">
    <div class="cta-box">
      <a href="<?= site_url('portfolio/newAlbum') ?>" class="action huge cta">Create an Album</a>
    </div>
  </div>
<? endif ?>

<div id="boxes-container" class="clearfix">
  <? foreach($portfolioSets as $set): ?>
    <?
$set = $portfolioSetObj->read($set->id);
$cover = $set->coverItem();
    ?>

    <div class="set-wrapper">

      <div class="set">
        <?= form_hidden('set_id', $set->id); ?>
        <div id="set-title hidden"><h3><?= $set->title ?></h3></div>
        <div id="thumb"><?= $cover->image ?></div>
      </div>
    </div>

  <? endforeach ?>

</div>


