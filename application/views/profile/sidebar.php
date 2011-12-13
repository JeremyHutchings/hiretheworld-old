<a href="#" class="icon-facebook">Share on Facebook</a>
<a href="#" class="icon-twitter">Share On Twitter</a>
<? if($owns and $edit): ?>
  <a href="<?= site_url('users/profile/'.$user->user_name.'/'.$page.'/true') ?>" class="action span-6 append-bottom">View Your Public Profile</a>
<? elseif( $owns and !$edit): ?>
  <a href="<?= site_url('users/profile/'.$user->user_name.'/'.$page) ?>" class="action span-6 append-bottom">Edit Your Profile</a>
<? else: ?>
  <a href="#" class="action span-6 append-bottom">Invite or Post a Job</a>
<? endif ?>

<? $completeness = $this->auth_user->profileCompleteness() ?>
<input id="completeness" type="hidden" value="<?= $completeness ?>" />
<? if($edit): ?>
  <? if ( round($completeness*100,0) < 100 ): ?>
    <div class="span-7 progress"><div class="progressFill hide"></div></div>
    <strong class="left header-lg" id="progressLabel">
      Profile Completeness:&nbsp;<?= round($completeness*100,0) ?>%&nbsp;
    </strong>
    <div class="span-7 small">To ensure a higher chance of getting an interview, complete the following:</div>
    <div id="profile-completion-checklist" class="span-6">
      <? // this list has a specific order defined in Feature #1073, and only 3 show at a time ?>
      <ul>
        <? if ( !$user->profileSectionComplete('categories') ): ?>
        <li class="add-portfolio-item"><a href="#" id="add-category-in-profile-completeness">Add 1 job category</a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('skills') ): ?>
        <li class="add-portfolio-item"><a href="#" id="add-skill-in-profile-completeness">Add <?= 3 - count($user->skills()) ?> skill<? if(3 - count($user->skills()) != 1): ?>s<? endif ?></a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('employment') ): ?>
        <li class="add-portfolio-item"><a href="#" id="add-employment-in-profile-completeness">Add <?= 2 - count($user->employments()) ?> employment histor<? if(2 - count($user->employments()) != 1): ?>ies<? else: ?>y<? endif ?></a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('education') ): ?>
        <li class="add-portfolio-item"><a href="#" id="add-education-in-profile-completeness">Add 1 education history</a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('availability') ): ?>
        <li class="add-portfolio-item"><a href="#" id="add-availability">Add your availability</a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('title') ): ?>
        <li class="add-portfolio-item"><a href="#" id="add-title">Add your position title</a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('role') ): ?>
        <li class="add-portfolio-item"><a href="#" id="add-primary_role">Add your primary role</a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('about') ): ?>
        <li class="add-portfolio-item"><a href="#" id="add-objective">Add a description of yourself</a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('hourlyRate') ): ?>
        <li class="add-portfolio-item"><a href="#" id="add-hourly_rate">Add your preferred hourly rate</a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('english') ): ?>
        <li class="add-portfolio-item"><a href="#" id="add-english_proficiency">Add your English proficiency</a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('portfolio') ): ?>
        <li class="add-portfolio-item"><a href="<?= site_url('freelancer-profile/'.$this->auth_user->_html->user_name.'/portfolio#add-portfolio-item') ?>">Add <?= 3 - count($user->portfolio()) ?> portfolio item<? if(3 - count($user->portfolio()) != 1): ?>s<? endif ?></a></li>
        <? endif; ?>
        <? if ( !$user->hasCompleted('contact') ): ?>
        <li class="add-portfolio-item"><a href="<?= site_url('users/contactInformation') ?>" id="add-contact-infomation">Add your Contact Information</a></li>
        <? endif; ?>
      </ul>
    </div>
  <? endif ?>
<? endif ?>

<? if($page == 'overview'): ?>
  <? if ( ($this->auth_user->id == $user->id) or ( count($portfolioObject->all($user)) > 0 ) ): ?>
  <div class ="span-7" id = "sidebar-container">
    <div class = "span-7 header-lg header">
      <div class = "prepend-half">Portfolio</div>
    </div>
    <div class="span-7 align-center last">
      <? $portfolio_id = $portfolioObject->featured($user); ?>
      <!-- <ul>
        <li class="portfolioPlaceholder"></li>
        <li class="portfolioPlaceholder"></li>
        <li class="portfolioPlaceholder"></li>
        <li class="portfolioPlaceholder"></li>
      </ul> -->

      <div class = "portfolioFrame center prepend-top">
        <? if($portfolio_id): ?>
          <img src="<?= get_link($this->config->item('container_bucket'),portfolio::$_FILE_THUMB_BUCKET.'/'.$portfolio_id.'.png') ?>"  class="portfolioFeatured" />
        <? endif ?>
      </div>
    </div>
    <div class="span-6 align-right last prepend-third">
      <a href="<?= site_url('freelancer-profile/'.$user->_html->user_name.'/portfolio') ?>">
      <b>View entire Portfolio</b>
      </a>
    </div>
  </div>
  <div class ="span-7 prepend-top" id = "sidebar-container">
    <div class = "span-7 header-lg header">
      <div class = "left15">Feedback &#38; History</div>
    </div>
    <div class="span-7 last left15 prepend-top">
      <? $feedback = $user->feedbackFull() ?>
      <? if(empty($feedback)): ?>
        <div class='span-7 last'>
          This person did not work yet
        </div>
      <? else: ?>
        <div class='span-7 last'>
          <? $feedback = $user->feedbackFull() ?>
          <? foreach ($feedback as $cur): ?>
            <div itemscope="itemscope" itemtype="http://schema.org/AggregateRating" class="span-7 last">
              <div itemprop="name" class="span-3 last"><?= _htmltransform($cur->name) ?></div>
              <div class="span-3 align-right"><?= starRating(round($cur->value)) ?></div>
              <meta itemprop="ratingValue" content="<?= round($cur->value) ?>" />
              <meta itemprop="bestRating" content="5" />
              <meta itemprop="reviewCount" content="<?= round($cur->rating_count) ?>" />
            </div>
          <? endforeach ?>
        </div>
      <? endif ?>
    </div>
    <div class="span-6 align-right last prepend-small append-bottom">
      <a href="<?= site_url('freelancer-profile/'.$user->_html->user_name.'/feedback') ?>">
      <b>View All Feedback &#38; History</b>
      </a>
    </div>

    <div class="span-7 last left15">
        <div class="span-3 last bold">Contests Won</div>
        <div class="span-3 last align-right bold"><?= $dt_user->numberOfTourneysWon() ?></div>
        <hr>
        <div class="span-3 last bold">Jobs Completed</div>
        <div class="span-3 last align-right bold"><?= $fr_user->numberOfAssignments('completed') ?></div>
        <hr>
        <div class="span-3 last">Member Since</div>
        <div class="span-3 last align-right"><?= dateShort($user->registration_date) ?></div>
        <hr>
        <div class="span-3 last">Last Worked</div>
        <div class="span-3 last align-right"><?= dateShort($user->last_active) ?></div>
        <hr>
        <div class="span-3 last">Active Assignments</div>
        <div class="span-3 last align-right"><?= $fr_user->numberOfAssignments('in progress') ?></div>
        <hr>
        <div class="span-3 last">Total Earned</div>
        <div class="span-3 last align-right"><?= money($user->totalEarned()) ?></div>
      </div>
    </div>
  <? endif ?>
<? endif ?>