<? $this->load->view('users/browse-filter') ?>
<div id="content" class="container">
  <div class="white-background span-24 prepend-top append-bottom last">
  <? if( isset( $error ) ): ?>
    <div class="span-22 prepend-1 append-1 last">
      <div class="error text-center">
        <?= $error ?>
      </div>
    </div>
  <? endif ?>
<!--  <div class="span-22 prepend-1 append-1 prepend-top last">
    <div class="span-3 last">
      <a href="#" title="collapse categories" id="collapse">collapse</a>
    </div>
  </div>-->
  <? foreach($categories as $category): $category = $categoryObject->load($category) ?>
    <div class="span-22 last prepend-1 append-1 category">
      <div class="span-22 last">
        <b><a href="<?= site_url('contractors/browse-by-skill/'.for_url($category->_html->name).'/'.$category->id) ?>" title="Browse contractors in <?= $category->_html->name ?>" class="large"><?= $category->_html->name ?> (<?= $category->numberOfcontractors() ?>) </a></b>
      </div>
      <div class="span-21 prepend-1 append-bottom last">
        <? foreach($category->skills() as $skill): $skill = $skillObject->load($skill) ?>
          <div class="span-5">
            <a href="<?= site_url('contractors/browse-by-skill/'.for_url($category->_html->name).'/'.for_url($skill->_html->name).'/'.$skill->id) ?>" title="Browse contractors in <?= $skill->_html->name ?>"><?= $skill->_html->name ?> (<?= $skill->numberOfcontractors() ?>) </a>
          </div>
        <? endforeach ?>
      </div>
    </div>
  <? endforeach ?>
  <div class="span-22 last prepend-top">
    <hr />
  </div>
<? if( count($contractors) > 0): ?>
  <? $this->load->view('users/contractors-list') ?>
<? endif ?>
  </div>
</div>

