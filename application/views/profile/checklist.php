<? $completeness = $this->auth_user->profile_completeness ?>
<input id="completeness" type="hidden" value="<?= $completeness ?>" />
  <? if ( round($completeness) < 100 ): ?>
    <div class="span-7 progress"><div class="progressFill hide"></div></div>
    <strong class="left header-lg" id="progressLabel">
      Profile Completeness:&nbsp;<?= round($completeness) ?>%&nbsp;
    </strong>
    <div class="span-7 last small">To ensure a higher chance of getting an interview, complete the following:</div>
    <div id="profile-completion-checklist" class="span-7 last">
      <? // this list has a specific order defined in Feature #1073, and only 3 show at a time ?>
      <ul>
        <? if ( !$user->hasCompleted('contact') ): ?>
        <li class="checklist-item"><a href="<?= site_url('users/contactInformation') ?>" id="add-contact-infomation">Add your Contact Information (+10%)</a></li>
        <? endif; ?>
        <? if ( !$user->confirmed ): ?>
        <li class="checklist-item"><a href="#" id="confirm-email">Confirm your email address (+5%)</a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('about') ): ?>
        <li class="checklist-item"><a href="#" id="about" class = "add">Add a description of yourself (+10%)</a></li>
        <? endif; ?>
        <? if (!$user->profileSectionComplete('avatar') ): ?>
        <li class="checklist-item"><a href="#" id="add-avatar">Upload an avatar (+20%)</a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('skills') ): ?>
        <li class="checklist-item"><a href="#" id="skills" class = "add">Add <?= 2 - count($user->skills()) ?> skill<? if(2 - count($user->skills()) != 1): ?>s<? endif ?> (+<?= count($user->skills()) == 0 ? '15' : '5' ?>%)</a></li>
        <? endif; ?>
        <? if ( count($user->skills()) > 0 && !$user->profileSectionComplete('featured_skills') ): ?>
        <li class="checklist-item"><a href="#add-new-featured-skill" id = "featured-skills">Feature a skill (+5%)</a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('employment') ): ?>
        <li class="checklist-item"><a href="#" id="employment" class = "add">Add employment history (+10%)</a></li>
        <? endif; ?>
        <? if ( !$user->profileSectionComplete('education') ): ?>
        <li class="checklist-item"><a href="#" id="education" class = "add">Add education history (+5%)</a></li>
        <? endif; ?>
        <? if (!$user->profileSectionComplete('keyword') ): ?>
        <li class="checklist-item"><a href="#" id="add-keyword">Complete your keyword box (+10%)</a></li>
        <? endif; ?>
        <? if (!$user->profileSectionComplete('hourlyRate') ): ?>
        <li class="checklist-item"><a href="#" id="add-hourly-wage">Set a minimum  hourly rate (+5%)</a></li>
        <? endif; ?>
      </ul>
    </div>
  <? endif ?>
    <a href="<?= site_url('users/addLinkedIn') ?>" id="import-linkedin" title="Update your profile, using your LinkedIn account"><img src="<?= site_url('application/images/linkedin-import.png') ?>" alt="import linkedin profile" /></a>
