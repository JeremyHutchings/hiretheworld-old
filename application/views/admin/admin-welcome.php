<div id="content" class="container admin-welcome">

  <h1><?= $page_title ?></h1>

  <div class="row">
    <div class="span6">
      <h3>Administration</h3>
      <ul class="nav nav-pills">
        <li><a href="<?= site_url('admin/listUsers') ?>">Users</a></li>
        <li><a href="<?= site_url('admin/listPaymentMethods') ?>">Payment Methods</a></li>
        <li><a href="<?= site_url('admin/jobs') ?>">Jobs</a></li>
        <li><a href="<?= site_url('admin/designContests') ?>">Contests</a></li>
      </ul>
    </div>
    <div class="span6">
      <h3>Communication</h3>
      <ul class="nav nav-pills">
        <li><a href="<?= site_url('admin/notifications') ?>">Notifications</a></li>
        <li><a href="<?= site_url('admin/comments') ?>">Comments</a></li>
        <li><a href="<?= site_url('admin/simulation') ?>">Email Simulation</a></li>
      </ul>
    </div>
  </div>

  <div class="row">
    <div class="span6">
      <h3>Reports</h3>
      <ul class="nav nav-pills">
        <li><a href="<?= site_url('admin/revenue') ?>">Revenue</a></li>
        <li><a href="<?= site_url('admin/funnel') ?>">Projects Stats</a></li>
        <li><a href="<?= site_url('admin/employers') ?>">Employers</a></li>
        <li><a href="<?= site_url('admin/freelancers') ?>">Freelancers</a></li>
        <li><a href="<?= site_url('admin/withdrawals') ?>">Withdrawals</a></li>
        <li><a href="<?= site_url('admin/social') ?>">Social Clicks</a></li>
        <li><a href="<?= site_url('admin/bpdata') ?>">BP Data</a></li>
        <li><a href="<?= site_url('admin/intervaldata') ?>">Interval Data</a></li>
      </ul>
    </div>
    <div class="span6">
      <h3>Marketing</h3>
      <ul class="nav nav-pills">
        <li><a href="<?= site_url('admin/campaigns') ?>">Campaigns</a></li>
        <li><a href="<?= site_url('admin/heard_about_us') ?>">Heard About Us</a></li>
        <li><a href="<?= site_url('landing_pages/editor') ?>" target="_blank">Landing Pages</a></li>
        <li><a href="<?= site_url('admin/mkt/contest/waiting/1') ?>">Marketing Material</a></li>
        <li><a href="<?= site_url('admin/promoCodes') ?>">Promo Codes</a></li>
        <li><a href="<?= site_url('admin/upload') ?>">Upload Images</a></li>
      </ul>
    </div>
  </div>

  <div class="row">
    <div class="span4">
      <h3>Virtual Office</h3>
      <ul class="nav nav-pills">
        <li><a href="<?= site_url('admin/client_software_updates') ?>">Upload Updates</a></li>
        <li><a href="<?= site_url('admin/client_software_errors') ?>">View Errors</a></li>
      </ul>
    </div>
    <div class="span4">
      <h3>Live Data</h3>
      <ul class="nav nav-pills">
        <li><a href="<?= site_url('admin/online') ?>">Online</a></li>
      </ul>
    </div>
    <div class="span4">
      <h3>Misc</h3>
      <ul class="nav nav-pills">
        <li><a href="<?= site_url('admin/bumpVersion') ?>">Bump Version</a></li>
      </ul>
    </div>
  </div>

</div>