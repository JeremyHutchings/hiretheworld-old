<? if($section == 'about'): ?>
  <?= $this->load->view_escaped('profile/about-item', array('user' => $user, 'bodyedit' => $bodyedit, 'edit' => true)) ?>
<? elseif($section == 'employment'): ?>
  <?= $this->load->view_escaped('profile/employment-item', array('employment' => $employment, 'edit' => true)) ?>
<? elseif($section == 'education'): ?>
  <?= $this->load->view_escaped('profile/education-item', array('education' => $education, 'edit' => true)) ?>
<? elseif($section == 'hourly-rate'): ?>
  <?= $this->load->view_escaped('profile/hourly-rate-item', array('user' => $this->auth_user, 'edit' => true)) ?>
<? elseif($section == 'keywords'): ?>
  <?= $this->load->view_escaped('profile/keywords-item', array('keyword_description_html' => $keyword_description_html, 'edit' => true)) ?>
<? elseif($section == 'portfolio'): ?>
  <?= $this->load->view_escaped('profile/portfolio-item', array('portfolio' => $portfolio, 'edit' => true)) ?>
<? elseif($section == 'skills'): ?>
  <? if($new_skill): ?>
  <div id="skills-table-row">
    <div id="skills-holder">
  <? endif ?>
      <div class = "skills-container"  id = "body">
        <?= form_hidden('field_id', $id) ?>
        <h5 class = "span-4 last"><?= $skill ?></h5>
        <div><?= skillRating(round($level)) ?></div>
      </div>
  <? if($new_skill): ?>
      <div class = "span-15 highlight hidden" id = "body-edit"></div>
    </div>
  </div>
  <? endif ?>
<? elseif($section == 'featuredSkills'): ?>
  <? if(empty($featuredSkills)): ?>
    <a href = "#" id="add-featured-skill">+Highlight your top skills by featuring them in Skills section</a>
      <? else: ?>
        <? foreach($featuredSkills as $skill): ?>
          <div class="featured-skill" id = "body">
            <?= form_hidden('skill_id', $skill->id) ?>
            <a class = "action yellow narrow small append-bottom1"><?= htmlentities($skill->name) ?></a>
          </div>
        <div class = "span-15 highlight hidden" id = "body-edit"></div>
      <? endforeach ?>
    <? endif ?>
<? endif ?>