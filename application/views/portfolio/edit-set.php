<div id="portfolio-container">
  <div class="container">
    <h1><?= $set->title ?></h1>

    <div class="row">
      <div class="span9" id="set-content">

        <div id="sets-container">

          <? foreach ($items as $item): ?>
          <? $item = $pItemObj->load($item); ?>
            <div class="pitem-wrapper row">

              <div class="thumb pull-left">
                <img src="<?= $item->file()->thumb() ?>" />
              </div>

              <div class="item-info">
                <div class="product-type"></div>
                <div class="image-description">
                  <?= $item->_html->description ?>
                </div>
              </div>
            </div>
          <? endforeach ?>
        </div>

      </div>

      <div class="span3" id="info-content">
        <div class="section" id="set-description">
          <?= $set->_html->description ?>
        </div>

        <div class="section" id="industry-tags">
          <?= $set->tags('industry') ?>
        </div>

        <div class="section" id="adjective-tags">
          <?= $set->tags('adjective') ?>
        </div>

      </div>

    </div>
  </div>
</div>
