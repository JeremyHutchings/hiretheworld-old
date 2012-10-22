<? $edit = "" ?>
<? if($owns): $edit = "editable"; endif ?>

<div class="container" id="content">
  <div class="container" id="profile">
    <?= form_hidden('user_id', $user->id) ?>
    <? $this->load->view_escaped('profile/header', array("user" => $user)) ?>
    <div class="">
      <? $this->load->view_escaped('profile/tabBar') ?>
      <!--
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
      -->
      <? if(!empty($portfolio) or ($owns)): ?>
        <div class="page-container container <?= !$user->overviewEmpty() || $numberOfActivities != 0 || empty($portfolio) ? 'hidden' :''  ?>" id="portfolio">
          <? $this->load->view_escaped('profile/portfolio') ?>
        </div>
      <? endif ?>
      <div class="page-container container hidden" id="feedback">
        <? $this->load->view_escaped('profile/feedback') ?>
      </div>
    </div>
  </div>
</div>
