<div id="browse-contractor-header">
  <div id="content" class="container">
    <div class="white-background span-24 prepend-top last">
      <div class="span-17 prepend-6 prepend-top append-bottom">
        <? $this->load->view('users/search-by-keyword') ?>
      </div>
      <div class="span-24">
        <h1 class="left"><a href="<?= site_url('contractors/browse-by-category') ?>"><?= $page_title ?></a></h1>
        <a href="<?= site_url('freelance/jobs/create') ?>" class="action align-right right medium wide">Post a Project</a>
      </div>
      <? $this->load->view($view_tab) ?>
    </div>
  </div>
</div>
