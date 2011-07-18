<h3>Your Contest Has Ended</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Your contest, "<?= $project->_html->name ?>", has ended. Please take a few minutes to review and rate the submissions for your <a href="<?= site_url(contest_uri($project).'entries/rate/'.$project->id) ?>">contest</a> and choose a winner:<br />
  <a href="<?= site_url(contest_uri($project).'entries/rate/'.$project->id) ?>"><?= site_url(contest_uri($project).'entries/rate/'.$project->id) ?></a>
</p>
<p>
  We hope this helps, and please feel free to contact us and provide feedback. We have integrated lots of client input into the design of the site since we launched.
</p>
