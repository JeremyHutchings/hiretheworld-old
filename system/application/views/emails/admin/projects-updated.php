<p>The following projects were updated overnight:</p>
<ul>
	<? foreach($ids as $id): ?>
	<? $project->read($id) ?>
	<li><?= $project->name ?></li>
	<? endforeach ?>
</ul>
<p>Script finished running at <?= date('M j, Y g:i:s A') ?></p>