<?
  $skills = $user->skills(null, 'desc');
  $empty_skills = empty($skills);
?>

<? if( $edit or (!$empty_skills and $user->sectionVisible('skills')) ): ?>
  <div class = "span-15 append-bottom skills" id = "section-container">
    <h3 class = "span-4 header-lg" id = "add-new-featured-skill">Skills</h3>
    <? if( $edit ): ?>
      <div class = "span-10 last align-right relative icons">
        <span class = "relative">
          <div class = "arrow-right"></div>
          <div class="span-4 privacy-setting align-left" id="skills">
            <div class = "span-4 not-last clickable <?= $user->privacyLevel('skills', $user) == 1 ? 'black':'' ?>" value = "1">Only Me</div>
            <div class = "span-4 not-last clickable <?= $user->privacyLevel('skills', $user) == 2 ? 'black':'' ?>" value = "2">People I Work With</div>
            <div class = "span-4 not-last clickable <?= $user->privacyLevel('skills', $user) == 3 ? 'black':'' ?>" value = "3">HiretheWorld Members</div>
            <div class = "span-4 clickable <?= $user->privacyLevel('skills', $user) == 4 ? 'black':'' ?>" value = "4">Everyone</div>
          </div>
          <a href="#" class = "icon icon-profile-lock" id="privacy">Privacy</a>
        </span>
        <a href="#" class = "icon icon-move-down <?= $sort_order == $numberOfSections?'hidden':'' ?>">Move Down</a>
        <a href="#" class = "icon icon-move-up <?= $sort_order == 1?'hidden':'' ?>">Move Up</a>
        <?= form_hidden('sort_order', $sort_order) ?>
        <a href="#" class = "icon icon-profile-add" id = "add-info">Add</a>
      </div>
    <? endif ?>
    <hr class = "section-divider">
    <div class = "span-17 bold <?= ($empty_skills)?'hidden':''?>" id = "labels">
      <h4 class = "span-4">Name</h4>
      <h4 class = "span-4 spacing">Level</h4>
      <h4 class = "span-4">Name</h4>
      <h4 class = "span-4">Level</h4>
    </div>
    <div class = "span-17 skills-section" id = "sub-section">
    <?= form_hidden('section_name', 'skills') ?>
      <? if( $edit ): ?>
        <div class = "span-15 highlight hidden" id = "body-add">
        </div>
      <? endif ?>
      <? $startRow = true; ?>
      <? if ( !$empty_skills ): ?>
        <? foreach($skills as $skill): $skill = $skillObject->load($skill) ?>
        <? if($startRow): ?>
          <div id="skills-table-row">
            <?= form_hidden('section_name', 'skills') ?>
        <? endif ?>
          <div class = "skills-container"  id = "body">
            <?= form_hidden('field_id', $skill->id) ?>
            <h5 class = "span-4 last"><?= $skill->_html->name ?></h5>
            <div class="left"><?= skillRating(round($skill->level)) ?></div>
          </div>
        <? if( $edit ): ?>
          <div class = "span-15 highlight hidden" id = "body-edit">
          </div>
        <? endif ?>
        <? if(!$startRow ): ?>
          </div>
        <? endif ?>
        <? $startRow = !$startRow ?>
        <? endforeach ?>
        <? if(!$startRow ): ?>
          </div>
        <? endif ?>
      <? endif ?>
      <? if ( $edit ): ?>
      <div id="add-message" <?= !$empty_skills ? 'class="hidden"' : ''?> >
        <?= $this->load->view('profile/skills-message'); ?>
      </div>
      <? endif ?>
    </div>
  </div>
<? endif ?>
