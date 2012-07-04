<div id="work-diary">
  <?= form_hidden('scale', $scale) ?>
  <?= form_hidden('start_date', $start_date) ?>
  <div class="fixed span-19">
    <div id="tab-header" class="span-18 prepend-top prepend-1 append-1">
      <div class="header-xlg span-13">Project Status:</div>
      <? if( $this->auth_user->owns($job) ) : ?>
        <form id="workload-form" method="post" action="<?= site_url('freelance/assignments/changeCap/' . $assignment->id) ?>">
          <? $terms = $assignment->contract_terms() ?>
          <?= form_hidden('min_cap', secondsToString($assignment->timeWorked()->billable + ($terms->interval / 1000))->hours) ?>
          <div class="span-4 right"><a href="#" class="cap-btn">Change maximum hours limit</a> <?= zenhelp(false, 'The new hourly limit will not be applied to the previous working weeks. Go to the <a href="' . site_url('freelance/assignments/payments/' . $assignment->id) . '" alt="Payments">payments</a> tab to approve previous overtime invoices.') ?></div>
          <div class="span-17 hourly-cap hidden">
            <?= form_radio('workload_setting', 'u', true, 'id="workload_unlimited" class="not-required" ' . ($terms->workload == 0 || empty($terms->workload) ? 'checked' : '')) ?>
            <?= form_label('Unlimited', 'workload_unlimited', array('class'=>'radio not-required')) ?>
            <br />
            <?= form_radio('workload_setting', 'l', false, 'id="workload_limited" class="not-required" ' .  ($terms->workload > 0 ? 'checked' : '') ) ?>
            <?= form_label('Limited', 'workload_limited', array('class'=>'radio not-required')) ?>
            <input type="text" name="workload" value="<?= $terms->workload > 0 ? $terms->workload : '' ?>" class="workload_hours" id="workload_hours" /><?= form_label('hours/week', 'workload_hours', array('class'=>'radio not-required')) ?>
            <br />
            <input type="submit" value="change" class="action tiny">
          </div>
        </form>
      <? endif ?>
      <div class="span-18">
        <div class="delivery-date span-9 last">
          <strong>Estimated Delivery Date:</strong> <?= $assignment->application()->delivery() ?>
        </div>
        <div class="span-9">
          <span class="progress-title">
            <? $percent = ( $assignment->percent_complete > 0 ) ? $assignment->percent_complete : 0 ?>
            <strong>Percentage Complete:</strong> <span class="percent-number"><?= $percent ?>%</span>
          </span>
          <div class="progress-bar span-3 last">
            <div class="progress" style="width: <?= $percent ?>%"></div>
          </div>
        </div>
        <div class="span-15 time-logged">
          <? $total_billable = $assignment->amountBillable()->billable ?>
          <? $total_time = secondsToString($assignment->timeBillable()->billable) ?>
          <strong>Total Amount Billable for this pay period:</strong> <?= money(round($total_billable, 2)) ?> (<?=  $total_time->string ?>)
        </div>

        <div class="span-15 ">
          <? $total_time_paid = secondsToString($total_time_logged, true) ?>
          <? $total_amount_paid = $ledger->total->raw; ?>
          <? $total_refunds = Invoice::getRefundAmounts($assignment->project_get_project_id())->raw ?>
          <strong>Total billed to date:</strong> <?= money($total_amount_paid - $total_refunds) ?>
        </div>
      </div>
      <hr />
    </div>
    <div id="timeline" class="span-18">
      <div id="time-picker">
        <div id="day-picker" class="span-10">
          <ul id="tabs" class="buttons dark-grey small">
            <li class="first">
              <a class="prev-day" href="#"><img src="/application/images/arrow-white-left.PNG" /></a>
            </li>
            <li class="last">
              <a class="next-day" href="#"><img src="/application/images/arrow-white-right.png" /></a>
            </li>
          </ul>
          <?= form_input( array('class'=>'action dark-grey date-picker small', 'name'=>'start_date', 'value'=>$start_date, 'readonly'=>'readonly' ) ) ?>
          <a class="action small today-btn multi-click" href="#">Latest</a>
        </div>
        <div id="time-scale">
          <ul id="tabs" class="buttons dark-grey small">
            <li class="first  <?= ($scale == 'day') ? 'current' : '' ?>">
              <a class="day-btn" href="#">Day</a>
            </li>
            <li class="<?= ($scale == 'week') ? 'current' : '' ?>">
              <a class="week-btn" href="#">Week</a>
            </li>
            <li class="last <?= ($scale == 'month') ? 'current' : '' ?>">
              <a class="month-btn" href="#">Month</a>
            </li>
          </ul>
          <select id="filter">
            <option selected="selected">All</option>
            <option>Auto</option>
            <option>Manual</option>
          </select>
        </div>
        <div id="graph" class="span-18">
          <a class="prev-btn buttons" href="#"><img src="/application/images/arrow-white-left.PNG" /></a>
          <div id="time" class="span-17">
            <!-- GRAPH LOADED BY AJAX FROM WORKDIARY_AJAX.php -->
          </div>
          <a class="next-btn buttons" href="#"><img src="/application/images/arrow-white-right.png" /></a>
        </div>
      </div>
    </div>
  </div>
  <div id="updates-wrapper">
    <div id="update-loading" class="hidden">
      <img src="<?= site_url('application/images/ajax.gif') ?>" alt="loading..." />
    </div>
    <!-- AJAX FROM WORKDIARY_AJAX.php -->
    <div id="updates" class="HTW-scroll"></div>
  </div>
</div>
