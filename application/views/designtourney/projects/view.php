<div id="content" class="container">
  <? $this->load->view('projects/header') ?>

  <? $this->load->view($content_file) ?>

  <? if( $page == 'entries' ): ?>
    <div class="pagination right append-bottom prepend-top"><?= $this->pagination->create_links() ?></div>
  <? endif ?>

  <? if( $page != 'download' && $page != 'add'): ?>
    <?= $this->load->view('projects/discussion') ?>
  <? endif ?>

  <?= $this->load->view('projects/mkt') ?>
</div>