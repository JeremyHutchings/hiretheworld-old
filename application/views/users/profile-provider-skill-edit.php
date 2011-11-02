<?= form_hidden('all_skills',json_encode($skills) ) ?>
<form id="skills-form" action="<?= HTW.'users/processSkill' ?>" method="post">
  <div class="container span-16">
    <div class="span-16">
      <?= form_input('skill_id', $skillData->id, 'class="hidden"') ?>
      <div class="span-4">
        <?= form_input('skill',$skillData->name,'class="required span-4" maxlength="50"') ?>
      </div>
      <div class="span-3">
        <?= form_dropdown('level',skill::$_LEVELS, $skillData->level, 'class="span-3"') ?>
      </div>
      <div class="span-2">
        <?= form_input('experience',$skillData->experience,'class="required digits span-2" max="130"') ?>
      </div>
      <div class="span-2">
        <?= form_input('last_used',$skillData->last_used,'class="required span-2" min="'.(date('Y')-130).'" max="'.date('Y').'"') ?>
      </div>
      <div class="span-5 last">
        <?= form_input('description',$skillData->description,'class="span-5" maxlength="100"') ?>
      </div>
    </div>
  </div>
  <div class="profileCancel span-3 prepend-top">
    <a href="#" class="action cancel-skills">Cancel</a>
  </div>
  <div class="submit profileSave span-3 prepend-top">
    <a class="btn-submit-skills action" href="#">Save</a>
  </div>
</form>
