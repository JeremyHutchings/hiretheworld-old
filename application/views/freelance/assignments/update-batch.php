<? $number = 0 ?>
<? $thumbs = array(); ?>
<? $total_mins = 0; ?>
<? $update_ids = array(); ?>
<? foreach( $updates as $update ) :
    $updateObject->load($update);

    $update_ids[] = $updateObject->id;

    if( $updateObject->file()->exists() )
    {
      $thumbs[] = $updateObject->file()->thumb();
    }

    $total_mins += (strtotime($updateObject->end_timestamp) - strtotime($updateObject->start_timestamp));
  endforeach;
?>

<? foreach( $updates as $update ) : ?>
  <? $updateObject->load($update) ?>
  <? if( $number == 0 ) : ?>
    <? $type_class = strtolower($updateObject->typeName()); ?>
    <? if( $updateObject->is('delayed') )
        $background = 'back-grey';
      else if ( $updateObject->is('pending') )
        $background = 'back-yellow';
      else if ( $updateObject->is('overtime') || $updateObject->is('rejected') )
        $background = 'back-red';
      else
        $background = '';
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
            <a href="<?= $updateObject->file()->link() ?>" target="_blank" alt="screenshot">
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
      <div class="update-comment span-10">
        <? if( !$updateObject->is('delayed') || ($updateObject->is('delayed') && !$this->auth_user->owns($assignment) ) ) : ?>
          <? if( isset($updateObject->comment) ) : ?>
            <div class="comment-text span-10 last">
              <?= $updateObject->_html->comment ?>
            </div>
            <? if( !$updateObject->is('locked') && $assignment->provider_id == $this->auth_user->id ) : ?>
              <form id="edit-form" class="hidden" action="<?= site_url('freelance/assignments/editUpdate/' . $assignment->id) ?>" method="post">
                <textarea id="edit-comment" name="comment"><?= $updateObject->comment ?></textarea>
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
          <div class="comment-text span-10">
            Update
          </div>
        <? endif ?>
      </div>
      <div class="update-info span-4">
        <? if( $updateObject->isType('auto') ) : ?>
          <div class="update-interval">
            <? $hours = (int)($total_mins / 3600); ?>
            <? $mins = round(((($total_mins / 3600) - $hours) * 60), 0); ?>
            <span class="update-total-time">
              <? if( $hours > 0 ) : ?>
                <?= $hours ?> <?= ($hours == 1) ? 'hour' : 'hour' ?>
              <? endif ?>

              <?= ( $hours > 0 && $mins > 1 ) ? ' and ' : '' ?>

              <? if( $mins > 1) : ?>
                <?= $mins ?> mins
              <? endif ?>
            </span>
            <span class="update-single-time hidden">
              <? $time =  $updateObject->getTimeLogged() ?>
              <? if( $time['hours'] > 0 ) : ?>
                <?= $time['hours'] ?> hours and
              <? endif ?>
              <?= $time['mins'] ?> mins
            </span>
          </div>
        <? endif ?>
        <div class="update-date">
            <span class="start-time"><?= date('g:ia', strtotime(convertUTCtoLocalString($updates[count($updates) - 1]->timestamp))) ?>+</span><span class="update-time hidden"><?= date('g:ia', strtotime($updateObject->timestamp)) ?></span>,&nbsp;<span class="update-type"><?= $updateObject->typeName() ?></span>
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
