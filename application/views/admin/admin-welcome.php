<div class="container admin-welcome">
  <div class="span-24">
    <h1><?= $page_title ?></h1>
  </div>
</div>
<div id="content" class="container admin-welcome">
  <h2>General User Admin.</h2>
  <ul>
    <li><a href="<?= site_url('admin/users') ?>">Users</a></li>
    <li><a href="<?= site_url('admin/listUsers') ?>">Users List</a></li>
    <li><a href="<?= site_url('admin/listPaymentMethods') ?>">Payment Methods</a></li>
    <li><a href="<?= site_url('admin/jobs') ?>">Jobs</a></li>
    <li><a href="<?= site_url('admin/designContests') ?>">Contests</a></li>
    <li><a href="<?= site_url('admin/freelancers') ?>">Freelancers</a></li>
    <li><a href="<?= site_url('admin/employers') ?>">Employers</a></li>
  </ul>

  <h2>Revenue &amp; Finance</h2>
  <ul>
    <li><a href="<?= site_url('admin/revenue') ?>">Revenue</a></li>
    <li><a href="<?= site_url('admin/financial_summary') ?>">Financials</a></li>
    <li><a href="<?= site_url('admin/withdrawals') ?>">Withdrawals</a></li>
  </ul>

  <h2>Marketing</h2>
  <ul>
    <li><a href="<?= site_url('admin/notifications') ?>">Notifications</a></li>
    <li><a href="<?= site_url('admin/campaigns') ?>">Campaigns</a></li>
    <li><a href="<?= site_url('admin/promoCodes') ?>">Promo Codes</a></li>
    <li><a href="<?= site_url('admin/simulation') ?>">Email Simulation</a></li>
    <li><a href="<?= site_url('admin/mkt/contest/waiting/1') ?>">Marketing</a></li>
    <li><a href="<?= site_url('admin/heard_about_us') ?>">Heard About Us</a></li>
  </ul>

  <p class="hint">* Warning: May not contain actual Magic</p>
</div>

