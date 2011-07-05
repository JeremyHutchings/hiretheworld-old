<form id="job-categories-form" action="<?= HTW.'users/processCategories' ?>" method="post">
  <div class="portalHeaderEdit span-17">
    <h3>Edit Job Categories</h3>
    <div class="span-3 profileCancel last">
      <a href="#" class="btn-cancel-categories action">Cancel</a>
    </div>
    <div class="span-3 submit profileSave last">
      <a class="btn-submit-categories action" href="#">Save</a>
    </div>
  </div>
  <div class="portalContent span-17 container">
    <div class="notice span-14 append-bottom prepend-1 append-1">
      <strong id="counter">You can choose a maximum of 12 categories</strong>
    </div>
    <? foreach($categories as $category): $category = $categoryObject->load($category) ?>
    <div class="span-16 last category">
      <? // form_checkbox('category_id[]',$category->id,set_checkbox('category_id[]',$category->id),'id="category_'.$category->id.'""') ?>
      <?= form_label($category->name,'category_'.$category->id) ?>
    </div>
    <div class="span-15 prepend-1 last append-bottom">
      <? foreach($category->subCategories(false) as $subcategory): $subcategory = $subcategoryObject->load($subcategory) ?>
      <div class="span-7 subcategory">
        <?= form_checkbox('subcategory_id[]',$subcategory->id,$this->auth_user->has($subcategory),'id="subcategory_'.$subcategory->id.'" class="required"') ?>     
        <?= form_label($subcategory->name,'subcategory_'.$subcategory->id) ?>
      </div>
      <? endforeach ?>
    </div>
    <? endforeach ?> 
    <div class="span-3 prepend-9 append-1">
      <a class="btn-submit-categories action" href="#">Save</a>
    </div>
    <div class="span-3">
      <a href="#" class="btn-cancel-categories action">Cancel</a>
    </div>
 </div>
</form>
