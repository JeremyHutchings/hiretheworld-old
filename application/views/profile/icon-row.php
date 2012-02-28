<? if($edit): ?>
  <div class="span-10 last align-right icons">
    <span class="relative">
      <div class="arrow-right"></div>
      <div class="span-4 privacy-setting align-left" id="<?= $section_name ?>">
        <div class="span-4 not-last clickable <?= $user->privacyLevel($section_name, $user) == 1 ? 'black':'' ?>" value = "1">Only Me</div>
        <div class="span-4 not-last clickable <?= $user->privacyLevel($section_name, $user) == 2 ? 'black':'' ?>" value = "2">People I Work With</div>
        <div class="span-4 not-last clickable <?= $user->privacyLevel($section_name, $user) == 3 ? 'black':'' ?>" value = "3">HiretheWorld Members</div>
        <div class="span-4 clickable <?= $user->privacyLevel($section_name, $user) == 4 ? 'black':'' ?>" value = "4">Everyone</div>
      </div>
      <a href="#" class="icon icon-profile-lock" id="privacy">Privacy</a>
    </span>
    <a href="#" class="icon icon-move-down <?= $sort_order == $numberOfSections?'hidden':'' ?>">Move Down</a>
    <a href="#" class="icon icon-move-up <?= $sort_order == 1?'hidden':'' ?> ">Move Up</a>
    <?= form_hidden('sort_order', $sort_order) ?>
    <a href="#" class="icon icon-profile-add <?= $addicon ?'':'hidden'?>" id = "add-info">Add</a>
  </div>
<? endif ?>