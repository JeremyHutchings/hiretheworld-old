<? if( count($work_diary) > 0 ) : ?>
  <? foreach($work_diary as $evidence) : $evidenceObject->load($evidence); ?>
    <? $type_class = strtolower($evidenceObject->typeName()); ?>
    <? if( $evidenceObject->is('delayed') && $this->auth_user->owns($assignment) ) : ?>
      <div class="evidence delayed">
        <div class="evidence-comment">
          Delayed evidence...
        </div>
        <div class="evidence-info">
          <div class="evidence-date">
            <? if( $evidenceObject->start_timestamp != null && $evidenceObject->end_timestamp != null ) : ?>
              <?= date('H:i', strtotime($evidenceObject->start_timestamp)) ?> - <?= date('H:i', strtotime($evidenceObject->end_timestamp)) ?>
            <? else : ?>
              <?= date('M-d H:i', strtotime($evidenceObject->timestamp)) ?>
            <? endif ?>
          </div>
        </div>
      </div>
    <? else : ?>
      <? if( isset($evidence->type) && $evidenceObject->type !=  WorkDiary::$_TYPES['system'] ) : ?>
      <? if( $evidenceObject->is('delayed') && !$this->auth_user->owns($assignment) )
          $background = 'back-grey';
        else if ( $evidenceObject->is('pending') )
          $background = 'back-yellow';
        else if ( $evidenceObject->is('overtime') || $evidenceObject->is('rejected') )
          $background = 'back-red';
        else
          $background = '';
      ?>
      <? $red_text = ( $evidenceObject->is('overtime') || $evidenceObject->is('pending') || $evidenceObject->is('delayed') ) ? 'urgent' : '' ?>
        <div class="evidence <?= $background ?>">
          <div class="lock">
            <? if( $evidenceObject->is('locked') ) : ?>
              <img src="/application/images/icon/profile-icons-grey-lock.png" />
            <? elseif( $evidenceObject->is('delayed') && !$this->auth_user->owns($assignment) ) : ?>
              <form action="<?= site_url('freelance/assignments/workdiary/' . $assignment->id) ?>" id="action-form" method="post">
                <?= form_hidden('diary_id', $evidenceObject->id) ?>
              </form>
              <a href="#" class="delete-btn"><img src="/application/images/icon/toolbars-icons-close.png" alt="delete" /></a>
              <a href="#" class="edit-btn"><img src="/application/images/icon/toolbars-icons-edit.png" alt="edit" /></a>
            <? endif ?>
          </div>
          <div class="evidence-screenshot">
            <? if( $evidenceObject->file()->exists() ) : ?>
              <a href="<?= $evidenceObject->file()->link() ?>" alt="screenshot"><img src="<?= $evidenceObject->file()->thumb() ?>" class="screenshot" /></a>
            <? endif ?>
          </div>
        
          <div class="evidence-comment span-11">
            <? if( isset($evidenceObject->comment) ) : ?>
              <div class="comment-text span-10">
                <?= $evidence->comment ?>
              </div>
              <? if( $evidenceObject->is('delayed') && $assignment->provider_id == $this->auth_user->id ) : ?>
                <form id="edit-form" action="<?= site_url('freelance/assignments/edit/' . $assignment->id) ?>" method="post">
                  <textarea id="edit-comment" name="comment" class="hidden"><?= $evidence->comment ?></textarea>
                  <a href="#" class="edit-submit action small">Submit</a>
                </form>
              <? endif ?>
            <? endif ?>
            <? if( isset($evidenceObject->percent_complete) ) : ?>
              <div class="span-9">
                  <span class="bold left">Percentage Complete:</span><span class="left">&nbsp;<?= $evidenceObject->percent_complete ?>%</span>
                <div class="progress-bar span-3 last">
                  <div class="progress" style="width: <?= $evidenceObject->percent_complete ?>%"></div>
                </div>
              </div>
            <? endif ?> 
          </div>
          <div class="evidence-info">
            <div class="evidence-date <?= $type_class ?> <?= $red_text ?>">
              <? if( $evidenceObject->start_timestamp != null && $evidenceObject->end_timestamp != null ) : ?>
                <?= date('H:i', strtotime($evidenceObject->start_timestamp)) ?> - <?= date('H:i', strtotime($evidenceObject->end_timestamp)) ?>
              <? else : ?>
                <?= date('M-d H:i', strtotime($evidenceObject->timestamp)) ?>
              <? endif ?>
            </div>
            <div class="evidence-type"><?= $evidenceObject->typeName() ?></div>
          <div class="evidence-action">
              <form action="<?= site_url('freelance/assignments/workdiary/' . $assignment->id) ?>" id="admin-form" method="post">
                <?= form_hidden('diary_id', $evidenceObject->id) ?>
              </form>
              <? if( $evidenceObject->is('pending') && $this->auth_user->owns($job) ) : ?>
                <a class="icon-approve approve-btn" href="#">
                  <img src="/application/images/icon/check.png" />
                </a>
                <a class="icon-reject reject-btn" href="#">
                  <img src="/application/images/icon/x.png" />
                </a>
              <? elseif ( $evidenceObject->is('pending') && !$this->auth_user->owns($job) ) : ?>
                <span class="<?= $red_text ?>">Awaiting approval</span>
              <? elseif ( $evidenceObject->is('approved') ) : ?>
                <img src="/application/images/icon/check-success.png" class="approved" />
              <? elseif ( $evidenceObject->is('rejected') ) : ?>
                <img src="/application/images/icon/x-success.png" class="rejected" />
              <? elseif ( $evidenceObject->is('delayed')  && !$this->auth_user->owns($job) ) : ?>
                <span class="<?= $red_text ?>">Delay -</span> <a href="#" class="send-btn">Send Now</a>
              <? endif ?>
            </div>
          </div>
        </div> 
      <? /* SYSTEM */ ?>
      <? else : ?>
        <div class="evidence system">
          <div class="evidence-message span-10">
            <?= WorkDiary::systemLogMessage($evidence) ?>
          </div>
          <div class="evidence-info">
            <div class="evidence-date "><?= date('M-d H:i', strtotime($evidence->modified))?></div>
            <div class="evidence-type">System</div>
          </div>
        </div>
      <? endif ?>
    <? endif ?>
  <? endforeach ?>
<? endif ?>