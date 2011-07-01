<p>The following projects ended, and reminders were sent overnight:</p>
<ul>
	<? foreach($ids as $id): ?>
	<? $project->read($id); ?>
	<li><?= $project->name ?> to <?= $project->owner()->email_address ?></li>
	<? endforeach ?>
</ul>
<p>Script finished running at <?= date('M j, Y g:i:s A') ?></p>