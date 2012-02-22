<p>New Anonymous Comment has been submited to "<?= $job->_html->title ?>" :</p>
<p>
	<?= $comment->author()->_html->user_name ?> :
</p>
<p><?= nl2br($comment->_html->body) ?></p>
<p>
	Follow this link to approve/delete the message: <a href="<?= site_url('freelance/jobs/view/' . $job->id) ?>"><?= site_url('freelance/jobs/view/' . $job->id) ?></a>
</p>
