<div id="profile-container">
  <div class="container">
    <?= form_hidden('user_id', $user->id) ?>
    <? $this->load->view_escaped('profile/header', array("user" => $user)) ?>
    <div id="profile-tab-container" class="row">

      <ul id="profile-tabs" class="nav nav-tabs">
        <? //if (!empty($featured) || ($owns)): ?>
          <!--li <?= ($tab == 'featured') ? 'class="active"' : '' ?>><a href="<?= site_url("profile/{$user->user_name}/featured") ?>" id="profile-tabs-featured" title="Featured Work"><h2>Featured Work</h2></a></li-->
        <? //endif ?>
        <? if (!empty($portfolio) || ($owns)): ?>
          <li <?= ($tab == 'portfolio') ? 'class="active"' : '' ?>><a href="<?= site_url("profile/{$user->user_name}") ?>" id="profile-tabs-portfolio" title="Portfolio"><h2>Portfolio</h2></a></li>
        <? endif ?>
        <? if (!empty($activities) || ($owns)): ?>
          <li <?= ($tab == 'feedback') ? 'class="active"' : '' ?>><a href="<?= site_url("profile/{$user->user_name}/feedback") ?>" id="profile-tabs-feedback" title="Feedback"><h2>Feedback</h2></a></li>
        <? endif ?>
      </ul>

      <div id="profile-tab-content" class="tab-content">
        <? //if (!empty($featured) || ($owns)): ?>
          <!--div class="tab-pane <?= ($tab == 'featured') ? 'active' : 'fade' ?>" id="featured">
            <? if ($tab == 'featured'): ?>
              <? /*$this->load->view_escaped('profile/featured')*/ ?>
            <? endif ?>
          </div-->
        <? //endif ?>
        <? if (!empty($portfolio) || ($owns)): ?>
          <div class="tab-pane <?= ($tab == 'portfolio') ? 'active' : 'fade' ?>" id="portfolio">
            <? if ($tab == 'portfolio'): ?>
              <? $this->load->view_escaped('profile/portfolio') ?>
            <? endif ?>
          </div>
        <? endif ?>
        <? if (!empty($activities) || ($owns)): ?>
          <div class="tab-pane <?= ($tab == 'feedback') ? 'active' : 'fade' ?>" id="feedback">
            <? if ($tab == 'feedback'): ?>
              <? $this->load->view_escaped('profile/feedback') ?>
            <? endif ?>
          </div>
        <? endif ?>
      </div>
    </div>

  </div>
</div>
