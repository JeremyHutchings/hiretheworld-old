<p>
Hi <?= $application->job()->owner()->displayName() ?>,
</p>
<p>
<?= $application->provider()->displayName() ?> has sent you a new offer for your job "<?= $application->job()->title ?>". Please review these changes and respond accordingly.
</p>
<p>
If you accept the new offer within <?= $time_limit ?>, contract will begin immediately.
</p>