<? $completeness = $this->auth_user->profileCompleteness() ?>
<input id="completeness" type="hidden" value="<?= $completeness ?>" />
  <? if ( round($completeness*100,0) < 100 ): ?>
    <div class="span-7 progress"><div class="progressFill hide"></div></div>
    <strong class="left header-lg" id="progressLabel">
      Profile Completeness:&nbsp;<?= round($completeness*100,0) ?>%&nbsp;
    </strong>
    <div class="span-7 small">To ensure a higher chance of getting an interview, complete the following:</div>
    <div id="profile-completion-checklist" class="span-6">
      <? // this list has a specific order defined in Feature #1073, and only 3 show at a time ?>
      <ul>
        <? if ( !$user->hasCompleted('contact') ): ?>
        <li class="add-portfolio-item"><a href="<?= site_url('users/contactInformation') ?>" id="add-contact-infomation">Add your Contact Information (+10%)</a></li>
        <? endif; ?>
        <? if ( !$user->confirmed ): ?>
        <li class="add-portfolio-item"><a href="<?= site_url('') ?>" id="confirm-email">Confirm your email address (+5%)</a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('about') ): ?>
        <li class="add-portfolio-item"><a href="#" id="about" class = "add">Add a description of yourself (+15%)</a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('skills') ): ?>
        <li class="add-portfolio-item"><a href="#" id="skills" class = "add">Add <?= 4 - count($user->skills()) ?> skill<? if(4 - count($user->skills()) != 1): ?>s<? endif ?> (+<?= (4 - count($user->skills())) * 5 ?>%)</a></li>
        <? endif; ?>
        <? if ( count($user->skills()) > 0 && !$user->profileSectionComplete('featured_skills') ): ?>
        <li class="add-portfolio-item"><a href="#" id = "featured-skills">Feature <?= 2 - $user->numberOfFeaturedSkills() ?> skill<? if(2 - count($user->numberOfFeaturedSkills()) != 1): ?>s<? endif ?> (+<?= (2 - $user->numberOfFeaturedSkills())*5 ?>%)</a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('employment') ): ?>
        <li class="add-portfolio-item"><a href="#" id="employment" class = "add">Add <?= 2 - count($user->employments()) ?> employment histor<? if(2 - count($user->employments()) != 1): ?>ies<? else: ?>y<? endif ?> (+<?= (2 - count($user->employments()))*5 ?>%)</a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('education') ): ?>
        <li class="add-portfolio-item"><a href="#" id="education" class = "add">Add <?= 2 - count($user->education()) ?> education histor<? if(2 - count($user->education()) != 1): ?>ies<? else: ?>y<? endif ?> (+<?= (2 - count($user->education()))*5 ?>%)</a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('portfolio') ): ?>
        <li class="add-portfolio-item"><a href="#" id = "add-portfolio">Add <?= 3 - count($user->portfolio()) ?> portfolio item<? if(3 - count($user->portfolio()) != 1): ?>s<? endif ?> (+<?= (3 - count($user->portfolio())) * 5 ?>%)</a></li>
        <? endif; ?>
        <? if ( false and !$user->profileSectionComplete('status') ): ?>
        <li class="add-portfolio-item"><a href="#" id="add-status">Say something in your status(+0%)</a></li>
        <? endif; ?>
        <? if (false and !$user->profileSectionComplete('keyword') ): ?>
        <li class="add-portfolio-item"><a href="#" id="add-keyword">Complete your keyword box (+0%)</a></li>
        <? endif; ?>
      </ul>
    </div>
  <? endif ?>