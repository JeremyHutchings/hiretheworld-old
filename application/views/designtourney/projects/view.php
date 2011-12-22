<div id="content" class="container">
  <? $this->load->view('projects/header') ?>

  <? if ( !isset($content_file) )
     {
       $this->load->view('projects/default-brief');
       $this->load->view('projects/entriesList');
     }
     else {
       $this->load->view($content_file);
     }
  ?>


  <? if( $page == 'entries' || $page == 'view' ): ?>
    <div class="pagination right append-bottom prepend-top"><?= $this->pagination->create_links() ?></div>
  <? endif ?>

  <? if( $page != 'download' && $page != 'add'): ?>
    <?= $this->load->view('projects/discussion') ?>
  <? endif ?>

  <?= $this->load->view('projects/mkt') ?>
</div>