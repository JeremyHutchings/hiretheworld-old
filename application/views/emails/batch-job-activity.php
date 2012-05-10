<p>Hello <?= $user->_html->first_name ?>, </p>

<p>
The clarification board for "<?= $job->_html->title ?>" has new comments on it. <a href="<?= email_url($email_address, createFreelanceJobURL($job)) ?>">Click here to view them</a>.
</p>
<p>
Thanks!
</p>
