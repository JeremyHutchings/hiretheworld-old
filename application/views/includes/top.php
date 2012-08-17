<div id="ie7-compat-dummy"></div>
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

  <div class="navbar">
    <div class="container">
      <div class="nav">
        <div class="logo span-4">
          <a href="<?= site_url('') ?>" title="Dashboard" class="dashboard-link"><? if( empty( $og_img ) ): ?><img itemprop="image" class="logo" src="<?= site_url('application/images/logo-header.png') ?>" alt="Hire the World" /><? else : ?><img class="logo" src="<?= site_url('application/images/logo-header.png') ?>" alt="Hire the World" /><? endif ?></a>
          <? if( empty($og_title) ) : ?>
          <meta itemprop="name" content="HiretheWorld" />
          <? else : ?>
          <meta itemprop="name" content="<?= $og_title ?>" />
          <? endif ?>
          <meta itemprop="url" content="<?= HTW ?>" />
          <? if( empty($og_description) ): ?>
          <meta itemprop="description" content="<?= $page_description ?>" />
          <? else: ?>
          <meta content="<?= $page_description ?>" />
          <? endif ?>
        </div>
        <div class="menu dropdown">
          <b>Get Started <img class="nav-arrow arrow-normal" src="<?= site_url('application/images/navigation/nav-arrow-down-grey.png') ?>"/><img class="nav-arrow arrow-invert" src="<?= site_url('application/images/navigation/nav-arrow-down-white.png') ?>"/></b>
          <ul class="list">
            <li class="first-element"><a href="<?= site_url('designtourney/projects/new/') ?>">Start a Design Contest</a></li>
            <li><a href="<?= site_url('how-it-works/contests-employers') ?>">How Contests Work</a></li>
            <li><a href="<?= site_url('designtourney/projects/new/') ?>">Pricing</a></li>
            <li><a href="<?= site_url('start-a-design-project') ?>">Start a Design Project</a></li>
            <li class="last-element"><a href="<?= site_url('how-it-works/projects-employers') ?>">How Projects Work</a></li>
          </ul>
        </div>
        <div class="menu dropdown">
          <b>Our Work <img class="nav-arrow arrow-normal" src="<?= site_url('application/images/navigation/nav-arrow-down-grey.png') ?>"/><img class="nav-arrow arrow-invert" src="<?= site_url('application/images/navigation/nav-arrow-down-white.png') ?>"/></b>
          <ul class="list">
            <li class="first-element"><a href="<?= site_url('graphic-design/examples/all') ?>">Design Gallery</a></li>
            <li><a href="<?= site_url('browse/projects/DESIGN') ?>">Open Contests</a></li>
            <li><a href="<?= site_url('browse/projects/OPEN') ?>">Open Projects</a></li>
            <li><a href="<?= site_url('browse/people/') ?>">Designers</a></li>
            <li class="last-element"><a href="<?= site_url('skills') ?>">Skills</a></li>
          </ul>
        </div>
        <div class="menu dropdown">
          <b>Earn Money <img class="nav-arrow arrow-normal" src="<?= site_url('application/images/navigation/nav-arrow-down-grey.png') ?>"/><img class="nav-arrow arrow-invert" src="<?= site_url('application/images/navigation/nav-arrow-down-white.png') ?>"/></b>
          <ul class="list">
            <li class="first-element"><a href="<?= site_url('browse/projects/OPEN') ?>">Find Design Work</a></li>
            <li class="last-element"><a href="<?= site_url('referrals/inviteYourFriends') ?>">Invite Your Friends</a></li>
          </ul>
        </div>
        <div class="menu dropdown">
          <b>Help <img class="nav-arrow arrow-normal" src="<?= site_url('application/images/navigation/nav-arrow-down-grey.png') ?>"/><img class="nav-arrow arrow-invert" src="<?= site_url('application/images/navigation/nav-arrow-down-white.png') ?>"/></b>
          <ul class="list">
            <li class="first-element"><a href="<?= site_url('contests-vs-freelance') ?>">Looking for Designers?</a></li>
            <li><a href="<?= site_url('browse/projects/OPEN') ?>">Looking for Work?</a></li>
            <li><a href="<?= site_url('how-it-works/projects-employers') ?>">How Projects Work</a></li>
            <li><a href="<?= site_url('how-it-works/contests-employers') ?>">How Contests Work</a></li>
            <li><a href="http://hiretheworld.zendesk.com" target="_blank">Help Center</a></li>
            <li><a href="<?= site_url('forum') ?>">Forum</a></li>
            <li><a href="<?= site_url('tools') ?>">Tools</a></li>
            <li class="last-element"><a href="<?= site_url('contact-us') ?>">Contact Us</a></li>
          </ul>
        </div>
      </div>
      <div class="right">
        <div class="menu dropdown">
          <a href="<?= site_url('profile/'.$this->auth_user->_uri->user_name.'/') ?>"><?= $this->auth_user->_html->user_name ?> <img class="nav-arrow arrow-normal" src="<?= site_url('application/images/navigation/nav-arrow-down-grey.png') ?>"/><img class="nav-arrow arrow-invert" src="<?= site_url('application/images/navigation/nav-arrow-down-white.png') ?>"/></a>
          <ul class="list">
            <li class="first-element"><a href="<?= site_url('/home/dashboard') ?>">Dashboard</a></li>
            <li><a href="<?= site_url('profile/'.$this->auth_user->_uri->user_name.'/') ?>">Profile</a></li>
            <li><a href="<?= site_url('settings/') ?>">Settings</a></li>
            <li class="last-element"><a href="<?= site_url('users/logout/') ?>">Logout</a></li>
          </ul>
        </div>
        <div class="menu home">
          <a href="/">
            <img itemprop="image" class="home dashboard-link" src="<?= site_url('application/images/navigation/home.png') ?>" alt="home">
          </a>
        </div>
        <div class="icon dropdown" id="financials">
          <b><img class="nav-icon" src="<?= site_url('application/images/navigation/navigation-financials.png') ?>" alt="financials" /></b>
          <ul class="list">
            <li class="first-element"><a href="<?= site_url('financials/') ?>" title="Financial Transactions">Financial Activities</a></li>
            <li><a href="<?= site_url('financials/payments/') ?>" title="Payment Methods">Payment Methods</a></li>
            <li class="last-element"><a href="<?= site_url('financials/withdrawals/') ?>" title="Withdrawal Methods">Withdrawal Methods</a></li>
          </ul>
        </div>
        <div class="icon dropdown messages" id="messages">
          <div id="countUnreadMessages" class="messageCount hidden"><?= $this->auth_user->newMessages() ?></div>
          <a id="navMessages" href="<?= site_url('messages/') ?>"><img class="nav-icon normal" src="<?= site_url('application/images/navigation/navigation-messages.png') ?>" alt="Messages (<?= $this->auth_user->newMessages() ?>)" /><img class="nav-icon invert" src="<?= site_url('application/images/navigation/navigation-messages-active.png') ?>" alt="Messages (<?= $this->auth_user->newMessages() ?>)" />
          </a>
          <div id="messagesDropdown" class="hide"></div>
        </div>
        <div class="icon dropdown notifications" id="notifications">
          <a id="navNotifications" href="<?= site_url('notifications/') ?>">
            <div id="countUnreadNotifications" class="messageCount hidden"><?= $this->auth_user->newNotifications() ?></div>
            <img class="nav-icon normal" src="<?= site_url('application/images/navigation/navigation-notifications.png') ?>" alt="Notifications" />
            <img class="nav-icon invert" src="<?= site_url('application/images/navigation/navigation-notifications-active.png') ?>" alt="Notifications" />
          </a>
          <div id="notificationsDropdown" class="hide"></div>
        </div>
      </div>
      <!--[if IE 7]>
      <a href="#">
        <div id="want_standards">
          <img src="<?= site_url('application/images/new-browser-icons.png') ?>" alt="new browsers" />
        </div>
      </a>
      <![endif]-->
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
        } else {
          include('mkt/static/includes/header.php');
        }
      ?>
    </div>
<?
  }
?>
