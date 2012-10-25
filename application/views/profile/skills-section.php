<?
$skills = $user->skills(null, 'desc');
$edit = '';
if($owns): $edit = "editable"; endif
?>


<? if( $owns or !$empty_skills ): ?>
  <div class="sub-section <?= $edit ?>" id="skills-section">
    <? foreach($skills as $skill): $skill = $skillObject->load($skill) ?>
      <span class="skill-item"><?= $skill->_html->name ?></span>
    <? endforeach ?>
  </div>
  
  <form method="post" id="skill-section" action="<?= site_url('users/processAbout') ?>" style="display:none;">
    <select id="skills" class="skills-dropdown save-field required desktop-hidden" multiple="multiple" name="skills[]" data-placeholder="Choose skills from the list or add new ones" style="width:882px;" width="882">
      <? foreach($skills as $skill) : ?>
        <option value="<?= $skill ?>" <?= ( in_array($skill, $project_skills) ) ? 'selected' : '' ?> ><?= $skill ?></option>
      <? endforeach ?>
    </select>

  </form>
<? endif ?>

