<?
  $employments = $user->employments();
  $empty_employment = empty($employments);
?>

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
        <a href="#" class = "icon icon-move-down <?= $sort_order == $numberOfSections?'hidden':'' ?>">Move Down</a>
        <a href="#" class = "icon icon-move-up <?= $sort_order == 1?'hidden':'' ?>">Move Up</a>
        <?= form_hidden('sort_order', $sort_order) ?>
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