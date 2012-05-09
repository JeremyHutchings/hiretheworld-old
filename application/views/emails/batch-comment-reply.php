<p>Hello <?= $user->_html->first_name ?>,</p>

<p>
	You have received a reply to your message in the clarification board for: <?= $job->_html->title ?>.
</p>

<p>Click <a href="<?= email_url(createFreelanceJobURL($job), false, $email_address, false) ?>">here</a> to return to this message.</p>

<p>
Thanks!
</p>
