<h3>You've Been Offered a Job</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Congratulations!<br>
  <?= $job->owner()->_html->displayName() ?> wants to hire you for their job.
</p>
<p>
  Please click <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>">here</a> to view the job:
  <br />
  <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>"><?= site_url('freelance/jobs/view/'.$job->id) ?></a>
</p>
