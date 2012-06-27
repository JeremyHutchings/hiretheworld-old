<div class="portalBlock span-6">
  <? $categoriesFilter = json_decode($filter->categories, true) ?>
  <? $skillsFilter = json_decode($filter->skills, true) ?>
  <? $countriesFilter = json_decode($filter->countries, true) ?>
  <div class="portalHeader">
    <h3>Filters</h3>
  </div>
  <div class="portalContent">
    <div class="filters">
      <?= form_open('#',array('id' => 'filter-form')) ?>
      <?= form_hidden('noajax', '') ?>
      <?= form_hidden('invite', $invite) ?>
      <?= form_hidden('user_id', $this->auth_user->id) ?>
      <div class="filter top">
        <div class="filterHead">
          Skills and Categories
        </div>
        <div class="filterOptions">
          <div class="all-categories">
            <?= form_checkbox(array('name' => 'all_categories', 'id' => 'all_categories', 'value' => true, 'checked' => !empty($categoriesFilter['all']))) ?>
            <?= form_label('All Categories', 'all_categories') ?>
            <div class="skills-select<?=(empty($categoriesFilter['all']) ? ' hidden' : '')?>">
              <select class="skills-dropdown" multiple="multiple" name="all_skills[]" data-placeholder="Choose Skills" style="width:170px;">
                <? foreach($skillObject->skillsWithUsers() as $skill): ?>
                  <option value="<?= $skill->id ?>"<?=(empty($skillsFilter['all'][$skill->id]) ? '' : ' selected="selected"') ?> ><?= $skill->name ?></option>
                <? endforeach ?>
              </select>
            </div>
          </div>
          <? foreach ($categories as $category): ?>
            <? if($category->id != 41): //exclude other ?>
              <div class="category-select">
                <?= form_checkbox(array('name' => 'categories['.$category->id.']', 'id' => 'categories['.$category->id.']', 'value' => true, 'class' => 'category-checkbox', 'checked' => !empty($categoriesFilter[$category->id]))) ?>
                <?= form_label($category->name, 'categories['.$category->id.']', array('class' => 'category-label')) ?>
                <div class="skills-select<?=(empty($categoriesFilter[$category->id]) ? ' hidden' : '')?>">
                  <select class="skills-dropdown" multiple="multiple" name="<?= 'skills['.$category->id.'][]' ?>" data-placeholder="Choose Skills" style="width:170px;">
                    <? foreach($this->skill->skillsWithUsers($category->id) as $skill): ?>
                      <option value="<?= $skill->id ?>"<?=(empty($skillsFilter[$category->id][$skill->id]) ? '' : ' selected="selected"') ?> ><?= $skill->name ?></option>
                    <? endforeach ?>
                  </select>
                </div>
              </div>
            <? endif ?>
          <? endforeach ?>
        </div>
      </div>
      <div class="filter">
        <div class="filterOptions">
          <div class="options">
            <?
              $default_low = (empty($filter->min_hourly) ? 0 : $filter->min_hourly);
              $default_high = (empty($filter->max_hourly) ? 200 : $filter->max_hourly);
              $minlbl = ($default_low > 0) ? '$' . $default_low : '$0';
              $maxlbl = ($default_high < 200) ? '$' . $default_high : 'unlimited';
            ?>
            <h3>Hourly Rate</h3>
            <div id="hourly-range" class="value-slider" minval="<?= $default_low ?>" maxval="<?= $default_high ?>"></div>
            <span id="hourly-range-values"><?= $minlbl ?> - <?= $maxlbl ?></span>
            <?= form_hidden('hourly_range', $default_low.','.$default_high) ?>
          </div>
          <h3>Country</h3><br/>
          <div class="countries">
            <select id="countries-list" class="countries-dropdown" multiple="multiple" name="countries[]" data-placeholder="Choose Countries" style="width:170px;">
              <? foreach($countries as $country) : ?>
                <option value="<?= $country->country_id ?>"<?=(empty($countriesFilter[$country->country_id]) ? '' : ' selected="selected"') ?>><?= $country->name ?></option>
              <? endforeach ?>
            </select>
          </div>
          <input type="hidden" name="search-term" value="<?=$filter->search_term ?>" id="search-filter" />
        </div>
      </div>
      <?= form_close() ?>
    </div>
  </div>
</div>