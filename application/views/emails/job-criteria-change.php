<h3>Job Criteria Change</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  The job criteria for <?= $job->_html->title ?>, created by <?= $job->owner()->_html->displayName() ?>, has been changed!<br>
  Please be sure to check the new criteria to ensure your satisfaction with the job.
</p>
<p>
  Please click <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>">here</a> to review the job:
  <br />
  <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>"><?= site_url('freelance/jobs/view/'.$job->id) ?></a>
</p>
