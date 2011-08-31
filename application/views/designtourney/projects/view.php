<? $this->load->view('projects/header') ?>
  <div id="content">
	<div class="container">
		<? if($page == 'entries'): ?>
			<div class="pagination right"><?= $this->pagination->create_links() ?></div>
		<? endif ?>
		
		<? $this->load->view($content_file) ?>
	
		<? if($page == 'entries'): ?>
			<div class="pagination right append-bottom prepend-top"><?= $this->pagination->create_links() ?></div>
		<? endif ?>

		<? if ($page != 'download'): ?>
			<?= $this->load->view('projects/discussion') ?>
		<? endif ?>		
    
    <?= $this->load->view('projects/mkt') ?>
	</div>
</div>