<?
  // Decide If we're going to show the MKT version of things, or not
  $show_mkt = (!$this->auth_user->loggedIn() && count($job->assignments()) > 0);

  // USER WAS HIRED FOR THIS PROJECT BUT NOT CONFIRMED
  if( !$this->auth_user->owns($job) and $job->candidate($this->auth_user)->is('pending') ): ?>
  <div id="span-24 notification-message-container">
    <div class="notification-message-container notification-class-general">
      <div class="notification-message-content">
        <strong>Congratulations!</strong><br />
        <div class="span-17">
          <a href="<?= profileLink($job->owner()) ?>"><strong><? echo $job->owner()->_html->displayName(); ?></strong></a> wants to hire you for this project. Do you wish to accept this project?
          <? if ($job->owner()->hasUnverifiedPaymentMethods() || (!$job->owner()->canVerifyBalance($job->candidate($this->auth_user)->terms()->upfrontPaymentTotal()))): ?>
            <div>
              Warning: This employer does not have enough funds to cover the initial escrow deposit.  No funds will be released from this project until they are verified.
            </div>
          <? endif ?>
        </div>
        <div class = "append-bottom">
          <a href="<?= site_url('freelance/applications/hireConfirm/'.$job->id) ?>" class="action">Yes</a>
          <a href="<?= site_url('freelance/applications/declineJobOffer/'.$job->id) ?>" class="action multi-click reject-offer reject">No</a>
        </div>
      </div>
    </div>
  </div>
<? endif ?>

<?
  if (!$show_mkt) {
    // freelance => 3
    $breadcrumbs = UserFilter::subcategoryBreadcrumbs(3, $this->job->category_id);

    $breadcrumbStr = '';
    foreach ($breadcrumbs as $breadcrumb)
    {
      $url = site_url('browse/projects/' . $breadcrumb->url);

      $breadcrumbStr .= ($breadcrumbStr != '') ? ' &raquo; ' : '';
      $breadcrumbStr.= "<a href=\"$url\">{$breadcrumb->text}</a>";
    }
  }
?>
<div id="page-header" itemscope="itemscope" itemtype="http://schema.org/Event" class="mkt">
  <? // PROJECT TITLE ?>
  <div id = "page-title" class = "container span-24">
    <? if ($show_mkt) {?>
      <h1 class="word-wrap">
        <?= ucfirst($job->owner()->_html->displayName(false)).' successfully outsourced their '. $this->job->category()->name.' project, <span>"'.ucwords($job->_html->title).'"</span>, on HiretheWorld:' ?>
      </h1>
    <? } else { ?>
      <h1 class="word-wrap"><?= $job->_html->title ?></h1>
      <div class = "span-20">Posted by:
        <span itemprop="performers" itemscope="itemscope" itemType="http://schema.org/Person">
          <a itemprop="url" rel="author" href="<?= profileLink($job->owner()) ?>">
            <span itemprop="name"><?= $job->owner()->_html->displayName() ?></span></a>
        </span>
        <? if( $this->auth_user->canMessage($job->owner()) ): ?>
         ( <a href="#" id="send-message">Send Message</a> )
        <? endif ?>
         &nbsp; in &nbsp;
         <?= $breadcrumbStr ?>
      </div>
      <? }
    ?>
    <span class="<?= $job->getStatusIcon() ?> icon-right status right">
    <? if( $job->is('pending') ): ?>
      <a href="#" class="pending-project">Project Posting is <?= $job->status() ?></a>
      <div class = "prepend-small span-6 hidden pending-content"> Your project posting is currently being reviewed to ensure it meets our <a href="http://hiretheworld.zendesk.com/entries/20704772-the-job-moderation-process" target="HiretheWorld Help Centre">quality standards</a>. Once your project has been approved, it will appear on the <a href=<?= site_url('browse/projects/OPEN') ?> target="_blank">Find Design Work</a> page. Should your project require any changes before being approved, we'll contact you.</div>
    <? elseif( $this->auth_user->loggedIn() ) : ?>
      Project Posting is <?= $job->status();?>
    <?endif?>
    </span>
  </div>

  <?
    if($show_mkt):
      $this->load->view('jobs/mkt');
    endif
  ?>

  <? if ($job->deleted): ?>
  <div class="span-17">
    <strong class="red big-text">This project is deleted</strong>
  </div>
  <? endif ?>

  <? // STATUS-BAR ?>
  <div id="status-bar"  class="frame toolbar grey span-24 append-bottom">
    <div class="disabled-edit-help hidden">We are currently transitioning to offering design related projects only, if you need to edit this posting, please <a href="<?=site_url('contact-us')?>">contact us</a>!</div>
    <? if( $this->auth_user->owns($job) ): ?>
      <ul class="links right">
        <? if( $job->is('draft') ): ?>
          <li class="hidden"><a href="<?= $job->category_id == 25 ? site_url('freelance/jobs/edit/'.$job->id) : '#' ?>" class="icon-edit<?= $job->category_id == 25 ? '' : ' disabled-edit' ?>">Edit Project</a></li>
          <li><a href="<?= site_url('freelance/jobs/delete/'.$job->id) ?>" class="icon-delete">Delete</a></li>
        <? elseif( $job->is('open') or $job->is('pending') ): ?>
          <li class="hidden"><a href="<?= $job->category_id == 25 ? site_url('freelance/jobs/edit/'.$job->id) : '#' ?>" class="icon-edit<?= $job->category_id == 25 ? '' : ' disabled-edit' ?>">Edit Project</a></li>

          <?  $budgetType = $job->budgetType();
              if( $budgetType['name'] == 'Highlighted' ):
                $locked = 'locked';
                $title = 'You cannot make a highlighted design project private.';
              else:
                $locked = 'unlocked';
                $title = '';
              endif ?>
          <? if($job->private): ?>
            <li class="hidden"><a href="<?= site_url('freelance/jobs/changeVisibility/'.$job->id) ?>" title="<?= $title ?>" class="icon-unlock <?= $locked ?>">Make Public</a></li>
          <? else: ?>
            <li class="hidden"><a href="<?= site_url('freelance/jobs/changeVisibility/'.$job->id) ?>" title="<?= $title ?>" class="icon-lock <?= $locked ?>">Make Private</a></li>
          <? endif ?>
        <? endif ?>
        <? if( !$job->is('closed') ): ?>
          <li><a href="<?= site_url('freelance/jobs/close/'.$job->id) ?>" class="icon-close">Close Posting</a></li>
        <? else: ?>
          <li><a href="<?= site_url('freelance/jobs/repost/'.$job->id) ?>" class="icon-repost">Repost</a></li>
        <? endif?>
      </ul>
    <? endif ?>

    <table class="statusbar span-19">
      <thead>
        <tr>
          <th><span class="icon-prize">terms
          </span></th>
          <th><span class="icon-entries">applicants</span></th>
          <th class = "last-child"><span class="icon-time">publish date</span></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <? if( $job->budget == null ) : ?>
              Flexible <span class="budget-small"><?= $job->terms(false) ?></span>
            <? else : ?>
              <?= $job->terms() ?>
            <? endif ?>
          </td>
          <td><?= $job->numberOfCandidates('active') ?></td>
          <td class = "last-child">
          <?= date('M d, Y', strtotime($job->publish_date)) ?>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <? if( $job->candidate($this->auth_user)->is('invited') ): ?>
    <div id="notification-message-container span-23">
      <div class="notification-message-container notification-class-general span-23">
        <a class="notification-message-x" href="#">X</a>
        <div class="notification-message-content span-22">
          <? $invMsg = $job->candidate($this->auth_user)->inviteMsg() ?>
          <strong>You have been invited to apply for this project
          <? if( !empty($invMsg) ): ?>
           with the following message:</strong><br /><?= $invMsg ?>
          <? else: ?>
          </strong>
          <? endif ?>
        </div>
      </div>
    </div>
  <? endif ?>

  <?
    $data['job'] = $job;
    $this->load->view('jobs/social-bar', $data);
  ?>
  <? // SUBNAVIGATION ?>
<? if( $this->auth_user->owns($job) or ($this->auth_user->hasApplied($job) and !isset($this->applying)) ): ?>
  <ul id="tabs" class="buttons dark-grey">
    <li class="first <?= ($page == 'description') ? 'current' : '' ?>">
      <a href = "<?= site_url('freelance/jobs/'.$job->id) ?>">Project Details</a>
    </li>

    <? if( $this->auth_user->hasApplied($job) ): ?>
      <li class="last <?= ($page == 'application')? 'current' :'' ?>">
        <a href = "<?= site_url('freelance/applications/view/'.$job->id) ?>">My Application</a>
      </li>
    <? else:?>
      <li class="last <?= ($page == 'applicants')? 'current' :'' ?>">
        <a href = "<?= site_url('freelance/jobs/applicants/'.$job->id) ?>">Applicants</a>
      </li>
    <? endif ?>
  </ul>

  <? if( $this->auth_user->owns($job) ): ?>
    <?=form_open('browse/people/'.$job->category()->category_url.'/') ?>
      <?= form_hidden('invite',true) ?>
      <?= form_hidden('skills',json_encode($job->browseSkills())) ?>
      <? //<a href="#" class="action-tab invite">Invite Designers</a> ?>
    <?=form_close() ?>
  <? endif ?>

<? elseif( !isset($this->applying) and $this->job->allowApplication($this->auth_user) ): ?>
  <? if ($job->candidate($this->auth_user)->is('invited')): ?>
    <a class="action-tab first" href="<?= site_url('freelance/applications/create/'.$job->id) ?>">Accept Invitation</a>
  <? else: ?>
    <a class="action-tab first" href="<?= site_url('freelance/applications/create/'.$job->id) ?>">Apply to this Project</a>
  <? endif ?>
  <? if (0): ?><a class="action link small" href="<?= site_url('start-a-design-project') ?>">Post Your Own Design Project</a><? endif ?>
<? endif ?>

<? if( !isset($this->applying) and $job->candidate($this->auth_user)->allowWithdraw() ): ?>
  <? if( $this->auth_user->childModel('fr_user')->isInvitedTo($job) ): ?>
    <a href="<?= site_url('freelance/applications/declineInvitation/'.$job->id) ?>" class="action multi-click link withdraw small span-5">Decline Invitation</a>
  <? else: ?>
    <a href="<?= site_url('freelance/applications/withdraw/'.$job->id) ?>" class="action multi-click link withdraw small span-5">Withdraw Application</a>
  <? endif ?>
<? endif ?>
</div>
