<h3>Reminder: <?= (isset($expired) ?  'Your Job Posting has expired ' : $job->title.' is about to expire' ) ?></h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->user_name ?>!</p>
<p>
This a reminder that your job posting: <?= $job->title ?> <?= (isset($expired) ?  'has expired.' : 'is set to expire in the next 24 hours.' ) ?> <?= ($numberOfApplicants ? 'You currently have <a href="'.site_url('freelance/jobs/applicants/').$job->id.'">'.$numberOfApplicants.' applicants</a>.' : '') ?></p>
<p>
Are you still waiting for that special applicant? If so, click <a href="<?= site_url('freelance/jobs/repost/'.$job->id) ?>">here</a> to renew your job to keep it visible for another <?=Job::$_EXPIRY_PERIOD ?> days.
</p>
<p>
If you are no longer looking for somebody for this job, you can close this posting by clicking <a href="<?= site_url('freelance/jobs/close/'.$job->id) ?>">here</a>.
</p>
<p>
Thanks!<br/>
HTW Staff
</p>