<form id="search-form" method="post" action="<?= site_url('contractors/browse-by-category/search/') ?>">
  <div class="span-9">
    <?= form_input('search',$filter_parameters['search'],'class="required span-9"') ?>
  </div>
  <div class="span-6 submit last">
    <a class="action" id="search-button" href="#">Search Freelancers</a>
  </div>
  <? if( !isNull($filter_parameters['search']) ): ?>
    <div class="span-15 last">
      <a href="<?= HTW.'contractors/browse-by-category/' ?>">start a new search</a>
    </div>
  <? endif ?>
</form>
