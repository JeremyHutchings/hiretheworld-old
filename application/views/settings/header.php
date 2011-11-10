
<div id="page-content" class="span-18 last">  
  <? // PAGE HEADER ?>
  <div id="page-header">
    <? // SUBNAVIGATION ?>
    <ul id="tabs" class="buttons dark-grey">
      <li class="first <?= ($filter_tab == 'settings') ? 'current' : '' ?>">
        <a href="<?= site_url('settings') ?>" title="Settings">Settings</a>
      </li>
      <li class="<?= ($filter_tab == 'password') ? 'current' : '' ?>">
        <a href="<?= site_url('settings/password') ?>" title="Password">Password</a>
      </li>
      <li class="last <?= ($filter_tab == 'email') ? 'current' : '' ?>">
        <a href="<?= site_url('settings/email') ?>" title="Email Settings">Email Settings</a>
      </li>
    </ul>
  </div>
</div>

