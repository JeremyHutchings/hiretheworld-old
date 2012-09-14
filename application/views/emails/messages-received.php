<h3>
	You Have New Message<?= $count > 1 ? 's' : '' ?> on HiretheWorld
</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>
	Hello <?= $user->_html->first_name ?>,
</p>
<? foreach($projects as $key => $project): ?>
	<p>
  		Your project <a href="<?= generateCommentEmailLink($recipients, $user->id, $project->project_id, $project->min_comment_id, $project->max_comment_id) ?>"><?= $project->obj->project_get_name() ?></a> has <?= $project->count ?> new message<?= $project->count > 1 ? 's' : '' ?>.
  		You can view these messages at <a href="<?= generateCommentEmailLink($recipients, $user->id, $project->project_id, $project->min_comment_id, $project->max_comment_id) ?>"><?= generateCommentEmailLink($recipients, $user->id, $project->project_id, $project->min_comment_id, $project->max_comment_id) ?></a>
	</p>
<? endforeach ?>