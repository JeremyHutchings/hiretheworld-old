<div id="portfolio-container">
  <div class="container">
    <h1 class="editable"><?= $set->title ?></h1>

    <div id="set-action-btns">
      <a class="btn btn-large btn-primary"><i class="icon-upload-alt"></i> Upload Items</a>
      <? if (!$set->contest_id): ?><a class="btn btn-large"><i class="icon-trash"></i> Delete Set</a><? endif ?>
      <a class="btn btn-large"><i class="icon-eye-open"></i> Hide Set</a>
    </div>

    <div class="row">
      
      <form id="set-form" action="<?= site_url('portfolios/saveSet') ?>" method="post">
        <?= form_hidden('id', $set->id) ?>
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
                    <? if (!$item->isCover()): ?>
                      <? if ($set->contest_id): ?>
                        <i class="icon-eye-open"></i>
                      <? else: ?>
                        <i class="icon-remove"></i>
                      <? endif ?>
                    <? endif ?>
                  </div>

                  <div class="product-type">
                    <?= form_dropdown('item-prod-type_'.$item->id, $product_types) ?>
                  </div>

                  <div class="image-description">
                    <?= form_textarea(array('name' => 'item-desc_' . $item->id,
                              'id' => 'item-desc' . $item->id,
                              'style' => 'resize: none',
                              'value' => $item->description,
                              'rows' => '3',
                              'placeholder' => 'Describe the item (optional)',
                              'class' => 'item-desc-box')); ?>
                  </div>
                </div>
              </div>
            <? endforeach ?>
          </div>

        </div>

        <div class="span3" id="info-content">
          <div class="section" id="set-description">
            <h2>Set Description</h2>
            <?= form_textarea(array('name' => 'description',
                      'id' => 'set-description',
                      'style' => 'resize: none',
                      'value' => $set->description,
                      'rows' => '5',
                      'placeholder' => 'Describe the set')); ?>
          </div>

          <div class="section" id="industry-tags">
            <h2>Industry Tags</h2>
            <?= $set->tags('industry') ?>
          </div>

          <div class="section" id="adjective-tags">
            <h2>Adjective Tags</h2>
            <?= $set->tags('adjective') ?>
          </div>

          <div class="section" id="buttons">
            <button type="submit" class="btn btn-large btn-primary" value="Save"><i class="icon-save"></i> Save</button>
          </div>

        </div>

      </form>
    </div>
  </div>
</div>
