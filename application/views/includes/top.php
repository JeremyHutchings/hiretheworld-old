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
        echo "<div class=\"hidden system-message-container span-24 system-" . ($msg['sticky']?"":"not") . "sticky\"><div class=\"system-message-content\">" . $msg['message'] . "</div></div>";
      }
      echo "</div>";
    }
?>
<div id="header">
  <input type="hidden" id="base_url" value="<?= base_url() ?>" />
  <input type="hidden" id="htw_url" value="<?= site_url() ?>" />
  <input type="hidden" id="current_url" value="<?= current_page() ?>" />

  <div class="container" id="header-nav">
    <div id="logo" class="span-5">
      <a href="<?= site_url() ?>"><img itemprop="image" src="<?= site_url('application/images/nav-logo.png') ?>" alt="Hire the World" /></a>
      <meta itemprop="name" content="HiretheWorld" />
      <meta itemprop="url" content="<?= HTW ?>" />
      <meta itemprop="description" content="<?= $page_description ?>" />
    </div>
    <div class="span-19 last">
      <ul id="nav" class="dropdown">
        <? // Dashboard section (for logged in users) ?>
        <li class="<?= ($assets['category'] == 'home')? 'emptyNav-active' : 'nav-inactive' ?>">
          <a class="aTop" href="<?= site_url() ?>">Dashboard</a>
        </li>
        <? // Hire (for logged in users) ?>
        <li class="<?= ($assets['category'] == 'my jobs')? 'nav-active' : 'nav-inactive' ?>">
          <a class="aTop" href="<?= site_url('/freelance/jobs/create/') ?>">Hire</a>
          <ul>
            <li><a href="<?= site_url('/freelance/jobs/create/') ?>">Post a Job</a></li>
            <li><a href="<?= site_url('contractors/browse-by-category/') ?>">Browse Contractors</a></li>
          </ul>
        </li>
        <? // My Contests section (for logged in users) ?>
        <li class="<?= ($assets['category'] == 'start-a-contest')? 'nav-active' : 'nav-inactive' ?>">
          <a class="aTop" href="<?= site_url('start-a-contest/') ?>">Start a Contest</a>
          <ul>
            <li><a href="<?= site_url('/designtourney/projects/new/') ?>">Design Contests</a></li>
            <li><a href="<?= site_url('/idea-contests/projects/new/') ?>">Idea Contest</a></li>
          </ul>
        </li>

        <? // Browse section ?>
        <li class="<?= ($assets['category'] == 'browse')? 'nav-active' : 'nav-inactive' ?>">
          <? if ($this->auth_user->isProvider()): ?>
            <a class="aTop" href="<?= site_url('browse/OPEN') ?>">Find Work</a>
          <? else: ?>
            <a class="aTop" href="<?= site_url('browse/ALL') ?>">Find Work</a>
          <? endif ?>
          <ul>
            <li><a href="<?= site_url('browse/OPEN') ?>">Find Jobs &amp; Contests</a></li>
            <li><a href="<?= site_url('contractors/browse-by-category/') ?>">Find Contractors</a></li>
          </ul>
        </li>
      </ul>

      <? // For registered users, show a special part of the navigation with icons ?>
      <ul id="navRight" class="dropdown">
        <? // Help section ?>
        <li class="navIcon <?= ($assets['category'] == 'help')? 'emptyNav-active' : 'nav-inactive' ?>">
          <a id="navHelp" href="http://hiretheworld.zendesk.com" class="aTop nothingNew">
            <img class="normal" src="<?= site_url('application/images/navigation/navigation-help.png') ?>" alt="Help" />
            <img class="invert hide" src="<?= site_url('application/images/navigation/navigation-help-active.png') ?>" alt="Help" />
          </a>
          <ul>
            <li><a href="http://hiretheworld.zendesk.com" target="_blank">Help Center</a></li>
            <li><a href="http://hiretheworld.zendesk.com/entries/481729-frequently-asked-questions" target="_blank">FAQ</a></li>
            <li><a href="<?= site_url('contact-us') ?>">Contact Us</a></li>
            <li id ="searchRow">
              <img id="searchLeft" src="<?= site_url('application/images/search-left.png') ?>" />
              <div id="searchBg"><form id="searchForm"><input id="searchText" /></form></div>
              <a href="#" id="searchBtn"><img src="<?= site_url('application/images/search-button.png') ?>" /></a>
            </li>
          </ul>
        </li>
        
        <? // Notifications section ?>
        <li class="navIcon <?= ($assets['category'] == 'notifications')? 'emptyNav-active' : 'nav-inactive' ?>">
          <div id="countUnreadNotifications" class="messageCount hidden"><?= $this->auth_user->newNotifications() ?></div>
          <a id="navNotifications" href="<?= site_url('notifications') ?>" class="aTop <?= ($this->auth_user->newNotifications()>0)?'':'nothingNew' ?>">
            <img class="normal" src="<?= site_url('application/images/navigation/navigation-notifications.png') ?>" alt="Notifications" />
            <img class="invert hide" src="<?= site_url('application/images/navigation/navigation-notifications-active.png') ?>" alt="Notifications" />
          </a>
          <div id="notificationsDropdown" class="hide"></div>
        </li>
        <? // Messages section ?>
        <li class="navIcon <?= ($assets['category'] == 'messages')? 'nav-active' : 'nav-inactive' ?>">
          <div id="countUnreadMessages" class="messageCount hidden"><?= $this->auth_user->newMessages() ?></div>
          <a id="navMessages" href="<?= site_url('messages/') ?>" class="aTop <?= ($this->auth_user->newMessages()>0)?'':'nothingNew' ?>">
            <img class="normal" src="<?= site_url('application/images/navigation/navigation-messages.png') ?>" alt="Messages (<?= $this->auth_user->newMessages() ?>)" />
            <img class="invert hide" src="<?= site_url('application/images/navigation/navigation-messages-active.png') ?>" alt="Messages (<?= $this->auth_user->newMessages() ?>)" />
          </a>
          <div id="messagesDropdown" class="hide"></div>
        </li>
        <? // Financials section ?>
        <li class="navIcon <?= ($assets['category'] == 'account')? 'nav-active' : 'nav-inactive' ?>">
          <a id="navFinancials" href="<?= site_url('financials/') ?>" class="aTop nothingNew">
            <img class="normal" src="<?= site_url('application/images/navigation/navigation-financials.png') ?>" alt="Financials" />
            <img class="invert hide" src="<?= site_url('application/images/navigation/navigation-financials-active.png') ?>" alt="Financials" />
          </a>
          <ul>
            <li><a href="<?= site_url('financials/') ?>" title="Financial Transactions">Financial Transactions</a></li>
            <li><a href="<?= site_url('financials/payments/') ?>" title="Payment Methods">Payment Methods</a></li>
            <li><a href="<?= site_url('financials/withdrawals/') ?>" title="Withdrawal Methods">Withdrawal Methods</a></li>
          </ul>
        </li>
        <? // Profile section ?>
        <li class="<?= ($assets['category'] == 'settings')? 'nav-active' : 'nav-inactive' ?>" id="profileMenu">
          <a href="<?= site_url('profile/'.$this->auth_user->_html->user_name.'/') ?>" class="aTop">
            <?= $this->auth_user->_html->user_name ?>
            <img class="normal" src="<?= site_url('application/images/navigation/nav-profile.png') ?>" />
            <img class="invert hide" src="<?= site_url('application/images/navigation/nav-profile-active.png') ?>" />
          </a>
          <ul>
            <li><a href="<?= site_url('profile/'.$this->auth_user->_html->user_name.'/') ?>">Profile</a></li>
            <li><a href="<?= site_url('notifications/settings/') ?>">Settings</a></li>
            <li><a href="<?= site_url('users/logout/') ?>" id="logout">Logout</a></li>
          </ul>
        </li>
      </ul>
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
      <input type="hidden" id="base_url" value="<?= base_url() ?>" />
      <input type="hidden" id="htw_url" value="<?= site_url() ?>" />
      <input type="hidden" id="current_url" value="<?= current_page() ?>" />
      <? include('mkt/static/includes/header.php'); ?>
    </div>
<?
  }
?>
