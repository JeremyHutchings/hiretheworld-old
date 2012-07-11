<h3>You've Been Invited to Apply for a Design Project!</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $job->owner()->_html->displayName(true, false) ?> has invited you to apply for their design project "<?= $job->_html->title ?>".
</p>
<? if( $msg ): ?>
  <p>
    They also sent you the following message:<br />
    <?= $msg ?>
  </p>
<? endif ?>
<p>
  Please click the following link to view the design project:
  <br />
  <a href="<?= email_url($email_address, createFreelanceJobURL($job)) ?>"><?= createFreelanceJobURL($job) ?></a>
</p>
