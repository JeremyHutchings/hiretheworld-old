<div id="profile-container">
  <div class="container">
    <?= form_hidden('user_id', $user->id) ?>
    <? $this->load->view_escaped('profile/header', array("user" => $user)) ?>
    <div id="profile-tab-container" class="row">

      <ul id="profile-tabs" class="nav nav-tabs">
        <? //if(!empty($featured) or ($owns)): ?>
          <!--li><a href="#featured" id="profile-tabs-featured" title="Featured Work" data-toggle="tab"><h2>Featured Work</h2></a></li-->
        <? //endif ?>
        <? if(!empty($portfolio) or ($owns)): ?>
          <li><a href="#portfolio" id="profile-tabs-portfolio" title="Portfolio" data-toggle="tab"><h2>Portfolio</h2></a></li>
        <? endif ?>
        <li><a href="#feedback" id="profile-tabs-feedback" title="Feedback" data-toggle="tab"><h2>Feedback</h2></a></li>
      </ul>

      <div id="profile-tab-content" class="tab-content">
        <? //if(!empty($featured) or ($owns)): ?>
          <!--div class="tab-pane fade" id="featured">
            <? /*$this->load->view_escaped('profile/featured')*/ ?>
          </div-->
        <? //endif ?>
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
