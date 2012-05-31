<? // USER WAS HIRED FOR THIS PROJECT BUT NOT CONFIRMED ?>
<? if( !$this->auth_user->owns($job) and $job->candidate($this->auth_user)->is('pending') ): ?>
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
  // freelance => 3
  $breadcrumbs = UserFilter::subcategoryBreadcrumbs(3, $this->job->subcategory_id);

  $breadcrumbStr = '';
  foreach ($breadcrumbs as $breadcrumb)
  {
    $url = site_url('browse/' . $breadcrumb->auto);

    $breadcrumbStr .= ($breadcrumbStr != '') ? ' &raquo; ' : '';
    $breadcrumbStr.= "<a href=\"$url\">{$breadcrumb->text}</a>";
  }
?>
<div id="page-header" itemscope="itemscope" itemtype="http://schema.org/Event">
  <? // PROJECT TITLE ?>
  <div id = "page-title" class = "container span-24">
    <h1 class="word-wrap">
      <?= $job->_html->title ?>
    </h1>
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
    <span class="<?= $job->getStatusIcon() ?> icon-right status right">
    <? if( $job->is('pending') ): ?>
      <a href="#" class="pending-project">Project Posting is <?= $job->status() ?></a>
      <div class = "prepend-small span-6 hidden pending-content"> Your project posting is currently being reviewed to ensure it meets our <a href="http://hiretheworld.zendesk.com/entries/20704772-the-job-moderation-process" target="HiretheWorld Help Centre">quality standards</a>. Once your project has been approved, it will appear on the <a href=<?= site_url('browse/OPEN') ?> target="_blank">Find Work</a> page. Should your project require any changes before being approved, we'll contact you.</div>
    <? else: ?>
      Project Posting is <?= $job->status();?>
    <?endif?>
    </span>
  </div>

  <? if ($job->deleted): ?>
  <div class="span-17">
    <strong class="red big-text">This project is deleted</strong>
  </div>
  <? endif ?>

  <? // STATUS-BAR ?>
  <div id="status-bar"  class="frame toolbar grey span-24 append-bottom">
    <? if( $this->auth_user->owns($job) ): ?>
      <ul class="links right">
        <? if( $job->is('draft') ): ?>
          <li><a href="<?= site_url('freelance/jobs/edit/'.$job->id) ?>" class="icon-edit">Edit Project</a></li>
          <li><a href="<?= site_url('freelance/jobs/delete/'.$job->id) ?>" class="icon-delete">Delete</a></li>
        <? elseif( $job->is('open') or $job->is('pending') ): ?>
          <li><a href="<?= site_url('freelance/jobs/edit/'.$job->id) ?>" class="icon-edit">Edit Project</a></li>
          <? if( $job->private ): ?>
          <li><a href="<?= site_url('freelance/jobs/changeVisibility/'.$job->id) ?>" class="icon-unlock">Make Public</a></li>
          <? else: ?>
          <li><a href="<?= site_url('freelance/jobs/changeVisibility/'.$job->id) ?>" class="icon-lock">Make Private</a></li>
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
          <td><?= $job->terms() ?></td>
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
    if( !$job->has('sej') and !$job->private and $job->published() )
    {
      $data['assets']['share_ref'] = 'project-description';
      $data['assets']['share_link'] = share_url( $job );
      $data['object_type'] = 'job';
      $data['object_id'] = $job->id;
      $this->session->set_userdata('social_ref', 'project-description');
      // If the employer has not shared on two networks, then set incentives message

      if( $this->auth_user->owns($job) )
      {
        $sc = $job->socialClicks( array('by_network'=>true, 'start_date'=>$job->publish_date) );
        if( $job->hasIncentive() )
        {

        }
        else
        {
          if( count( $sc ) == 0 )
          {
            $data['incentives_class'] = 'incentives-start refresh';
            $data['incentives_html'] = '<a href="#" class="incentives-link"><strong>Share your project and get free upgrades.</strong> <br />Click here for details</a>';
          }
          elseif( count( $sc ) == 1 )
          {
            $network = socialclick::getType( $sc[0]->type );
            $data['incentives_class'] = 'incentives-inprogress refresh';
            $data['incentives_html'] = '<a href="#" class="incentives-link"><strong>You shared on '.$network->name.'!</strong> <br />If you share on one more network, you get a free uprade!</a>';
          }
          else
          {
            $data['incentives_class'] = 'incentives-inprogress refresh';
            $data['incentives_html'] = '<a href="#" class="incentives-link"><strong>Click here to claim your free upgrade!</a></strong>';
          }
          if( count($sc) < 2 )
            $data['incentives_fallr_content'] = '<p>Sharing your project with your network benefits you and our community of freelancers. Share your project on two social networks and get one of the following upgrades for free</p><ul><li><strong>Feature your project posting</strong></li><li><strong>A $5 credit towards your next payment</strong></li></ul>';
          else
            $data['incentives_fallr_content'] = '<form id="incentives-form" method="post" action="'.site_url('jobs/addIncentive').'"><p>I would like to: </p><p><input type="radio" id="ff" value="ff" name="incentive" class="required" /><label for="ff">Feature my project for free</label></p><p><input type="radio" id="c5" value="c5" name="incentive" class="required" /><label for="c5">Receive a $5 credit in my HiretheWorld Account</label></p></form>';
        }

      }
      $this->load->view('includes/social-widgets/social-widget-vert', $data);
    }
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
    <a href = "<?= site_url('contractors/browse-by-category/categories/'.$job->subcategory()->category()->id) ?>" class = "action-tab invite'?>">Invite Freelancers</a>
  <? endif ?>

<? elseif( !isset($this->applying) and $this->job->allowApplication($this->auth_user) ): ?>
  <a class="action-tab first" href="<?= site_url('freelance/applications/create/'.$job->id) ?>">Apply to this Project</a>
  <a class="action link small" href="<?= site_url('freelance/jobs/create') ?>">Post Your Own Project</a>
<? endif ?>

<? if( !isset($this->applying) and $job->candidate($this->auth_user)->allowWithdraw() ): ?>
  <? if( $this->auth_user->childModel('fr_user')->isInvitedTo($job) ): ?>
    <a href="<?= site_url('freelance/applications/declineInvitation/'.$job->id) ?>" class="action multi-click link withdraw small span-5">Decline Invitation</a>
  <? else: ?>
    <a href="<?= site_url('freelance/applications/withdraw/'.$job->id) ?>" class="action multi-click link withdraw small span-5">Withdraw Application</a>
  <? endif ?>
<? endif ?>
</div>
