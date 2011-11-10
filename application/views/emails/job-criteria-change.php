<h3>Job Criteria Change</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
<?= $job->owner()->_html->displayName() ?> has modified the details of their job posting titled "<?= $job->_html->title ?>". Click <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>">here</a> to view the new job description.
</p>
