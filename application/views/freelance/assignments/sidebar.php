<div class="sidebar">
  <div class="section">
    <div class="list">
      <h5 <?= ($section == 'terms')? 'class="current"' : '' ?>>
        <a href="<?= site_url('freelance/assignments/view/').$assignment->id ?>">Contract Terms</a>
      </h5>
      <h5 <?= ($section == 'payments')? 'class="current"' : '' ?>>
        <a href="<?= site_url('freelance/assignments/payments/').$assignment->id ?>">Payments</a>
      </h5>
      <h5 <?= ($section == 'discussion')? 'class="current"' : '' ?>>
        <a href="<?= site_url('freelance/assignments/discussion/').$assignment->id ?>">Messages 
          <? $numMessages = $assignment->application()->newMessages($this->auth_user->id) ?>
          <?= ( $numMessages > 0) ? '<span class="messageCount yellow">' . $numMessages . '</span>' : '' ?></a>
      </h5>
      <h5 <?= ($section == 'files')? 'class="current"' : '' ?>>
        <a href="<?= site_url('freelance/assignments/files/').$assignment->id ?>">Files</a>
      </h5>
      <? // DISABLING TIMELINE TAB FOR NOW ?>
      <? if( $assignment->application()->terms()->project_timeline != 0 ): ?>
        <h5 <?= ($section == 'timeline')? 'class="current"' : '' ?>>
          <a href="<?= site_url('freelance/assignments/timeline/').$assignment->id ?>">Timeline</a>
        </h5>
      <? endif ?>
    </div>
  </div>
</div>
