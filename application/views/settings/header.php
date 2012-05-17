<? // PAGE HEADER ?>
<div id="page-header">
  <? // SUBNAVIGATION ?>
  <ul id="tabs" class="buttons dark-grey">
    <li class="first <?= ($filter_tab == 'settings') ? 'current' : '' ?>">
      <a href="<?= site_url('settings') ?>" title="Personal">Personal Settings</a>
    </li>
    <li class="<?= ($filter_tab == 'password') ? 'current' : '' ?>">
      <a href="<?= site_url('settings/password') ?>" title="Password">Password</a>
    </li>
    <li class="<?= ($filter_tab == 'notifications') ? 'current' : '' ?>">
      <a href="<?= site_url('settings/notifications') ?>" title="Email Notifications">Email Notifications</a>
    </li>
    <li class="last <?= ($filter_tab == 'social') ? 'current' : '' ?>">
      <a href="<?= site_url('settings/social') ?>" title="Social Settings">Social Settings</a>
    </li>
  </ul>
</div>
