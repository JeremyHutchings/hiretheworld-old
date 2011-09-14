<form id="search-form" method="post" action="<?= site_url('contractors/browse-by-category/search/') ?>">
  <div class="span-9">
    <?= form_input('search',$filter_parameters['search'],'class="required span-9"') ?>
  </div>
  <div class="span-6 submit last">
    <a class="action" id="search-button" href="#">Search Contractors</a>
  </div>
</form>
