<p>
Hi <?= $application->job()->owner()->displayName(true, false) ?>,
</p>
<p>
<?= $application->provider()->displayName(true, false) ?> has sent you a new offer for your job "<?= $application->job()->title ?>". Please review these changes and respond accordingly.
</p>