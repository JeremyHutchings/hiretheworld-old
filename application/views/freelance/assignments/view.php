<div id="content" class="container prepend-top workroom">
  <div class="span-24">
    <? $this->load->view('freelance/assignments/header'); ?>
  </div>

  <div class="span-5 last">
    <? $this->load->view('freelance/assignments/sidebar'); ?>
  </div>

  <div id= "workroom-content" class="span-19 last append-bottom">
  <? if( $section != 'workdiary' ) : ?>
    <div id="tab-header" class="span-18 prepend-top prepend-1 append-1">
      <div class="header-xlg span-12"><?= $tab_header ?></div>
      <div class="span-6 last">
        <div class="span-6 last">
          <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>">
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
