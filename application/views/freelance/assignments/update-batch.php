<? $number = 0 ?>
<? $thumbs = array(); ?>
<? $total_mins = 0; ?>
<? $update_ids = array(); ?>
<? $has_overtime = false; ?>
<? foreach( $updates as $update ) :
    $updateObject->load($update);

    $update_ids[] = $updateObject->id;

    if( $updateObject->file()->exists() )
    {
      $thumbs[] = $updateObject->file()->thumb();
    }

    if( isset($ot_times[$update->id]) && $ot_times[$update->id]->overtime > 30 )
      $has_overtime = true;

    $total_mins += (strtotime($updateObject->end_timestamp) - strtotime($updateObject->start_timestamp));
  endforeach;
?>

<? foreach( $updates as $update ) : ?>
  <? $updateObject->load($update) ?>
  <? if( $number == 0 ) : ?>
    <? $type_class = strtolower($updateObject->typeName()); ?>
    <?
      $background = '';
      if ( $updateObject->is('rejected') )
        $background = 'back-red';
      if( $updateObject->is('delayed') )
        $background = 'back-grey';
      if ( $updateObject->is('pending') )
        $background = 'back-yellow';
    ?>
    <? $narrow_class = (!$updateObject->file()->exists() ||  ($updateObject->is('delayed') && $this->auth_user->owns($assignment))) ? 'narrow' : ''; ?>
    <? $red_text = ( $updateObject->is('overtime') || $updateObject->is('pending') || $updateObject->is('delayed') ) ? 'urgent' : '' ?>
    <div class="update <?= $background ?> <?= $narrow_class ?> parent">
      <div class="lock">
        <? if( $updateObject->is('locked') ) : ?>
          <img src="/application/images/icon/profile-icons-grey-lock.png" />
        <? elseif( !$this->auth_user->owns($assignment) ) : ?>
          <form action="<?= site_url('freelance/assignments/timeline/' . $assignment->id) ?>" class="action-form" method="post">
            <?= form_hidden('update_id', $updateObject->id) ?>
          </form>
          <a href="#" class="delete-btn"><img src="/application/images/icon/toolbars-icons-close.png" alt="delete" /></a>
          <a href="#" class="edit-btn"><img src="/application/images/icon/toolbars-icons-edit.png" alt="edit" /></a>
        <? endif ?>
      </div>
      <? if( $updateObject->file()->exists() && ( !$updateObject->is('delayed') || ($updateObject->is('delayed') && !$this->auth_user->owns($assignment)) )) : ?>
        <div class="update-screenshot">
          <? if( !$updateObject->is('delayed') || ($updateObject->is('delayed') && !$this->auth_user->owns($assignment) )  ) : ?>
            <a href="<?= $updateObject->file()->link() ?>" class="batch-screenshot" title="<?= $updateObject->typeName() . ' - ' . gmdate('M d,Y H:i', strtotime($updateObject->timestamp)) ?>" rel="timeline" alt="screenshot">
              <? $count = min(count($thumbs), 3); ?>
              <? for($i=0;$i<$count; $i++) : ?>
                <img src="<?= $thumbs[$i] ?>" class="screenshot-<?= $i + 1 ?>" />
              <? endfor ?>
              <div class="update-number-back hidden"></div>
              <div class="update-number hidden">#<?= $updateObject->id ?></div> 
            </a>           
          <? endif ?>
          <div class="update-count">(<?=count($updates)?> screenshots)</div>
        </div>
      <? endif ?>
      <div class="update-comment span-9">
        <? if( !$updateObject->is('delayed') || ($updateObject->is('delayed') && !$this->auth_user->owns($assignment) ) ) : ?>
          <? if( isset($updateObject->comment) ) : ?>
            <div class="comment-text span-9 last">
              <?= $updateObject->_html->comment ?>
            </div>
            <? if( !$updateObject->is('locked') && $assignment->provider_id == $this->auth_user->id ) : ?>
              <form id="edit-form" class="hidden" action="<?= site_url('freelance/assignments/editUpdate/' . $assignment->id) ?>" method="post">
                <textarea id="edit-comment" class="span-9" name="comment"><?= $updateObject->comment ?></textarea>
                <?= form_hidden('batch_update', true) ?>
                <?= form_hidden('update_ids', json_encode($update_ids)) ?>
                <?= form_hidden('update_id', $updateObject->id) ?>
                <span>Percent Completed: </span>
                <div class="percent-complete value-slider" maxval="100" value="<?= ($updateObject->percent_complete) ? $updateObject->percent_complete : 0 ?>"></div>
                <span class="percent-complete-value"><?= ($updateObject->percent_complete) ? $updateObject->percent_complete : 0 ?>%</span>
                <?= form_hidden('percent_complete', $updateObject->percent_complete) ?>

                <input type="submit" class="action right last small edit-submit-btn" value="Submit" />
              </form>
            <? endif ?>
          <? endif ?>
          <? if( isset($updateObject->percent_complete) ) : ?>
            <div class="span-9 update-percent-complete">
                <span class="bold left">Percentage Complete Updated:</span><span class="percent-number left">&nbsp;<?= $updateObject->percent_complete ?>%</span>
              <div class="progress-bar span-3 last">
                <div class="progress" style="width: <?= $updateObject->percent_complete ?>%"></div>
              </div>
            </div>
          <? endif ?>
        <? else : ?>
          <div class="comment-text span-9">
            Update
          </div>
        <? endif ?>
      </div>
      <div class="update-info span-5">
        <? if( $updateObject->isType('auto') ) : ?>
          <? $total_time = secondsToString($total_mins) ?>
          <div class="update-interval">
            <span class="update-total-time <?= $has_overtime ? 'overtime' : '' ?>">
              <? if( $has_overtime && ($total_time->mins > 0 || $total_time->hours > 0) ) : ?>
                <img src="/application/images/icon/timeline-clock-overtime.png" />
              <? elseif ($total_time->mins > 0 || $total_time->hours > 0) : ?>
                <img src="/application/images/icon/timeline-clock-segments.png" />
              <? endif ?>
              <? if( $total_time->mins > 0 || $total_time->hours > 0 ) : ?>
                <?= secondsToString($total_mins)->string ?>
              <? endif ?>
            </span>
            <span class="update-single-time hidden">
              <? if( $updateObject->is('overtime') && isset($ot_times[$updateObject->id]) ) : ?>
                <? if( $ot_times[$updateObject->id]->normal > 30 ) : ?>
                  <img src="/application/images/icon/timeline-clock-segments.png" />
                  <?= secondsToString($ot_times[$updateObject->id]->normal)->string ?>
                <? endif ?>

                <? if( $ot_times[$updateObject->id]->overtime > 30 ) : ?>
                  <span class="overtime">
                    <img src="/application/images/icon/timeline-clock-overtime.png" />
                    <?= secondsToString($ot_times[$updateObject->id]->overtime)->string ?>
                  </span>
                <? endif ?>
              <? else : ?>
                <? $total_time = $updateObject->getTimeLogged() ?>
                <? if( $total_time->mins > 0 || $total_time->hours > 0 ) : ?>
                  <img src="/application/images/icon/timeline-clock-segments.png" />
                  <?=  $total_time->string ?>
                <? endif ?>
              <? endif ?>
            </span>
          </div>
        <? endif ?>
        <div class="update-date">
            <? $update_has_overtime = isset($ot_times[$updateObject->id]) && $ot_times[$updateObject->id]->overtime > 30 ?>
            <span class="start-time"><?= convertUTCtoLocalString(date('g:ia', strtotime($updates[count($updates) - 1]->timestamp)), 'g:ia') ?>+</span><span class="update-time hidden <?= $updateObject->is('overtime') && $update_has_overtime ? 'overtime' : '' ?>"><?= date('g:ia', strtotime($updateObject->timestamp)) ?></span>,&nbsp;<span class="update-type"><?= $updateObject->typeName() ?></span>
            <? if( $updateObject->is('delayed') ) : ?>
              <br />
              <em>Delayed</em>
              <? if( !$this->auth_user->owns($assignment) ) : ?>
                - <a class="send-btn" href="#">Send now</a>
                <form action="<?= site_url('freelance/assignments/sendUpdate/' . $assignment->id) ?>" class="action-form" method="post">
                  <input type="hidden" name="update_id" value="<?= $updateObject->id ?>" />
                </form>
              <? endif  ?>
            <? endif ?>
        </div>
        <a class="open-close-btn expand">expand</a>
      </div>
    </div>
  <? else : ?>
    <div class="hidden collapse">
      <?= $this->load->view('assignments/update', array('collapsed'=>true)) ?>
    </div>
  <? endif ?>
  <? $number++ ?>
<? endforeach ?>
