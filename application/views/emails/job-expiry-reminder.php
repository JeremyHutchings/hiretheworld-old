<h3>Reminder: <?= (isset($expired) ?  'Your Job Posting has expired ' : $job->title.' is about to expire' ) ?></h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->user_name ?>!</p>
<p>
This a reminder that your job posting: <?= $job->title ?> <?= (isset($expired) ?  'has expired.' : 'is set to expire in the next 24 hours.' ) ?> <?= ($numberOfApplicants ? 'You currently have <a href="'.site_url('freelance/jobs/applicants/').$job->id.'">'.$numberOfApplicants.' applicants</a>.' : '') ?></p>
<p>
Are you still waiting for that special applicant? If so, click <a href="<?= email_url('freelance/jobs/repost/'.$job->id, false, $email_address) ?>">here</a> to renew your job to keep it visible for another <?=Job::$_EXPIRY_PERIOD ?> days.
</p>
<p>
Thanks!<br/>
HTW Staff
</p>