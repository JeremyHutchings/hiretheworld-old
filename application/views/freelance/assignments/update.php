<? $type_class = strtolower($updateObject->typeName()); ?>
<?
  $background = '';
  if( $updateObject->is('delayed') )
    $background = 'back-grey';
  if ( $updateObject->is('pending') )
    $background = 'back-yellow';
  if ( $updateObject->is('rejected') )
    $background = 'back-red';
?>
<? $collapsed_class = (isset($collapsed) && $collapsed === true) ? 'no-border' : '';
   $narrow_class = (!$updateObject->file()->exists() && !$updateObject->is('delayed')) ? 'narrow' : '';
?>
<? $red_text = ( $updateObject->is('overtime') || $updateObject->is('pending') || $updateObject->is('delayed') ) ? 'urgent' : '' ?>
<div class="update <?= $background ?> <?=$collapsed_class?> <?=$narrow_class?> ">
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
      <a href="<?= $updateObject->file()->link() ?>" rel="timeline" title="<?= $updateObject->typeName() . ' - ' . gmdate('M d,Y H:i', strtotime($updateObject->timestamp)) ?>" alt="screenshot">
      <? if( !$updateObject->is('delayed') || ($updateObject->is('delayed') && !$this->auth_user->owns($assignment) )  ) : ?>
        <img src="<?= $updateObject->file()->thumb() ?>" class="screenshot" />
      <? endif ?>
      <div class="update-number-back hidden"></div>
      <div class="update-number <?= $updateObject->is('delayed') ? '' : 'hidden' ?>">#<?= $updateObject->id ?></div>
      </a>
    </div>
  <? endif ?>
  <div class="update-comment span-9">
    <? if( !$updateObject->is('delayed') || ($updateObject->is('delayed') && !$this->auth_user->owns($assignment) ) ) : ?>
      <? if( isset($updateObject->comment) ) : ?>
        <div class="comment-text span-9">
          <?= $updateObject->_html->comment ?>
        </div>
        <? if( !$updateObject->is('locked') && $assignment->provider_id == $this->auth_user->id ) : ?>
          <form id="edit-form" class="hidden" action="<?= site_url('freelance/assignments/editUpdate/' . $assignment->id) ?>" method="post">
            <textarea id="edit-comment" class="span-9" name="comment"><?= $updateObject->comment ?></textarea>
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
      <div class="update-interval">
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
      </div>
    <? endif ?>
    <div class="update-date">
        <? $has_overtime = isset($ot_times[$updateObject->id]) && $ot_times[$updateObject->id]->overtime > 30 ?>
        <span class="<?= $updateObject->is('overtime') && $has_overtime ? 'overtime' : '' ?>"><?= date('g:ia', strtotime($updateObject->timestamp)) ?>,&nbsp;<span class="update-type"><?= $updateObject->typeName() ?></span></span>
        <? if( $updateObject->is('delayed') ) : ?>
          <span class="delayed-text">
            <br />
            <em>Delayed</em>
            <? if( !$this->auth_user->owns($assignment) ) : ?>
              - <a class="send-btn" href="#">Send now</a>
              <form action="<?= site_url('freelance/assignments/sendUpdate/' . $assignment->id) ?>" class="action-form" method="post">
                <input type="hidden" name="update_id" value="<?= $updateObject->id ?>" />
              </form>
            <? endif  ?>
          </span>
        <? endif ?>
    </div>
  </div>
</div>