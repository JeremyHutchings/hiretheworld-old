<div id="portfolio-container">
  <div class="container">
    <h1 class="editable"><?= $set->title ?></h1>

    <div id="set-action-btns">
      <a class="btn btn-large btn-primary"><i class="icon-upload-alt"></i> Upload Items</a>
      <a class="btn btn-large"><i class="icon-trash"></i> Delete Set</a>
      <a class="btn btn-large"><i class="icon-eye-open"></i> Hide Set</a>
    </div>

    <div class="row">
      <div class="span9" id="set-content">

        <div id="sets-container">
          <form id="item-desc-form" action="<?= site_url('portfolios/processSaveItems') ?>" method="post" class="autosave">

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
                    <?= form_dropdown('product-types', $product_types) ?>
                  </div>

                  <div class="image-description">
                    <?= form_textarea(array('name' => 'about',
                              'id' => 'item-edit-box' . $item->id,
                              'style' => 'resize: none',
                              'value' => $item->description,
                              'maxlength' => '140',
                              'rows' => '3',
                              'placeholder' => 'Describe the item in 140 characters (optional)',
                              'class'=>'item-edit-box char-limit')); ?>
                  </div>
                </div>
              </div>
            <? endforeach ?>
          </form>
        </div>

      </div>

      <div class="span3" id="info-content">
        <div class="section" id="set-description editable">
          <h2>Set Description</h2>
          <div class="editable"><?= $set->_html->description ?></div>
          <form id="item-desc-form" action="<?= site_url('portfolios/processSetDescription') ?>" method="post" class="autosave hide">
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
          <a href="#" class="btn btn-large btn-primary"><i class="icon-save"></i> Save</a>
        </div>

      </div>

    </div>
  </div>
</div>
