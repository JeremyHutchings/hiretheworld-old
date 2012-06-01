<div class="portalBlock span-6">
  <div class="portalHeader">
    <h3>Filters</h3>
  </div>
  <div class="portalContent">
  	<div class="filters">

	  	<div class="filter">
	  		<div class="filterHead">
	  			Skills
	  		</div>
	  		<div class="filterOptions">
	  			<input type="checkbox" name="all_categories"><label for="categories_all">All Categories</label><br/>
		      <input type="checkbox" name="categories[25]" class="graphic-design"><label for="categories[25]" style="font-weight:normal">Graphic Design</label><br/>
		      <div class="graphic-skills hidden">
	          <select id="graphicSkills" class="skills-dropdown" multiple="multiple" name="skills[]" data-placeholder="Choose Skills" style="width:170px;">
	            <? foreach($graphicSkills as $skill) : ?>
	              <option value="<?= $skill ?>"><?= $skill ?></option>
	            <? endforeach ?>
	          </select>
	        </div>
		      <input type="checkbox" name="categories[1]" class="websites"><label for="categories[1]" style="font-weight:normal">Websites, IT &amp; Software</label><br/>
		      <div class="website-skills hidden">
	          <select id="webSkills" class="skills-dropdown" multiple="multiple" name="skills[]" data-placeholder="Choose Skills" style="width:170px;">
	            <? foreach($webSkills as $skill) : ?>
	              <option value="<?= $skill ?>"><?= $skill ?></option>
	            <? endforeach ?>
	          </select>
	        </div>
		      <input type="checkbox" name="categories[4]" class="category"><label for="categories[4]" style="font-weight:normal">Writing &amp; Research</label><br/>
		      <input type="checkbox" name="categories[5]" class="category"><label for="categories[5]" style="font-weight:normal">Office &amp; Admin Support</label><br/>
		      <input type="checkbox" name="categories[6]" class="category"><label for="categories[6]" style="font-weight:normal">Video &amp; Multimedia</label><br/>
		      <input type="checkbox" name="categories[8]" class="category"><label for="categories[8]" style="font-weight:normal">Sales &amp; Marketing</label><br/>
		      <input type="checkbox" name="categories[9]" class="category"><label for="categories[9]" style="font-weight:normal">Business, Accounting &amp; Legal</label><br/>
		      <input type="checkbox" name="categories[41]" class="category"><label for="categories[41]" style="font-weight:normal">Other Custom Project</label>
	  		</div>
	  	</div>

	  	<div class="filter">
	  		<div class="filterHead">
	  			Reputation
	  		</div>
	  		<div class="filterOptions">
	  			<div class="ratingsHead">
	  				<h3>Badges</h3><br/>
          	<input type="checkbox" name="htw_approved"><label for="htw_approved">HiretheWorld Approved</label><br/>
	  				<h3>Ratings </h3><a href="#" class="expand">(more)</a><br/>
	  				<span class="stars">
	  					Average
		          <? for( $i=1; $i<=5; $i++ ): ?>
		            <?= form_radio('overall', $i, false, 'class="rating required"') ?>
		          <? endfor ?>
		        </span>
          </div>
          <div class="detailRatings hidden">
		  			<? foreach( $client_ratings as $rating ): ?>
	              <?= $rating->name ?>
	              <? for( $i=1; $i<=5; $i++ ): ?>
	                <?= form_radio('client_rating['.$rating->id.']', $i, set_radio('client_rating['.$rating->id.']', $i), 'class="rating required"') ?>
	              <? endfor ?>
	              <br/>
	          <? endforeach ?>
	        </div>
          <h3>Social Shares</h3>
          <div class="slider">
          	<div id="social" class="value-slider span-4" maxval="100"></div>
          </div>
          <br/>
	  		</div>
	  	</div>

	  	<div class="filter">
	  		<div class="filterHead">
	  			Experience
	  		</div>
	  		<div class="filterOptions">
	  			<h3>Total Earned</h3>
	  			<div class="slider">
          	<div id="earned" class="value-slider span-4" maxval="100"></div><br/>
          </div>
          <h3>Hourly Rate</h3>
          <div class="slider">
          	<div id="rate" class="value-slider span-4" maxval="100"></div><br/>
          </div>
          <h3>Projects Hired</h3>
          <div class="slider">
          	<div id="hired" class="value-slider span-4" maxval="100"></div><br/>
          </div>
          <h3>Contests Won</h3>
          <div class="slider">
          	<div id="won" class="value-slider span-4" maxval="100"></div><br/>
          </div>
	  		</div>
	  	</div>

	  	<div class="filter">
	  		<div class="filterHead">
	  			Location
	  		</div>
	  		<div class="filterOptions">
	  			<h3>Regions</h3><br/>
	  			<input type="checkbox" name="all_regions"><label for="categories_all">All Regions</label><br/>
		      <input type="checkbox" name="north-america"><label for="categories[25]" style="font-weight:normal">North America</label><br/>
		      <input type="checkbox" name="south-america"><label for="categories[25]" style="font-weight:normal">South America</label><br/>
		      <input type="checkbox" name="europe"><label for="categories[25]" style="font-weight:normal">Europe</label><br/>
		      <input type="checkbox" name="asia"><label for="categories[25]" style="font-weight:normal">Asia</label><br/>
		      <input type="checkbox" name="africa"><label for="categories[25]" style="font-weight:normal">Africa</label><br/>
		      <h3>Country</h3><br/>
    			<?= form_dropdown('country', $countries) ?>
	  		</div>
	  	</div>

	  </div>
  </div>
</div>