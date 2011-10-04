<? // FREELANCER PERSONAL INFO ?>
<div id="profileTop" class="span-24" itemscope="itemscope" itemtype="http://schema.org/Person">

  <? $editable = 'uneditable'; // Used for setting the css so hover does nothing when user cannot edit anything
     if( $this->auth_user->id == $user->id ):
       $editable = 'editable';
     endif ?>

  <? if( $edit ): ?>
    <div class="span-24 infoEdit align-right  append-bottom">
      <a href="<?= site_url('users/contactInformation') ?>" class="action">
        <img src="<?= site_url('application/images/icon/CTA-edit-icon.png') ?>" />&nbsp;edit your personal information
      </a>
      <a href="<?= site_url('users/changePassword') ?>" class="action">
        <img src="<?= site_url('application/images/icon/CTA-edit-icon.png') ?>" />&nbsp;change your password
      </a>
    </div>
  <? endif ?>

  <div class="span-3">
    <div class="span-3 approval-profile-box" id="profile-edit">
      <? if( $edit ): ?>
        <a href="<?= site_url('users/changeAvatar') ?>" id="edit-avatar">
      <? endif ?>
      <img class="avatar" itemprop="image" src="<?= $user->avatar() ?>" alt="<?= $user->_html->displayName() ?>" />
      <? $badge = $user->htwApproved(); ?>
      <? if ($badge): ?>
        <img src="<?= $badge->url(); ?>" class="approval_badge"/>
        <span class="approval_badge_tooltip"><?= $badge->_html->description ?></span>
      <? endif ?>
      <? if( $edit ): ?>
        </a>
      <? endif ?>
    </div>
    <? if( $edit ): ?>
      <a href="<?= site_url('users/changeAvatar') ?>" id="edit-avatar">[change avatar]</a>
    <? endif ?>
  </div>
  <div class="span-21 last">
    <div class="span-15 profileNameTitle">
      <span class="profileName" itemprop="name"><?= $user->_html->displayName() ?></span>
      <? if( $edit ): ?>
        <? if( $user->show_name ): ?>
          <a href="<?= site_url('users/toggleName') ?>" class="help" title="Hide your full name from search results, email notifications, profiles etc.">[hide legal name]</a>
        <? else: ?>
          <a href="<?= site_url('users/toggleName') ?>" class="help" title="Show your full name in search results, email notifications, profiles etc.">[show legal name]</a>
        <? endif ?>
      <? endif ?>
      <? if ($users_links):
          echo '<br /><span class="quiet">Find me on the web:</span>&nbsp;';
          foreach ($users_links as $link):
            if ($link['about_me'] == 1):
              $rel = 'rel="me"';
            else:
              $rel = '';
            endif;?>
            <a <?= $rel ?> href="<?= correct_url($link['url']) ?>"><?= $link['link_name'] ?></a>&nbsp;<? endforeach ?>
      <? endif ?>
    </div>

    <div class="span-6 profileLocation last align-right">
      <? if(!isNull($user->address()->country()->name)): ?>
      <strong>Location:</strong>&nbsp;
      <span itemprop="nationality" itemscope="itemscope" itemtype="Country"><span itemprop="name"><?= $user->address()->country()->_html->name ?></span>
      <img itemprop="image" class="flag" onerror="this.style.display = 'none'" src="<?= site_url('application/images/flags/'.$user->address()->country()->_html->flag()) ?>" alt="flag of <?= $user->address()->country()->_html->name ?>" title="<?= $user->address()->country()->_html->name ?>" /></span>
      <? endif ?>
    </div>

    <form id="freelancer_profile_form" action="<?= HTW.'users/setFreelancerProfile' ?>" method="post">
      <div id="view_title" class="span-21 last profile-provider-<?=$editable?>">
        <a href="#" class="profile-provider-editable-button" id="edit-title">
          <img src="<?= HTW.'application/images/icon/CTA-edit-icon.png' ?>" alt="edit" />
        </a>
        <div class="span-20">
          <span class="profileTitle" id="title_text">
            <? if ( strlen($user->_html->title) > 0 ): ?>
              <?= $user->_html->title ?>
            <? elseif ( $user->id != $this->auth_user->id ): ?>
              &nbsp;
            <? else: ?>
              <i>Enter your position title here...</i>
            <? endif ?>
          </span>
        </div>
          <?= form_textarea(array("name"=>"title","id"=>"title_edit_box",'class'=>'span-15',"style"=>"resize: none","value"=>$user->title,"maxlength"=>"75")); ?>
          <a href="#" class="profile-provider-button left" id="save-title">Save</a>
          <a href="#" class="profile-provider-button" id="cancel-title">Cancel</a>
          <span class="span-15 left" id="title_caption">You have 75 characters remaining.</span>
      </div>
      <? // uncommented if statement below to allow preferences to show, regardless if user is freelancer or not ?>
      <? // if( $user->isInterestedIn('freelance') ): ?>
      <div id="view_objective" class="span-21 last profile-provider-<?=$editable?>">
        <a href="#" class="profile-provider-editable-button" id="edit-objective">
          <img src="<?= site_url('application/images/icon/CTA-edit-icon.png') ?>" alt="edit" />
        </a>
        <div class="span-21">
          <span itemprop="description" class="header-sm span-20" id="objective_text">
            <? if ( strlen($user->_html->description) > 0 ): ?>
              <?= $user->_html->description ?>
            <? elseif ( $user->id != $this->auth_user->id ): ?>
              &nbsp;
            <? else: ?>
              <i>Enter your new description here...</i>
            <? endif ?>
          </span>
        </div>
          <?= form_textarea(array("name"=>"description","id"=>"objective_edit_box","style"=>"resize: none","value"=>$user->description,"maxlength"=>"200")); ?>
          <span class="span-15 left" id="objective_caption">You have 200 characters remaining.</span>
          <a href="#" class="profile-provider-button" id="cancel-objective">Cancel</a>
          <a href="#" class="profile-provider-button left" id="save-objective">Save</a>
      </div>
      <dl id="fact-list" class="span-21 last">
        <div id="view_primary_role" class="profile-provider-<?=$editable?>">
          <div id="primary_role_content" class="profile-provider-editable-content">
            <dt>Primary Role:</dt>
            <dd itemprop="jobTitle" id="primary_role_text">
              <? if ( strlen($user->role()->_html->name) > 0 ): ?>
                <?= $user->role()->_html->name ?>
              <? elseif ( $user->id != $this->auth_user->id ): ?>
                &nbsp;
              <? else: ?>
                <i>Enter your <br />primary role here...</i>
              <? endif ?>
            </dd>
          </div>
          <? if( $edit ): ?>
            <a href="#" class="profile-provider-editable-button" id="edit-primary_role">
              <img src="<?= site_url('application/images/icon/CTA-edit-icon.png') ?>" alt="edit" />
            </a>
              <a href="#" class="profile-provider-button left" id="save-primary_role">Save</a>
              <a href="#" class="profile-provider-button left" id="cancel-primary_role">Cancel</a>
              <?= form_dropdown('role_id',$roles,$user->role_id,'id="primary_role_edit_box"') ?>
          <? endif ?>
        </div>
        <div id="view_availability" class="profile-provider-<?=$editable?>">
          <div id="availability_content" class="profile-provider-editable-content">
            <dt>Availability:</dt>
            <dd id="availability_text">
              <? if ( strlen(format_number($user->availability,2)) > 0 ): ?>
                <?= format_number($user->availability,2) ?> hrs / week
              <? elseif ( $user->id != $this->auth_user->id ): ?>
                &nbsp;
              <? else: ?>
                <i>Enter your <br />availability here...</i>
              <? endif ?>
            </dd>
          </div>
         <? if( $edit ): ?>
            <a href="#" class="profile-provider-editable-button" id="edit-availability">
             <img src="<?= site_url('application/images/icon/CTA-edit-icon.png') ?>" alt="edit" />
           </a>
             <?= 
             
              form_input(array('name' => 'availability', 'value' => format_number($user->availability,2), 'id' => 'availability_edit_box')).
              form_label('hrs / week', 'availability_edit_box', array('id' => 'availability_caption'))
              
             ?>
             <a href="#" class="profile-provider-button left" id="save-availability">Save</a>
             <a href="#" class="profile-provider-button left" id="cancel-availability">Cancel</a>
         <? endif ?>
        </div>
        <div id="view_hourly_rate" class="profile-provider-<?=$editable?>">
          <div id="hourly_rate_content" class="profile-provider-editable-content">
            <dt>Preferred Hourly Rate:</dt>
            <dd id="hourly_rate_text">
              <? if ( strlen(format_number($user->hourly_rate,2)) > 0 ): ?>
                $<?= format_number($user->hourly_rate,2) ?> USD
              <? elseif ( $user->id != $this->auth_user->id ): ?>
                &nbsp;
              <? else: ?>
                <i>Enter your <br />hourly rate here...</i>
              <? endif ?>
            </dd>
          </div>
          <? if( $edit ): ?>
            <a href="#" class="profile-provider-editable-button" id="edit-hourly_rate">
              <img src="<?= site_url('application/images/icon/CTA-edit-icon.png') ?>" alt="edit" />
            </a>
              <?=
              
                form_input(array('name' => 'hourly_rate', 'value' => format_number($user->hourly_rate,2), 'id' => 'hourly_rate_edit_box')).
                form_label('USD', 'hourly_rate_edit_box', array('id' => 'hourly_rate_caption'))

              ?>
              <a href="#" class="profile-provider-button left" id="save-hourly_rate">Save</a>
              <a href="#" class="profile-provider-button left" id="cancel-hourly_rate">Cancel</a>
          <? endif ?>
        </div>
        <div id="view_english_proficiency" class="profile-provider-<?=$editable?>">
          <div id="english_proficiency_content" class="profile-provider-editable-content">
            <dt>English Proficiency:</dt>
            <dd id="english_proficiency_text"><?= $fr_user->displayEnglishLevel() ?></dd>
          </div>
          <? if( $edit ): ?>
            <a href="#" class="profile-provider-editable-button" id="edit-english_proficiency">
              <img src="<?= site_url('application/images/icon/CTA-edit-icon.png') ?>" alt="edit" />
            </a>
              <?= form_dropdown('english_lvl',fr_user::$_ENGLISH_LEVEL['values'],$user->english_lvl,'id = "english_proficiency_edit_box"') ?>
              <a href="#" class="profile-provider-button left" id="save-english_proficiency">Save</a>
              <a href="#" class="profile-provider-button left" id="cancel-english_proficiency">Cancel</a>
          <? endif ?>
        </div>
      </dl>
    </form>
  </div>
</div>
