<h3>Design Project Criteria Change</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
<?= $job->owner()->_html->displayName(true, false) ?> has modified the details of their design project titled "<?= $job->_html->title ?>". Click <a href="<?= email_url($email_address, createFreelanceJobURL($job)) ?>">here</a> to view the new design project description.
</p>
