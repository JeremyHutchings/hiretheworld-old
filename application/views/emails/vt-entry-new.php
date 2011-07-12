<div>
  <h3>
		There's a New Video Ready for You to Approve!
	</h3>
  <p>
		Hello <?= $user->_html->first_name ?>,
	</p>
	<p>
		A new <a href="<?= site_url('viral-contests/contests/approve-videos/'.$entry->contest_id) ?>">video</a> has been submitted to your viral contest! Please <a href="<?= site_url('viral-contests/contests/approve-videos/'.$entry->contest_id) ?>">approve</a> it to start showing the video to the World!
	</p>
</div>
