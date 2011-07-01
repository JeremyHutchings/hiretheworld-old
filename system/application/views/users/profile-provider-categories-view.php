<? // JOB CATEGORIES VIEW WIDGET ?>
<div id="categoriesView" class="portalBlock span-17">
  <div class="portalHeader span-17 last">
    <h3>Job Categories</h3>
    <? if( $edit ): ?>
    <div class="profileEdit span-3 last">
      <a href="#" class="action" id="edit-categories">
        <img src="<?= HTW.'system/application/images/icon/CTA-edit-icon.png' ?>" />&nbsp;edit
      </a>
    </div>
    <? endif; ?>
  </div>
  <div class="portalContent span-17">
  <? $br = ""; ?>
  <? foreach($user->categories() as $category): $category = $categoryObject->load($category) ?>
    <?= $br ?>
    <div class="span-5 append-bottom last"><strong><?= $category->name ?></strong></div>
    <div class="span-12 append-bottom last"><?= commaDelimit($user->subcategories($category),'name') ?></div>
    <? $br = '<hr class="span-16" />'; ?>
  <? endforeach ?> 
  </div>
</div>
