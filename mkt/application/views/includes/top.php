<div id="ie7-compat-dummy"></div>
<div id="header">

  <? // TOP half of header: logo, view, and help ?>
  <div class="container" id="header-top">
    <input type="hidden" id="base_url" value="<?= base_url() ?>" />
    <input type="hidden" id="htw_url" value="<?= HTW ?>" />
    <input type="hidden" id="current_url" value="<?= current_page() ?>" />
    <? // Logo and Bar section ?>
    <div id="logo">
      <a href="<?= HTW ?>"><img src="<?= HTW.'system/application/images/nav-logo.png' ?>" alt="Hire the world" /></a>
    </div>
    <? if( $this->auth_user->loggedIn() ): ?>
      <div id="logoBar">
        <img src="<?= HTW.'system/application/images/nav-bar.png' ?>" />
      </div>
      <? // User Type View section ?>
      <? if( $this->auth_user->isClient() and $this->auth_user->hasRole(htw_user::$_USER_TYPES['Provider']) ): ?>
        <div id="viewCurrent">Your Current View:</div>
        <div id="viewType">Employer</div>
        <div id="viewSwitch"><a href="<?= HTW.'users/setType/Provider/' ?>">Switch to Freelancer view</a></div>
      <? elseif( $this->auth_user->isProvider() and $this->auth_user->hasRole(htw_user::$_USER_TYPES['Client']) ): ?>
        <div id="viewCurrent">Your Current View:</div>
        <div id="viewType">Freelancer</div>
        <div id="viewSwitch"><a href="<?= HTW.'users/setType/Client/' ?>">Switch to Employer view</a></div>
      <? elseif( $this->auth_user->isClient() ): ?>
        <div id="viewCurrent">Your Current View:</div>
        <div id="viewType">Employer</div>
        <div id="viewSwitch"><a href="<?= HTW.'profile/'.$this->auth_user->user_name.'/' ?>">Activate your Freelancer account</a></div>
      <? elseif( $this->auth_user->isProvider() ): ?>
        <div id="viewCurrent">Your Current View:</div>
        <div id="viewType">Freelancer</div>
        <div id="viewSwitch"><a href="<?= HTW.'profile/'.$this->auth_user->user_name.'/' ?>">Activate your Employer account</a></div>
      <? endif ?>
    <? endif ?>

    <? // Community section ?>
    <ul id="comm" class="dropdownClick">
      <li>
        <a href="#">
          <img id="commRight" src="<?= HTW.'system/application/images/nav-1-dropdown-btn.png' ?>" />
          <div id="commBg"><div id="commText">Community</div></div>
          <img id="commLeft" src="<?= HTW.'system/application/images/nav-1-dropdown-corner.png' ?>" />
        </a>
        <ul>
          <li><a href="<?= HTW.'blog' ?>">Blog</a></li>
          <li><a href="http://twitter.com/hiretheworld" target="_blank">Twitter</a></li>
          <li><a href="http://www.facebook.com/hiretheworld" target="_blank">Facebook</a></li>
        </ul>
      </li>
    </ul>
    <? // Help section ?>
    <ul id="help" class="dropdownClick">
      <li>
        <a href="#">
          <img id="helpRight" src="<?= HTW.'system/application/images/nav-1-dropdown-btn.png' ?>" />
          <div id="helpBg"><div id="helpText">Help</div></div>
          <img id="helpLeft" src="<?= HTW.'system/application/images/nav-1-dropdown-corner.png' ?>" />
        </a>
        <ul>
          <li><a href="http://hiretheworld.zendesk.com/entries/481729-frequently-asked-questions" target="_blank">FAQ</a></li>
          <li><a href="http://hiretheworld.zendesk.com" target="_blank">Help Center</a></li>
          <li><a href="<?= HTW.'contact-us' ?>">Contact Us</a></li>
          <li id ="searchRow">
            <img id="searchLeft" src="<?= HTW.'system/application/images/search-left.png' ?>" />
            <div id="searchBg"><form id="searchForm"><input id="searchText"></form></div>
            <a href="#" id="searchBtn"><img src="<?= HTW.'system/application/images/search-button.png' ?>" /></a>
          </li>
        </ul>
      </li>
    </ul>
  </div>

  <? // BOTTOM half of header: links and icons ?>
  <div class="container" id="header-bottom">
    <ul id="nav" class="dropdown">
      <? // User logged in ?>
      <? if( $this->auth_user->loggedIn() ): ?>
        <? // Dashboard section (for logged in users) ?>
        <li class="<?= ($assets['category'] == 'home')? 'emptyNav-active' : 'nav-inactive' ?>">
          <a class="aTop" href="<?= HTW ?>">Dashboard</a>
        </li>
        <? // My Jobs section (for logged in users) ?>
        <li class="<?= ($assets['category'] == 'my jobs')? 'nav-active' : 'nav-inactive' ?>">
          <? if( $this->auth_user->isProvider() ): ?>
            <a class="aTop" href="<?= HTW.'freelance/applications/' ?>">My Jobs</a>
          <? else: ?>
            <a class="aTop" href="<?= HTW.'freelance/jobs/' ?>">My Jobs</a>
          <? endif ?>
          <ul>
          <? if( $this->auth_user->isProvider() ): ?>
            <li><a href="<?= HTW.'freelance/applications/' ?>">My Applications</a></li>
            <li><a href="<?= HTW.'freelance/assignments/active/' ?>">My Contracts</a></li>
          <? else: ?>
            <li><a href="<?= HTW.'freelance/jobs/' ?>">My Job Postings</a></li>
            <li><a href="<?= HTW.'freelance/assignments/active/' ?>">My Contracts</a></li>
            <li><a href="<?= HTW.'freelance/jobs/create/' ?>">Post a Job</a></li>
          <? endif ?>
            <!--<li><a href="<?= HTW.'freelance/manage/' ?>">Work &amp; Manage</a></li>-->
          </ul>
        </li>
        <? // My Contests section (for logged in users) ?>
        <li class="<?= ($assets['category'] == 'mine')? 'nav-active' : 'nav-inactive' ?>">
          <a class="aTop" href="<?= HTW.'designtourney/projects/mine/' ?>">My Contests</a>
          <ul>
            <li><a href="<?= HTW.'designtourney/projects/mine/' ?>">My Contests</a></li>
          <? if( $this->auth_user->isClient() ): ?>
            <li><a href="<?= HTW.'designtourney/projects/new/' ?>">Start a Contest</a></li>
          <? endif ?>
          </ul>
        </li>
      <? // User not logged in ?>
      <? else: ?>
        <? // Home section ?>
        <li class="<?= ($assets['category'] == 'home')? 'emptyNav-active' : 'nav-inactive' ?>">
          <a class="aTop" href="<?= HTW ?>">Home</a>
        </li>
        <? // How It Works section ?>
        <li class="<?= ($assets['category'] == 'how-it-works')? 'nav-active' : 'nav-inactive' ?>">
          <a class="aTop" href="<?= HTW.'how-it-works/' ?>">How It Works</a>
          <ul>
            <li><a href="<?= HTW.'how-it-works/' ?>">Design Contests</a></li>
            <li><a href="<?= HTW.'how-it-works/idea' ?>">Idea Contests</a></li>
            <li><a href="<?= HTW.'how-it-works/video' ?>">Viral Video Contests</a></li>
            <li><a href="<?= HTW.'how-it-works/freelance' ?>">Freelance Jobs</a></li>
          </ul>
        </li>
      <? endif ?>
      <? // User whether logged in or not ?>
      <? // Browse section ?>
      <li class="<?= ($assets['category'] == 'browse')? 'nav-active' : 'nav-inactive' ?>">
        <? if( $this->auth_user->isProvider() ): ?>
          <a class="aTop" href="<?= HTW.'designtourney/projects/open/' ?>">Browse</a>
        <? else: ?>
          <a class="aTop" href="<?= HTW.'designtourney/projects/' ?>">Browse</a>
        <? endif ?>
        <ul>
          <li><a href="<?= HTW.'freelance/jobs/browse-by-category/' ?>">Find Jobs</a></li>
          <li><a href="<?= HTW.'contractors/browse-by-category/' ?>">Find Freelancers</a></li>
          <li>
            <? if( $this->auth_user->isProvider() ): ?>
              <a href="<?= HTW.'designtourney/projects/open/' ?>">Browse Contests</a>
            <? else: ?>
              <a href="<?= HTW.'designtourney/projects/' ?>">Browse Contests</a>
            <? endif ?>
          </li>
        </ul>
      </li>
      <? // User not logged in ?>
      <? if( !$this->auth_user->loggedIn() ): ?>
        <? // Find Work section (for non-logged in users) ?>
          <? // note: no actual asset category for Find Work, but added so that its background goes white when hovered over ?>
        <li class="<?= ($assets['category'] == 'find-work')? 'nav-active' : 'nav-inactive' ?>">
          <a class="aTop" href="<?= HTW.'users/register/?register_action=find-work' ?>">Find Work</a>
        </li>
      <? endif ?>
    </ul>

    <? // For registered users, show a special part of the navigation with icons ?>
    <? if( $this->auth_user->loggedIn() ): ?>
      <div id="countUnreadMessages" class="messageCount hidden"><?= $this->auth_user->newMessages() ?></div>
      <div id="countUnreadNotifications" class="messageCount hidden"><?= $this->auth_user->newNotifications() ?></div>
      <ul id="navRight" class="dropdown">
        <? // Notifications section ?>
        <li class="right navIcon <?= ($assets['category'] == 'notifications')? 'emptyNav-active' : 'nav-inactive' ?>">
          <a id="navNotifications" href="<?= HTW.'notifications' ?>" class="aTop <?= ($this->auth_user->newNotifications()>0)?'':'nothingNew' ?>">
            <img class="normal" src="<?= HTW.'system/application/images/navigation/navigation-notifications.png' ?>" alt="Notifications" />
            <img class="invert hide" src="<?= HTW.'system/application/images/navigation/navigation-notifications-active.png' ?>" alt="Notifications" />
          </a>
        </li>
        <? // Messages section ?>
        <li class="navIcon <?= ($assets['category'] == 'messages')? 'nav-active' : 'nav-inactive' ?>">
          <a id="navMessages" href="<?= HTW.'messages/' ?>" class="aTop <?= ($this->auth_user->newMessages()>0)?'':'nothingNew' ?>">
            <img class="normal" src="<?= HTW.'system/application/images/navigation/navigation-messages.png' ?>" alt="Messages (<?= $this->auth_user->newMessages() ?>)" />
            <img class="invert hide" src="<?= HTW.'system/application/images/navigation/navigation-messages-active.png' ?>" alt="Messages (<?= $this->auth_user->newMessages() ?>)" />
          </a>
          <div id="messagesDropdown" class="hide"></div>
        </li>
        <? // Financials section ?>
        <li class="navIcon <?= ($assets['category'] == 'account')? 'nav-active' : 'nav-inactive' ?>">
          <a id="navFinancials" href="<?= HTW.'financials/' ?>" class="aTop nothingNew">
            <img class="normal" src="<?= HTW.'system/application/images/navigation/navigation-financial.png' ?>" alt="Financials" />
            <img class="invert hide" src="<?= HTW.'system/application/images/navigation/navigation-financial-active.png' ?>" alt="Financials" />
          </a>
          <ul>
            <li><a href="<?= HTW.'financials/' ?>" title="Financial Activities">Financial Activities</a></li>
            <li><a href="<?= HTW.'financials/payments/' ?>" title="Payment Methods">Payment Methods</a></li>
            <li><a href="<?= HTW.'financials/withdrawals/' ?>" title="Withdrawal Methods">Withdrawal Methods</a></li>
          </ul>
        </li>
        <? // Profile section ?>
        <li class="right <?= ($assets['category'] == 'settings')? 'nav-active' : 'nav-inactive' ?>">
          <a href="<?= HTW.'profile/'.$this->auth_user->user_name.'/' ?>" class="aTop">
            <?= $this->auth_user->user_name ?> 
            <img class="normal" src="<?= HTW.'system/application/images/navigation/nav-profile.png' ?>" />
            <img class="invert hide" src="<?= HTW.'system/application/images/navigation/nav-profile-active.png' ?>" />
          </a>
          <ul>
            <li><a href="<?= HTW.'profile/'.$this->auth_user->user_name.'/' ?>">Profile</a></li>
            <? if( $this->auth_user->isClient() and $this->auth_user->hasRole(htw_user::$_USER_TYPES['Provider']) ): ?>
              <li><a href="<?= HTW.'users/setType/Provider/' ?>">
                <img src="<?= HTW.'system/application/images/toggle-freelancer-employer.png' ?>" style="vertical-align: middle" /> Switch to Freelancer
              </a></li>
            <? elseif( $this->auth_user->isProvider() and $this->auth_user->hasRole(htw_user::$_USER_TYPES['Client']) ): ?>
              <li><a href="<?= HTW.'users/setType/Client/' ?>">
                <img src="<?= HTW.'system/application/images/toggle-freelancer-employer.png' ?>" style="vertical-align: middle" /> Switch to Employer
              </a></li>
            <? elseif ($this->auth_user->isClient() ): ?>
              <li><a href="<?= HTW.'profile/'.$this->auth_user->user_name.'/' ?>">
                <img src="<?= HTW.'system/application/images/toggle-freelancer-employer.png' ?>" style="vertical-align: middle" /> Activate Freelancer Account
              </a></li>
            <? elseif ($this->auth_user->isProvider() ): ?>
              <li><a href="<?= HTW.'profile/'.$this->auth_user->user_name.'/' ?>">
                <img src="<?= HTW.'system/application/images/toggle-freelancer-employer.png' ?>" style="vertical-align: middle" /> Activate Employer Account
              </a></li>
            <? endif ?>
            <li><a href="<?= HTW.'users/logout/' ?>">Logout</a></li>
          </ul>
        </li>
      </ul>
    <? // For visitors, show Register/Login buttons ?>
    <? else: ?>
      <div id="CTA">
        <ul>
          <li class="register"><a href="<?= HTW.'users/register/' ?>">Register</a></li>
          <li class="login"><a href="<?= HTW.'users/login/' ?>">Login</a></li>
        </ul>
      </div>
    <? endif ?>
  </div>

</div>
