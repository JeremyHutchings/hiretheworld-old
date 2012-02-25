<? if( $scale == 'day' ) : ?>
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
<? elseif ( $scale == 'week' ) : ?>
  <? $date = strtotime($start_date); 
     $day_count = 0;
  ?>
  <? for($i=1;$i<=28;$i++) : ?>
    <? $indicator_class = ($i%2==0) ? (($i%4==0) ? 'major' :'significant') : 'minor' ; ?>
      <div class="week-scale">
        <div class="indicator <?= $indicator_class ?> <?= ( $i%7 == 0 ) ? 'filled' : '' ?>">
        </div>
      <? if( $indicator_class == 'major'  && $i != 28 ) : ?>
        <? $isToday = (date('M d', strtotime($selected_date)) == date('M d',strtotime('+'.$day_count.' days', $date))) ?>
        <div class="time-stamp <?= $isToday ? 'today' : '' ?>">
          <?= date('M d',strtotime('+'.$day_count.' days', $date)) ?>
        </div>
        <? $day_count++; ?>
      <? endif ?>
      </div>
  <? endfor ?>
<? elseif ( $scale == 'month' ) : ?>
  <? 
    $date = strtotime($start_date); 
    $month = Date('m', $date);
    $year = Date('Y', $date);
    $days = cal_days_in_month(1, $month, $year);
    $day_count = 1;
  ?>
  <? for($i=1;$i<=($days * 2);$i++) : ?>
    <? $indicator_class = ($i%2==0) ? (($i%4==0) ? 'major' :'significant') : 'minor' ; ?>
      <div id="day-<?= $i ?>" class="month-<?= $days ?>-scale">
        <div class="indicator <?= $indicator_class ?> <?= ( $i%7 == 0 ) ? 'filled' : '' ?>">
        </div>
      <? if( $indicator_class == 'major'  && $i != ($days * 2) ) : ?>
        <? $isToday = (date('M d', strtotime($selected_date)) == date('M d',strtotime('+'.$day_count.' days', $date))) ?>
        <div class="time-stamp <?= $isToday ? 'today' : '' ?>">
          <?= date('jS',strtotime('+' . $day_count . ' days', $date)) ?>
        </div>
        <? $day_count += 2; ?>
      <? endif ?>
      </div>
  <? endfor ?>
<? endif ?>