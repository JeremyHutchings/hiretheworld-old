<p>
Hi, <?= $assignment->provider()->displayName() ?>
<p>
<p>
The review period for job "<?= $assignment->job()->_html->title ?>" has started.
You have <?= Operation::$_REVIEW_PERIOD_LENGTH ?> days to review your <a href="<?= email_url('freelance/assignments/timeline/' . $assignment->id, false, $email_address ) ?>" title="Project Timeline">"Project Timeline"</a> to make changes.
</p>
<p>
Thanks!
</p>