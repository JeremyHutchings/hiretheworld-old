<div class="portalBlock span-6">
	<? $categoriesFilter = json_decode($filter->categories, true) ?>
	<? $skillsFilter = json_decode($filter->skills, true) ?>
	<? $countriesFilter = json_decode($filter->countries, true) ?>
	<? var_dump($categoriesFilter); ?>
	<br/>
	<? var_dump($skillsFilter); ?>
	<br/>
	<? var_dump($countriesFilter); ?>
  <div class="portalHeader">
    <h3>Filters</h3>
  </div>
  <div class="portalContent">
  	<div class="filters">
  		<?= form_open('#',array('class' => 'filter-form')) ?>
	  	<div class="filter top">
	  		<div class="filterHead">
	  			Skills and Categories
	  		</div>
	  		<div class="filterOptions">
	  			<div class="all-categories">
		  			<?= form_checkbox('all_categories', true, !empty($categoriesFilter['all'])) ?>
		  			<?= form_label('All Categories', 'all-categories') ?>
		  			<div class="skills-select<?=(empty($categoriesFilter['all']) ? ' hidden' : '')?>">
		          <select class="skills-dropdown" multiple="multiple" name="all_skills[]" data-placeholder="Choose Skills" style="width:170px;">
		            <? foreach($skillObject->all() as $skill): ?>
		              <option value="<?= $skill->id ?>"><?= $skill->name ?></option>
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
			            <? foreach($this->skill->categorySkills($category->id, false) as $skill): ?>
			              <option value="<?= $skill->id ?>"><?= $skill->name ?></option>
			            <? endforeach ?>
			          </select>
			        </div>
			      </div>
	  			<? endforeach ?>
	  		</div>
	  	</div>

	  	<div class="filter">
	  		<div class="filterHead up">
	  			More Options
	  		</div>
	  		<div class="filterOptions hidden">
	  			<div class="ratingsHead">
	  				<h3>Rating</h3>
	  				<span class="stars">
		          <? for( $i=1; $i<=5; $i++ ): ?>
		            <?= form_radio('rating', $i, false, 'class="rating"') ?>
		          <? endfor ?>
		        </span>
          </div>
    			<div class="options">
            <?
              $default_low = 0;
              $default_high = 200;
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
	            <? foreach($countries as $id => $country) : ?>
	              <option value="<?= $id ?>"><?= $country ?></option>
	            <? endforeach ?>
	          </select>
	        </div>
	  		</div>
	  	</div>
	  	<?= form_close() ?>
	  </div>
  </div>
</div>