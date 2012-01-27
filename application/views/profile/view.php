<div id="content" class="container prepend-top">
  <div class="container" id = "profile">
    <? $this->load->view('profile/header') ?>
    <div class="span-16">
      <? $this->load->view('profile/tabBar') ?>
      <? if(!$edit): ?>
        <? if($user->overviewEmpty()): ?>
          <div class = "span-16 hidden page-container" id = "overview">
            <? $this->load->view('profile/overview') ?>
          </div>
          <div class = "span-16 page-container" id = "feedback">
            <? $this->load->view('profile/feedback') ?>
          </div>
        <? else: ?>
          <div class = "span-16 page-container" id = "overview">
            <? $this->load->view('profile/overview') ?>
          </div>
          <div class = "span-16 hidden page-container" id = "feedback">
            <? $this->load->view('profile/feedback') ?>
          </div>
        <? endif ?>
      <? else: ?>
        <div class = "span-16 page-container" id = "overview">
          <? $this->load->view('profile/overview') ?>
        </div>
        <div class = "span-16 hidden page-container" id = "feedback">
          <? $this->load->view('profile/feedback') ?>
        </div>
      <? endif ?>
      <div class = "span-16 hidden page-container" id = "portfolio">
        <? $this->load->view('profile/portfolio') ?>
      </div>
    </div>
    <div class="span-7 prepend-quarter" id = "sidebar">
      <? $this->load->view('profile/sidebar') ?>
    </div>
    </div>
  </div>
</div>