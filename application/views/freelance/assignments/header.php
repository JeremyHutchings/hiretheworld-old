<? // STATUS-BAR ?>
<div id="status-bar"  class="frame toolbar grey span-24 last append-bottom">
  <? if( $this->auth_user->owns($job) ): ?>
    <ul class="links right">
      <li><a href="<?= site_url('freelance/jobs/edit/'.$job->id) ?>" class="icon-comment">Send a Message</a></li>
      <li><a href="<?= site_url('freelance/jobs/delete/'.$job->id) ?>" class="icon-money">Make Payment</a></li>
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
    <div class = "span-10 header-lg last">
    <?= $candidate->_html->displayName(false) ?>
    </div>
    <div class = "span-18">
      <div class="span-1 last"><img src="<?= site_url('application/images/flags/'.$candidate->address()->country()->_uri->flag()) ?>" alt="flag of <?= $candidate->address()->country()->_html->name ?>" title="<?= $candidate->address()->country()->_html->name ?>" /></div>
      <div class="span-3 header-sm"><?= $candidate->address()->country()->_html->name ?></div>
        <? if( $application->invited ): ?>
          <div class = "span-6 last icon-invitation-applied">
            <? if( $application->is('hired') ): ?>
            <?=$candidate->_html->displayName(false) . ' Is Hired. ' ?>
            <? elseif($application->is('pending')): ?>
            <?= 'Job Offer Sent.'?>
            <? else: ?>
            <?=$candidate->_html->displayName(false) . ' Has Applied. ' ?>
            <? endif ?>
          </div>
        <? endif ?>
    </div>
  </div>
</div>

<div class="section-header span-24">
  <h4>Workroom:&nbsp;<?= $application->_html->title() ?></h4>
</div>
