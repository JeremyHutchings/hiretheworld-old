<? // assignment_id used in common.js so include it in every page ?>
<?= form_hidden('assignment_id', $assignment->id) ?>

<div id="content" class="container prepend-top workroom">
  <? if( $assignment->contract_terms()->isHourly() &&
        $assignment->contract_terms()->project_timeline != 0 &&
        empty($this->auth_user->vo_last_update) &&
        !$this->auth_user->owns($assignment) ) : ?>
    <?= $this->load->view('freelance/assignments/virtual-office-download-fallr') ?>
  <? else : ?>
    <? if ($should_verify): ?>
      <? if ($this->auth_user->owns($job)): ?>
        <? $data['in_workroom'] = true; ?>
        <?= $this->load->view('forms/payment_verification', $data) ?>
      <? elseif ($assignment->warn_unverified): ?>
        <?= $this->load->view('freelance/assignments/unverified-warning.php') ?>
      <? endif ?>
    <? endif ?>
  <? endif ?>

  <div class="span-24">
    <? $this->load->view('freelance/assignments/header'); ?>
  </div>

  <div class="span-5 last">
    <? $this->load->view('freelance/assignments/sidebar'); ?>
  </div>

  <div id= "workroom-content" class="span-19 last append-bottom">
  <? if( $section != 'timeline' ) : ?>
    <div id="tab-header" class="span-18 prepend-top prepend-1 append-1">
      <div class="header-xlg span-11"><?= $tab_header ?></div>
      <div class="span-7 last">
        <div class="span-7 last">
          <a href="<?= createFreelanceJobURL($job) ?>" class="link">
            View original project posting and application
          </a>
        </div>
        <? if (false && isset($account_balance)): // don't show account balance for now ?>
          <div class="span-6 last">
            <span class="span-4 last">Your Account Balance:</span>
            <span class="span-2 last summary funds"><?= money($account_balance) ?></span>
          </div>
        <? endif ?>
      </div>
      <hr />
    </div>
  <? endif ?>
    <? $this->load->view('freelance/assignments/'.$page); ?>
  </div>
</div>
