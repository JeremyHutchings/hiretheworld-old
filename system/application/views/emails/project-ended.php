<h3>Design Contest Ended</h3>
<p><a href="<?= site_url() ?>">HiretheWorld</a></p>
<p>Hello <?= $user->first_name; ?>,</p>
<p>
	The "<?= $project->name ?>" project has now ended. Please select a winner within the next 7 days.
</p>
<p>
	You can select a winner by visiting: <a href="<?= site_url('project/'.url_title($project->name).'/entries/'.$project->id) ?>"><?= site_url('project/'.url_title($project->name).'/entries/'.$project->id) ?></a>.
</p>
<p>
<strong>Winner Selection Policy</strong><br />
We require you to select a winner within 7 days of the contest ending. Most clients have a very good idea of who the winner is before the project ends, so in most cases the selection deadline is trivial. We allow an extension of the contest if you need more time or additional entries from the design community. If a winner has not been selected within two weeks of the project ending, we will do a final follow up by email. If there is no response, a design contest administrator will be responsible for selecting a winner based on community feedback and distributing the prize. Although this happens in very rare cases, we do have a procedure in place to maintain a high level of designer confidence and participation in our projects. Thank you for understanding this policy.
</p>
