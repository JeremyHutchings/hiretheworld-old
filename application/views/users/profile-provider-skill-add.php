<?= form_hidden('all_skills',json_encode($skills) ) ?>
<form id="skills-form" action="<?= HTW.'users/processSkill' ?>" method="post">
  <div class="container span-16">
    <div class="span-16 append-bottom">
      <div class="span-2"><strong>Skill</strong></div>
      <div class="span-6">
        <?= form_input('skill','','class="required span-4" maxlength="50"') ?>
      </div>
      <div class="span-4"><strong>Years of Experience</strong></div>
      <div class="span-3">
        <?= form_input('experience','','class="required digits span-3" max="130"') ?>
      </div>
    </div>
    
    <div class="span-16 append-bottom">
      <div class="span-2"><strong>Last Used</strong></div>
      <div class="span-6">
        <?= form_input('last_used',date('Y'),'class="required span-2" min="'.(date('Y')-130).'" max="'.date('Y').'"') ?>
      </div>
      <div class="span-4"><strong>Level</strong></div>
      <div class="span-3">
        <?= form_dropdown('level',skill::$_LEVELS, 0, 'class="span-3"') ?>
      </div>
    </div>
    
    <div class="span-16 append-bottom">
      <div class="span-2"><strong>Description</strong></div>
      <div class="span-13">
        <?= form_input('description','','class="span-13" maxlength="100"') ?>
      </div>
    </div>
  </div>
</form>
