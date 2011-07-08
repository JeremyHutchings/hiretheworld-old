<h3>Comment on Your Contest</h3>
<p>Hello <?= $user->first_name ?>,</p>
<p>
  There has been a comment by <?= $designer->displayName() ?> in the wrap up section of your "<?= $project->name ?>" contest.</p>
<p>
  You can view the <a href="<?= site_url(contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$entry->isWinner(),true) ?>">comments</a> here:
  <br />
  <a href="<?= site_url(contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$entry->isWinner(),true) ?>"><?= site_url(contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$entry->isWinner(),true) ?></a>
</p>
