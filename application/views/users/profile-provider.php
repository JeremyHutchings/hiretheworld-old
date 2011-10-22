<div id="header-yellow">
  <div class="container">
    <h1><?= $page_title ?></h1>
    <div id="sub-tabs">
      <ul>
        <li class="<?= ($page=='overview')? 'current':'' ?>"><a href="<?= site_url('freelancer-profile/'.$user->_html->user_name.'/overview') ?>">Overview</a></li>
        <? if ( ($this->auth_user->id == $user->id) or ( count($portfolioObject->all($user)) > 0 ) ): ?>
          <li class="<?= ($page=='portfolio')? 'current':'' ?>"><a href="<?= site_url('freelancer-profile/'.$user->_html->user_name.'/portfolio') ?>">Portfolio</a></li>
        <? endif ?>
        <li class="<?= ($page=='feedback')? 'current':'' ?>"><a href="<?= site_url('freelancer-profile/'.$user->_html->user_name.'/feedback') ?>">Feedback</a></li>
      </ul>
    </div>
  </div>
</div>
<div id="content" class="container">
  <div class="white-background span-24 prepend-top last">
    <? $this->load->view($view_tab) ?>
  </div>
</div>
