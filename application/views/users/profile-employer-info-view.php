<? // EMPLOYER COMPANY INFO WIDGET ?>
<div id="profileTop" class="span-24 append-bottom">
  <? if( $edit ): ?>
  <div class="infoEdit append-bottom align-right">
    <a href="<?= site_url('users/contactInformation') ?>" class="action" id="edit-categories">
      <img src="<?= site_url('application/images/icon/CTA-edit-icon.png') ?>" />&nbsp;edit your personal information
    </a>
    <a href="<?= site_url('users/changePassword') ?>" class="action">
      <img src="<?= site_url('application/images/icon/CTA-edit-icon.png') ?>" />&nbsp;change your password
    </a>
  </div>
  <? endif; ?>

  <div class="span-3">
    <div class="span-3 approval-profile-box" id="profile-edit">
      <? if( $edit ): ?>
        <a href="<?= site_url('users/changeAvatar') ?>" id="edit-avatar">
      <? endif ?>
      <img src="<?= $user->avatar() ?>" alt="<?= $user->_html->displayName() ?>" />
      <? $badge = $user->htwApproved(); ?>
      <? if ($badge): ?>
        <img src="<?= $badge->url(); ?>" class="approval_badge"/>
        <span class="approval_badge_tooltip"><?= $badge->_html->description ?></span>
      <? endif ?>
      <? if( $edit ): ?>
        </a>
      <? endif ?>
    </div>
    <? if( $edit ): ?>
      <a href="<?= site_url('users/changeAvatar') ?>" id="edit-avatar">[change avatar]</a>
    <? endif ?>
  </div>
  <div class="span-21">
    <div class="span-15 profileNameTitle">
      <span class="profileName"><?= $user->_html->displayName() ?></span>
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
      <?= $user->address()->country()->_html->name ?>
      <img class="flag" src="<?= site_url('application/images/flags/'.$user->address()->country()->_html->flag()) ?>" alt="flag of <?= $user->address()->country()->_html->name ?>" title="<?= $user->address()->country()->_html->name ?>" />
      <? endif ?>
    </div>
  </div>
</div>
