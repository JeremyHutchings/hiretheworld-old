<script type="text/javascript">var style_version = 2;</script>
<?
  if ($this->auth_user->loggedIn())
  {
    $system_messages = $this->auth_user->systemMessages();

    // if logged in...
    // show stack of "sticky" system messages
    if (isset($system_messages) and !empty($system_messages))
    {
      echo "<div id=\"system-messages\">";
      foreach ($system_messages as $msg)
      {
        echo "<div id=\"".$msg['id']."\" class=\"hidden system-message-container span-24 system-" . ($msg['sticky']?"":"not") . "sticky\"><div class=\"system-message-content\">" . $msg['message'] . "</div></div>";
      }
      echo "</div>";
    }
?>
<div id="header">
  <input type="hidden" id="base_url" value="<?= base_url() ?>" />
  <input type="hidden" id="current_url" value="<?= current_page() ?>" />
  <input type="hidden" id="login-status" value="" />
  <input type="hidden" id="logged-in" value="<?= $this->auth_user->exists() ? 'true' : 'false' ?>" />
  <? if(((ENVIRONMENT == 'production' && $this->input->server('HTTPS')) || (ENVIRONMENT != 'production')) && isset($IncludeSessionID)): ?>
    <input type="hidden" id="username" value="<?= $this->auth_user->user_name; ?>" />
    <input type="hidden" id="auth-is-admin" value="<?= $this->auth_user->isAdministrator() ? 1 : 0 ?>" />
    <input type="hidden" id="sid" value="<?= $this->session->userdata('session_id'); ?>" />
  <? endif ?>
  <!--[if IE 7]>
  <input type="hidden" id="want_no_standards" value="<?= $this->input->cookie('no_standards') ?>" />
  <![endif]-->

  <div class="navbar navbar-static-top">
    <div class="navbar-inner">
      <div class="container">
        <a href="<?= site_url('') ?>" title="Dashboard" class="brand"><? if( empty( $og_img ) ): ?><img itemprop="image" class="logo" src="<?= site_url('mkt/images/new-wrapper/logo.png') ?>" alt="Hire the World" /><? else : ?><img class="logo" src="<?= site_url('mkt/images/new-wrapper/logo.png') ?>" alt="Hire the World" /><? endif ?></a>
        <? if( empty($og_title) ) : ?>
        <meta itemprop="name" content="HiretheWorld" />
        <? else : ?>
        <meta itemprop="name" content="<?= $og_title ?>" />
        <? endif ?>
        <meta itemprop="url" content="<?= HTW ?>" />
        <? if( empty($og_description) ): ?>
        <meta itemprop="description" content="<?= htmlspecialchars($page_description) ?>" />
        <? else: ?>
        <meta content="<?= htmlspecialchars($page_description) ?>" />
        <? endif ?>
        <!-- .btn-navbar is used as the toggle for collapsed navbar content -->
        <a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </a>

        <!-- Everything you want hidden at 940px or less, place within here -->
        <div class="nav-collapse">
          <ul class="nav">
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">Get Started<b class="caret"></b></a>
              <ul class="dropdown-menu">
                <li><a href="<?= site_url('start-a-design-contest') ?>">Start a Design Contest</a></li>
                <li><a href="<?=site_url('pricing')?>">Pricing</a></li>
                <li><a href="<?=site_url('graphic-design/examples/all')?>">Gallery</a></li>
              </ul>
            </li>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">Browse<b class="caret"></b></a>
              <ul class="dropdown-menu">
                <li><a href="<?= site_url('graphic-design/examples/all') ?>">Design Gallery</a></li>
                <li><a href="<?= site_url('browse/projects/DESIGN') ?>">Open Contests</a></li>
                <li><a href="<?= site_url('browse/people/') ?>">Designers</a></li>
                <li><a href="<?= site_url('tags/list/all/') ?>">Designs by Tag</a></li>
              </ul>
            </li>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">Earn Money<b class="caret"></b></a>
              <ul class="dropdown-menu">
                <li><a href="<?= site_url('browse/projects/OPEN') ?>">Find Design Work</a></li>
                <li><a href="<?= site_url('referrals/affiliate-program') ?>">Affiliate Program</a></li>
              </ul>
            </li>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">Help<b class="caret"></b></a>
              <ul class="dropdown-menu">
                <li><a href="<?= site_url('how-it-works/contests-employers') ?>">How Contests Work</a></li>
                <li><a href="http://hiretheworld.zendesk.com" target="_blank">Help Center</a></li>
                <li><a href="<?= site_url('forum') ?>">Forum</a></li>
                <li><a href="<?= site_url('contact-us') ?>">Contact Us</a></li>
              </ul>
            </li>
          </ul>
          <ul class="nav pull-right">
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown"><span id="countUnreadNotifications" class="badge">0</span> &nbsp;<b class="caret"></b></a>
              <ul id="notificationsDropdown" class="dropdown-menu hide">
              </ul>
            </li>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown"><?= $this->auth_user->_html->user_name ?><b class="caret"></b></a>
              <ul class="dropdown-menu">
                <li><a href="<?= site_url('/home/dashboard') ?>"><i class="icon-home"></i> Dashboard</a></li>
                <li><a href="<?= site_url('profile/'.$this->auth_user->_uri->user_name.'/') ?>"><i class="icon-user"></i> Profile</a></li>
                <li><a href="<?= site_url('financials/') ?>"><i class="icon-bar-chart"></i> Account Balance</a></li>
                <li><a href="<?= site_url('settings/') ?>"><i class="icon-cog"></i> Settings</a></li>
                <li><a href="<?= site_url('users/logout/') ?>"><i class="icon-signout"></i> Logout</a></li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<?
  } // end of if logged in
  else
  {
    // if not logged in

    // load marketing header, wrapped inside an id to support our
    // overrides
    include('mkt/static/includes/common_variables.php');
?>
    <div id="mkt-in-app">
      <?
        if (isset($light_header_footer) && $light_header_footer == true)  {
          include('mkt/static/includes/header-light.php');
        } elseif( (!isset($assets['style_version']) || $assets['style_version'] == 1) ) {
          include('mkt/static/includes/header.php');
        } elseif( $assets['style_version'] == 2 ) {
          include('mkt/static/new-wrapper/includes/header.php');
        }
      ?>
    </div>
<?
  }
?>
