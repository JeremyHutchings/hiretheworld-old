<div id="browse-contractor-header">
  <div id="header-yellow">
    <div class="container">
      <h1><a href="<?= site_url('contractors/browse-by-category') ?>"><?= $page_title ?></a></h1>
    </div>
  </div>
  <div id="content" class="container">
    <div class="white-background span-24 prepend-top last">
      <? $this->load->view($view_tab) ?>
    </div>
  </div>
</div>
