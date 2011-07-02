<div id="browse-results">
  <div class="span-16 prepend-6 prepend-top append-bottom">
    <? $this->load->view('freelance/jobs/search-by-keyword') ?>
  </div>
  <? // DYNAMIC FILTERS ?>
    <div id="filter" class="portalBlock span-6">
      <form id="filter-form" method="post" action="<?= HTW.'freelance/jobs/browse/(NULL)/(NULL)/1/true/' ?>">
        <?= form_hidden('page_number',$page_number) ?>
        <?= form_hidden('last-page-number',$pagination->last_page_number()) ?>
        <?= form_hidden('search',$filter_parameters['search']) ?>
        <div class="portalHeaderEdit span-6">
          <h3>&nbsp;Filter</h3>
        </div>
        <? $this->load->view('freelance/jobs/browse-jobs-filters') ?>
      </form>
    </div>
  <? // RESULT LIST ?>
  <div class="span-17 last">
    <? if($pagination->total_rows > 1): ?>
    <div class="span-10 prepend-8 last pagination append-bottom">
      <div class="right">
        <?= $pagination->create_links() ?>
      </div>
    </div>
    <? endif ?>
    <? $this->load->view('freelance/jobs/browse-jobs-result') ?>
    <div class="span-10 prepend-8 last pagination">
      <div class="right">
        <?= $pagination->create_links() ?>
      </div>
    </div>
  </div>
</div>
