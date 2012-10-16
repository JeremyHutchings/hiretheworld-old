<?php
  include('mkt/blog/wp-content/plugins/htw_integration/htw_integration.php');
  if(isset($user_data) && $user_data->logged_in)
  {
    htw_get_header();
    return;
  }
?>

<!--[if lt IE 8]>
<input type="hidden" id="htw_url" value="<?= site_url('') ?>" />
<input type="hidden" id="want_no_standards" value="<?= isset($_COOKIE['no_standards']) ? $_COOKIE['no_standards'] : '' ?>" />
<![endif]-->

<input type="hidden" id="base_url" value="<?=HTW?>" />
<input type="hidden" id="login-status" value="" />

<div class="navbar navbar-static-top">
  <div class="container">
    <div class="nav">
      <div class="logo span-5">
        <a href="<?= site_url('') ?>" alt="HiretheWorld"><? if( empty( $og_img ) ): ?><img itemprop="image" class="logo" src="<?= site_url('mkt/images/new-wrapper/logo.png') ?>" alt="Hire the World" /><? else : ?><img class="logo" src="<?= site_url('mkt/images/new-wrapper/logo.png') ?>" alt="Hire the World" /><? endif ?></a>
        <? if( empty($og_title) ) : ?>
        <meta itemprop="name" content="HiretheWorld" />
        <? else : ?>
        <meta itemprop="name" content="<?= $og_title ?>" />
        <? endif ?>
        <meta itemprop="url" content="<?= HTW ?>" />
        <? if( empty( $og_description ) ):?>
        <meta itemprop="description" content="<?= $page_description ?>" />
        <? else: ?>
        <meta content="<?= $page_description ?>" />
        <? endif ?>
      </div>
      <div class="menu">
        <a href="<?= site_url('how-it-works/contests-employers') ?>">How It Works</a>
      </div>
      <div class="menu">
        <a href="<?= site_url('designtourney/projects/new/') ?>">Pricing</a>
      </div>
      <div class="menu">
        <a href="<?= site_url('graphic-design/examples/all') ?>">Gallery</a>
      </div>
    </div>
    <div class="right signed-out">
      <div class="buttons">
        <a href="<?=site_url('users/login')?>" class="btn btn-large">Sign In</a>
        <a href="<?=site_url('designtourney/projects/new')?>" class="btn btn-large btn-primary">Start a Project</a>
      </div>
    </div>
  </div>
</div>
<!--[if lt IE 8]>
<a href="#">
  <div id="want_standards">
    <img src="<?= site_url('application/images/new-browser-icons.png') ?>" alt="new browsers" />
  </div>
</a>
<![endif]-->
