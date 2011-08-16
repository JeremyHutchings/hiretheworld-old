<div id="users">
  <div id="header-yellow">
    <div class="container">
      <div class="span-24">
        <h1><?= $page_title ?></h1>
      </div>
      <? $this->load->view('admin/admin-header'); ?>
    </div>
  </div>
  <div id="content" class="container">
    <? $this->load->view( $view_page ); ?>
  </div>
</div>
