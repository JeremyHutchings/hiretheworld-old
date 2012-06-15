<? $date = strtotime(convertUTCtoLocalString($start_date)); ?>
<? if( $scale == 'day' ) : ?>
  <? for($i=1;$i<=24;$i++) : ?>
    <? $indicator_class = ($i%3==0) ? (($i%6==0) ? 'major' :'significant') : 'minor' ; ?>
    <? $filled_class = (isset($working_times[$i]) and $working_times[$i] > 0) ? 'filled' : ''; ?>
      <div id="hour-<?= $i ?>" class="day-scale">
        <? if ( isset($working_times[$i]) ) : ?>
          <? $working_times[$i] = $working_times[$i] > 1 ? 1 : $working_times[$i] ?>
          <div class="work" style="height: <?= $working_times[$i] * 100 ?>%;"></div>
        <? endif ?>
        <div class="indicator <?= $indicator_class ?> <?= $filled_class ?>">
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
  <?$day_count = -1; ?>
  <? for($i=0;$i<28;$i++) : ?>
    <? $indicator_class = ($i%2==0) ? (($i%4==0) ? 'major' :'significant') : 'minor' ; ?>
    <? $filled_class = (isset($working_times[$i]) and $working_times[$i] > 0) ? 'filled' : ''; ?>
    <? $isToday = (date('M d',strtotime($selected_date)) == date('M d',strtotime('+'.$day_count.' days', $date))) ?>
    <a href="<?= site_url('freelance/assignments/timeline/' . $assignment->id . '/' . date('M d,Y', strtotime('+'.$day_count.' days', $date)) . '/' . $scale) ?>" title= "View updates for <?=  date('M d,Y', strtotime('+'.$day_count.' days', $date)) ?>">
      <div class="week-scale day-<?= $day_count ?>">
        <? if ( isset($working_times[$i]) ) : ?>
          <? $working_times[$i] = $working_times[$i] > 1 ? 1 : $working_times[$i] ?>
          <div class="work <?= $isToday ? 'today' : '' ?>" style="height: <?= $working_times[$i] * 100 ?>%;"></div>
        <? endif ?>
        <div class="indicator <?= $indicator_class ?> <?= $filled_class ?>"></div>
        <? if( $indicator_class == 'major'  && $i != 28 ) : ?>
          <div class="time-stamp">
            <?= date('M d',strtotime('+' . ($day_count + 1) .' days', $date)) ?>
          </div>
        <? endif ?>
      </div>
    </a>
    <? if( $indicator_class == 'major') : ?>
      <? $day_count++; ?>
    <? endif ?>
  <? endfor ?>
<? elseif ( $scale == 'month' ) : ?>
  <?
    $month = Date('m', $date);
    $year = Date('Y', $date);
    $days = cal_days_in_month(1, $month, $year);
    $day_count = 2;
    $day = 0;
  ?>
  <? for($i=1;$i<($days * 2);$i++) : ?>
    <? $indicator_class = ($i % 2 == 0) ? (($i % 4 == 0) ? 'major' :'significant') : 'minor' ; ?>
    <? $filled_class = (isset($working_times[$i]) and $working_times[$i] > 0) ? 'filled' : ''; ?>
    <? $isToday = (date('M d',strtotime($selected_date)) == date('M d',strtotime('+' . $day . ' days', $date))) ?>

    <a href="<?= site_url('freelance/assignments/timeline/' . $assignment->id . '/' . date('M d,Y', strtotime('+'.$day.' days', $date)) . '/' . $scale) ?>" title= "View updates for <?= date('M d,Y', strtotime('+'.$day.' days', $date)) ?>">
      <div id="day-<?= $day ?>" class="month-<?= $days ?>-scale">
        <? if ($indicator_class != 'minor') : ?>
          <? $day++; ?>
        <? endif ?>
        <? if ( isset($working_times[$i]) ) : ?>
          <? $percent = ($working_times[$i] > 1) ? 1 : $working_times[$i]; ?>
          <div class="work  <?= $isToday ? 'today' : '' ?>" style="height: <?= $percent * 100 ?>%;"></div>
        <? endif ?>
        <div class="indicator <?= $indicator_class ?> <?= $filled_class ?>">
        </div>
        <? if( $indicator_class == 'major'  && $i != ($days * 2) ) : ?>
          <div class="time-stamp">
            <?= date('jS',strtotime('+' . $day_count . ' days', $date)) ?>
          </div>
          <? $day_count += 2; ?>
        <? endif ?>
      </div>
    </a>
  <? endfor ?>
<? endif ?>