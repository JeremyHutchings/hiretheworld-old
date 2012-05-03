<p>
Hi <?= $application->provider()->displayName() ?>,
</p>
<p>
<?= $application->job()->owner()->displayName() ?> has sent you a new offer for your application for job "<?= $application->job()->title ?>". Please review these changes and respond accordingly.
</p>
<p>
If you accept the new offer within <?= $time_limit ?>, contract will begin immediately.
</p>