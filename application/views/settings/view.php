<div id="content" class="container">
  <? // SIDEBAR ?>
  <div class="span-5 prepend-top">
  <? $this->load->view('includes/sidebar'); ?>
  </div>
  <div id="page-content" class="span-18 last">  
    <? $this->load->view('settings/header') ?>
    <? $this->load->view('settings/'.$filter_tab) ?>
  </div>
</div>