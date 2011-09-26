  <? // TOP half of header: logo, view, and help ?>
  <?/*
  <div class="container" id="header-top">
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
  </div>
*/?>

<? // My Jobs section (for logged in users) ?>
<? /*
      <li class="<?= ($assets['category'] == 'my jobs')? 'nav-active' : 'nav-inactive' ?>">
        <? if( $this->auth_user->isProvider() ): ?>
          <a class="aTop" href="<?= site_url('freelance/applications/') ?>">Hire</a>
        <? else: ?>
          <a class="aTop" href="<?= site_url('freelance/jobs/') ?>">Hire</a>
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
*/ ?>
<div class="sidebar">
  <div class="profile" itemscope="itemscope" itemtype="http://schema.org/Person">
    <a href="<?= site_url('profile/'.$this->auth_user->_html->user_name.'/') ?>"><img itemprop="image" src="<?= $this->auth_user->avatar() ?>" alt="<?= $this->auth_user->_html->displayName() ?>" /></a>
    <div>
      <a href="<?= site_url('profile/'.$this->auth_user->_html->user_name.'/') ?>"><span class="profileName" itemprop="name"><?= $this->auth_user->_html->displayName() ?></span></a><br />
      <a href="<?= site_url('users/contactInformation') ?>">Edit Your Profile</a>
    </div>
  </div>

  <? $dt_user = $this->auth_user->childModel('dt_user'); ?>
  <? $fr_user = $this->auth_user->childModel('fr_user'); ?>
  
  <? // EMPLOYER SECTION ?>
  <? $myContests = $dt_user->numberOfContests('client', 'all'); ?>
  <? $myJobs =$fr_user->numberOfJobs('active', true); ?>
  <div class="section">
    <div class="header">
      <h4>Employer Account</h4>
      <span>I am managing:</span>
    </div>
    <div class="list">
      <h5 <?= ($view == 'jobs/list')? 'class="current"' : '' ?>><a href="<?= site_url('freelance/jobs/mine/active/') ?>">Jobs<?= ( $myJobs > 0 ) ? ' ('.$myJobs.')' : '' ?></a></h5>
      <h5 <?= ($view == 'projects/mine' && $user_type == 'client')? 'class="current"' : '' ?>><a href="<?= site_url('designtourney/projects/mine/client') ?>">Contests<?= ( $myContests > 0 ) ? ' ('.$myContests.')' : '' ?></a></h5>
      <h5><a href="#">My Contractors</a></h5>
      <? if( !$this->auth_user->hasRole('client') ): ?>
      <div class="list-overlay">
        <div class="screen">
          <h4>Want to hire somebody?</h4>
          <a href="<?= site_url('users/setType/Client/') ?>" class="action-right small">Activate this now</a>
        </div>
      </div>
      <? endif ?>
    </div>
  </div>

  <? // CONTRACTOR SECTION ?>
  <? $myContests = $dt_user->numberOfContests('provider', 'all'); ?>
  <? $myApplications = $fr_user->numberOfApplications('active'); ?>
  <? $myJobs = $fr_user->numberOfApplications('hired'); ?>
  <div class="section">
    <div class="header">
      <h4>Contractor Account</h4>
      <span>I am working on:</span>
    </div>
    <div class="list">
      <h5 <?= ($view == 'applications/list' && $filter_tab == 'open')? 'class="current"' : '' ?>><a href="<?= site_url('freelance/applications/mine/open') ?>">Job Applications<?= ( $myApplications > 0 ) ? ' ('.$myApplications.')' : '' ?></a></h5>
      <h5 <?= ($view == 'projects/mine' && $user_type == 'provider')? 'class="current"' : '' ?>><a href="<?= site_url('designtourney/projects/mine/provider') ?>">Contest Entries<? $myContests = $dt_user->numberOfContests('provider', 'all'); ?><?=($myContests > 0)? ' ('.$myContests.')':'' ?></a></h5>
      <h5 <?= ($view == 'applications/list' && $filter_tab == 'hired')? 'class="current"' : '' ?>><a href="<?= site_url('freelance/applications/mine/hired') ?>">My Work<?= ( $myJobs > 0 ) ? ' ('.$myJobs.')' : '' ?></a></h5>
      <? if( !$this->auth_user->hasRole('provider') ): ?>
      <div class="list-overlay">
        <div class="screen">
          <h4>Want to start working?</h4>
          <a href="<?= site_url('users/setType/Provider/') ?>" class="action-right small">Activate this now</a>
        </div>
      </div>
      <? endif ?>
    </div>
  </div>

  <div class="section">
    <div class="header"><h4>Quick Links</h4></div>
    <div class="list">
      <h5><a href="<?= site_url('browse/OPEN') ?>" title="Find Jobs &amp; Contests">Browse</a></h5>
      <h5><a href="/forum/">Forum</a></h5>
      <h5><a href="/blog/">Blog</a></h5>
      <h5><a href="http://hiretheworld.zendesk.com/">Help</a></h5>
    </div>
  </div>
  
</div>