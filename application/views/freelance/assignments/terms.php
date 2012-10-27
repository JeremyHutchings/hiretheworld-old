<? $terms = $assignment->application()->terms(); ?>
<div id="contract-terms" class="span-18 prepend-1 append-bottom">
  <? if( $this->assignment->isEnded() ): ?>
    <span class="header-lg span-11 append-bottom">
      <?= $this->assignment->reason()->name ?>
    </span>
  <? endif ?>

  <span class="span-17 last header-lg">
    Contract between
    <a href="<?= profileLink($assignment->client()) ?>"><?= $assignment->client()->_html->displayName(false) ?></a> (employer) and
    <a href="<?= profileLink($assignment->provider()) ?>"><?= $assignment->provider()->_html->displayName(false) ?></a> (designer)
  </span>

  <div class="span-17 prepend-top">
    <span class="span-2 last header-normal">Start Date:</span>
    <span class="span-5 prepend-quarter last header-lg">
      <?= dateShort($assignment->start_date) ?>
    </span>

    <span class="span-3-5 last header-normal">Estimated Delivery:</span>
    <span class="span-5 last header-lg">
      <?= $terms->delivery() ?>
    </span>
  </div>

  <? if( $assignment->application()->terms()->job_type == 'h' ) : ?>
    <div class="span-17 prepend-top">
      <span class="span-2 last header-normal">Auto-Billing:</span>
      <span class="span-5 prepend-quarter last header-lg">
        <?= contract_terms::$_TIMELINE_SETTINGS[$assignment->application()->terms()->project_timeline] ?>
        <? if ($assignment->application()->terms()->project_timeline != 0) : ?>
         every <?= milisecondsToString($assignment->application()->terms()->interval, true)->string ?>
        <? endif ?>
      </span>
    </div>
  <? endif ?>

  <div class="span-17 prepend-top">
    <span class="span-2 last header-normal">Budget:</span>
    <span class="span-5 prepend-quarter last header-lg">
      <?= $assignment->application()->bid('short') ?>
    </span>

    <? if( $terms->isFixed() ): ?>
      <span class="span-3-5 last header-normal">
        Initial Escrow Deposit:
      </span>
      <span class="span-5 last header-lg">
        <?= $terms->upfrontPayment() ?>
      </span>
    <? else: ?>
      &nbsp;
    <? endif ?>
  </div>

  <? if ($show_tax && $assignment->isActive()): ?>
    <div class="span-17">
      <span class="span-2 last header-normal">Tax:</span>
      <span class="span-5 prepend-quarter last tax">
        <?
          $increment = $terms->isHourly() ? 'hour' : ($terms->isPerUnit() ? $terms->getUnitName() : '');
          $tail = ($terms->isFixed()) ? '' : '/' . $increment;
        ?>
        <?= money($amounts->tax) . $tail ?> (on budget amount)
      </span>
    </div>
  <? endif ?>

  <div class="span-17 prepend-top">
    <span class="span-2 last header-normal">Total Paid:</span>
    <span class="span-5 prepend-quarter last header-lg">
      <?
        $amount = ($ledger->pending->raw > 0) ? ($ledger->total->raw - $ledger->pending->raw) : Invoice::getPaidAmounts($assignment->project_get_project_id())->raw;
        echo money($amount);
      ?>
    </span>
  </div>

  <? if ($show_tax && $assignment->isEnded()): ?>
    <div class="span-17">
      <span class="span-2 last header-normal">Tax:</span>
      <span class="span-5 prepend-quarter last tax">
        <?
          $amount = ($ledger->pending->raw > 0) ? ($ledger->total->tax - $ledger->pending->tax) : Invoice::getPaidAmounts($assignment->project_get_project_id())->tax;
          echo money($amount);
        ?>
      </span>
    </div>
  <? endif ?>
  <? if( $terms->isHourly() ): ?>
    <div class="span-17 prepend-top">
      <span class="span-5 last header-normal">Maximum hours per week:</span>
      <span class="span-5 prepend-quarter last header-lg">
        <span class="workload-hours"><?= $terms->workload == 0 ? 'Not set. ' : $terms->workload . ' Hours/week'?></span>
        <? if( $this->auth_user->owns($job) ) : ?>
          <a class="cap-btn" href="#">change</a> <?= zenhelp(false, 'The new hourly limit will not be applied to the previous working weeks. Go to the <a href="' . site_url('freelance/assignments/payments/' . $assignment->id) . '" alt="Payments">payments</a> tab to approve previous overtime invoices.') ?>
        <? endif ?>
      </span>
    </div>
    <div class="span-17 hourly-cap hidden">
      <? if( $this->auth_user->owns($job) ) : ?>
        <form id="workload-form" method="post" action="<?= site_url('freelance/assignments/changeCap/' . $assignment->id) ?>">
          <? $terms = $assignment->contract_terms() ?>
          <?= form_hidden('min_cap', secondsToString($assignment->timeWorked()->total + ($terms->interval / 1000))->hours) ?>
          <?= form_radio('workload_setting', 'u', true, 'id="workload_unlimited" class="not-required" ' . ($terms->workload == 0 || empty($terms->workload) ? 'checked' : '')) ?>
          <?= form_label('Unlimited', 'workload_unlimited', array('class'=>'radio not-required')) ?>
          <br />
          <?= form_radio('workload_setting', 'l', false, 'id="workload_limited" class="not-required" ' .  ($terms->workload > 0 ? 'checked' : '') ) ?>
          <?= form_label('Limited', 'workload_limited', array('class'=>'radio not-required')) ?>
          <input type="text" name="workload" value="<?= $terms->workload > 0 ? $terms->workload : '' ?>" maxlength="3" class="workload_hours" id="workload_hours" /><?= form_label('hours/week', 'workload_hours', array('class'=>'radio not-required')) ?>
          <br />
          <input type="submit" value="change" class="action tiny">
        </form>
      <? endif ?>
    </div>
  <? endif ?>
</div>

<? if ($assignment->isEnded()): ?>
<div id="feedback-box" class="span-17 prepend-top append-bottom prepend-1">
  <? if ($assignment->rating()->ratedBy($assignment->client()) && $assignment->rating()->ratedBy($assignment->provider())): ?>
    <div class="header-xlg span-11">Feedback for Employer</div>
    <hr />
    <div class="span-7 last append-bottom">
      <div class="header-lg">Ratings:</div>
      <? foreach( $client_ratings as $cur ): ?>
        <div class="span-3 last"><?= _htmltransform($cur->name) ?></div>
        <div class="span-3 last"><?= starRating($cur->value) ?></div>
      <? endforeach ?>
    </div>
    <div class="span-10 last append-bottom">
      <div class="header-lg">Comments:</div>
      <?= nl2br($client_comments) ?>
    </div>
  <? endif ?>

  <?
    if
    (
      (
        $assignment->rating()->ratedBy($assignment->client()) &&
        $assignment->rating()->ratedBy($assignment->provider())
      ) ||
      $this->auth_user->owns($assignment)
    ):
  ?>
    <div class="header-xlg span-11">Feedback for Designer</div>
    <hr />
    <div class="span-7 last append-bottom">
      <div class="header-lg">Ratings:</div>
      <? foreach ($provider_ratings as $cur): ?>
        <div class="span-3 last"><?= _htmltransform($cur->name) ?></div>
        <div class="span-3 last"><?= starRating($cur->value) ?></div>
      <? endforeach ?>
    </div>
    <div class="span-10 last append-bottom">
      <div class="header-lg">Comments:</div>
      <?= nl2br($provider_comments) ?>
    </div>
  <? endif ?>
</div>
<? endif ?>
