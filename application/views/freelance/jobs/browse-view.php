<div id="header-yellow">
  <div class="container">
    <h1><?= $page_title ?></h1>
    <? if( !$this->auth_user->loggedIn() ): ?>
      <a href="<?= site_url('users/register/?register_action=post-a-job') ?>" class="action-right right">Register and Post Your Job Now!</a>
    <? endif ?>
    <div id="sub-tabs">
      <ul>
        <li <?= ($page=='job-category')?'class="current"':'' ?>>
          <a href="<?= HTW.'freelance/jobs/browse-by-category' ?>" title="Browse Jobs">Browse Jobs</a>
        </li>
        <li <?= ($page=='provider-category')?'class="current"':'' ?>>
          <a href="<?= HTW.'contractors/browse-by-category' ?>" title="Browse Contractors">Browse Contractors</a>
        </li>
      </ul>
    </div>
  </div>
</div>
<div id="content" class="container">
  <div class="white-background span-24 prepend-top last">
    <? $this->load->view('freelance/'.$view_tab) ?>
  </div>
</div>
