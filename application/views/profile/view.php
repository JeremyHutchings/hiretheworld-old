<div id="content" class="container prepend-top">
  <div class="container" id = "profile">
    <? $this->load->view('profile/header') ?>
    <div class="span-16">
      <? $this->load->view('profile/tabBar') ?>
      <? if(!$edit): ?>
        <? if(!$user->overviewEmpty()): ?>
          <div class = "span-16 page-container <?= $user->overviewEmpty() ? 'hidden' :''  ?>" id = "overview">
            <? $this->load->view('profile/overview') ?>
          </div>
        <? endif ?>
        <? if($numberOfActivities > 0): ?>
          <div class = "span-16 page-container <?= !$user->overviewEmpty() || $numberOfActivities == 0 ? 'hidden' :''  ?>" id = "feedback">
            <? $this->load->view('profile/feedback') ?>
          </div>
        <? endif ?>
        <? if(!empty($portfolio)): ?>
          <div class = "span-16 page-container <?= !$user->overviewEmpty() || $numberOfActivities != 0 || empty($portfolio) ? 'hidden' :''  ?>" id = "portfolio">
            <? $this->load->view('profile/portfolio') ?>
          </div>
        <? endif ?>
      <? else: ?>
        <div class = "span-16 page-container" id = "overview">
          <? $this->load->view('profile/overview') ?>
        </div>
        <div class = "span-16 page-container hidden" id = "feedback">
          <? $this->load->view('profile/feedback') ?>
        </div>
        <div class = "span-16 page-container hidden" id = "portfolio">
          <? $this->load->view('profile/portfolio') ?>
        </div>
      <? endif ?>
    </div>
    <div class="span-7 prepend-quarter" id = "sidebar">
      <? $this->load->view('profile/sidebar') ?>
    </div>
    </div>
  </div>
</div>