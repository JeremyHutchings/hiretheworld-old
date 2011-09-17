<div id="browse-contractor-header">
  <div id="header-yellow">
    <div class="container">
      <h1><a href="<?= HTW.'contractors/browse-by-category' ?>"><?= $page_title ?></a></h1>
      <? if( !$this->auth_user->loggedIn() ): ?>
        <a href="<?= site_url('users/register/?register_action=post-a-job') ?>" class="action-right right">Register and Post Your Job Now!</a>
      <? endif ?>
      <!--<div id="sub-tabs">
        <ul>
          <li <?= ($page=='provider-category')?'class="current"':'' ?>>
            <a href="<?= HTW.'contractors/browse-by-category' ?>" title="Browse Contractors">Browse Contractors</a>
          </li>
        </ul>
      </div>-->
    </div>
  </div>
  <div id="content" class="container">
    <div class="white-background span-24 prepend-top last">
      <? $this->load->view($view_tab) ?>
    </div>
  </div>
</div>
