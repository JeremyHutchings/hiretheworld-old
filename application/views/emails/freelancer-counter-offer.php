<p>
Hi <?= $application->provider()->displayName(true, false) ?>,
</p>
<p>
<?= $application->job()->owner()->displayName(true, false) ?> has sent you a new offer for your application for job "<?= $application->job()->title ?>". Please review these changes and respond accordingly.
</p>