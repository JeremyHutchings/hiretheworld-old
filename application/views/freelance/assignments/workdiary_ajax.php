<? if( $page == 1 ) : ?>
  <div class="day-indicator">
    <?= date('F j, Y', strtotime($selected_date)) ?>
  </div>
<? endif ?>
<? if( count($work_diary) > 0 ) : ?>
  <? $interval = $assignment->application()->terms()->interval; ?>
  <? $update_queue = array(); 
     $last_message = '';
     $show_update = true;
  ?>
  <? foreach($work_diary as $update) :  ?>
   <? /*
   <? if( $update->comment == $last_message && $update->comment != NULL ) : ?>
      <? $update_queue[] = $update; ?>
      <? $show_update = false; ?>
    <? elseif ( $update->comment != $last_message && count($update_queue) > 0 ) : ?>
      <? foreach( $update_queue as $hide_update ) : ?>
        <? $updateObject->load($hide_update); ?>
        <div class="hidden">
          <?= $this->load->view('assignments/update') ?>
        </div>
      <? endforeach ?>
      <? $update_queue = array() ?>
      <? $show_update = true; ?>
    <? else :?>
      <? $show_update = true; ?>
    <? endif ?>
    */?>
    <? if( $show_update ) : ?>
      <? $updateObject->load($update); ?>
      <? if ( $updateObject->isType('start') ) : ?>
        <div class="update start">
          Start time - <?= date('H:i', strtotime($updateObject->timestamp)) ?>
        </div>
      <? elseif ( $updateObject->isType('stop') ) : ?>

        <div class="update stop">
          <div class="timstamp span-5">
            End time - <?= date('H:i', strtotime($updateObject->timestamp)) ?>
          </div>
          <div class="total">
            Total: -- mins
          </div>
        </div>
      <? else : ?>
        <? $last_message = $updateObject->comment; ?>
        <?= $this->load->view('assignments/update') ?>
      <? endif ?>
    <? endif ?>
  <? endforeach ?>
<? endif ?>