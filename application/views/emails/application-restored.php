<h3>Application Restored</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $job->owner()->_html->displayName() ?> has restored your application for the job "<?= $job->_html->title ?>".
</p>
