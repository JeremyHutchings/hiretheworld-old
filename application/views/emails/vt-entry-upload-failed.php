<div>
  <p>
		Hello <?= $user->_html->first_name ?>,
	</p>
	<p>
		Unfortunately your video entry <?= $entry->_html->title ?> for <?= $entry->contest()->_html->name ?> failed to upload properly because "<?= $entry->_html->reason ?>"
	</p>
</div>
