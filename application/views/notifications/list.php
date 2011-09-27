<div id="content" class="container prepend-top">
  <? // SIDEBAR ?>
  <div class="span-5">
  <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div class="span-19 last">  

    <? // PAGE HEADER ?>
    <div id="page-header">
      <? // SUBNAVIGATION ?>
      <ul id="subnavigation" class="button-tabs">
        <li class="<?= ($filter_tab == 'inbox') ? 'current' : '' ?>">
          <a href="<?= site_url('notifications/inbox') ?>" title="Notifications">Notifications</a>
        </li>
        <li class="<?= ($filter_tab == 'settings') ? 'current' : '' ?>">
          <a href="<?= site_url('notifications/settings') ?>" title="Notifications">Settings</a>
        </li>
      </ul>
    </div>
    
    <? $this->load->view($view_tab) ?>
  </div>
</div>
