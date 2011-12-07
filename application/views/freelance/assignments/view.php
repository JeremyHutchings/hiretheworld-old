<div id="workroom" class="container prepend-top">
  <div class="span-24">
    <? $this->load->view('freelance/assignments/header'); ?>
  </div>

  <div class="span-5 last">
    <? $this->load->view('freelance/assignments/sidebar'); ?>
  </div>

  <div id= "workroom-content" class="span-19 last">
    <div id="overview-header" class="span-17 prepend-top prepend-1 append-1">
      <span class="header-xlg span-12">Contract Terms</span>
      <a href="<?= site_url('freelance/jobs/view/').$job->id ?>" class="small">View original job posting and application</a>
      <hr />
    </div>

    <div id="contract-terms" class="span-17 prepend-1 append-1">
      <span class="span-6 last header-normal">Employer:</span>
      <span class="span-6 last header-normal">Start Date:</span>
      <span class="span-5 last header-normal">Budget:</span>

      <a href="<?= site_url('profile/'.$assignment->provider()->_uri->user_name.'/') ?>" class="span-6 last header-xxlg">
        <?= $assignment->provider()->_html->displayName(false) ?>
      </a>
      <span class="span-6 last header-xxlg">
        <?= dateShort($assignment->start_date) ?>
      </span>
      <span class="span-5 last header-xxlg">
        <?= $assignment->application()->bid('short') ?>
      </span>
    </div>

    <div id="contract-terms" class="span-17 prepend-top prepend-1 append-1">
      <span class="span-6 last header-normal">Contractor:</span>
      <span class="span-6 last header-normal">Estimated End Date:</span>
      <span class="span-5 last header-normal">Initial Escrow Deposit:</span>

      <a href="<?= site_url('profile/'.$assignment->provider()->_uri->user_name.'/') ?>" class="span-6 last header-xxlg">
        <?= $assignment->client()->_html->displayName(false) ?>
      </a>
      <span class="span-6 last header-xxlg">
        <?= $assignment->application()->delivery() ?>
      </span>
      <span class="span-5 last header-xxlg">
        <?= $assignment->application()->upfrontPayment() ?>
      </span>
    </div>
  </div>
</div>
