<div id="content" class="container prepend-top">
  <? // SIDEBAR ?>
  <div class="span-5">
  <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div id="page-content" class="span-18 last">

    <? // PAGE HEADER ?>
    <div id="page-header">
      <? // SUBNAVIGATION ?>
      <ul id="tabs" class="buttons dark-grey">
        <!--
        <li class="first last <?= ($filter_tab == 'inbox') ? 'current' : '' ?>">
          <a href="<?= site_url('notifications/inbox') ?>" title="Notifications">Notifications</a>
        </li>
        <li class="last <?= ($filter_tab == 'trash') ? 'current' : '' ?>">
          <a href="<?= site_url('notifications/trash') ?>" title="Notifications">Trash</a>
        </li>
        -->
      </ul>
      <h2 class="left">Notifications</h2>
    </div>

    <? $this->load->view($view_tab) ?>
  </div>
</div>
