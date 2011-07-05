<div id="header-yellow">
  <div class="container">
    <h1><?= $page_title ?></h1>
  </div>
</div>
<div id="content" class="container">
  <div class="white-background span-24 prepend-top append-bottom last">
    <form id="interests-form" action="<?= site_url('users/processCategories') ?>" method="post">
      <div class="portalBlock span-24 prepend-top">
        <div class="portalHeader span-24">
          <h3>Job Categories</h3>
        </div>
        <div class="portalContent container prepend-top span-24">
          <div class="notice span-21 append-bottom prepend-1 append-1"><strong id="counter"></strong></div>
          <? foreach($categories as $category): $category = $categoryObject->load($category) ?>
            <div class="prepend-1 span-23 last category">
              <strong><?= $category->name ?></strong>
            </div>
            <div class="span-22 prepend-2 last append-bottom">
              <? foreach($category->subCategories(false) as $subcategory): $subcategory = $subcategoryObject->load($subcategory) ?>
                <div class="span-7 subcategory">
                  <?= form_checkbox('subcategory_id[]',$subcategory->id,$this->auth_user->has($subcategory),'id="subcategory_'.$subcategory->id.'" class="required"') ?>     
                  <?= form_label($subcategory->name,'subcategory_'.$subcategory->id,array('class'=>'font-weight-normal')) ?>
                </div>
              <? endforeach ?>
            </div>
          <? endforeach ?> 
          <div class="span-24 last prepend-top">
            <div class="span-3 prepend-19"><a class="btn-submit action large" href="#">Submit</a></div>
          </div>
        </div>
      </div>
      <?= form_hidden('redirect', $redirect) ?>
    </form>
  </div>
</div>
