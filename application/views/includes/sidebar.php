<div class="sidebar">
  <div class="profile" itemscope="itemscope" itemtype="http://schema.org/Person">
    <a href="<?= site_url('profile/'.$this->auth_user->_uri->user_name.'/') ?>"><img class="avatar" itemprop="image" src="<?= $this->auth_user->avatar('50') ?>" alt="<?= $this->auth_user->_html->displayName() ?>" /></a>
    <? $badge = $this->auth_user->getBadge('htw-approved'); ?>
    <? if ($badge): ?>
      <img src="<?= $badge->small_url(); ?>" class="profile-badge" title="<?= $badge->_html->description ?>"/>
    <? endif ?>
    <div class="name">
      <a href="<?= site_url('profile/'.$this->auth_user->_uri->user_name.'/') ?>"><span class="profileName" itemprop="name"><?= $this->auth_user->_html->displayName() ?></span></a><br />
      <a href="<?= site_url('profile/'.$this->auth_user->_uri->user_name.'/') ?>">Edit Your Profile</a>
    </div>

    <? if ( $this->auth_user->hasRole('provider') and $this->auth_user->profile_completeness < 100 ): ?>
      <div class="mini-completeness">
        <div class="completeness-bar tiny">
          <div class="completeness-progress" style="width: <?= $this->auth_user->profile_completeness ?>%"></div>
        </div>
        <p>Profile Completeness: <strong><?= $this->auth_user->profile_completeness ?>%</strong><br />
        <a href="<?= site_url('profile/'.$this->auth_user->_uri->user_name) ?>">Complete your profile</a>
        to improve your chances of getting an interview.</p>
      </div>
    <? endif ?>
  </div>

  <? $auth_dt_user = $this->auth_user->childModel('dt_user'); ?>
  <? $auth_fr_user = $this->auth_user->childModel('fr_user'); ?>

  <? // EMPLOYER SECTION ?>
  <? if( $this->auth_user->hasRole('client') ): ?>
    <? $myContests = $auth_dt_user->numberOfContests('client', array('Open', 'Wrap Up', 'Draft')); ?>
    <? $myJobs = $auth_fr_user->numberOfJobs('active', true) + $auth_fr_user->numberOfJobs('draft', true); ?>
    <? $myFreelancers = $this->auth_user->countMyFreelancers() ?>
    <div class="section">
      <div class="header">
        <h4>Employer Account</h4>
        <span>I am managing:</span>
      </div>
      <div class="list">
        <h5 <?= ($view == 'jobs/list')? 'class="current"' : '' ?>>
          <a href="<?= site_url('freelance/jobs/mine/active') ?>">Projects</a>
          <? if( $myJobs > 0 ): ?>
            <a href="<?= site_url('freelance/jobs/mine/active') ?>" class="badge badge-info"><?= $myJobs ?></a>
          <? endif ?>
        </h5>
        <h5 <?= ($view == 'projects/mine' && $user_type == 'client')? 'class="current"' : '' ?>>
          <a href="<?= site_url('designtourney/projects/mine/client/all') ?>">Contests</a>
          <? if( $myContests > 0 ): ?>
            <a href="<?= site_url('designtourney/projects/mine/client/all') ?>" class="badge badge-info"><?= $myContests ?></a>
          <? endif ?>
        </h5>
        <h5><a href="<?= site_url('users/myFreelancers') ?>">My Design Team <?= ( $myFreelancers > 0 ) ? ' ('.$myFreelancers.')' : '' ?></a></h5>
      </div>
    </div>
  <? endif ?>

  <? // CONTRACTOR SECTION ?>
  <? if( $this->auth_user->hasRole('provider') ): ?>
    <? $myContests = $auth_dt_user->numberOfContests('provider', 'all'); ?>
    <? $myApplications = $auth_fr_user->numberOfJobsApplied('open'); ?>
    <? $myJobs = $auth_fr_user->numberOfAssignments('in-progress'); ?>
    <div class="section">
      <div class="header">
        <h4>Designer Account</h4>
        <span>I am working on:</span>
      </div>
      <div class="list">
        <h5 <?= ($view == 'designerfunnel/getting-started')? 'class="current"' : '' ?>>
          <a href="<?= site_url('getting-started/') ?>">Getting Started</a>
          <? if( $guy->sectionsRemaining() > 0 ): ?>
            <a href="<?= site_url('getting-started') ?>" class="badge badge-warning"><?= intval($guy->sectionsRemaining()) ?></a>
          <? endif ?>
        </h5>
        <h5 <?= ($view == 'applications/list' && $filter_tab == 'open')? 'class="current"' : '' ?>><a href="<?= site_url('freelance/applications/mine/') ?>">Project Applications<?= ( $myApplications > 0 ) ? ' ('.$myApplications.')' : '' ?></a></h5>
        <h5 <?= ($view == 'projects/mine' && $user_type == 'provider')? 'class="current"' : '' ?>><a href="<?= site_url('designtourney/projects/mine/provider') ?>">Contest Entries<? $myContests = $auth_dt_user->numberOfContests('provider', 'active'); ?><?=($myContests > 0)? ' ('.$myContests.')':'' ?></a></h5>
        <h5 <?= ($view == 'applications/list' && $filter_tab == 'hired')? 'class="current"' : '' ?>><a href="<?= site_url('freelance/assignments/mine/') ?>">My Work<?= ( $myJobs > 0 ) ? ' ('.$myJobs.')' : '' ?></a></h5>
      </div>
    </div>
  <? endif ?>

  <? // ACCOUNT ACTIVATION ?>
  <? if( !$this->auth_user->hasRole('provider') ): ?>
    <div class="section">
      <div class="header">
        <h4>Designer Account</h4>
        <a class="white" href="<?= site_url('home/freelance') ?>">Want to start working?</a>
      </div>
    </div>
  <? endif ?>
  <? if( !$this->auth_user->hasRole('client') ): ?>
    <div class="section">
      <div class="header">
        <h4>Employer Account</h4>
        <a class="white" href="<?= site_url('freelance/jobs/mine/active') ?>">Want to hire somebody?</a>
      </div>
    </div>
  <? endif ?>

  <? // Communications Section ?>
  <?/*
  <? $myNotifications =$this->auth_user->newNotifications(); ?>
  <? $myMessages =$this->auth_user->newMessages(); ?>
  <div class="section">
    <div class="header"><h4>Communications</h4></div>
    <div class="list">
      <h5><a href="<?= site_url('financials/') ?>">Financials</a></h5>
      <h5><a href="<?= site_url('notifications/') ?>">Notifications</a>
      <? if ($myNotifications > 0): ?>
        <div class="counter-container">
          <div class="counter">
            <div class="left-black-arrow"></div>
            <div class="counter-box"><?= $myNotifications ?> <span>new notifications.</span></div>
          </div>
        </div>
      <? endif; ?>
      </h5>
      <h5><a href="<?= site_url('messages/') ?>">Messages</a>
      <? if ($myMessages > 0): ?>
        <div class="counter-container">
          <div class="counter">
            <div class="left-black-arrow"></div>
            <div class="counter-box"><?= $myMessages ?> <span>new messages.</span></div>
          </div>
        </div>
      <? endif; ?>
      </h5>
    </div>
  </div>
  */?>
  <div class="section">
    <div class="header"><h4>Quick Links</h4></div>
    <div class="list">
      <h5>
        <a href="<?= site_url('browse/projects/OPEN') ?>" title="Find Jobs &amp; Contests">Browse</a>
        <? $projectCount = $this->auth_user->new_projects ?>
        <? if( $this->auth_user->isProvider() and ($projectCount > 0) ): ?>
          <a href="<?= site_url('browse/projects/OPEN') ?>" class="badge badge-info"><?= intval($projectCount) ?></a>
        <? endif ?>
        </h5>
      <h5>
        <a href="/forum/">Forum</a>
        <? $forumCount = $this->auth_user->countUnreadDiscussions() ?>
        <? if( $forumCount > 0 ): ?>
          <a href="/forum/" class="badge badge-info"><?= intval($forumCount) ?></a>
        <? endif ?>
      </h5>
      <h5>
        <? if ($this->auth_user->hasRole('client') || !$this->auth_user->hasRole('provider')): ?>
          <a href="/blog/">Blog</a>
        <? else: ?>
          <a href="/blog/category/designers/">Blog</a>
        <? endif ?>
        <? $blogCount = $this->auth_user->unread_blog_posts ?>
        <? if( $blogCount ): ?>
          <a href="/blog/" class="badge badge-info"><?= intval($blogCount) ?></a>
        <? endif ?>
      </h5>
      <h5><a href="http://hiretheworld.zendesk.com/">Help</a></h5>
    </div>
  </div>
</div>
