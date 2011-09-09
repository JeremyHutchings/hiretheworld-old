<div id="header-yellow">
  <div class="container">
    <h1><?= $page_title ?></h1>
    <div id="sub-tabs" class="span-24">
      <ul>
      <? if( $this->auth_user->numberOfApplications()>0 or $this->auth_user->isProvider() ): ?>
        <li class="<?= ($page=='applications')? 'current':'' ?>"><a href="<?= HTW.'freelance/applications/' ?>">Job Applications</a></li>
        <li class="<?= ($page=='assignments')? 'current':'' ?>"><a href="<?= HTW.'freelance/assignments/' ?>">Contracts</a></li>
      <? endif ?>
      <? if( $this->auth_user->numberOfJobs()>0 or $this->auth_user->isClient()  ): ?>
        <li class="<?= ($page=='jobs/active')? 'current':'' ?>"><a href="<?= HTW.'freelance/jobs/active' ?>">Active Jobs</a></li>
        <li class="<?= ($page=='jobs/draft')? 'current':'' ?>"><a href="<?= HTW.'freelance/jobs/draft' ?>">Drafts</a></li>
        <li class="<?= ($page=='assignments')? 'current':'' ?>"><a href="<?= HTW.'freelance/assignments' ?>">My Contracts</a></li>
        <li class="<?= ($page=='jobs/archive')? 'current':'' ?>"><a href="<?= HTW.'freelance/jobs/archive' ?>">Archive</a></li>
      <? endif ?>
      </ul>
    </div>
  </div>
</div>
<div id="content" class="container">
  <div class="white-background span-24 prepend-top last">
    <? $this->load->view('freelance/'.$view_tab) ?>
  </div>
</div>
