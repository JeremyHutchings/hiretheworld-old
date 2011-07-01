<? // EMPLOYMENT HISTORY ?>
<div id="employmentView" class="portalBlock span-17">
<? if( $edit ): ?>
  <div id="employmentEditView" class="portalHeader span-17">
    <h3>Employment History</h3>
    <div class="profileAdd span-3 last">
      <a href="#" class="action" id="add-employment">
        <img src="<?= HTW.'system/application/images/icon/CTA-add-icon.png' ?>" />&nbsp;add
      </a>
    </div>
  </div>
  <div id="employmentEditHeader" class="portalHeaderEdit span-17 hide">
    <h3>Add a New Record</h3>
    <div class="profileCancel span-3 last">
      <a href="#" class="action" id="cancel-employment">Cancel</a>
    </div>
    <div class="submit profileSave span-3 last">
      <a class="btn-submit-employment action" href="#">Save</a>
    </div>
  </div>
  <div class="portalContent span-17">
    <div id="employmentAdd" class="hide rowNew span-16 last"></div>
    <? $br = ""; ?>
    <? foreach($fr_user->employments() as $employment): $employment = $employmentObject->load($employment) ?>
      <? $key = "employment_".$employment->id;
         $this->jsData["employment"][$key] = array(
            "id"            => $employment->id,
            "editButton"    => "#btnedit_$key",
            "deleteButton"  => "#btndel_$key",
            "viewDiv"       => "#view_$key",
            "editDiv"       => "#edit_$key"
          );
      ?>
      <?= $br ?>
      <div id="<?= "view_$key" ?>" class="span-16 last rowNormal">
        <div class="span-11"><strong><?= $employment->company ?></strong></div>
        <div class="span-5 align-right last">
            <?= dateShort($employment->start_date) ?>
            &nbsp;-&nbsp;
            <?= ($employment->end_date)?dateShort($employment->end_date):'Present' ?>
        </div>
        <div class="span-16 last"><?= $employment->position ?></div>
        <div class="span-14 last prepend-top"><?= nl2br($employment->description) ?></div>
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
  <div id="employmentEditView" class="portalHeader span-17">
    <h3>Employment History</h3>
  </div>
  <div class="portalContent span-17">
    <? $br = ""; ?>
    <? foreach($fr_user->employments() as $employment): $employment = $employmentObject->load($employment) ?>
      <?= $br ?>
      <div class="span-16 last rowNormal">
        <div class="span-11"><strong><?= $employment->company ?></strong></div>
        <div class="span-5 align-right last">
            <?= dateShort($employment->start_date) ?>
            &nbsp;-&nbsp;
            <?= ($employment->end_date)?dateShort($employment->end_date):'Present' ?>
        </div>
        <div class="span-16 last"><?= $employment->position ?></div>
        <div class="span-14 last prepend-top"><?= nl2br($employment->description) ?></div>
      </div>
      <? $br = '<hr class="span-16"/>'; ?>
   <? endforeach ?>
  </div>
<? endif ?>
</div>
