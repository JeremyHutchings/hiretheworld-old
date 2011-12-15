<? // STATUS-BAR ?>
<div id="status-bar"  class="frame toolbar grey span-24 last append-bottom">
  <? if( $this->auth_user->owns($job) ): ?>
    <ul class="links">
      <li><a href="<?= site_url('freelance/jobs/edit/'.$job->id) ?>" class="icon-messages">Send a Message</a></li>
      <li><a href="<?= site_url('freelance/jobs/delete/'.$job->id) ?>" class="icon-payments">Make Payment</a></li>
      <li><a href="<?= site_url('freelance/jobs/edit/'.$job->id) ?>" class="icon-delete">End Contract</a></li>
    </ul>
  <? endif ?>

  <div id="avatar-container" class="span-2 last container align-center">
    <a href="<?= site_url('profile/'.$candidate->_uri->user_name.'/') ?>" class="font-blue">
      <img src="<?= $candidate->avatar() ?>" width = '60px' id = "<?= $job->title . $application->id ?>"/>
    </a>
    <? $badge = $candidate->htwApproved(); ?>
    <? if( $badge ): ?>
      <img src="<?= $badge->url(); ?>" class="approval_badge" alt="">
      <div class="approval_badge_tooltip"><?= $badge->_html->description ?></div>
    <? endif ?>
  </div>

  <div class="span-10 last prepend-small" id"user-title">
    <span class = "header-xlg last">
      <?= $candidate->_html->displayName(false) ?>
    </span>

    <div class = "span-18">
      <img src="<?= site_url('application/images/flags/'.$candidate->address()->country()->_uri->flag()) ?>" alt="flag of <?= $candidate->address()->country()->_html->name ?>" title="<?= $candidate->address()->country()->_html->name ?>" />
      <span class="header-sm"><?= $candidate->address()->country()->_html->name ?></span>
      <span class="divider">&nbsp;</span>
      <a href="<?= site_url('profile/'.$candidate->_uri->user_name.'/') ?>">View Profile</a>
    </div>
  </div>
</div>

<div class="section-header">
  <div><h4>Workroom:&nbsp;<?= $application->_html->title() ?></h4></div>
  <? if( $assignment->isActive() ): ?>
  <span class="contract-status icon-status-green icon-right">Contract is active</span>
  <? else: ?>
  <span class="contract-status icon-status-red icon-right">Contract is completed</span>
  <? endif ?>
</div>
