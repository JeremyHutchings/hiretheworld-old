<? if( isset($new_date) ) :?>
  <?= form_hidden('new_date',$new_date); ?>
<? endif ?>
<? if( count($work_diary) > 0 ) : ?>
  <? foreach($work_diary as $evidence) : $evidenceObject->load($evidence); ?>
    <? if($evidence->type != 3) : ?>
      <div class="evidence span-18">
        <div class="evidence-info">
          <div class="evidence-date"><?= date('m-d H:i', strtotime($evidenceObject->timestamp)) ?></div>
          <? if( $evidenceObject->type == 1 ) : ?>
            <a class="delete-btn evidence-action" href="#"><img src="/application/images/icon/toolbars-icons-delete.png" /></a>
            <a class="edit-btn evidence-action" href="#"><img src="/application/images/icon/toolbars-icons-edit.png" /></a> 
          <? elseif( $evidenceObject->type == 2 ) : ?>
            <a class="delete-btn evidence-action" href="#"><img src="/application/images/icon/toolbars-icons-delete.png" /></a>
            <a class="add-btn evidence-action" href="#"><img src="/application/images/icon/profile-icons-grey-add.png" /></a> 
          <? endif ?>
          
        </div>
        <div class="evidence-screenshot">
          <img src="<?= $evidenceObject->file()->link() ?>" />
        </div>
        <div class="evidence-comment">
          <div class="comment-title"><strong>Comments</strong></div>
          <div class="comment-text span-10">
            <?= $evidence->comment ?>
          </div>
        </div>
        <div class="evidence-type">
          <? if( $evidenceObject->type == 1) : ?>
            Manual
          <? elseif($evidenceObject->type == 2) : ?>
            Auto
          <? endif ?>
        </div>
      </div>  
    <? endif ?>
  <? endforeach ?>
<? endif ?>
<? /*
<div class="evidence span-18">
  <div class="evidence-info">
    <div class="evidence-date">10:00 - 10:10</div>
    <img class="evidence-action" src="/application/images/icon/toolbars-icons-locked.png" />
  </div>
  <div class="evidence-screenshot">
    <img src="http://dummyimage.com/120x75/000/fff" />
  </div>
  <div class="evidence-comment">
    <div class="comment-title"><strong>Comments</strong></div>
    <div class="comment-text span-10">
      This is what a hundred and forty characters looks like it just kinda goes on and on but there's actually quite a bit of space until right tab
    </div>
  </div>
  <div class="evidence-type">
    Auto
  </div>
</div>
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
<div class="evidence span-18">
  <div class="evidence-info">
    <div class="evidence-date">10:00 - 10:10</div>
    <a class="delete-btn evidence-action" href="#"><img src="/application/images/icon/toolbars-icons-delete.png" /></a>
    <a class="edit-btn evidence-action" href="#"><img src="/application/images/icon/toolbars-icons-edit.png" /></a> 
  </div>
  <div class="evidence-screenshot">
    <img src="http://dummyimage.com/120x75/000/fff" />
  </div>
  <div class="evidence-comment">
    <div class="comment-title"><strong>Comments</strong></div>
    <div class="comment-text span-10">
      This is what a hundred and forty characters looks like it just kinda goes on and on but there's actually quite a bit of space until right tab
    </div>
  </div>
  <div class="evidence-type">
    Manual
  </div>
</div>

<div class="evidence span-18">
  <div class="evidence-info">
    <div class="evidence-date">10:00 - 10:10</div>
    <a class="delete-btn evidence-action" href="#"><img src="/application/images/icon/toolbars-icons-delete.png" /></a>
    <a class="edit-btn evidence-action" href="#"><img src="/application/images/icon/toolbars-icons-edit.png" /></a> 
  </div>
  <div class="evidence-screenshot">
    <img src="http://dummyimage.com/120x75/000/fff" />
  </div>
  <div class="evidence-comment">
    <div class="comment-title"><strong>Comments</strong></div>
    <div class="comment-text span-10">
      This is what a hundred and forty characters looks like it just kinda goes on and on but there's actually quite a bit of space until right tab
    </div>
  </div>
  <div class="evidence-type">
    Manual
  </div>
</div>

<div class="evidence span-18">
  <div class="evidence-info">
    <div class="evidence-date">10:00 - 10:10</div>
    <img class="evidence-action" src="/application/images/icon/toolbars-icons-locked.png" />
  </div>
  <div class="evidence-screenshot">
    <img src="http://dummyimage.com/120x75/000/fff" />
  </div>
  <div class="evidence-comment">
    <div class="comment-title"><strong>Comments</strong></div>
    <div class="comment-text span-10">
      This is what a hundred and forty characters looks like it just kinda goes on and on but there's actually quite a bit of space until right tab
    </div>
  </div>
  <div class="evidence-type">
    Auto
  </div>
</div>
*/ ?>