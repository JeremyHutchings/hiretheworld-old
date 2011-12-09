<?= form_hidden('all_skills',json_encode($skills) ) ?>
<form id="skills-form" action="<?= site_url('users/processSkill') ?>" method="post">
  <div class="container span-15">
      <div class="span-2 bold prepend-top1 last">
        Skill:
      </div>
      <?= form_input('skill_id', empty($skillData)?'':$skillData->id, 'class="hidden"') ?>
      <?= form_input('skill',empty($skillData)?'':$skillData->name,'class="required span-4" maxlength="50"') ?>
      <div class="span-2 bold prepend-top1 last">Level:</div>
      <?= form_dropdown('level',skill::$_LEVELS, empty($skillData)?'':$skillData->level, 'class="span-4"') ?>
      
        <?= form_checkbox(array('name'=>'featured', 'class'=>'span-1', 'value'=> 1, 'checked' =>empty($skillData)?'':$skillData->featured )) ?>
      <div class="span-2 bold prepend-top1 last">
        Featured
      </div>
  </div>
  <div class="span-15 align-right prepend-top">
    <a href="#" class="action cancel-skills small">Cancel</a>
    <? if(!empty($skillData)): ?>
      <a href="#" class="action delete-skills small">Delete</a>
    <? endif ?>
    <a class="btn-submit-skills action small" href="#">Save</a>
  </div>
</form>
