<h3>You've Been Invited to Apply for a Project!</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $job->owner()->_html->displayName() ?> has invited you to apply for their project "<?= $job->_html->title ?>".
</p>
<? if( $msg ): ?>
  <p>
    They also sent you the following message:<br />
    <?= $msg ?>
  </p>
<? endif ?>
<p>
  Please click the following link to view the project:
  <br />
  <a href="<?= email_url(createFreelanceJobURL($job), false, $email_address, false) ?>"><?= createFreelanceJobURL($job) ?></a>
</p>
