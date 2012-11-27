<div id="portfolio-container">
  <div class="container">
    <h1 class="editable" id="title"><?= $set->_html->title ?></h1>
    <form id="title-form" action="<?= site_url('portfolios/processSaveTitle') ?>" method="post" class="autosave hide">
      <?= form_hidden('id', $set->id) ?>
      <?= form_input(array('name' => 'title', 'value' => $set->_html->title, 'placeholder' => 'Set title', 'class' => 'required input-large')) ?>
    </form>

    <div id="set-action-btns">
      <? if (!$set->isContest()): ?><a id="upload" class="btn btn-large btn-primary"><i class="icon-upload-alt"></i> Upload Items</a>
      <a id="delete-set" class="btn btn-large"><i class="icon-trash"></i> Delete Set</a><? endif ?>
      <a id="hide-set" class="btn btn-large">
        <? if ($set->isVisible()): ?><i class="icon-eye-open"></i> Hide Set<? else: ?><i class="icon-eye-close"></i> Show Set<? endif ?>
        </a>
    </div>

    <div class="row">
      
      <form id="set-form" action="<?= site_url('portfolios/saveSet') ?>" method="post">
        <?= form_hidden('id', $set->id) ?>
        <div class="span9" id="set-content">

          <div id="sets-container">

            <? foreach ($items as $item): ?>
              <? $item = $pItemObj->load($item); ?>
              <div class="pitem-wrapper row" id="item_<?= $item->id ?>">

                <? if (!$set->isContest()): ?>
                  <div class="handle hide">
                    <i class="icon-arrow-up"></i>
                    <i class="icon-arrow-down"></i>
                  </div>
                <? endif ?>

                <div class="thumb pull-left">
                  <div class="hidden-item-overlay<? if($item->isVisible()): ?> hide<? endif ?>"><p>Hidden</p></div>
                  <img class="img-rounded" src="<?= $item->file()->thumb() ?>" />
                  <? if ($item->isCover()): ?>
                    <div class="set-cover-label">Set Cover</div>
                    <span class="tooltip-content hide">This image is the cover for this set. You can't hide or delete this image.</span>
                  <? endif ?>
                </div>

                <div class="item-info">

                  <div class="remove-hide-btns">
                    <? if (!$item->isCover()): ?>
                      <a href="#" class="show-hide-item"><i class="icon-eye-open"></i></a>
                      <? if (!$set->isContest()): ?>
                        <a href="#" class="remove-item"><i class="icon-remove remove-item"></i></a>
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
          
          <div class="section" id="hints">
            <? if($set->isContest()): ?>
              <div id="contest-hint"><i class="icon-trophy"></i> Generated from contest</div>
              <span class="tooltip-content hide">Since this set was generated from a completed contest, you can't reorder or delete images. The images are ordered according to how the contest-holder ranked them. You also can't delete the set, but you can hide it from public view.</span>
            <? endif ?>
            <? if($set->isVisible()): ?>
              <div id="visibility-hint"><i class="icon-eye-open"></i> Visible to others</div>
            <? else: ?>
              <div id="visibility-hint"><i class="icon-eye-close"></i> Not visible to others</div>
            <? endif ?>
          </div>

          <div class="section" id="set-description">
            <h2>Set Description</h2>
            <?= form_textarea(array('name' => 'description',
                                    'id' => 'set-description',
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
