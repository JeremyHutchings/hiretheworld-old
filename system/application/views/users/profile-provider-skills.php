<? // SKILLS VIEW ?>
<div id="skillsView" class="portalBlock span-17">
<? if( $edit ): ?>
  <div id="skillsEditView" class="portalHeader span-17">
    <h3>Skills</h3>
    <div class="profileAdd span-3 last">
      <a href="#" class="action" id="add-skill">
        <img src="<?= HTW.'system/application/images/icon/CTA-add-icon.png' ?>" />&nbsp;add
      </a>
    </div>
  </div>
  <div id="skillsEditHeader" class="portalHeaderEdit span-17 hide">
    <h3>Add a New Skill</h3>
    <div class="profileCancel span-3 last">
      <a href="#" class="action" id="cancel-skills">Cancel</a>
    </div>
    <div class="submit profileSave span-3 last">
      <a class="btn-submit-skills action" href="#">Save</a>
    </div>
  </div>
  <div class="portalContent span-17">
    <div id="skillsAdd" class="hide rowNew span-16 last"></div>
    <div id="skillsSubheader" class="subheader span-16">
      <div class="span-3"><strong>Skill</strong></div>
      <div class="span-2"><strong>Level</strong></div>
      <div class="span-2"><strong>Experience</strong></div>
      <div class="span-2"><strong>Last Used</strong></div>
      <div class="span-7 last"><strong>Description</strong></div>
      <hr class="span-16" />
    </div>
  <? foreach($user->skills() as $skill): $skill = $skillObject->load($skill); ?>
    <? $key = "skill_".$skill->id;
       $this->jsData["skills"][$key] = array(
          "id"            => $skill->id,
          "editButton"    => "#btnedit_$key",
          "deleteButton"  => "#btndel_$key",
          "viewDiv"       => "#view_$key",
          "editDiv"       => "#edit_$key"
        );
    ?>
    <div id="<?= "view_$key" ?>" class="span-17 last rowNormal">
      <div class="span-3 append-bottom"><?= $skill->name ?></div>
      <div class="span-2 append-bottom"><?= skill::$_LEVELS[$skill->level] ?></div>
      <div class="span-2 append-bottom"><?= $skill->experience ?></div>
      <div class="span-2 append-bottom"><?= ($skill->last_used)?$skill->last_used:'&nbsp;' ?></div>
      <div class="span-5 append-bottom"><?= ($skill->description)?$skill->description:'&nbsp;' ?></div>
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
    <? endforeach ?>
  </div>
<? else: ?>
  <div class="portalHeader span-17">
    <h3>Skills</h3>
  </div>
  <div class="portalContent">
    <div id="skillsSubheader" class="subheader span-17">
      <div class="span-3 "><strong>Skill</strong></div>
      <div class="span-2"><strong>Level</strong></div>
      <div class="span-2"><strong>Experience</strong></div>
      <div class="span-2"><strong>Last Used</strong></div>
      <div class="span-7 last"><strong>Description</strong></div>
      <hr class="span-16" />
    </div>
  <? $br = "append-bottom"; ?>
  <? foreach($user->skills() as $skill): $skill = $skillObject->load($skill) ?>
    <div class="container span-16 last">
      <div class="span-3 <?= $br ?>"><?= $skill->name ?></div>
      <div class="span-2 <?= $br ?>"><?= skill::$_LEVELS[$skill->level] ?></div>
      <div class="span-2 <?= $br ?>"><?= $skill->experience ?></div>
      <div class="span-2 <?= $br ?>"><?= ($skill->last_used)?$skill->last_used:'&nbsp;' ?></div>
      <div class="span-7 last <?= $br ?>"><?= ($skill->description)?$skill->description:'&nbsp;' ?></div>
    </div>
    <? $br = "append-bottom"; ?>
  <? endforeach ?>
  </div>
<? endif ?>
</div>
