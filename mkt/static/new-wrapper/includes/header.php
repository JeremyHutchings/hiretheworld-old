<?php
  include('mkt/blog/wp-content/plugins/htw_integration/htw_integration.php');
  if(isset($user_data) && $user_data->logged_in)
  {
    htw_get_header();
    return;
  }
?>

<div class="navbar navbar-static-top">
  <input type="hidden" id="base_url" value="<?=HTW?>" />
  <div class="navbar-inner">
    <div class="container">
      <!-- Be sure to leave the brand out there if you want it shown -->
      <a class="brand" href="<?=site_url('') ?>"></a>

      <!-- .btn-navbar is used as the toggle for collapsed navbar content -->
      <a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </a>

      <!-- Everything you want hidden at 940px or less, place within here -->
      <div class="nav-collapse">
        <ul class="nav">
          <li><a href="<?=site_url('how-it-works/contests-employers')?>">How it Works</a></li>
          <li><a href="<?=site_url('designtourney/projects/new')?>">Pricing</a></li>
          <li><a href="<?=site_url('graphic-design/examples/all')?>">Gallery</a></li>
        </ul>
        <div class="buttons">
          <a href="<?=site_url('users/login')?>" class="btn btn-large">Sign In</a>
          <a href="<?=site_url('designtourney/projects/new')?>" class="btn btn-large btn-primary">Start a Project</a>
        </div>
      </div>

    </div>
  </div>
</div>