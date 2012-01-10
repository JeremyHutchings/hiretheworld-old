<div id="overview-header" class="span-17 prepend-top prepend-1 append-1">
  <span class="header-xlg span-11">Contract Terms</span>
  <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>">
    View original job posting and application
  </a>
  <hr />
</div>

<div id="contract-terms" class="span-18 prepend-1">
  <span class="span-17 last header-xlg">
    Contract between 
    <a href="<?= site_url('profile/'.$assignment->client()->_uri->user_name.'/') ?>">
    <?= $assignment->client()->_html->displayName(false) ?>
    </a> 
    (<strong>employer</<strong>) and 
    <a href="<?= site_url('profile/'.$assignment->provider()->_uri->user_name.'/') ?>">
      <?= $assignment->provider()->_html->displayName(false) ?>
    </a>
    (<strong>contractor</<strong>)
  </span>
</div>

<div id="contract-terms" class="span-18 prepend-top prepend-1">
  <span class="span-2 last header-normal">Start Date:</span>
  <span class="span-5 prepend-half last header-xlg">
    <?= dateShort($assignment->start_date) ?>
  </span>

  <span class="span-3-5 last header-normal">Estimated Delivery:</span>
  <span class="span-5 last header-xlg">
    <?= $assignment->application()->delivery() ?>
  </span>
</div>

<div id="contract-terms" class="span-18 prepend-top prepend-1">
  <span class="span-2 last header-normal">Budget:</span>
  <span class="span-5 prepend-half last header-xlg">
    <?= $assignment->application()->bid('short') ?>
  </span>

  <? if( $job->isFixed() ): ?>
    <span class="span-3-5 last header-normal">
      Upfront Payment:
    </span>
    <span class="span-5 last header-xlg">
      <?= $assignment->application()->upfrontPayment() ?>
    </span>
  <? else: ?>
    &nbsp;
  <? endif ?>
</div>

<div id="contract-terms" class="span-18 prepend-top prepend-1">

<!--   <span class="span-5 last header-normal">Initial Escrow Deposit:</span> -->
  

  <? if( $assignment->isEnded() ): ?>
  <div id="feedback-box" class="span-17 prepend-top">
    <? if( $assignment->client()->rated($assignment) and $assignment->provider()->rated($assignment) ): ?>
      <hr />
      <h3>Feedback for Employer</h3>
      <div class="span-7 last append-bottom prepend-top">
      <? foreach( $client_ratings as $cur ): ?>
        <div class="span-3 last"><?= _htmltransform($cur->name) ?></div>
        <div class="span-3 last"><?= starRating($cur->value) ?></div>
      <? endforeach ?>
      </div>
      <div class="span-10 last append-bottom prepend-top">
        <div class="header-lg">Comments:</div>
        <?= nl2br($client_comments) ?>
      </div>
    <? endif ?>

    <? if( ( $assignment->client()->rated($assignment) and $assignment->provider()->rated($assignment) ) or $this->auth_user->owns($assignment) ): ?>
      <hr />
      <h3>Feedback for Contractor</h3>
      <div class="span-7 last append-bottom prepend-top">
      <? foreach ($provider_ratings as $cur): ?>
        <div class="span-3 last"><?= _htmltransform($cur->name) ?></div>
        <div class="span-3 last"><?= starRating($cur->value) ?></div>
      <? endforeach ?>
      </div>
      <div class="span-10 last append-bottom prepend-top">
        <div class="header-lg">Comments:</div>
        <?= nl2br($provider_comments) ?>
      </div>
    <? endif ?>
  </div>
  <? endif ?>
</div>
