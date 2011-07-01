<? // EDUCATION ?>
<div id="educationView" class="portalBlock span-17">
  <? if( $edit ): ?>
  <div id="educationEditView" class="portalHeader span-17">
    <h3>Education</h3>
    <div class="profileAdd span-3 last">
      <a href="#" class="action" id="add-education">
        <img src="<?= HTW.'system/application/images/icon/CTA-add-icon.png' ?>" />&nbsp;add
      </a>
    </div>
  </div>
  <div id="educationEditHeader" class="portalHeaderEdit span-17 hide">
    <h3>Add a New Record</h3>
    <div class="profileCancel span-3 last">
      <a href="#" class="action" id="cancel-education">Cancel</a>
    </div>
    <div class="submit profileSave span-3 last">
      <a class="btn-submit-education action" href="#">Save</a>
    </div>
  </div>
  <div class="portalContent span-17">
    <div id="educationAdd" class="hide rowNew span-16 last"></div>
    <? $br = ""; ?>
    <? foreach($fr_user->education() as $education): $education = $educationObject->load($education) ?>
      <? $key = "education_".$education->id;
         $this->jsData["education"][$key] = array(
            "id"            => $education->id,
            "editButton"    => "#btnedit_$key",
            "deleteButton"  => "#btndel_$key",
            "viewDiv"       => "#view_$key",
            "editDiv"       => "#edit_$key"
          );
      ?>
      <?= $br ?>
      <div id="<?= "view_$key" ?>" class="span-16 last rowNormal">
        <div class="span-11"><strong><?= $education->school ?></strong></div>
        <div class="span-5 align-right last">
            <?= dateShort($education->start_date) ?>
            &nbsp;-&nbsp;
            <?= ($education->end_date)?dateShort($education->end_date):'Present' ?>
        </div>
        <div class="span-16 last"><?= $education->area_of_study ?>,&nbsp;<?= $education->degree ?></div>
        <div class="span-14 last prepend-top"><?= nl2br($education->description) ?></div>
        <div class="profileActions hide">
          <a href="#" class="action" id="<?= "btnedit_$key" ?>">
            <img src="<?= HTW.'system/application/images/icon/CTA-edit-icon.png' ?>" />
          </a>
          <a href="#" class="action" id="<?= "btndel_$key" ?>">
            <img src="<?= HTW.'system/application/images/icon/CTA-delete-icon.png' ?>" />
          </a>
        </div>
      </div>
      <div id="<?= "edit_$key" ?>" class="hide rowEdit span-16 last"></div>
      <? $br = '<hr class="span-16"/>'; ?>
   <? endforeach ?>
  </div>
  <? else: ?>
  <div id="educationEditView" class="portalHeader span-17">
    <h3>Education</h3>
  </div>
  <div class="portalContent span-17">
    <? $br = ""; ?>
    <? foreach($fr_user->education() as $education): $education = $educationObject->load($education) ?>
      <?= $br ?>
      <div class="span-16 last rowNormal">
        <div class="span-11"><strong><?= $education->school ?></strong></div>
        <div class="span-5 align-right last">
            <?= dateShort($education->start_date) ?>
            &nbsp;-&nbsp;
            <?= ($education->end_date)?dateShort($education->end_date):'Present' ?>
        </div>
        <div class="span-16 last"><?= $education->area_of_study ?>,&nbsp;<?= $education->degree ?></div>
        <div class="span-14 last prepend-top"><?= nl2br($education->description) ?></div>
      </div>
      <? $br = '<hr class="span-16"/>'; ?>
   <? endforeach ?>
  </div>
  <? endif ?>
</div>
