<div id="portfolio-container">
  <div class="container">
    <h1><?= $set->title ?></h1>

    <div class="row">
      <div class="span9" id="set-content">
<?
foreach($set->items() as $item) {
  $item = $pItemObj->load($item); 
  $t = $item->file()->link();
?>
        <img src="<?= $t ?>" />
<? } //endforeach ?>
      </div>

      <div class="span3" id="info-content">
        <img itemprop="image" class="avatar img-rounded" src="<?= $set->owner()->avatar(120) ?>" alt ="" />
        <?= $set->owner()->displayName(true); ?>
      </div>
    </div>
  </div>
</div>
