<? if( count($work_diary) > 0 ) : ?>
  <? foreach($work_diary as $update) : $updateObject->load($update); ?>
    <? $type_class = strtolower($updateObject->typeName()); ?>
    <? if( $updateObject->is('delayed') && $this->auth_user->owns($assignment) ) : ?>
      <div class="update delayed">
        <div class="update-comment">
          Delayed update...
        </div>
        <div class="update-info">
          <div class="update-date">
            <? if( $updateObject->start_timestamp != null && $updateObject->end_timestamp != null ) : ?>
              <?= date('H:i', strtotime($updateObject->start_timestamp)) ?> - <?= date('H:i', strtotime($updateObject->end_timestamp)) ?>
            <? else : ?>
              <?= date('M-d H:i', strtotime($updateObject->timestamp)) ?>
            <? endif ?>
          </div>
        </div>
      </div>
    <? else : ?>
      <? if( isset($update->type) && $updateObject->type !=  WorkDiary::$_TYPES['system'] ) : ?>
      <? if( $updateObject->is('delayed') && !$this->auth_user->owns($assignment) )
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
          <div class="update-screenshot">
            <? if( $updateObject->file()->exists() ) : ?>
              <a href="<?= $updateObject->file()->link() ?>" alt="screenshot"><img src="<?= $updateObject->file()->thumb() ?>" class="screenshot" /></a>
            <? endif ?>
          </div>
        
          <div class="update-comment span-11">
            <? if( isset($updateObject->comment) ) : ?>
              <div class="comment-text span-10">
                <?= $update->comment ?>
              </div>
              <? if( $updateObject->is('delayed') && $assignment->provider_id == $this->auth_user->id ) : ?>
                <form id="edit-form" action="<?= site_url('freelance/assignments/edit/' . $assignment->id) ?>" method="post">
                  <textarea id="edit-comment" name="comment" class="hidden"><?= $update->comment ?></textarea>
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
          </div>
          <div class="update-info">
            <div class="update-date <?= $type_class ?> <?= $red_text ?>">
              <? if( $updateObject->start_timestamp != null && $updateObject->end_timestamp != null ) : ?>
                <?= date('H:i', strtotime($updateObject->start_timestamp)) ?> - <?= date('H:i', strtotime($updateObject->end_timestamp)) ?>
              <? else : ?>
                <?= date('M-d H:i', strtotime($updateObject->timestamp)) ?>
              <? endif ?>
            </div>
            <div class="update-type"><?= $updateObject->typeName() ?></div>
          <div class="update-action">
              <form action="<?= site_url('freelance/assignments/workdiary/' . $assignment->id) ?>" id="admin-form" method="post">
                <?= form_hidden('diary_id', $updateObject->id) ?>
              </form>
              <? if( $updateObject->is('pending') && $this->auth_user->owns($job) ) : ?>
                <a class="icon-approve approve-btn" href="#">
                  <img src="/application/images/icon/check.png" />
                </a>
                <a class="icon-reject reject-btn" href="#">
                  <img src="/application/images/icon/x.png" />
                </a>
              <? elseif ( $updateObject->is('pending') && !$this->auth_user->owns($job) ) : ?>
                <span class="<?= $red_text ?>">Awaiting approval</span>
              <? elseif ( $updateObject->is('approved') ) : ?>
                <img src="/application/images/icon/check-success.png" class="approved" />
              <? elseif ( $updateObject->is('rejected') ) : ?>
                <img src="/application/images/icon/x-success.png" class="rejected" />
              <? elseif ( $updateObject->is('delayed')  && !$this->auth_user->owns($job) ) : ?>
                <span class="<?= $red_text ?>">Delay -</span> <a href="#" class="send-btn">Send Now</a>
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
            <div class="update-date "><?= date('M-d H:i', strtotime($update->modified))?></div>
            <div class="update-type">System</div>
          </div>
        </div>
      <? endif ?>
    <? endif ?>
  <? endforeach ?>
<? endif ?>