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
  <? // TOP half of header: logo, view, and help ?>
  <div class="container" id="header-top">
    <input type="hidden" id="base_url" value="<?= base_url() ?>" />
    <input type="hidden" id="htw_url" value="<?= site_url() ?>" />
    <input type="hidden" id="current_url" value="<?= current_page() ?>" />

    <? // Logo and Bar section ?>
    <div id="logo">
      <a href="<?= site_url() ?>"><img src="<?= site_url('application/images/nav-logo.png') ?>" alt="Hire the World" /></a>
      <meta itemprop="name" content="HiretheWorld" />
      <meta itemprop="url" content="<?= HTW ?>" />
      <meta itemprop="description" content="<?= $page_description ?>" />
    </div>
    <div id="logoBar">
      <img src="<?= site_url('application/images/nav-bar.png') ?>" />
    </div>
    <? // User Type View section ?>
    <? if( $this->auth_user->isClient() and $this->auth_user->hasRole(htw_user::$_USER_TYPES['Provider']) ): ?>
      <div id="viewCurrent">Your Current View:</div>
      <div id="viewType">Employer</div>
      <div id="viewSwitch"><a href="<?= site_url('users/setType/Provider/') ?>">Switch to Contractor view</a></div>
    <? elseif( $this->auth_user->isProvider() and $this->auth_user->hasRole(htw_user::$_USER_TYPES['Client']) ): ?>
      <div id="viewCurrent">Your Current View:</div>
      <div id="viewType">Contractor</div>
      <div id="viewSwitch"><a href="<?= site_url('users/setType/Client/') ?>">Switch to Employer view</a></div>
    <? elseif( $this->auth_user->isClient() ): ?>
      <div id="viewCurrent">Your Current View:</div>
      <div id="viewType">Employer</div>
      <div id="viewSwitch"><a href="<?= site_url('profile/'.$this->auth_user->_html->user_name.'/') ?>">Activate your Contractor account</a></div>
    <? elseif( $this->auth_user->isProvider() ): ?>
      <div id="viewCurrent">Your Current View:</div>
      <div id="viewType">Contractor</div>
      <div id="viewSwitch"><a href="<?= site_url('profile/'.$this->auth_user->_html->user_name.'/') ?>">Activate your Employer account</a></div>
    <? endif ?>

    <? // Community section ?>
    <ul id="comm" class="dropdownClick">
      <li>
        <a href="#">
          <img id="commRight" src="<?= site_url('application/images/nav-1-dropdown-btn.png') ?>" />
          <div id="commBg"><div id="commText">Community</div></div>
          <img id="commLeft" src="<?= site_url('application/images/nav-1-dropdown-corner.png') ?>" />
        </a>
        <ul>
          <li><a href="<?= site_url('blog') ?>">Blog</a></li>
          <li><a href="http://twitter.com/hiretheworld" target="_blank">Twitter</a></li>
          <li><a href="http://www.facebook.com/hiretheworld" target="_blank">Facebook</a></li>
        </ul>
      </li>
    </ul>
    <? // Help section ?>
    <ul id="help" class="dropdownClick">
      <li>
        <a href="#">
          <img id="helpRight" src="<?= site_url('application/images/nav-1-dropdown-btn.png') ?>" />
          <div id="helpBg"><div id="helpText">Help</div></div>
          <img id="helpLeft" src="<?= site_urL('application/images/nav-1-dropdown-corner.png') ?>" />
        </a>
        <ul>
          <li><a href="http://hiretheworld.zendesk.com/entries/481729-frequently-asked-questions" target="_blank">FAQ</a></li>
          <li><a href="http://hiretheworld.zendesk.com" target="_blank">Help Center</a></li>
          <li><a href="<?= site_url('contact-us') ?>">Contact Us</a></li>
          <li id ="searchRow">
            <img id="searchLeft" src="<?= site_url('application/images/search-left.png') ?>" />
            <div id="searchBg"><form id="searchForm"><input id="searchText"></form></div>
            <a href="#" id="searchBtn"><img src="<?= site_url('application/images/search-button.png') ?>" /></a>
          </li>
        </ul>
      </li>
    </ul>
  </div>

  <? // BOTTOM half of header: links and icons ?>
  <div class="container" id="header-bottom">
    <ul id="nav" class="dropdown">
      <? // Dashboard section (for logged in users) ?>
      <li class="<?= ($assets['category'] == 'home')? 'emptyNav-active' : 'nav-inactive' ?>">
        <a class="aTop" href="<?= site_url() ?>">Dashboard</a>
      </li>
      <? // My Jobs section (for logged in users) ?>
      <li class="<?= ($assets['category'] == 'my jobs')? 'nav-active' : 'nav-inactive' ?>">
        <? if( $this->auth_user->isProvider() ): ?>
          <a class="aTop" href="<?= site_url('freelance/applications/') ?>">My Jobs</a>
        <? else: ?>
          <a class="aTop" href="<?= site_url('freelance/jobs/') ?>">My Jobs</a>
        <? endif ?>
        <ul>
        <? if( $this->auth_user->isProvider() ): ?>
          <li><a href="<?= site_url('freelance/applications/') ?>">My Applications</a></li>
          <li><a href="<?= site_url('freelance/assignments') ?>">My Contracts</a></li>
        <? else: ?>
          <li><a href="<?= site_url('freelance/jobs/') ?>">My Job Postings</a></li>
          <li><a href="<?= site_url('freelance/jobs/create/') ?>">Post a Job</a></li>
        <? endif ?>
          <!--<li><a href="<?= site_url('freelance/manage/') ?>">Work &amp; Manage</a></li>-->
        </ul>
      </li>
      <? // My Contests section (for logged in users) ?>
      <li class="<?= ($assets['category'] == 'mine')? 'nav-active' : 'nav-inactive' ?>">
        <a class="aTop" href="<?= site_url('my-contests/') ?>">My Contests</a>
        <ul>
          <li><a href="<?= site_url('my-contests/') ?>">My Contests</a></li>
          <li><a href="<?= site_url('start-a-contest') ?>">Start a Contest</a></li>
        </ul>
      </li>

      <? // Browse section ?>
      <li class="<?= ($assets['category'] == 'browse')? 'nav-active' : 'nav-inactive' ?>">
        <? if ($this->auth_user->isProvider()): ?>
          <a class="aTop" href="<?= site_url('browse/OPEN') ?>">Browse</a>
        <? else: ?>
          <a class="aTop" href="<?= site_url('browse/ALL') ?>">Browse</a>
        <? endif ?>
        <ul>
          <li><a href="<?= site_url('browse/OPEN') ?>">Find Jobs &amp; Contests</a></li>
          <li><a href="<?= site_url('contractors/browse-by-category/') ?>">Find Contractors</a></li>
        </ul>
      </li>
    </ul>

    <? // For registered users, show a special part of the navigation with icons ?>
    <div id="countUnreadMessages" class="messageCount hidden"><?= $this->auth_user->newMessages() ?></div>
    <div id="countUnreadNotifications" class="messageCount hidden"><?= $this->auth_user->newNotifications() ?></div>
    <ul id="navRight" class="dropdown">
      <? // Notifications section ?>
      <li class="right navIcon <?= ($assets['category'] == 'notifications')? 'emptyNav-active' : 'nav-inactive' ?>">
        <a id="navNotifications" href="<?= site_url('notifications') ?>" class="aTop <?= ($this->auth_user->newNotifications()>0)?'':'nothingNew' ?>">
          <img class="normal" src="<?= site_url('application/images/navigation/navigation-notifications.png') ?>" alt="Notifications" />
          <img class="invert hide" src="<?= site_url('application/images/navigation/navigation-notifications-active.png') ?>" alt="Notifications" />
        </a>
      </li>
      <? // Messages section ?>
      <li class="navIcon <?= ($assets['category'] == 'messages')? 'nav-active' : 'nav-inactive' ?>">
        <a id="navMessages" href="<?= site_url('messages/') ?>" class="aTop <?= ($this->auth_user->newMessages()>0)?'':'nothingNew' ?>">
          <img class="normal" src="<?= site_url('application/images/navigation/navigation-messages.png') ?>" alt="Messages (<?= $this->auth_user->newMessages() ?>)" />
          <img class="invert hide" src="<?= site_url('application/images/navigation/navigation-messages-active.png') ?>" alt="Messages (<?= $this->auth_user->newMessages() ?>)" />
        </a>
        <div id="messagesDropdown" class="hide"></div>
      </li>
      <? // Financials section ?>
      <li class="navIcon <?= ($assets['category'] == 'account')? 'nav-active' : 'nav-inactive' ?>">
        <a id="navFinancials" href="<?= site_url('financials/') ?>" class="aTop nothingNew">
          <img class="normal" src="<?= site_url('application/images/navigation/navigation-financial.png') ?>" alt="Financials" />
          <img class="invert hide" src="<?= site_url('application/images/navigation/navigation-financial-active.png') ?>" alt="Financials" />
        </a>
        <ul>
          <li><a href="<?= site_url('financials/') ?>" title="Financial Activities">Financial Activities</a></li>
          <li><a href="<?= site_url('financials/payments/') ?>" title="Payment Methods">Payment Methods</a></li>
          <li><a href="<?= site_url('financials/withdrawals/') ?>" title="Withdrawal Methods">Withdrawal Methods</a></li>
        </ul>
      </li>
      <? // Profile section ?>
      <li class="right <?= ($assets['category'] == 'settings')? 'nav-active' : 'nav-inactive' ?>" id="profileMenu">
        <a href="<?= site_url('profile/'.$this->auth_user->_html->user_name.'/') ?>" class="aTop">
          <?= $this->auth_user->_html->user_name ?>
          <img class="normal" src="<?= site_url('application/images/navigation/nav-profile.png') ?>" />
          <img class="invert hide" src="<?= site_url('application/images/navigation/nav-profile-active.png') ?>" />
        </a>
        <ul>
          <li><a href="<?= site_url('profile/'.$this->auth_user->_html->user_name.'/') ?>">Profile</a></li>
          <? if( $this->auth_user->isClient() and $this->auth_user->hasRole(htw_user::$_USER_TYPES['Provider']) ): ?>
            <li><a href="<?= site_url('users/setType/Provider/') ?>">
              <img src="<?= site_url('application/images/toggle-freelancer-employer.png') ?>" style="vertical-align: middle" /> Switch to Contractor
            </a></li>
          <? elseif( $this->auth_user->isProvider() and $this->auth_user->hasRole(htw_user::$_USER_TYPES['Client']) ): ?>
            <li><a href="<?= site_url('users/setType/Client/') ?>">
              <img src="<?= site_url('application/images/toggle-freelancer-employer.png') ?>" style="vertical-align: middle" /> Switch to Employer
            </a></li>
          <? elseif ($this->auth_user->isClient() ): ?>
            <li><a href="<?= site_url('profile/'.$this->auth_user->_html->user_name.'/') ?>">
              <img src="<?= site_url('application/images/toggle-freelancer-employer.png') ?>" style="vertical-align: middle" /> Activate Contractor Account
            </a></li>
          <? elseif ($this->auth_user->isProvider() ): ?>
            <li><a href="<?= site_url('profile/'.$this->auth_user->_html->user_name.'/') ?>">
              <img src="<?= site_url('application/images/toggle-freelancer-employer.png') ?>" style="vertical-align: middle" /> Activate Employer Account
            </a></li>
          <? endif ?>
          <li><a href="<?= site_url('users/logout/') ?>" id="logout">Logout</a></li>
        </ul>
      </li>
    </ul>
  </div>

</div>
<?
  } // if logged in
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
