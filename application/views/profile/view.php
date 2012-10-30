<div id="profile-container">
  <div class="container">
    <?= form_hidden('user_id', $user->id) ?>
    <? $this->load->view_escaped('profile/header', array("user" => $user)) ?>
    <div id="profile-tab-container" class="row">

      <ul id="profile-tabs" class="nav nav-tabs">
        <li><a href="#" id="profile-tabs-portfolio" title="Portfolio" data-toggle="tab"><h2>Portfolio</h2></a></li>
        <li><a href="#" id="profile-tabs-winningdesigns" title="Winning Designs" data-toggle="tab"><h2>Winning Designs</h2></a></li>
        <li><a href="#" id="profile-tabs-feedback" title="Feedback" data-toggle="tab"><h2>Feedback</h2></a></li>
      </ul>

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
      <div id="profile-tab-content" class="tab-content">
        <? if(!empty($portfolio) or ($owns)): ?>
          <div class="tab-pane fade" id="portfolio">
            <? $this->load->view_escaped('profile/portfolio') ?>
          </div>
        <? endif ?>
        <div class="tab-pane fade" id="feedback">
          <? $this->load->view_escaped('profile/feedback') ?>
        </div>
      </div>
    </div>
  </div>
</div>
