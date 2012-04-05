<form id="search-form" method="post" action="<?= site_url('contractors/browse-by-category/search/') ?>">
  <div class="span-9">
    <?= form_input('search',$filter_parameters['search'],'class="required span-9"') ?>
  </div>
  <div class="span-3 submit last">
    <a class="action multi-click" id="search-button" href="#">Search</a>
  </div>
</form>
