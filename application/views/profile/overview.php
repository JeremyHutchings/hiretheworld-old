<? 
  $empty_about = strlen($user->_html->about) <= 0;
  $empty_skills = true;
  $employments = $user->employments();
  $empty_employment = empty($employments);
  $educations = $user->education();
  $empty_education = empty($educations);
  $empty_links = true;
?>


<div class="span-15" id = "overview">
  <? //About ?>
  <? if( $edit or (!$empty_about and $user->sectionVisible('about')) ): ?>
  <div class = "span-15 append-bottom" id = "section-container">
    <div class = "span-15">
      <div class = "span-8 last header-lg">About</div>
      <? if( $edit ): ?>
        <div class = "span-7 last align-right">
          <span class = "relative">
            <div class="span-4 privacy-setting align-left" id="about">
              <div class = "span-4 not-last clickable <?= $user->privacyLevel('about', $user) == 1 ? 'black':'' ?>" value = "1">Only Me</div>
              <div class = "span-4 not-last clickable <?= $user->privacyLevel('about', $user) == 2 ? 'black':'' ?>" value = "2">People I Work With</div>
              <div class = "span-4 not-last clickable <?= $user->privacyLevel('about', $user) == 3 ? 'black':'' ?>" value = "3">HiretheWorld Members</div>
              <div class = "span-4 clickable <?= $user->privacyLevel('about', $user) == 4 ? 'black':'' ?>" value = "4">Everyone</div>
            </div>
            <a href="#" class = "icon icon-profile-lock" id="privacy">Privacy</a>
          </span>
          <a href="#" class = "icon icon-move-down">Move Down</a>
          <a href="#" class = "icon icon-move-up">Move Up</a>
          <a href="#" class = "icon icon-profile-edit" id = "edit-info">Edit</a>
        </div>
      <? endif ?>
    </div>
    <hr class = "section-divider">
    <div class = "span-15" id = "sub-section">
      <?= form_hidden('section_name', 'about') ?>
      <? if ( strlen($user->_html->about) > 0 ): ?>
      <div class = "span-15" id = "body">
        <?= nl2br($user->_html->about) ?>
      </div>
      <? elseif ( $edit ): ?>
        <a href="#" class = "add-info" id = "add-info">+Tell the world yourself and why you are great to work with</a>
      <? endif ?>
      
      <? if($edit): ?>
      <div class = "left highlight hidden" id="body-edit">
      </div>
      <? endif ?>
    </div>
  </div>
  <? endif ?>

  <? if( $edit or (!$empty_skills and $user->sectionVisible('skills')) ): ?>
  <? //Skills ?>
  <div class = "span-15 append-bottom" id = "section-container">
    <div class = "span-15">
      <div class = "span-8 last header-lg">Skills</div>
      <? if( $edit ): ?>
        <div class = "span-7 last align-right relative">
          <span class = "relative">
            <div class="span-4 privacy-setting align-left" id="skills">
              <div class = "span-4 not-last clickable <?= $user->privacyLevel('skills', $user) == 1 ? 'black':'' ?>" value = "1">Only Me</div>
              <div class = "span-4 not-last clickable <?= $user->privacyLevel('skills', $user) == 2 ? 'black':'' ?>" value = "2">People I Work With</div>
              <div class = "span-4 not-last clickable <?= $user->privacyLevel('skills', $user) == 3 ? 'black':'' ?>" value = "3">HiretheWorld Members</div>
              <div class = "span-4 clickable <?= $user->privacyLevel('skills', $user) == 4 ? 'black':'' ?>" value = "4">Everyone</div>
            </div>
            <a href="#" class = "icon icon-profile-lock" id="privacy">Privacy</a>
          </span>
          <a href="#" class = "icon icon-move-down">Move Down</a>
          <a href="#" class = "icon icon-move-up">Move Up</a>
          <a href="#" class = "icon icon-profile-add" id = "add-info">Add</a>
        </div>
      <? endif ?>
    </div>
    <hr class = "section-divider">
    <div class = "span-15" id = "sub-section">
      <? if ( false ): ?>
        <?= $user->_html->about ?>
      <? elseif ( $edit ): ?>
        <a href="#" class = "add-info">+Help the world find you when they research for a specific skill set</a>
      <? endif ?>
    </div>
  </div>
  <? endif ?>
  
  <? //Work Experience ?>
  <? if( $edit or (!$empty_employment and $user->sectionVisible('employment')) ): ?>
  <div class = "span-15 append-bottom" id = "section-container">
    <div class = "span-15">
      <div class = "span-8 last header-lg">Work Experience</div>
      <? if( $edit ): ?>
        <div class = "span-7 last align-right relative">
          <span class = "relative">
            <div class="span-4 privacy-setting align-left" id="employment">
              <div class = "span-4 not-last clickable <?= $user->privacyLevel('employment', $user) == 1 ? 'black':'' ?>" value = "1">Only Me</div>
              <div class = "span-4 not-last clickable <?= $user->privacyLevel('employment', $user) == 2 ? 'black':'' ?>" value = "2">People I Work With</div>
              <div class = "span-4 not-last clickable <?= $user->privacyLevel('employment', $user) == 3 ? 'black':'' ?>" value = "3">HiretheWorld Members</div>
              <div class = "span-4 clickable <?= $user->privacyLevel('employment', $user) == 4 ? 'black':'' ?>" value = "4">Everyone</div>
            </div>
            <a href="#" class = "icon icon-profile-lock" id="privacy">Privacy</a>
          </span>
          <a href="#" class = "icon icon-move-down">Move Down</a>
          <a href="#" class = "icon icon-move-up">Move Up</a>
          <a href="#" class = "icon icon-profile-add" id = "add-info">Add</a>
        </div>
      <? endif ?>
    </div>
    <hr class = "section-divider">
    <div class = "span-15" id = "sub-section">
    <?= form_hidden('section_name', 'employment') ?>
      <? if( $edit ): ?>
        <div class = "span-15 highlight hidden" id = "body-add">
        </div>
      <? endif ?>
      <? if( !empty($employments) ): ?>
        <? $prepend = '' ?>
        <? foreach($employments as $employment): $employment = $employmentObject->load($employment) ?>
          <?= $prepend ?>
          <div class="span-15" id = "body">
            <?= form_hidden('field_id', $employment->id) ?>
            <div class="span-9" id = "position"><strong><?= $employment->_html->position ?></strong></div>
            <div class="span-6 align-right last">
              <?= dateShort($employment->start_date) ?>
              &nbsp;-&nbsp;
              <?= ($employment->end_date)?dateShort($employment->end_date):'Present' ?>
              <? if($edit): ?>
              <a href = "#" class = "icon icon-profile-edit">Edit</a>
              <? endif ?>
            </div>
            <div class="span-15 last" id = "position"><?= $employment->_html->company ?></div>
            <div class="span-14 last prepend-top1"><?= nl2br($employment->_html->description) ?></div>
          </div>
          <? if( $edit ): ?>
          <div class = "span-15 highlight hidden" id = "body-edit">
          </div>
          <? endif ?>
          <? $prepend = '<div class="span-15">&nbsp</div>' ?>
        <? endforeach ?>
      <? elseif( $edit ): ?>
        <a href = "#" class="add-info" id = "add-info">+Show off your previous positions you've held. All work done on Hiretheworld will be listed in Feedback &#38; History</a>
       <? endif ?>
    </div>
  </div>
  <? endif ?>
  
  <? //Education ?>
  <? if( $edit or (!$empty_education and $user->sectionVisible('education')) ): ?>
  <div class = "span-15 append-bottom" id = "section-container">
    <div class = "span-15">
      <div class = "span-8 last header-lg">Education</div>
      <? if( $edit ): ?>
        <div class = "span-7 last align-right relative">
          <span class = "relative">
            <div class="span-4 privacy-setting align-left" id="education">
              <div class = "span-4 not-last clickable <?= $user->privacyLevel('education', $user) == 1 ? 'black':'' ?>" value = "1">Only Me</div>
              <div class = "span-4 not-last clickable <?= $user->privacyLevel('education', $user) == 2 ? 'black':'' ?>" value = "2">People I Work With</div>
              <div class = "span-4 not-last clickable <?= $user->privacyLevel('education', $user) == 3 ? 'black':'' ?>" value = "3">HiretheWorld Members</div>
              <div class = "span-4 clickable <?= $user->privacyLevel('education', $user) == 4 ? 'black':'' ?>" value = "4">Everyone</div>
            </div>
            <a href="#" class = "icon icon-profile-lock" id="privacy">Privacy</a>
          </span>
          <a href="#" class = "icon icon-move-down">Move Down</a>
          <a href="#" class = "icon icon-move-up">Move Up</a>
          <a href="#" class = "icon icon-profile-add" id = "add-info">Add</a>
        </div>
      <? endif ?>
    </div>
    <hr class = "section-divider">
    <div class = "span-15" id = "sub-section">
    <?= form_hidden('section_name', 'education') ?>
      <? if( $edit ): ?>
        <div class = "span-15 highlight hidden" id = "body-add">
        </div>
      <? endif ?>
      <? if( $educations ): ?>
        <? $prepend = '' ?>
        <? foreach($educations as $education): $education = $educationObject->load($education) ?>
          <?= $prepend ?>
          <div class="span-15" id = "body">
            <?= form_hidden('field_id', $education->id) ?>
            <div class="span-9" id = "position"><strong><?= $education->_html->school ?></strong></div>
            <div class="span-6 align-right last">
                <?= dateShort($education->start_date) ?>
                &nbsp;-&nbsp;
                <?= ($education->end_date)?dateShort($education->end_date):'Present' ?>
                <? if($edit): ?>
                <a href = "#" class = "icon icon-profile-edit">Edit</a>
                <? endif ?>
            </div>
            <div class="span-15 last" id = "position"><?= $education->_html->area_of_study ?>,&nbsp;<?= $education->_html->degree ?></div>
            <div class="span-14 last prepend-top1"><?= nl2br($education->_html->description) ?></div>
          </div>
          <? if( $edit ): ?>
          <div class = "span-15 highlight hidden" id = "body-edit">
          </div>
          <? endif ?>
          <? $prepend = '<div class="span-15">&nbsp</div>' ?>
        <? endforeach ?>
      <? elseif( $edit ): ?>
        <a href="#" class="add-info" id = "add-info">+Show the world any formal training, certificates or degress you've received</a>
      <? endif ?>
    </div>
  </div>
  <? endif ?>


  <? //User links ?>
  <? if( $edit or (!$empty_links and $user->sectionVisible('about')) ): ?>
  <div class = "span-15 append-bottom" id = "section-container">
    <div class = "span-15">
      <div class = "span-8 last header-lg">Contact Information</div>
      <? if( $edit ): ?>
        <div class = "span-7 last align-right relative">
          <span class = "relative">
            <div class="span-4 privacy-setting align-left" id="links">
              <div class = "span-4 not-last clickable" value = "1">Only Me</div>
              <div class = "span-4 not-last clickable" value = "2">People I Work With</div>
              <div class = "span-4 not-last clickable" value = "3">HiretheWorld Members</div>
              <div class = "span-4 clickable" value = "4">Everyone</div>
            </div>
            <a href="#" class = "icon icon-profile-lock" id="privacy">Privacy</a>
          </span>
          <a href="#" class = "icon icon-move-down">Move Down</a>
          <a href="#" class = "icon icon-move-up">Move Up</a>
          <a href="#" class = "icon icon-profile-add" id = "add-info">Add</a>
        </div>
      <? endif ?>
    </div>
    <hr class = "section-divider">
    <div class = "span-15" id = "sub-section">
    <? if( !empty($user_links) ): ?>
      <? $prepend = '' ?>
      <? foreach ($users_links as $link): ?>
        <div class="span-15 last <?= $prepend ?>">
          <div class="span-5"><?= $link->link_name ?></div>
          <div class="span-10 last">
            <a href = "<?= correct_url($link['url']) ?>"><?= $link->link_name ?></a>
          </div>
        </div>
        <? $prepend = 'prepend-top' ?>
      <? endforeach ?>
    <? elseif($edit): ?>
      <a href="#" class="add-info">+Share your contact information</a>
    <? endif ?>
    </div>
  </div>
  <? endif ?>

</div>