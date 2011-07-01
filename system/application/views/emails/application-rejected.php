<h3>Application Rejected</h3>
<p>Hello <?= $user->first_name ?>,</p>
<p>
  <?= $job->owner()->displayName() ?> has rejected your application for the job "<?= $job->title ?>".
</p>
