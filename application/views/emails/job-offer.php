<h3>You've Been Offered a Project</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Congratulations <?= $user->_html->first_name ?>!</p>
<p>
  Congratulations!<br>
  <?= $job->owner()->_html->displayName() ?> wants to hire you for their project <?= $job->_html->title ?>. Nice work! Once you've reviewed the terms of the contract and accepted the offer, be sure to get in touch with the employer as soon as possible to begin working on the project.
</p>
<p>
  Please click <a href="<?= email_url(createFreelanceJobURL($job), false, $email_address, false) ?>">here</a> to view the project:
  <br />
  <a href="<?= email_url(createFreelanceJobURL($job), false, $email_address, false) ?>"><?= createFreelanceJobURL($job) ?></a>
</p>
