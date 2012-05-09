<h3>Your Project Invitation was Accepted</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Congratulations, <?= $sender->_html->displayName() ?> has accepted your invitation to "<?= $job->_html->title ?>"!
  You can view the contract's terms or send <?= $sender->_html->displayName() ?> a message by clicking <a href="<?= email_url(createFreelanceJobURL($job), false, $email_address, false) ?>">here</a>.
</p>
