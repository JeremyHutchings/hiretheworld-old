<? if( isset( $error ) ): ?>
  <div class="span-24">
    <div class="error text-center">
      <?= $error ?>
    </div>
  </div>
<? endif ?>
<div class="span-17 prepend-4 prepend-top append-bottom">
  <? $this->load->view('freelance/jobs/search-by-keyword') ?>
</div>
<div class="portalBlock span-24">
  <div class="portalHeader span-24 last">
    <h3>Search by Categories</h3>
  </div>
  <div class="portalContent span-24">
    <? foreach($categories as $category): $category = $categoryObject->load($category) ?>
      <div class="span-22 prepend-1 append-1 last category">
        <div class="span-22 last">
          <b><a href="<?= HTW.'freelance/jobs/browse-by-category/categories/'.$category->id ?>" title="Browse jobs in <?= $category->_html->name ?>" class="large"><?= $category->_html->name ?> (<?= $category->numberOfJobs() ?>)</a></b>
        </div>
        <? $index = 0; ?>
        <div class="span-21 prepend-1 last append-bottom">
          <? foreach($category->subCategories(true) as $subcategory): $subcategory = $subcategoryObject->load($subcategory) ?>
            <div class="span-5">
              <a href="<?= HTW.'freelance/jobs/browse-by-category/subcategories/'.$subcategory->id ?>" title="Browse jobs in <?= $subcategory->_html->name ?>"><?= $subcategory->_html->name ?> (<?= $subcategory->numberOfJobs() ?>)</a>
            </div>
          <? endforeach ?>
        </div>
      </div>
    <? endforeach ?>
  </div>
</div>
