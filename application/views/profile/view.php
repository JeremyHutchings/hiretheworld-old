<div id="content" class="container">

  <div class="container" id = "profile">
    <div class="span-16 last">  
      <? $this->load->view('profile/header') ?>
      <? $this->load->view('profile/'.$page) ?>
     </div>
     <div class="span-sidebar">
     	<? $this->load->view('profile/sidebar') ?>
     </div>
  </div>
</div>