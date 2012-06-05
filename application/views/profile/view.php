<div id="content" class="container prepend-top">
  <div class="container" id = "profile">
    <?= form_hidden('user_id', $user->id) ?>
    <? $this->load->view('profile/header', array("user" => $user)) ?>
    <div class="span-17">
      <? $this->load->view('profile/tabBar') ?>
      <? if(!$edit): ?>
        <? if(!$user->overviewEmpty()): ?>
          <div class = "span-17 page-container container <?= $user->overviewEmpty() ? 'hidden' :''  ?>" id = "overview">
            <? $this->load->view('profile/overview') ?>
          </div>
        <? endif ?>
        <? if($numberOfActivities > 0): ?>
          <div class = "span-17 page-container container <?= !$user->overviewEmpty() || $numberOfActivities == 0 ? 'hidden' :''  ?>" id = "feedback">
            <? $this->load->view('profile/feedback') ?>
          </div>
        <? endif ?>
        <? if(!empty($portfolio)): ?>
          <div class = "span-17 page-container container <?= !$user->overviewEmpty() || $numberOfActivities != 0 || empty($portfolio) ? 'hidden' :''  ?>" id = "portfolio">
            <? $this->load->view('profile/portfolio') ?>
          </div>
        <? endif ?>
        <? if(!$owns && ($user->isProvider() || (!$user->isProvider() && !$user->isClient()))): ?>
          <div class = "span-17 page-container container <?= !$user->overviewEmpty() && $numberOfActivities != 0 && empty($portfolio) ? '' : 'hidden' ?>" id = "hire-me">
            <? $this->load->view('profile/hire-me') ?>
          </div>
        <? endif ?>
      <? else: ?>
        <div class = "span-17 page-container container" id = "overview">
          <? $this->load->view('profile/overview') ?>
        </div>
        <div class = "span-17 page-container container hidden" id = "feedback">
          <? $this->load->view('profile/feedback') ?>
        </div>
        <div class = "span-17 page-container container hidden" id = "portfolio">
          <? $this->load->view('profile/portfolio') ?>
        </div>
      <? endif ?>
    </div>
    <div class="span-7 last right" id = "sidebar">
      <? $this->load->view('profile/sidebar') ?>
    </div>
    </div>
  </div>
</div>
