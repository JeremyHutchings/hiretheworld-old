<div id="project-header">
  <div id="header-yellow">
    <div class="container">
      <div class="span-24">
        <h1 class="word-wrap span-16">
          <?= $job->_html->title ?><br/>
          <strong class="header-sm">Posted by:&nbsp;<a href="<?= HTW.'employer-profile/'.$job->owner()->_html->user_name ?>" ><?= $job->owner()->_html->displayName() ?></a></strong>
        </h1>
        <div class="links container">
          <? if( !$this->auth_user->loggedIn() ): ?>
            <a href="<?= site_url('users/register/?register_action=post-a-job') ?>" class="action-right right">Register and Post Your Job Now!</a>
          <? elseif ($this->auth_user->owns($job)): ?>
              <ul class="links">
                <? if ($job->isFilled() && !$job->isClosed()): ?>
                  <li><a href="<?= HTW.'freelance/jobs/close/'.$job->id ?>" class="close">Close Job</a></li>
                <? elseif ($job->isOpen() or $job->isAwaitingConfirmation()): ?>
                  <li><a href="<?= HTW.'freelance/jobs/edit/'.$job->id ?>" class="update">Edit</a></li>
                  <? if( $job->private ): ?>
                    <li><a href="<?= HTW.'freelance/jobs/changeVisibility/'.$job->id ?>" class="private">Make Public</a></li>
                  <? else: ?>
                    <li><a href="<?= HTW.'freelance/jobs/changeVisibility/'.$job->id ?>" class="private">Make Private</a></li>
                  <? endif ?>
                  <li><a href="<?= HTW.'freelance/jobs/close/'.$job->id ?>" class="close">Close Job</a></li>
                <? elseif( $job->isDraft() or $job->isAwaitingEmail() ): ?>
                  <li><a href="<?= HTW.'freelance/jobs/edit/'.$job->id ?>" class="update">Edit</a></li>
                  <li><a href="<?= HTW.'freelance/jobs/delete/'.$job->id ?>" class="delete">Delete</a></li>
                <? elseif( $job->isClosed() ): ?>
                  <li><a href="<?= HTW.'freelance/jobs/repost/'.$job->id ?>" class="repost">Repost</a></li>
                <? endif ?>
              </ul>
          <? endif ?>
        </div>
      </div>
    </div>
  </div>
  <div class="container">
    <? if ($job->deleted): ?>
    <div class="span-17">
      <strong class="red big-text">This job is deleted</strong>
    </div>
    <? endif ?>
    <? // USER WAS HIRED FOR THIS JOB BUT NOT CONFIRMED ?>
      <? if ($candidate->isPending()): ?>
        <div id="notification-message-container">
          <div class="notification-message-container notification-class-general">
            <div class="notification-message-content">
              <strong>Congratulations!</strong><br />
              <div class="span-17">
                <a href="<?= HTW.'employer-profile/'.$job->owner()->_html->user_name ?>"><strong><? echo $job->owner()->_html->displayName(); ?></strong></a> wants to hire you for this job. Do you wish to accept the assignment?
              </div>
              <div style="padding-bottom:39px">
                <a href="<?= HTW.'freelance/applications/hireConfirm/'.$job->id ?>" class="action span-1 large">Yes</a>
                <a href="<?= HTW.'freelance/applications/withdraw/'.$job->id ?>" class="action span-1 large reject-offer withdraw">No</a>
              </div>
            </div>
          </div>
        </div>
      <? endif ?>
    <? // EMPLOYER INCLUDED MESSAGE WHEN S/HE INVITED FREELANCER ?>
      <? if( $invMsg ): ?>
        <div id="notification-message-container">
          <div class="notification-message-container notification-class-general">
            <a class="notification-message-x" href="#">X</a>
            <div class="notification-message-content">
              <strong>When <?= $job->owner()->_html->displayName() ?> invited you to apply for this job, they added the following message:</strong><br />
              <?= $invMsg ?>
            </div>
          </div>
        </div>
      <? endif ?>
    <div class="span-24 prepend-top">
      <div class="span-5"><strong>Category:</strong></div>
      <div class="span-4"><strong>Visibility:</strong></div>
      <div class="span-5"><strong><?= $job->type(); ?>:</strong></div>
      <? if ($job->isHourly()): ?>
        <div class="span-5"><strong>Estimated Delivery:</strong></div>
      <? elseif ($job->isFixed()): ?>
        <div class="span-5"><strong>Estimated Start Date:</strong></div>
      <? endif ?>
      <div class="span-5 last">
        <a class="a2a_dd right" href="https://www.addtoany.com/share_save">
          <img src="https://static.addtoany.com/buttons/share_save_171_16.png" width="171" height="16" alt="Share/Bookmark"/>
        </a>
      </div>
    </div>
    <div class="span-24">
      <div class="span-5">
        <?= $job->subcategory()->category()->_html->name ?>
        <br /><strong>Subcategory</strong>
        <br/><?= $job->subcategory()->_html->name ?>
      </div>
      <div class="span-4"><?= $job->visibility() ?>
      </div>
      <div class="span-5 big-text"><?= money($job->budget,true) ?></div>
      <? if ($job->isHourly()): ?>        
        <div class="span-5 append-4 last"><?= $job->duration() ?></div>
        <div class="span-5"><strong>Estimated Workload:</strong></div>
        <div class="span-5 append-4 last"><?= $job->workload() ?></div>
      <? elseif ($job->isFixed()): ?>
        <div class="span-5 append-4 last"><?= dateShort($job->estimated_start_date) ?></div>
        <div class="span-5"><strong>Estimated End Date:</strong></div>
        <div class="span-5 append-4 last"><?= dateShort($job->estimated_end_date) ?></div>
      <? endif ?>
    </div>
    <div class="span-24 prepend-top last">
      <hr />
    </div>
  </div>
</div>
