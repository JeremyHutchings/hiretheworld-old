<h3>New Candidate</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $candidate->_html->displayName(true, false) ?> has just applied to your design project "<?= $job->_html->title ?>". If you wish to view their bid and respond to this message, be sure to log back into your account or simply click the link below.
</p>
<p>
  <strong>Please do not reply to this email</strong>.To view your message, click <a href="<?= email_url($email_address, 'freelance/jobs/applicants/'.$job->id) ?>">here</a> :
    <br />
    <a href="<?= email_url($email_address, 'freelance/jobs/applicants/'.$job->id) ?>"><?= site_url('freelance/jobs/applicants/'.$job->id) ?></a>
</p>
