<div id="header-yellow">
  <div class="container">
    <h1><?= $page_title ?></h1>
    <div id="sub-tabs">
      <ul>
      <? if( $this->auth_user->numberOfApplications()>0 or $this->auth_user->isProvider() ): ?>
        <li class="<?= ($page=='applications')? 'current':'' ?>"><a href="<?= HTW.'freelance/applications/' ?>">My Applications</a></li>
      <? endif ?>
      <? if ( $this->auth_user->numberOfJobs()>0 or $this->auth_user->isClient()  ): ?>
        <li class="<?= ($page=='jobs')? 'current':'' ?>"><a href="<?= HTW.'freelance/jobs/' ?>">My Job Postings</a></li>
      <? endif ?>
        <li class="<?= ($page=='assignments')? 'current':'' ?>"><a href="<?= HTW.'freelance/assignments/' ?>">My Contracts</a></li>
      </ul>
    </div>
  </div>
</div>
<div id="content" class="container">
  <div class="white-background span-24 prepend-top last">
    <? $this->load->view('freelance/'.$view_filter) ?>
    <? $this->load->view('freelance/'.$view_tab) ?>
  </div>
</div>
