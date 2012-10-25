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

<? endif ?>

