<div id="content" class="container">

  <? $this->load->view('jobs/header') ?>
  
  <? $this->load->view($content_file) ?>

  <? if( $page == 'entries' ): ?>
    <div class="pagination right append-bottom prepend-top"><?= $this->pagination->create_links() ?></div>
  <? endif ?>

</div>

