<div id="portfolio-container">
  <div class="container">
    <form id="set-form" action="<?= site_url('portfolios/saveSet') ?>" method="post">

      <?= form_hidden('id', $set->id) ?>
      <?= form_hidden('spid', $set->spid) ?>
      <?= form_input(array('name' => 'title', 'value' => $set->_html->title, 'placeholder' => 'Set title', 'class' => 'required input-xxlarge span12', 'maxlength' => 255)) ?>

<? // these are unused, hidden form elements for the convenience of cloning when a new item is added ?>
      <div class="product-type hide">
        <?= form_dropdown('item-prod-template', $product_types) ?>
      </div>
      <div class="image-description hide">
        <?= form_textarea(array('name' => 'item-desc-template',
                                'id' => 'item-desc-template',
                                'style' => 'resize: none',
                                'rows' => '3',
                                'placeholder' => 'Describe the item (optional)',
                                'class' => 'item-desc-box span5')); ?>
      </div>


      <div id="set-action-btns">
        <? if (!$set->isContest()): ?><a href="#upload-file-box" id="upload" class="btn btn-large btn-primary"><i class="icon-upload-alt"></i> Upload Items</a><? endif ?>
        <a id="feature-set" class="btn btn-large btn-warning">
          <? if ($set->isFeatured()): ?><i class="icon-bookmark"></i> Unfeature<? else: ?><i class="icon-bookmark-empty"></i> Feature<? endif ?>
        </a>
        <? if (!$set->isContest()): ?><a id="delete-set" class="btn btn-large"><i class="icon-trash"></i> Delete</a><? endif ?>
        <a id="hide-set" class="btn btn-large">
          <? if ($set->isVisible()): ?><i class="icon-eye-open"></i> Hide<? else: ?><i class="icon-eye-close"></i> Show<? endif ?>
        </a>
      </div>

      <div class="row">

        <div class="span9" id="set-content">

          <div id="items-container" class="<?= (!$set->isContest())?'active':'' ?>">

            <? if (!empty($items)): ?>
              <? foreach ($items as $item): ?>
                <? $item = $pItemObj->load($item); ?>
                <div class="item-wrapper row" id="item_<?= $item->id ?>">

                  <div class="thumb pull-left<? if ($item->isCover()): ?> set-cover<? endif ?> span2">
                    <div class="hidden-item-overlay<? if($item->isVisible()): ?> hide<? endif ?>"><p>Hidden</p></div>
                    <img class="img-rounded" src="<?= $item->file()->thumb() ?>" />
                  </div>
                  <? if ($item->isCover()): ?>
                    <span class="tooltip-content hide">This image is the cover for this set. You can't hide or delete this image. <? if(!$set->isContest()): ?>To change the cover, drag another image into the top spot!<? endif ?></span>
                  <? endif ?>

                  <div class="item-info span5">

                    <div class="delete-hide-btns<? if ($item->isCover()): ?> hide<? endif ?>">
                      <a href="#" class="show-hide-item"><i class="icon-eye-open"></i></a>
                      &nbsp;
                      <? if (!$set->isContest()): ?><a href="#" class="delete-item"><i class="icon-remove delete-item"></i></a><? endif ?>
                    </div>

                    <div class="product-type">
                      <?
                        echo '<select id="project-type-tags_'.$item->id.'" class="tag-select required desktop-hidden" name="project-type-tags_'.$item->id.'[]" data-placeholder="Choose project type">';

                        $project_type_tags = $item->getTags('project_type');
                        $selected_project_type_tags = array();

                        foreach($project_type_tags as $tag) {
                          $selected_project_type_tags[] = $tag->tag_name;
                        }

                        foreach($all_project_type_tags as $tag) {
                          if (in_array($tag->tag_name, $selected_project_type_tags)) {
                            $selected = ' selected="selected"';
                          } else {
                            $selected = '';
                          }
                          echo '<option value="'.$tag->tag_name.'"'.$selected.'>'.$tag->tag_name.'</option>';
                        }
                        echo '</select>';
                      ?>
                    </div>

                    <div class="image-description">
                      <?= form_textarea(array('name' => 'item-desc_' . $item->id,
                                              'id' => 'item-desc_' . $item->id,
                                              'style' => 'resize: none',
                                              'value' => $item->description,
                                              'rows' => '3',
                                              'placeholder' => 'Describe the item (optional)',
                                              'class' => 'item-desc-box span5')); ?>
                    </div>
                  </div>
                </div>
              <? endforeach ?>
            <? endif ?>


            <? if (!$set->isContest()): ?>
              <div class="modal hide" id="progress-modal">
                <div class="modal-body">
                  <p class="bold status">Preparing to upload your file!</p>
                  <div class="progress progress-striped">
                    <div class="bar"></div>
                  </div>
                </div>
              </div>
              <div id="upload-file-box">
                <p class="text-center"><a href="#" id="file-open-link"><i class="icon-upload-alt icon-large"></i> Click here to Upload an Item</a>
                <p class="text-center"> (jpg, gif, png allowed)</p>
                <input type="file" id="upload_button" class="hide" name="file" />
              </div>
            <? endif ?>
          </div>
          <span class="tooltip-content hide">Click and drag to reorder your items!</span>

        </div>

        <div class="span3" id="info-content">

          <div class="section" id="hints">
            <? if($set->isContest()): ?>
              <div id="contest-hint"><i class="icon-trophy"></i> Generated from contest</div>
              <span class="tooltip-content hide">Since this set was generated from a completed contest, you can't reorder or delete images. The images are ordered according to how the contest-holder ranked them. You also can't delete the set, but you can hide it from public view.</span>
            <? endif ?>
            <div id="featured-hint"><? if($set->isFeatured()): ?><i class="icon-bookmark"></i> This set is featured<? endif ?></div>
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
                                    'placeholder' => 'Describe the set',
                                    'class' => 'placeholder-exclude')); ?>
          </div>

<?
$industry_tags    = $set->getTags('industry');
$adjective_tags   = $set->getTags('adjective');

$selected_industry_tags   = array();
$selected_adjective_tags  = array();

foreach($industry_tags as $tag) {
  $selected_industry_tags[] = $tag->tag_name;
}
foreach($adjective_tags as $tag) {
  $selected_adjective_tags[] = $tag->tag_name;
}
?>

          <div class="section" id="industry-tags-section">
            <h2>Industry Tags</h2>

            <select id="industry-tags" class="required desktop-hidden" multiple="multiple" name="industry-tags[]" data-placeholder="Enter some industry tags">
              <? foreach($all_industry_tags as $tag): ?>
                <option value="<?= $tag->tag_name ?>" <?= ( in_array($tag->tag_name, $selected_industry_tags) ) ? 'selected="selected"' : '' ?> ><?= $tag->tag_name ?></option>
              <? endforeach ?>
            </select>
          </div>

          <div class="section" id="adjective-tags-section">
            <h2>Adjective Tags</h2>

            <select id="adjective-tags" class="required desktop-hidden" multiple="multiple" name="adjective-tags[]" data-placeholder="Enter some adjective tags">
              <? foreach($all_adjective_tags as $tag): ?>
                <option value="<?= $tag->tag_name ?>" <?= ( in_array($tag->tag_name, $selected_adjective_tags) ) ? 'selected="selected"' : '' ?> ><?= $tag->tag_name ?></option>
              <? endforeach ?>
            </select>
          </div>

          <div class="section" id="buttons">
            <button type="submit" class="btn btn-large btn-success" value="Save"><i class="icon-save"></i> Save</button>
          </div>

        </div>

      </div>
    </form>
  </div>
</div>
