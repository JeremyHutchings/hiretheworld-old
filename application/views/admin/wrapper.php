<div id="users">
    <div class="container">
      <div class="span-24">
        <h1><a href="/admin">Admin</a> &raquo; <?= $page_title ?></h1>
      </div>
      <? $this->load->view_escaped('admin/admin-header'); ?>
    </div>
  <div id="content" class="container">
    <? $this->load->view_escaped( $view_page ); ?>
  </div>
</div>
