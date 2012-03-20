<form id="skills-form" action="<?= site_url('users/processSkill') ?>" method="post">
  <? $disable = ( $numberOfFeatured == 5 and (empty($skillData) or !$skillData->featured) )?'disabled':''?>
  <div class="container span-15">
    <?= form_hidden('numberOfFeatured', $numberOfFeatured) ?>
    <?= form_label('Skill', 'skill', array('class'=>'span-2 last prepend-top1')) ?>
    <?= form_input('skill_id', empty($skillData)?'':$skillData->id, 'class="hidden"') ?>
    <? if( isset($skillData) ) { $skills[] = $skillData; } ?>
    <? $this->load->helper('array_helper') ?>
    <? $skill_names = array_unique(extract_subelements_from_array($skills, 'name')) ?>
    <select id="skill" class="skill-dropdown required span-4" maxlength="50" name="skill" data-placeholder="Choose">
      <? foreach($skill_names as $skill) : ?>
        <option value="<?= $skill ?>" <?= ( isset($skillData) && $skill == $skillData->name ) ? 'selected' : '' ?> ><?= $skill ?></option>
      <? endforeach ?>
    </select>
    <div class="span-2 bold prepend-top1 last">Level:</div>
    <?= form_dropdown('level',skill::$_LEVELS, empty($skillData)?'':$skillData->level, 'class="span-4"') ?>
      <?= form_checkbox( array('name'=>'featured', 'class'=>'span-1', 'value'=> 1, 'id' => 'featured', 'checked' =>empty($skillData)?'':$skillData->featured, $disable=>true) )?>
    <?= form_label('Featured', 'featured', array('class'=>'span-2 last prepend-top1')) ?>
  </div>
  <? if($disable): ?>
    <div class = "span-15 red align-right">
      You can only select 5 Featured Skill &#38; Services
    </div>
  <? endif ?>
  <div class="span-15 align-right prepend-top">
    <a href="#" class="action multi-click cancel cancel-skills small">Cancel</a>
    <? if(!empty($skillData)): ?>
      <a href="#" class="action multi-click delete-skills small">Delete</a>
    <? endif ?>
    <a class="btn-submit-skills action multi-click small" href="#">Save</a>
  </div>
</form>
