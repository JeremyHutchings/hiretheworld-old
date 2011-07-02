<? $this->load->view('projects/header') ?>
  <div id="content">
	<div class="container">
			
		<? $this->load->view($content_file) ?>

		<? if ($page != 'download'): ?>
			<?= $this->load->view('projects/discussion') ?>
		<? endif ?>		
	</div>
</div>