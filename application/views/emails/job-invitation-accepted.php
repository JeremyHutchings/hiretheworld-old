<h3>Your Design Project Invitation was Accepted</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Congratulations, <?= $sender->_html->displayName(true, false) ?> has accepted your invitation to "<?= $job->_html->title ?>"!
  You can view the contract's terms or send <?= $sender->_html->displayName(true, false) ?> a message by clicking <a href="<?= email_url($email_address, createFreelanceJobURL($job)) ?>">here</a>.
</p>
