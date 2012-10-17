<div id="content" class="container prepend-top">
  <div class="container frame grey table span-24" id = "profile">
    <?= form_hidden('user_id', $user->id) ?>
    <? $this->load->view_escaped('profile/header', array("user" => $user)) ?>
    <div class="span-17">
      <? $this->load->view_escaped('profile/tabBar') ?>
      <? if(!$edit): ?>
        <? if(!$user->overviewEmpty()): ?>
          <div class = "span-17 page-container container <?= $user->overviewEmpty() ? 'hidden' :''  ?>" id = "overview">
            <? $this->load->view_escaped('profile/overview') ?>
          </div>
        <? endif ?>
        <? if($numberOfActivities > 0): ?>
          <div class = "span-17 page-container container <?= !$user->overviewEmpty() || $numberOfActivities == 0 ? 'hidden' :''  ?>" id = "feedback">
            <? $this->load->view_escaped('profile/feedback') ?>
          </div>
        <? endif ?>
        <? if(!empty($portfolio)): ?>
          <div class = "span-17 page-container container <?= !$user->overviewEmpty() || $numberOfActivities != 0 || empty($portfolio) ? 'hidden' :''  ?>" id = "portfolio">
            <? $this->load->view_escaped('profile/portfolio') ?>
          </div>
        <? endif ?>
        <? if(!$owns): ?>
          <div class = "span-17 page-container container <?= !$user->overviewEmpty() && $numberOfActivities != 0 && empty($portfolio) ? '' : 'hidden' ?>" id = "hire-me">
            <? $this->load->view_escaped('profile/hire-me') ?>
          </div>
        <? endif ?>
      <? else: ?>
        <div class = "span-17 page-container container" id = "overview">
          <? $this->load->view_escaped('profile/overview') ?>
        </div>
        <div class = "span-17 page-container container hidden" id = "feedback">
          <? $this->load->view_escaped('profile/feedback') ?>
        </div>
        <div class = "span-17 page-container container hidden" id = "portfolio">
          <? $this->load->view_escaped('profile/portfolio') ?>
        </div>
      <? endif ?>
    </div>
    <div class="span-7 last right" id = "sidebar">
      <? $this->load->view_escaped('profile/sidebar') ?>
    </div>
    </div>
  </div>
</div>
