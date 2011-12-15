<div class="sidebar">
  <div class="section">
    <div class="list">
      <h5 <?= ($view == 'assignments/view')? 'class="current"' : '' ?>>
        <a href="<?= site_url('freelance/assignments/view/').$assignment->id ?>">Contract Terms</a>
      </h5>
      <h5 <?= ($view == 'assignments/payments' or $view == 'assignments/payment-form')? 'class="current"' : '' ?>>
        <a href="<?= site_url('freelance/assignments/payments/').$assignment->id ?>">Payments</a>
      </h5>
      <h5 <?= ($view == 'assignments/discussion')? 'class="current"' : '' ?>>
        <a href="<?= site_url('freelance/assignments/discussion/').$assignment->id ?>">Messages</a>
      </h5>
      <h5 <?= ($view == 'assignments/files')? 'class="current"' : '' ?>>
        <a href="<?= site_url('freelance/assignments/files/').$assignment->id ?>">Files</a>
      </h5>
    </div>
  </div>
</div>
