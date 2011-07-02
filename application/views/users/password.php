<? // CHANGE PASSWORD ?>
<div id="header-yellow">
  <div class="container">
    <h1><?= $page_title ?></h1>
  </div>
</div>
<div id="content" class="container">
  <div class="white-background span-24 prepend-top last">
    <div id="passwordChanger" class="portalBlock span-24 prepend-top">
      <div class="portalHeader span-24">
        <h3>Change Password</h3>
      </div>
      <div class="portalContent container span-24">
        <form id="password-form" method="post" action="<?= HTW.'users/updatePassword' ?>">
        <div class="span-22 prepend-1 append-1">
          <div class="span-8 align-right header-lg">
            <?= form_label('Current Password:','password') ?>
          </div>
          <div class="span-7 last">
            <?= form_password('password','','class="forget required"') ?>
          </div>
        </div>
        <div class="span-22 prepend-1 append-1 prepend-top">
          <div class="span-8 align-right header-lg">
            <?= form_label('New Password:','password') ?>
          </div>
          <div class="span-7 last">
            <?= form_password('new_password','','class="forget required"') ?>
          </div>
        </div>
        <div class="span-22 prepend-1 append-1 prepend-top">
          <div class="span-8 align-right header-lg">
            <?= form_label('Confirm Password:','password') ?>
          </div>
          <div class="span-7 last">
            <?= form_password('confirm_password','','class="forget required"') ?>
          </div>
        </div>
        <div class="span-22 prepend-1 append-1 prepend-top">
          <div class="span-5 prepend-8 append-1">
            <a href="#" class="btn-submit-password action" id="change-password">Change Password</a>
          </div>
          <div class="span-3">
            <a href="<?= HTW.'profile/'.$this->auth_user->user_name.'/' ?>" class="action" id="cancel-password">Cancel</a>
          </div>
        </div>
        </form>
      </div>
    </div>
  </div>
</div>
