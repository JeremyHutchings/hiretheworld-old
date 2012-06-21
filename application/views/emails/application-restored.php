<h3>Application Restored</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
We're happy to say that <?= $job->owner()->_html->displayName(true, false) ?> has changed their mind and are once again considering you for <a href="<?= email_url($email_address, 'freelance/applications/view/'.$job->id, true) ?>">"<?= $job->_html->title ?>"</a>. Be sure to stay tuned for notifications and respond in a timely fashion when they begin the interview process. Good luck!
</p>
