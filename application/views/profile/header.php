<? // PAGE HEADER ?>
<div id="page-header">
  <? // top part ?>
  <form id="profileHeader-form" action="<?= site_url('users/processProfileHeader') ?>" method="post">
  <div class = "span-15 frame grey last append-bottom">
    <div class = "span-2 relative" id = "avatar-container">
      <img src="<?= $this->auth_user->avatar() ?>" alt ="&nbsp"/>
      <? $badge = $user->htwApproved(); ?>
      <? if( $badge ): ?>
        <img src="<?= $badge->url(); ?>" class="approval_badge" alt="">
      <? endif ?>
    </div>
    <div class ="span-12 prepend-small2 last">
      <div class = "span-12 last header-xlg">
        <?= $user->displayName(true) ?>
      </div>
      <div class = "span-12 last">
        <img src="<?= site_url('application/images/flags/'.$user->address()->country()->_uri->flag()) ?>" alt="flag of <?= $user->address()->country()->_html->name ?>" title="<?= $user->address()->country()->_html->name ?>" />
        <?= $user->address()->country()->_html->name ?>
        <span class = "divider"></span>
        Local Time: 10:47am
      </div>
      
      <? if($edit): ?>
        <div class = "relative span-15">
          <?= form_textarea(array('name' => 'status', 'id' => 'status', 'maxlength'=>140, 'class'=>'span-13')) ?>
          <span class = "placeholder"><?= empty($user->status)?'I am working on...':$user->status?></span>
        </div>
      <? else: ?>
        <div class = "span-12" id = "status-box">
        <?= $user->status ?>
      </div>
      <? endif ?>
    </div>
    <div class = "span-12 last prepend-top1">
      <span class = "header-lg">Specialization: 
      </span>
      <a href = "#" class = "icon icon-profile-edit">Edit</a>
    </div>
    <div class = "span-3 align-right last prepend-small2 hidden" id = "update-status">
      <a href = "#" class = "action small btn-update">Update</a>
    </div>
    <div class = "span-15 last">
      Website design blahblah blah
    </div>
    <div class = "span-15 last">
      <div class = "header-lg">Other areas of expertise:
      </div>
    </div>
    <div class = "span-15 last">
      Website design blahblah blah
    </div>
  </div>
  </form>
  
  <? // Tabs ?>
  <? $viewPublic = $edit ? '' : '/true' ?>
  <ul id="tabs" class="buttons dark-grey">
    <li class="first <?= ($page == 'overview') ? 'current' : '' ?>">
      <a href="<?= site_url('profile/'.$user->_uri->user_name.'/overview'.$viewPublic) ?>" title="Overview">Overview</a>
    </li>
    <li class="<?= ($page == 'feedback') ? 'current' : '' ?>">
      <a href="<?= site_url('profile/'.$user->_uri->user_name.'/feedback'.$viewPublic) ?>" title="Feedback & History">Feedback &#38; History</a>
    </li>
    <li class="last <?= ($page == 'portfolio') ? 'current' : '' ?>">
      <a href="<?= site_url('profile/'.$user->_uri->user_name.'/portfolio'.$viewPublic) ?>" title="Portfolio">Portfolio</a>
    </li>
  </ul>
</div>

