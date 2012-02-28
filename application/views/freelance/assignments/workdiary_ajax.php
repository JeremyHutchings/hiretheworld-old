<? if( count($work_diary) > 0 ) : ?>
  <? foreach($work_diary as $evidence) : $evidenceObject->load($evidence); ?>
    <? $type_class = strtolower($evidenceObject->typeName()); ?>
    <? if( $evidence->status == WorkDiary::$_STATUS['delayed'] ) : ?>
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
      <? if( isset($evidence->type) && $evidence->type != WorkDiary::$_TYPES['system'] ) : ?>
        <div class="evidence">
          <div class="lock">
            <? if( $evidenceObject->status == WorkDiary::$_STATUS['locked'] ) : ?>
            <img src="/application/images/icon/profile-icons-grey-lock.png" />
            <? endif ?>
          </div>
          <div class="evidence-screenshot">
            <? if( $evidenceObject->file()->exists() ) : ?>
              <a href="<?= $evidenceObject->file()->link() ?>" alt="screenshot"><img src="<?= $evidenceObject->file()->thumb() ?>" class="screenshot" /></a>
            <? endif ?>
          </div>
          <div class="evidence-comment">
            <div class="comment-title"><strong>Comments</strong></div>
            <div class="comment-text span-10">
              <?= $evidence->comment ?>
            </div>
          </div>
        <div class="evidence-info">
            <div class="evidence-date <?= $type_class ?>">
              <? if( $evidenceObject->start_timestamp != null && $evidenceObject->end_timestamp != null ) : ?>
                <?= date('H:i', strtotime($evidenceObject->start_timestamp)) ?> - <?= date('H:i', strtotime($evidenceObject->end_timestamp)) ?>
              <? else : ?>
                <?= date('M-d H:i', strtotime($evidenceObject->timestamp)) ?>
              <? endif ?>
            </div>
            <div class="evidence-type">
              <?= $evidenceObject->typeName() ?>
            </div>
            <div class="evidence-action">
              <? if( $evidenceObject->status == WorkDiary::$_STATUS['pending'] && $this->auth_user->owns($job) ) : ?>
                  <a class="icon-approve" href="#">
                    <img src="/application/images/icon/check.png" />
                  </a>
                  <a class="icon-reject" href="#">
                    <img src="/application/images/icon/x.png" />
                  </a>
              <? elseif ( $evidenceObject->status == WorkDiary::$_STATUS['approved'] && $this->auth_user->owns($job) ) : ?>
                <img src="/application/images/icon/check-success.png" class="approved" />
              <? endif ?>
            </div>
          </div>
        </div> 
      <? /* SYSTEM */ ?>
      <? else : ?>
        <div class="evidence system">
          <div class="evidence-info">
            <div class="evidence-date "><?= date('M-d H:i', strtotime($evidence->modified))?></div>
          </div>
          <div class="evidence-message span-10">
            <?= WorkDiary::systemLogMessage($evidence) ?>
          </div>
          <div class="evidence-type">
            System
          </div>
        </div>
      <? endif ?>
    <? endif ?>
  <? endforeach ?>
<? endif ?>
<? 
/*
<div class="evidence system">
  <div class="evidence-info">
    <div class="evidence-date">10:00</div>
  </div>
  <div class="evidence-message span-10">
    Payment period ends. Past evidences are locked and billed.
  </div>
  <div class="evidence-type">
    System
  </div>
</div>
*/ 
?>