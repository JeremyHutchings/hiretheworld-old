<div class="container admin-welcome">
  <div class="span-24">
    <h1><?= $page_title ?></h1>
  </div>
</div>
<div id="content" class="container admin-welcome">
  <h2>Administration</h2>
  <ul>
    <li><a href="<?= site_url('admin/listUsers') ?>">Users</a></li>
    <li><a href="<?= site_url('admin/listPaymentMethods') ?>">Payment Methods</a></li>
    <li><a href="<?= site_url('admin/jobs') ?>">Jobs</a></li>
    <li><a href="<?= site_url('admin/designContests') ?>">Contests</a></li>
  </ul>

  <h2>Communication</h2>
  <ul>
    <li><a href="<?= site_url('admin/notifications') ?>">Notifications</a></li>
    <li><a href="<?= site_url('admin/comments') ?>">Comments</a></li>
    <li><a href="<?= site_url('admin/simulation') ?>">Email Simulation</a></li>
  </ul>

  <h2>Live Data</h2>
  <ul>
    <li><a href="<?= site_url('admin/online') ?>">Online</a></li>
  </ul>

  <h2>Reports</h2>
  <ul>
    <li><a href="<?= site_url('admin/revenue') ?>">Revenue</a></li>
    <li><a href="<?= site_url('admin/funnel') ?>">Projects Stats</a></li>
    <li><a href="<?= site_url('admin/employers') ?>">Employers</a></li>
    <li><a href="<?= site_url('admin/freelancers') ?>">Freelancers</a></li>
    <li><a href="<?= site_url('admin/withdrawals') ?>">Withdrawals</a></li>
    <li><a href="<?= site_url('admin/social') ?>">Social Clicks</a></li>
    <li><a href="<?= site_url('admin/bpdata') ?>">BP Data</a></li>
    <li><a href="<?= site_url('admin/intervaldata') ?>">Interval Data</a></li>
  </ul>

  <h2>Marketing</h2>
  <ul>
    <li><a href="<?= site_url('admin/campaigns') ?>">Campaigns</a></li>
    <li><a href="<?= site_url('admin/heard_about_us') ?>">Heard About Us</a></li>
    <li><a href="<?= site_url('landing_pages/editor') ?>" target="_blank">Landing Pages</a></li>
    <li><a href="<?= site_url('admin/mkt/contest/waiting/1') ?>">Marketing Material</a></li>
    <li><a href="<?= site_url('admin/promoCodes') ?>">Promo Codes</a></li>
    <li><a href="<?= site_url('admin/upload') ?>">Upload Images</a></li>
  </ul>

  <h2>Virtual Office</h2>
  <ul>
    <li><a href="<?= site_url('admin/client_software_updates') ?>">Upload Updates</a></li>
    <li><a href="<?= site_url('admin/client_software_errors') ?>">View Errors</a></li>
  </ul>

  <h2>Misc</h2>
  <ul>
    <li><a href="<?= site_url('admin/bumpVersion') ?>">Bump Version</a></li>
  </ul>

  <p class="hint">* Warning: May not contain actual Magic</p>
</div>

