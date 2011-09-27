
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
        <li class="<?= ($page == 'inbox') ? 'current' : '' ?>">
          <a href="<?= site_url('messages/inbox') ?>" title="Messages">Inbox</a>
        </li>
        <li class="<?= ($page == 'sent') ? 'current' : '' ?>">
          <a href="<?= site_url('messages/sent') ?>" title="Messages">Sent</a>
        </li>
        <li class="<?= ($page == 'trash') ? 'current' : '' ?>">
          <a href="<?= site_url('messages/trash') ?>" title="Messages">Trash</a>
        </li>
      </ul>
    </div>
    <br />
    <? $this->load->view($view_tab) ?>
  </div>
</div>
