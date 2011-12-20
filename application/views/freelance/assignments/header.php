<? // STATUS-BAR ?>
<div id="status-bar"  class="frame toolbar grey span-24 last append-bottom">
  <? // Toolbar ?>
  <? if( $this->auth_user->owns($job) ): ?>
    <? $user = $candidate; ?>
    <ul class="links">
      <li><a href="<?= site_url('freelance/assignments/discussion').$assignment->id ?>" class="icon-messages">Send a Message</a></li>
      <li><a href="<?= site_url('freelance/assignments/makePayment').$assignment->id ?>" class="icon-payments">Make Payment</a></li>
      <? if( $assignment->isActive() ): ?>
      <li><a href="<?= site_url('freelance/assignments/ending').$assignment->id ?>" class="icon-delete">End Contract</a></li>
      <? endif ?>
    </ul>
  <? else: ?>
    <? $user = $job->owner(); ?>
  <? endif ?>
  
  <? // Avatar and badges ?>
  <div id="avatar-container" class="span-2 last container align-center">
    <a href="<?= site_url('profile/'.$user->_uri->user_name.'/') ?>" class="font-blue">
      <img src="<?= $user->avatar() ?>" width = '60px' id = "<?= $job->title . $application->id ?>"/>
    </a>
    <? $badge = $user->htwApproved(); ?>
    <? if( $badge ): ?>
      <img src="<?= $badge->url(); ?>" class="approval_badge" alt="">
      <div class="approval_badge_tooltip"><?= $badge->_html->description ?></div>
    <? endif ?>
  </div>

  <? // User's name and other header text ?>
  <div class="span-10 last prepend-small">
    <span class = "header-xlg last">
      <?= $user->_html->displayName(false) ?>
    </span>

    <? $country = $user->address()->country(); ?>
    <div class = "span-18">
      <img src="<?= site_url('application/images/flags/'.$country->_uri->flag()) ?>" alt="flag of <?= $country->_html->name ?>" title="<?= $country->_html->name ?>" />
      <span class="header-sm"><?= $user->address()->country()->_html->name ?></span>
      <span class="divider">&nbsp;</span>
      <a href="<?= site_url('profile/'.$user->_uri->user_name.'/') ?>">View Profile</a>
    </div>
  </div>
</div>

<? // WORKROOM HEADER BAR ?>
<div class="section-header">
  <div><h4>Workroom:&nbsp;<?= $application->_html->title() ?></h4></div>
  <? if( $assignment->isActive() ): ?>
  <span class="contract-status icon-status-green icon-right">Contract is active</span>
  <? else: ?>
  <span class="contract-status icon-status-red icon-right">Contract is completed</span>
  <? endif ?>
</div>
