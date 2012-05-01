<p>Hello <?= $user->_html->first_name ?>,</p>

<p>
Your project: "<?= $job->_html->title ?>" has received a message via its clarification board. This message board is designed for applicants to clarify the details of your project. Please review the message and reply if necessary:
</p>

<p><?= nl2br($comment->_html->body) ?></p>

<p>
	Click <a href="<?= site_url('freelance/jobs/view/' . $job->id) ?>" alt="<?= $job->_html->title ?>">here</a> to return to your project posting.
</p>

<p>
Thanks!
</p>