<div>
  <p>
		Hello <?= $user->first_name ?>,
	</p>
	<p>
		Unfortunately your video entry <?= $entry->title ?> for <?= $entry->contest()->name ?> has been rejected. Here is the employer's explanation:<br>
		<?= $entry->reason ?>
	</p>
</div>
