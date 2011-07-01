<div id="header-yellow">
  <div class="container">
    <h1><?= $page_title ?></h1>
    <div id="sub-tabs">
      <ul>
        <li class="<?= ($page=='overview')? 'current':'' ?>"><a href="<?= HTW.'freelancer-profile/'.$user->user_name.'/overview' ?>">Overview</a></li>
        <? if ( ($this->auth_user->id == $user->id) or ( count($portfolioObject->all($user)) > 0 ) ): ?>
          <li class="<?= ($page=='portfolio')? 'current':'' ?>"><a href="<?= HTW.'freelancer-profile/'.$user->user_name.'/portfolio' ?>">Portfolio</a></li>
        <? endif ?>
        <li class="<?= ($page=='feedback')? 'current':'' ?>"><a href="<?= HTW.'freelancer-profile/'.$user->user_name.'/feedback' ?>">Feedback</a></li>
      </ul>
    </div>
    
    <? // Toggle button if Freelancer is on his/her own profile ?>
    <? if( $edit and $this->auth_user->isProvider() ): ?>
      <div class="toggleBtn">
        <? if( $this->auth_user->hasRole(htw_user::$_USER_TYPES['Client']) ): ?>
          <a href="<?= HTW.'users/setType/Client/' ?>">
            <img class="normal" src="<?= HTW.'system/application/images/toggle-freelancer-employer.png' ?>" style="vertical-align: middle" />
            <img class="invert hide" src="<?= HTW.'system/application/images/toggle-freelancer-employer-black.png' ?>" style="vertical-align: middle" />
            Switch to Employer view
          </a>
        <? else: ?>
          <a href="<?= HTW.'users/setType/Client/' ?>">
            <img class="normal" src="<?= HTW.'system/application/images/toggle-freelancer-employer.png' ?>" style="vertical-align: middle" />
            <img class="invert hide" src="<?= HTW.'system/application/images/toggle-freelancer-employer-black.png' ?>" style="vertical-align: middle" />
            Activate your Employer account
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
