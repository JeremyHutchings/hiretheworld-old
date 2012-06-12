<? if( $page == 1 ) : ?>
  <div class="day-indicator">
    <h2><?= date('F j, Y', strtotime($selected_date)) ?></h2>
  </div>
<? endif ?>
<? if( count($work_diary) > 0 ) : ?>
  <? $end_time_number = 0 ?>
  <? foreach($work_diary as $update) :  ?>
    <? if( is_array($update)) : ?>
      <div class="collapsed">
        <?= $this->load->view('assignments/update-batch', array('updates' => $update)) ?>
      </div>
    <? else : ?>
      <? $updateObject->load($update); ?>
      <? if ( $updateObject->isType('start') ) : ?>
        <div class="update start">
          Start time - <?= date('g:ia', strtotime($updateObject->timestamp)) ?>
        </div>
      <? elseif ( $updateObject->isType('stop') ) : ?>
        <div class="update stop">
          <div class="timstamp span-5">
            End time - <?= date('g:ia', strtotime($updateObject->timestamp)) ?>
          </div>
          <div class="total">
            <img src="/application/images/icon/timeline-clock-total.png" class="endtime-clock-icon" />Total:
            <? $total_time = $end_time_totals[$end_time_number]; ?>
            <?= secondsToString($total_time->total)->string ?><? if( $total_time->overtime > 30) : ?>, <span class="overtime"><?= secondsToString($total_time->overtime)->string ?> overtime</span><? endif ?>
          </div>
        </div>
        <? $end_time_number++; ?>
      <? elseif ( !$updateObject->isType('time') ): ?>
        <? if( isset($updateObject->type) && $updateObject->type !=  WorkDiary::$_TYPES['system'] ) : ?>
          <? $last_message = $updateObject->comment; ?>
          <?= $this->load->view('assignments/update', array('collapsed' => false)) ?>
        <? else : ?>
          <div class="update system">
            <div class="update-message span-10">
              <?= WorkDiary::systemLogMessage($update) ?>
            </div>
            <div class="update-info">
              <div class="update-date ">
                <?= date('g:ia', strtotime($updateObject->timestamp)) ?>, <span class="update-type">System</span>
              </div>
            </div>
          </div>
        <? endif ?>
      <? endif ?>
    <? endif ?>
  <? endforeach ?>
<? endif ?>
