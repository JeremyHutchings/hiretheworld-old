<? // CHANGE AVATAR ?>
<div id="header-yellow">
  <div class="container">
    <h1><?= $page_title ?></h1>
  </div>
</div>
<div id="content" class="container">
  <div class="white-background span-24 prepend-top last">
    <div id="avatarChanger" class="portalBlock span-24 prepend-top">
      <div class="portalHeader span-24">
        <h3>Avatar Settings</h3>
      </div>
      <div class="portalContent container span-24">
        <form id="avatar-form" method="post" action="<?= HTW.'users/updateAvatar' ?>" enctype="multipart/form-data">
          <?= form_hidden('picked','','class="forget"') ?>
          <div class="span-4 prepend-6">
            <?= form_label('Upload an image') ?>
          </div>
          <div class="span-10">
            <?= form_upload('image') ?>
          </div>
          <div class="span-10 prepend-10 small quiet"> 
            Hint: Uploading square images will look best!
          </div>
          <div class="span-14 text-center prepend-top append-bottom prepend-6">
            <strong>OR</strong>
          </div>
          <div class="span-14 prepend-6">
            <div class="span-1 prepend-top">
              <?= form_radio(array('name'=>'avatar_type','id'=>'avatar_type','value'=>htw_user::$_AVATAR_TYPES['Gravatar.com'],'checked'=>$this->auth_user->avatar_type == htw_user::$_AVATAR_TYPES['Gravatar.com'])) ?>
            </div>
            <div class="span-13 last">
              <div class="prepend-top span-3">
                <?= form_label('Use my Gravatar','avatar_type') ?>
              </div> 
              <div class="span-6 append-4 last">
                <img src="<?= $this->auth_user->avatar(htw_user::$_AVATAR_TYPES['Gravatar.com']) ?>" alt="avatar of <?= $this->auth_user->_html->user_name ?>" />
              </div>
            </div>
          </div>
          <div class="span-22 prepend-1 append-1 prepend-top">
            <div class="span-3 prepend-7 append-1">
              <a href="#" class="action" id="change-avatar">Save</a>
            </div>
            <div class="span-3">
              <a href="<?= HTW.'profile/'.$this->auth_user->_html->user_name.'/' ?>" class="action" id="cancel-avatar">Cancel</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
