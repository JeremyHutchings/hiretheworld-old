<div id="workroom" class="container prepend-top">
  <div class="span-24">
    <? $this->load->view('freelance/assignments/header'); ?>
  </div>

  <div class="span-5 last">
    <? $this->load->view('freelance/assignments/sidebar'); ?>
  </div>

  <div id= "workroom-content" class="span-19 last append-bottom">
    <div id="files-header" class="span-17 prepend-top prepend-1 append-1">
      <span class="header-xlg span-12">Files</span>
      <a href="<?= site_url('freelance/jobs/view/').$job->id ?>" class="action small right span-3">Upload Files</a>
      <hr />
    </div>

    <div id="files" class="span-17 prepend-1 append-1">
      
    </div>
  </div>
</div>
