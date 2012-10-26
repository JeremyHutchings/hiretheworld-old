<?
$user_skills = $user->skills(null, 'desc');
$edit = '';
if($owns): $edit = "editable"; endif
?>


<? if( $owns or !empty($user_skills) ): ?>
  <div class="sub-section <?= $edit ?>" id="skills-section">
    <? foreach($user_skills as $skill): $skill = $skillObject->load($skill) ?>
      <span class="skill-item"><?= $skill->_html->name ?></span>
    <? endforeach ?>
  </div>
  
  <form method="post" id="skill-form" action="<?= site_url('users/addSkill') ?>" style="display:none;">
    <select id="skills" class="skills-dropdown save-field required desktop-hidden" multiple="multiple" name="skills[]" data-placeholder="Enter your top 5 skills">
      <? foreach($skills as $skill) : ?>
        <option value="<?= $skill ?>" <?= ( in_array($skill, $project_skills) ) ? 'selected' : '' ?> ><?= $skill ?></option>
      <? endforeach ?>
    </select>

  </form>
<? endif ?>

