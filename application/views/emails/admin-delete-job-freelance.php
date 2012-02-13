<h3>A Project You Applied for Has Been Closed</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
Unfortunately, the project posting "<a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>"><?= $job->_html->title ?></a>" was closed since it violated our <a href="http://hiretheworld.zendesk.com/entries/20249796-job-posting-rules">project board guidelines</a>. Please feel free to apply to other projects on our <a href="<?=site_url('freelance/jobs/browse-by-category')?>">project board</a>.
</p>
<p>
Thanks!
</p>
