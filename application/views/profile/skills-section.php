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

  <form method="post" id="skill-form" action="<?= site_url('users/processSkills') ?>" style="display:none;">
    <select id="skills" class="skills-dropdown required desktop-hidden" multiple="multiple" name="skills[]" data-placeholder="Enter your top 5 skills">
      <? foreach($skills as $skill): $skill = $skillObject->load($skill) ?>
        <option value="<?= $skill->_html->name ?>" <?= ( array_key_exists($skill->_html->name, $user_skills) ) ? 'selected' : '' ?> ><?= $skill->_html->name ?></option>
      <? endforeach ?>
    </select>
  </form>

<? endif ?>

