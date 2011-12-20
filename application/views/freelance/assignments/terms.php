<div id="overview-header" class="span-17 prepend-top prepend-1 append-1">
  <span class="header-xlg span-11">Contract Terms</span>
  <a href="<?= site_url('freelance/jobs/view/').$job->id ?>">View original job posting and application</a>
  <hr />
</div>

<div id="contract-terms" class="span-18 prepend-1 append-1">
  <span class="span-6 last header-normal">Employer:</span>
  <span class="span-6 last header-normal">Start Date:</span>
  <span class="span-5 last header-normal">Budget:</span>

  <a href="<?= site_url('profile/'.$assignment->client()->_uri->user_name.'/') ?>" class="span-6 last header-xxlg">
    <?= $assignment->client()->_html->displayName(false) ?>
  </a>
  <span class="span-6 last header-xxlg">
    <?= dateShort($assignment->start_date) ?>
  </span>
  <span class="span-6 last header-xxlg">
    <?= $assignment->application()->bid('short') ?>
  </span>
</div>

<div id="contract-terms" class="span-18 prepend-top prepend-1 append-1">
  <span class="span-6 last header-normal">Contractor:</span>
  <span class="span-6 last header-normal">Estimated End Date:</span>
<!--   <span class="span-5 last header-normal">Initial Escrow Deposit:</span> -->
  <span class="span-5 last header-normal">
  <? if( $job->isFixed() ): ?>
    Upfront Payment:
  <? else: ?>
    &nbsp;
  <? endif ?>
  </span>
  
  <a href="<?= site_url('profile/'.$assignment->provider()->_uri->user_name.'/') ?>" class="span-6 last header-xxlg">
    <?= $assignment->provider()->_html->displayName(false) ?>
  </a>
  <span class="span-6 last header-xxlg">
    <?= $assignment->application()->delivery() ?>
  </span>
  <span class="span-6 last header-xxlg">
  <? if( $job->isFixed() ): ?>
    <?= $assignment->application()->upfrontPayment() ?>
  <? else: ?>
    &nbsp;
  <? endif ?>
  </span>
</div>
