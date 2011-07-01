<h3>HiretheWorld Has New Design Contests</h3>
<p>Hello <?= $user->first_name ?></p>
<p>
  The following new contests have commenced at HiretheWorld. Will you be the next winner?
</p>
<ol>
  <? foreach($projects as $project): ?>
    <? $project = $projectObject->load($project); ?>
    <li>
      <ul>
        <li>Project name: <?= $project->name ?></li>
        <li>Project leader: <?= $project->owner()->user_name ?></li>
        <li>What they do: <?= $project->organization_description ?></li>
        <li>Type of project: <?= $project->projectType()->category()->name ?> - <?= $project->projectType()->name ?></li>
        <li>Prize: $<?= number_format($project->combinedPrizeAmounts(),2) ?></li>
        <li>Ends: <?= diff($project->end_date())->days ?> days</li>
        <li>Direct link to contest: <a href="<?= site_url('project/'.url_title($project->name).'/brief/'.$project->id) ?>"><?= site_url('project/'.url_title($project->name).'/brief/'.$project->id) ?></a></li>
      </ul>
    </li>
  <? endforeach ?>
</ol>
