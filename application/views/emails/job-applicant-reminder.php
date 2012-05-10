<h3>Reminder: <?= $numberOfApplicants ?> Applicants for <?=$job->title ?></h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hi <?= $user->_html->user_name ?>!</p>
<p>
Just a reminder that you now have <a href="<?= email_url($email_address, 'freelance/jobs/applicants/'.$job->id) ?>"><?= $numberOfApplicants ?> applicants</a> waiting to hear from you about your job: <a href="<?= email_url($email_address, createFreelanceJobURL($job)) ?>"><?=$job->title ?></a>. Find the right worker for you by sending a <a href="<?= email_url($email_address, 'freelance/jobs/applicants/'.$job->id) ?>">message</a> to learn more about your applicants.
</p>
<p>
Thanks!<br/>
HTW Staff
</p>