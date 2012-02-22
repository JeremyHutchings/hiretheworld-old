<p>Hello <?= $user->_html->first_name ?>, </p>

<p>
The clarification board for "<?= $job->_html->title ?>" has new comments on it. <a href="<?= site_url('freelance/jobs/view/' . $job->id) ?>">Click here to view them</a>.
</p>
<p>
Thanks!
</p>
