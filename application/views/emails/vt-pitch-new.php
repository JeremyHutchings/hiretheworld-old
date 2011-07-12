<div>
  <h3>
		A New Pitch Has been Submitted to Your Viral Contest
	</h3>
  <p>
		Hello <?= $user->_html->first_name ?>,
	</p>
	<p>
		A new pitch titled <a href="<?= site_url('viral-contests/contests/approve-pitches/'.$pitch->contest_id) ?>"><?= $pitch->_html->title ?></a> has been submitted to your viral contest. Please review <a href="<?= site_url('viral-contests/contests/approve-pitches/'.$pitch->contest_id) ?>"><?= $pitch->_html->title ?></a> and give appropriate feedback so that <a href="<?= HTW.'freelancer-profile/'.$pitch->user()->_html->user_name ?>"><?= $pitch->user()->_html->user_name ?></a> can start filming his video!
	</p>
</div>
