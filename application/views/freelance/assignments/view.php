<div id="content" class="container prepend-top workroom">
  <div class="span-24">
    <? $this->load->view('freelance/assignments/header'); ?>
  </div>

  <div class="span-5 last">
    <? $this->load->view('freelance/assignments/sidebar'); ?>
  </div>

  <div id= "workroom-content" class="span-19 last append-bottom">
    <? $this->load->view('freelance/assignments/'.$page); ?>
  </div>
</div>