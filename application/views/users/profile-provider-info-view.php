<? // FREELANCER PERSONAL INFO ?>
<div id="profileTop" class="span-24 append-bottom">
  
  <? $editable = 'uneditable'; // Used for setting the css so hover does nothing when user cannot edit anything
     if( $this->auth_user->id == $user->id ):
       $editable = 'editable';
     endif ?>
  
  <? if( $edit ): ?>
    <div class="span-24 infoEdit align-right  append-bottom">
      <a href="<?= HTW.'users/contactInformation' ?>" class="action">
        <img src="<?= HTW.'application/images/icon/CTA-edit-icon.png' ?>" />&nbsp;edit your personal information
      </a>
      <a href="<?= HTW.'users/changePassword' ?>" class="action">
        <img src="<?= HTW.'application/images/icon/CTA-edit-icon.png' ?>" />&nbsp;change your password
      </a>
    </div>
  <? endif ?>

  <div class="span-3">
    <div class="span-3 approval-profile-box" id="profile-edit">
      <? if( $edit ): ?>
        <a href="<?= HTW.'users/changeAvatar' ?>" id="edit-avatar">
      <? endif ?>
      <img src="<?= $user->avatar() ?>" alt="<?= $user->displayName() ?>" />
      <? if ($user->htwApproved()): ?>
        <img src="<?= $user->htwApprovedBadge()->url(); ?>" class="approval_badge"/>
        <span class="approval_badge_tooltip"><?= $user->htwApprovedBadge()->description ?></span>
      <? endif ?>
      <? if( $edit ): ?>
        </a>
      <? endif ?>
    </div>
    <? if( $edit ): ?>
      <a href="<?= HTW.'users/changeAvatar' ?>" id="edit-avatar">[change avatar]</a>
    <? endif ?>
  </div>
  <div class="span-21">
    <div class="span-15 profileNameTitle">
      <span class="profileName"><?= $user->displayName(); if (isset($user->title)): echo ','; endif ?></span>
      
      <div id="view_title" class="profile-provider-<?=$editable?>">
        <a href="#" class="profile-provider-editable-button" id="edit-title">
          <img src="<?= HTW.'application/images/icon/CTA-edit-icon.png' ?>" alt="edit" />
        </a>
        <span class="profileTitle" id="title_text"><?= $user->title ?></span>
        <?= form_textarea(array("name"=>"title","id"=>"title_edit_box","style"=>"resize: none","value"=>"Enter your new position title here...")); ?>
        <a href="#" class="profile-provider-button left" id="cancel-title">Cancel</a>
        <a href="#" class="profile-provider-button" id="save-title">Save</a>
      </div>
      
      <? if( $edit ): ?>
        <? if( $user->show_name ): ?>
          <a href="<?= site_url('users/toggleName') ?>" class="help" title="Hide your full name from search results, email notifications, profiles etc.">[hide legal name]</a>
        <? else: ?>
          <a href="<?= site_url('users/toggleName') ?>" class="help" title="Show your full name in search results, email notifications, profiles etc.">[show legal name]</a>
        <? endif ?>
      <? endif ?>
    </div>
    <? if(!isNull($user->address()->country()->name)): ?>
      <div id="view_location" class="span-11 last right align-right profile-provider-<?=$editable?>">
        <div class="span-11" id="location_text"> <? // The things here are in reverse order so it would float to the right correctly ?>
          <div class="right">&nbsp;<img id="flag" onerror="this.style.display = 'none'" src="<?= HTW.'application/images/flags/'.$user->address()->country()->flag() ?>" alt="flag of <?= $user->address()->country()->name ?>" title="<?= $user->address()->country()->name ?>" /></div>
          <div class="right" id="location_country_name"><?= $user->address()->country()->name ?></div>
          <div class="right"><strong>Location:</strong>&nbsp;</div>
        </div>
      <? if( $edit ): ?>
      <a href="#" class="profile-provider-editable-button" id="edit-location">
        <img src="<?= HTW.'application/images/icon/CTA-edit-icon.png' ?>" alt="edit" />
      </a>
      <?= form_dropdown('country_id',$countries,$this->auth_user->address()->country_id,'id="location_edit_box"') ?>
      <a href="#" class="profile-provider-button" id="save-location">Save</a>
      <a href="#" class="profile-provider-button" id="cancel-location">Cancel</a>
      <? endif ?>
      </div>
    <? endif ?>
    <? // uncommented if statement below to allow preferences to show, regardless if user is freelancer or not ?>
    <? // if( $user->isInterestedIn('freelance') ): ?>
    <div id="view_objective" class="span-21 last profile-provider-<?=$editable?>">
      <a href="#" class="profile-provider-editable-button" id="edit-objective">
        <img src="<?= HTW.'application/images/icon/CTA-edit-icon.png' ?>" alt="edit" />
      </a>
      <span class="header-sm" id="objective_text"><?= $user->description ?></span>
      <?= form_textarea(array("name"=>"objective","id"=>"objective_edit_box","style"=>"resize: none","value"=>"Enter your new objective here...","maxlength"=>"200")); ?>
      <span class="span-15 left" id="objective_caption">You have 200 characters remaining.</span>
      <a href="#" class="profile-provider-button left" id="cancel-objective">Cancel</a>
      <a href="#" class="profile-provider-button" id="save-objective">Save</a>
    </div>
    <dl id="fact-list" class="span-24 prepend-top append-bottom last">
      <div id="view_primary_role" class="profile-provider-<?=$editable?>">
        <div id="primary_role_content" class="profile-provider-editable-content">
          <dt>Primary Role:</dt>
          <dd id="primary_role_text"><?= $user->role()->name ?></dd>
        </div> 
        <? if( $edit ): ?>
        <a href="#" class="profile-provider-editable-button" id="edit-primary_role">
          <img src="<?= HTW.'application/images/icon/CTA-edit-icon.png' ?>" alt="edit" />
        </a>
        <a href="#" class="profile-provider-button left" id="cancel-primary_role">Cancel</a>
        <a href="#" class="profile-provider-button left" id="save-primary_role">Save</a>
        <?= form_dropdown('role_id',$roles,$user->role_id,'id="primary_role_edit_box"') ?>
        <? endif ?>
      </div>
      <div id="view_availability" class="profile-provider-<?=$editable?>">
        <div id="availability_content" class="profile-provider-editable-content">
          <dt>Availability:</dt>
          <dd id="availability_text"><?= format_number($user->availability,2) ?> hrs / week</dd>
       </div>
       <? if( $edit ): ?>
       <a href="#" class="profile-provider-editable-button" id="edit-availability">
         <img src="<?= HTW.'application/images/icon/CTA-edit-icon.png' ?>" alt="edit" />
       </a>
       <?= form_input(array('name' => 'availability_hours', 'value' => format_number($user->availability,2), 'id' => 'availability_edit_box')) ?>
       <a href="#" class="profile-provider-button left" id="cancel-availability">Cancel</a>
       <a href="#" class="profile-provider-button left" id="save-availability">Save</a>
       <div id="availability_caption"> hrs / week</div>
       <? endif ?>
      </div>
      <div id="view_hourly_rate" class="profile-provider-<?=$editable?>">
        <div id="hourly_rate_content" class="profile-provider-editable-content">
          <dt>Preferred Hourly Rate:</dt>
          <dd id="hourly_rate_text">$<?= format_number($user->hourly_rate,2) ?> USD</dd>
        </div>
        <? if( $edit ): ?>
        <a href="#" class="profile-provider-editable-button" id="edit-hourly_rate">
          <img src="<?= HTW.'application/images/icon/CTA-edit-icon.png' ?>" alt="edit" />
        </a>
        <?= form_input(array('name' => 'hourly_rate', 'value' => format_number($user->hourly_rate,2), 'id' => 'hourly_rate_edit_box')) ?>
        <div id="hourly_rate_caption"> USD</div>
        <a href="#" class="profile-provider-button left" id="cancel-hourly_rate">Cancel</a>
        <a href="#" class="profile-provider-button left" id="save-hourly_rate">Save</a>
        <? endif ?>
      </div>
      <div id="view_english_proficiency" class="profile-provider-<?=$editable?>">
        <div id="english_proficiency_content" class="profile-provider-editable-content">
          <dt>English Proficiency:</dt>
          <dd id="english_proficiency_text"><?= $fr_user->displayEnglishLevel() ?></dd>
        </div>
        <? if( $edit ): ?>
        <a href="#" class="profile-provider-editable-button" id="edit-english_proficiency">
          <img src="<?= HTW.'application/images/icon/CTA-edit-icon.png' ?>" alt="edit" />
        </a>
        <?= form_dropdown('english_proficiency',fr_user::$_ENGLISH_LEVEL['values'],$user->english_lvl,'id = "english_proficiency_edit_box"') ?>
        <a href="#" class="profile-provider-button left" id="cancel-english_proficiency">Cancel</a>
        <a href="#" class="profile-provider-button left" id="save-english_proficiency">Save</a>
        <? endif ?>
      </div>
    </dl>
    <? // endif ?>
  </div>
</div>
