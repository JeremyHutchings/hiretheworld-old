<? // EMPLOYER COMPANY INFO WIDGET ?>
<div id="profileTop" class="span-24 append-bottom">
  <? if( $edit ): ?>
  <div class="infoEdit append-bottom align-right">
    <a href="<?= HTW.'users/contactInformation' ?>" class="action" id="edit-categories">
      <img src="<?= HTW.'application/images/icon/CTA-edit-icon.png' ?>" />&nbsp;edit your personal information
    </a>
    <a href="<?= HTW.'users/changePassword' ?>" class="action">
      <img src="<?= HTW.'application/images/icon/CTA-edit-icon.png' ?>" />&nbsp;change your password
    </a>
  </div>
  <? endif; ?>
  
  <div class="span-3">
    <div class="span-3 approval-profile-box" id="profile-edit">
      <? if( $edit ): ?>
        <a href="<?= HTW.'users/changeAvatar' ?>" id="edit-avatar">
      <? endif ?>
      <img src="<?= $user->avatar() ?>" alt="<?= $user->displayName() ?>" />
      <? if ($user->htwApproved()): ?>
        <img src="<?= $user->htwApprovedBadge()->url(); ?>" class="approval_badge"/>
        <span class="approval_badge_tooltip"><?= $user->htwApprovedBadge()->description ?></span>
      <? endif ?>
      <? if( $edit ): ?>
        </a>
      <? endif ?>
    </div>
    <? if( $edit ): ?>
      <a href="<?= HTW.'users/changeAvatar' ?>" id="edit-avatar">[change avatar]</a>
    <? endif ?>
  </div>
  <div class="span-21">
    <div class="span-15 profileNameTitle">
      <span class="profileName"><?= $user->displayName() ?></span>
      <? if( $edit ): ?>
        <? if( $user->show_name ): ?>
          <a href="<?= site_url('users/toggleName') ?>" class="help" title="Hide your full name from search results, email notifications, profiles etc.">[hide legal name]</a>
        <? else: ?>
          <a href="<?= site_url('users/toggleName') ?>" class="help" title="Show your full name in search results, email notifications, profiles etc.">[show legal name]</a>
        <? endif ?>
      <? endif ?>
    </div>
    <div class="span-6 profileLocation last align-right">
      <? if(!isNull($user->address()->country()->name)): ?>
      <strong>Location:</strong>&nbsp;
      <?= $user->address()->country()->name ?>
      <img src="<?= HTW.'application/images/flags/'.$user->address()->country()->flag() ?>" alt="flag of <?= $user->address()->country()->name ?>" title="<?= $user->address()->country()->name ?>" />
      <? endif ?>
    </div>
  </div>
</div>
