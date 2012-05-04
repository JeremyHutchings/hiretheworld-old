<p>New Anonymous Comment has been submited to "<?= $job->_html->title ?>" :</p>
<p>
	<?= $comment->author()->_html->user_name ?> :
</p>
<p><?= nl2br($comment->_html->body) ?></p>
<p>
	Follow this link to approve/delete the message: <a href="<?= createFreelanceJobURL($job->id) ?>"><?= createFreelanceJobURL($job->id) ?></a>
</p>
