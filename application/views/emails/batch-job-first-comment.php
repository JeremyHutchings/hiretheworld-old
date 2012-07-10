<p>Hello <?= $user->_html->first_name ?>,</p>

<p>
Your design project: "<?= $job->_html->title ?>" has received a message via its clarification board. This message board is designed for applicants to clarify the details of your design project. Please review the message and reply if necessary:
</p>

<p><?= nl2br($comment->_html->body) ?></p>

<p>
	Click <a href="<?= email_url($email_address, createFreelanceJobURL($job)) ?>" alt="<?= $job->_html->title ?>">here</a> to return to your design project posting.
</p>

<p>
Thanks!
</p>