<h3>Comment on Your Entry</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Awesome! The Project Leader of "<?= $project->_html->name ?>" has taken the time to comment on your submission. This level of interest is normally a very good sign and shows that you have caught the Project Leader's attention:
</p>
<p>
  <?= nl2br( $comment->body ) ?>
</p>
<p>
  <strong>Please do no reply to this email</strong>. You can view the <a href="<?= site_url(contest_uri($project).'entries/view/'.$entry->id) ?>">comments</a> here:
  <br />
  <a href="<?= site_url(contest_uri($project).'entries/view/'.$entry->id) ?>"><?= site_url(contest_uri($project).'entries/view/'.$entry->id) ?></a>
</p>
<p>
  Remember, the quicker you are to submit changes that have been requested, the more likely you are to build a relationship with the Project Leader. Nothing improves your chances of having your design selected as the winner more than having an open discussion with the Project Leader!
</p>
