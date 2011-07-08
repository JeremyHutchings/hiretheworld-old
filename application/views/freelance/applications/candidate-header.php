<div id="profileTop" class="span-24">
    <? // USER REJECTED THE OFFER ?>
      <? if ($candidate->isWithdrawn() and $candidate->assignment()->reason_id == 4): // 4 represents a rejected job offer ?>
        <div class="span-23 hired-notice append-bottom">
          <div class="span-22 header-lg">
            <a href="<?= site_url('freelancer-profile/'.$candidate->_html->user_name) ?>"><strong><? echo $candidate->_html->displayName(); ?></strong></a> did not accept your offer for the job project: <strong><? echo $job->_html->title ?></strong>.
          </div>
        </div>
    <? // USER IS OFFERED A JOB BUT NOT HIRED YET ?>
      <? elseif ($candidate->isPending($job)): ?>
        <div class="span-23 hired-notice append-bottom">
          <div class="span-22 header-lg">
            <a href="<?= site_url('freelancer-profile/'.$candidate->_html->user_name) ?>"><strong><? echo $candidate->_html->displayName(); ?></strong></a> has not replied to your offer for the job project: <strong><? echo $job->_html->title ?></strong>.
          </div>
        </div>
    <? // USER IS HIRED ?>
      <? elseif ($candidate->isHired($job)): ?>
        <div class="span-23 hired-notice append-bottom">
          <div class="span-22 header-lg">
            <a href="<?= site_url('freelancer-profile/'.$candidate->_html->user_name) ?>"><strong><? echo $candidate->_html->displayName(); ?></strong></a> accepted your offer for the job project: <strong><? echo $job->_html->title ?></strong>. <a href="<?= site_url('freelance/assignments/view/'.$candidate->assignment()->id) ?>">Click here to view the contract</a>.
          </div>
        </div>
    <? endif ?>

  <div class="span-3 comment-profile-box">
    <img src="<?= $candidate->avatar() ?>" alt="<?= $candidate->_html->displayName() ?>" />
    <? $badge = $candidate->htwApproved(); ?>
    <? if ($badge): ?>
      <img src="<?= $badge->url(); ?>" class="approval_badge"/>
      <span class="approval_badge_tooltip"><?= $badge->_html->description ?></span>
    <? endif ?>
  </div>
  <div class="span-21">
    <div class="span-13 profileNameTitle">
      <span class="profileName"><?= $candidate->_html->displayName() ?>,&nbsp;</span>
      <span class="profileTitle"><?= $candidate->_html->title ?></span>
    </div>
    <div class="span-8 profileLocation last align-right">
      <b class="header-lg">Location:</b>&nbsp;
      <span class="header-lg"><?= $candidate->address()->country()->_html->name ?></span>
      <img src="<?= site_url('application/images/flags/'.$candidate->address()->country()->_html->flag()) ?>" alt="flag of <?= $candidate->address()->country()->_html->name ?>" title="<?= $candidate->address()->country()->_html->name ?>" />
    </div>
    <div class="span-8 profileLocation last align-right">
      <span class="header-lg"><?= $candidate->status() ?></span>
    </div>
    <div class="span-21 last prepend-top">
      <b class="header-lg">About:</b>&nbsp;
      <span class="header-sm"><?= $candidate->_html->description ?></span>
    </div>
    <div class="span-24 prepend-top append-bottom last">
      <div class="span-5">
        <span class="header-lg">Primary Role:</span><br/>
        <span><?= $candidate->role()->_html->name ?></span>
      </div>
      <div class="span-6">
        <span class="header-lg">Availability:</span><br/>
        <span><?= format_number($candidate->availability,2) ?> hrs / week</span>
      </div>
      <div class="span-6">
        <b class="header-lg">Preferred Hourly Rate:</b><br/>
        <span>$<?= format_number($candidate->hourly_rate,2) ?> USD</span>
      </div>
      <div class="span-6 last">
        <b class="header-lg">English Proficiency:</b><br/>
        <span><?= "" ?></span>
      </div>
    </div>
  </div>
</div>
