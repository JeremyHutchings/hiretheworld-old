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
                <img class="img-rounded" src="<?= $item->file()->thumb() ?>" />
                <? if ($item->isCover()): ?><div>Set Cover</div><? endif ?>
              </div>

              <div class="item-info">

                <div class="remove-hide-button" style="float: right; text-align: right;">
                </div>

                <div class="product-type">
                  <?= form_dropdown('product-types', $product_types) ?>
                </div>

                <div class="image-description">
                  <form id="item-desc-form" action="<?= site_url('portfolios/processItemDescription') ?>" method="post" class="autosave">
                    <?= form_textarea(array('name' => 'about',
                              'id' => 'item-edit-box' . $item->id,
                              'style' => 'resize: none',
                              'value' => $item->description,
                              'maxlength' => '140',
                              'rows' => '3',
                              'placeholder' => 'Describe the item in 140 characters (optional)',
                              'class'=>'item-edit-box char-limit')); ?>
                  </form>
                </div>
              </div>
            </div>
          <? endforeach ?>
        </div>

      </div>

      <div class="span3" id="info-content">
        <div class="section" id="set-description editable">
          <h2>Set Description</h2>
          <form id="item-desc-form" action="<?= site_url('portfolios/processSetDescription') ?>" method="post" class="autosave">
            <?= form_textarea(array('name' => 'about',
                      'id' => 'item-edit-box',
                      'style' => 'resize: none',
                      'value' => $set->description,
                      'maxlength' => '140',
                      'rows' => '5',
                      'placeholder' => 'Describe the set',
                      'class'=>'char-limit')); ?>
          </form>
        </div>

        <div class="section" id="industry-tags">
          <?= $set->tags('industry') ?>
        </div>

        <div class="section" id="adjective-tags">
          <?= $set->tags('adjective') ?>
        </div>

        <div class="section" id="buttons">
          <a href="#" class="action"><i class="icon-save"></i> Save</a>
        </div>

      </div>

    </div>
  </div>
</div>
