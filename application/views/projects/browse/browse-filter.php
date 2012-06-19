<div class="portalBlock span-6">
  <? $categoriesFilter = json_decode($filter->categories, true) ?>
  <? $skillsFilter = json_decode($filter->skills, true) ?>
  <div class="portalHeader">
    <h3>Filters</h3>
  </div>
  <div class="portalContent">
    <div class="filters">
      <?= form_open('#',array('id' => 'filter-form')) ?>
      <div class="filter top">
        <div class="filterHead">
          Contests
        </div>
        <div class="filterOptions">
          <div class="design-contests">
            <?= form_checkbox('design_contests', true, !empty($categoriesFilter['all'])) ?>
            <?= form_label('Design Contests', 'design_contests') ?>
          </div>
          <? foreach ($contestTypes as $contestType): ?>
            <div class="contest-type-select">
              <?= form_checkbox(array('name' => 'contestType['.$contestType->id.']', 'value' => true, 'class' => 'contest-type-checkbox', 'checked' => !empty($categoriesFilter[$contestType->id]))) ?>
              <?= form_label($contestType->name, 'contestType['.$contestType->id.']', array('class' => 'contest-type-label')) ?>
            </div>
          <? endforeach ?>
        </div>
      </div>
      <div class="filter">
        <div class="filterHead">
          Projects
        </div>
        <div class="filterOptions">
          <div class="all-categories">
            <?= form_checkbox('all_categories', true, !empty($categoriesFilter['all'])) ?>
            <?= form_label('All Projects', 'all-categories') ?>
            <div class="skills-select<?=(empty($categoriesFilter['all']) ? ' hidden' : '')?>">
              <select class="skills-dropdown" multiple="multiple" name="all_skills[]" data-placeholder="Choose Skills" style="width:170px;">
                <? foreach($skillObject->all() as $skill): ?>
                  <option value="<?= $skill->id ?>"<?=(empty($skillsFilter['all'][$skill->id]) ? '' : ' selected="selected"') ?> ><?= $skill->name ?></option>
                <? endforeach ?>
              </select>
            </div>
          </div>
          <? foreach ($categories as $category): ?>
            <div class="category-select">
              <?= form_checkbox(array('name' => 'categories['.$category->id.']', 'value' => true, 'class' => 'category-checkbox', 'checked' => !empty($categoriesFilter[$category->id]))) ?>
              <?= form_label($category->name, 'categories['.$category->id.']', array('class' => 'category-label')) ?>
              <div class="skills-select<?=(empty($categoriesFilter[$category->id]) ? ' hidden' : '')?>">
                <select class="skills-dropdown" multiple="multiple" name="<?= 'skills['.$category->id.'][]' ?>" data-placeholder="Choose Skills" style="width:170px;">
                  <? foreach($this->skill->categorySkills($category->id) as $skill): ?>
                    <option value="<?= $skill->id ?>"<?=(empty($skillsFilter[$category->id][$skill->id]) ? '' : ' selected="selected"') ?> ><?= $skill->name ?></option>
                  <? endforeach ?>
                </select>
              </div>
            </div>
          <? endforeach ?>
        </div>
      </div>
      <div class="filter">
        <div class="filterHead<?=(empty($countriesFilter) ? ' up' : '') ?>">
          More Options
        </div>
        <div class="filterOptions<?=(empty($countriesFilter) ? ' hidden' : '') ?>">
          <div class="options">
            <?
              $default_low = (empty($filter->min_hourly) ? 0 : $filter->min_hourly);
              $default_high = (empty($filter->max_hourly) ? 200 : $filter->max_hourly);
              $minlbl = ($default_low > 0) ? '$' . $default_low : '$0';
              $maxlbl = ($default_high < 200) ? '$' . $default_high : 'unlimited';
            ?>
            <h3>Budget Range</h3>
            <div id="hourly-range" class="value-slider" minval="<?= $default_low ?>" maxval="<?= $default_high ?>"></div>
            <span id="hourly-range-values"><?= $minlbl ?> - <?= $maxlbl ?></span>
            <?= form_hidden('hourly_range', $default_low.','.$default_high) ?>
          </div>
          <h3>Status</h3><br/>
          <?= form_checkbox('open', true) ?>
          <?= form_label('Open', 'open') ?><br/>
          <?= form_checkbox('closed', true) ?>
          <?= form_label('Closed', 'closed') ?><br/>
        </div>
      </div>
      <?= form_close() ?>
    </div>
  </div>
</div>