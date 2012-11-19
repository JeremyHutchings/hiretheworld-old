<div class="span-24">
  <ul id="tabs" class="buttons compact dark-grey">
    <!-- administration -->
    <li <?= ($page == 'listUsers')? 'class="first current"' : 'class="first"' ?>><a href="<?= site_url('admin/listUsers') ?>">Users</a></li>
    <li <?= ($page == 'listPaymentMethods')? 'class="current"' : '' ?>><a href="<?= site_url('admin/listPaymentMethods') ?>">Paymnt Mthds</a></li>
    <li <?= ($page == 'jobs')? 'class="current"' : '' ?>><a href="<?=site_url('admin/jobs') ?>">Jobs</a></li>
    <li <?= ($page == 'design-contests')? 'class="current"' : '' ?>><a href="<?=site_url('admin/designContests') ?>">Contests</a></li>

    <!-- communication -->
    <li <?= ($page == 'notifications')? 'class="current"' : '' ?>><a href="<?= site_url('admin/notifications') ?>">Notifications</a></li>
    <li <?= ($page == 'comments')? 'class="current"' : '' ?>><a href="<?= site_url('admin/comments') ?>">Comments</a></li>
    <li <?= ($page == 'simulation')? 'class="current"' : '' ?>><a href="<?= site_url('admin/simulation') ?>">Simulation</a></li>
    <li <?= ($page == 'online')? 'class="last current"' : 'class="last"' ?>><a href="<?= site_url('admin/online') ?>">Online</a></li>
  </ul>

  <ul id="tabs" class="buttons compact dark-grey">
    <!-- reports -->
    <li <?= ($page == 'revenue')? 'class="first current"' : 'class="first"' ?>><a href="<?= site_url('admin/revenue') ?>">Revenue</a></li>
    <li <?= ($page == 'funnel')? 'class="current"' : '' ?>><a href="<?= site_url('admin/funnel') ?>">Projects Stats</a></li>
    <li <?= ($page == 'employers')? 'class="current"' : '' ?>><a href="<?= site_url('admin/employers') ?>">Employers</a></li>
    <li <?= ($page == 'freelancers')? 'class="current"' : '' ?>><a href="<?= site_url('admin/freelancers') ?>">Freelancers</a></li>
    <li <?= ($page == 'withdrawals')? 'class="current"' : '' ?>><a href="<?= site_url('admin/withdrawals') ?>">Withdrawals</a></li>
    <li <?= ($page == 'social_clicks')? 'class="current"' : '' ?>><a href="<?= site_url('admin/social') ?>">Social Clicks</a></li>
    <li <?= ($page == 'bp_data')? 'class="current"' : '' ?>><a href="<?= site_url('admin/bpdata') ?>">BP Data</a></li>
    <li <?= ($page == 'interval_data')? 'class="last current"' : 'class="last"' ?>><a href="<?= site_url('admin/intervaldata') ?>">Interval Data</a></li>
  </ul>

  <ul id="tabs" class="buttons compact dark-grey">
    <!-- marketing -->
    <li <?= ($page == 'campaigns')? 'class="first current"' : 'class="first"' ?>><a href="<?= site_url('admin/campaigns') ?>">Campaigns</a></li>
    <li <?= ($page == 'heard_about_us')? 'class="current"' : '' ?>><a href="<?= site_url('admin/heard_about_us') ?>">Heard About Us</a></li>
    <li <?= ($page == 'landing_pages')? 'class=" current"' : '' ?>><a href="<?= site_url('landing_pages/editor') ?>" target="_blank">Landing Pages</a></li>
    <li <?= ($page == 'mkt')? 'class="current"' : '' ?>><a href="<?= site_url('admin/mkt/contest/waiting/1') ?>">Mkt</a></li>
    <li <?= ($page == 'promoCodes')? 'class="last current"' : 'class="last"' ?>><a href="<?=site_url('admin/promoCodes') ?>">Promo Codes</a></li>
  </ul>

  <ul id="tabs" class="buttons compact dark-grey">
    <!-- virtual office -->
    <li <?= ($page == 'client_software_updates')? 'class="first current"' : 'class="first"' ?>><a href="<?= site_url('admin/client_software_updates') ?>">Client Software Updates</a></li>
    <li <?= ($page == 'client_software_errors')? 'class="last current"' : 'class="last"' ?>><a href="<?= site_url('admin/client_software_errors') ?>">Client Software Errors</a></li>
  </ul>

  <ul id="tabs" class="buttons compact dark-grey">
    <!-- misc -->
    <li <?= ($page == 'bumpVersion')? 'class="first last current"' : 'class="first last"' ?>><a href="<?= site_url('admin/bumpVersion') ?>">Bump Version</a></li>
  </ul>
</div>
