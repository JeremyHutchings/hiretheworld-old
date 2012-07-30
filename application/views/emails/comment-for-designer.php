<h3>Comment on Your Entry</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  The design contest holder of "<?= $project->_html->name ?>" has taken the time to comment on your submission.
</p>
<p>
  <?= nl2br( $comment->body ) ?>
</p>
<p>
  <strong>Please do not reply to this email</strong>. You can view your <a href="<?= email_url($email_address, contest_uri($project).'entries/view/'.$entry->id) ?>">comments</a> here:
  <br />
  <a href="<?= email_url($email_address, contest_uri($project).'entries/view/'.$entry->id) ?>"><?= site_url(contest_uri($project).'entries/view/'.$entry->id) ?></a>
</p>
<p>
  We recommend responding as quickly as possible to begin building a relationship with the design contest holder. Good Luck!
</p>
