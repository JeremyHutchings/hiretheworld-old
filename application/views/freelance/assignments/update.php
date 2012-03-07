<? $type_class = strtolower($updateObject->typeName()); ?>
<? if( isset($updateObject->type) && $updateObject->type !=  WorkDiary::$_TYPES['system'] ) : ?>
<? if( $updateObject->is('delayed') )
    $background = 'back-grey';
  else if ( $updateObject->is('pending') )
    $background = 'back-yellow';
  else if ( $updateObject->is('overtime') || $updateObject->is('rejected') )
    $background = 'back-red';
  else
    $background = '';
?>
<? $red_text = ( $updateObject->is('overtime') || $updateObject->is('pending') || $updateObject->is('delayed') ) ? 'urgent' : '' ?>
  <div class="update <?= $background ?>">
    <div class="lock">
      <? if( $updateObject->is('locked') ) : ?>
        <img src="/application/images/icon/profile-icons-grey-lock.png" />
      <? elseif( $updateObject->is('delayed') && !$this->auth_user->owns($assignment) ) : ?>
        <form action="<?= site_url('freelance/assignments/workdiary/' . $assignment->id) ?>" id="action-form" method="post">
          <?= form_hidden('diary_id', $updateObject->id) ?>
        </form>
        <a href="#" class="delete-btn"><img src="/application/images/icon/toolbars-icons-close.png" alt="delete" /></a>
        <a href="#" class="edit-btn"><img src="/application/images/icon/toolbars-icons-edit.png" alt="edit" /></a>
      <? endif ?>
    </div>
    <? // @TODO CHANGE THIS //if( $updateObject->file()->exists() ) : ?>
    <? if( true ) : ?>
      <div class="update-screenshot">
        <? if( !$updateObject->is('delayed') &&  $updateObject->file()->exists() ) : ?>
          <a href="<?= $updateObject->file()->link() ?>" alt="screenshot"><img src="<?= $updateObject->file()->thumb() ?>" class="screenshot" /></a>
        <? endif ?>
        <div class="update-number">#<?= $updateObject->id ?></div>
      </div>
    <? endif ?>
    <div class="update-comment span-11">
      <? if( !$updateObject->is('delayed') ) : ?>
        <? if( isset($updateObject->comment) ) : ?>
          <div class="comment-text span-10">
            <?= $updateObject->comment ?>
          </div>
          <? if( $updateObject->is('delayed') && $assignment->provider_id == $this->auth_user->id ) : ?>
            <form id="edit-form" action="<?= site_url('freelance/assignments/edit/' . $assignment->id) ?>" method="post">
              <textarea id="edit-comment" name="comment" class="hidden"><?= $updateObject->comment ?></textarea>
              <a href="#" class="edit-submit action small">Submit</a>
            </form>
          <? endif ?>
        <? endif ?>
        <? if( isset($updateObject->percent_complete) ) : ?>
          <div class="span-9">
              <span class="bold left">Percentage Complete:</span><span class="left">&nbsp;<?= $updateObject->percent_complete ?>%</span>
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
    <div class="update-info">
      <? if( $updateObject->isType('auto') ) : ?>
        <div class="update-interval">
          <?=$interval?> mins
        </div>
      <? endif ?>
      <div class="update-date">
          <?= date('g:ia', strtotime($updateObject->timestamp)) ?>, <?= $updateObject->typeName() ?>
          <br />
          <? if( $updateObject->is('delayed') ) : ?>
            <em>Delayed</em>
          <? endif ?>
      </div>
    </div>
  </div> 
<? /* SYSTEM */ ?>
<? else : ?>
  <div class="update system">
    <div class="update-message span-10">
      <?= WorkDiary::systemLogMessage($update) ?>
    </div>
    <div class="update-info">
      <div class="update-date "><?= date('M-d H:i', strtotime($updateObject->modified))?></div>
      <div class="update-type">System</div>
    </div>
  </div>
<? endif ?>