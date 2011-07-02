<div id="header-yellow">
  <div class="container">
    <h1><?= $page_title ?></h1>
    <div id="sub-tabs">
      <ul>
        <li class="<?= ($page=='inbox')? 'current':'' ?>"><a href="<?= HTW.'notifications/inbox' ?>">Received</a></li>
        <li class="<?= ($page=='settings')? 'current':'' ?>"><a href="<?= HTW.'notifications/settings' ?>">Settings</a></li>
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
