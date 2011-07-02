<div id="header-yellow">
  <div class="container">
    <h1><?= $page_title ?></h1>
    <div id="sub-tabs">
      <ul>
        <li class="<?= ($page=='inbox')? 'current':'' ?>"><a href="<?= HTW.'messages/inbox' ?>">Inbox</a></li>
        <li class="<?= ($page=='sent')? 'current':'' ?>"><a href="<?= HTW.'messages/sent' ?>">Sent</a></li>
        <li class="<?= ($page=='trash')? 'current':'' ?>"><a href="<?= HTW.'messages/trash' ?>">Trash</a></li>
      </ul>
    </div>
  </div>
</div>
<div id="content" class="container">
  <div class="white-background span-24 prepend-top append-bottom last">
    <div class="span-24 prepend-top append-bottom last">
      <? $this->load->view($view_tab) ?>
    </div>
  </div>
</div>
