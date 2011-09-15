  <? // TOP half of header: logo, view, and help ?>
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

<? // My Jobs section (for logged in users) ?>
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
