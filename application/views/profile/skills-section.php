<?
$user_skills = $user->skills(null, 'desc');
$flat_user_skills = array();
$edit = ($owns) ? "editable" : "";
?>


<? if( $owns or !empty($user_skills) ): ?>
  <div class="sub-section <?= $edit ?>" id="skills-section">
    <? foreach($user_skills as $skill): $skill = $skillObject->load($skill) ?>
      <span class="skill-item"><?= $skill->_html->name ?></span>
      <? $flat_user_skills[] = $skill->_html->name ?>
    <? endforeach ?>
  </div>

  <form method="post" id="skill-form" action="<?= site_url('users/processSkills') ?>" style="display:none;">
    <select id="skills" class="skills-dropdown required desktop-hidden" multiple="multiple" name="skills[]" data-placeholder="Enter your top 5 skills">
      <? foreach($skills as $skill): $skill = $skillObject->load($skill) ?>
        <option value="<?= $skill->_html->name ?>" <?= ( in_array($skill->_html->name, $flat_user_skills) ) ? 'selected' : '' ?> ><?= $skill->_html->name ?></option>
      <? endforeach ?>
    </select>
    <button type="submit" class="btn btn-primary btn-small" value="Save Tags"><i class="icon-save"></i> Save Tags</button>
  </form>

<? endif ?>

