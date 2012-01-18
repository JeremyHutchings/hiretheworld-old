<?
  $educations = $user->education();
  $empty_education = empty($educations);
?>

<? if( $edit or (!$empty_education and $user->sectionVisible('education')) ): ?>
<div class = "span-15 append-bottom education" id = "section-container">
  <div class = "span-15">
    <div class = "span-8 last header-lg">Education</div>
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
          <div class="span-15 last prepend-top1"><?= nl2br($education->_html->description) ?></div>
        </div>
        <? if( $edit ): ?>
        <div class = "span-15 highlight hidden" id = "body-edit">
        </div>
        <? endif ?>
        <? $prepend = '<div class="span-15 breaker">&nbsp</div>' ?>
      <? endforeach ?>
    <? endif ?>
    <? if ( $edit ): ?>
    <div id="education-message" <?= !$empty_education ? 'class="hidden"' : ''?> >
      <?= $this->load->view('profile/education-message'); ?>
    </div>
    <? endif ?>
  </div>
  <? if( $edit ): ?>
      <div class = "span-15 last align-right relative">
        <span class = "relative">
          <div class = "arrow-right"></div>
          <div class="span-4 privacy-setting align-left" id="education">
            <div class = "span-4 not-last clickable <?= $user->privacyLevel('education', $user) == 1 ? 'black':'' ?>" value = "1">Only Me</div>
            <div class = "span-4 not-last clickable <?= $user->privacyLevel('education', $user) == 2 ? 'black':'' ?>" value = "2">People I Work With</div>
            <div class = "span-4 not-last clickable <?= $user->privacyLevel('education', $user) == 3 ? 'black':'' ?>" value = "3">HiretheWorld Members</div>
            <div class = "span-4 clickable <?= $user->privacyLevel('education', $user) == 4 ? 'black':'' ?>" value = "4">Everyone</div>
          </div>
          <a href="#" class = "icon icon-profile-lock" id="privacy">Privacy</a>
        </span>
        <a href="#" class = "icon icon-move-down <?= $sort_order == $numberOfSections?'hidden':'' ?>">Move Down</a>
        <a href="#" class = "icon icon-move-up <?= $sort_order == 1?'hidden':'' ?>">Move Up</a>
        <?= form_hidden('sort_order', $sort_order) ?>
        <a href="#" class = "icon icon-profile-add" id = "add-info">Add</a>
      </div>
    <? endif ?>
</div>
<? endif ?>