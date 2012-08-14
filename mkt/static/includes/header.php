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

<div class="navbar">
  <div class="container">
    <div class="nav">
      <div class="logo span-4">
        <a href="<?= site_url('') ?>" alt="HiretheWorld"><? if( empty( $og_img ) ): ?><img itemprop="image" class="logo" src="<?= site_url('application/images/logo-header.png') ?>" alt="Hire the World" /><? else : ?><img class="logo" src="<?= site_url('application/images/logo-header.png') ?>" alt="Hire the World" /><? endif ?></a>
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
      <div class="menu dropdown">
        <b>Get Started <img class="nav-arrow arrow-normal" src="<?= site_url('application/images/navigation/nav-arrow-down-grey.png') ?>"/><img class="nav-arrow arrow-invert" src="<?= site_url('application/images/navigation/nav-arrow-down-white.png') ?>"/></b>
        <ul class="list">
          <li class="first-element"><a href="<?= site_url('designtourney/projects/new/') ?>">Start a Design Contest</a></li>
          <li><a href="<?= site_url('how-it-works/contests-employers') ?>">How Design Contests Work</a></li>
          <li><a href="<?= site_url('pricing') ?>">Pricing</a></li>
          <li><a href="<?= site_url('start-a-design-project') ?>">Start a Design Project</a></li>
          <li class="last-element"><a href="<?= site_url('how-it-works/projects-employers') ?>">How Design Projects Work</a></li>

        </ul>
      </div>
      <div class="menu dropdown">
        <b>Our Work <img class="nav-arrow arrow-normal" src="<?= site_url('application/images/navigation/nav-arrow-down-grey.png') ?>"/><img class="nav-arrow arrow-invert" src="<?= site_url('application/images/navigation/nav-arrow-down-white.png') ?>"/></b>
        <ul class="list">
          <li class="first-element"><a href="<?= site_url('graphic-design/examples/all') ?>">Design Gallery</a></li>
          <li><a href="<?= site_url('browse/projects/DESIGN') ?>">Contests</a></li>
          <li><a href="<?= site_url('browse/projects/ALL') ?>">Projects</a></li>
          <li><a href="<?= site_url('browse/people/') ?>">Designers</a></li>
          <li class="last-element"><a href="<?= site_url('skills') ?>">Skills</a></li>
        </ul>
      </div>
      <div class="menu dropdown">
        <b>Earn Money <img class="nav-arrow arrow-normal" src="<?= site_url('application/images/navigation/nav-arrow-down-grey.png') ?>"/><img class="nav-arrow arrow-invert" src="<?= site_url('application/images/navigation/nav-arrow-down-white.png') ?>"/></b>
        <ul class="list">
          <li class="first-element"><a href="<?= site_url('browse/projects/ALL') ?>">Find Design Work</a></li>
          <li class="last-element"><a href="<?= site_url('referrals/inviteYourFriends') ?>">Invite Your Friends</a></li>
        </ul>
      </div>

      <div class="menu dropdown">
        <b>Help <img class="nav-arrow arrow-normal" src="<?= site_url('application/images/navigation/nav-arrow-down-grey.png') ?>"/><img class="nav-arrow arrow-invert" src="<?= site_url('application/images/navigation/nav-arrow-down-white.png') ?>"/></b>
        <ul class="list">
          <li class="first-element"><a href="<?= site_url('contests-vs-freelance') ?>">Looking for Designers?</a></li>
          <li><a href="<?= site_url('browse/projects/ALL') ?>">Looking for Work?</a></li>
          <li><a href="<?= site_url('how-it-works/contests-employers') ?>">How Contests Work</a></li>
          <li><a href="<?= site_url('how-it-works/projects-employers') ?>">How Projects Work</a></li>
          <li><a href="http://hiretheworld.zendesk.com" target="_blank">Help Center</a></li>
          <li><a href="<?= site_url('tools') ?>">Tools</a></li>
          <li class="last-element"><a href="<?= site_url('contact-us') ?>">Contact Us</a></li>
        </ul>
      </div>
    </div>
    <div class="right signed-out">
      <div class="menu">
        <a href="/users/signup" id="signup">Sign Up</a>
      </div>
      <? // if server is secure (a non blog page) ?>
      <? if (isset($protocol) && ($protocol == 'http')) : ?>
        <div class="menu">
          <a href="/users/login" id="signup">Login</a>
        </div>
      <? else: ?>
        <div id="div-login-dropdown" class="dropdown">
          <b id="login">Login</b>
          <div class="login-box">
            <div id="login-fail"></div>
            <form id="login-dropdown" action="<?= site_url('users/processLogin/true/true/') ?>" method="post" novalidate="novalidate">
            <div>
              <label for="drowpdown-user-name">Username:</label>
              <input type="text" id="drowpdown-user-name" name="user_name" value="" class="login-input span-3" minlength="2" />
              <input type="hidden" value="" name="login_action">
            </div>
            <div>
              <label for="drowpdown-password">Password:</label>
              <input type="password" id="drowpdown-password" name="password" value="" class="login-input span-3" minlength="2" />
            </div>
              <a href="#" class="action align-right small btn-login-dropdown" id="login-btn">Login</a>
            </form>
            <div class="nologin">
              <a href="<?= site_url('users/fbLogin') ?>" class="fb-login">&nbsp;</a><br />
              <a href="<?= site_url('users/forgot') ?>">Forgot Password?</a><br />
              <a href="<?= site_url('users/signup') ?>">Don't have an account? Sign up now!</a>
            </div>
          </div>
        </div>
      <? endif ?>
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
