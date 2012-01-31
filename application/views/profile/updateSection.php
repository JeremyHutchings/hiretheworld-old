<? header("Content-Type: text/plain"); ?>
<? if($section == 'about'): ?>
  <?= $this->load->view('profile/about-item', array('user' => $user, 'bodyedit' => $bodyedit, 'edit' => true)) ?>
<? elseif($section == 'employment'): ?>
  <?= $this->load->view('profile/employment-item', array('employment' => $employment, 'edit' => true)) ?>
<? elseif($section == 'education'): ?>
  <?= $this->load->view('profile/education-item', array('education' => $education, 'edit' => true)) ?>
<? elseif($section == 'hourly-rate'): ?>
  <?= $this->load->view('profile/hourly-rate-item', array('user' => $this->auth_user, 'edit' => false, 'update' => true)) ?>
<? elseif($section == 'keywords'): ?>
  <?= $this->load->view('profile/keywords-item', array('keyword_description_html' => $keyword_description_html, 'edit' => false)) ?>
<? elseif($section == 'portfolio'): ?>
  <?= $this->load->view('profile/portfolio-item', array('portfolio' => $portfolio, 'edit' => true)) ?>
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
    <a href = "#add-new-featured-skill" class = "add-info">+Highlight your top skills by featuring them in Skills section</a>
      <? else: ?>
        <? foreach($featuredSkills as $skill): ?>
          <div class="featured-skill" id = "body">
            <?= form_hidden('skill_id', $skill->id) ?>
            <a class = "action yellow narrow small append-bottom1"><?= $skill->name ?></a>
          </div>
        <div class = "span-15 highlight hidden" id = "body-edit"></div>
      <? endforeach ?>
    <? endif ?>
<? endif ?>