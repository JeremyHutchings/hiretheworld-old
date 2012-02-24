<div id="work-diary">
  <?= form_hidden('scale', $scale) ?>
  <?= form_hidden('start_date', $start_date) ?>
  <?= form_hidden('assignment_id', $assignment->id) ?>
  <div class="fixed span-19">
    <div id="tab-header" class="span-18 prepend-top prepend-1 append-1">
      <div class="header-xlg span-12">Project Status:</div>
      <div class="span-18">
        <div class="delivery-date span-9 last">
          Estimated Delivery Date: <?= $assignment->application()->delivery() ?>
        </div>
        <div class="span-9">
          <span class="progress-title">
            Percentage Complete: 25%
          </span>
          <div class="progress-bar span-4 last">
            <div class="progress" style="width: 25%">
            </div>
          </div>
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
          <?= form_input( array('class'=>'action dark-grey date-picker small', 'name'=>'start_date', 'value'=>$start_date) ) ?>
          <!--<a class="action dark-grey date-picker small" href="#"><?= $start_date ?></a>-->
        </div>
        <div id="time-scale">
          <ul id="tabs" class="buttons dark-grey small">
            <li class="first  <?= ($scale == 'day') ? 'current' : '' ?>">
              <a class="day-btn" href="#">Day</a>
            </li>
            <li>
              <a class="week-btn" href="#">Week</a>
            </li>
            <li class="last">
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
          <? if( $scale = 'day' ) : ?>
            <? $date = strtotime($start_date); ?>
            <? for($i=1;$i<=24;$i++) : ?>
              <? $indicator_class = ($i%3==0) ? (($i%6==0) ? 'major' :'significant') : 'minor' ; ?>
                <div id="hour-<?= $i ?>" class="day-scale">
                  <div class="indicator <?= $indicator_class ?> <?= ( $i%7 == 0 ) ? 'filled' : '' ?>">
                  </div>
                <? if( $indicator_class == 'major' ) : ?>
                  <div class="time-stamp">
                    <? if($i != 24) : ?>
                      <?= date('H:i',strtotime('+'.$i.' hours', $date)) ?>
                    <? endif ?>
                  </div>
                <? endif ?>
                </div>
            <? endfor ?>
          <? endif ?>
          </div>
          <a class="next-btn buttons" href="#"><img src="/application/images/arrow-white-right.png" /></a>
        </div>
      </div>
    </div>
  </div>
  <div id="evidences">
    <!-- AJAX FROM WORKDIAR_AJAX -->
  </div>
</div>