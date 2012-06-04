<div class="span-5 announcement-widget">
	<? foreach ($announcements as $announcement): ?>
		<div class="span-5 announcement" id="<?=$announcement->view ?>">
			<?= form_open() ?>
			<?= form_hidden('ad_id', $announcement->id) ?>
			<?= form_hidden('ad_location', $ad_location) ?>
			<?= form_close() ?>
			<? $this->load->view('announcements/'.$announcement->view) ?>
		</div>
	<? endforeach ?>
</div>