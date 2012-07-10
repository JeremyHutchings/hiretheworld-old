<p>
Hi, <?= $assignment->provider()->displayName(true, false) ?>
<p>
<p>
The review period for job "<?= $assignment->job()->_html->title ?>" has started.
You have <?= Operation::$_REVIEW_PERIOD_LENGTH ?> days to review your <a href="<?= email_url($email_address, 'freelance/assignments/timeline/' . $assignment->id) ?>" title="Project Timeline">"Design Project Timeline"</a> to make changes.
</p>
<p>
Thanks!
</p>