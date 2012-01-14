<div id="content" class="container prepend-top workroom">
  <div class="span-24">
    <? $this->load->view('freelance/assignments/header'); ?>
  </div>

  <div class="span-5 last">
    <? $this->load->view('freelance/assignments/sidebar'); ?>
  </div>

  <div id= "workroom-content" class="span-19 last append-bottom">
    <div id="tab-header" class="span-18 prepend-top prepend-1 append-1">
      <div class="header-xlg span-11"><?= $tab_header ?></div>
      <div class="span-7 last">
        <div class="span-7">
          <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>">
            View original job posting and application
          </a>
        </div>
        <? if (isset($account_balance)): ?>
          <div class="span-7">
            <span class="span-5 last">Your Account Balance:</span>
            <span class="span-2 last summary funds"><?= money($account_balance) ?></span>
          </div>
        <? endif ?>
        <? if (isset($fixed_bid) && (!is_null($fixed_bid))): ?>
          <div class="span-7">
            <span class="span-5 last">Amount Unpaid on Contract:</span>
            <span class="span-2 last summary funds"><?= money($ledger->diff_total->raw) ?></span>
          </div>
        <? endif ?>
      </div>
      <hr />
    </div>

    <? $this->load->view('freelance/assignments/'.$page); ?>
  </div>
</div>