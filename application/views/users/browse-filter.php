<div class="portalBlock span-6">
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
        <div class="filterOptions">
          <h3>Skills</h3><br/>
          <?= form_hidden('categories[25]', true) ?>
          <select class="skills-dropdown" multiple="multiple" name="<?= 'skills[25][]' ?>" data-placeholder="Choose Skills" style="width:170px;">
            <? foreach($this->skill->skillsWithUsers(25) as $skill): ?>
              <option value="<?= $skill->id ?>"<?=(empty($skillsFilter[25][$skill->id]) ? '' : ' selected="selected"') ?> ><?= $skill->name ?></option>
            <? endforeach ?>
          </select>
          <h3>Country</h3><br/>
          <div class="countries">
            <select id="countries-list" class="countries-dropdown" multiple="multiple" name="countries[]" data-placeholder="Choose Countries" style="width:170px;">
              <? foreach($countries as $country) : ?>
                <option value="<?= $country->country_id ?>"<?=(empty($countriesFilter[$country->country_id]) ? '' : ' selected="selected"') ?>><?= $country->name ?></option>
              <? endforeach ?>
            </select>
          </div>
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
          <input type="hidden" name="search-term" value="<?=$filter->search_term ?>" id="search-filter" />
        </div>
      </div>
      <?= form_close() ?>
    </div>
  </div>
</div>