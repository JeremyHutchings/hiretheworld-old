<h3>Project Criteria Change</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
<?= $job->owner()->_html->displayName() ?> has modified the details of their project titled "<?= $job->_html->title ?>". Click <a href="<?= email_url(createFreelanceJobURL($job), false, $email_address, false) ?>">here</a> to view the new project description.
</p>
