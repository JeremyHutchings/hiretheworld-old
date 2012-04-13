<div id="work-diary">
  <?= form_hidden('scale', $scale) ?>
  <?= form_hidden('start_date', $start_date) ?>
  <?= form_hidden('assignment_id', $assignment->id) ?>
  <div class="fixed span-19">
    <div id="tab-header" class="span-18 prepend-top prepend-1 append-1">
      <div class="header-xlg span-12">Project Status:</div>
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
          <? $total_hours = (int)($total_time_logged / 3600) ?>
          <? $total_minutes = ((($total_time_logged / 3600) - $total_hours) * 60)?>
          <strong>Total Time Logged:</strong> 
          <? if( $total_hours > 0 ) : ?>
            <?= $total_hours ?> hours and 
          <? endif ?>
          <?= round($total_minutes,0)?> mins
        </div>
        <div class="span-9">
          <? $total_billable = $assignment->timeBillable() ?>
          <? $hours = (int)($total_billable / 3600) ?>
          <? $minutes = ((($total_billable / 3600) - $hours) * 60)?>
          <strong>Total Time Billable:</strong> 
          <? if( $hours > 0 ) : ?>
            <?= $hours ?> hours and 
          <? endif ?>
          <?= round($minutes,0)?> mins
        </div>

        <div class="span-9">
          <? $total_billable = $assignment->amountBillable() ?>
          <strong>Total Amount Billable:</strong> <?= money(round($total_billable, 2)) ?>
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
            <option>System</option>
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
  <div id="updates" class="HTW-scroll">
    <!-- AJAX FROM WORKDIARY_AJAX.php -->
  </div>
  <div id="update-loading">
    <img src="<?= site_url('application/images/ajax.gif') ?>" alt="loading..." />
  </div>
</div>