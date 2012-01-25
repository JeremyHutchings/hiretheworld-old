<?
  $empty_about = strlen($user->_html->about) <= 0;
  $empty_skills = true;
?>
<? if( $edit or (!$empty_about and $user->sectionVisible('about'))): ?>
  <div class="span-15 append-bottom about" id = "section-container">
    <h3 class="span-4 header-lg">About</h3>

    <? if($edit): ?>
      <div class="span-10 last align-right icons">
        <span class="relative">
          <div class="arrow-right"></div>
          <div class="span-4 privacy-setting align-left" id="about">
            <div class="span-4 not-last clickable <?= $user->privacyLevel('about', $user) == 1 ? 'black':'' ?>" value = "1">Only Me</div>
            <div class="span-4 not-last clickable <?= $user->privacyLevel('about', $user) == 2 ? 'black':'' ?>" value = "2">People I Work With</div>
            <div class="span-4 not-last clickable <?= $user->privacyLevel('about', $user) == 3 ? 'black':'' ?>" value = "3">HiretheWorld Members</div>
            <div class="span-4 clickable <?= $user->privacyLevel('about', $user) == 4 ? 'black':'' ?>" value = "4">Everyone</div>
          </div>
          <a href="#" class="icon icon-profile-lock" id="privacy">Privacy</a>
        </span>
        <a href="#" class="icon icon-move-down <?= $sort_order == $numberOfSections?'hidden':'' ?>">Move Down</a>
        <a href="#" class="icon icon-move-up <?= $sort_order == 1?'hidden':'' ?> ">Move Up</a>
        <?= form_hidden('sort_order', $sort_order) ?>
        <a href="#" class="icon icon-profile-add <?=empty($user->about)?'':'hidden'?>" id = "edit-info">Add</a>
      </div>
    <? endif ?>

    <hr class="section-divider">
    <div class="span-15" id = "sub-section">
      <?= form_hidden('section_name', 'about', 'class="about"') ?>
      <? if($edit): ?><div class="left highlight hidden" id="body-add"></div><? endif ?>
      <? if (!$empty_about): ?>
      <div class="span-15" id = "body">
        <? if($edit): ?>
          <a href="#" class="icon icon-profile-edit right" id = "edit-info">Edit</a>
        <? endif ?>
        <?= nl2br($user->_html->about) ?>
      </div>
      <? endif ?>
      <? if($edit): ?><div class="left highlight hidden" id="body-edit"></div><? endif ?>
      <? if($edit): ?><div id="add-message" <?= !$empty_about ? 'class="hidden"' : ''?> ><?= $this->load->view('profile/about-message'); ?></div><? endif ?>
    </div>
  </div>
<? endif ?>