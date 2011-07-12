<div>
  <p>
		Hello <?= $user->_html->first_name ?>,
	</p>
	<p>
		Unfortunately your video entry <?= $entry->_html->title ?> for <?= $entry->contest()->_html->name ?> has been rejected. Here is the employer's explanation:<br>
		<?= $entry->_html->reason ?>
	</p>
</div>
