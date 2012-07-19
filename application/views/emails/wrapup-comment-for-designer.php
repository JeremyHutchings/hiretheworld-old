<h3>Comment on Your Winning Entry</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  There has been a comment from <?= $project->owner()->_html->displayName(true, false) ?> in the wrap up section of the "<?= $project->_html->name ?>" design contest:
</p>
<p>
  <?= nl2br($comment->body) ?>
</p>
<p>
  <strong>Please do not reply to this email</strong>. You can view the <a href="<?= email_url($email_address, contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$entry->rank(), true) ?>">comments</a> here:
  <br />
  <a href="<?= email_url($email_address, contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$entry->rank(), true) ?>"><?= site_url(contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$entry->rank(),true) ?></a>
</p>
