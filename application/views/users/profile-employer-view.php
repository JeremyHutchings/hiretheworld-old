<div id="header-yellow">
  <div class="container">
    <h1><?= $page_title ?></h1>
    <div id="sub-tabs">
      <ul>
        <li class="<?= ($page=='overview')? 'current':'' ?>"><a href="<?= HTW.'employer-profile/'.$user->user_name.'/overview' ?>">Overview</a></li>
      </ul>
    </div>
    
    <? // Toggle button if Employer is on his/her own profile ?>
    <? if( $edit and $this->auth_user->isClient() ): ?>
      <div class="toggleBtn">
        <? if( $this->auth_user->hasRole(htw_user::$_USER_TYPES['Provider']) ): ?>
          <a href="<?= HTW.'users/setType/Provider/' ?>">
            <img class="normal" src="<?= HTW.'system/application/images/toggle-freelancer-employer.png' ?>" style="vertical-align: middle" />
            <img class="invert hide" src="<?= HTW.'system/application/images/toggle-freelancer-employer-black.png' ?>" style="vertical-align: middle" />
            Switch to Freelancer view
          </a>
        <? else: ?>
          <a href="<?= HTW.'users/setType/Provider/' ?>">
            <img class="normal" src="<?= HTW.'system/application/images/toggle-freelancer-employer.png' ?>" style="vertical-align: middle" />
            <img class="invert hide" src="<?= HTW.'system/application/images/toggle-freelancer-employer-black.png' ?>" style="vertical-align: middle" />
            Activate your Freelancer account
          </a>
        <? endif ?>
      </div>
    <? endif ?>
  </div>
</div>
<div id="content" class="container">
  <div class="white-background span-24 prepend-top last">
    <? $this->load->view($view_tab) ?>
  </div>
</div>
