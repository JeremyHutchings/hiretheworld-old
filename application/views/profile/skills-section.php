<?
  $skills = $user->skills(null, 'desc');
  $empty_skills = empty($skills);
  $empty_linkedin_skills = 0;
  $htw_skills = array();
  $li_skills = array();
  //Separate linkedin and htw skills, if linkedin skills
  // have no rating
  foreach($skills as $skill)
  {
    if( $skill->in_li && $skill->level == 0 )
    {
      $empty_linkedin_skills = 1;
      $li_skills[] = $skill;
    }
    else
      $htw_skills[] = $skill;
  }
  $skills = array_merge($htw_skills, $li_skills);
?>

<? if( $edit or (!$empty_skills and $user->sectionVisible('skills')) ): ?>
  <div class = "span-17 append-bottom skills" id = "section-container">
    <h3 class = "span-5 header-lg" id = "add-new-featured-skill">Skills</h3>
    <?= $this->load->view('profile/icon-row', array('sort_order' => $order['sort_order'], 'section_name' => $section_name, 'addicon' => true)); ?>
    <hr class = "section-divider span-16">
    <div class = "span-17 bold <?= ($empty_skills)?'hidden':''?>" id="labels">
      <h4 class = "span-4">Name</h4>
      <h4 class = "span-4 spacing">Level</h4>
      <h4 class = "span-4">Name</h4>
      <h4 class = "span-4">Level</h4>
    </div>
    <div class = "span-16 skills-section" id = "sub-section">
    <?= form_hidden('section_name', 'skills') ?>
      <? if( $edit ): ?>
        <div class = "span-16 highlight hidden" id = "body-add"></div>
        <div id="add-message" <?= !$empty_skills ? 'class="hidden"' : ''?> ><?= $this->load->view('profile/skills-message'); ?></div>
      <? endif ?>
      <? $startRow = true; ?>
      <? if ( !$empty_skills ): ?>
        <? foreach($skills as $skill): $skill = $skillObject->load($skill) ?>
        <? if( $edit && $empty_linkedin_skills && !$skill->level ): $empty_linkedin_skills = 0 ?>
          <? if( !$startRow ): $startRow = !$startRow ?>
            </div>
          <? endif ?>
          <div class="skills-table-row notification-message-container notification-class-warn span-15" id="blank-skill-warning">
            <div class="skills-table-cell notification-message-content normal-font">
              LinkedIn doesn't allow you to rate your skills - but we do. Make sure you rate these skills (and add any missing ones) to reflect your actual strengths. For more information on how to make the perfect profile, check out our check out our <a href="<?= site_url('blog/company/site-updates/get-hired-with-supercharged-profiles') ?>">blog post</a>.
            </div>
          </div>
        <? endif ?>
        <? if($startRow): ?>
          <div id="skills-table-row">
        <? endif ?>
          <div id="skills-holder">
            <div class = "skills-container"  id = "body">
              <?= form_hidden('field_id', $skill->id) ?>
              <h5 class = "span-4 last"><?= $skill->_html->name ?></h5>
              <div><?= skillRating(round($skill->level)) ?></div>
            </div>
            <? if( $edit ): ?>
            <div class="span-16 highlight hidden" id="body-edit"></div>
            <? endif ?>
          </div>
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
      <? endif ?>
    </div>
  </div>
<? endif ?>
