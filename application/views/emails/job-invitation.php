<h3>You've Been Invited to Apply for a Job</h3>
<p>Hello <?= $user->provider()->_html->first_name ?>,</p>
<p>
  <?= $job->owner()->_html->displayName() ?> has invited you to apply for their job "<?= $job->_html->title ?>".
</p>
<? if( $msg ): ?>
  <p>
    They also sent you the following message:<br />
    <?= $msg ?>
  </p>
<? endif ?>
<p>
  Please click the following link to view the job:
  <br />
  <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>"><?= site_url('freelance/jobs/view/'.$job->id) ?></a>
</p>
