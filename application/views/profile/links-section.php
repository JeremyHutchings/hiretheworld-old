<?
  $empty_links = true;
?>

<? if( $edit or (!$empty_links and $user->sectionVisible('about')) ): ?>
<div class = "span-15 append-bottom" id = "section-container">
  <div class = "span-15">
    <div class = "span-8 last header-lg">Contact Information</div>
    <? if( $edit ): ?>
      <div class = "span-7 last align-right relative">
        <span class = "relative">
          <div class="span-4 privacy-setting align-left" id="links">
            <div class = "span-4 not-last clickable <?= $user->privacyLevel('links', $user) == 1 ? 'black':'' ?>" value = "1">Only Me</div>
            <div class = "span-4 not-last clickable <?= $user->privacyLevel('links', $user) == 2 ? 'black':'' ?>" value = "2">People I Work With</div>
            <div class = "span-4 not-last clickable <?= $user->privacyLevel('links', $user) == 3 ? 'black':'' ?>" value = "3">HiretheWorld Members</div>
            <div class = "span-4 clickable <?= $user->privacyLevel('links', $user) == 4 ? 'black':'' ?>" value = "4">Everyone</div>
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
  <?= form_hidden('section_name', 'links') ?>
  <? if( $edit ): ?>
    <div class = "span-15 highlight hidden" id = "body-add">
    </div>
  <? endif ?>
  <? if( !empty($user_links) ): ?>
    <? $prepend = '' ?>
    <? foreach ($users_links as $link): ?>
      <div class="span-15 last <?= $prepend ?>">
        <div class="span-5"><?= $link->link_name ?></div>
        <div class="span-10 last">
          <a href = "<?= correct_url($link['url']) ?>"><?= $link->link_name ?></a>
        </div>
      </div>
      <? if( $edit ): ?>
        <div class = "span-15 highlight hidden" id = "body-edit">
        </div>
      <? endif ?>
      <? $prepend = 'prepend-top' ?>
    <? endforeach ?>
  <? elseif($edit): ?>
    <a href="#" id="add-info" class="add-info">+Share your contact information</a>
  <? endif ?>
  </div>
</div>
<? endif ?>