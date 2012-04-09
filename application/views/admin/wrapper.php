<div id="users">
    <div class="container">
      <div class="span-24">
        <h1><a href="/admin">Admin</a> &raquo; <?= $page_title ?></h1>
      </div>
      <? //$this->load->view('admin/admin-header'); ?>
    </div>
  <div id="content" class="container">
    <? $this->load->view( $view_page ); ?>
  </div>
</div>
