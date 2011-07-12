<h3>Comment on Your Winning Entry</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  There has been a comment by <?= $project->owner()->_html->displayName() ?> in the wrap up section of the "<?= $project->_html->name ?>" contest.
</p>
<p>
  You can view the <a href="<?= site_url(contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$entry->isWinner(),true) ?>">comments</a> here:
  <br />
  <a href="<?= site_url(contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$entry->isWinner(),true) ?>"><?= site_url(contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$entry->isWinner(),true) ?></a>
</p>
