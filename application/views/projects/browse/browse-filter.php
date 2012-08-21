<div class="portalBlock span-6">
  <? $contestFilter = json_decode($filter->contest_types, true) ?>
  <? $categoriesFilter = json_decode($filter->categories, true) ?>
  <? $skillsFilter = json_decode($filter->skills, true) ?>
  <? $statusFilter = json_decode($filter->status, true) ?>
  <div class="portalHeader">
    <? if($this->auth_user->loggedIn()): ?>
      <?= form_open(site_url('browse/projects')) ?>
      <?= form_hidden('user-skills', true) ?>
      <a href="#" class="load-skills">
        <div class="match-skills" title="Show projects which best match my skills, by setting the filters using the skills from my profile."></div>
      </a>
      <?= form_close() ?>
    <? endif ?>
    <h3>Filters</h3>
  </div>
  <div class="portalContent">
    <div class="filters">
      <?= form_open('#',array('id' => 'filter-form')) ?>
      <?= form_hidden('search-term', $filter->search_term) ?>
      <div class="filter top">
        <div class="filterHead">
          Contests
        </div>
        <div class="filterOptions">
          <div class="design-contests">
            <?= form_checkbox(array('name' => 'design_contests', 'id' => 'design_contests', 'value' => true, 'checked' => !empty($contestFilter))) ?>
            <?= form_label('Design Contests', 'design_contests') ?>
          </div>
          <? foreach ($contest_types as $contest_type): ?>
            <div class="contest-type-select<?=(empty($contestFilter) ? ' hidden' : '' ) ?>">
              <?= form_checkbox(array('name' => 'contest_type['.$contest_type->id.']', 'id' => 'contest_type['.$contest_type->id.']', 'value' => true, 'class' => 'contest-type-checkbox', 'checked' => !empty($contestFilter[$contest_type->id]))) ?>
              <?= form_label($contest_type->name, 'contest_type['.$contest_type->id.']', array('class' => 'contest-type-label')) ?>
            </div>
          <? endforeach ?>
        </div>
      </div>
      <div class="filter">
        <div class="filterHead">
          Projects
        </div>
        <div class="filterOptions">
          <? if (0): // hide for design transition ?>
          <div class="all-categories">
            <?= form_checkbox(array('name' => 'all_categories', 'id' => 'all_categories', 'value' => true, 'checked' => !empty($categoriesFilter['all']))) ?>
            <?= form_label('All Projects', 'all-categories') ?>
            <div class="skills-select<?=(empty($categoriesFilter['all']) ? ' hidden' : '')?>">
              <select class="skills-dropdown" multiple="multiple" name="all_skills[]" data-placeholder="Choose Skills" style="width:170px;">
                <? foreach($skillObject->all() as $skill): ?>
                  <option value="<?= $skill->id ?>"<?=(empty($skillsFilter['all'][$skill->id]) ? '' : ' selected="selected"') ?> ><?= $skill->name ?></option>
                <? endforeach ?>
              </select>
            </div>
          </div>
          <? endif // hide for design transition ?>
          <? foreach ($categories as $category): ?>
            <div class="category-select">
              <? // graphic design is the only skill for now, so tie it to 'all' ?>
              <?= form_checkbox(array('name' => 'categories['.$category->id.']', 'id' => 'categories['.$category->id.']', 'value' => true, 'class' => 'category-checkbox', 'checked' => !empty($categoriesFilter[$category->id]) || !empty($categoriesFilter['all']))) ?>
              <?= form_label($category->name, 'categories['.$category->id.']', array('class' => 'category-label')) ?>
              <div class="skills-select<?=(empty($categoriesFilter[$category->id]) ? ' hidden' : '')?>">
                <select class="skills-dropdown" multiple="multiple" name="<?= 'skills['.$category->id.'][]' ?>" data-placeholder="Choose Skills" style="width:170px;">
                  <? foreach($this->skill->categorySkills($category->id, false) as $skill): ?>
                    <option value="<?= $skill->id ?>"<?=(empty($skillsFilter[$category->id][$skill->id]) ? '' : ' selected="selected"') ?> ><?= $skill->name ?></option>
                  <? endforeach ?>
                </select>
              </div>
            </div>
          <? endforeach ?>
          <h3>Project Type</h3><br/>
          <?= form_dropdown('job_type', $job_types, $filter->job_type) ?>
        </div>
      </div>
      <div class="filter">
        <div class="more-options-label filterHead<?=(empty($filter->status) || empty($filter->min_budget) || empty($filter->max_budget) ? ' up' : '') ?>">
          More Options
        </div>
        <div class="more-options filterOptions<?=(empty($filter->status) || empty($filter->min_budget) || empty($filter->max_budget) ? ' hidden' : '') ?>">
          <div class="options">
            <?
              $default_low = (empty($filter->min_budget) ? 0 : $filter->min_budget);
              $default_high = (empty($filter->max_budget) ? 5000 : $filter->max_budget);
              $minlbl = ($default_low > 0) ? '$' . $default_low : '$0';
              $maxlbl = ($default_high < 5000) ? '$' . $default_high : 'unlimited';
            ?>
            <h3>Budget Range</h3>
            <div id="budget-range" class="value-slider" minval="<?= $default_low ?>" maxval="<?= $default_high ?>"></div>
            <span id="budget-range-values"><?= $minlbl ?> - <?= $maxlbl ?></span>
            <?= form_hidden('budget_range', $default_low.','.$default_high) ?>
          </div>
          <h3>Status</h3><br/>
          <?= form_checkbox(array('name' => 'open', 'value' => true, 'checked' => empty($statusFilter) || !empty($statusFilter[4]), 'id' => 'open')) ?>
          <?= form_label('Open', 'open') ?><br/>
          <?= form_checkbox(array('name' => 'closed', 'value' => true, 'checked' => empty($statusFilter) || !empty($statusFilter[8]), 'id' => 'closed')) ?>
          <?= form_label('Closed', 'closed') ?><br/>
        </div>
      </div>
      <?= form_close() ?>
    </div>
  </div>
</div>